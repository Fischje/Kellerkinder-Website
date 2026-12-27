<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
// Twitch bettet nur ein, wenn die eigene Domain als „parent“ mitgegeben wird.
$streamParent = preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" id="themeColorMeta" content="#1b1f27">
    <meta name="application-name" content="Kellerkinder">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Kellerkinder">
    <title>Netzje — Kellerkinder</title>
    <meta name="description" content="Netzje, die LAN-Party der Kellerkinder: Termin, Stundenplan, Anmeldung und Live-Stream.">
    <link rel="icon" href="assets/kellerkinder-logo.svg?v=<?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="assets/app-icon-180.png?v=<?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@500;600;700;800;900&family=Open+Sans:wght@400;600;700&family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">
    <?php require __DIR__ . '/includes/styles.php'; ?>
    <?php require __DIR__ . '/includes/blog-styles.php'; ?>
    <?php require __DIR__ . '/includes/netzje-styles.php'; ?>
    <?php require __DIR__ . '/includes/arena-styles.php'; ?>
    <?php require __DIR__ . '/includes/navi-styles.php'; ?>
</head>
<body data-theme="default">
<div class="season-scene" aria-hidden="true">
    <div class="summer-sun"></div>
    <div class="summer-bubbles"></div>
    <div class="summer-waves"></div>
    <div class="winter-snow"></div>
    <div class="winter-aurora left"></div>
    <div class="winter-aurora right"></div>
    <div class="winter-ember-glow"></div>
    <div class="winter-snowbank"></div>
</div>

<?php
$activeNav = 'netzje';
$pageKicker = 'Netzje';
$pageTitle = 'Netzje';
$pageLead = 'Unsere LAN-Party: Termin, Stundenplan, Anmeldung und Live-Stream.';
$showInstall = false;
require __DIR__ . '/includes/site-header.php';
?>

<main class="page-shell">

    <section class="netzje-panel" id="partyPanel">
        <div class="netzje-head">
            <h2 class="section-title" id="partyTitle"><span class="accent">Die</span> Party</h2>
            <div class="netzje-actions">
                <button class="primary-button" id="attendButton" type="button" hidden>Ich komme</button>
                <button class="secondary-button" id="editPartyButton" type="button" hidden>Party bearbeiten</button>
                <button class="danger-button" id="newPartyButton" type="button" hidden>Neue Party</button>
            </div>
        </div>
        <div id="partyBody"><p class="widget-loading">Wird geladen …</p></div>
    </section>

    <section class="netzje-panel" id="foodPanel" hidden>
        <div class="netzje-head">
            <h2 class="section-title"><span class="accent">Essen</span> <span id="foodTitle">bestellen</span></h2>
            <div class="netzje-actions">
                <button class="primary-button" id="addFoodRoundButton" type="button" hidden>＋ Bestellrunde starten</button>
            </div>
        </div>
        <p class="netzje-note" id="foodNote"></p>
        <p class="netzje-status pending" id="foodUnlinked" hidden></p>
        <div class="food-rounds" id="foodRounds"></div>
    </section>

    <section class="netzje-panel" id="seatingPanel" hidden>
        <div class="netzje-head">
            <h2 class="section-title"><span class="accent">Der</span> Sitzplan</h2>
            <div class="netzje-actions">
                <button class="secondary-button" id="leaveSeatButton" type="button" hidden>Platz freigeben</button>
                <button class="secondary-button" id="editSeatingButton" type="button" hidden>Sitzplan bearbeiten</button>
            </div>
        </div>
        <p class="netzje-note" id="seatingNote"></p>
        <div class="seating-editor" id="seatingEditor" hidden>
            <div class="seating-editor-fields">
                <div>
                    <label for="seatCols">Spalten</label>
                    <input type="number" id="seatCols" min="2" max="20" inputmode="numeric">
                </div>
                <div>
                    <label for="seatRows">Reihen</label>
                    <input type="number" id="seatRows" min="2" max="14" inputmode="numeric">
                </div>
                <label class="remember-row seating-self">
                    <input type="checkbox" id="seatSelfSelect">
                    <span>Bestätigte Teilnehmer wählen ihren Platz selbst</span>
                </label>
            </div>
            <p class="seating-editor-help"><strong>So geht’s:</strong> Tippe im Raster unten auf ein Feld, um dort einen Sitzplatz zu setzen – nochmal tippen entfernt ihn. Leere Felder sind Gang oder Tisch. Die Nummern vergeben sich von selbst (Reihe für Reihe).</p>
            <div class="seating-editor-tools">
                <span class="seating-count" id="seatingCount"></span>
                <button class="secondary-button" id="seatAllButton" type="button">Alle Felder als Platz</button>
                <button class="secondary-button" id="seatNoneButton" type="button">Alle entfernen</button>
            </div>
            <p class="form-error" id="seatingError" role="alert" hidden></p>
            <div class="netzje-actions">
                <button class="secondary-button" id="cancelSeatingButton" type="button">Abbrechen</button>
                <button class="primary-button" id="saveSeatingButton" type="button">Sitzplan speichern</button>
            </div>
        </div>
        <div class="seating-scroll"><div class="seating-grid" id="seatingGrid"></div></div>
        <ul class="seating-legend" aria-hidden="true">
            <li><span class="seat-sample free"></span>Frei</li>
            <li><span class="seat-sample taken"></span>Besetzt</li>
            <li><span class="seat-sample mine"></span>Dein Platz</li>
        </ul>
    </section>

    <section class="netzje-panel" id="streamPanel" hidden>
        <div class="netzje-head">
            <h2 class="section-title"><span class="accent">Live</span> dabei</h2>
        </div>
        <div id="streamBody"></div>
    </section>

    <section class="netzje-panel" id="timetablePanel" hidden>
        <div class="netzje-head">
            <h2 class="section-title"><span class="accent">Der</span> Stundenplan</h2>
            <div class="netzje-actions">
                <button class="secondary-button" id="proposeButton" type="button" hidden>Spiel vorschlagen</button>
                <button class="primary-button" id="addSlotButton" type="button" hidden>＋ Spiel eintragen</button>
            </div>
        </div>
        <p class="netzje-note" id="timetableNote"></p>
        <div class="netzje-timeline-wrap" id="timelineWrap"><div class="netzje-timeline" id="timeline"></div></div>

        <div class="netzje-section" id="plannedBox" hidden>
            <h3 class="stats-section" id="plannedTitle">Eingetragene Spiele</h3>
            <div class="netzje-list" id="timetableList"></div>
        </div>

        <div class="netzje-section" id="proposalsBox">
            <h3 class="stats-section" id="proposalsTitle">Vorgeschlagene Spiele</h3>
            <p class="netzje-note" id="proposalsNote"></p>
            <ul class="netzje-proposals" id="proposalsList"></ul>
        </div>
    </section>

    <section class="netzje-panel" id="historyPanel" hidden>
        <div class="netzje-head">
            <h2 class="section-title"><span class="accent">Vergangene</span> Netzjes</h2>
        </div>
        <div class="netzje-history" id="historyList"></div>
    </section>

</main>
<?php require __DIR__ . '/includes/site-footer.php'; ?>

<dialog id="seatDialog">
    <div class="modal-content form-stack">
        <h2 class="modal-title" id="seatDialogTitle">Platz</h2>
        <button class="primary-button seat-me-button" id="seatMeButton" type="button">Hier sitze ich</button>
        <p class="netzje-muted" id="seatMeHint" hidden></p>
        <div>
            <label for="seatUser">Oder jemand anderem geben</label>
            <select id="seatUser"></select>
            <p class="netzje-muted">Zur Auswahl stehen bestätigte Teilnehmer.</p>
        </div>
        <p class="form-error" id="seatDialogError" role="alert" hidden></p>
        <div class="modal-actions">
            <button class="secondary-button" type="button" data-close-dialog="seatDialog">Abbrechen</button>
            <button class="secondary-button" id="saveSeatButton" type="button">Zuweisen</button>
        </div>
    </div>
</dialog>

<dialog id="partyDialog" class="wide">
    <div class="modal-content form-stack">
        <h2 class="modal-title">Party bearbeiten</h2>
        <div class="netzje-form-grid">
            <div>
                <label for="pTitle">Titel</label>
                <input type="text" id="pTitle" maxlength="80" placeholder="z. B. Netzje #7">
            </div>
            <div>
                <label for="pStart">Beginn</label>
                <input type="datetime-local" id="pStart">
            </div>
            <div>
                <label for="pEnd">Ende</label>
                <input type="datetime-local" id="pEnd">
            </div>
            <div>
                <label for="pSeats">Plätze</label>
                <input type="number" id="pSeats" min="1" max="999" step="1" inputmode="numeric" placeholder="z. B. 12">
            </div>
        </div>
        <p class="netzje-muted">Plätze sind begrenzt: Wer zusagt, fragt einen Platz an. Ein Admin bestätigt oder lehnt die Anfrage ab.</p>
        <div>
            <label for="pDescription">Beschreibung</label>
            <textarea id="pDescription" maxlength="2000" placeholder="Worum geht es, wer ist eingeladen …"></textarea>
        </div>
        <div>
            <label for="pLocation">Ort / Adresse (nur für Angemeldete sichtbar)</label>
            <textarea id="pLocation" maxlength="300" placeholder="Straße, Ort, Klingel …"></textarea>
        </div>
        <div>
            <label for="pInfo">Mitbringliste / Infos</label>
            <textarea id="pInfo" maxlength="2000" placeholder="Netzwerkkabel, Mehrfachstecker, Kosten, Essen …"></textarea>
        </div>
        <div>
            <label for="pBackgroundFile">Hintergrundbild dieser Party</label>
            <div class="netzje-bg-row">
                <img id="pBackgroundPreview" class="netzje-bg-preview" alt="" hidden>
                <span class="netzje-muted" id="pBackgroundNone">Kein eigenes Bild – es gilt der normale Hintergrund.</span>
                <div class="netzje-actions">
                    <button class="secondary-button" id="pBackgroundPick" type="button">Bild wählen …</button>
                    <button class="danger-button" id="pBackgroundRemove" type="button" hidden>Entfernen</button>
                </div>
            </div>
            <input type="file" id="pBackgroundFile" accept="image/png,image/jpeg,image/webp" hidden>
            <p class="netzje-muted">Wird sofort gespeichert und auf höchstens 1920 Pixel Breite verkleinert. „Neue Party“ entfernt das Bild wieder.</p>
        </div>
        <div class="netzje-form-grid">
            <div>
                <label for="pStreamType">Live-Stream</label>
                <select id="pStreamType">
                    <option value="none">Kein Stream</option>
                    <option value="twitch">Twitch</option>
                    <option value="youtube">YouTube</option>
                </select>
            </div>
            <div>
                <label for="pStream">Kanal bzw. Link</label>
                <input type="text" id="pStream" maxlength="200" placeholder="Twitch-Kanal oder YouTube-Link">
            </div>
        </div>
        <p class="form-error" id="partyError" role="alert" hidden></p>
        <div class="modal-actions">
            <button class="secondary-button" type="button" data-close-dialog="partyDialog">Abbrechen</button>
            <button class="primary-button" id="savePartyButton" type="button">Speichern</button>
        </div>
    </div>
</dialog>

<dialog id="slotDialog" class="wide">
    <div class="modal-content form-stack">
        <h2 class="modal-title" id="slotDialogTitle">Spiel eintragen</h2>
        <div class="netzje-form-grid">
            <div>
                <label for="sGame">Spiel</label>
                <input type="text" id="sGame" maxlength="100" placeholder="z. B. Counter-Strike 2">
            </div>
            <div>
                <label for="sStart">Beginn</label>
                <input type="datetime-local" id="sStart">
            </div>
            <div>
                <label for="sEnd">Ende</label>
                <input type="datetime-local" id="sEnd">
            </div>
            <div>
                <label for="sMax">Plätze</label>
                <input type="text" inputmode="numeric" id="sMax" maxlength="3" placeholder="leer = ohne Limit">
            </div>
        </div>
        <div>
            <label for="sNote">Hinweis (optional)</label>
            <input type="text" id="sNote" maxlength="200" placeholder="z. B. 5v5, Mods vorher installieren">
        </div>
        <p class="form-error" id="slotError" role="alert" hidden></p>
        <div class="modal-actions">
            <button class="secondary-button" type="button" data-close-dialog="slotDialog">Abbrechen</button>
            <button class="primary-button" id="saveSlotButton" type="button">Speichern</button>
        </div>
    </div>
</dialog>

<dialog id="foodRoundDialog" class="wide">
    <div class="modal-content form-stack">
        <h2 class="modal-title" id="foodRoundDialogTitle">Bestellrunde starten</h2>
        <div class="netzje-form-grid">
            <div>
                <label for="frShop">Wo wird bestellt?</label>
                <input type="text" id="frShop" maxlength="80" placeholder="z. B. Pizzeria Da Mario">
            </div>
            <div>
                <label for="frDeadline">Bestellschluss (optional)</label>
                <input type="datetime-local" id="frDeadline">
            </div>
        </div>
        <div>
            <label for="frLink">Link zur Speisekarte (optional)</label>
            <input type="url" id="frLink" maxlength="300" placeholder="https://…">
        </div>
        <div>
            <label for="frNote">Hinweis (optional)</label>
            <input type="text" id="frNote" maxlength="200" placeholder="z. B. Nummer von der Karte mit angeben, Fischje streckt vor">
        </div>
        <p class="netzje-muted">Der Bestellschluss ist nur ein Hinweis. Eintragen geht, bis du die Runde mit „Bestellt – Runde schließen“ sperrst.</p>
        <p class="form-error" id="foodRoundError" role="alert" hidden></p>
        <div class="modal-actions">
            <button class="secondary-button" type="button" data-close-dialog="foodRoundDialog">Abbrechen</button>
            <button class="primary-button" id="saveFoodRoundButton" type="button">Starten</button>
        </div>
    </div>
</dialog>

<dialog id="foodOrderDialog">
    <div class="modal-content form-stack">
        <h2 class="modal-title" id="foodOrderDialogTitle">Meine Bestellung</h2>
        <p class="netzje-dialog-meta" id="foodOrderMeta"></p>
        <div id="foOrderForRow" hidden>
            <label for="foOrderFor">Für wen?</label>
            <select id="foOrderFor"></select>
        </div>
        <div id="foGuestRow" hidden>
            <label for="foGuest">Name des Gastes</label>
            <input type="text" id="foGuest" maxlength="40" placeholder="z. B. Kumpel von Nenok">
        </div>
        <div>
            <label for="foText">Was möchtest du?</label>
            <textarea id="foText" maxlength="300" rows="3" placeholder="z. B. Nr. 23 Pizza Salami, groß, extra Käse + Cola 0,33"></textarea>
        </div>
        <div>
            <label for="foPrice">Preis in € (optional)</label>
            <input type="text" id="foPrice" inputmode="decimal" maxlength="10" placeholder="z. B. 11,50">
        </div>
        <p class="form-error" id="foodOrderError" role="alert" hidden></p>
        <div class="modal-actions">
            <button class="secondary-button" type="button" data-close-dialog="foodOrderDialog">Abbrechen</button>
            <button class="primary-button" id="saveFoodOrderButton" type="button">Speichern</button>
        </div>
    </div>
</dialog>

<dialog id="detailDialog">
    <div class="modal-content form-stack">
        <h2 class="modal-title" id="detailTitle"></h2>
        <p class="netzje-dialog-meta" id="detailMeta"></p>
        <div id="detailBody"></div>
        <p class="form-error" id="detailError" role="alert" hidden></p>
        <div class="modal-actions" id="detailActions"></div>
    </div>
</dialog>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script nonce="<?= htmlspecialchars($cspNonce, ENT_QUOTES, 'UTF-8') ?>">
    const byId = id => document.getElementById(id);
    const STREAM_PARENT = <?= json_encode($streamParent) ?>;
    const HOUR_PX = 64;          // Breite einer Stunde in der Zeitleiste
    const LANE_PX = 62;          // Höhe einer Spur
    const STREAM_LEAD_MS = 2 * 3600000; // Stream ab 2 Stunden vor Beginn einbetten
    const REFRESH_MS = 60000;
    const state = { csrf: '', data: null, editingSlotId: 0, slotMode: 'admin', openSlotId: 0 };
    const historyState = { open: new Set() }; // aufgeklappte Partys (bleiben beim automatischen Neuladen offen)
    const foodState = { roundId: 0, orderId: 0, adminMode: false, editingRoundId: 0, expanded: new Set() };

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
                body: JSON.stringify({ action, ...payload })
            };
        const response = await fetch(payload === null ? `api.php?action=${encodeURIComponent(action)}` : 'api.php', options);
        let data;
        try { data = await response.json(); }
        catch { throw new Error('Der Server hat keine gültige Antwort geliefert.'); }
        if (!response.ok || data.ok === false) throw new Error(data.error || 'Die Aktion ist fehlgeschlagen.');
        return data;
    }

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    }

    function button(label, className, onClick) {
        const node = el('button', className, label);
        node.type = 'button';
        node.addEventListener('click', onClick);
        return node;
    }

    // Lokale Zeit „YYYY-MM-DDTHH:MM“ als Date (Browser-Zeitzone; die Party findet in Deutschland statt).
    function parseTime(text) {
        const m = /^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})$/.exec(text || '');
        return m ? new Date(+m[1], +m[2] - 1, +m[3], +m[4], +m[5]) : null;
    }
    const fmtDay = date => date.toLocaleDateString('de-DE', { weekday: 'short', day: '2-digit', month: '2-digit' });
    const fmtDayLong = date => date.toLocaleDateString('de-DE', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
    const fmtTime = date => date.toLocaleTimeString('de-DE', { hour: '2-digit', minute: '2-digit' });
    const sameDay = (a, b) => a.toDateString() === b.toDateString();
    function fmtRange(startText, endText) {
        const start = parseTime(startText);
        const end = parseTime(endText);
        if (!start || !end) return '';
        return sameDay(start, end)
            ? `${fmtDay(start)} ${fmtTime(start)}–${fmtTime(end)}`
            : `${fmtDay(start)} ${fmtTime(start)} – ${fmtDay(end)} ${fmtTime(end)}`;
    }

    function countLabel(slot) {
        return slot.max > 0 ? `${slot.players.length}/${slot.max}` : `${slot.players.length} dabei`;
    }

    function chips(people, extraClass) {
        const list = el('ul', 'netzje-chips');
        for (const person of people) {
            list.appendChild(el('li', `netzje-chip${extraClass ? ' ' + extraClass : ''}`, person.name));
        }
        return list;
    }

    // ===== Hintergrundbild der Party =====
    function renderBackground() {
        const url = state.data.party.background;
        const show = Boolean(url) && !state.data.party.over;
        document.body.classList.toggle('netzje-has-bg', show);
        if (show) document.body.style.setProperty('--netzje-bg', `url("${url}")`);
        else document.body.style.removeProperty('--netzje-bg');
        const preview = byId('pBackgroundPreview');
        preview.hidden = !url;
        if (url) preview.src = url;
        byId('pBackgroundNone').hidden = Boolean(url);
        byId('pBackgroundRemove').hidden = !url;
    }

    // Im Browser auf höchstens 1920 px verkleinern (spart Upload), als JPEG.
    function shrinkImage(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onerror = () => reject(new Error('Die Datei konnte nicht gelesen werden.'));
            reader.onload = () => {
                const img = new Image();
                img.onerror = () => reject(new Error('Die Datei ist kein gültiges Bild.'));
                img.onload = () => {
                    const scale = Math.min(1, 1920 / img.naturalWidth);
                    const canvas = document.createElement('canvas');
                    canvas.width = Math.round(img.naturalWidth * scale);
                    canvas.height = Math.round(img.naturalHeight * scale);
                    canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                    resolve(canvas.toDataURL('image/jpeg', 0.85));
                };
                img.src = reader.result;
            };
            reader.readAsDataURL(file);
        });
    }

    byId('pBackgroundPick').addEventListener('click', () => byId('pBackgroundFile').click());
    byId('pBackgroundFile').addEventListener('change', async event => {
        const file = event.target.files[0];
        event.target.value = '';
        if (!file) return;
        const pick = byId('pBackgroundPick');
        pick.disabled = true;
        pick.textContent = 'Wird hochgeladen …';
        try {
            const image = await shrinkImage(file);
            await runAction('admin_netzje_background', { image }, byId('partyError'), 'Hintergrundbild gespeichert.');
        } catch (error) {
            byId('partyError').textContent = error.message;
            byId('partyError').hidden = false;
        } finally {
            pick.disabled = false;
            pick.textContent = 'Bild wählen …';
        }
    });
    byId('pBackgroundRemove').addEventListener('click', async () => {
        if (!confirm('Hintergrundbild dieser Party entfernen?')) return;
        await runAction('admin_netzje_background', { image: '' }, byId('partyError'), 'Hintergrundbild entfernt.');
    });

    // ===== Party =====
    function renderParty() {
        const { party, logged_in: loggedIn, is_admin: isAdmin } = state.data;
        const body = byId('partyBody');
        const planned = Boolean(party.start && party.end);
        byId('editPartyButton').hidden = !isAdmin;
        byId('newPartyButton').hidden = !isAdmin || !planned;
        byId('editPartyButton').textContent = party.over ? 'Letzte Party bearbeiten' : 'Party bearbeiten';
        byId('newPartyButton').textContent = party.over ? 'Nächste Party planen' : 'Neue Party';
        byId('newPartyButton').className = party.over ? 'primary-button' : 'danger-button';
        const attend = byId('attendButton');
        const status = party.my_status || 'none';
        const full = party.seats > 0 && party.seats_taken >= party.seats;
        attend.hidden = !loggedIn || !planned || party.over || status === 'declined' || party.seats <= 0;
        attend.textContent = {
            none: full ? 'Platz anfragen (alle vergeben)' : 'Platz anfragen',
            pending: 'Anfrage zurückziehen',
            approved: 'Ich komme doch nicht',
        }[status] || 'Platz anfragen';
        attend.className = status === 'none' ? 'primary-button' : 'secondary-button';

        const title = byId('partyTitle');
        title.replaceChildren();
        if (party.over) {
            title.append(el('span', 'accent', 'Nächste'), ' Netzje');
            body.replaceChildren(el('p', 'widget-empty', isAdmin
                ? 'Die letzte Party ist vorbei und steht jetzt unten in der Historie. Mit „Nächste Party planen“ legst du den neuen Termin fest.'
                : 'Gerade ist keine Party geplant. Sobald der nächste Termin steht, erscheint er hier.'));
            return;
        }
        if (party.title) {
            title.textContent = party.title;
        } else {
            title.append(el('span', 'accent', 'Die'), ' Party');
        }

        if (!planned) {
            body.replaceChildren(el('p', 'widget-empty', isAdmin
                ? 'Gerade ist keine Party geplant. Mit „Party bearbeiten“ legst du Termin und Infos fest.'
                : 'Gerade ist keine Party geplant. Sobald ein Termin steht, erscheint er hier.'));
            return;
        }

        const start = parseTime(party.start);
        const end = parseTime(party.end);
        const now = new Date();
        const nodes = [];
        nodes.push(el('p', 'netzje-when', sameDay(start, end)
            ? `${fmtDayLong(start)}, ${fmtTime(start)}–${fmtTime(end)} Uhr`
            : `${fmtDayLong(start)}, ${fmtTime(start)} Uhr bis ${fmtDayLong(end)}, ${fmtTime(end)} Uhr`));
        let countdown;
        if (now >= start && now < end) {
            countdown = el('span', 'netzje-countdown live', '● Läuft gerade');
        } else if (now >= end) {
            countdown = el('span', 'netzje-countdown', 'Vorbei'); // nur bis zum nächsten Neuladen, dann Historie
        } else {
            const days = Math.floor((start - now) / 86400000);
            const hours = Math.floor(((start - now) % 86400000) / 3600000);
            countdown = el('span', 'netzje-countdown', days > 0 ? `Noch ${days} ${days === 1 ? 'Tag' : 'Tage'}` : `Noch ${hours} Std.`);
        }
        nodes.push(countdown);
        if (party.description) nodes.push(el('p', 'netzje-text', party.description));

        const grid = el('div', 'netzje-grid');
        const people = el('div', 'netzje-box');
        people.append(el('h3', '', party.seats > 0 ? `Dabei (${party.seats_taken} von ${party.seats} Plätzen)` : `Dabei (${party.attendees.length})`));
        if (party.seats > 0) {
            const bar = el('div', 'netzje-seatbar');
            const fill = el('span');
            fill.style.width = `${Math.min(100, Math.round((party.seats_taken / party.seats) * 100))}%`;
            bar.append(fill);
            people.append(bar);
        }
        if (party.attendees.length > 0) people.append(chips(party.attendees));
        else people.append(el('p', 'netzje-muted', 'Noch niemand bestätigt.'));
        const myStatus = party.my_status || 'none';
        if (myStatus === 'pending') people.append(el('p', 'netzje-status pending', 'Du hast einen Platz angefragt – ein Admin muss noch bestätigen.'));
        if (myStatus === 'approved') people.append(el('p', 'netzje-status approved', 'Dein Platz ist bestätigt. Bis bald!'));
        if (myStatus === 'declined') people.append(el('p', 'netzje-status declined', 'Deine Anfrage wurde leider abgelehnt.'));
        if (party.seats <= 0) people.append(el('p', 'netzje-muted', 'Die Plätze werden noch festgelegt.'));
        else if (!isAdmin && party.requests_count > 0) people.append(el('p', 'netzje-muted', `${party.requests_count} ${party.requests_count === 1 ? 'Anfrage wartet' : 'Anfragen warten'} auf Bestätigung.`));
        if (!loggedIn) people.append(loginHint('Zum Platz-Anfragen bitte anmelden.'));
        grid.append(people);

        if (party.has_location) {
            const where = el('div', 'netzje-box');
            where.append(el('h3', '', 'Ort'));
            where.append(loggedIn ? el('p', 'netzje-text', party.location) : loginHint('Die Adresse siehst du, wenn du angemeldet bist.'));
            grid.append(where);
        }
        if (party.info) {
            const info = el('div', 'netzje-box');
            info.append(el('h3', '', 'Mitbringen & Infos'), el('p', 'netzje-text', party.info));
            grid.append(info);
        }
        nodes.push(grid);
        if (isAdmin) nodes.push(renderRequestAdmin(party));
        body.replaceChildren(...nodes);
    }

    // Admin: offene Anfragen bestätigen/ablehnen, Bestätigte entfernen, Abgelehnte doch bestätigen
    function renderRequestAdmin(party) {
        const box = el('div', 'netzje-box netzje-requests');
        box.append(el('h3', '', `Platz-Anfragen (${party.requests.length})`));
        const decide = (person, decision, message) => runAction('admin_netzje_request', { user_id: person.id, decision }, null, message);
        const list = (people, actions) => {
            const ul = el('ul', 'netzje-request-list');
            for (const person of people) {
                const li = el('li', 'netzje-request');
                li.append(el('strong', '', person.name));
                const buttons = el('div', 'netzje-actions');
                for (const [label, className, decision, message] of actions) {
                    buttons.append(button(label, className, () => decide(person, decision, message(person))));
                }
                li.append(buttons);
                ul.append(li);
            }
            return ul;
        };
        if (party.requests.length === 0) box.append(el('p', 'netzje-muted', 'Keine offenen Anfragen.'));
        else box.append(list(party.requests, [
            ['Bestätigen', 'primary-button', 'approve', (p) => `${p.name} ist bestätigt.`],
            ['Ablehnen', 'danger-button', 'decline', (p) => `Anfrage von ${p.name} abgelehnt.`],
        ]));
        if (party.attendees.length > 0) {
            box.append(el('h3', '', `Bestätigt (${party.attendees.length})`));
            box.append(list(party.attendees, [
                ['Entfernen', 'secondary-button', 'remove', (p) => `${p.name} wurde entfernt.`],
            ]));
        }
        if (party.declined.length > 0) {
            box.append(el('h3', '', `Abgelehnt (${party.declined.length})`));
            box.append(list(party.declined, [
                ['Doch bestätigen', 'secondary-button', 'approve', (p) => `${p.name} ist bestätigt.`],
                ['Entfernen', 'secondary-button', 'remove', (p) => `${p.name} wurde entfernt.`],
            ]));
        }
        return box;
    }

    function loginHint(text) {
        const hint = el('p', 'netzje-muted');
        hint.append(`${text} `);
        const link = el('a', '', 'Zur Anmeldung');
        link.href = 'kalender.php#anmelden';
        hint.append(link);
        return hint;
    }

    // ===== Essen bestellen =====
    const fmtEuro = cents => (cents / 100).toLocaleString('de-DE', { style: 'currency', currency: 'EUR' });
    const priceInput = cents => (cents === null || cents === undefined) ? '' : (cents / 100).toFixed(2).replace('.', ',');

    function renderFood() {
        const { food, party, is_admin: isAdmin } = state.data;
        const panel = byId('foodPanel');
        if (!food || !(party.start && party.end) && food.rounds.length === 0) { panel.hidden = true; return; }
        // Nach der Party nur noch, solange etwas offen ist (Admins auch bei fehlendem Preis)
        const unsettled = food.rounds.some(round => round.orders.some(order => !order.paid && (isAdmin || order.price !== null)));
        if (party.over && !unsettled) { panel.hidden = true; return; }
        panel.hidden = false;
        byId('foodTitle').textContent = party.over ? 'abrechnen' : 'bestellen';
        byId('addFoodRoundButton').hidden = !isAdmin || !party.start || party.over;
        const note = byId('foodNote');
        note.textContent = party.over
            ? 'Von der letzten Party sind noch Beträge offen. Sobald alles bezahlt ist, verschwindet dieser Bereich.'
            : food.rounds.length > 0
            ? (isAdmin ? 'Nur bestätigte Teilnehmer und Admins sehen diesen Bereich.' : 'Trag ein, was du willst, solange die Runde offen ist. Nur Teilnehmer sehen die Liste.')
            : (isAdmin ? 'Noch keine Bestellrunde. Mit „Bestellrunde starten“ legst du fest, wo bestellt wird – dann tragen alle Teilnehmer ihre Wünsche ein.'
                : 'Sobald ein Admin eine Bestellrunde startet (z. B. Pizza), trägst du hier ein, was du bestellen willst.');
        // Admin: wen der Discord-Bot nicht anschreiben kann
        const unlinked = byId('foodUnlinked');
        const missing = isAdmin && Array.isArray(food.unlinked) ? food.unlinked : [];
        unlinked.hidden = !isAdmin || (food.bot_ready && missing.length === 0);
        if (isAdmin && !food.bot_ready) {
            unlinked.textContent = 'Der Discord-Bot kann noch niemanden anschreiben: In der config.php fehlt BOT_SHARED_TOKEN (derselbe Wert wie WEBSITE_API_TOKEN beim Bot).';
        } else if (missing.length > 0) {
            unlinked.textContent = `Ohne Discord-Verknüpfung – der Bot erreicht sie nicht: ${missing.join(', ')}. Verknüpfen unter „Mein Account“ oder im Adminbereich (Benutzer bearbeiten).`;
        }
        const nodes = [];
        const done = [];
        for (const round of food.rounds) {
            const card = renderFoodRound(round, food, isAdmin);
            if (round.status === 'closed' && round.all_paid) done.push([round, card]);
            else nodes.push(card);
        }
        for (const [round, card] of done) {
            // Bestellte und komplett bezahlte Runden zusammengeklappt
            const details = el('details', 'food-done');
            details.open = foodState.expanded.has(round.id);
            details.addEventListener('toggle', () => { if (details.open) foodState.expanded.add(round.id); else foodState.expanded.delete(round.id); });
            details.append(el('summary', '', `✓ ${round.shop} – erledigt (${round.orders.length} ${round.orders.length === 1 ? 'Bestellung' : 'Bestellungen'}, ${fmtEuro(round.total)})`), card);
            nodes.push(details);
        }
        byId('foodRounds').replaceChildren(...nodes);
    }

    function renderFoodRound(round, food, isAdmin) {
        const open = round.status === 'open';
        const card = el('article', `netzje-box food-round${open ? ' open' : ''}`);
        const head = el('div', 'food-round-head');
        const title = el('h3', '', round.shop);
        head.append(title);
        let statusText = open ? '● Offen' : 'Bestellt – Liste gesperrt';
        const deadline = parseTime(round.deadline);
        if (open && deadline) {
            const minutes = Math.round((deadline - new Date()) / 60000);
            statusText += minutes > 0
                ? ` · Bestellschluss ${fmtTime(deadline)} Uhr (${minutes >= 60 ? `noch ${Math.floor(minutes / 60)} Std. ${minutes % 60} Min.` : `noch ${minutes} Min.`})`
                : ` · Bestellschluss ${fmtTime(deadline)} Uhr war schon`;
        }
        head.append(el('span', `food-status${open ? ' open' : ''}${open && deadline && deadline < new Date() ? ' late' : ''}`, statusText));
        card.append(head);
        if (round.link || round.note) {
            const meta = el('p', 'food-meta');
            if (round.link) {
                const link = el('a', '', 'Speisekarte ↗');
                link.href = round.link;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                meta.append(link);
            }
            if (round.note) meta.append(round.link ? ' · ' : '', round.note);
            card.append(meta);
        }

        // Eigene Bestellung
        const mine = round.orders.find(order => order.mine);
        if (food.can_order) {
            const own = el('div', 'food-mine');
            if (mine) {
                own.append(el('strong', '', 'Deine Bestellung: '), mine.text);
                if (mine.price !== null) own.append(el('span', 'food-price', ` – ${fmtEuro(mine.price)}`));
                if (mine.price !== null) own.append(el('span', `food-paid-badge${mine.paid ? ' paid' : ''}`, mine.paid ? 'bezahlt' : 'noch nicht bezahlt'));
                if (open) {
                    const actions = el('div', 'netzje-actions');
                    actions.append(button('Ändern', 'secondary-button', () => openFoodOrder(round, mine, false)));
                    actions.append(button('Löschen', 'secondary-button', () => deleteFoodOrder(round, mine)));
                    own.append(actions);
                }
            } else if (open) {
                own.append(button('Meine Bestellung eintragen', 'primary-button', () => openFoodOrder(round, null, false)));
            } else {
                own.append(el('span', 'netzje-muted', 'Du hast in dieser Runde nichts bestellt.'));
            }
            card.append(own);
        }

        // Alle Bestellungen
        if (round.orders.length === 0) {
            card.append(el('p', 'netzje-muted', 'Noch keine Bestellungen.'));
        } else {
            const list = el('ul', 'food-orders');
            for (const order of round.orders) {
                const li = el('li', `food-order${order.mine ? ' mine' : ''}${order.paid ? ' paid' : ''}`);
                const who = el('span', 'food-who', order.name);
                if (order.guest) who.append(el('small', '', ' (Gast)'));
                li.append(who, el('span', 'food-text', order.text), el('span', 'food-price', order.price === null ? '–' : fmtEuro(order.price)));
                const paidCell = el('span', 'food-paid');
                if (isAdmin) {
                    const label = el('label', 'food-paid-toggle');
                    const box = document.createElement('input');
                    box.type = 'checkbox';
                    box.checked = order.paid;
                    box.addEventListener('change', () => {
                        box.disabled = true;
                        runAction('admin_netzje_food_paid', { round_id: round.id, order_id: order.id, paid: box.checked }, null,
                            box.checked ? `${order.name} hat bezahlt.` : `${order.name}: wieder offen.`);
                    });
                    label.append(box, ' bezahlt');
                    paidCell.append(label);
                    const actions = el('span', 'food-row-actions');
                    actions.append(button('Ändern', 'link-button', () => openFoodOrder(round, order, true)));
                    actions.append(button('Löschen', 'link-button', () => deleteFoodOrder(round, order)));
                    paidCell.append(actions);
                } else if (order.price !== null) {
                    paidCell.append(el('span', `food-paid-badge${order.paid ? ' paid' : ''}`, order.paid ? 'bezahlt' : 'offen'));
                }
                li.append(paidCell);
                list.append(li);
            }
            card.append(list);
        }

        // Summen
        const sums = [`${round.orders.length} ${round.orders.length === 1 ? 'Bestellung' : 'Bestellungen'}`, `Summe ${fmtEuro(round.total)}`];
        if (round.total > 0) sums.push(`bezahlt ${fmtEuro(round.paid_total)}`, `offen ${fmtEuro(round.total - round.paid_total)}`);
        if (round.without_price > 0) sums.push(`${round.without_price} ohne Preis`);
        card.append(el('p', 'food-sum', sums.join(' · ')));

        const actions = el('div', 'netzje-actions food-actions');
        if (round.orders.length > 0) actions.append(button('Liste kopieren', 'secondary-button', () => copyFoodList(round)));
        if (isAdmin) {
            actions.append(button('Für jemanden eintragen', 'secondary-button', () => openFoodOrder(round, null, true)));
            actions.append(button('Runde bearbeiten', 'secondary-button', () => openFoodRound(round)));
            actions.append(button('Löschen', 'danger-button', () => deleteFoodRound(round)));
            actions.append(open
                ? button('Bestellt – Runde schließen', 'primary-button', () => runAction('admin_netzje_food_round_status', { id: round.id, status: 'closed' }, null, 'Runde geschlossen – jetzt kann niemand mehr etwas ändern.'))
                : button('Wieder öffnen', 'secondary-button', () => runAction('admin_netzje_food_round_status', { id: round.id, status: 'open' }, null, 'Runde wieder offen.')));
        }
        if (isAdmin && !open && round.orders.some(order => !order.paid && order.price !== null)) {
            actions.append(button('An Bezahlen erinnern', 'secondary-button', () => remindFoodPayment(round)));
        }
        if (actions.childElementCount > 0) card.append(actions);
        if (isAdmin && round.pay_remind_at) {
            const at = parseTime(round.pay_remind_at);
            if (at) card.append(el('p', 'netzje-muted', `Zahlungserinnerung zuletzt angestoßen: ${fmtDay(at)} ${fmtTime(at)} Uhr (der Discord-Bot verschickt sie innerhalb einer Minute).`));
        }
        return card;
    }

    // Text zum Vorlesen am Telefon bzw. für den Chat
    async function copyFoodList(round) {
        const lines = [`${round.shop} – ${round.orders.length} ${round.orders.length === 1 ? 'Bestellung' : 'Bestellungen'}`];
        for (const order of round.orders) {
            lines.push(`• ${order.name}: ${order.text.replace(/\s*\n\s*/g, ', ')}${order.price === null ? '' : ` – ${fmtEuro(order.price)}`}`);
        }
        lines.push(`Summe: ${fmtEuro(round.total)}${round.without_price > 0 ? ` (+ ${round.without_price} ohne Preis)` : ''}`);
        const text = lines.join('\n');
        try {
            await navigator.clipboard.writeText(text);
            showToast('Bestellliste kopiert.');
        } catch {
            window.prompt('Zum Kopieren markieren:', text);
        }
    }

    function openFoodRound(round) {
        foodState.editingRoundId = round ? round.id : 0;
        byId('foodRoundDialogTitle').textContent = round ? 'Bestellrunde bearbeiten' : 'Bestellrunde starten';
        byId('saveFoodRoundButton').textContent = round ? 'Speichern' : 'Starten';
        byId('frShop').value = round ? round.shop : '';
        byId('frLink').value = round ? round.link : '';
        byId('frNote').value = round ? round.note : '';
        byId('frDeadline').value = round ? round.deadline : '';
        byId('foodRoundError').hidden = true;
        byId('foodRoundDialog').showModal();
    }

    function openFoodOrder(round, order, adminMode) {
        const { party } = state.data;
        foodState.roundId = round.id;
        foodState.orderId = order ? order.id : 0;
        foodState.adminMode = adminMode;
        const forOther = adminMode && !order;
        byId('foodOrderDialogTitle').textContent = adminMode ? (order ? `Bestellung von ${order.name}` : 'Für jemanden eintragen') : 'Meine Bestellung';
        byId('foodOrderMeta').textContent = round.shop + (round.status === 'open' ? '' : ' · Runde ist schon bestellt');
        byId('foOrderForRow').hidden = !forOther;
        const select = byId('foOrderFor');
        select.replaceChildren();
        if (forOther) {
            const ordered = new Set(round.orders.filter(item => !item.guest).map(item => item.user_id));
            for (const person of party.attendees) {
                const option = el('option', '', ordered.has(person.id) ? `${person.name} (hat schon – wird ersetzt)` : person.name);
                option.value = String(person.id);
                select.append(option);
            }
            const guest = el('option', '', 'Gast ohne Account …');
            guest.value = '0';
            select.append(guest);
            select.value = party.attendees.find(person => !ordered.has(person.id)) ? String(party.attendees.find(person => !ordered.has(person.id)).id) : '0';
        }
        byId('foGuest').value = order && order.guest ? order.name : '';
        byId('foGuestRow').hidden = !(forOther ? select.value === '0' : (adminMode && order && order.guest));
        byId('foText').value = order ? order.text : '';
        byId('foPrice').value = order ? priceInput(order.price) : '';
        byId('foodOrderError').hidden = true;
        byId('foodOrderDialog').showModal();
        byId('foText').focus();
    }

    byId('foOrderFor').addEventListener('change', () => { byId('foGuestRow').hidden = byId('foOrderFor').value !== '0'; });

    byId('saveFoodOrderButton').addEventListener('click', async () => {
        const save = byId('saveFoodOrderButton');
        byId('foodOrderError').hidden = true;
        const payload = { round_id: foodState.roundId, text: byId('foText').value, price: byId('foPrice').value };
        if (foodState.adminMode && foodState.orderId) {
            payload.order_id = foodState.orderId;
            if (!byId('foGuestRow').hidden) payload.name = byId('foGuest').value;
        } else if (foodState.adminMode) {
            payload.user_id = Number(byId('foOrderFor').value);
            if (payload.user_id === 0) payload.name = byId('foGuest').value;
        }
        save.disabled = true;
        const ok = await runAction('netzje_food_order_save', payload, byId('foodOrderError'), 'Bestellung gespeichert.');
        save.disabled = false;
        if (ok) byId('foodOrderDialog').close();
    });

    async function deleteFoodOrder(round, order) {
        if (!confirm(order.mine ? 'Deine Bestellung löschen?' : `Bestellung von ${order.name} löschen?`)) return;
        await runAction('netzje_food_order_delete', { round_id: round.id, order_id: order.id }, null, 'Bestellung gelöscht.');
    }

    async function remindFoodPayment(round) {
        const unpaid = round.orders.filter(order => !order.paid && order.price !== null);
        if (!confirm(`Der Discord-Bot schreibt ${unpaid.length === 1 ? 'einer Person' : `${unpaid.length} Personen`} mit offenem Betrag eine Direktnachricht (${unpaid.map(order => order.name).join(', ')}). Gäste ohne Account erreicht er nicht. Erinnern?`)) return;
        await runAction('admin_netzje_food_pay_remind', { id: round.id }, null, 'Erinnerung angestoßen – der Bot verschickt sie gleich.');
    }

    async function deleteFoodRound(round) {
        if (!confirm(`Bestellrunde „${round.shop}“ mit ${round.orders.length} ${round.orders.length === 1 ? 'Bestellung' : 'Bestellungen'} löschen?`)) return;
        await runAction('admin_netzje_food_round_delete', { id: round.id }, null, 'Bestellrunde gelöscht.');
    }

    byId('addFoodRoundButton').addEventListener('click', () => openFoodRound(null));

    byId('saveFoodRoundButton').addEventListener('click', async () => {
        const save = byId('saveFoodRoundButton');
        byId('foodRoundError').hidden = true;
        save.disabled = true;
        const ok = await runAction('admin_netzje_food_round_save', {
            id: foodState.editingRoundId,
            shop: byId('frShop').value,
            link: byId('frLink').value,
            deadline: byId('frDeadline').value,
            note: byId('frNote').value,
        }, byId('foodRoundError'), foodState.editingRoundId ? 'Bestellrunde gespeichert.' : 'Bestellrunde gestartet – jetzt können alle eintragen.');
        save.disabled = false;
        if (ok) byId('foodRoundDialog').close();
    });

    // ===== Stream =====
    let streamKey = '';
    function renderStream() {
        const { party } = state.data;
        const panel = byId('streamPanel');
        if (party.stream_type === 'none' || !party.stream || !party.start || party.over) {
            byId('streamBody').replaceChildren(); // laufenden Player beenden
            panel.hidden = true;
            streamKey = '';
            return;
        }
        panel.hidden = false;
        const start = parseTime(party.start);
        const end = parseTime(party.end);
        const now = new Date();
        const live = now >= new Date(start.getTime() - STREAM_LEAD_MS) && now < end;
        const key = `${party.stream_type}:${party.stream}:${live}`;
        if (key === streamKey) return; // Player beim automatischen Neuladen nicht neu starten
        streamKey = key;
        const body = byId('streamBody');
        const pageUrl = party.stream_type === 'twitch' ? `https://www.twitch.tv/${party.stream}` : `https://www.youtube.com/watch?v=${party.stream}`;
        if (!live) {
            const text = el('p', 'netzje-muted');
            text.append(`Der Stream läuft während der Party (ab ${fmtTime(start)} Uhr am ${fmtDay(start)}): `);
            const link = el('a', '', party.stream_type === 'twitch' ? `twitch.tv/${party.stream}` : 'YouTube');
            link.href = pageUrl;
            link.target = '_blank';
            link.rel = 'noopener';
            text.append(link);
            body.replaceChildren(text);
            return;
        }
        const frame = document.createElement('iframe');
        frame.src = party.stream_type === 'twitch'
            ? `https://player.twitch.tv/?channel=${encodeURIComponent(party.stream)}&parent=${encodeURIComponent(STREAM_PARENT)}&muted=true`
            : `https://www.youtube-nocookie.com/embed/${encodeURIComponent(party.stream)}`;
        frame.allow = 'autoplay; fullscreen; picture-in-picture';
        frame.allowFullscreen = true;
        frame.title = 'Live-Stream';
        const box = el('div', 'netzje-stream');
        box.append(frame);
        body.replaceChildren(box);
    }

    // ===== Stundenplan =====
    function plannedSlots() { return state.data.slots.filter(slot => slot.status === 'planned'); }

    // Spuren verteilen: jedes Spiel in die erste Spur, in der es nichts überdeckt.
    function assignLanes(slots) {
        const laneEnds = [];
        return slots.map(slot => {
            let lane = laneEnds.findIndex(endText => endText <= slot.start);
            if (lane === -1) { lane = laneEnds.length; laneEnds.push(slot.end); } else { laneEnds[lane] = slot.end; }
            return { slot, lane };
        });
    }

    function renderTimeline() {
        const { party } = state.data;
        const start = parseTime(party.start);
        const end = parseTime(party.end);
        const timeline = byId('timeline');
        const hours = Math.max(1, (end - start) / 3600000);
        const width = Math.ceil(hours * HOUR_PX);
        const x = date => ((date - start) / 3600000) * HOUR_PX;
        const placed = assignLanes(plannedSlots());
        const lanes = Math.max(1, ...placed.map(item => item.lane + 1));
        timeline.style.width = `${width}px`;
        timeline.style.height = `${44 + lanes * LANE_PX + 8}px`;

        const ruler = el('div', 'netzje-ruler');
        const nodes = [ruler];
        const first = new Date(start);
        first.setMinutes(0, 0, 0);
        if (first < start) first.setHours(first.getHours() + 1);
        for (let t = new Date(first); t <= end; t.setHours(t.getHours() + 1)) {
            const left = x(t);
            if (t.getHours() === 0 || t.getTime() === first.getTime()) {
                const day = el('span', 'netzje-day', fmtDay(t));
                day.style.left = `${left}px`;
                ruler.append(day);
            }
            const tick = el('span', 'netzje-tick', String(t.getHours()).padStart(2, '0'));
            tick.style.left = `${left}px`;
            ruler.append(tick);
            const line = el('span', 'netzje-gridline');
            line.style.left = `${left}px`;
            nodes.push(line);
        }
        for (const { slot, lane } of placed) {
            const block = button('', 'netzje-block' + (slot.signed_up ? ' mine' : '') + (slot.max > 0 && slot.players.length >= slot.max ? ' full' : ''), () => openDetail(slot.id));
            const s = parseTime(slot.start);
            const e = parseTime(slot.end);
            block.style.left = `${x(s) + 2}px`;
            block.style.width = `${Math.max(28, x(e) - x(s) - 4)}px`;
            block.style.top = `${44 + lane * LANE_PX + 6}px`;
            block.style.height = `${LANE_PX - 8}px`;
            block.title = `${slot.game} · ${fmtRange(slot.start, slot.end)} · ${countLabel(slot)}`;
            block.append(el('strong', '', slot.game), el('small', '', `${fmtTime(s)}–${fmtTime(e)} · ${countLabel(slot)}${slot.signed_up ? ' · du bist dabei' : ''}`));
            nodes.push(block);
        }
        const now = new Date();
        if (now >= start && now <= end) {
            const line = el('span', 'netzje-now');
            line.style.left = `${x(now)}px`;
            nodes.push(line);
        }
        timeline.replaceChildren(...nodes);
    }

    function slotRow(slot, onClick) {
        const row = button('', 'netzje-row' + (slot.signed_up ? ' mine' : ''), onClick);
        const s = parseTime(slot.start);
        const e = parseTime(slot.end);
        const game = el('span', 'game', slot.game);
        const sub = [
            sameDay(s, e) ? '' : `bis ${fmtDay(e)}`,
            slot.note,
            slot.status === 'proposed' && slot.proposed_by ? `vorgeschlagen von ${slot.proposed_by}` : '',
            slot.signed_up ? 'du bist dabei' : '',
        ].filter(Boolean).join(' · ');
        if (sub) game.append(el('small', '', sub));
        row.append(
            el('span', 'time', `${fmtTime(s)}–${fmtTime(e)}`),
            game,
            el('span', 'count', slot.status === 'proposed' ? fmtDay(s) : countLabel(slot)),
        );
        return row;
    }

    function renderList() {
        const list = byId('timetableList');
        const groups = new Map();
        for (const slot of plannedSlots()) {
            const key = fmtDayLong(parseTime(slot.start));
            if (!groups.has(key)) groups.set(key, []);
            groups.get(key).push(slot);
        }
        const nodes = [];
        for (const [day, slots] of groups) {
            const ol = el('ol');
            for (const slot of slots) {
                const li = el('li');
                li.append(slotRow(slot, () => openDetail(slot.id)));
                ol.append(li);
            }
            nodes.push(el('h3', '', day), ol);
        }
        list.replaceChildren(...nodes);
    }

    function renderProposals() {
        const { logged_in: loggedIn, is_admin: isAdmin } = state.data;
        const proposals = state.data.slots.filter(slot => slot.status === 'proposed');
        byId('proposalsTitle').textContent = `Vorgeschlagene Spiele (${proposals.length})`;
        let note;
        if (proposals.length === 0) {
            note = loggedIn && !isAdmin ? 'Noch keine Vorschläge. Mit „Spiel vorschlagen“ bringst du eins ins Spiel.' : 'Noch keine Vorschläge.';
        } else if (isAdmin) {
            note = 'Anklicken, um einen Vorschlag zu übernehmen (Zeit und Plätze kannst du dabei anpassen) oder zu löschen.';
        } else {
            note = 'Noch nicht im Stundenplan – ein Admin übernimmt Vorschläge.' + (loggedIn ? ' Deine eigenen kannst du zurückziehen.' : '');
        }
        byId('proposalsNote').textContent = note;
        const list = byId('proposalsList');
        list.replaceChildren(...proposals.map(slot => {
            const li = el('li');
            li.append(slotRow(slot, () => openDetail(slot.id)));
            return li;
        }));
    }

    function renderTimetable() {
        const { party, logged_in: loggedIn, is_admin: isAdmin } = state.data;
        const panel = byId('timetablePanel');
        const planned = Boolean(party.start && party.end);
        panel.hidden = !planned || party.over;
        if (panel.hidden) return;
        byId('addSlotButton').hidden = !isAdmin;
        byId('proposeButton').hidden = !loggedIn || isAdmin;
        const count = plannedSlots().length;
        byId('timetableNote').textContent = count === 0
            ? (isAdmin ? 'Noch keine Spiele eingetragen. Mit „Spiel eintragen“ füllst du den Stundenplan.' : 'Noch keine Spiele im Stundenplan.')
            : 'Ein Spiel anklicken, um zu sehen, wer dabei ist, und dich anzumelden.' + (loggedIn ? '' : ' Anmelden geht nur mit Account.');
        byId('timelineWrap').hidden = count === 0;
        byId('plannedBox').hidden = count === 0;
        byId('plannedTitle').textContent = `Eingetragene Spiele (${count})`;
        renderTimeline();
        renderList();
        renderProposals();
    }

    // ===== Historie =====
    function renderHistory() {
        const { history, is_admin: isAdmin } = state.data;
        byId('historyPanel').hidden = history.length === 0;
        byId('historyList').replaceChildren(...history.map(entry => {
            const key = `${entry.start} ${entry.title}`;
            const details = el('details', 'netzje-box netzje-past');
            details.open = historyState.open.has(key);
            details.addEventListener('toggle', () => { if (details.open) historyState.open.add(key); else historyState.open.delete(key); });

            const start = parseTime(entry.start);
            const end = parseTime(entry.end);
            const date = d => d.toLocaleDateString('de-DE', { day: 'numeric', month: 'long', year: 'numeric' });
            const facts = [sameDay(start, end) ? date(start) : `${date(start)} – ${date(end)}`, `${entry.attendees.length} dabei`];
            if (entry.games.length > 0) facts.push(`${entry.games.length} ${entry.games.length === 1 ? 'Spiel' : 'Spiele'}`);
            const summary = el('summary');
            summary.append(el('strong', '', entry.title || 'Netzje'), el('span', '', facts.join(' · ')));
            details.append(summary);

            details.append(el('h3', '', 'Dabei'), entry.attendees.length > 0 ? chips(entry.attendees) : el('p', 'netzje-muted', 'Keine Teilnehmer eingetragen.'));
            if (entry.games.length > 0) {
                const list = el('ul', 'netzje-past-games');
                for (const game of entry.games) {
                    const li = el('li');
                    li.append(el('span', 'time', fmtRange(game.start, game.end)), el('strong', '', game.game));
                    if (game.players.length > 0) li.append(el('span', 'players', game.players.map(person => person.name).join(', ')));
                    list.append(li);
                }
                details.append(el('h3', '', 'Stundenplan'), list);
            }
            if (isAdmin && entry.archived) {
                const actions = el('div', 'netzje-actions');
                actions.append(button('Aus der Historie löschen', 'danger-button', () => deleteHistory(entry)));
                details.append(actions);
            }
            return details;
        }));
    }

    async function deleteHistory(entry) {
        if (!confirm(`„${entry.title || 'Netzje'}“ aus der Historie löschen? Die Party fehlt dann auch in den Spielerprofilen und im Jahresrückblick.`)) return;
        await runAction('admin_netzje_history_delete', { start: entry.start, title: entry.title }, null, 'Aus der Historie gelöscht.');
    }

    // ===== Details eines Spiels =====
    function openDetail(id) {
        state.openSlotId = id;
        renderDetail();
        byId('detailError').hidden = true;
        if (!byId('detailDialog').open) byId('detailDialog').showModal();
    }

    function renderDetail() {
        const slot = state.data.slots.find(item => item.id === state.openSlotId);
        const dialog = byId('detailDialog');
        if (!slot || state.data.party.over) { if (dialog.open) dialog.close(); return; }
        const { logged_in: loggedIn, is_admin: isAdmin } = state.data;
        byId('detailTitle').textContent = slot.game;
        byId('detailMeta').textContent = [fmtRange(slot.start, slot.end), slot.max > 0 ? `${slot.max} Plätze` : 'ohne Platzlimit', slot.note].filter(Boolean).join(' · ');
        const body = byId('detailBody');
        const actions = byId('detailActions');
        const nodes = [];
        const buttons = [];
        if (slot.status === 'proposed') {
            nodes.push(el('p', 'netzje-muted', `Vorschlag${slot.proposed_by ? ` von ${slot.proposed_by}` : ''} – noch nicht im Stundenplan.`));
            if (isAdmin) {
                buttons.push(button('Löschen', 'danger-button', () => deleteSlot(slot.id)));
                buttons.push(button('Übernehmen …', 'primary-button', () => { byId('detailDialog').close(); openSlotEditor(slot, 'admin'); }));
            } else if (slot.own_proposal) {
                buttons.push(button('Zurückziehen', 'danger-button', () => withdraw(slot.id)));
            }
        } else {
            nodes.push(el('h3', 'stats-section', `Dabei (${countLabel(slot)})`));
            nodes.push(slot.players.length > 0 ? chips(slot.players) : el('p', 'netzje-muted', 'Noch niemand angemeldet.'));
            if (slot.waitlist.length > 0) {
                nodes.push(el('h3', 'stats-section', `Warteliste (${slot.waitlist.length})`));
                nodes.push(chips(slot.waitlist, 'wait'));
                nodes.push(el('p', 'netzje-muted', 'Sagt jemand ab, rückt die Warteliste der Reihe nach automatisch nach.'));
            }
            if (!loggedIn) nodes.push(loginHint('Anmelden für Spiele geht nur mit Account.'));
            if (isAdmin) {
                buttons.push(button('Löschen', 'danger-button', () => deleteSlot(slot.id)));
                buttons.push(button('Bearbeiten', 'secondary-button', () => { byId('detailDialog').close(); openSlotEditor(slot, 'admin'); }));
            }
            if (loggedIn) {
                const full = slot.max > 0 && slot.players.length >= slot.max;
                const label = slot.signed_up ? 'Abmelden' : (full ? 'Auf die Warteliste' : 'Ich spiele mit');
                buttons.push(button(label, slot.signed_up ? 'secondary-button' : 'primary-button', () => signup(slot.id, !slot.signed_up)));
            }
        }
        buttons.unshift(button('Schließen', 'secondary-button', () => byId('detailDialog').close()));
        body.replaceChildren(...nodes);
        actions.replaceChildren(...buttons);
    }

    async function runAction(action, payload, errorBox, message) {
        try {
            state.data = await api(action, payload);
            state.csrf = state.data.csrf_token || state.csrf;
            renderAll();
            if (message) showToast(message);
            return true;
        } catch (error) {
            if (errorBox) { errorBox.textContent = error.message; errorBox.hidden = false; } else { showToast(error.message); }
            return false;
        }
    }

    async function signup(id, join) {
        const slot = state.data.slots.find(item => item.id === id);
        const waiting = join && slot && slot.max > 0 && slot.players.length >= slot.max;
        await runAction('netzje_signup', { id, join }, byId('detailError'),
            join ? (waiting ? 'Du stehst auf der Warteliste.' : 'Du bist dabei!') : 'Abgemeldet.');
    }

    async function deleteSlot(id) {
        if (!confirm('Dieses Spiel wirklich löschen? Die Anmeldungen gehen dabei verloren.')) return;
        if (await runAction('admin_netzje_slot_delete', { id }, byId('detailError'), 'Gelöscht.')) byId('detailDialog').close();
    }

    async function withdraw(id) {
        if (await runAction('netzje_withdraw', { id }, byId('detailError'), 'Vorschlag zurückgezogen.')) byId('detailDialog').close();
    }

    // ===== Formulare =====
    function openSlotEditor(slot, mode) {
        const { party } = state.data;
        state.slotMode = mode;
        state.editingSlotId = slot ? slot.id : 0;
        const proposalTakeover = slot && slot.status === 'proposed';
        byId('slotDialogTitle').textContent = mode === 'propose' ? 'Spiel vorschlagen'
            : (proposalTakeover ? 'Vorschlag übernehmen' : (slot ? 'Spiel bearbeiten' : 'Spiel eintragen'));
        byId('saveSlotButton').textContent = mode === 'propose' ? 'Vorschlagen' : (proposalTakeover ? 'In den Stundenplan' : 'Speichern');
        byId('sGame').value = slot ? slot.game : '';
        byId('sStart').value = slot ? slot.start : party.start;
        byId('sEnd').value = slot ? slot.end : '';
        byId('sMax').value = slot && slot.max > 0 ? slot.max : '';
        byId('sNote').value = slot ? slot.note : '';
        for (const id of ['sStart', 'sEnd']) { byId(id).min = party.start; byId(id).max = party.end; }
        byId('slotError').hidden = true;
        byId('slotDialog').showModal();
    }

    byId('addSlotButton').addEventListener('click', () => openSlotEditor(null, 'admin'));
    byId('proposeButton').addEventListener('click', () => openSlotEditor(null, 'propose'));

    byId('saveSlotButton').addEventListener('click', async () => {
        const save = byId('saveSlotButton');
        byId('slotError').hidden = true;
        save.disabled = true;
        const payload = {
            id: state.editingSlotId,
            game: byId('sGame').value,
            start: byId('sStart').value,
            end: byId('sEnd').value,
            max: byId('sMax').value,
            note: byId('sNote').value,
        };
        const ok = await runAction(state.slotMode === 'propose' ? 'netzje_propose' : 'admin_netzje_slot_save', payload, byId('slotError'),
            state.slotMode === 'propose' ? 'Vorschlag gespeichert – ein Admin übernimmt ihn.' : 'Gespeichert.');
        save.disabled = false;
        if (ok) byId('slotDialog').close();
    });

    function openPartyEditor() {
        const { party } = state.data;
        byId('pTitle').value = party.title;
        byId('pStart').value = party.start;
        byId('pEnd').value = party.end;
        byId('pSeats').value = party.seats > 0 ? party.seats : '';
        byId('pDescription').value = party.description;
        byId('pLocation').value = party.location || '';
        byId('pInfo').value = party.info;
        byId('pStreamType').value = party.stream_type;
        byId('pStream').value = party.stream;
        byId('partyError').hidden = true;
        byId('partyDialog').showModal();
    }
    byId('editPartyButton').addEventListener('click', openPartyEditor);

    byId('savePartyButton').addEventListener('click', async () => {
        const save = byId('savePartyButton');
        byId('partyError').hidden = true;
        save.disabled = true;
        const ok = await runAction('admin_netzje_save', {
            title: byId('pTitle').value,
            start: byId('pStart').value,
            end: byId('pEnd').value,
            seats: byId('pSeats').value,
            description: byId('pDescription').value,
            location: byId('pLocation').value,
            info: byId('pInfo').value,
            stream_type: byId('pStreamType').value,
            stream: byId('pStream').value,
        }, byId('partyError'), 'Party gespeichert.');
        save.disabled = false;
        if (ok) byId('partyDialog').close();
    });

    byId('newPartyButton').addEventListener('click', async () => {
        const { party, food } = state.data;
        const started = parseTime(party.start) <= new Date();
        const unpaid = (food ? food.rounds : []).reduce((sum, round) => sum + round.total - round.paid_total, 0);
        const question = (started
            ? 'Nächste Party planen? Termin, Teilnehmer und Spiele der bisherigen bleiben in der Historie. Sitzbelegung, Platz-Anfragen, Spielvorschläge, Essensbestellungen und Hintergrundbild werden gelöscht.'
            : 'Neue Party anlegen? Die geplante hat noch nicht stattgefunden und kommt nicht in die Historie: Termin, Stundenplan, Anmeldungen, Platz-Anfragen, Teilnehmer, Essensbestellungen und Hintergrundbild werden gelöscht.')
            + ' Titel, Texte, Plätze und Stream bleiben als Vorlage stehen.'
            + (unpaid > 0 ? `\n\nAchtung: Beim Essen sind noch ${fmtEuro(unpaid)} offen. Die Abrechnung geht dabei verloren.` : '');
        if (!confirm(question)) return;
        if (await runAction('admin_netzje_new', {}, null, 'Bereit für die nächste Party – jetzt den Termin eintragen.')) openPartyEditor();
    });

    byId('attendButton').addEventListener('click', async () => {
        const status = state.data.party.my_status || 'none';
        const attend = status === 'none';
        await runAction('netzje_attend', { attend }, null, {
            none: 'Platz angefragt – ein Admin bestätigt ihn.',
            pending: 'Anfrage zurückgezogen.',
            approved: 'Zusage zurückgenommen.',
        }[status]);
    });

    for (const close of document.querySelectorAll('[data-close-dialog]')) {
        close.addEventListener('click', () => byId(close.dataset.closeDialog).close());
    }

    // ===== Laden =====
    let scrolledToNow = false;
    // ===== Sitzplan =====
    const seatingState = { editing: false, draft: null, dialogSeat: '' };

    function seatNumbers(seats) {
        const numbers = {};
        seats.forEach((seat, index) => { numbers[seat] = index + 1; });
        return numbers;
    }

    function renderSeating() {
        const { party, logged_in: loggedIn, is_admin: isAdmin } = state.data;
        const panel = byId('seatingPanel');
        const seating = party.seating || { cols: 8, rows: 5, seats: [], assign: {}, self_select: true, my_seat: '' };
        const planned = Boolean(party.start && party.end);
        panel.hidden = !planned || party.over || (seating.seats.length === 0 && !isAdmin);
        if (panel.hidden) return;

        const editing = seatingState.editing && isAdmin;
        const layout = editing ? seatingState.draft : seating;
        const assign = seating.assign || {};
        const numbers = seatNumbers(layout.seats);
        const isAttendee = party.my_status === 'approved';
        const canChoose = loggedIn && isAttendee && seating.self_select;

        byId('editSeatingButton').hidden = !isAdmin || editing;
        byId('editSeatingButton').textContent = seating.seats.length === 0 ? 'Sitzplan anlegen' : 'Sitzplan bearbeiten';
        byId('seatingEditor').hidden = !editing;
        if (editing) {
            const count = layout.seats.length;
            byId('seatingCount').textContent = count === 0 ? 'Noch kein Sitzplatz markiert' : `${count} ${count === 1 ? 'Sitzplatz' : 'Sitzplätze'} markiert`;
            byId('seatingCount').classList.toggle('is-empty', count === 0);
        }
        byId('leaveSeatButton').hidden = editing || !seating.my_seat || !(seating.self_select || isAdmin);

        const taken = Object.keys(assign).length;
        let note = seating.seats.length === 0
            ? 'Noch kein Sitzplan. Mit „Sitzplan anlegen“ legst du den Raum an.'
            : `${taken} von ${seating.seats.length} Sitzplätzen besetzt.`;
        if (!editing && seating.seats.length > 0) {
            if (party.seats > 0 && seating.seats.length !== party.seats) note += ` (Für die Party sind ${party.seats} Plätze vorgesehen.)`;
            if (isAdmin) {
                if (seating.my_seat) note += ` Du sitzt auf Platz ${numbers[seating.my_seat]}.`;
                note += ' Als Admin tippst du auf einen Platz, um dich selbst oder jemand anderen dorthin zu setzen.';
            } else if (canChoose && !seating.my_seat) note += ' Tippe auf einen freien Platz, um ihn zu nehmen.';
            else if (canChoose && seating.my_seat) note += ` Du sitzt auf Platz ${numbers[seating.my_seat]}. Ein anderer freier Platz tauscht dich um.`;
            else if (!seating.self_select) note += ' Die Plätze verteilt ein Admin.';
            else if (loggedIn && !isAttendee) note += ' Einen Platz wählen können bestätigte Teilnehmer.';
        }
        byId('seatingNote').textContent = note;

        const grid = byId('seatingGrid');
        grid.replaceChildren();
        grid.style.gridTemplateColumns = `repeat(${layout.cols}, var(--seat-size))`;
        grid.classList.toggle('editing', editing);
        for (let y = 0; y < layout.rows; y++) {
            for (let x = 0; x < layout.cols; x++) {
                const id = `${x}-${y}`;
                const isSeat = layout.seats.includes(id);
                const cell = el('button', 'seat-cell');
                cell.type = 'button';
                if (isSeat) {
                    const occupant = !editing ? assign[id] : null;
                    cell.classList.add('seat', occupant ? 'taken' : 'free');
                    if (!editing && seating.my_seat === id) cell.classList.add('mine');
                    cell.append(el('span', 'seat-number', String(numbers[id])));
                    cell.append(el('span', 'seat-name', occupant ? occupant.name : (editing ? '' : 'frei')));
                    cell.setAttribute('aria-label', `Platz ${numbers[id]}: ${occupant ? occupant.name : 'frei'}`);
                } else {
                    cell.classList.add('floor');
                    cell.setAttribute('aria-label', editing ? `Feld ${x + 1}/${y + 1}: kein Platz` : 'kein Platz');
                    if (!editing) cell.tabIndex = -1;
                }
                cell.addEventListener('click', () => onSeatClick(id, isSeat, editing));
                grid.append(cell);
            }
        }
    }

    async function onSeatClick(id, isSeat, editing) {
        const { party, is_admin: isAdmin } = state.data;
        const seating = party.seating;
        if (editing) {
            const seats = seatingState.draft.seats;
            seatingState.draft.seats = seats.includes(id) ? seats.filter((seat) => seat !== id) : [...seats, id].sort((a, b) => {
                const [ax, ay] = a.split('-').map(Number);
                const [bx, by] = b.split('-').map(Number);
                return ay - by || ax - bx;
            });
            renderSeating();
            return;
        }
        if (!isSeat) return;
        if (isAdmin) { openSeatDialog(id); return; }
        const occupant = seating.assign[id];
        if (occupant || party.my_status !== 'approved' || !seating.self_select) return;
        await runAction('netzje_seat', { seat: id }, null, `Platz ${seatNumbers(seating.seats)[id]} gehört dir.`);
    }

    function openSeatDialog(id) {
        const { party } = state.data;
        const number = seatNumbers(party.seating.seats)[id];
        seatingState.dialogSeat = id;
        byId('seatDialogTitle').textContent = `Platz ${number}`;
        const select = byId('seatUser');
        select.replaceChildren(el('option', '', '— frei —'));
        select.firstChild.value = '0';
        const current = party.seating.assign[id];
        for (const person of party.attendees) {
            const option = el('option', '', person.name);
            option.value = String(person.id);
            const seatOf = Object.entries(party.seating.assign).find(([, who]) => who.id === person.id);
            if (seatOf && seatOf[0] !== id) option.textContent += ` (jetzt Platz ${seatNumbers(party.seating.seats)[seatOf[0]]})`;
            select.append(option);
        }
        select.value = current ? String(current.id) : '0';
        // „Hier sitze ich“: Admin setzt sich selbst – ist er noch nicht bestätigt, wird er dabei bestätigt
        const mine = party.seating.my_seat === id;
        const meButton = byId('seatMeButton');
        meButton.hidden = mine || Boolean(current);
        const hint = byId('seatMeHint');
        hint.hidden = meButton.hidden || party.my_status === 'approved';
        hint.textContent = 'Du bist noch nicht als Teilnehmer bestätigt. „Hier sitze ich“ bestätigt dich und gibt dir diesen Platz.';
        byId('seatDialogError').hidden = true;
        byId('seatDialog').showModal();
    }

    byId('seatMeButton').addEventListener('click', async () => {
        const { party, my_user_id: me } = state.data;
        const seat = seatingState.dialogSeat;
        const error = byId('seatDialogError');
        error.hidden = true;
        try {
            if (party.my_status !== 'approved') {
                // Erst anfragen (falls noch nicht geschehen), dann sich selbst bestätigen
                if (party.my_status === 'none') state.data = await api('netzje_attend', { attend: true });
                state.data = await api('admin_netzje_request', { user_id: me, decision: 'approve' });
            }
        } catch (failure) {
            error.textContent = failure.message;
            error.hidden = false;
            renderAll();
            return;
        }
        const ok = await runAction('admin_netzje_seat_assign', { seat, user_id: me }, error, `Platz ${seatNumbers(state.data.party.seating.seats)[seat]} gehört dir.`);
        if (ok) byId('seatDialog').close();
    });

    byId('saveSeatButton').addEventListener('click', async () => {
        const userId = Number(byId('seatUser').value);
        const ok = await runAction('admin_netzje_seat_assign', { seat: seatingState.dialogSeat, user_id: userId }, byId('seatDialogError'), userId ? 'Platz vergeben.' : 'Platz ist wieder frei.');
        if (ok) byId('seatDialog').close();
    });

    byId('editSeatingButton').addEventListener('click', () => {
        const seating = state.data.party.seating;
        seatingState.editing = true;
        seatingState.draft = { cols: seating.cols, rows: seating.rows, seats: [...seating.seats] };
        // Leerer Plan: so viele Plätze vorbelegen, wie die Party Plätze hat (Raster passt sich an)
        const wanted = Math.min(Number(state.data.party.seats) || 0, 20 * 14);
        if (seating.seats.length === 0 && wanted > 0) {
            const cols = Math.min(20, Math.max(seating.cols, Math.min(6, wanted)));
            const rows = Math.min(14, Math.max(seating.rows, Math.ceil(wanted / cols)));
            seatingState.draft = { cols, rows, seats: [] };
            for (let i = 0; i < wanted; i++) seatingState.draft.seats.push(`${i % cols}-${Math.floor(i / cols)}`);
        }
        byId('seatCols').value = seatingState.draft.cols;
        byId('seatRows').value = seatingState.draft.rows;
        byId('seatSelfSelect').checked = seating.self_select;
        byId('seatingError').hidden = true;
        renderSeating();
    });

    for (const [inputId, key, max] of [['seatCols', 'cols', 20], ['seatRows', 'rows', 14]]) {
        byId(inputId).addEventListener('input', () => {
            const value = Math.max(2, Math.min(max, Number(byId(inputId).value) || 2));
            seatingState.draft[key] = value;
            // Sitze außerhalb des kleineren Rasters fallen weg
            seatingState.draft.seats = seatingState.draft.seats.filter((seat) => {
                const [x, y] = seat.split('-').map(Number);
                return x < seatingState.draft.cols && y < seatingState.draft.rows;
            });
            renderSeating();
        });
    }

    byId('seatAllButton').addEventListener('click', () => {
        const { cols, rows } = seatingState.draft;
        seatingState.draft.seats = [];
        for (let y = 0; y < rows; y++) for (let x = 0; x < cols; x++) seatingState.draft.seats.push(`${x}-${y}`);
        renderSeating();
    });

    byId('seatNoneButton').addEventListener('click', () => {
        seatingState.draft.seats = [];
        renderSeating();
    });

    byId('cancelSeatingButton').addEventListener('click', () => {
        seatingState.editing = false;
        renderSeating();
    });

    byId('saveSeatingButton').addEventListener('click', async () => {
        if (seatingState.draft.seats.length === 0 && !confirm('Es ist kein Sitzplatz markiert – dann kann niemand einen Platz wählen. Trotzdem so speichern?')) return;
        const ok = await runAction('admin_netzje_seating_save', {
            cols: seatingState.draft.cols,
            rows: seatingState.draft.rows,
            seats: seatingState.draft.seats,
            self_select: byId('seatSelfSelect').checked,
        }, byId('seatingError'), 'Sitzplan gespeichert.');
        if (ok) { seatingState.editing = false; renderSeating(); }
    });

    byId('leaveSeatButton').addEventListener('click', async () => {
        const { party, is_admin: isAdmin } = state.data;
        if (!confirm('Deinen Platz freigeben?')) return;
        if (party.seating.self_select) await runAction('netzje_seat', { seat: '' }, null, 'Platz freigegeben.');
        else if (isAdmin) await runAction('admin_netzje_seat_assign', { seat: party.seating.my_seat, user_id: 0 }, null, 'Platz freigegeben.');
    });

    function renderAll() {
        renderBackground();
        renderParty();
        renderFood();
        renderSeating();
        renderStream();
        renderTimetable();
        renderHistory();
        if (byId('detailDialog').open) renderDetail();
        if (!scrolledToNow) {
            // Während der Party zur aktuellen Uhrzeit scrollen.
            const line = document.querySelector('.netzje-now');
            if (line) { byId('timelineWrap').scrollLeft = Math.max(0, line.offsetLeft - 120); scrolledToNow = true; }
        }
    }

    let jumpedToFood = false;
    async function load() {
        try {
            state.data = await api('netzje');
            state.csrf = state.data.csrf_token || state.csrf;
            renderAll();
            // Link aus der Discord-Nachricht (netzje.php#essen): zum Bereich „Essen bestellen“ springen, sobald er da ist
            if (location.hash === '#essen' && !jumpedToFood && !byId('foodPanel').hidden) {
                jumpedToFood = true;
                byId('foodPanel').scrollIntoView({ block: 'start' });
            }
        } catch (error) {
            byId('partyBody').replaceChildren(el('p', 'widget-empty', error.message));
        }
    }

    load();
    setInterval(() => {
        const busy = [...document.querySelectorAll('dialog')].some(dialog => dialog.open && dialog.id !== 'detailDialog');
        if (!document.hidden && !busy) load();
    }, REFRESH_MS);

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('./service-worker.js').catch(() => {});
        });
    }
</script>
</body>
</html>
