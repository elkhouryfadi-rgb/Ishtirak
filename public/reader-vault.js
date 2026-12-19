"use strict";

// Offline data stays encrypted; the unlock phrase never gets saved.
(() => {
    const NAME = "ishtirak_reader_offline_v1";
    const STORE = "vaults";
    const ENTRY_STORE = "entries";
    const VERSION = 1;
    const DB_VERSION = 2;
    const ITERATIONS = 310000;
    const MIN_LENGTH = 12;
    const MAX_LENGTH = 128;
    const LIFETIME_MS = 7 * 24 * 60 * 60 * 1000;
    const utf8 = new TextEncoder();
    const decoder = new TextDecoder();

    function supported() {
        return !!(self.isSecureContext && self.indexedDB && self.crypto?.subtle && self.crypto?.getRandomValues);
    }

    function openDb() {
        return new Promise((resolve, reject) => {
            if (!supported()) {
                reject(new Error("Secure offline storage is unavailable on this device."));
                return;
            }
            const request = indexedDB.open(NAME, DB_VERSION);
            request.onupgradeneeded = () => {
                const db = request.result;
                if (!db.objectStoreNames.contains(STORE)) {
                    db.createObjectStore(STORE, { keyPath: "reader_id" });
                }
                if (!db.objectStoreNames.contains(ENTRY_STORE)) {
                    db.createObjectStore(ENTRY_STORE, { keyPath: "id" });
                }
            };
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error || new Error("Offline storage could not open."));
            request.onblocked = () => reject(new Error("Close other Reader tabs and try again."));
        });
    }

    async function transact(mode, operation, storeName = STORE) {
        const db = await openDb();
        try {
            return await new Promise((resolve, reject) => {
                let tx;
                try {
                    tx = db.transaction(storeName, mode);
                } catch (error) {
                    reject(error);
                    return;
                }
                const request = operation(tx.objectStore(storeName));
                let result;
                request.onsuccess = () => { result = request.result; };
                request.onerror = () => reject(request.error || new Error("Offline storage failed."));
                tx.oncomplete = () => resolve(result);
                tx.onabort = () => reject(tx.error || new Error("Offline storage transaction stopped."));
                tx.onerror = () => reject(tx.error || new Error("Offline storage transaction failed."));
            });
        } finally {
            db.close();
        }
    }

    function get(readerId) {
        if (!Number.isSafeInteger(readerId) || readerId <= 0) {
            return Promise.reject(new Error("Invalid Reader account."));
        }
        return transact("readonly", store => store.get(readerId));
    }

    function list() {
        return transact("readonly", store => store.getAll());
    }

    async function derive(passphrase, salt, iterations) {
        const source = await crypto.subtle.importKey(
            "raw", utf8.encode(passphrase), "PBKDF2", false, ["deriveKey"]
        );
        return crypto.subtle.deriveKey(
            { name: "PBKDF2", salt, iterations, hash: "SHA-256" },
            source,
            { name: "AES-GCM", length: 256 },
            false,
            ["encrypt", "decrypt"]
        );
    }

    function bytes(input, length) {
        if (!Array.isArray(input) || input.length !== length ||
            !input.every(n => Number.isInteger(n) && n >= 0 && n <= 255)) {
            throw new Error("Encrypted offline data is damaged or invalid.");
        }
        return Uint8Array.from(input);
    }

    async function create(passphrase, snapshot) {
        if (typeof passphrase !== "string" ||
            passphrase.length < MIN_LENGTH || passphrase.length > MAX_LENGTH) {
            throw new Error("Use a separate offline passphrase of 12–128 characters.");
        }
        if (!snapshot || !Number.isSafeInteger(snapshot.reader_id) || snapshot.reader_id <= 0 ||
            typeof snapshot.period !== "string" ||
            !/^\d{4}-(0[1-9]|1[0-2])$/.test(snapshot.period) ||
            !Array.isArray(snapshot.subscribers) || !Array.isArray(snapshot.readings)) {
            throw new Error("The Reader route is not ready for offline setup.");
        }
        if (await get(snapshot.reader_id)) {
            throw new Error("Offline access is already configured. Existing data was not replaced.");
        }
        const salt = crypto.getRandomValues(new Uint8Array(16));
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const key = await derive(passphrase, salt, ITERATIONS);
        const plaintext = utf8.encode(JSON.stringify({
            ...snapshot,
            kind: "ishtirak-reader-snapshot-v1"
        }));
        const ciphertext = await crypto.subtle.encrypt(
            { name: "AES-GCM", iv }, key, plaintext
        );
        const record = {
            reader_id: snapshot.reader_id,
            version: VERSION,
            iterations: ITERATIONS,
            created_at: Date.now(),
            salt: Array.from(salt),
            iv: Array.from(iv),
            ciphertext
        };
        // add(), not put(): never overwrite pending offline work.
        await transact("readwrite", store => store.add(record));
        return record;
    }

    // hon mnjadded offline access bas, bala ma n2arrib 3al readings
    async function renew(passphrase, snapshot) {
        if (typeof passphrase !== "string" ||
            passphrase.length < MIN_LENGTH || passphrase.length > MAX_LENGTH ||
            !snapshot || !Number.isSafeInteger(snapshot.reader_id) || snapshot.reader_id <= 0 ||
            typeof snapshot.route_name !== "string" ||
            !Array.isArray(snapshot.subscribers) || !Array.isArray(snapshot.readings) ||
            typeof snapshot.period !== "string") {
            throw new Error("Invalid offline renewal request. Nothing changed.");
        }

        // mnet2akkad men el session w route men el server
        const response = await fetch("/api/reader/route", {
            credentials: "same-origin", cache: "no-store",
            headers: { "Accept": "application/json" }
        });
        if (!response.ok) {
            throw new Error("Sign in and reconnect before renewing offline access.");
        }
        const live = await response.json();
        if (live.reader_id !== snapshot.reader_id || live.period !== snapshot.period ||
            live.route?.name !== snapshot.route_name || !Array.isArray(live.subscribers) ||
            live.subscribers.length !== snapshot.subscribers.length) {
            throw new Error("Assigned route changed. Renewal paused; saved readings remain intact.");
        }
        const liveMap = new Map(live.subscribers.map(item => [item.id, item]));
        if (liveMap.size !== live.subscribers.length ||
            snapshot.subscribers.some(item => {
                const current = liveMap.get(item.id);
                return !current || current.name !== item.name ||
                    current.building !== item.building || current.meter !== item.meter ||
                    Number(current.previous) !== item.previous;
            })) {
            throw new Error("Subscriber assignment changed. Renewal paused; saved readings remain intact.");
        }

        const old = await get(snapshot.reader_id);
        if (!old || old.version !== VERSION || old.iterations !== ITERATIONS ||
            !Number.isSafeInteger(old.created_at) ||
            old.created_at > Date.now() + 5 * 60 * 1000 ||
            !(old.ciphertext instanceof ArrayBuffer)) {
            throw new Error("The saved offline route is missing or invalid. Nothing changed.");
        }
        const salt = bytes(old.salt, 16);
        const key = await derive(passphrase, salt, ITERATIONS);
        let previous;
        try {
            const content = await crypto.subtle.decrypt(
                { name: "AES-GCM", iv: bytes(old.iv, 12) }, key, old.ciphertext
            );
            previous = JSON.parse(decoder.decode(content));
        } catch (_) {
            throw new Error("Incorrect offline passphrase or damaged vault. Nothing changed.");
        }
        if (previous.kind !== "ishtirak-reader-snapshot-v1" ||
            previous.reader_id !== snapshot.reader_id ||
            previous.period !== snapshot.period ||
            previous.route_name !== snapshot.route_name ||
            !Array.isArray(previous.subscribers) ||
            !Array.isArray(previous.readings) ||
            previous.subscribers.length !== snapshot.subscribers.length ||
            previous.subscribers.some(item => {
                const assigned = snapshot.subscribers.find(next => next.id === item.id);
                return !assigned || assigned.meter !== item.meter ||
                    assigned.previous !== item.previous;
            })) {
            throw new Error("Route or billing period changed. Renewal paused to protect existing readings.");
        }

        // nafs el key, el readings byedallo ma7fouzin
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const ciphertext = await crypto.subtle.encrypt(
            { name: "AES-GCM", iv }, key,
            utf8.encode(JSON.stringify(previous))
        );
        const next = { ...old, iv: Array.from(iv), ciphertext, created_at: Date.now() };
        const db = await openDb();
        try {
            await new Promise((resolve, reject) => {
                const tx = db.transaction(STORE, "readwrite");
                const store = tx.objectStore(STORE);
                const check = store.get(snapshot.reader_id);
                check.onsuccess = () => {
                    const current = check.result;
                    if (!current || current.created_at !== old.created_at ||
                        JSON.stringify(current.iv) !== JSON.stringify(old.iv) ||
                        JSON.stringify(current.salt) !== JSON.stringify(old.salt)) {
                        tx.abort();
                        return;
                    }
                    store.put(next);
                };
                tx.oncomplete = () => resolve();
                tx.onabort = () => reject(new Error("Offline vault changed in another tab. Renewal stopped."));
                tx.onerror = () => reject(tx.error || new Error("Offline renewal failed."));
            });
        } finally {
            db.close();
        }
        return next;
    }

    async function unlock(passphrase, record) {
        if (typeof passphrase !== "string" || !passphrase || !record ||
            record.version !== VERSION || record.iterations !== ITERATIONS ||
            !Number.isSafeInteger(record.reader_id) || record.reader_id <= 0 ||
            !Number.isSafeInteger(record.created_at) ||
            record.created_at > Date.now() + 5 * 60 * 1000 ||
            Date.now() - record.created_at > LIFETIME_MS ||
            !(record.ciphertext instanceof ArrayBuffer)) {
            throw new Error("Offline access expired or the saved data is invalid. Reconnect for help.");
        }
        const salt = bytes(record.salt, 16);
        const iv = bytes(record.iv, 12);
        try {
            const key = await derive(passphrase, salt, ITERATIONS);
            const result = await crypto.subtle.decrypt(
                { name: "AES-GCM", iv }, key, record.ciphertext
            );
            const data = JSON.parse(decoder.decode(result));
            if (data.kind !== "ishtirak-reader-snapshot-v1" ||
                data.reader_id !== record.reader_id ||
                typeof data.route_name !== "string" ||
                !/^\d{4}-(0[1-9]|1[0-2])$/.test(data.period) ||
                !Array.isArray(data.subscribers) ||
                !Array.isArray(data.readings)) {
                throw new Error("Offline data verification failed.");
            }
            return data;
        } catch (_) {
            throw new Error("Incorrect offline passphrase or invalid saved data.");
        }
    }


    function checkSession(session) {
        if (!session || !session.snapshot ||
            !Number.isSafeInteger(session.reader_id) || session.reader_id <= 0 ||
            session.reader_id !== session.snapshot.reader_id ||
            typeof session.period !== "string" || session.period !== session.snapshot.period ||
            !Number.isSafeInteger(session.created_at) ||
            session.created_at > Date.now() + 5 * 60 * 1000 ||
            Date.now() - session.created_at > LIFETIME_MS) {
            throw new Error("Offline authorization expired. Reconnect to renew access.");
        }
    }

    // Nonextractable in-memory encryption key; never save the passphrase.
    async function openSession(passphrase, record) {
        const snapshot = await unlock(passphrase, record);
        const key = await derive(passphrase, bytes(record.salt, 16), record.iterations);
        return Object.freeze({
            reader_id: record.reader_id,
            period: snapshot.period,
            created_at: record.created_at,
            snapshot,
            key
        });
    }

    async function readOfflineEntries(session) {
        checkSession(session);
        const records = await transact("readonly", store => store.getAll(), ENTRY_STORE);
        const result = [];
        for (const record of records) {
            if (record.reader_id !== session.reader_id || record.period !== session.period) continue;
            if (record.version !== VERSION ||
                !Number.isSafeInteger(record.subscriber_id) || record.subscriber_id <= 0 ||
                record.id !== `${record.reader_id}:${record.period}:${record.subscriber_id}` ||
                !(record.ciphertext instanceof ArrayBuffer)) {
                throw new Error("Saved offline reading failed verification. No data was changed.");
            }
            let reading;
            try {
                const plaintext = await crypto.subtle.decrypt({
                    name: "AES-GCM",
                    iv: bytes(record.iv, 12),
                    additionalData: utf8.encode(record.id)
                }, session.key, record.ciphertext);
                reading = JSON.parse(decoder.decode(plaintext));
            } catch (_) {
                throw new Error("An encrypted offline reading could not be verified. No data was changed.");
            }
            if (reading.kind !== "ishtirak-reader-offline-entry-v1" ||
                reading.id !== record.id || reading.reader_id !== record.reader_id ||
                reading.period !== record.period ||
                reading.subscriber_id !== record.subscriber_id ||
                reading.sync_status !== "pending" ||
                reading.sync_attempted !== false ||
                !/^[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}$/i.test(reading.client_uuid)) {
                throw new Error("Offline reading verification failed. No data was changed.");
            }
            const { kind, ...entry } = reading;
            result.push(entry);
        }
        return result;
    }

    // Immutable encrypted entry: no overwrites, no sync attempts offline.
    async function saveOfflineEntry(session, subscriberId, rawValue, rawNote) {
        checkSession(session);
        if (!Number.isSafeInteger(subscriberId) || subscriberId <= 0) {
            throw new Error("Choose a valid subscriber.");
        }
        const subscriber = session.snapshot.subscribers.find(item => item.id === subscriberId);
        if (!subscriber || !Number.isFinite(subscriber.previous) || subscriber.previous < 0) {
            throw new Error("Subscriber details are invalid; nothing was saved.");
        }
        if (session.snapshot.readings.some(item => item.subscriber_id === subscriberId && item.period === session.period)) {
            throw new Error("This subscriber already has a reading. Existing readings cannot be replaced offline.");
        }
        if (typeof rawValue !== "string" || !/^\d{1,7}(?:\.\d)?$/.test(rawValue.trim())) {
            throw new Error("Enter a valid reading with at most one decimal place.");
        }
        const value = Number(rawValue.trim());
        if (!Number.isFinite(value) || value > 9999999.9) {
            throw new Error("Meter value is outside the accepted range.");
        }
        const note = typeof rawNote === "string" ? rawNote.trim() : "";
        if (note.length > 255) {
            throw new Error("The explanation must be 255 characters or fewer.");
        }
        const isLower = value < subscriber.previous;
        if (isLower && !note) {
            throw new Error("This reading is below the previous value. Add an explanation.");
        }
        if (typeof crypto.randomUUID !== "function") {
            throw new Error("Secure reading identifiers are unavailable.");
        }
        const id = `${session.reader_id}:${session.period}:${subscriberId}`;
        const reading = {
            id,
            reader_id: session.reader_id,
            client_uuid: crypto.randomUUID(),
            subscriber_id: subscriberId,
            period: session.period,
            previous_value: subscriber.previous,
            current_value: value,
            consumption_kwh: Math.max(value - subscriber.previous, 0),
            is_flagged: isLower,
            note: isLower ? note : "",
            recorded_at: new Date().toISOString(),
            sync_status: "pending",
            sync_attempted: false
        };
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const ciphertext = await crypto.subtle.encrypt({
            name: "AES-GCM", iv, additionalData: utf8.encode(id)
        }, session.key, utf8.encode(JSON.stringify({
            ...reading, kind: "ishtirak-reader-offline-entry-v1"
        })));
        const record = {
            id, reader_id: session.reader_id, period: session.period,
            subscriber_id: subscriberId, version: VERSION,
            created_at: Date.now(), iv: Array.from(iv), ciphertext
        };
        try {
            await transact("readwrite", store => store.add(record), ENTRY_STORE);
        } catch (error) {
            if (error?.name === "ConstraintError" || error?.message === "ConstraintError") {
                throw new Error("This subscriber already has a saved offline reading. It was not overwritten.");
            }
            throw error;
        }
        return reading;
    }

    self.ReaderVault = Object.freeze({ supported, get, list, create, renew, unlock, openSession, readOfflineEntries, saveOfflineEntry });
})();
