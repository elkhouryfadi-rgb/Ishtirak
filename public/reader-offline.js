"use strict";

(() => {
    const form = document.getElementById("unlock-form");
    const password = document.getElementById("offline-passphrase");
    const message = document.getElementById("offline-message");
    const secured = document.getElementById("secured-area");
    const list = document.getElementById("offline-subscribers");
    const progress = document.getElementById("offline-progress");
    const heading = document.getElementById("offline-route");
    const lockButton = document.getElementById("lock-button");
    const submit = document.getElementById("unlock-button");
    const recording = document.getElementById("offline-recording");
    const recordingInfo = document.getElementById("offline-recording-info");
    const readingForm = document.getElementById("offline-reading-form");
    const subscriberSelect = document.getElementById("offline-subscriber");
    const currentInput = document.getElementById("offline-current");
    const previous = document.getElementById("offline-previous");
    const noteInput = document.getElementById("offline-note");
    const saveButton = document.getElementById("offline-save");
    let activeSession = null;
    let activeEntries = [];
    let lastKnownStatuses = new Map();
    let generation = 0;

    function status(text) { message.textContent = text; }

    function lock() {
        generation++;
        activeSession = null;
        activeEntries = [];
        lastKnownStatuses = new Map();
        list.replaceChildren();
        subscriberSelect.replaceChildren();
        heading.textContent = "";
        progress.textContent = "";
        previous.textContent = "";
        recordingInfo.textContent = "";
        password.value = "";
        readingForm.reset();
        recording.hidden = true;
        secured.hidden = true;
        form.hidden = false;
        status("Enter the offline passphrase you created while signed in.");
    }

    function updatePrevious() {
        const subscriber = activeSession?.snapshot.subscribers.find(
            item => String(item.id) === subscriberSelect.value
        );
        previous.textContent = subscriber
            ? `Previous reading: ${Number(subscriber.previous).toFixed(1)} kWh`
            : "";
    }

    // Status labels are advisory: only the online server can confirm a sync.
    // Read the existing local queue without modifying it or the encrypted backup.
    function matchedLocalStatus(entry, local) {
        if (!local || local.id !== entry.id ||
            local.client_uuid !== entry.client_uuid ||
            local.reader_id !== entry.reader_id ||
            local.subscriber_id !== entry.subscriber_id ||
            local.period !== entry.period ||
            local.previous_value !== entry.previous_value ||
            local.current_value !== entry.current_value ||
            local.consumption_kwh !== entry.consumption_kwh ||
            local.is_flagged !== entry.is_flagged ||
            local.note !== entry.note ||
            local.recorded_at !== entry.recorded_at) return null;
        if (local.sync_status === "synced") return "Synced · Last known on device";
        if (local.sync_status === "pending") return local.sync_attempted
            ? "Imported · Sync needs confirmation"
            : "Imported · Pending sync";
        return null;
    }

    function loadLastKnownStatuses(session, entries) {
        return new Promise(resolve => {
            const empty = new Map();
            if (!entries.length) { resolve(empty); return; }
            let request;
            try {
                request = indexedDB.open(`ishtirak_reader_live_v2_${session.reader_id}`);
            } catch (_) { resolve(empty); return; }
            // Do not create an empty online database if the browser has none.
            request.onupgradeneeded = () => request.transaction.abort();
            request.onerror = () => resolve(empty);
            request.onsuccess = () => {
                const db = request.result;
                if (!db.objectStoreNames.contains("readings")) {
                    db.close(); resolve(empty); return;
                }
                let tx;
                try { tx = db.transaction("readings", "readonly"); }
                catch (_) { db.close(); resolve(empty); return; }
                const query = tx.objectStore("readings").getAll();
                let statuses = empty;
                query.onsuccess = () => {
                    const locals = new Map(query.result.map(item => [item.id, item]));
                    statuses = new Map(entries.map(entry => [
                        entry.id, matchedLocalStatus(entry, locals.get(entry.id))
                    ]));
                };
                tx.oncomplete = () => { db.close(); resolve(statuses); };
                tx.onabort = () => { db.close(); resolve(empty); };
                tx.onerror = () => { db.close(); resolve(empty); };
            };
        });
    }

    function show() {
        const snapshot = activeSession.snapshot;
        heading.textContent = `${snapshot.route_name} · ${snapshot.period}`;
        const baseline = new Map(snapshot.readings
            .filter(item => item.period === snapshot.period)
            .map(item => [item.subscriber_id, item]));
        const newlySaved = new Map(activeEntries.map(item => [item.subscriber_id, item]));
        if (newlySaved.size !== activeEntries.length) {
            throw new Error("Conflicting saved offline readings detected. No data was changed.");
        }
        list.replaceChildren();
        subscriberSelect.replaceChildren();
        let completed = 0;

        for (const subscriber of snapshot.subscribers) {
            if (!Number.isSafeInteger(subscriber.id) || subscriber.id <= 0 ||
                typeof subscriber.name !== "string" ||
                typeof subscriber.building !== "string" ||
                typeof subscriber.meter !== "string" ||
                !Number.isFinite(subscriber.previous)) {
                throw new Error("Offline subscriber information is invalid.");
            }
            if (baseline.has(subscriber.id) && newlySaved.has(subscriber.id)) {
                throw new Error("Conflicting readings detected. No data was changed.");
            }
            const reading = newlySaved.get(subscriber.id) || baseline.get(subscriber.id);
            if (reading) completed++;

            const item = document.createElement("li");
            const identity = document.createElement("div");
            const name = document.createElement("strong");
            const detail = document.createElement("small");
            const badge = document.createElement("span");
            name.textContent = subscriber.name;
            detail.textContent = `${subscriber.building} · Meter ${subscriber.meter}`;
            badge.textContent = newlySaved.has(subscriber.id)
                ? (lastKnownStatuses.get(reading.id) || "Encrypted · Awaiting import")
                : reading?.sync_status === "synced" ? "Synced at setup"
                : reading ? "Saved at setup" : "Needs reading";
            badge.className = "reading-badge";
            identity.append(name, detail);
            item.append(identity, badge);
            list.append(item);

            if (!reading) {
                const option = document.createElement("option");
                option.value = String(subscriber.id);
                option.textContent = `${subscriber.name} · ${subscriber.meter}`;
                subscriberSelect.append(option);
            }
        }
        progress.textContent = `${completed} / ${snapshot.subscribers.length} recorded`;
        recording.hidden = subscriberSelect.options.length === 0;
        recordingInfo.textContent = recording.hidden
            ? "All subscribers have readings. Existing recorded values are protected from replacement."
            : "New readings are encrypted and retained on this device until imported after reconnecting.";
        updatePrevious();
        password.value = "";
        form.hidden = true;
        secured.hidden = false;
    }

    form.addEventListener("submit", async event => {
        event.preventDefault();
        const phrase = password.value;
        const requestGeneration = ++generation;
        submit.disabled = true;
        try {
            if (!window.ReaderVault?.supported()) {
                throw new Error("Secure offline storage is unavailable in this browser.");
            }
            const records = await ReaderVault.list();
            if (!records.length) {
                throw new Error("Offline access is not set up. Connect and enable it in your Reader workspace.");
            }
            let unlocked = null;
            for (const record of records) {
                try {
                    unlocked = await ReaderVault.openSession(phrase, record);
                    break;
                } catch (_) { /* Try the next previously authorized route. */ }
            }
            if (!unlocked) {
                throw new Error("Unable to unlock saved route. Check the passphrase and 7-day limit.");
            }
            const entries = await ReaderVault.readOfflineEntries(unlocked);
            if (requestGeneration !== generation) return;
            const statuses = await loadLastKnownStatuses(unlocked, entries);
            if (requestGeneration !== generation) return;
            activeSession = unlocked;
            activeEntries = entries;
            lastKnownStatuses = statuses;
            show();
            status("Route unlocked. Lock it when finished.");
        } catch (error) {
            if (requestGeneration === generation) {
                lock();
                status(error.message || "Unable to unlock offline route.");
            }
        } finally {
            password.value = "";
            submit.disabled = false;
        }
    });

    readingForm.addEventListener("submit", async event => {
        event.preventDefault();
        if (!activeSession || secured.hidden) return;
        const requestGeneration = generation;
        const session = activeSession;
        saveButton.disabled = true;
        try {
            await ReaderVault.saveOfflineEntry(
                session, Number(subscriberSelect.value), currentInput.value, noteInput.value
            );
            if (requestGeneration !== generation) return;
            activeEntries = await ReaderVault.readOfflineEntries(session);
            if (requestGeneration !== generation) return;
            readingForm.reset();
            show();
            status("Reading saved encrypted on this device. Reconnect later to import and sync it.");
        } catch (error) {
            if (requestGeneration === generation) {
                status(error.message || "Reading was not saved. Review your input.");
            }
        } finally {
            saveButton.disabled = false;
        }
    });

    subscriberSelect.addEventListener("change", updatePrevious);
    lockButton.addEventListener("click", lock);
    document.addEventListener("visibilitychange", () => {
        if (document.hidden && !secured.hidden) lock();
    });
    status("Enter the offline passphrase you created while signed in.");
})();
