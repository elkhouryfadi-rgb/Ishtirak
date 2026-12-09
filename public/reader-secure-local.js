"use strict";
// hon l queue encrypted w l key bel memory bas
(() => {
    const ITERATIONS = 310000;
    const UTF8 = new TextEncoder();
    const DECODER = new TextDecoder();
    const META_ID = "current";
    const SECURE_STORE = "readings_protected";
    const META_STORE = "encryption_meta";
    const LEGACY_STORE = "readings";
    const VERSION = 1;

    function supported() {
        return !!(self.isSecureContext && self.crypto?.subtle && self.crypto?.getRandomValues && self.indexedDB);
    }

    function validatePhrase(phrase) {
        if (typeof phrase !== "string" || phrase.length < 12 || phrase.length > 128) {
            throw new Error("Use a local protection passphrase of 12–128 characters.");
        }
    }

    function validReader(readerId) {
        if (!Number.isSafeInteger(readerId) || readerId <= 0) {
            throw new Error("Reader account is invalid.");
        }
    }

    function read(db, storeName, key = null) {
        return new Promise((resolve, reject) => {
            const tx = db.transaction(storeName, "readonly");
            const req = key === null ? tx.objectStore(storeName).getAll() : tx.objectStore(storeName).get(key);
            let result;
            req.onsuccess = () => { result = req.result; };
            tx.oncomplete = () => resolve(result);
            tx.onerror = () => reject(tx.error || new Error("Local data cannot be read."));
            tx.onabort = () => reject(tx.error || new Error("Local data read was interrupted."));
        });
    }

    function bytes(input, size) {
        if (!Array.isArray(input) || input.length !== size ||
            !input.every(n => Number.isInteger(n) && n >= 0 && n <= 255)) {
            throw new Error("Protected local data is invalid.");
        }
        return Uint8Array.from(input);
    }

    async function keyFor(phrase, salt, iterations = ITERATIONS) {
        const source = await crypto.subtle.importKey("raw", UTF8.encode(phrase), "PBKDF2", false, ["deriveKey"]);
        return crypto.subtle.deriveKey(
            { name: "PBKDF2", salt, iterations, hash: "SHA-256" },
            source,
            { name: "AES-GCM", length: 256 },
            false,
            ["encrypt", "decrypt"]
        );
    }

    function checkReading(reading, readerId) {
        if (!reading || typeof reading !== "object" ||
            typeof reading.id !== "string" ||
            !/^\d+:\d{4}-(0[1-9]|1[0-2]):\d+$/.test(reading.id) ||
            reading.reader_id !== readerId ||
            !Number.isSafeInteger(reading.subscriber_id) || reading.subscriber_id <= 0 ||
            reading.id !== `${readerId}:${reading.period}:${reading.subscriber_id}` ||
            typeof reading.client_uuid !== "string" ||
            !/^[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}$/i.test(reading.client_uuid) ||
            !["pending", "synced"].includes(reading.sync_status)) {
            throw new Error("An existing reading is invalid. Encryption stopped without modifying it.");
        }
    }

    async function encrypt(key, readerId, reading) {
        checkReading(reading, readerId);
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const ciphertext = await crypto.subtle.encrypt({
            name: "AES-GCM", iv,
            additionalData: UTF8.encode(`reader:${readerId}:entry:${reading.id}`)
        }, key, UTF8.encode(JSON.stringify(reading)));
        return { id: reading.id, reader_id: readerId, iv: Array.from(iv), ciphertext, version: VERSION };
    }

    async function decrypt(key, readerId, record) {
        if (!record || record.reader_id !== readerId || record.version !== VERSION ||
            typeof record.id !== "string" || !(record.ciphertext instanceof ArrayBuffer)) {
            throw new Error("Protected reading has invalid metadata.");
        }
        const plaintext = await crypto.subtle.decrypt({
            name: "AES-GCM", iv: bytes(record.iv, 12),
            additionalData: UTF8.encode(`reader:${readerId}:entry:${record.id}`)
        }, key, record.ciphertext);
        const reading = JSON.parse(DECODER.decode(plaintext));
        checkReading(reading, readerId);
        if (reading.id !== record.id) throw new Error("Protected reading ID did not match.");
        return reading;
    }

    async function metadata(db) {
        return read(db, META_STORE, META_ID);
    }

    async function unlock(db, readerId, passphrase) {
        validReader(readerId);
        validatePhrase(passphrase);
        const meta = await metadata(db);
        if (!meta || meta.reader_id !== readerId || meta.version !== VERSION ||
            meta.iterations !== ITERATIONS || !(meta.ciphertext instanceof ArrayBuffer)) {
            throw new Error("Local protection is not configured for this Reader.");
        }
        const key = await keyFor(passphrase, bytes(meta.salt, 16), meta.iterations);
        try {
            const known = await crypto.subtle.decrypt({
                name: "AES-GCM", iv: bytes(meta.iv, 12),
                additionalData: UTF8.encode(`reader:${readerId}:verify`)
            }, key, meta.ciphertext);
            if (DECODER.decode(known) !== `reader-secure-local-v1:${readerId}`) {
                throw new Error("Incorrect local protection passphrase.");
            }
            const records = await read(db, SECURE_STORE);
            const readings = [];
            for (const record of records) readings.push(await decrypt(key, readerId, record));
            const legacy = await read(db, LEGACY_STORE);
            if (legacy.length) {
                throw new Error("Old unencrypted records remain. Stop and review; nothing changed.");
            }
            return { key, readerId, readings };
        } catch (error) {
            throw new Error(error?.message?.includes("Old unencrypted")
                ? error.message
                : "Unable to unlock protected local readings. Check the passphrase or backup.");
        }
    }

    async function migrate(db, readerId, passphrase) {
        if (!supported()) throw new Error("Browser encryption is unavailable.");
        validReader(readerId);
        validatePhrase(passphrase);
        if (await metadata(db)) throw new Error("Local protection is already set up. Unlock instead.");
        const old = await read(db, LEGACY_STORE);
        for (const item of old) checkReading(item, readerId);
        const duplicateIds = new Set(old.map(item => item.id));
        if (duplicateIds.size !== old.length) throw new Error("Duplicate local records. Migration stopped.");
        const existingSecure = await read(db, SECURE_STORE);
        if (existingSecure.length) throw new Error("Unexpected protected records. Migration stopped.");
        const salt = crypto.getRandomValues(new Uint8Array(16));
        const key = await keyFor(passphrase, salt);
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const ciphertext = await crypto.subtle.encrypt({
            name: "AES-GCM", iv,
            additionalData: UTF8.encode(`reader:${readerId}:verify`)
        }, key, UTF8.encode(`reader-secure-local-v1:${readerId}`));
        const meta = {
            id: META_ID, reader_id: readerId, version: VERSION, iterations: ITERATIONS,
            salt: Array.from(salt), iv: Array.from(iv), ciphertext
        };
        const encrypted = [];
        for (const item of old) {
            const entry = await encrypt(key, readerId, item);
            const verified = await decrypt(key, readerId, entry);
            if (JSON.stringify(verified) !== JSON.stringify(item)) {
                throw new Error("Encrypted copy failed verification. Nothing was modified.");
            }
            encrypted.push(entry);
        }
        await new Promise((resolve, reject) => {
            const tx = db.transaction([LEGACY_STORE, SECURE_STORE, META_STORE], "readwrite");
            const oldStore = tx.objectStore(LEGACY_STORE);
            const secureStore = tx.objectStore(SECURE_STORE);
            const metaStore = tx.objectStore(META_STORE);
            let started = false;
            const original = oldStore.getAll();
            original.onsuccess = () => {
                if (started) return;
                started = true;
                const current = original.result;
                if (JSON.stringify(current) !== JSON.stringify(old)) {
                    tx.abort();
                    return;
                }
                const existing = secureStore.count();
                existing.onsuccess = () => {
                    if (existing.result !== 0) { tx.abort(); return; }
                    const previousMeta = metaStore.get(META_ID);
                    previousMeta.onsuccess = () => {
                        if (previousMeta.result) { tx.abort(); return; }
                        for (const entry of encrypted) secureStore.add(entry);
                        metaStore.add(meta);
                        oldStore.clear();
                    };
                };
            };
            tx.oncomplete = resolve;
            tx.onabort = () => reject(new Error("Local storage changed during migration; nothing was replaced."));
            tx.onerror = () => reject(tx.error || new Error("Local encryption migration failed."));
        });
        // mnet2akkad ma dayya3na wala reading
        const unlocked = await unlock(db, readerId, passphrase);
        if (JSON.stringify(unlocked.readings) !== JSON.stringify(old)) {
            throw new Error("Protected storage verification failed. Keep your downloaded backup.");
        }
        return unlocked;
    }

    async function put(db, session, reading) {
        if (!session?.key || !Number.isSafeInteger(session.readerId)) throw new Error("Unlock local storage first.");
        const encrypted = await encrypt(session.key, session.readerId, reading);
        await new Promise((resolve, reject) => {
            const tx = db.transaction(SECURE_STORE, "readwrite");
            tx.objectStore(SECURE_STORE).put(encrypted);
            tx.oncomplete = resolve;
            tx.onabort = () => reject(tx.error || new Error("Protected reading save failed."));
            tx.onerror = () => reject(tx.error || new Error("Protected reading save failed."));
        });
    }

    async function addBatch(db, session, readings) {
        if (!session?.key || !Number.isSafeInteger(session.readerId)) throw new Error("Unlock local storage first.");
        const encrypted = [];
        for (const reading of readings) encrypted.push(await encrypt(session.key, session.readerId, reading));
        await new Promise((resolve, reject) => {
            const tx = db.transaction(SECURE_STORE, "readwrite");
            for (const record of encrypted) tx.objectStore(SECURE_STORE).add(record);
            tx.oncomplete = resolve;
            tx.onabort = () => reject(new Error("Protected import stopped. Existing readings untouched."));
            tx.onerror = () => reject(tx.error || new Error("Protected import stopped."));
        });
    }

    self.ReaderSecureLocal = Object.freeze({ supported, metadata, migrate, unlock, put, addBatch });
})();
