<?php
declare(strict_types=1);
// Zentrale Admin-Seite: steuert Seitenleiste (Kästen an/aus, Reihenfolge), Menü
// (Seiten ein-/ausblenden), Startseite und den Style für alle. Außerdem die
// offenen Platz-Anfragen der Netzje und die Benutzerverwaltung (Konten, Admins) –
// der frühere Adminbereich im Kalender ist seit 2.29.0 hier aufgegangen.
// Daten: api.php?action=site_settings (lesen), admin_save_features (speichern),
// netzje / admin_netzje_request (Anfragen), bootstrap (Benutzerliste),
// admin_create_user / admin_update_user / admin_delete_user / admin_save_settings, admin_cleanup (Daten aufräumen),
// donations / admin_save_donations (Spenden gegen die Serverkosten, alles von Hand eingetragen).
// Nur Admins sehen die Einstellungen;
// die API prüft die Rechte bei jedem Speichern selbst.
require __DIR__ . '/includes/bootstrap.php';
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1c1f25">
    <meta name="robots" content="noindex">
    <title>Admin — Kellerkinder</title>
    <link rel="icon" href="assets/kellerkinder-logo.svg?v=<?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="assets/app-icon-180.png?v=<?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@500;600;700;800;900&family=Open+Sans:wght@400;600;700&family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">
    <?php require __DIR__ . '/includes/styles.php'; ?>
    <?php require __DIR__ . '/includes/arena-styles.php'; ?>
    <?php require __DIR__ . '/includes/navi-styles.php'; ?>
</head>
<body data-theme="default">

<?php
$activeNav = 'admin';
$pageKicker = 'Admin';
$pageTitle = 'Adminbereich';
$pageLead = 'Zentrale Schalter für Seitenleiste, Menü, Home und Kalender, die offenen Netzje-Anfragen, Spenden, Benutzer und das Aufräumen der Daten.';
$showInstall = false;
require __DIR__ . '/includes/site-header.php';
?>

<main class="page-shell">

    <div id="adminGate" class="admin-panel">
        <p class="widget-loading">Wird geladen …</p>
    </div>

    <div id="adminContent" hidden>
        <section class="admin-panel" id="netzjePanel">
            <div class="admin-panel-head">
                <h2 class="section-title"><span class="accent">Netzje</span> Anfragen</h2>
                <a class="secondary-button" href="netzje.php">Zur Netzje</a>
            </div>
            <div id="netzjeRequests"><p class="widget-loading">Wird geladen …</p></div>
        </section>

        <section class="admin-panel" id="hotsPanel">
            <div class="admin-panel-head">
                <h2 class="section-title"><span class="accent">Heroes</span> of the Storm – Builds</h2>
                <a class="primary-button" href="admin-builds.php">Builds verwalten</a>
            </div>
            <p class="admin-help">Deine eigenen Builds je Held. Der Discord-Bot gibt sie mit <code>/hotsbuild</code> aus, wenn jemand nach einem Helden fragt.</p>
        </section>

        <section class="admin-panel" id="spenden">
            <div class="admin-panel-head">
                <h2 class="section-title"><span class="accent">Spenden</span> für die Serverkosten</h2>
                <a class="secondary-button" href="gameserver.php#spenden">Zur Anzeige</a>
            </div>
            <p class="admin-help">Fortschrittsbalken über den Servern auf der Server-Seite und als Kasten „Spenden (Serverkosten)“ in der Seitenleiste (wo er erscheint, stellst du unten bei „Seitenleiste“ ein). Kosten und eingegangene Spenden trägst du hier von Hand ein.</p>
            <div class="donation-summary" id="donationSummary"></div>
            <form id="donationsForm" class="donation-form">
                <div class="admin-switches">
                    <label class="admin-switch"><input type="checkbox" id="donEnabled"><span>Spendenanzeige einschalten</span><small class="admin-muted">Aus: Besucher sehen nichts, Admins einen Hinweis auf der Server-Seite.</small></label>
                    <label class="admin-switch"><input type="checkbox" id="donShowAmounts"><span>Beträge in Euro zeigen</span><small class="admin-muted">Aus: Besucher sehen nur den Prozentwert.</small></label>
                </div>

                <h3 class="donation-subtitle">Kosten und Eingänge je Monat</h3>
                <p class="admin-help">Kosten gelten weiter, bis du sie in einem späteren Monat änderst (leeres Kostenfeld = wie im Monat davor). „Gespendet“ ist die Summe aller Spenden des Monats (PayPal, Wero, bar) – einfach nachtragen, wenn etwas eingeht. Die Notiz des laufenden Monats steht unter dem Balken (z. B. „Server + Domain“).</p>
                <div class="donation-table-wrap">
                    <table class="donation-months">
                        <thead><tr><th scope="col">Monat</th><th scope="col">Kosten (€)</th><th scope="col">Gespendet (€)</th><th scope="col">Notiz</th><th scope="col"><span class="visually-hidden">Entfernen</span></th></tr></thead>
                        <tbody id="donationMonths"></tbody>
                    </table>
                </div>
                <button class="secondary-button" id="addDonationMonth" type="button">＋ Monat hinzufügen</button>

                <h3 class="donation-subtitle">Unterstützer (Rolle auf Discord)</h3>
                <p class="admin-help">Wer hier steht, bekommt vom Discord-Bot die Unterstützer-Rolle – ab dem gewählten Monat für die angegebene Zahl an Monaten (große Spende = mehrere Monate). Danach nimmt der Bot sie wieder weg. Mehrere Einträge für dieselbe Person sind möglich. Die Liste ist unabhängig vom Schalter „Spendenanzeige“; Beträge und Namen sieht niemand außer den Admins.</p>
                <div class="donation-table-wrap">
                    <table class="donation-months donation-supporters">
                        <thead><tr><th scope="col">Person</th><th scope="col">Ab Monat</th><th scope="col">Monate</th><th scope="col">Gilt bis</th><th scope="col"><span class="visually-hidden">Entfernen</span></th></tr></thead>
                        <tbody id="donationSupporters"></tbody>
                    </table>
                </div>
                <p class="admin-help" id="supporterEmpty" hidden>Noch niemand eingetragen.</p>
                <button class="secondary-button" id="addSupporter" type="button">＋ Unterstützer hinzufügen</button>

                <h3 class="donation-subtitle">Wege zum Spenden</h3>
                <div class="donation-fields">
                    <div>
                        <label for="donPaypalUrl">PayPal-Link</label>
                        <input type="text" id="donPaypalUrl" maxlength="300" data-bwignore data-1p-ignore data-lpignore="true" autocomplete="off" placeholder="z. B. https://paypal.me/deinname">
                        <p class="field-help">paypal.me-Link oder der Link eines PayPal-Spendenknopfs. Leer = kein PayPal-Knopf.</p>
                    </div>
                    <div>
                        <label for="donWeroText">Wero: wohin senden?</label>
                        <input type="text" id="donWeroText" maxlength="200" data-bwignore data-1p-ignore data-lpignore="true" autocomplete="off" placeholder="z. B. Handynummer oder E-Mail-Adresse">
                        <p class="field-help">Sehen nur Angemeldete. Leer = kein Wero-Knopf.</p>
                    </div>
                    <div class="donation-field-wide">
                        <label for="donText">Text über dem Balken (optional)</label>
                        <textarea id="donText" maxlength="300" rows="2" placeholder="z. B. Unsere Server kosten jeden Monat Geld. Jeder Euro hilft!"></textarea>
                    </div>
                </div>

                <div class="admin-savebar donation-savebar">
                    <p class="form-error" id="donationError" role="alert" hidden></p>
                    <span class="admin-dirty" id="donationDirty" hidden>Ungespeicherte Änderungen</span>
                    <button class="primary-button" id="donationSave" type="submit">Spenden speichern</button>
                </div>
            </form>
        </section>
        <form id="featuresForm" class="admin-settings">
            <section class="admin-panel">
                <h2 class="section-title"><span class="accent">Seitenleiste</span></h2>
                <p class="admin-help">Welche Kästen rechts (auf dem Handy unter dem Inhalt) erscheinen, in welcher Reihenfolge und auf welchen Seiten. Hat eine Seite keinen Kasten, nutzt der Inhalt die volle Breite. Ist eine Seite im Menü ausgeblendet, fehlt auch ihr Kasten.</p>
                <ol class="admin-order" id="sidebarList"></ol>
            </section>

            <section class="admin-panel">
                <h2 class="section-title"><span class="accent">Menü</span> &amp; Seiten</h2>
                <p class="admin-help">Ausgeblendete Seiten verschwinden aus dem Menü und der Seitenleiste. Per Link bleiben sie erreichbar (mit Hinweis), damit du sie vorbereiten kannst. Home und Kalender sind immer da.</p>
                <div class="admin-switches" id="pageSwitches"></div>
            </section>

            <section class="admin-panel">
                <h2 class="section-title"><span class="accent">Seiten</span>-Inhalte</h2>
                <div class="admin-switches" id="homeSwitches"></div>
            </section>

            <section class="admin-panel">
                <h2 class="section-title"><span class="accent">Style</span> für alle</h2>
                <label for="themeSelect">Style auswählen</label>
                <select id="themeSelect">
                    <option value="default">Standard: NAVI (Graublau / Grün)</option>
                    <option value="summer">Sommer: Sonne, Strand und Wasser</option>
                    <option value="winter">Winter: Schnee und Weihnachten</option>
                </select>
            </section>

            <div class="admin-savebar">
                <p class="form-error" id="saveError" role="alert" hidden></p>
                <span class="admin-dirty" id="dirtyNote" hidden>Ungespeicherte Änderungen</span>
                <button class="primary-button" id="saveButton" type="submit">Einstellungen speichern</button>
            </div>
        </form>

        <section class="admin-panel" id="usersPanel">
            <div class="admin-panel-head">
                <h2 class="section-title"><span class="accent">Benutzer</span> &amp; Admins</h2>
                <button class="primary-button" id="createUserButton" type="button">＋ Benutzer anlegen</button>
            </div>
            <p class="admin-help">Konten anlegen, bearbeiten, Passwörter zurücksetzen und Autorenrechte vergeben.</p>
            <div class="admin-user-list" id="adminUserList"><p class="widget-loading">Wird geladen …</p></div>

            <form id="adminNamesForm" class="admin-names">
                <label for="adminPlayerNames">Admins (Spielernamen)</label>
                <p class="admin-help">Jeder Name muss zu einem Spieler mit Account gehören. Mehrere Namen mit Komma oder in einzelnen Zeilen.</p>
                <textarea id="adminPlayerNames" required></textarea>
                <div class="admin-names-actions">
                    <button class="secondary-button" type="submit">Admins speichern</button>
                </div>
            </form>
        </section>

        <section class="admin-panel" id="cleanupPanel">
            <div class="admin-panel-head">
                <h2 class="section-title"><span class="accent">Daten</span> aufräumen</h2>
                <button class="secondary-button" id="cleanupCheckButton" type="button">Prüfen</button>
            </div>
            <p class="admin-help">Sucht nach Resten, auf die nichts mehr verweist: Einträge gelöschter Konten und Spieler, leere alte Kalendereinträge, veraltete Felder sowie Bilder und Zwischenspeicher, die niemand mehr braucht. Kalender, Blog, Galerie, Netzje-Archiv und Spielzeit bleiben erhalten. „Prüfen“ zeigt nur an – gelöscht wird erst mit „Jetzt aufräumen“.</p>
            <div id="cleanupResult"></div>
        </section>
    </div>

</main>
<?php require __DIR__ . '/includes/site-footer.php'; ?>

<dialog id="adminUserDialog">
    <form class="modal-content form-stack" id="adminUserForm" method="dialog">
        <div>
            <h2 class="modal-title" id="adminUserDialogTitle">Benutzer anlegen</h2>
            <p class="modal-subtitle" id="adminUserDialogSubtitle">Der Benutzer muss das vorläufige Passwort nach der ersten Anmeldung ändern.</p>
        </div>
        <input type="hidden" id="adminUserId">
        <div>
            <label for="adminUsername">Benutzername</label>
            <input type="text" id="adminUsername" data-bwignore data-1p-ignore data-lpignore="true" autocomplete="off" required>
        </div>
        <div>
            <label for="adminUserPlayerName">Spielername</label>
            <input type="text" id="adminUserPlayerName" data-bwignore data-1p-ignore data-lpignore="true" maxlength="40" autocomplete="off" required>
        </div>
        <div>
            <label for="adminUserEmail">E-Mail-Adresse (optional)</label>
            <input type="email" id="adminUserEmail" data-bwignore data-1p-ignore data-lpignore="true" maxlength="190" autocomplete="off">
            <p class="field-help">Für „Passwort vergessen“. Nur Admins und der Benutzer selbst sehen sie.</p>
        </div>
        <div id="adminUserSteamRow">
            <label for="adminUserSteamName">Steam-Name (optional)</label>
            <input type="text" id="adminUserSteamName" data-bwignore data-1p-ignore data-lpignore="true" maxlength="120" autocomplete="off" placeholder="Profilname, SteamID oder Profil-Link">
        </div>
        <div id="adminUserDiscordRow">
            <label for="adminUserDiscord">Discord-Konto (optional)</label>
            <select id="adminUserDiscord"></select>
            <input type="text" id="adminUserDiscordId" inputmode="numeric" maxlength="20" autocomplete="off" placeholder="Discord-ID, z. B. 123456789012345678" hidden>
            <p class="field-help">Damit der Discord-Bot die Person anschreiben kann, z. B. wenn bei der Netzje eine Essensbestellung startet.</p>
        </div>
        <div class="form-row">
            <div>
                <label for="adminUserPassword" id="adminUserPasswordLabel">Vorläufiges Passwort</label>
                <input type="password" id="adminUserPassword" data-bwignore data-1p-ignore data-lpignore="true" minlength="8" autocomplete="new-password">
            </div>
            <div>
                <label for="adminUserPasswordConfirmation">Passwort wiederholen</label>
                <input type="password" id="adminUserPasswordConfirmation" data-bwignore data-1p-ignore data-lpignore="true" minlength="8" autocomplete="new-password">
            </div>
        </div>
        <p class="field-help" id="adminPasswordHelp"></p>
        <label class="remember-row">
            <input type="checkbox" id="adminUserIsAuthor">
            <span>Autorenrecht — darf Blogbeiträge schreiben und bearbeiten</span>
        </label>
        <p class="form-error" id="adminUserError" role="alert" hidden></p>
        <div class="modal-actions">
            <button class="danger-button" id="deleteUserButton" type="button" hidden>Benutzer löschen</button>
            <button class="secondary-button" type="button" id="cancelUserButton">Abbrechen</button>
            <button class="primary-button" type="submit">Speichern</button>
        </div>
    </form>
</dialog>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script src="assets/discord-picker.js?v=<?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?>"></script>
<script nonce="<?= htmlspecialchars($cspNonce, ENT_QUOTES, 'UTF-8') ?>">
    const byId = (id) => document.getElementById(id);
    const state = { csrf: '', settings: null, features: null, netzje: null, dirty: false };

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined && text !== null) node.textContent = String(text);
        return node;
    }

    let toastTimer = null;
    function showToast(message) {
        const toast = byId('toast');
        // Ein offenes Dialogfenster liegt über allem: den Hinweis dort hinein, sonst bleibt er unsichtbar
        const host = document.querySelector('dialog[open]') || document.body;
        if (toast.parentElement !== host) host.append(toast);
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 3200);
    }

    async function api(action, payload = null) {
        const options = payload === null
            ? { headers: { Accept: 'application/json' }, credentials: 'same-origin' }
            : {
                method: 'POST',
                credentials: 'same-origin',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-Token': state.csrf },
                body: JSON.stringify({ action, ...payload }),
            };
        const response = await fetch(payload === null ? `api.php?action=${encodeURIComponent(action)}` : 'api.php', options);
        let data = null;
        try { data = await response.json(); } catch (error) { data = null; }
        if (!response.ok || !data || data.ok === false) {
            throw new Error((data && data.error) || 'Die Anfrage ist fehlgeschlagen.');
        }
        if (data.csrf_token) state.csrf = data.csrf_token;
        return data;
    }

    function setDirty(value) {
        state.dirty = value;
        byId('dirtyNote').hidden = !value;
    }

    // ===== Einstellungen =====
    function renderSettings() {
        const { labels } = state.settings;
        const features = state.features;

        const list = byId('sidebarList');
        list.replaceChildren();
        features.sidebar.forEach((entry, index) => {
            const li = el('li', 'admin-order-item');
            const label = el('label', 'admin-switch');
            const input = el('input');
            input.type = 'checkbox';
            input.checked = entry.enabled;
            input.addEventListener('change', () => { entry.enabled = input.checked; setDirty(true); renderSettings(); });
            label.append(input, el('span', '', labels.sidebar[entry.box] || entry.box));
            const pageOff = features.pages[entry.box] === false;
            if (pageOff) label.append(el('small', 'admin-muted', 'Seite ist ausgeblendet'));
            const moves = el('div', 'admin-moves');
            const move = (delta, text, aria) => {
                const btn = el('button', 'secondary-button admin-move', text);
                btn.type = 'button';
                btn.setAttribute('aria-label', `${labels.sidebar[entry.box]} ${aria}`);
                // „Gerade online“ bleibt immer oben: weder verschiebbar noch überholbar
                const pinnedTop = features.sidebar[0] && features.sidebar[0].box === 'now' ? 1 : 0;
                btn.disabled = entry.box === 'now' || index + delta < pinnedTop || index + delta >= features.sidebar.length;
                btn.addEventListener('click', () => {
                    const [item] = features.sidebar.splice(index, 1);
                    features.sidebar.splice(index + delta, 0, item);
                    setDirty(true);
                    renderSettings();
                });
                return btn;
            };
            if (entry.box === 'now') label.append(el('small', 'admin-muted', 'immer oben, nur wenn jemand spielt'));
            moves.append(move(-1, '↑', 'nach oben'), move(1, '↓', 'nach unten'));
            li.append(el('span', 'admin-order-number', index + 1), label, moves);
            // Auf welchen Seiten der Kasten erscheint
            const where = el('div', 'admin-box-pages');
            where.append(el('span', 'admin-muted', 'Zeigen auf:'));
            for (const [page, text] of Object.entries(labels.sidebar_pages || {})) {
                const chip = el('label', 'admin-page-chip');
                const check = el('input');
                check.type = 'checkbox';
                check.checked = entry.pages.includes(page);
                check.disabled = !entry.enabled;
                check.addEventListener('change', () => {
                    entry.pages = check.checked ? [...entry.pages, page] : entry.pages.filter((item) => item !== page);
                    setDirty(true);
                });
                chip.append(check, el('span', '', text));
                where.append(chip);
            }
            li.append(where);
            list.append(li);
        });

        const switches = (containerId, group) => {
            const container = byId(containerId);
            container.replaceChildren();
            for (const [key, text] of Object.entries(labels[group])) {
                const label = el('label', 'admin-switch');
                const input = el('input');
                input.type = 'checkbox';
                input.checked = features[group][key] !== false;
                input.addEventListener('change', () => {
                    features[group][key] = input.checked;
                    setDirty(true);
                    if (group === 'pages') renderSettings();
                });
                label.append(input, el('span', '', group === 'pages' ? `${text} im Menü zeigen` : text));
                container.append(label);
            }
        };
        switches('pageSwitches', 'pages');
        switches('homeSwitches', 'home');
    }

    byId('themeSelect').addEventListener('change', () => setDirty(true));

    byId('featuresForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const save = byId('saveButton');
        const error = byId('saveError');
        error.hidden = true;
        save.disabled = true;
        try {
            state.settings = await api('admin_save_features', { features: state.features, theme: byId('themeSelect').value });
            state.features = structuredClone(state.settings.features);
            renderSettings();
            setDirty(false);
            showToast('Gespeichert. Menü und Seitenleiste ändern sich beim nächsten Seitenaufruf.');
        } catch (failure) {
            error.textContent = failure.message;
            error.hidden = false;
        } finally {
            save.disabled = false;
        }
    });

    window.addEventListener('beforeunload', (event) => {
        if (state.dirty || donation.dirty) { event.preventDefault(); event.returnValue = ''; }
    });

    // ===== Netzje-Anfragen =====
    function renderNetzje() {
        const box = byId('netzjeRequests');
        const data = state.netzje;
        const party = data && data.party;
        box.replaceChildren();
        if (!party || !party.start || party.over) {
            box.append(el('p', 'admin-help', 'Gerade ist keine Netzje geplant.'));
            return;
        }
        const summary = el('p', 'admin-netzje-summary');
        summary.append(el('strong', '', party.title || 'Netzje'), ' · ');
        summary.append(party.seats > 0 ? `${party.seats_taken} von ${party.seats} Plätzen bestätigt` : 'Plätze noch nicht festgelegt (unter „Party bearbeiten“)');
        box.append(summary);

        if (party.requests.length === 0) {
            box.append(el('p', 'admin-help', 'Keine offenen Anfragen.'));
            return;
        }
        const list = el('ul', 'admin-request-list');
        for (const person of party.requests) {
            const li = el('li', 'admin-request');
            li.append(el('strong', '', person.name));
            const actions = el('div', 'admin-request-actions');
            const decide = (label, className, decision, message) => {
                const btn = el('button', className, label);
                btn.type = 'button';
                btn.addEventListener('click', async () => {
                    btn.disabled = true;
                    try {
                        state.netzje = await api('admin_netzje_request', { user_id: person.id, decision });
                        renderNetzje();
                        showToast(message);
                    } catch (failure) {
                        showToast(failure.message);
                        btn.disabled = false;
                    }
                });
                return btn;
            };
            actions.append(
                decide('Bestätigen', 'primary-button', 'approve', `${person.name} ist bestätigt.`),
                decide('Ablehnen', 'danger-button', 'decline', `Anfrage von ${person.name} abgelehnt.`),
            );
            li.append(actions);
            list.append(li);
        }
        box.append(list);
    }

    // ===== Benutzer & Admins =====
    const userDialog = byId('adminUserDialog');

    // Gleiche Regeln wie beim Registrieren (kalender.php); der Server prüft ohnehin selbst.
    function passwordValidationMessage(password, confirmation = null) {
        const characters = [...password];
        const hasLetter = characters.some((c) => /^\p{L}$/u.test(c));
        const hasNumber = characters.some((c) => /^\p{N}$/u.test(c));
        const hasSpecial = characters.some((c) => !/^\p{L}$/u.test(c) && !/^\p{N}$/u.test(c) && !/^\s$/u.test(c));
        if (characters.length < 8) return 'Das Passwort muss mindestens 8 Zeichen lang sein.';
        if (!hasLetter) return 'Das Passwort muss mindestens einen Buchstaben enthalten.';
        if (!hasNumber) return 'Das Passwort muss mindestens eine Zahl enthalten.';
        if (!hasSpecial) return 'Das Passwort muss mindestens ein Sonderzeichen wie !, ?, #, +, -, _, @ oder € enthalten. Umlaute gelten als Buchstaben.';
        if (confirmation !== null && password !== confirmation) return 'Die beiden Passwörter stimmen nicht überein.';
        return '';
    }

    function applyUsers(data) {
        state.admin = data.admin || null;
        if (!data.auth || !data.auth.is_admin) {
            // Eigene Adminrechte entzogen: Seite neu laden zeigt „Nur für Admins“
            window.location.reload();
            return;
        }
        renderUsers();
    }

    function renderUsers() {
        const list = byId('adminUserList');
        list.replaceChildren();
        const users = (state.admin && state.admin.users) || [];
        if (users.length === 0) list.append(el('p', 'admin-help', 'Noch keine Benutzer.'));
        for (const user of users) {
            const card = el('div', 'admin-user-card');
            const info = el('div');
            const title = el('strong', '', user.username);
            if (user.is_admin) title.append(el('span', 'account-badge admin', 'Admin'));
            else if (user.is_author) title.append(el('span', 'account-badge', 'Autor'));
            info.append(title, el('small', '', `Spieler: ${user.player_name || 'nicht zugeordnet'}${user.email ? '' : ' · ohne E-Mail'}${user.discord_id ? '' : ' · ohne Discord'}${user.must_change_password ? ' · Passwortänderung offen' : ''}`));
            const edit = el('button', 'secondary-button', 'Bearbeiten');
            edit.type = 'button';
            edit.addEventListener('click', () => openUserDialog(user));
            card.append(info, edit);
            list.append(card);
        }
        byId('adminPlayerNames').value = ((state.admin && state.admin.admin_player_names) || []).join('\n');
    }

    const adminDiscordPicker = window.kkDiscordPicker.attach(byId('adminUserDiscord'), byId('adminUserDiscordId'));

    function openUserDialog(user = null) {
        const editMode = Boolean(user);
        byId('adminUserForm').reset();
        byId('adminUserError').hidden = true;
        byId('adminUserId').value = user ? user.id : '';
        byId('adminUsername').value = user ? user.username : '';
        byId('adminUserPlayerName').value = user ? user.player_name : '';
        byId('adminUserIsAuthor').checked = Boolean(user && user.is_author);
        byId('adminUserSteamName').value = user ? user.steam_profile || '' : '';
        byId('adminUserEmail').value = user ? user.email || '' : '';
        // Den Steam-Namen trägt beim Anlegen der Spieler selbst ein
        byId('adminUserSteamRow').hidden = !editMode;
        byId('adminUserDiscordRow').hidden = !editMode;
        if (editMode) adminDiscordPicker.set(user.discord_id || '');
        byId('adminUserDialogTitle').textContent = editMode ? 'Benutzer bearbeiten' : 'Benutzer anlegen';
        byId('adminUserDialogSubtitle').textContent = editMode
            ? 'Benutzername und Spielerzuordnung ändern oder ein vorläufiges neues Passwort setzen.'
            : 'Der Benutzer muss das vorläufige Passwort nach der ersten Anmeldung ändern.';
        byId('adminUserPasswordLabel').textContent = editMode ? 'Neues Passwort (optional)' : 'Vorläufiges Passwort';
        byId('adminPasswordHelp').textContent = editMode
            ? 'Bleibt das Passwortfeld leer, bleibt das bisherige Passwort. Beim Zurücksetzen gelten keine Komplexitätsregeln – der Benutzer muss beim nächsten Login ein eigenes, regelkonformes Passwort festlegen.'
            : 'Mindestens 8 Zeichen mit Buchstabe, Zahl und Sonderzeichen (z. B. !, ?, #, +, -, _, @, €). Der Benutzer ändert es nach der ersten Anmeldung.';
        for (const id of ['adminUserPassword', 'adminUserPasswordConfirmation']) {
            byId(id).required = !editMode;
            byId(id).minLength = editMode ? 0 : 8;
        }
        byId('deleteUserButton').hidden = !editMode;
        userDialog.showModal();
        requestAnimationFrame(() => byId('adminUsername').focus());
    }

    function userError(message) {
        byId('adminUserError').textContent = message;
        byId('adminUserError').hidden = false;
    }

    byId('createUserButton').addEventListener('click', () => openUserDialog());
    byId('cancelUserButton').addEventListener('click', () => userDialog.close());

    byId('adminUserForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const editMode = Boolean(byId('adminUserId').value);
        const password = byId('adminUserPassword').value;
        const confirmation = byId('adminUserPasswordConfirmation').value;
        if (!editMode) {
            const problem = passwordValidationMessage(password, confirmation);
            if (problem) return userError(problem);
        } else if (password !== '' || confirmation !== '') {
            if (password === '') return userError('Bitte ein Passwort festlegen.');
            if (password !== confirmation) return userError('Die beiden Passwörter stimmen nicht überein.');
        }
        try {
            const data = await api(editMode ? 'admin_update_user' : 'admin_create_user', {
                user_id: byId('adminUserId').value || undefined,
                username: byId('adminUsername').value,
                player_name: byId('adminUserPlayerName').value,
                is_author: byId('adminUserIsAuthor').checked,
                steam_name: editMode ? byId('adminUserSteamName').value : undefined,
                discord_id: editMode ? adminDiscordPicker.get() : undefined,
                email: byId('adminUserEmail').value,
                password,
                password_confirmation: confirmation,
            });
            userDialog.close();
            applyUsers(data);
            showToast(editMode ? 'Benutzer wurde geändert.' : 'Benutzer wurde angelegt.');
        } catch (failure) {
            userError(failure.message);
        }
    });

    byId('deleteUserButton').addEventListener('click', async () => {
        const userId = Number(byId('adminUserId').value);
        const user = ((state.admin && state.admin.users) || []).find((item) => Number(item.id) === userId);
        if (!user || !confirm(`Benutzer „${user.username}“ wirklich löschen? Der Spieler und seine bisherigen Kalenderdaten bleiben erhalten.`)) return;
        try {
            const data = await api('admin_delete_user', { user_id: userId });
            userDialog.close();
            applyUsers(data);
            showToast('Benutzer wurde gelöscht.');
        } catch (failure) {
            userError(failure.message);
        }
    });

    byId('adminNamesForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const names = byId('adminPlayerNames').value.split(/[,;\n]+/).map((name) => name.trim()).filter(Boolean);
        try {
            // Style unverändert lassen: admin_save_settings verlangt ihn mit
            const data = await api('admin_save_settings', { admin_player_names: names, theme: state.settings.theme });
            applyUsers(data);
            showToast('Admins gespeichert.');
        } catch (failure) {
            showToast(failure.message);
        }
    });

    // ===== Daten aufräumen =====
    const formatBytes = (bytes) => bytes >= 1048576
        ? `${(bytes / 1048576).toLocaleString('de-DE', { maximumFractionDigits: 1 })} MB`
        : `${Math.max(1, Math.round(bytes / 1024)).toLocaleString('de-DE')} KB`;

    function renderCleanup(data) {
        const box = byId('cleanupResult');
        box.replaceChildren();
        const total = data.items.reduce((sum, item) => sum + item.count, 0);
        const freed = data.items.reduce((sum, item) => sum + item.bytes, 0);
        if (total === 0) {
            box.append(el('p', 'admin-help', `${data.applied ? 'Aufgeräumt.' : 'Alles sauber – es gibt nichts aufzuräumen.'} Datendatei: ${formatBytes(data.store_bytes)}.`));
            return;
        }
        const list = el('ul', 'cleanup-list');
        for (const item of data.items) {
            const li = el('li', 'cleanup-item');
            li.append(el('span', 'cleanup-count', item.count.toLocaleString('de-DE')), el('span', '', item.label), el('span', 'cleanup-size', item.bytes > 0 ? formatBytes(item.bytes) : ''));
            list.append(li);
        }
        box.append(list);
        const actions = el('div', 'cleanup-actions');
        if (data.applied) {
            actions.append(el('p', 'admin-help', `Erledigt: ${total.toLocaleString('de-DE')} Einträge bzw. Dateien entfernt${freed > 0 ? `, ${formatBytes(freed)} Dateien frei` : ''}. Datendatei jetzt: ${formatBytes(data.store_bytes)}.`));
        } else {
            actions.append(el('p', 'admin-help', `Datendatei: ${formatBytes(data.store_bytes)}${freed > 0 ? ` · Dateien: ${formatBytes(freed)}` : ''}`));
            const run = el('button', 'danger-button', 'Jetzt aufräumen');
            run.type = 'button';
            run.addEventListener('click', async () => {
                if (!confirm('Die aufgelisteten Einträge und Dateien endgültig entfernen?')) return;
                run.disabled = true;
                try {
                    renderCleanup(await api('admin_cleanup', { apply: true }));
                    showToast('Daten aufgeräumt.');
                } catch (failure) {
                    showToast(failure.message);
                    run.disabled = false;
                }
            });
            actions.append(run);
        }
        box.append(actions);
    }

    byId('cleanupCheckButton').addEventListener('click', async () => {
        const button = byId('cleanupCheckButton');
        button.disabled = true;
        byId('cleanupResult').replaceChildren(el('p', 'widget-loading', 'Wird geprüft …'));
        try {
            renderCleanup(await api('admin_cleanup', { apply: false }));
        } catch (failure) {
            byId('cleanupResult').replaceChildren(el('p', 'form-error', failure.message));
        } finally {
            button.disabled = false;
        }
    });

    // ===== Laden =====
    // ===== Spenden =====
    const donation = { data: null, months: [], supporters: [], roster: [], dirty: false };

    function euro(cents) {
        const value = (Number(cents) || 0) / 100;
        return value.toLocaleString('de-DE', { style: 'currency', currency: 'EUR', minimumFractionDigits: Number.isInteger(value) ? 0 : 2 });
    }
    // Cent → Eingabetext „12,50“ bzw. „12“; null → leer
    const euroInput = (cents) => cents === null || cents === undefined ? ''
        : ((cents % 100 === 0) ? String(cents / 100) : (cents / 100).toFixed(2).replace('.', ','));
    const monthLabel = (month) => {
        const [year, number] = month.split('-').map(Number);
        return new Date(year, number - 1, 1).toLocaleDateString('de-DE', { month: 'long', year: 'numeric' });
    };
    const nextMonth = (month) => {
        const [year, number] = month.split('-').map(Number);
        return number === 12 ? `${year + 1}-01` : `${year}-${String(number + 1).padStart(2, '0')}`;
    };

    function setDonationDirty(value) {
        donation.dirty = value;
        byId('donationDirty').hidden = !value;
    }

    function renderDonationSummary() {
        const data = donation.data;
        const box = byId('donationSummary');
        box.replaceChildren();
        const title = el('p', 'donation-summary-title');
        title.append(el('strong', '', data.month_label), data.enabled ? ' · Anzeige ist an' : ' · Anzeige ist aus');
        box.append(title);
        const parts = [];
        parts.push(data.has_goal ? `Kosten ${euro(data.costs_cents)}` : 'Keine Kosten eingetragen (ohne Kosten gibt es keinen Balken)');
        parts.push(`gespendet ${euro(data.received_cents)}` + (data.has_goal ? ` = ${data.percent} %` : ''));
        parts.push(`${data.supporters_count} Unterstützer mit Rolle`);
        box.append(el('p', 'donation-summary-line', parts.join(' · ')));
        if (data.has_goal) {
            const bar = el('div', 'donation-summary-bar');
            const fill = el('span');
            fill.style.width = `${Math.min(100, Math.max(0, data.percent))}%`;
            bar.append(fill);
            box.append(bar);
        }
    }

    function renderDonationMonths() {
        const body = byId('donationMonths');
        body.replaceChildren();
        const current = donation.data.month;
        // Geltende Kosten je Monat (leeres Feld = wie im Monat davor), für den Platzhalter
        const effective = {};
        let carried = null;
        for (const row of [...donation.months].sort((a, b) => a.month.localeCompare(b.month))) {
            const raw = String(row.costs).trim().replace(/[\s€]/g, '');
            const value = raw === '' ? NaN : Number(raw.includes(',') ? raw.replace(/\./g, '').replace(',', '.') : raw);
            if (raw !== '' && Number.isFinite(value)) carried = Math.round(value * 100);
            effective[row.month] = carried;
        }
        for (const row of donation.months) {
            const tr = el('tr');
            const label = el('th', '', monthLabel(row.month));
            label.scope = 'row';
            if (row.month === current) label.append(el('small', 'admin-muted', 'laufender Monat'));
            const input = (key, placeholder, max) => {
                const td = el('td');
                td.dataset.label = { costs: 'Kosten (€)', manual: 'Gespendet (€)', note: 'Notiz' }[key];
                const field = el('input');
                field.type = 'text';
                field.inputMode = key === 'note' ? 'text' : 'decimal';
                field.maxLength = max;
                field.value = row[key];
                field.placeholder = placeholder;
                field.setAttribute('aria-label', `${monthLabel(row.month)}: ${{ costs: 'Kosten', manual: 'gespendet', note: 'Notiz' }[key]}`);
                field.setAttribute('data-bwignore', '');
                field.autocomplete = 'off';
                field.addEventListener('input', () => { row[key] = field.value; setDonationDirty(true); });
                // Kosten: Platzhalter nach dem Verlassen des Feldes neu berechnen
                if (key === 'costs') field.addEventListener('change', renderDonationMonths);
                td.append(field);
                return td;
            };
            const remove = el('td');
            if (row.month !== current) {
                const btn = el('button', 'secondary-button admin-move', '×');
                btn.type = 'button';
                btn.setAttribute('aria-label', `${monthLabel(row.month)} entfernen`);
                btn.addEventListener('click', () => {
                    donation.months = donation.months.filter((item) => item !== row);
                    setDonationDirty(true);
                    renderDonationMonths();
                });
                remove.append(btn);
            }
            const costsHint = effective[row.month] === null ? 'keine' : `wie davor: ${euro(effective[row.month])}`;
            tr.append(label, input('costs', String(row.costs).trim() === '' ? costsHint : '', 9), input('manual', '0', 9), input('note', 'optional', 80), remove);
            body.append(tr);
        }
    }

    function applyDonations(data) {
        donation.data = data;
        const settings = data.admin.settings;
        byId('donEnabled').checked = settings.enabled;
        byId('donShowAmounts').checked = settings.show_amounts;
        byId('donPaypalUrl').value = settings.paypal_url;
        byId('donWeroText').value = settings.wero_text;
        byId('donText').value = settings.text;
        donation.months = data.admin.months.map((row) => ({
            month: row.month,
            costs: euroInput(row.costs),
            manual: row.manual ? euroInput(row.manual) : '',
            note: row.note,
        }));
        // Der laufende Monat steht immer in der Liste
        if (!donation.months.some((row) => row.month === data.month)) {
            donation.months.push({ month: data.month, costs: '', manual: '', note: '' });
        }
        donation.months.sort((a, b) => b.month.localeCompare(a.month));
        donation.supporters = (data.admin.supporters || []).map(({ id, discord_id, name, from, months }) => ({ id, discord_id, name, from, months }));
        renderDonationSummary();
        renderDonationMonths();
        renderSupporters();
        setDonationDirty(false);
    }

    for (const id of ['donEnabled', 'donShowAmounts']) byId(id).addEventListener('change', () => setDonationDirty(true));
    for (const id of ['donPaypalUrl', 'donWeroText', 'donText']) byId(id).addEventListener('input', () => setDonationDirty(true));

    // ===== Unterstützer (Discord-Rolle) =====
    const monthAdd = (month, delta) => {
        const [year, number] = month.split('-').map(Number);
        const index = year * 12 + number - 1 + delta;
        return `${Math.floor(index / 12)}-${String((index % 12) + 1).padStart(2, '0')}`;
    };

    // Discord-Mitglieder: Liste des Bots (alle auf dem Server) plus alle aus der Spielzeit
    async function loadRoster() {
        try {
            // Alle Discord-Mitglieder (nicht nur, wer schon gespielt hat; Bot ab 1.20.1)
            const response = await fetch('api.php?action=discord_members', { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
            const data = await response.json();
            donation.roster = Array.isArray(data.members) ? data.members.map((member) => ({ id: String(member.id), name: member.name })) : [];
        } catch (error) {
            donation.roster = [];
        }
        donation.roster.sort((a, b) => a.name.localeCompare(b.name, 'de'));
        renderSupporters();
    }

    function renderSupporters() {
        const body = byId('donationSupporters');
        body.replaceChildren();
        byId('supporterEmpty').hidden = donation.supporters.length > 0;
        if (!donation.data) return;
        const current = donation.data.month;
        for (const row of donation.supporters) {
            const tr = el('tr');
            // Person: Auswahl aus der Mitgliederliste, sonst Discord-ID von Hand
            const person = el('th');
            person.scope = 'row';
            const select = el('select');
            select.setAttribute('aria-label', 'Person');
            // Mitglieder aus der Liste des Bots plus alle schon eingetragenen Personen
            const known = new Map(donation.roster.map((member) => [member.id, member.name]));
            for (const entry of donation.supporters) {
                if (entry.discord_id && !known.has(entry.discord_id)) known.set(entry.discord_id, entry.name || `ID ${entry.discord_id}`);
            }
            select.append(new Option('– Person wählen –', ''));
            for (const [id, name] of [...known.entries()].sort((a, b) => a[1].localeCompare(b[1], 'de'))) select.append(new Option(name, id));
            select.append(new Option('＋ Andere Person (Discord-ID) …', '__other'));
            select.value = row.discord_id || '';
            select.addEventListener('change', () => {
                if (select.value === '__other') {
                    const id = (prompt('Discord-ID der Person (in Discord: Entwicklermodus an, Rechtsklick auf die Person → „Benutzer-ID kopieren“):') || '').trim();
                    if (/^\d{5,25}$/.test(id)) {
                        row.discord_id = id;
                        row.name = (prompt('Name zur Anzeige hier im Adminbereich:') || '').trim().slice(0, 60);
                    } else if (id !== '') {
                        showToast('Das ist keine gültige Discord-ID (nur Ziffern).');
                    }
                } else {
                    row.discord_id = select.value;
                    row.name = known.get(select.value) || '';
                }
                setDonationDirty(true);
                renderSupporters();
            });
            person.append(select);

            const fromCell = el('td');
            fromCell.dataset.label = 'Ab Monat';
            const from = el('select');
            from.setAttribute('aria-label', 'Ab Monat');
            const options = new Set();
            for (let delta = -12; delta <= 12; delta += 1) options.add(monthAdd(current, delta));
            options.add(row.from);
            for (const month of [...options].sort()) from.append(new Option(monthLabel(month), month));
            from.value = row.from;
            from.addEventListener('change', () => { row.from = from.value; setDonationDirty(true); renderSupporters(); });
            fromCell.append(from);

            const countCell = el('td');
            countCell.dataset.label = 'Monate';
            const count = el('input');
            count.type = 'number';
            count.min = '1';
            count.max = '24';
            count.value = row.months;
            count.setAttribute('aria-label', 'Monate');
            count.addEventListener('change', () => {
                row.months = Math.max(1, Math.min(24, Number.parseInt(count.value, 10) || 1));
                setDonationDirty(true);
                renderSupporters();
            });
            countCell.append(count);

            const until = monthAdd(row.from, row.months - 1);
            const untilCell = el('td', 'donation-until');
            untilCell.dataset.label = 'Gilt bis';
            untilCell.append(el('span', '', monthLabel(until)));
            const state = until < current ? ['abgelaufen', 'is-expired'] : (row.from > current ? ['beginnt später', 'is-later'] : ['aktiv', 'is-active']);
            untilCell.append(el('small', `donation-state ${state[1]}`, state[0]));

            const remove = el('td');
            const btn = el('button', 'secondary-button admin-move', '×');
            btn.type = 'button';
            btn.setAttribute('aria-label', `${row.name || 'Eintrag'} entfernen`);
            btn.addEventListener('click', () => {
                donation.supporters = donation.supporters.filter((item) => item !== row);
                setDonationDirty(true);
                renderSupporters();
            });
            remove.append(btn);
            tr.append(person, fromCell, countCell, untilCell, remove);
            body.append(tr);
        }
    }

    byId('addSupporter').addEventListener('click', () => {
        donation.supporters.unshift({ id: 0, discord_id: '', name: '', from: donation.data.month, months: 1 });
        setDonationDirty(true);
        renderSupporters();
    });

    byId('addDonationMonth').addEventListener('click', () => {
        const latest = donation.months.reduce((max, row) => (row.month > max ? row.month : max), donation.data.month);
        donation.months.unshift({ month: nextMonth(latest), costs: '', manual: '', note: '' });
        setDonationDirty(true);
        renderDonationMonths();
    });

    byId('donationsForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const save = byId('donationSave');
        const error = byId('donationError');
        error.hidden = true;
        save.disabled = true;
        try {
            applyDonations(await api('admin_save_donations', {
                enabled: byId('donEnabled').checked,
                show_amounts: byId('donShowAmounts').checked,
                paypal_url: byId('donPaypalUrl').value,
                wero_text: byId('donWeroText').value,
                text: byId('donText').value,
                months: donation.months.map(({ month, costs, manual, note }) => ({ month, costs, manual, note })),
                supporters: donation.supporters,
            }));
            showToast('Spenden gespeichert.');
        } catch (failure) {
            error.textContent = failure.message;
            error.hidden = false;
        } finally {
            save.disabled = false;
        }
    });

    async function load() {
        const gate = byId('adminGate');
        try {
            state.settings = await api('site_settings');
        } catch (failure) {
            gate.replaceChildren(el('p', 'form-error', failure.message));
            return;
        }
        if (!state.settings.is_admin) {
            gate.replaceChildren();
            gate.append(el('h2', 'section-title', 'Nur für Admins'));
            const text = el('p', 'admin-help', state.settings.logged_in
                ? 'Dein Konto hat keine Adminrechte.'
                : 'Bitte melde dich im Kalender mit einem Admin-Konto an und öffne diese Seite dann erneut.');
            gate.append(text);
            const link = el('a', 'primary-button', 'Zum Kalender');
            link.href = 'kalender.php#anmelden';
            gate.append(link);
            return;
        }
        gate.hidden = true;
        byId('adminContent').hidden = false;
        state.features = structuredClone(state.settings.features);
        byId('themeSelect').value = state.settings.theme;
        renderSettings();
        try {
            applyDonations(await api('donations'));
            loadRoster();
        } catch (failure) {
            byId('donationSummary').replaceChildren(el('p', 'form-error', failure.message));
        }
        if (location.hash === '#spenden') byId('spenden').scrollIntoView();
        try {
            state.netzje = await api('netzje');
        } catch (failure) {
            state.netzje = null;
        }
        renderNetzje();
        try {
            applyUsers(await api('bootstrap'));
        } catch (failure) {
            byId('adminUserList').replaceChildren(el('p', 'form-error', failure.message));
        }
    }

    load();
</script>
</body>
</html>
