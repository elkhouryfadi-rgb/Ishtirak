
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <link rel="manifest" href="/reader.webmanifest">
    <title>Ishtirak | Mobile Reader</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #0F172A;
            --yellow: #F5B700;
            --background: #F6F5F1;
            --white: #FFFFFF;
            --muted: #475569;
            --border: #E2E8F0;
            --success: #15803D;
            --success-bg: #DCFCE7;
            --warning: #92400E;
            --warning-bg: #FEF3C7;
            --danger: #B91C1C;
            --danger-bg: #FEE2E2;
            --info: #1D4ED8;
            --info-bg: #DBEAFE;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--navy);
            font-family: "Inter", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        button:focus-visible,
        input:focus-visible,
        textarea:focus-visible {
            outline: 3px solid var(--info);
            outline-offset: 3px;
        }

        .app {
            max-width: 540px;
            margin: auto;
            min-height: 100vh;
        }

        .header {
            background: var(--navy);
            color: white;
            padding: 27px 22px 35px;
            border-radius: 0 0 25px 25px;
        }

        .topbar,
        .flex-between,
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .brand {
            color: var(--yellow);
            font-family: "Space Grotesk", sans-serif;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .brand span {
            color: white;
        }

        .demo-label {
            font-size: 10px;
            border: 1px solid #475569;
            border-radius: 30px;
            padding: 7px 10px;
            color: #CBD5E1;
            font-weight: 600;
        }

        .eyebrow {
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #CBD5E1;
            font-size: 11px;
            font-weight: 700;
            margin-top: 32px;
        }

        h1, h2, .big-number, .detail-number,
        .consumption-number {
            font-family: "Space Grotesk", sans-serif;
        }

        h1 {
            font-size: clamp(27px, 7vw, 36px);
            letter-spacing: -1.1px;
            margin: 9px 0;
            line-height: 1.13;
        }

        .header-description {
            color: #CBD5E1;
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }

        main {
            padding: 20px 16px 50px;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 13px;
        }

        .label {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .big-number {
            font-size: 34px;
            font-weight: 700;
            letter-spacing: -1.5px;
        }

        .progress {
            height: 9px;
            border-radius: 30px;
            background: var(--border);
            overflow: hidden;
            margin: 17px 0 12px;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: var(--yellow);
            transition: width .3s ease;
        }

        .primary-button {
            display: block;
            width: 100%;
            min-height: 50px;
            margin-top: 20px;
            border: none;
            border-radius: 12px;
            background: var(--yellow);
            color: var(--navy);
            font-size: 14px;
            font-weight: 700;
            text-align: center;
        }

        .primary-button:disabled {
            opacity: .65;
            cursor: not-allowed;
        }

        .section-heading {
            margin: 28px 0 14px;
        }

        .section-heading h2 {
            font-size: 20px;
            margin: 0;
        }

        .search-input,
        .reading-input,
        .note-input {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            padding: 15px 14px;
            color: var(--navy);
        }

        .search-input {
            font-size: 14px;
            margin-bottom: 15px;
        }

        .subscriber {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            text-align: left;
            color: var(--navy);
        }

        .subscriber:active {
            transform: scale(.99);
        }

        .subscriber-info {
            min-width: 0;
        }

        .subscriber-name {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .subscriber-location {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .badge {
            font-size: 11px;
            font-weight: 700;
            padding: 8px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .badge-pending {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .badge-saved {
            background: var(--success-bg);
            color: var(--success);
        }

        .connection {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 12px;
            padding: 13px 14px;
            margin-bottom: 12px;
        }

        .connection-online {
            background: var(--info-bg);
            color: var(--info);
        }

        .connection-offline {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .connection-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        .offline-ready {
            font-size: 12px;
            color: var(--muted);
            padding: 2px 4px 13px;
        }

        .back-button {
            background: transparent;
            border: none;
            color: var(--muted);
            padding: 12px 0;
            font-size: 13px;
            font-weight: 600;
        }

        .reading-title {
            font-size: 27px;
            letter-spacing: -.8px;
            margin: 14px 0 7px;
        }

        .reading-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: 24px 0 18px;
        }

        .detail-box {
            border-radius: 14px;
            background: white;
            border: 1px solid var(--border);
            padding: 15px;
        }

        .detail-number {
            font-weight: 700;
            font-size: 25px;
            margin-top: 7px;
        }

        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .reading-input {
            font-family: "Space Grotesk", sans-serif;
            font-size: 28px;
            font-weight: 700;
        }

        .note-input {
            min-height: 90px;
            resize: vertical;
            font-size: 13px;
        }

        .consumption-card {
            margin-top: 17px;
            background: var(--navy);
            border-radius: 16px;
            padding: 20px;
            color: white;
        }

        .consumption-number {
            font-size: 31px;
            font-weight: 700;
            margin-top: 7px;
        }

        .message {
            padding: 13px 14px;
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 15px;
        }

        .message-warning {
            background: var(--warning-bg);
            color: var(--warning);
        }

        .message-error {
            background: var(--danger-bg);
            color: var(--danger);
        }

        .message-success {
            background: var(--success-bg);
            color: var(--success);
        }

        .hint {
            text-align: center;
            font-size: 11px;
            color: var(--muted);
            line-height: 1.7;
            margin-top: 22px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: var(--muted);
            font-size: 13px;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 380px) {
            .header {
                padding-left: 18px;
                padding-right: 18px;
            }

            main {
                padding-left: 12px;
                padding-right: 12px;
            }
        }
    </style>
</head>

<body>
<div class="app">

    <header class="header">
        <div class="topbar">
            <div class="brand">ishtirak<span>.</span></div>
            <span class="demo-label">READER DEMO</span>
        </div>

        <div class="eyebrow">Your workspace · Route A</div>

        <h1 id="page-title">Ready for your round?</h1>

        <p class="header-description" id="header-description">
            Your subscribers, readings, and progress in one place.
        </p>
    </header>

    <main>

        <section id="dashboard-screen">

            <div id="connection-status" class="connection connection-online">
                <span class="connection-dot"></span>
                <span id="connection-text">Checking connection...</span>
            </div>

            <div id="offline-ready-status" class="offline-ready"
                 role="status" aria-live="polite">
                Preparing offline access...
            </div>

            <div class="card">
                <div class="flex-between">
                    <div>
                        <div class="label">
                            Route A · Monthly progress
                        </div>
                        <div class="big-number" id="progress-number">
                            0 / 3
                        </div>
                    </div>

                    <span class="badge badge-pending" id="progress-badge">
                        Not started
                    </span>
                </div>

                <div class="progress">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>

                <div class="label" id="remaining-text">
                    3 subscribers remaining
                </div>

                <button class="primary-button" id="start-button" type="button">
                    Record a reading
                </button>
            </div>

            <div class="section-heading">
                <h2>My subscribers</h2>
                <span class="label" id="subscriber-count">
                    3 subscribers
                </span>
            </div>

            <input
                class="search-input"
                id="subscriber-search"
                type="search"
                placeholder="Search name, building, or meter..."
                aria-label="Search subscribers"
            >

            <div id="subscriber-list"></div>

            <p class="hint">
                Demo mode · Sample subscribers only<br>
                Readings are stored on this device, not sent to the server.
            </p>
        </section>

        <section id="reading-screen" class="hidden">

            <button class="back-button" id="back-button" type="button">
                ← Back to subscribers
            </button>

            <h2 class="reading-title" id="selected-name">
                Subscriber
            </h2>

            <p class="label" id="selected-location"></p>

            <div class="reading-details">
                <div class="detail-box">
                    <div class="label">Previous reading</div>
                    <div class="detail-number" id="previous-reading">
                        0.0
                    </div>
                    <div class="label">kWh</div>
                </div>

                <div class="detail-box">
                    <div class="label">Meter number</div>
                    <div class="detail-number"
                         style="font-size:19px"
                         id="meter-number">
                        M-001
                    </div>
                </div>
            </div>

            <form id="reading-form">
                <div class="card">
                    <label for="current-reading" class="field-label">
                        Current meter reading
                    </label>

                    <input
                        id="current-reading"
                        class="reading-input"
                        type="number"
                        min="0"
                        max="9999999.9"
                        step="0.1"
                        inputmode="decimal"
                        placeholder="0.0"
                        required
                    >

                    <div class="label" style="margin-top:10px">
                        Enter the number displayed on the electricity meter.
                    </div>

                    <div id="reading-warning"
                         class="message message-warning hidden">
                        This reading is lower than the previous reading.
                        Add an explanation to continue.
                    </div>

                    <div id="note-section"
                         class="hidden"
                         style="margin-top:18px">

                        <label for="reading-note" class="field-label">
                            Explanation
                        </label>

                        <textarea
                            id="reading-note"
                            class="note-input"
                            maxlength="255"
                            placeholder="Example: Meter was replaced"
                        ></textarea>
                    </div>
                </div>

                <div class="consumption-card">
                    <div class="label" style="color:#CBD5E1">
                        Calculated consumption
                    </div>
                    <div class="consumption-number" id="consumption-value">
                        0.0 kWh
                    </div>
                </div>

                <div id="form-message"
                     class="message message-error hidden"
                     role="alert"></div>

                <button class="primary-button"
                        id="save-button"
                        type="submit">
                    Save reading on this device
                </button>
            </form>

            <p class="hint">
                Local prototype · Readings remain pending until
                we connect the real synchronization API.
            </p>
        </section>

        <div id="success-message"
             class="message message-success hidden"
             role="status"></div>

    </main>
</div>

<script>
    "use strict";

    // DEMO DATA: replaced with API-01 when backend is ready.
    const subscribers = [
        {
            id: 1,
            name: "Test Subscriber 001",
            building: "Building A",
            meter: "M-001",
            previous: 1200.0
        },
        {
            id: 2,
            name: "Test Subscriber 002",
            building: "Building A",
            meter: "M-002",
            previous: 985.0
        },
        {
            id: 3,
            name: "Test Subscriber 003",
            building: "Building B",
            meter: "M-003",
            previous: 1540.0
        }
    ];

    const period = new Date().toISOString().slice(0, 7);

    let database = null;
    let savedReadings = new Map();
    let selectedSubscriber = null;

    function element(id) {
        return document.getElementById(id);
    }

    function show(id) {
        element(id).classList.remove("hidden");
    }

    function hide(id) {
        element(id).classList.add("hidden");
    }

    function formatValue(value) {
        return Number(value).toFixed(1);
    }

    // ---------------------------------------------------------
    // INDEXEDDB: SAME DATABASE AS OUR PREVIOUS VERSION
    // ---------------------------------------------------------

    function openDatabase() {
        return new Promise((resolve, reject) => {
            if (!window.indexedDB) {
                reject(new Error("IndexedDB is not available."));
                return;
            }

            const request = indexedDB.open(
                "ishtirak_reader_demo_v1",
                1
            );

            request.onupgradeneeded = () => {
                const db = request.result;

                if (!db.objectStoreNames.contains("readings")) {
                    db.createObjectStore("readings", {
                        keyPath: "id"
                    });
                }
            };

            request.onsuccess = () => resolve(request.result);

            request.onerror = () => reject(
                request.error || new Error("Database could not open.")
            );
        });
    }

    function loadReadings() {
        return new Promise((resolve, reject) => {
            const transaction = database.transaction(
                "readings",
                "readonly"
            );

            const request = transaction
                .objectStore("readings")
                .getAll();

            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    function storeReading(reading) {
        return new Promise((resolve, reject) => {
            const transaction = database.transaction(
                "readings",
                "readwrite"
            );

            transaction
                .objectStore("readings")
                .put(reading);

            transaction.oncomplete = () => resolve();

            transaction.onerror = () => reject(
                transaction.error || new Error("Saving failed.")
            );

            transaction.onabort = () => reject(
                transaction.error || new Error("Saving was cancelled.")
            );
        });
    }

    function readingKey(subscriberId) {
        return `${period}:${subscriberId}`;
    }

    function getReading(subscriberId) {
        return savedReadings.get(readingKey(subscriberId));
    }

    // ---------------------------------------------------------
    // CONNECTION & PROGRESS
    // ---------------------------------------------------------

    function updateConnection() {
        const status = element("connection-status");
        const text = element("connection-text");

        if (navigator.onLine) {
            status.className = "connection connection-online";
            text.textContent =
                "Browser online · Local demo (no server sync)";
        } else {
            status.className = "connection connection-offline";
            text.textContent =
                "Offline detected · Readings can still be saved locally";
        }
    }

    function updateProgress() {
        const completed = subscribers.filter(
            subscriber => getReading(subscriber.id)
        ).length;

        const total = subscribers.length;
        const remaining = total - completed;

        element("progress-number").textContent =
            `${completed} / ${total}`;

        element("progress-fill").style.width =
            `${(completed / total) * 100}%`;

        element("remaining-text").textContent =
            remaining === 0
                ? "All readings recorded on this device"
                : `${remaining} subscriber${remaining === 1 ? "" : "s"} remaining`;

        const badge = element("progress-badge");

        badge.textContent = completed === 0
            ? "Not started"
            : remaining === 0
                ? "Saved locally"
                : "In progress";

        badge.className = completed === total
            ? "badge badge-saved"
            : "badge badge-pending";

        element("start-button").textContent =
            remaining === 0
                ? "Review readings"
                : "Record a reading";
    }

    // ---------------------------------------------------------
    // SUBSCRIBER CARDS
    // ---------------------------------------------------------

    function createSubscriberCard(subscriber) {
        const reading = getReading(subscriber.id);

        const button = document.createElement("button");
        button.type = "button";
        button.className = "card subscriber";

        const info = document.createElement("div");
        info.className = "subscriber-info";

        const name = document.createElement("div");
        name.className = "subscriber-name";
        name.textContent = subscriber.name;

        const location = document.createElement("div");
        location.className = "subscriber-location";
        location.textContent =
            `${subscriber.building} · Meter ${subscriber.meter}`;

        info.append(name, location);

        const badge = document.createElement("span");
        badge.className = "badge badge-pending";
        badge.textContent = reading
            ? "Pending sync"
            : "Needs reading";

        button.append(info, badge);

        button.addEventListener("click", () => {
            openReading(subscriber);
        });

        return button;
    }

    function renderSubscribers() {
        const search = element("subscriber-search")
            .value
            .trim()
            .toLowerCase();

        const matching = subscribers.filter(subscriber =>
            `${subscriber.name} ${subscriber.building} ${subscriber.meter}`
                .toLowerCase()
                .includes(search)
        );

        const list = element("subscriber-list");
        list.replaceChildren();

        if (matching.length === 0) {
            const empty = document.createElement("div");
            empty.className = "card empty";
            empty.textContent = "No subscribers match your search.";
            list.append(empty);
            return;
        }

        matching.forEach(subscriber => {
            list.append(createSubscriberCard(subscriber));
        });
    }

    // ---------------------------------------------------------
    // SCREEN NAVIGATION
    // ---------------------------------------------------------

    function openDashboard() {
        selectedSubscriber = null;

        show("dashboard-screen");
        hide("reading-screen");

        element("page-title").textContent =
            "Ready for your round?";

        element("header-description").textContent =
            "Your subscribers, readings, and progress in one place.";

        updateConnection();
        updateProgress();
        renderSubscribers();

        window.scrollTo(0, 0);
    }

    function openReading(subscriber) {
        selectedSubscriber = subscriber;

        hide("dashboard-screen");
        hide("success-message");
        show("reading-screen");

        element("page-title").textContent =
            "Record a reading.";

        element("header-description").textContent =
            "One subscriber. One accurate reading.";

        element("selected-name").textContent = subscriber.name;
        element("selected-location").textContent = subscriber.building;

        element("previous-reading").textContent =
            formatValue(subscriber.previous);

        element("meter-number").textContent = subscriber.meter;

        const existing = getReading(subscriber.id);

        element("current-reading").value =
            existing ? existing.current_value : "";

        element("reading-note").value =
            existing ? existing.note : "";

        element("save-button").textContent =
            existing
                ? "Update local reading"
                : "Save reading on this device";

        hide("form-message");

        updateConsumption();
        window.scrollTo(0, 0);
    }

    // ---------------------------------------------------------
    // READING VALIDATION
    // ---------------------------------------------------------

    function updateConsumption() {
        if (!selectedSubscriber) return;

        const raw = element("current-reading").value;
        const value = Number(raw);

        const valid =
            raw !== "" &&
            Number.isFinite(value) &&
            value >= 0;

        const isLower =
            valid && value < selectedSubscriber.previous;

        element("consumption-value").textContent = valid
            ? `${formatValue(
                Math.max(value - selectedSubscriber.previous, 0)
              )} kWh`
            : "0.0 kWh";

        if (isLower) {
            show("reading-warning");
            show("note-section");
        } else {
            hide("reading-warning");
            hide("note-section");
        }
    }

    function showFormError(message) {
        const box = element("form-message");
        box.textContent = message;
        show("form-message");
    }

    async function saveReading(event) {
        event.preventDefault();
        hide("form-message");

        if (!selectedSubscriber) return;

        const raw = element("current-reading").value.trim();
        const value = Number(raw);
        const note = element("reading-note").value.trim();

        if (
            !/^\d{1,7}(\.\d)?$/.test(raw) ||
            !Number.isFinite(value) ||
            value > 9999999.9
        ) {
            showFormError(
                "Enter a valid, non-negative meter reading with at most one decimal place."
            );
            return;
        }

        const isLower = value < selectedSubscriber.previous;

        if (isLower && !note) {
            showFormError(
                "This reading is lower than the previous one. An explanation is required."
            );
            return;
        }

        if (!database) {
            showFormError(
                "Local storage is unavailable. The reading has not been saved."
            );
            return;
        }

        const oldReading = getReading(selectedSubscriber.id);

        if (!oldReading && !window.crypto?.randomUUID) {
            showFormError(
                "Secure ID generation is unavailable. The reading was not saved."
            );
            return;
        }

        const reading = {
            id: readingKey(selectedSubscriber.id),
            client_uuid:
                oldReading?.client_uuid || crypto.randomUUID(),
            subscriber_id: selectedSubscriber.id,
            period: period,
            previous_value: selectedSubscriber.previous,
            current_value: value,
            consumption_kwh: Math.max(
                value - selectedSubscriber.previous,
                0
            ),
            is_flagged: isLower,
            note: isLower ? note : "",
            recorded_at:
                oldReading?.recorded_at || new Date().toISOString(),
            sync_status: "pending"
        };

        const button = element("save-button");
        button.disabled = true;
        button.textContent = "Saving...";

        try {
            await storeReading(reading);

            savedReadings.set(reading.id, reading);

            openDashboard();

            element("success-message").textContent =
                "Reading saved on this device. It has not been sent to the server.";

            show("success-message");

        } catch (error) {
            console.error("Local reading save failed:", error);

            showFormError(
                "Unable to save this reading. Please try again."
            );
        } finally {
            button.disabled = false;
        }
    }

    // ---------------------------------------------------------
    // SERVICE WORKER: OFFLINE PAGE REOPENING
    // ---------------------------------------------------------

    async function registerOfflineSupport() {
        const indicator = element("offline-ready-status");

        if (
            !("serviceWorker" in navigator) ||
            !window.isSecureContext
        ) {
            indicator.textContent =
                "Offline reopening is unavailable in this browser.";
            return;
        }

        try {
            await navigator.serviceWorker.register(
                "/reader-sw.js",
                {
                    scope: "/reader"
                }
            );

            await navigator.serviceWorker.ready;

            const cache = await caches.open(
                "ishtirak-reader-shell-v1"
            );

            const savedPage = await cache.match("/reader");

            indicator.textContent = savedPage
                ? "✓ Offline reopening prepared · Demo page cached"
                : "Offline setup is still preparing. Refresh while online.";

        } catch (error) {
            console.error("Offline setup failed:", error);

            indicator.textContent =
                "Offline reopening setup failed. Local reading storage still works.";
        }
    }

    // ---------------------------------------------------------
    // START APPLICATION
    // ---------------------------------------------------------

    async function initialize() {
        updateConnection();

        try {
            database = await openDatabase();

            const readings = await loadReadings();

            savedReadings = new Map(
                readings
                    .filter(reading => reading.period === period)
                    .map(reading => [reading.id, reading])
            );

        } catch (error) {
            console.error("Reader storage unavailable:", error);

            element("connection-status").className =
                "connection connection-offline";

            element("connection-text").textContent =
                "Local storage unavailable · Saving is disabled";
        }

        updateProgress();
        renderSubscribers();
    }

    element("subscriber-search").addEventListener(
        "input",
        renderSubscribers
    );

    element("start-button").addEventListener("click", () => {
        const next = subscribers.find(
            subscriber => !getReading(subscriber.id)
        ) || subscribers[0];

        openReading(next);
    });

    element("back-button").addEventListener(
        "click",
        openDashboard
    );

    element("current-reading").addEventListener(
        "input",
        updateConsumption
    );

    element("reading-form").addEventListener(
        "submit",
        saveReading
    );

    window.addEventListener("online", updateConnection);
    window.addEventListener("offline", updateConnection);

    initialize();

    window.addEventListener("load", registerOfflineSupport);
</script>
</body>
</html>
