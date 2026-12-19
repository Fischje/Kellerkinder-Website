// Auswahl „Discord-Konto“ für „Mein Account“ (kalender.php) und die Benutzerverwaltung (admin.php).
// Die Mitgliederliste kommt vom Discord-Bot über api.php?action=discord_members (nur für Angemeldete).
// Wer nicht in der Liste steht (z. B. noch nie gespielt, während der Bot zusah), trägt seine Discord-ID von Hand ein.
(function () {
    'use strict';
    const MANUAL = '__manual';
    let membersPromise = null;

    function loadMembers() {
        if (!membersPromise) {
            membersPromise = fetch('api.php?action=discord_members', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
                .then((response) => response.json())
                .then((data) => (data && data.ok && Array.isArray(data.members) ? data.members : []))
                .catch(() => []);
        }
        return membersPromise;
    }

    /** select: <select>, manual: Textfeld für die ID (wird ein- und ausgeblendet). */
    function attach(select, manual) {
        let members = [];
        let wanted = '';

        function fill() {
            select.replaceChildren(new Option('– nicht verknüpft –', ''));
            const known = new Set();
            for (const member of members) {
                select.append(new Option(member.name, member.id));
                known.add(member.id);
            }
            select.append(new Option('Discord-ID von Hand eingeben …', MANUAL));
            if (wanted === '' || known.has(wanted)) {
                select.value = wanted;
                manual.value = '';
                manual.hidden = true;
            } else {
                select.value = MANUAL;
                manual.value = wanted;
                manual.hidden = false;
            }
        }

        select.addEventListener('change', () => {
            manual.hidden = select.value !== MANUAL;
            if (!manual.hidden) manual.focus();
        });

        return {
            set(value) {
                wanted = String(value || '');
                fill();
                loadMembers().then((list) => {
                    members = list;
                    // Inzwischen etwas anderes gewählt? Dann die Auswahl der Person behalten.
                    const current = select.value === MANUAL ? manual.value.trim() : select.value;
                    if (current !== wanted) wanted = current;
                    fill();
                });
            },
            get() {
                return select.value === MANUAL ? manual.value.trim() : select.value;
            },
        };
    }

    window.kkDiscordPicker = { attach };
})();
