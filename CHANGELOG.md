# Änderungsprotokoll

## 2.47.0 — Netzje: vergangene Partys in der Historie

- **Ist die Netzje vorbei, verschwindet sie aus der Hauptansicht.** Oben steht dann „Gerade ist keine Party geplant“; Anmeldung, Sitzplan, Stream, Stundenplan und Hintergrundbild der alten Party sind weg. Das passiert von selbst, sobald das eingetragene Ende erreicht ist
- **Neuer Bereich „Vergangene Netzjes“** mit Termin, Teilnehmern und gespielten Spielen zum Aufklappen. Er bleibt auch stehen, wenn die nächste Party geplant ist
- Der Bereich fürs Essen heißt nach der Party „Essen abrechnen“ und bleibt nur, solange noch Beträge offen sind
- **„Nächste Party planen“** (Admins) legt die alte Party ins Archiv, jetzt mit Spielen und Mitspielern, und öffnet gleich das Formular für den neuen Termin. Sind beim Essen noch Beträge offen, warnt die Rückfrage davor. Eine Party, die noch nicht begonnen hat, kommt nicht ins Archiv
- Admins können Einträge aus der Historie löschen (z. B. Test-Partys) und die letzte Party nachträglich korrigieren
- `api.php?action=netzje` liefert zusätzlich `party.over` und `history`. Neue Aktion: `admin_netzje_history_delete`. Zusagen, Spiel-Anmeldungen, Vorschläge und Sitzplatzwahl sind nach dem Ende gesperrt (409)

## 2.46.1 — Discord-Auswahl zeigt alle Mitglieder

- **Fehler behoben:** In der Auswahl „Discord-Konto“ (Mein Account, Benutzerverwaltung) und bei den Unterstützern standen nur Leute, die der Bot schon beim Spielen gesehen hatte. Wer auf dem Discord ist, aber noch nie mit „Spielt …“ online war, fehlte. Jetzt kommt die Liste aller Mitglieder vom Bot (ab 1.20.1, `/api/members`, 10 Minuten zwischengespeichert), ergänzt um alle aus der Spielzeit. Mit älterem Bot bleibt es wie bisher

## 2.46.0 — Discord-Konto verknüpfen, Essensbestellung mit dem Discord-Bot

- **Neu in „Mein Account“: „Discord-Konto“.** Jeder wählt sich aus der Mitgliederliste des Discord-Bots aus oder trägt seine Discord-ID von Hand ein. Admins setzen und korrigieren es in der Benutzerverwaltung („Benutzer bearbeiten“); die Liste zeigt „ohne Discord“. Ein Discord-Konto gehört höchstens zu einem Account
- **Essen bestellen mit dem Discord-Bot (ab Bot 1.20.0):** Startet ein Admin eine Bestellrunde, schreibt der Bot den bestätigten Teilnehmern eine Direktnachricht mit Link zur Netzje-Seite. Dazu kommen eine Erinnerung kurz vor dem Bestellschluss (nur an die, die noch nichts eingetragen haben), „Bestellt“ an alle mit Bestellung und auf Knopfdruck eine Zahlungserinnerung
- **Neuer Knopf „An Bezahlen erinnern“** an geschlossenen Runden mit offenen Beträgen. Darunter steht, wann zuletzt erinnert wurde
- Im Bereich „Essen bestellen“ sehen Admins, welche Teilnehmer ohne Discord-Verknüpfung sind (der Bot erreicht sie nicht) und ob der Bot-Schlüssel fehlt
- Link aus der Discord-Nachricht: `netzje.php#essen` springt direkt zum Bereich „Essen bestellen“
- Neue Schnittstellen: `discord_members` (Mitgliederliste für die Auswahl, nur für Angemeldete), `netzje_food_bot` (für den Bot, **nur mit `BOT_SHARED_TOKEN`** in der `config.php`, sonst 403), Aktion `admin_netzje_food_pay_remind`

## 2.45.0 — Netzje: Essen bestellen

- **Neuer Bereich „Essen bestellen“ auf der Netzje-Seite.** Ein Admin startet eine Bestellrunde: wo bestellt wird (z. B. „Pizzeria Da Mario“), optional ein Link zur Speisekarte, ein Bestellschluss und ein Hinweis. Pro Party sind mehrere Runden möglich (z. B. abends Pizza, morgens Brötchen), höchstens 20
- Bestätigte Teilnehmer tragen pro Runde ein, was sie wollen (freier Text, z. B. „Nr. 23 Salami, groß“), und optional den Preis. Ändern und Löschen geht, solange die Runde offen ist. Der Bestellschluss ist nur ein Hinweis, gesperrt wird erst mit „Bestellt – Runde schließen“ (lässt sich wieder öffnen)
- Admins tragen auch für andere ein, auch für Gäste ohne Account. Sie können jede Bestellung ändern oder löschen, auch nach dem Schließen, und haken ab, wer bezahlt hat. Ändert sich der Preis einer bezahlten Bestellung, ist sie wieder „offen“
- Unter jeder Runde stehen Anzahl, Summe, bezahlt und offen. „Liste kopieren“ legt die Bestellung als Text für das Telefonat oder den Chat in die Zwischenablage. Bestellte und komplett bezahlte Runden werden zugeklappt
- Sichtbar nur für bestätigte Teilnehmer und Admins (`food` in `api.php?action=netzje`, sonst `null`). Neue Aktionen: `admin_netzje_food_round_save`, `admin_netzje_food_round_status`, `admin_netzje_food_round_delete`, `netzje_food_order_save`, `netzje_food_order_delete`, `admin_netzje_food_paid`
- „Neue Party“ leert auch die Bestellrunden. Bestellungen gelöschter Konten bleiben für die Abrechnung unter dem letzten Namen stehen

## 2.44.2 — Hinweis zum stündlichen Hintergrundjob

- Anleitung für den stündlichen Cron-Job `steam-refresh.php` ergänzt: Die Ausgabe gehört in eine Logdatei, sonst verschickt der Server jede Stunde eine überflüssige Mail

## 2.44.1 — Unterstützer: „gilt bis“ für den Discord-Bot

- `api.php?action=donation_supporters` liefert zusätzlich `supporters` mit `until` und `until_label`: bis wann die Rolle ohne Unterbrechung gilt (aneinander anschließende oder überlappende Einträge einer Person zählen zusammen). Der Discord-Bot (ab 1.19.0) nennt das in seiner Dankesnachricht

## 2.44.0 — Unterstützer-Rolle auf Discord

- **Neu im Adminbereich unter „Spenden“: „Unterstützer (Rolle auf Discord)“.** Pro Spende eine Zeile: Person (aus der Mitgliederliste des Discord-Bots oder per Discord-ID), ab welchem Monat und für wie viele Monate (1–24, z. B. 3 bei einer großen Spende). Daneben steht „gilt bis …“ und ob der Eintrag aktiv ist, später beginnt oder abgelaufen ist. Mehrere Einträge pro Person sind möglich
- Der Discord-Bot (ab 1.18.0) vergibt die Rolle an alle aktiven Unterstützer und nimmt sie nach Ablauf wieder weg. Er liest dazu `api.php?action=donation_supporters` (nur Discord-IDs; mit `BOT_SHARED_TOKEN` nur für den Bot)
- `api.php?action=donations` liefert zusätzlich `total_cents` (insgesamt gespendet), `total_since_label` und `supporters_count` (nur die Zahl) – für `/spenden` im Discord
- Abgelaufene Einträge verschwinden nach 12 Monaten von selbst

## 2.43.1 — Spenden nur noch von Hand

- **Keine automatische PayPal-Abfrage mehr** (Wunsch: kein PayPal-Geschäftskonto). Kosten und gespendete Beträge trägt ein Admin je Monat von Hand ein; die Spalte heißt jetzt „Gespendet“ und umfasst PayPal, Wero und Bares zusammen
- Entfernt: `PAYPAL_CLIENT_ID`/`PAYPAL_CLIENT_SECRET`, Stichwort, Gebührenabzug und „PayPal jetzt abfragen“ (`admin_donations_refresh`). Der PayPal-Link (z. B. paypal.me) für den Spendenknopf bleibt
- Unter dem Balken steht jetzt „Stand: TT.MM.JJJJ“ – wann zuletzt gespeichert wurde

## 2.43.0 — Spenden für die Serverkosten

- **Spendenbalken auf der Server-Seite:** Über den Servern steht, wie viel der Serverkosten des Monats schon gespendet ist (z. B. „44 % der Kosten gedeckt · 20 € von 45 € gespendet · noch 25 €“), mit den Knöpfen „Mit PayPal spenden“ und „Mit Wero spenden“. Wohin man per Wero sendet, sehen nur Angemeldete
- **Neuer Kasten „Spenden (Serverkosten)“** für die Seitenleiste: zeigt denselben Stand kompakt und führt zur Server-Seite. Wie die anderen Kästen im Adminbereich ein- und ausschaltbar, verschiebbar und je Seite wählbar (Standard: überall außer Server und Netzje)
- **Adminbereich „Spenden“:** Anzeige ein/aus, Kosten je Monat (gelten weiter, bis sie sich ändern), von Hand eingegangene Beträge (Wero, Überweisung, bar) mit Notiz, PayPal-Link, Wero-Angabe, Text über dem Balken und „Beträge in Euro zeigen“ (aus = nur Prozent)
- **PayPal zählt automatisch**, wenn `PAYPAL_CLIENT_ID` und `PAYPAL_CLIENT_SECRET` in der `config.php` stehen (PayPal-Geschäftskonto mit „Transaction search“, Anleitung im README): eingegangene Zahlungen des Monats, abzüglich Rückzahlungen; optional nur mit Stichwort und/oder nach Gebühren. Abfrage höchstens alle 30 Minuten, „PayPal jetzt abfragen“ im Adminbereich holt sofort neu. Wero hat keine Schnittstelle dafür, Wero-Spenden werden von Hand eingetragen

## 2.42.0 — Server-Seite: Statusabfrage per RCON (Factorio)

- **Neue Abfrageart „RCON, z. B. Factorio“** im Bearbeiten-Fenster eines Servers. Wird sie gewählt, erscheint das Feld **RCON-Passwort**; als Abfrage-Port den RCON-Port eintragen (Factorio: 27015). Der Discord-Bot (ab 1.17.0) zeigt damit Spielerzahl und Namen und meldet Beitritte
- Das RCON-Passwort wird nirgends angezeigt, auch Admins nicht (das Formular erfährt nur, ob eines gesetzt ist). Leer lassen beim Bearbeiten = es bleibt. An den Bot geht es nur über `gameservers_config` (Feld `secret`, nur bei RCON), die per `BOT_SHARED_TOKEN` geschützt ist. **Ohne `BOT_SHARED_TOKEN` in der `config.php` wird es nicht weitergegeben** (die Schnittstelle wäre sonst öffentlich) – dann steht der Server auf „offline“

## 2.41.0 — Spielerprofil: Zeitraum wählbar

- **Spielerprofil** (`spieler.php?name=…`): Über der Spieleliste gibt es jetzt dieselben Zeitraum-Knöpfe wie auf der Spiele-Seite – Letzte 7 Tage, Letzte 30 Tage, Ein Jahr, Immer. Gezeigt werden die Spiele des Spielers in diesem Zeitraum, seine Spielzeit und sein Platz unter allen Spielern. Das ersetzt die festen Listen „Lieblingsspiele“ (gesamt) und „Letzte 30 Tage“
- Der Zeitraum aus der Rangliste wird übernommen (`&tage=…`), steht nach dem Umschalten in der Adresse, und „← Alle Spieler“ führt zur Rangliste mit demselben Zeitraum
- `api.php?action=player_profile` nimmt `days` (7, 30, 365, 0; Standard 30) und liefert `period_days`, `period_minutes`, `period_rank`, `period_players_count`, `period_games` und `stale` statt `recent_minutes`, `top_games` und `recent_games`

## 2.40.2 — Fehler „Die Aktion ist fehlgeschlagen“ bei „Angemeldet bleiben“ behoben

- **Fehler behoben:** Wer „Angemeldet bleiben“ gewählt hatte und dessen Sitzung abgelaufen war (typisch auf dem Handy nach ein paar Tagen), sah auf allen Seiten nur noch „Die Aktion ist fehlgeschlagen.“ und war abgemeldet. Die automatische Wiederanmeldung lief in `api.php`, bevor die seit 2.40.0 nötigen Konstanten (`HOTS_…`) definiert waren, und brach mit HTTP 500 ab. Sie steht jetzt hinter allen Definitionen, direkt vor der Verarbeitung der Anfrage

## 2.40.1 — Befehl heißt jetzt /hotsbuild

- Hinweistexte im Adminbereich und auf der Seite „Heroes of the Storm – Builds“: Der Discord-Befehl für die Builds heißt jetzt `/hotsbuild` (statt `/build`, ab Discord-Bot 1.16.1). An den Daten und der Funktion ändert sich nichts

## 2.40.0 — Admin-Unterseite „Heroes of the Storm – Builds“

- **Neue Admin-Unterseite `admin-builds.php`** (Link im Adminbereich, nur für Admins): Pro Held lassen sich beliebig viele eigene Builds hinterlegen – mit Namen (z. B. „Allround“), optionaler Notiz und dem **Import-Text aus dem Spiel** (z. B. `[T2222324,Kerrigan]`). Builds lassen sich bearbeiten, löschen und in der Reihenfolge verschieben
- Alle 91 Helden sind vorgetragen (mit Suchbegriffen in mehreren Sprachen, z. B. „Graumähne“). Zusätzlich gibt es pro Held einen **deutschen Namen** (leer = englischer Name), einen Import-Namen (z. B. `ETC`, `Lucio`, `LostVikings`) und weitere Suchbegriffe. Neue Helden lassen sich im Admin ergänzen
- Der Import-Text wird geprüft (sieben Ziffern, ein Name); Anführungszeichen drumherum werden entfernt. Passt der Name im Text nicht zum Helden, gibt es einen Hinweis, gespeichert wird trotzdem
- Neue öffentliche Leseaktion `api.php?action=hots_builds`: der Discord-Bot (ab 1.16.0) gibt die Builds mit `/build` aus. Speichern, Löschen und Verschieben geht nur für Admins
- Die Daten liegen im gemeinsamen Datenspeicher (`hots_heroes`); die Heldenliste kommt beim ersten Zugriff aus `includes/hots-heroes-seed.json`

## 2.39.0 — „Gerade online“ zeigt den Discord-Sprachkanal

- **Wie früher das TeamSpeak-Widget:** Der Kasten „Gerade online“ zeigt jetzt, wer in welchem Discord-Sprachkanal sitzt – je Kanal eine Zwischenüberschrift, darunter die Leute mit Profilbild. Spielt jemand nebenbei, steht das Spiel mit „seit …“ darunter, sonst „im Sprachkanal“
- Symbole hinter dem Namen: 🔇 Mikro aus, 🙉 Ton aus, **LIVE** = streamt gerade, 📷 Kamera an
- Wer spielt, ohne im Sprachkanal zu sein, steht darunter unter „Spielt gerade“. Die Zahl im Titel zählt alle zusammen
- Aktualisierung alle 15 Minuten (vorher jede Minute); die „seit …“-Angaben laufen trotzdem minütlich mit. Kommt man nach längerer Zeit zurück in den Tab, wird sofort neu geladen
- Fehlende Profilbilder von Leuten, die bisher nur im Sprachkanal waren, werden im Hintergrund geholt
- Braucht den Discord-Bot ab 1.14.0. Mit einem älteren Bot erscheint wie bisher nur, wer spielt
- Nicht angezeigt werden Bots, der AFK-Kanal, Kanäle, die nicht für alle sichtbar sind, und auf der Seite „Statistik“ ausgeblendete Spieler

## 2.38.2 — Keine Bitwarden-Warnung mehr in „Mein Account“

- Bitwarden zeigte beim Öffnen von „Mein Account“ „Diese Seite beeinträchtigt die Nutzung von Bitwarden“: Es hielt „Spielername“ für ein Login-Feld, öffnete dort sein Ausfüll-Menü, und das Fenster der Seite lag darüber. Felder ohne Login-Bezug (Spielername, Steam, E-Mail im Account, Urlaub, Spielwunsch, Hinweis, Spieltag, Admin-Benutzerdialog) sind jetzt für Passwort-Manager als „nicht ausfüllen“ markiert (`data-bwignore`, für 1Password und LastPass ebenso). Anmelden, Registrieren und Passwort ändern füllt Bitwarden weiter aus

## 2.38.1 — „Mein Account“ neu gestaltet

- **Fenster „Mein Account“** auf dem PC breit und in Bereiche gegliedert: Profil (Spielername, Profilbild, Steam), Anmeldung (E-Mail, Passwort ändern), Online-Tage in einer Reihe, Urlaub mit Von/Bis und Knöpfen in einer Zeile. „Abbrechen“ und „Profil speichern“ bleiben unten stehen, auch beim Scrollen
- Auf dem Handy liegen die Bereiche untereinander, die Wochentage passen in eine Zeile
- Profilbild: eigener Knopf „Bild wählen“ statt des unformatierten Datei-Feldes, größere Vorschau
- Menü oben rechts zeigt, wer angemeldet ist; „Abmelden“ ist rot abgesetzt
- Behoben: E-Mail-Felder (Mein Account, Registrieren, Passwort vergessen, Admin) hatten kein Design

## 2.38.0 — Passwort vergessen per E-Mail

- **„Passwort vergessen?“** im Anmelde-Fenster: E-Mail-Adresse eingeben, eine Mail mit Link kommt. Der Link ist 60 Minuten gültig, funktioniert nur einmal und öffnet direkt das Fenster für das neue Passwort. Danach sind alle anderen Anmeldungen des Accounts beendet
- **E-Mail-Adresse im Account** (freiwillig): bei der Registrierung, unter „Mein Account“ und für Admins im Benutzer-Dialog. Die Admin-Liste zeigt „ohne E-Mail“ bei Accounts ohne Adresse
- Versand wie bei Strahlemännkes über das Mailprogramm des Servers (`mail()` → msmtp). Absender und Link-Adresse optional in `config.php` (`MAIL_FROM`, `MAIL_FROM_NAME`, `SITE_URL`)
- Schutz: immer dieselbe Antwort (verrät nicht, welche Adressen es gibt), höchstens 3 Anfragen je Adresse und 5 je Netz pro Stunde, im Speicher steht nur ein Hash des Links
- Behoben: Beim allerersten Besuch lud der Service Worker die Seite einmal neu und schloss dabei ein über einen Link geöffnetes Fenster (z. B. `#registrieren`). Jetzt wird nur noch nach einem echten Update neu geladen

## 2.37.3 — Kein „Keller“ mehr in den Überschriften

- „Kellerkinder“ ist ein Spruch, kein Ort: Startseite heißt jetzt „Willkommen in unserer Community“ statt „Willkommen im Keller“, der Blog „Neues von den Kellerkindern“ statt „Aus dem Keller“
- Vorlagetexte der Startseite ohne „LAN-Party im Keller“ und „Neuigkeiten aus dem Keller“ (wirkt nur, solange der Home-Text nicht selbst bearbeitet wurde)

## 2.37.2 — Links im Fließtext mit Symbol

- Links in Texten (Blog, Home) sind grün und fett; dahinter zeigt „↗“ eine andere Website (öffnet im neuen Tab), „→“ eine Seite der Kellerkinder. Unterstrichen nur beim Drüberfahren

## 2.37.1 — Schönere Links in Texten

- Verlinkte Überschriften (Home, Blog) sind jetzt klickbare Kacheln: weiß, grüner Rand links, Pfeil rechts, beim Drüberfahren hellgrün – statt grün unterstrichener Schrift
- Links im Fließtext: dunkel und fett mit grüner Linie darunter, beim Drüberfahren grün

## 2.37.0 — Erfolge auf der Spieler-Seite, WoW-Wertungen abschaltbar

- **„Unsere Erfolge“ zieht vom Kalender in die Spiele-Statistik:** Auf der Unterseite **Spieler** steht links die Rangliste, rechts daneben die Erfolge (auf schmalen Bildschirmen darunter). Die Kästen stehen untereinander, kein automatisches Durchwechseln mehr
- **World of Warcraft (M+-Wertungen über Raider.IO)** ist jetzt ein Schalter auf der Admin-Seite und **standardmäßig aus**. Ist er aus, fragt die Website Raider.IO gar nicht erst
- Admin-Seite: Abschnitt „Seiten-Inhalte“ (Home: Neu im Blog, Spieler: Erfolge, Erfolge: WoW)
- Code: Erfolge-Logik als `assets/achievements.js`, Markup als `includes/achievements-section.php`

## 2.36.0 — Neue Startseite „Home“, Kalender auf eigener Seite, Seitenleiste je Seite einstellbar

- **Neue Startseite „Home“** (`index.php`, erster Menüpunkt): Text, den Admins mit dem Blog-Editor bearbeiten („Text bearbeiten“, inkl. Bilder, Links, YouTube). Vorlage: kurze Beschreibung aller Menüpunkte (außer Admin); „Vorlage wiederherstellen“ setzt sie zurück. Darunter **„Neu im Blog“** mit den drei neuesten Beiträgen – ein Klick springt zum Beitrag im Blog
- **Der Kalender liegt jetzt auf `kalender.php`** (Menüpunkt „Kalender“). Alte Links wie `index.php#anmelden` leiten automatisch weiter. Der Hinweis „Neu im Blog“ über dem Kalender entfällt
- **Seitenleiste je Seite:** Auf der Admin-Seite lässt sich für jeden Kasten einstellen, auf welchen Seiten er erscheint (Home, Kalender, Blog, Spiele-Statistik, Server, Netzje, Eindrücke, Admin). Standard wie bisher: nicht auf „seiner“ Seite, „Neu im Blog“ nicht auf Home, auf der Netzje keine Kästen. Hat eine Seite keinen Kasten, nutzt der Inhalt die volle Breite
- Gemeinsamer Editor für Blog und Home: `includes/rich-editor.php` (Markup) und `assets/rich-editor.js`
- Blog- und Home-Texte dürfen auf eigene Seiten verlinken (z. B. `kalender.php#registrieren`)
- Admin-Seite: Abschnitt „Home & Kalender“ statt „Startseite“

## 2.35.1 — Blog: Beiträge mit Bildern lassen sich wieder posten

- **Fehler behoben:** Ein per Strg+V eingefügtes Bild landete als riesiger Text (data-URL) im Beitrag → „Der Beitrag ist zu lang“. Jetzt werden eingefügte und hineingezogene Bilder wie beim Knopf „Bild“ hochgeladen; noch eingebettete Bilder werden beim Speichern hochgeladen. Bilder von fremden Websites werden vor dem Speichern gemeldet
- **Fehler behoben:** Blog-Bilder wurden nach `assets/blog` geschrieben – ein Programmordner, in den PHP auf dem Server oft nicht schreiben darf. Neue Bilder liegen in `data/media` (Auslieferung über `media.php`); alte Bilder unter `assets/blog` gelten weiter
- Bilder werden schon im Browser auf höchstens 1600 px verkleinert und unter ~700 KB gehalten (Handyfotos waren zu groß für den Upload)
- **Fehler behoben:** Im Blog waren Hinweise nie sichtbar (falsche CSS-Klasse), und auf allen Seiten verschwanden Hinweise hinter offenen Dialogen (Editor, Login usw.). Fehlermeldungen erscheinen jetzt immer
- „Daten aufräumen“ lässt Blog-Bilder in `data/media` stehen, solange ein Beitrag oder Entwurf sie zeigt

## 2.35.0 — Sicherheits-Durchsicht, Aufräumen, „Daten aufräumen“ für Admins

**Sicherheit**
- **Schutz vor Passwort-Raten:** Nach 8 Fehlversuchen in 15 Minuten (je Netz und Benutzername) bzw. 30 (je Benutzername insgesamt) ist die Anmeldung 15 Minuten gesperrt. Fehlversuche halten die Datendatei nicht mehr gesperrt (vorher wartete jeder Fehlversuch 0,35 s mit Schreibsperre – damit ließ sich das Speichern für alle ausbremsen). Bei unbekannten Benutzernamen dauert die Antwort genauso lange wie bei bekannten
- **Registrieren:** höchstens 5 neue Konten pro Stunde und Netz
- **`check.php` entfernt:** Die Diagnose-Seite war öffentlich erreichbar und zeigte PHP-Version, Server-Pfade und die Zahl der Konten
- **Bot-Schnittstellen absicherbar:** `gameservers_config` (mit internen Server-Adressen) und `stats_exclusions` (mit Discord-IDs) lassen sich mit `BOT_SHARED_TOKEN` in der `config.php` auf den Discord-Bot beschränken (Bot ab 1.13.0 mit `WEBSITE_API_TOKEN`). Ohne Eintrag bleibt alles wie bisher
- Raider.IO-Profillinks werden nur noch übernommen, wenn sie wirklich zu raider.io führen
- Das Argument für den Hintergrundprozess (`steam-refresh.php`) wird jetzt immer maskiert

**Fehler behoben**
- Ein gelöschtes Konto belegte weiter einen Netzje-Platz („x von y bestätigt“) und stand weiter in Anfragen, Anmeldungen und im Sitzplan. Beim Löschen wird es jetzt überall aus der Netzje entfernt

**Neu: „Daten aufräumen“ auf der Admin-Seite**
- „Prüfen“ listet Reste auf, auf die nichts mehr verweist; „Jetzt aufräumen“ entfernt sie: Kalendereinträge gelöschter Spieler, leere „Offen“-Einträge vergangener Tage, zusätzliche Spieltage älter als 30 Tage, Netzje-Einträge gelöschter Konten, verwaiste Verknüpfungen Spieler ↔ Konto, „Angemeldet bleiben“-Schlüssel gelöschter Konten, Admin-Namen ohne Spieler, veraltete Datenfelder, Galerie-Bilder ohne Eintrag, ungenutzte Spiele-Symbole/Profilbilder/Netzje-Hintergründe, Zwischenspeicher älter als 30 Tage, Blog-Bilder ohne Beitrag und die alte Sicherung von der Konten-Umstellung. Kalender, Blog, Galerie, Netzje-Archiv und Spielzeit bleiben erhalten

**Aufgeräumt**
- 177 Zeilen ungenutztes CSS aus älteren Design-Schichten entfernt (Konto-Leiste, Karten-Titel, kleine Knöpfe u. a.) – alle Seiten per Pixelvergleich geprüft, unverändert
- Alte Dateien entfernt: `GITHUB_SETUP.md` (Ersteinrichtung), `kellerkinder-pwa-pull-to-refresh-v2.2.1.patch`, das ungenutzte `assets/bg-scene-default.jpg` und eine wirkungslose `.gitignore` im Hintergrundordner
- Ungenutzte Konstante entfernt, doppelte Bot-Adress-Ableitung zusammengeführt, verrutschten Kommentar korrigiert

## 2.34.3 — „.gg“ hinter dem Titel

- Hinter „Kellerkinder“ im Kopfband steht jetzt ganz klein, grau „.gg“ (Vorbereitung auf den Umzug zu kellerkinder.gg)

## 2.34.2 — Infoleiste am Handy schlanker

- Nur noch 20 px Abstand über den Elementen der Infoleiste, kein Abstand mehr darunter (2.34.1 hatte oben 12 px und unten 6 px dazugegeben und die Leiste unnötig vergrößert)

## 2.34.1 — Mehr Luft über der Infoleiste am Handy

- Die schwarze Infoleiste (Slogan, App-Knopf, Anmelden) sitzt am Handy jetzt 12 px tiefer unter der Statusleiste bzw. Notch und hat unten etwas Abstand – so geht sie nicht mehr in der Statusleiste unter

## 2.34.0 — Pfeile am Hauptmenü

- Passt das Menü oben nicht komplett auf den Bildschirm (typisch am Handy), erscheint am Rand ein **Pfeil „›“** auf einem Verlauf; ein Tipp schiebt das Menü weiter. Danach erscheint links ein **„‹“** zum Zurückschieben. Die Pfeile verschwinden am jeweiligen Ende und wenn alles Platz hat. Die aktive Seite wird beim Laden ins Sichtfeld geholt
- Neu: `assets/nav-scroll.js`

## 2.33.2 — Sitzplan leichter anlegen

- **Fehler behoben:** Ein gespeicherter Sitzplan konnte ein Raster ohne einen einzigen Sitzplatz sein – dann gab es nichts zum Auswählen. Beim ersten Anlegen werden jetzt automatisch so viele Plätze vorbelegt, wie die Party Plätze hat (Raster passt sich an)
- Im Bearbeiten-Modus: Anleitung „So geht’s“, Zähler „X Sitzplätze markiert“, Knöpfe **„Alle Felder als Platz“** und **„Alle entfernen“**; Speichern ohne Sitzplatz fragt vorher nach
- Der Knopf heißt „Sitzplan anlegen“, solange es noch keine Plätze gibt

## 2.33.1 — Admins setzen sich selbst in den Sitzplan, neue Anmeldetexte

- **Fehler behoben:** Als Admin öffnete ein Tipp auf einen Sitzplatz nur den Zuweisen-Dialog, und dort standen nur bestätigte Teilnehmer. War der Admin selbst nur angefragt (oder gar nicht angemeldet), konnte er sich nirgends hinsetzen. Jetzt gibt es im Dialog den Knopf **„Hier sitze ich“** – er setzt dich direkt auf den Platz und bestätigt dich dabei, falls nötig, gleich als Teilnehmer. Ein anderer freier Platz mit „Hier sitze ich“ zieht dich um
- Anmelde-Dialog: „Melde dich an, um die Kellerkinder-Seite voll zu nutzen: Kalender, Netzje, Eindrücke und alles, was nur für Mitglieder ist.“ Registrieren: „Lege deinen persönlichen Zugang zur Kellerkinder-Seite an.“
- `netzje` liefert `my_user_id`

## 2.33.0 — Spiele-Statistik mit Spielerprofilen und Jahresrückblick, Sitzplan, „Gerade online“, Eindrücke

- **Neue Rubrik „Spiele-Statistik“** (Menüpunkt statt „Spiele“) mit Unternavigation:
  - **Spiele** (`games.php`, wie bisher, ohne den Spielerteil) und **Alle Spiele**
  - **Spieler** (`spieler.php`): Rangliste der Kellerkinder nach Spielzeit; ein Klick öffnet das **Spielerprofil** (`spieler.php?name=…`) mit Profilbild, Platz, Spielzeit gesamt und letzte 30 Tage, Lieblingsspielen, zugesagten Spieltagen im Kalender, Netzje-Teilnahmen, Steam-Link und **Abzeichen** (Dauerzocker, Top 3, Allrounder, Netzje-Gast/-Veteran, Verlässlich/Stammgast, Admin, Autor). Kalender- und Netzje-Daten gehören zum gleichnamigen Spieler der Website. „Spieler ausblenden“ für Admins steht jetzt hier
  - **Jahresrückblick** (`jahresrueckblick.php`) mit Jahresauswahl ab 2026: gemeinsame Stunden, Spieltage, Spiele, Kellerkinder, Monatsdiagramm, Highlights (aktivster Tag, meiste Spielzeit, Stammgast, Allrounder, Spiel des Jahres), Top-Spiele, fleißigste Kellerkinder, neu dazugekommene Spiele und die Netzjes des Jahres
- **Widget „Gerade online“:** steht immer ganz oben in der Seitenleiste und erscheint nur, wenn gerade jemand spielt – mit Profilbild, Spiel und „seit … Min.“, jede Minute aktualisiert. Auf der Admin-Seite ein-/ausschaltbar, aber nicht verschiebbar
- **Netzje: Sitzplan.** Ein Admin legt den Raum als Raster an und setzt per Klick die Sitzplätze (nummeriert Reihe für Reihe). Bestätigte Teilnehmer wählen ihren Platz selbst (abschaltbar) oder ein Admin vergibt die Plätze. Anzeige frei / besetzt / dein Platz, auf dem Handy waagerecht wischbar. „Neue Party“ behält den Raum und leert die Belegung
- **Netzje-Archiv:** „Neue Party“ legt die alte Party mit ihren Teilnehmern ins Archiv (für Spielerprofile und Jahresrückblick)
- **Neue Seite „Eindrücke“** (`eindruecke.php`) – nur für Angemeldete, Gäste sehen den Menüpunkt gar nicht: Fotos hochladen (mehrere auf einmal, im Browser verkleinert), Clips per YouTube- oder Twitch-Link, Alben als Filter, Großansicht mit Blättern/Wischen, eigene Einträge löschen (Admins alle). Bilder liegen in `data/impressions` mit zufälligen Namen und werden nur über `api.php?action=impression_file` an Angemeldete ausgeliefert. Die Content-Security-Policy erlaubt dafür zusätzlich `clips.twitch.tv`
- Netzje-Stundenplan: Anmelden zu Spielen bleibt für alle Angemeldeten offen, auch ohne bestätigten Platz (z. B. wer von zu Hause mitspielt)
- Spielernamen in der Statistik sind öffentlich (Bot 1.12.0, `STATS_PUBLIC_PLAYERS=true`)
- Neue API-Aktionen: `now_playing`, `year_review`, `player_profile`, `impressions`, `impression_file`, `impression_upload`, `impression_video`, `impression_delete`, `netzje_seat`, `admin_netzje_seat_assign`, `admin_netzje_seating_save`. Braucht für „Gerade online“ und Jahresrückblick den **Discord-Bot ab 1.12.0**

## 2.32.0 — Herunterziehen zum Neuladen auf allen Seiten

- In der installierten App (Startbildschirm) funktioniert das Herunterziehen zum Neuladen jetzt auf **jeder** Seite, nicht nur im Kalender
- Der Kalender lädt dabei wie bisher nur seine Daten neu (schnell, ohne Flackern), alle anderen Seiten laden komplett neu
- Der Code liegt jetzt gemeinsam in `assets/pull-refresh.js` (eingebunden über `includes/site-footer.php`); eine Seite kann mit `window.kkPullRefresh` eine eigene Neulade-Funktion bereitstellen. Bei offenem Dialog wird nicht neu geladen
- Im normalen Browser bleibt es aus – dort übernimmt das der Browser selbst

## 2.31.3 — Netzje ohne Seitenleiste

- Auf der Seite „Netzje“ gibt es keine Widgets mehr (Wunsch des Nutzers): Party und Stundenplan nutzen die volle Breite, auch auf dem Handy erscheinen keine Kästen darunter
- Neue Möglichkeit für Seiten: `$showSidebar = false;` vor dem Einbinden des Seitenkopfs blendet die Seitenleiste ganz aus

## 2.31.2 — Neues Logo kommt sicher an, Slogan „Freu(n)den“

- **Ursache, warum das neue Logo nicht erschien:** Cloudflare speichert Bilder bis zu 4 Stunden (`max-age=14400`) unter derselben Adresse, und der Service-Worker der App liefert Logo und Icons „Cache zuerst“ – hatte er beim Update noch die alte Kopie bekommen, blieb sie hängen. STRG+F5 hilft dagegen nicht zuverlässig
- Logo, Favicon und Apple-Icon werden jetzt mit der Version in der Adresse eingebunden (`assets/kellerkinder-logo.svg?v=2.31.2`), die Manifest-Icons mit `?v=2.30`. Neue Logos kommen damit sofort an
- Der Service-Worker lädt seine Dateien beim Update an Browser-Cache vorbei (`cache: 'reload'`); seine Version steht jetzt in `APP_VERSION`
- Slogan oben links: „Online-Gaming mit Freu(n)den“

## 2.31.1 — Tailwind-Skript entfernt

- Der Kalender lud noch das Tailwind-Skript von `cdn.tailwindcss.com` samt alter Farbkonfiguration, obwohl das Design es nicht mehr nutzt (keine Tailwind-Klassen im Einsatz). Entfernt – die Seite lädt schneller und hängt nicht mehr von diesem externen Dienst ab. Das Aussehen bleibt gleich (Screenshot-Vergleich)
- Die Content-Security-Policy erlaubt `cdn.tailwindcss.com` nicht mehr

## 2.31.0 — Konto-Leiste über dem Kalender entfernt

- Die Leiste mit Name, „Mein Account“, „Adminbereich“, „Abmelden“ bzw. „Anmelden“/„Account anlegen“ über dem Kalender ist weg – das alles erledigt jetzt der Account-Knopf oben rechts
- **Account anlegen** geht über den Anmelde-Dialog („Noch keinen Account? Account anlegen“) oder direkt per `index.php#registrieren`
- Bei der Ersteinrichtung (noch kein Konto) hat der Hinweis „Ersteinrichtung“ einen eigenen Knopf „Ersten Account anlegen“

## 2.30.0 — Logo im neuen Farbschema, aufgeräumter Seitentitel

- **Logo umgefärbt** auf das Design der Seite: Rand, Kellerbogen und Treppe in Grün (`#76e36c` mit helleren/dunkleren Abstufungen), Fläche Graublau, Monogramm „K“ weiß + „K“ grün (wie „KELLER“ + „KINDER“). Form und Motiv sind gleich geblieben; das alte Logo ist in der Git-Historie
- **Neue PNG-Varianten** in `assets/logo/` (je 300 × 300 px): `kellerkinder-logo-eckig-300.png` (Graublau, eckig), `kellerkinder-logo-rund-300.png` (Graublau, rund, Ecken transparent), `kellerkinder-logo-transparent-300.png` (ohne Hintergrund)
- **App-Icons** (`app-icon-180/192/512.png`) neu im gleichen Stil; Manifest und Browser-Leiste nutzen jetzt Graublau `#1b1f27` statt Violett
- **Logo im Kopfband** größer (60 px, auf dem Handy 44 px), mit transparentem Hintergrund
- **Seitentitel:** kleines Logo und „Kellerkinder /“ vor der Brotkrumen-Zeile entfernt (nur noch z. B. „Online-Kalender“), Überschrift eine Stufe kleiner, engere Abstände zur Zeile darüber und darunter

## 2.29.0 — Alter Adminbereich entfernt, Account-Knopf auf allen Seiten

- **Alter Adminbereich im Kalender entfernt:** Die Benutzerverwaltung lebt jetzt auf der zentralen Admin-Seite `admin.php` – Konten anlegen, bearbeiten (Benutzername, Spieler, Steam-Name, Autorenrecht, Passwort zurücksetzen), löschen und die Admin-Spielernamen. Der Style wird nur noch dort gewählt (Abschnitt „Style für alle“)
- Der Knopf „Adminbereich“ im Kalender führt jetzt zur Admin-Seite
- **Account-Knopf oben rechts in der schwarzen Leiste, auf allen Seiten** (rechts neben dem App-Knopf):
  - Nicht angemeldet: „Anmelden“
  - Angemeldet: Profilbild und Name, öffnet ein Menü mit „Mein Account“, „Adminbereich“ (nur Admins, mit Zahl offener Netzje-Anfragen) und „Abmelden“
  - Auf dem Kalender öffnen sich Anmelde- und Account-Dialog direkt, von anderen Seiten springt der Knopf zum Kalender und öffnet sie dort (`index.php#anmelden`, `index.php#account`)
- `site_settings` liefert dafür zusätzlich `user` (Name, Profilbild)

## 2.28.1 — Grün etwas heller und weicher

- Akzentfarbe von `#45e636` auf **`#76e36c`** (10 % heller, 10 % weniger Sättigung, Wunsch des Nutzers); Hover `#63d059`
- Grün als Schrift auf Hell ebenfalls 10 % weniger gesättigt (`#217317`), aber nicht heller, damit es gut lesbar bleibt

## 2.28.0 — Zentrale Admin-Seite, Netzje mit begrenzten Plätzen, kräftigeres Grün

- **Grün kräftiger:** Akzentfarbe jetzt `#45e636` (Wunsch des Nutzers), Schrift in Grün auf Hell `#1c7a10`
- **Kalender:** Statusfelder (Online, Später, Verhindert, Urlaub) kräftig eingefärbt; offene Felder grau mit gestricheltem Rand – so sind sie klar zu unterscheiden
- **Netzje mit begrenzten Plätzen:**
  - Im Dialog „Party bearbeiten“ ist die Anzahl der **Plätze** Pflicht (1–999). Weniger Plätze als bereits bestätigt geht nicht
  - „Ich komme“ heißt jetzt **„Platz anfragen“**. Ein Admin **bestätigt** oder **lehnt ab**; Bestätigen geht nur, solange Plätze frei sind. Wer abgelehnt wurde, kann nicht erneut anfragen (ein Admin kann ihn aber noch bestätigen oder ganz entfernen)
  - Die Seite zeigt „Dabei (x von y Plätzen)“ mit Balken und den eigenen Stand (angefragt / bestätigt / abgelehnt). Namen der Anfragenden sehen nur Admins, alle anderen nur die Anzahl
  - Admins sehen unter der Party „Platz-Anfragen“, „Bestätigt“ und „Abgelehnt“ mit Knöpfen. „Neue Party“ leert Anfragen und Bestätigungen, die Platzzahl bleibt als Vorlage
  - Bisherige Zusagen gelten als bestätigt. Neue API-Aktion `admin_netzje_request` (`approve` | `decline` | `remove`); `netzje` liefert `seats`, `seats_taken`, `my_status`, `requests_count` und für Admins `requests`/`declined`
- **Neue zentrale Admin-Seite `admin.php`** (Menüpunkt „Admin“ nur für Admins, mit Zahl offener Netzje-Anfragen):
  - Offene Netzje-Anfragen direkt bestätigen oder ablehnen
  - **Seitenleiste:** jeden Kasten ein-/ausschalten und die Reihenfolge mit ↑/↓ ändern
  - **Menü & Seiten:** Blog, Spiele, Server und Netzje im Menü ein-/ausblenden (dann fehlt auch ihr Kasten; per Link bleibt die Seite erreichbar und zeigt einen Hinweis)
  - **Startseite:** „Neu im Blog“-Hinweis und „Unsere Erfolge“ ein-/ausschalten
  - **Style für alle** und Sprung zur Benutzerverwaltung im Kalender (`index.php#benutzer` öffnet den Dialog)
  - Gespeichert unter `settings.features`; neue API-Aktionen `site_settings` (lesen) und `admin_save_features` (speichern), Standardwerte in `includes/features.php`
- **Seitenleiste:** Kasten „Mach mit!“ entfernt, „Nächste Netzje“ steht standardmäßig ganz unten und zeigt die belegten Plätze

## 2.27.0 — Seitenleiste wie bei navi.gg, eigene Anordnung fürs Handy

- **Neue Seitenleiste „Kurz & knapp“** rechts über die volle Höhe (weiß, wie NAVIs „Our Channels“), auf allen Seiten:
  - **Meist gespielt:** Top 5 der letzten 30 Tage mit Symbol und Stunden, darunter groß die gemeinsam gezockten Stunden
  - **Nächste Netzje:** dunkle Karte mit Countdown, Termin, Zusagen und geplanten Spielen
  - **Neu im Blog:** die drei neuesten Beiträge, ein Klick springt direkt zum Beitrag (Beiträge haben jetzt Sprungmarken `#post-<id>`)
  - **Unsere Server:** bis zu fünf Gameserver mit Online-Status
  - **Mach mit!:** fester Kasten mit Link zum Kalender bzw. zur Netzje
  - Kästen ohne Daten bleiben unsichtbar; der Kasten zur aktuellen Seite fehlt dort (auf dem Kalender fehlt der Blog-Kasten, weil es oben schon „Neu im Blog“ gibt)
- **Tablet und Handy:** keine schmale Leiste. Unter 1024 px rutschen die Kästen als weiße Karten unter den Inhalt – auf dem Tablet nebeneinander, auf dem Handy untereinander in voller Breite
- **Blog:** Die Themen stehen jetzt als Filterreihe über den Beiträgen (wie NAVIs Spiele-Filter) statt in einer eigenen schmalen Spalte. Auf dem Handy lassen sich Themen- und Zeitraum-Reihen waagerecht wischen
- Spalte 1250 px breit wie bei NAVI. Kalender: Spielerspalte 140 px und knappere Statusfelder, damit „Verhindert“ neben der Seitenleiste nicht abgeschnitten wird
- Neues gemeinsames Seitenende `includes/site-footer.php` (Seitenleiste + Fußzeile); `includes/site-header.php` öffnet dafür den Seitenrahmen. Daten lädt `assets/sidebar.js` über die vorhandenen API-Aktionen

## 2.26.0 — NAVI-Design näher am Original: heller Inhaltsbereich

- Nach Screenshot von navi.gg/en/publications umgebaut: Die Seite ist jetzt eine **mittige Spalte** aus schwarzer Infoleiste, dunklem Kopfband, **hellgrauem Inhaltsbereich** (`#eceef1`) und dunkler Fußzeile. Links und rechts bleibt der abgetönte Hintergrund (Bild zu 20 % sichtbar) zu sehen
- Inhalt in **dunkler Schrift auf Hell**: weiße, eckige Karten mit feinem Rahmen; beim Überfahren ein grüner Rahmen (bei NAVI gelb)
- **Keine Rundungen** mehr: Buttons, Karten, Etiketten und Eingabefelder sind eckig
- Seitentitel ohne Banner direkt auf Hell, mit Brotkrumen-Zeile und grünem Balken darunter; Abschnittstitel mit grünem Marker unter dem ersten Wort
- Kalender, Blog, Spiele, Server, Netzje und alle Dialoge auf Hell umgestellt. Statusfarben (Online, Später, Verhindert, Urlaub) sind dafür dunkler, Schrift in Grün nutzt ein dunkleres Grün (`--accent-text`)
- Zeitraum- und Themen-Auswahl als eckige Kacheln, die aktive in Grün

## 2.25.0 — Neues Design im Stil von navi.gg

- **Neue Stilschicht `includes/navi-styles.php`**, wird auf allen Seiten als letzte nach `arena-styles.php` geladen
- Dunkles Graublau statt Violett, **helles Grün** (`#9ef06a`) als einzige Akzentfarbe (bei NAVI Gelb). Buttons, Markierungen und Tags in Grün mit dunkler Schrift
- **Hintergrundbilder zu 20 % sichtbar:** Über dem Bild liegt eine graublaue Fläche mit 80 % Deckkraft, ohne dunklen Rand (gilt auch für das Hintergrundbild der Netzje-Party). Linien- und Gittermuster entfallen
- Seitentitel als großes, abgerundetes Banner mit grünem Brotkrumen-Etikett, sehr großer fetter Versal-Überschrift und Logo als Wasserzeichen
- Schrift **Inter** (fett, Versalien) für Überschriften, Navigation und Buttons; Abschnittstitel groß ohne Linien
- Abgerundete Flächen und Karten mit feinem Rahmen statt abgeschnittener Ecken; Karten heben sich beim Überfahren grün umrandet an
- Sommer- und Winter-Theme behalten ihre Farben, übernehmen aber die neuen Formen

## 2.24.0 — Netzje: Listen der eingetragenen und vorgeschlagenen Spiele

- Unter der Zeitleiste stehen jetzt zwei Listen: **„Eingetragene Spiele (n)“** nach Tag mit Uhrzeit und belegten Plätzen und **„Vorgeschlagene Spiele (n)“** mit Tag, Uhrzeit und wer es vorgeschlagen hat. Ein Klick öffnet wie in der Zeitleiste die Details (Anmelden, Übernehmen, Zurückziehen)
- Die Liste der eingetragenen Spiele gab es bisher nur auf dem Handy; jetzt auch am Rechner
- Vorgeschlagene Spiele sind jetzt **für alle sichtbar** (nur lesend). Vorschlagen, Übernehmen und Zurückziehen bleibt Angemeldeten bzw. Admins vorbehalten

## 2.23.0 — Kalender: Netzje-Tage rot markiert

- Ist eine LAN-Party geplant, erscheinen ihre Tage im Kalender immer als Spalte – auch wenn sonst kein Spieltag wäre. Der Spaltenkopf ist rot hinterlegt und trägt den Link **„🎉 Netzje“** zur Netzje-Seite, die Zellen darunter sind leicht rot getönt. Eintragen geht wie an jedem anderen Spieltag
- Endet die Party um Mitternacht, zählt der Folgetag nicht mehr dazu; höchstens 14 Tage werden markiert
- `event_dates` im `bootstrap` liefert dafür je Tag `netzje` (`{ title }` oder `null`)

## 2.22.0 — Netzje: eigenes Hintergrundbild je Party

- Im Dialog „Party bearbeiten“ lädt ein Admin ein **Hintergrundbild für die Party** hoch (PNG, JPEG, WEBP). Es wird im Browser auf höchstens 1920 Pixel Breite verkleinert, sofort gespeichert (`data/media`, Auslieferung über `media.php`) und auf der Seite „Netzje“ für alle Besucher hinter dem Inhalt gezeigt – abgetönt wie der normale Hintergrund, damit Text lesbar bleibt
- Ein neues Bild ersetzt das alte (die alte Datei wird gelöscht), „Entfernen“ stellt den normalen Hintergrund wieder her, **„Neue Party“ entfernt das Bild** – jede Party hat so ihr eigenes
- Neue API-Aktion `admin_netzje_background`; `downscaleBlogImage` nimmt dafür eine maximale Breite als Parameter

## 2.21.0 — Neue Seite „Netzje“: LAN-Party mit Stundenplan

- **Neue Seite `netzje.php`** (Menüpunkt „Netzje“, bisher „folgt“): genau eine LAN-Party mit Titel, Termin (Beginn/Ende), Beschreibung, Ort, Mitbringliste und Countdown („Noch 3 Tage“, „Läuft gerade“, „Vorbei“)
- **Ort nur für Angemeldete:** Gäste sehen statt der Adresse einen Hinweis zur Anmeldung (die Seite liefert sie ihnen nicht aus)
- **Teilnehmerliste:** Mit Account „Ich komme“ anklicken, die Liste ist öffentlich
- **Stundenplan als Zeitleiste** über die ganze Party: freie Zeitfenster, parallele Spiele in eigenen Spuren, Tagesmarken und „Jetzt“-Linie (während der Party wird dorthin gescrollt). Auf dem Handy als Liste nach Tag
- **Anmeldung zu Spielen** (nur mit Account) mit optionalem Platzlimit und **Warteliste**: Sagt jemand ab, rückt die Warteliste der Reihe nach automatisch nach. Überschneidungen werden bewusst nicht geprüft
- **Vorschläge:** Angemeldete schlagen Spiele vor (höchstens 10 offene je Person), ein Admin übernimmt sie (Zeit und Plätze anpassbar) oder löscht sie; eigene Vorschläge lassen sich zurückziehen. Vorschläge sehen nur Angemeldete
- **Live-Stream:** Twitch-Kanal oder YouTube-Link; der Player wird ab 2 Stunden vor Beginn bis zum Ende eingebettet, vorher steht ein Link. Dafür erlaubt die Content-Security-Policy jetzt `player.twitch.tv` und `www.youtube-nocookie.com` als Frame
- **Admins** bearbeiten die Party und den Stundenplan direkt auf der Seite. „Neue Party“ leert Termin, Stundenplan, Anmeldungen und Teilnehmer; Titel, Texte und Stream bleiben als Vorlage
- Neue API-Aktionen: `netzje` (lesen), `netzje_attend`, `netzje_signup`, `netzje_propose`, `netzje_withdraw`, `admin_netzje_save`, `admin_netzje_new`, `admin_netzje_slot_save`, `admin_netzje_slot_delete`

## 2.20.2 — Bilder, die PHP nicht lesen darf, werden ersetzt

- **Ursache gefunden (Spiele ohne Symbol):** Läufe von `steam-refresh.php` als `root` hatten Symbole in `data/media` angelegt, die dem Benutzer `root` gehören (Rechte `rw-rw----`). Der Webserver (`www-data`) durfte sie weder ausliefern noch überschreiben: `media.php` lieferte nichts, der Download scheiterte still, und der Index meldete die Spiele trotzdem als „hat Symbol“
- Eine Bilddatei, die PHP nicht lesen kann, gilt jetzt als nicht vorhanden. Beim nächsten Abruf wird sie im eigenen Ordner gelöscht und neu geschrieben; bis dahin zeigt die Seite die Adresse beim Anbieter
- Dauerhaft hilft: `chown -R www-data:www-data data` und den Cron-Job `steam-refresh.php` als `www-data` laufen lassen, nicht als `root`

## 2.20.1 — Spiele-Symbole: veraltete Bild-Adressen und zu große Screenshots

- **Fehler behoben:** Spiele, deren gemerktes Bild beim Anbieter (RAWG) ersetzt oder entfernt wurde, blieben ohne Symbol. Der Download der alten Adresse scheiterte bei jedem Lauf, und weil „Bild gefunden“ im Index stand, wurde nie neu gesucht. Jetzt wird nach einem fehlgeschlagenen Download neu gesucht und die neue Adresse genutzt (betraf z. B. Enshrouded)
- **Fehler behoben:** Hat ein Spiel bei RAWG nur einen Screenshot statt eines Titelbilds, wurde das Originalbild geladen, das oft über der Größengrenze (1,5 MB) liegt. Screenshots werden jetzt wie Titelbilder auf 600 × 400 verkleinert angefordert (betraf z. B. Permafrost)
- Ist der Suchdienst gerade nicht erreichbar, bleibt ein vorhandener Eintrag erhalten statt überschrieben zu werden

## 2.20.0 — Neue Seite „Server“: Gameserver im Raster

- **Neue Seite `gameserver.php`** (Menüpunkt „Server“): Die Gameserver der Kellerkinder als Kartenraster. Jede Karte zeigt das **Logo des Spiels**, Name, **IP:Port**, das **Passwort** und ob der Server **online** oder **offline** ist (bei Online mit Spielerzahl, z. B. 3/10)
- **Passwort:** Gäste sehen nur Sternchen (die Seite liefert ihnen das Passwort gar nicht erst aus). Wer angemeldet ist, kann es per „Anzeigen“ aufdecken und kopieren
- **Admins** legen Server direkt auf der Seite an, ändern und löschen sie („Server hinzufügen“, „Bearbeiten“). Leeres Passwortfeld beim Bearbeiten lässt das bisherige Passwort stehen. Die Passwörter liegen wie alle Daten in `data/store.php` (nicht im Repository)
- **Status** liefert der Discord-Bot (ab Version 1.9.0, `BOT_STATS_URL` in `config.php` genügt): Abfrageart je Server `a2s` (Steam/Source, UDP), `minecraft` oder `tcp`; optional eigener Abfrage-Port und eine interne Adresse, falls der Bot den Server unter der öffentlichen Adresse nicht erreicht. Ohne Bot zeigt die Seite „Unbekannt“ und einen Hinweis. Bei angemeldeten Besuchern stehen zusätzlich die Namen der Spieler, die gerade online sind
- Das Logo kommt aus derselben Quelle wie die Spiele-Symbole (RAWG/Steam, Name = Feld „Spiel“), wird einmal geladen und danach von der eigenen Seite ausgeliefert; ohne Treffer erscheint 🎮. `steam-refresh.php` berücksichtigt die Spiele der Server
- Neue API-Aktionen: `gameservers` (lesen), `gameservers_config` (für den Bot, ohne Passwörter), `admin_save_gameserver`, `admin_delete_gameserver`

## 2.19.3 — Zwischenspeicher und Bilder funktionieren auch bei schreibgeschütztem `data`-Ordner

- **Ursache gefunden:** Auf dem Server darf PHP nur die Datei `data/store.php` schreiben, aber keine Unterordner im
  Ordner `data` anlegen – daher entstanden weder `data/media` (Profilbilder, Spiele-Symbole) noch `data/cache`
- Ist `data` nicht beschreibbar, nutzt die Seite jetzt automatisch einen Ordner im System-Temp-Verzeichnis
  (`media.php` liefert die Bilder von dort aus); Widgets und Zwischenspeicher arbeiten damit ebenfalls
- Die Statuszeile für Admins nennt den Speicherort und empfiehlt den dauerhaften Fix:
  `chown -R www-data:www-data data` (bzw. den tatsächlichen Webserver-Benutzer); der Cron-Job
  `steam-refresh.php` sollte als derselbe Benutzer laufen

## 2.19.2 — Profilbilder und Spiele-Symbole brauchen keine Extra-Schreibrechte mehr

- **Fehler behoben:** Auf dem Server durfte PHP nicht in `assets/avatars` und `assets/game-icons`
  schreiben (die Ordner gehören dem Benutzer, der die Dateien per Git holt). Deshalb kam trotz
  Bild-Adressen vom Bot keine Profilbild-Datei an, und Spiele-Symbole kamen nur direkt vom Anbieter
- Heruntergeladene Bilder liegen jetzt in `data/media` – dort muss PHP ohnehin schreiben dürfen – und werden
  über das neue `media.php` ausgeliefert (Dateinamen mit Hash, daher lange im Browser-Cache)
- Bereits gefundene Bilder, deren Download früher scheiterte, werden automatisch nachgeholt (ohne neue Suche)
- Die Ordner `assets/avatars` und `assets/game-icons` entfallen. Die Statuszeile für Admins prüft jetzt `data/media`

## 2.19.1 — Profilbilder: Fehlersuche für Admins

- Unter der Liste „Spieler ausblenden“ steht für Admins jetzt eine Zeile zu den Discord-Profilbildern:
  wie viele Spieler ein Bild haben, wie viele der Bot kennt, und ob der Ordner `assets/avatars` für
  PHP beschreibbar ist. Damit lässt sich sofort sehen, woran es hängt, wenn keine Bilder erscheinen
- Die Profilbilder selbst brauchen Bot-Version **1.8.1**: Der Bot fragt die Bild-Adressen jetzt aktiv bei Discord ab

## 2.19.0 — Spiele: Top 10, aufklappbar bis Platz 30, eigene Seite für alle

- Auf der Seite „Spiele“ sind sofort nur die **Top 10** zu sehen. Mit „Platz 11–30 anzeigen“
  klappt die Liste bis Platz 30 auf (und wieder zu)
- Gibt es mehr als 30 Spiele, führt der Knopf „Alle N Spiele ansehen →“ auf die neue Seite
  **„Alle Spiele“** (`alle-spiele.php`) mit der kompletten Rangliste, ebenfalls mit Symbolen,
  Aufklapp-Details und Zeitraum-Auswahl. Der gewählte Zeitraum wird mitgenommen (auch zurück)
- Die Kachel „Spiele“ zeigt weiterhin die Gesamtzahl aller Spiele
- Die Seiten „Spiele“ und „Alle Spiele“ teilen sich die Ansicht (`includes/games-view.php`);
  im Menü bleibt „Spiele“ aktiv

## 2.18.0 — Discord-Profilbilder neben den Spielern

- Auf der Seite „Spiele“ steht neben jedem Spieler jetzt sein Discord-Profilbild: in der
  Spielerliste, bei den Top-Spielern eines Spiels und in der Admin-Auswahl zum Ausblenden.
  Wer kein eigenes Bild hat, bekommt einen Platzhalter mit dem Anfangsbuchstaben
- Die Bild-Adresse liefert der Discord-Bot (ab Version 1.8.0). Die Website lädt das Bild nach
  `assets/avatars` herunter; Besucher laden also nichts von Discord
- **Einmal pro Woche** wird jedes Bild auf Änderung geprüft: Hat sich die Bild-Adresse geändert,
  wird das neue Bild geholt und das alte gelöscht, sonst passiert nichts. Neue Spieler bekommen
  ihr Bild sofort. Das Laden läuft im Hintergrund (wie bei den Spiele-Symbolen) und im Cron-Skript
  `steam-refresh.php`
- Profilbilder erscheinen nur dort, wo auch Namen gezeigt werden (öffentlich nur mit
  `STATS_PUBLIC_PLAYERS=true`, Admins immer). Ausgeblendete Spieler bekommen kein Bild geladen
- Benötigt Bot-Version 1.8.0; mit einem älteren Bot erscheinen nur die Platzhalter

## 2.17.0 — „Statistik“ heißt jetzt „Spiele“, Spiele-Symbole

- Die alte, von Hand gepflegte Seite „Spiele“ (Bibliothek mit Suchfeld) ist weg, samt
  ihren Funktionen (`games`, `game_search`, `game_add`, `game_remove`). Bereits eingetragene
  Spiele fallen beim nächsten Speichern aus der Datendatei
- Die Seite „Statistik“ heißt jetzt **„Spiele“** und liegt unter `games.php`. Die alte Adresse
  `statistik.php` leitet dauerhaft dorthin um. Die Spielzeit-Rangliste steht ganz oben
- **Zeiträume:** Letzte 7 Tage, Letzte 30 Tage (Standard), Ein Jahr, Immer (vorher 7/30/90/gesamt)
- **Spiele-Symbole:** Zu jedem Spiel der Rangliste sucht die Website einmal ein Bild (RAWG,
  sonst Steam-Store) und lädt es nach `assets/game-icons` herunter. Das läuft im Hintergrund
  (PHP-FPM, eigener PHP-Prozess oder Cron `steam-refresh.php`), die Seite wartet nie darauf.
  Spiele ohne Treffer zeigen ein Platzhalter-Symbol und werden nach 7 Tagen erneut gesucht
- Die Spielsuche der alten Seite dient jetzt nur noch dem Auffinden der Symbole; der
  RAWG-Key in `config.php` wird dafür weiter genutzt
- `steam-refresh.php` holt neben den Steam-Erfolgen auch die Spiele-Symbole (`--icons-only`
  nur diese)
- Kompaktere Kennzahl-Kacheln auf dem Handy, damit die Rangliste weiter oben steht

## 2.16.0 — Statistik zum Aufklappen

- Auf der Statistik-Seite lässt sich jetzt jede Zeile anklicken:
  - **Spiel anklicken** zeigt die Top-Spieler dieses Spiels (bis zu 10) mit ihrer Spielzeit
  - **Spieler anklicken** zeigt seine Top-5-Spiele mit Spielzeit
- Ausgeblendete Spieler tauchen auch dort nicht auf
- Die Einzelwerte sehen alle Besucher nur, wenn der Bot Spielernamen freigibt
  (`STATS_PUBLIC_PLAYERS=true`); Admins sehen sie immer, auch ohne Freigabe
- Benötigt Bot-Version 1.7.0. Mit einem älteren Bot bleibt die Statistik wie bisher,
  nur ohne Aufklappen

## 2.15.0 — Steam-Erfolge laden sofort, kompaktere Erfolge-Widgets

**Steam-Erfolge laden jetzt sofort**
- Die Seite zeigt immer den zwischengespeicherten Stand und wartet nie auf Steam
  (Antwortzeit im Test: wenige Millisekunden statt mehrerer Sekunden)
- Die Erfolge werden höchstens **stündlich** neu bei Steam geholt, im Hintergrund:
  nach der Antwort an den Besucher (PHP-FPM) oder als eigener PHP-Prozess
- **Sofort** statt nach einer Stunde, wenn sich ein Steam-Name ändert oder neu dazukommt
- Neues Skript `steam-refresh.php` für einen stündlichen Cron-Job (siehe README), damit die
  Daten auch ohne Besucher aktuell bleiben
- Beim allerersten Aufruf ohne Daten zeigt das Widget „werden gerade abgeholt“ und lädt
  selbständig nach
- Admins: Links „Jetzt neu laden“ und „Diagnose“ unter dem Steam-Widget
- **Fehler behoben:** Der Zwischenspeicher verwarf alle Dateien nach 30 Minuten, auch die
  dauerhaft gedachten Steam-IDs und Erfolgsnamen. Dadurch wurde ständig alles neu abgefragt

**Erfolge-Widgets kompakter**
- Zwei Widgets nebeneinander (auf dem Handy untereinander): „Steam-Erfolge“ und
  „World of Warcraft“. Die WoW-Links stehen jetzt in der WoW-Karte
- Die Widgets zu Heroes of the Storm, Diablo IV und Rocket League sind ausgeblendet
  (die gespeicherten Daten bleiben erhalten)
- Seitenwechsel, Pfeile und Auto-Wechsel gibt es nur noch, wenn mehr als zwei Karten
  vorhanden sind

## 2.14.4 — Steam-Erfolge: Fehler aus 2.14.3 behoben

- **Fehler behoben:** Mit 2.14.3 stand bei allen Spielern „Steam hat gerade nicht
  geantwortet“. Die gleichzeitigen Abfragen (curl) schlugen auf dem Server fehl, und
  das wurde als Steam-Ausfall gewertet
- Jetzt werden höchstens 6 Abfragen gleichzeitig gestellt. Jede Abfrage, die so nicht
  klappt (curl fehlt oder ist blockiert, Zertifikatsproblem, Steam drosselt), wird
  einzeln auf dem bisherigen, bewährten Weg wiederholt. Das ist im schlechtesten Fall
  so langsam wie vor 2.14.3, aber zuverlässig
- Die Admin-Diagnose zeigt zusätzlich, wie viele Abfragen gleichzeitig gelangen
  und wie viele nachgeholt werden mussten (`transport`)
- Der Zwischenspeicher mit den fehlerhaften Ergebnissen wird verworfen

## 2.14.3 — Steam-Erfolge schneller, klarer Hinweis bei „Nur Freunde“

- Neuer Hinweis im Widget, wenn die Spieldetails auf „Nur Freunde“ stehen: Die
  Spieleliste ist dann für den Besitzer des Steam-Schlüssels sichtbar, die Erfolge
  gibt Steam aber nur bei „Öffentlich“ heraus („Profile is not public“). Vorher
  stand dort irreführend „keine Erfolge in den zuletzt gespielten Spielen“
- Deutlich schneller: Die Steam-Abfragen aller Spieler laufen gleichzeitig
  (curl_multi) statt nacheinander; Namen und Symbole werden nur für die angezeigten
  Erfolge geholt. Im Test mit künstlicher Verzögerung 2 statt 11,5 Sekunden
- Mit PHP-FPM wird nach Ablauf des Zwischenspeichers sofort der letzte Stand
  gezeigt und erst danach im Hintergrund bei Steam erneuert
- Die Erfolge-Widgets wechseln jetzt alle 30 Sekunden

## 2.14.2 — Steam-Erfolge auch für Mitspieler

- **Fehler behoben:** Bei allen außer dem Besitzer des Steam-Schlüssels stand
  „keine Erfolge in den zuletzt gespielten Spielen“, obwohl das Profil Erfolge
  zeigte. Ursache: Steam liefert „zuletzt gespielt“ bei fremden Profilen oft nicht
  mit (z. B. wenn die Spielzeit privat gehalten wird); diese Spiele wurden alle
  aussortiert
- Geprüft werden jetzt bis zu 8 Spiele in dieser Reihenfolge: in den letzten zwei
  Wochen gespielt, nach „zuletzt gespielt“, nach Gesamtspielzeit. Spiele ohne
  Erfolge werden übersprungen
- Neu für Admins: Link „Diagnose“ im Steam-Widget
  (`api.php?action=steam_diagnose`) zeigt je Spieler, was Steam liefert und welche
  Spiele geprüft wurden
- Der Zwischenspeicher der alten Version wird verworfen, die Änderung greift sofort

## 2.14.1 — Steam-Erfolge: mehr Spieler gefunden, Gründe sichtbar

- **Fehler behoben:** Gesucht wurde nur in Spielen der letzten zwei Wochen. Wer
  länger nichts gespielt hatte, tauchte nie auf. Jetzt werden die fünf zuletzt
  gespielten Spiele der ganzen Bibliothek durchsucht
- Fehlt jemand mit Steam-Namen, zeigt das Widget den Grund: Profil nicht gefunden,
  Profil nicht öffentlich, Spieldetails nicht öffentlich, keine Erfolge oder Steam
  hat nicht geantwortet (vorher wurde man still übersprungen)
- Eine kurze Steam-Störung wird nur noch 2 Minuten zwischengespeichert statt
  30 Minuten; sonst gilt ein Cache von 15 Minuten
- Steam-Profil wird in „Mein Account“ und im Benutzer-Dialog als Link angezeigt
  statt als SteamID-Zahl. Gespeichert wird weiterhin nur Profilname bzw. SteamID
- Die Erfolge-Widgets wechseln jetzt alle 15 Sekunden (vorher 7)

## 2.14.0 — Steam-Erfolge, Spieler in der Statistik ausblenden

**Steam-Erfolge**
- Neues Widget „Steam-Erfolge“, immer als erste Seite bei „Unsere Erfolge“: zeigt
  je Spieler den jüngsten Steam-Erfolg (Name, Spiel, Beschreibung, Symbol, Zeit),
  höchstens 7 Spieler, neueste zuerst
- Steam-Name in „Mein Account“ (für sich selbst) und im Benutzer-Dialog des
  Adminbereichs (für alle). Erlaubt sind Profilname, SteamID oder Profil-Link
- Voraussetzungen: `STEAM_API_KEY` in `config.php`, und das Steam-Profil samt
  Spieldetails muss öffentlich sein. Die Daten werden 30 Minuten zwischengespeichert
- Die Erfolge-Widgets wechseln jetzt alle 7 Sekunden automatisch. Pause, solange die
  Maus darüber ist, ein Dialog offen ist oder der Tab im Hintergrund liegt

**Statistik**
- Admins können auf der Statistik-Seite Discord-Mitglieder ausblenden (z. B. wer
  nur online ist, aber nicht mitspielt). Sie zählen dann weder auf der Website
  noch beim Discord-Befehl `/statistik`; erfasst wird ihre Zeit weiterhin
- Benötigt Bot-Version 1.6.0. Neue öffentliche Abfrage `api.php?action=stats_exclusions`
  (nur Discord-IDs) für den Bot

**Sonstiges**
- Slogan oben: „Online-Gaming mit **Freunden**“, der Glanz-Effekt liegt jetzt auf „Freunden“

## 2.13.0 — Neues Design „Arena"

Neues Standard-Design als Mischung der Gaming-Vorlagen Overworld und Squadforce:

- Farben: dunkles Violett als Grundton, Violett (`#6b54b6`) als Hauptfarbe,
  kräftiges Rot (`#e21b40`) als Akzent
- Schriften: Rajdhani für Überschriften, Navigation und Buttons, Montserrat für
  Logo und Abschnittstitel, Open Sans für Fließtext
- Neuer gemeinsamer Seitenkopf für Kalender, Blog und Spiele
  (`includes/site-header.php`): schmale Infoleiste, durchgehendes und beim
  Scrollen mitlaufendes Kopfband, Navigation in Großbuchstaben mit Balken unter
  dem aktiven Punkt
- Großer Seitentitel mit Brotkrumen und farbigem Akzentbalken
- Abschnittstitel mit Linien und rot hervorgehobenem erstem Wort
  („Nächste Spieltage", „Unsere Erfolge", „Neueste Beiträge")
- Buttons, Karten, Dialoge und Bereiche mit abgeschnittenen Ecken statt
  Rundungen; Kartentitel mit Akzentbalken
- Blog-Hinweis über dem Kalender als hervorgehobener roter Eintrag
- Neue zweistufige Fußzeile über die volle Breite
- Sommer- und Winter-Theme behalten ihre Farben, übernehmen aber die neuen
  Formen und Schriften
- Das Design liegt als eigene Stilschicht in `includes/arena-styles.php`
## 2.12.0 — Neue Seite „Statistik": Spielzeit aus Discord

- Neue Seite `statistik.php` (Menüpunkt „Statistik") mit den meistgespielten
  Spielen der Kellerkinder, Gesamtspielzeit und Zeiträumen 7/30/90 Tage und gesamt
- Die Daten stammen vom Kellerkinder-Discord-Bot (ab Version 1.5.0) und werden
  serverseitig über `api.php?action=playtime_stats` abgerufen und 5 Minuten
  zwischengespeichert; bei Ausfall des Bots erscheint der letzte bekannte Stand
- Einrichtung: `BOT_STATS_URL` in `config.php` setzen (siehe README)
- Spiel- und Spielernamen kommen von Discord und werden ausschließlich als Text
  eingefügt

## 2.11.1 — Spielsuche über RAWG (auch Blizzard-Spiele)

- Die Spielsuche nutzt jetzt bevorzugt die Datenbank RAWG, die auch
  Blizzard-, Epic- und Konsolenspiele kennt (Steam kennt diese nicht)
- Aktivierung: kostenlosen Key auf rawg.io/apidocs holen und in der (nicht im
  Repository liegenden) Datei `config.php` eintragen:
  `<?php const RAWG_API_KEY = 'dein-key';`
- Ohne Key bleibt die Steam-Suche als Rückfall aktiv
- Gespeichert wird nur noch die Bild-Adresse; erlaubt sind ausschließlich
  Bilder von RAWG und Steam

## 2.11.0 — Neue Seite „Spiele": Bibliothek der aktuell gespielten Spiele

- Neue Seite `games.php` (Menüpunkt „Spiele") mit einer Bibliothek der Spiele,
  die die Kellerkinder gerade spielen; für alle sichtbar
- Angemeldete Benutzer tragen Spiele über ein Suchfeld ein: Beim Tippen werden
  Treffer aus dem Steam-Store samt Icon vorgeschlagen, nach der Auswahl erscheint
  das Steam-Bild in der Bibliothek
- Spiele ohne Steam-Eintrag lassen sich auch ohne Icon hinzufügen
- Doppelte Einträge werden abgelehnt; entfernen darf, wer das Spiel eingetragen
  hat, sowie Administratoren
- Die Steam-Suche läuft über den Server (`api.php`); die Sicherheits-Header
  erlauben dafür zusätzlich Bilder von den Steam-CDN-Servern

## 2.10.0 — Urlaub für einen Zeitraum eintragen

- Im Bereich „Mein Account" lässt sich jetzt ein Zeitraum (Von–Bis) wählen und
  per Knopfdruck als Urlaub eintragen
- Gesetzt wird der Status „Urlaub" für alle Spieltage im Zeitraum, die aktuell
  im Kalender sichtbar sind — bewusst nicht für Termine, die es dort (noch)
  gar nicht gibt
- „Urlaub entfernen" nimmt im gewählten Zeitraum ausschließlich die eigenen
  Urlaubseinträge zurück; andere Angaben wie „Online" bleiben unangetastet
- Eine Rückmeldung nennt, für wie viele Spieltage der Urlaub gesetzt bzw.
  entfernt wurde, und weist darauf hin, wenn im Zeitraum kein sichtbarer
  Spieltag liegt
- Jeder kann damit nur den eigenen Spieler bearbeiten

## 2.9.2 — Absturz beim Laden behoben (Regression aus 2.9.0)

**Fehler:** Nach dem Blog-Update konnte die Seite auf Geräten mit gesetztem
„Angemeldet bleiben"-Cookie gar nicht mehr laden („Die Anfrage konnte nicht
verarbeitet werden"). Am Computer mit noch aktiver Sitzung fiel es nicht auf,
auf dem Handy nach längerer Pause dagegen sofort.

**Ursache:** Die neuen Blog-Konstanten (`BLOG_TITLE_MAX` und weitere) standen
in `api.php` weiter unten als der Programmteil, der die Anmeldung aus dem
dauerhaften Token wiederherstellt. Dieser Teil liest die Datendatei ein, wobei
die Blogbeiträge geprüft werden — und dabei werden genau diese Konstanten
gebraucht. Anders als Funktionen werden Konstanten in PHP nicht vorgezogen,
sondern erst an ihrer Stelle im Ablauf angelegt. Ergebnis: schwerer Fehler,
sobald die Anmeldung aus dem Token wiederhergestellt werden sollte.

**Behoben:** Die Blog-Konstanten stehen jetzt vor dem gesamten ausführbaren
Teil der Datei. Zusätzlich wurde geprüft, dass keine weitere Konstante
irgendwo zu spät definiert wird.

## 2.9.1 — Blog-Hinweis über dem Kalender

- Über dem Kalender erscheint jetzt ein kompaktes Fenster mit dem Titel des
  zuletzt veröffentlichten Blogbeitrags, inklusive Datum und Autor; ein Klick
  führt direkt zum Blog
- Entwürfe werden dort nicht angezeigt, nur veröffentlichte Beiträge
- Gibt es noch keinen Beitrag oder lässt sich der Blog nicht abrufen, bleibt
  das Fenster ausgeblendet — der Kalender funktioniert unabhängig davon

## 2.9.0 — Blog mit Autorenrecht, Editor, Tags und RSS

Der bisherige Menü-Platzhalter „Tagebuch" ist jetzt ein vollwertiger Blog
unter `blog.php`.

**Neues Recht „Autor"**
- Admins vergeben das Recht im Adminbereich über eine Checkbox im
  Benutzer-Dialog; in der Benutzerliste erscheint ein „Autor"-Abzeichen
- Administratoren haben das Autorenrecht automatisch
- Autoren dürfen eigene Beiträge schreiben, bearbeiten und löschen;
  Administratoren zusätzlich alle fremden Beiträge

**Editor**
- Selbst gebauter WYSIWYG-Editor (bewusst ohne externe Bibliothek: keine
  Abhängigkeit von fremden CDNs, keine Lockerung der Sicherheits-Header,
  funktioniert auch offline in der installierten App)
- Fett, kursiv, unterstrichen, durchgestrichen, Überschriften, Aufzählungen,
  nummerierte Listen, Zitate, Formatierung entfernen
- Links auf externe Inhalte (Pflicht: `http://` oder `https://`)
- Bild-Upload: Server prüft den tatsächlichen Dateiinhalt statt nur der
  Endung, verkleinert automatisch auf maximal 1600 Pixel Breite und speichert
  unter einem Zufallsnamen in `assets/blog/`. Die Anzeigebreite je Bild lässt
  sich beim Einfügen festlegen.
- YouTube-Links werden erkannt und als anklickbares Vorschaubild mit
  Play-Symbol eingebettet
- Beiträge lassen sich als Entwurf speichern (nicht öffentlich sichtbar)

**Tags & Filter**
- Bis zu 8 Tags je Beitrag, kommagetrennt erfassbar
- Filter-Widget rechts neben den Beiträgen mit Anzahl je Thema; im
  Responsive-Design rutscht es unter die Beitragsliste
- Der gewählte Filter steht in der Adresszeile und ist damit teilbar

**RSS**
- Feed unter `feed.php` (RSS 2.0, inkl. Volltext und Kategorien), im Blog
  verlinkt und im Seitenkopf für Reader hinterlegt

**Sicherheit**
- Beitragsinhalte werden serverseitig gegen eine Positivliste erlaubter
  HTML-Elemente und Attribute gefiltert, bevor sie gespeichert werden —
  ohne diesen Filter könnte ein Autor Schadcode einschleusen, der bei allen
  Besuchern im Browser ausgeführt wird
- Bildquellen sind auf eigene Uploads und YouTube-Vorschaubilder beschränkt
- Der Upload-Ordner ist gegen die Ausführung von Programmcode abgesichert

**Aufräumen**
- Gemeinsames Stylesheet und Seiten-Vorspann liegen jetzt in `includes/`,
  damit Kalender und Blog garantiert identisch aussehen

## 2.8.1 — "Angemeldet bleiben" wirklich dauerhaft (Ursache behoben)

**Ursache gefunden:** "Angemeldet bleiben" verlängerte bisher nur den
Browser-Cookie (30 Tage) und versuchte per `ini_set()`, PHPs serverseitige
Sitzungs-Aufräumung zu verzögern. Auf vielen Servern (u. a. Debian/Ubuntu,
vermutlich auch bei dir) räumt aber ein Cron-/Systemd-Job Sitzungsdateien
anhand der echten `php.ini`-Einstellung auf — ein `ini_set()` zur Laufzeit
hat darauf keinen Einfluss. Nach der System-Standardzeit (oft ~24 Minuten
Inaktivität) war die Sitzung serverseitig weg, der Cookie im Browser aber
noch gültig — Ergebnis: ungewollter Logout trotz gesetztem Haken.

**Fix:** "Angemeldet bleiben" läuft jetzt komplett unabhängig von PHPs
Sitzungsverwaltung:

- Beim Login/Registrieren mit gesetztem Haken wird ein eigenes, dauerhaftes
  Token erzeugt und in der normalen Datenspeicherung (`data/store.php`)
  abgelegt — nicht in der von der Server-Aufräumung betroffenen Sitzung
- Das Token besteht aus einem Selektor (Nachschlage-Schlüssel) und einem
  Validator, von dem nur der Hash gespeichert wird (wie bei Passwörtern) —
  ein Leck der Datendatei macht die Tokens nicht direkt nutzbar
- Fehlt beim nächsten Seitenaufruf die Sitzung, aber ein gültiges Token-Cookie
  ist vorhanden, wird die Anmeldung automatisch und unbemerkt wiederhergestellt
- Tokens laufen nach 30 Tagen ab und werden bei jedem Speichervorgang
  automatisch aufgeräumt
- Abmelden, Passwortänderung (eigenständig wie durch Admin) und
  Konto-Löschung widerrufen die zugehörigen Tokens jetzt korrekt

## 2.8.0 — Spieltage entstehen aus den Accounts statt aus festen Wochentagen

**Fehler behoben:** Feste Wochentage aus dem Account (z. B. Freitag) tauchten
gar nicht im Kalender auf. Ursache: Der Kalender erzeugte seine Termine
ausschließlich aus fest einprogrammierten Mittwochen und Sonntagen. Die
persönlichen Wochentage wurden nur auf bereits vorhandene Termine angewendet —
lag ein Wochentag außerhalb von Mi/So, gab es schlicht keine Spalte dafür.

**Neue Logik:** Spieltage entstehen jetzt aus drei Quellen, ohne feste Vorgabetage:

1. den festen Wochentagen, die Spieler in ihrem Account hinterlegt haben
2. Terminen, an denen ein Spieler ausdrücklich einen Status gesetzt hat
3. zusätzlich von Hand angelegten Spieltagen

- Mittwoch und Sonntag sind damit nichts Besonderes mehr — sie erscheinen nur
  noch, wenn sie tatsächlich jemandes fester Tag sind, jemand dort einen Status
  gesetzt hat oder sie von Hand angelegt wurden
- Mittwoche und Sonntage lassen sich jetzt auch von Hand als Spieltag anlegen
  (war vorher blockiert, weil sie automatisch erschienen)
- Wie viele der so ermittelten Tage angezeigt werden, regelt weiterhin die
  Breiten-Automatik (mindestens 4, normal 8, bei mehr Platz mehr)

## 2.7.1 — Status-Zellen wieder zusammengefasst, Legende ohne Badge-Rahmen

- Status-Zellen wieder als eine einzige zusammenhängende Box (Rand + Hintergrund nur einmal um Status, Spiel und Notiz herum) statt drei separater Einzel-Pillen, weiterhin ohne Icon
- Legende oben (Online/Später/Verhindert/Urlaub/Offen) zeigt jetzt nur noch den farbigen Punkt plus Text, ganz ohne umrandete Badge-Fläche drumherum

## 2.7.0 — Kalender-Badges im Vorschau-Stil, Transparenz-Feinabstimmung

- Status-Zellen umgebaut auf saubere, gestapelte Pillen-Badges (passend zur früheren Archon-Vorschau): Hauptstatus ohne Icon als runde Pille, darunter bei Bedarf eine eigene Pille für das Spiel und eine für die Notiz
- Kalender-Tabelle bleibt zu ~90% deckend (gut lesbar), die umgebende Box drumherum ist jetzt zu ~50% transparent und lässt den Seitenhintergrund stärker durchscheinen — themenabhängig berechnet, damit Sommer/Winter ihre Farbstimmung behalten

## 2.6.4 — Stale-Cache-Problem behoben (Updates ohne Strg+F5)

Vermutlich die eigentliche Ursache des Registrierungs-Problems von eben: die
Website wurde vom Browser zwischengespeichert, sodass nach einem Update
weiterhin die alte Version geladen wurde, bis manuell hart neu geladen
wurde (Strg+F5).

- `index.php` sendet jetzt `Cache-Control: no-store` — der Browser darf die
  Seite gar nicht erst zwischenspeichern, jeder Aufruf lädt garantiert die
  aktuelle Version (kleiner Kompromiss: etwas mehr Datenübertragung pro
  Aufruf, für eine kleine Gruppen-Website unproblematisch)
- Service-Worker-Cache-Version war seit Version 2.2.0 nie mehr hochgezählt
  worden — jetzt aktualisiert und wird ab sofort bei jedem Release mitgezogen
- Seite lädt sich jetzt automatisch neu, sobald im Hintergrund ein neuer
  Service Worker aktiv wird — bisher musste man das manuell per Hard-Refresh
  anstoßen, jetzt passiert es von selbst

## 2.6.3 — Deutlichere Passwort-Fehler bei der Registrierung

- Live-Checkliste unter den Passwortfeldern im „Account anlegen"-Dialog: zeigt in Echtzeit beim Tippen, welche Regel (Länge, Buchstabe, Zahl, Sonderzeichen, Übereinstimmung) schon erfüllt ist (grüner Haken) und welche noch fehlt
- Beim Absenden mit fehlerhaftem Passwort werden die offenen Punkte rot markiert, das betroffene Feld bekommt einen roten Rahmen und wird automatisch fokussiert, zusätzlich weiterhin eine Toast-Meldung
- Damit sollte ein Passwortfehler beim Registrieren nicht mehr unbemerkt bleiben

## 2.6.2 — M+-Balken nach Gesamtwertung statt höchstem Key

- Balkenlänge und Gold-Hervorhebung im M+-Widget richten sich jetzt nach der Raider.IO-Gesamtwertung (Score) statt nach dem höchsten geschafften Schlüsselstufen-Level
- Der Schlüsselstufen-Level (`+13` usw.) wird weiterhin wie gehabt angezeigt, ist aber nicht mehr maßgeblich für die Balkenlänge

## 2.6.1 — Statusleiste & Spalten-Regel korrigiert

- Header überlappte auf dem Smartphone mit der Frontkamera/Statusleiste (Uhrzeit, Akku, Empfang) — Seiteninhalt bekommt jetzt automatisch Abstand zur sicheren Zone (`env(safe-area-inset-*)`), passt sich an jedes Gerät individuell an
- Spalten-Regel korrigiert: **mindestens 4**, **normal 8**, bei ausreichend Platz füllt es sich mit mehr Spalten nach rechts auf. Vorher war fälschlich ein Minimum von 7 fest verdrahtet, wodurch auf schmalen Bildschirmen zu viele, zu schmale Spalten erzwungen wurden ("gequetschter" Kalender)

## 2.6.0 — Responsive Design wiederhergestellt

Seit dem Archon-Redesign wurden mehrere neue Bauteile (Header mit Logo/Menü,
kompakte Kalender-Tabelle, Erfolge-Widgets, Hintergrundbilder) ergänzt, ohne
dass die mobile Ansicht mitgezogen wurde. Das ist jetzt nachgeholt:

- **Header komplett neu für Mobile:** Logo + „Kellerkinder" und das Menü
  (Kalender/Tagebuch/Netzje) standen bisher in einer einzigen Zeile
  zusammengequetscht. Jetzt bricht das Menü sauber in eine eigene Zeile um,
  Logo/Schrift-/Menügrößen sind für schmale Bildschirme reduziert.
- **Dynamische Spaltenanzahl korrigiert:** Die Berechnung, wie viele
  Kalendertage angezeigt werden, ging bisher von der Desktop-Spaltenbreite
  aus — auf dem Handy wurden dadurch zu wenige oder unpassend viele Tage
  angefragt. Rechnet jetzt korrekt mit den mobilen Maßen.
- **Hintergrundbild-Performance:** `background-attachment: fixed` ist auf
  kleinen Bildschirmen (≤480px) bekannt für Ruckler/Fehldarstellung in
  mobilen Browsern (v. a. iOS Safari) — dort jetzt auf normales Scrollen
  umgestellt.
- **Überlauf-Schutz ergänzt:** Erfolge-Meilensteinzeilen, M+-Wertungszeilen
  und Admin-Nutzerkarten brechen jetzt sauber um, statt bei langen Texten
  über den Rand hinauszulaufen.
- **Admin-Editor-Dialog** (Erfolge bearbeiten) stapelt seine Eingabezeilen
  auf schmalen Bildschirmen sauber statt sie zusammenzudrücken.
- Verwaiste CSS-Reste vom alten (großen, zentrierten) Header entfernt.

## 2.5.2 — Transparenz/Dunkelheit einzelner Kästchen justiert

- Account-Leiste (Fischje/Admin-Zeile) transparenter, damit der Hintergrund stärker durchscheint
- Kalender-Box und Erfolge-Box etwas dunkler — über eine neue, themenabhängige Variable (`--panel-deep`), damit Sommer/Winter ihre eigene Farbstimmung behalten statt auf ein festes Grau zu wechseln

## 2.5.1 — Hintergrundbilder heller

- CSS-Verdunklungsebene deutlich abgeschwächt (Standard 55%→28%, Sommer/Winter 50%→25%) — wirkt auf alle Bilder, auch künftig hochgeladene
- Sichtbarer Bildbereich vor dem Rand-Verlauf vergrößert (mehr vom Foto bleibt erkennbar)
- Bestehendes WoW-Screenshot-Bild war zusätzlich noch von der ursprünglichen manuellen Bearbeitung vorverdunkelt (doppelte Abdunklung) — durch eine naturbelassenere Version ersetzt, jetzt übernimmt CSS die komplette Verdunklung

## 2.5.0 — Hintergrundbild-Ordner (zufällig / fest je Theme)

- Neue Ordnerstruktur `assets/backgrounds/default|summer|winter/`: Bilder werden unbearbeitet hochgeladen, Abdunkeln und Rand-Verlauf ins Schwarze passiert automatisch per CSS (kein serverseitiges Bildbearbeiten nötig)
- **Standard-Theme:** beliebig viele Bilder ablegen, bei jedem Seitenaufruf wird eines zufällig gewählt
- **Sommer- und Winter-Theme:** genau ein festes Bild pro Ordner, wechselt nicht — liegt zusätzlich unter dem bestehenden Wellen-/Tannenbaum-Muster
- Leere Ordner sind kein Problem: Fällt dann automatisch auf das bisherige Muster ohne Foto zurück
- Bild-Dateien sind über `.gitignore` vom Repository ausgeschlossen (persönlicher Inhalt), README-Dateien in jedem Ordner erklären die Nutzung
- Vorhandenes WoW-Screenshot-Hintergrundbild in `assets/backgrounds/default/` verschoben (bleibt als erstes Bild im Zufallspool erhalten)

## 2.4.11 — Fließtext ebenfalls auf Montserrat

- Fließtext-Schrift von der Systemschrift auf Montserrat umgestellt (bereits geladen für die Überschriften), diese bleiben unverändert im bisherigen Stil (GROSSBUCHSTABEN, Schriftschnitt Black)

## 2.4.10 — Feinjustierung: Hintergrund, Panel-Farben, Tabellenbreite

- Hintergrundgrafik im Standard-Theme 10% heller
- Graue Kästchen-Flächen (Panel-Farben) im Standard-Theme 20% dunkler
- Kalender-Spalten strecken sich jetzt gleichmäßig bis zum rechten Rand der Kästchen-Box (nur die Spielerspalte bleibt fest bei 150px) — schließt die Lücke, die trotz dynamischer Spaltenanzahl auf breiten Bildschirmen noch offen war

## 2.4.9 — Hintergrundbild (Standard-Theme)

- Vom Nutzer bereitgestelltes WoW-Raid-Screenshot als sehr dezente Hintergrundgrafik im Standard-Theme ergänzt: stark abgedunkelt, an allen Rändern (besonders links/rechts) weich ins Schwarze verlaufend, liegt hinter dem bestehenden Grün-Blau-Raster und dem Glow
- Nur im Standard-Theme aktiv, Sommer/Winter bleiben unverändert bei ihrer eigenen Farbfläche

## 2.4.8 — Glanzeffekt, Menü-Reihenfolge, Schriftschnitt

- Dezenter Glanz-Verlauf (wie bei archon.gg) auf allen Kalender-Zellen (Online/Später/Verhindert/Urlaub/Offen) sowie allen Badges (Legende, Du-/Admin-Badge, Standard-Tag, Vergangen-Tag, Heute-Tag, M+-Score-Badge, Beispiel-Tag)
- Menü-Reihenfolge getauscht: Kalender · Tagebuch (folgt) · Netzje (folgt)
- Alle Überschriften (Kellerkinder-Schriftzug, Online-Kalender, Dialog-Titel, Erfolge-Kartentitel) jetzt in Schriftschnitt „Black" (900)

## 2.4.7 — Menü-Bug behoben, dynamische Spaltenanzahl

- **Menü-Fehler gefunden:** Ein CSS-Sonderfall (wird nur `overflow-x` gesetzt, hebt der Browser `overflow-y` automatisch auf „auto") hat einen unsichtbaren vertikalen Scrollbalken mit Auf/Ab-Pfeilen im Menü erzeugt. Jetzt explizit `overflow-y: hidden` gesetzt.
- Server liefert jetzt bis zu 21 kommende Spieltage statt nur 7 (Sicherheitsprüfungen bleiben dadurch konsistent, unabhängig vom Browserfenster)
- Frontend zeigt davon so viele an, wie auf den Bildschirm passen — mindestens aber weiterhin 7 kommende Tage plus ggf. den einen vergangenen Tag; passt sich beim Fenster-Größenändern automatisch an

## 2.4.6 — Schrift getauscht, Spielerspalte breiter

- Fließtext wieder auf die ursprüngliche Systemschrift zurückgestellt
- Überschriften (Kalender-Titel, Dialog-Titel, Erfolge-Kartentitel, „Kellerkinder"-Schriftzug) jetzt in Montserrat, durchgängig in GROSSBUCHSTABEN dargestellt
- JetBrains Mono nicht mehr eingebunden (nicht mehr benötigt)
- Spielerspalte deutlich breiter (150px, mobil 118px) — Name inkl. Avatar wird nicht mehr abgeschnitten; alle anderen Spalten bleiben schmal

## 2.4.5 — Spaltenbreite korrigiert, Spiel/Notiz wieder sichtbar

- **Ursache für die zu breiten Spalten gefunden und behoben:** Die Tabelle wurde per `width: 100%` immer auf die volle Containerbreite gestreckt, unabhängig vom tatsächlichen Platzbedarf. Jetzt bestimmen feste Spaltenbreiten (Datumsspalten 74px, mobil 58px) die tatsächliche Größe — die Tabelle ist nur noch so breit wie nötig.
- Spiel- und Notiz-Angabe sind wieder direkt sichtbar unter Icon/Status (klein und mit „…" gekürzt bei Platzmangel), nicht mehr nur im Tooltip versteckt — das war ein Fehler, danke für den Hinweis
- Die frühere JS-Breitenberechnung entfernt, die teils mit den CSS-Werten kollidierte (v. a. mobil)

## 2.4.4 — Typografie & Header-Feinschliff

- Google Fonts eingebunden: „JetBrains Mono" für Überschriften (Kalender-Titel, Dialog-Titel, Erfolge-Kartentitel, Logo-Schriftzug), „Montserrat" für Fließtext — CSP entsprechend erweitert (fonts.googleapis.com/fonts.gstatic.com)
- „Kellerkinder"-Schriftzug im Header deutlich größer
- Unterüberschrift „Online-Gaming mit Freunden seit ewig" jetzt klein und linksbündig direkt unter Logo/Schriftzug statt als eigene zentrierte Zeile
- Menü-Größenfehler behoben (Flexbox-Bug: Navigation konnte nicht schrumpfen/scrollen und hat das Layout verzerrt)

## 2.4.3 — Tabelle kompakter, Zeitgrenze, Heute-Hervorhebung

- Tabelle nochmal deutlich schmaler: Spielerspalte 118px → 88px, Statuszellen jetzt kompakte Pillen (Icon + Label) statt großer Kästen mit Spiel/Notiz-Text — die Info steht weiterhin als Tooltip beim Antippen/Hovern zur Verfügung
- Spielernamen brechen nicht mehr um, sondern werden bei Platzmangel mit „…" abgeschnitten
- Letzter vergangener Spieltag verschwindet jetzt exakt um 12 Uhr mittags des Folgetages (vorher: ganzer Folgetag)
- Heutige Spalte wird in der Kopfzeile und im Tabellenkörper leicht hervorgehoben, Kopfzeile zeigt zusätzlich ein kleines „Heute"-Label

## 2.4.2 — Theme-Hintergründe (Punkt 5)

- Standard/RGB-Theme: echtes Schwarz als Hintergrund, großes Raster in Grün und Blau, zur Mitte hin betont und an den Rändern ausgeblendet
- Sommer-Theme: Hintergrund auf dunkelblau korrigiert (vorher fälschlich dunkelteal), echte durchgezogene Wellenlinien (zwei Ebenen) statt Halbkreis-Bögen, schwitzende Sonne (☀️💦) neben dem „Kellerkinder"-Schriftzug nur in diesem Theme, sandiger Strand-Streifen am unteren Bildschirmrand statt der bisherigen türkisen Wasserlinie
- Winter-Theme: Hintergrund auf neutrales Dunkelgrau korrigiert (vorher blaustichig), Raster aus gekachelten stilisierten Tannenbäumen (zwei versetzte Ebenen für einen natürlicheren Look) statt Linienraster, Schneefall unverändert beibehalten, Schneehaufen-Streifen am unteren Bildschirmrand statt der bisherigen flachen Verlaufsfläche

## 2.4.1 — Weitere Angleichung an die Design-Vorschau

- Header umgebaut: kleines Logo + „Kellerkinder"-Schriftzug links, statt großem zentriertem Logo/Titel
- Neues Menüband im Header: Kalender · Netzje (folgt) · Tagebuch (folgt)
- „Was soll das?" ist jetzt ein kompakter Icon-Button ganz unten (statt Textbutton)
- Legende zeigt jetzt einfache farbige Punkte statt umrandeter Icon-Kacheln
- M+-Bestwerte (höchste Schlüsselstufe) heben sich jetzt farblich in Gold ab, alle anderen in Violett — sowohl beim Wertungs-Badge als auch beim Balken
- Diverses CSS-Aufräumen (verwaistes Fragment beim Install-Button behoben)

## 2.4.0 — Design-Überarbeitung (Archon-Stil)

- Komplettes visuelles Redesign angelehnt an archon.gg: flache Kästchen mit Haarlinien-Rahmen statt Neon-Verlaufsrahmen, ruhiger dunkler Hintergrund statt pulsierender Farbflecken
- Neue Farbpalette: Violett als Marken-/Link-/Button-Akzent, Gold für Bestleistungen/Scores, in allen drei Themes (Standard/Sommer/Winter) konsistent umgesetzt
- Neue Rundungs-Stufen (16px Kästchen, 10px Buttons/Eingabefelder, 8px kleine Chips) — wirkt automatisch auf alle Dialoge, da diese dasselbe CSS-Grundgerüst teilen
- Kalender-Tabelle spürbar kompakter: schmalere Spielerspalte, geringere Zeilenhöhe, kleinere Status-Kästchen, flacher Chip-Look statt leuchtender Verlaufsbuttons
- Erfolge-Widgets (Statistik- und Link-Kästchen) auf den neuen Kartenstil umgestellt, Scores als Gold-Chip
- Tailwind CSS per CDN eingebunden (für künftige Komponenten), CSP entsprechend angepasst
- Verwaiste, ungenutzte CSS-Reste aus früheren Umbauten entfernt

## 2.3.3 — Sicherheitsüberprüfung

**Kritisch behoben:**
- Die automatisch angelegte Migrations-Sicherung (`data/store.php.before-accounts-backup`) endete nicht auf `.php` und wurde dadurch vom Webserver als Klartext ausgeliefert statt vom eingebauten Schutzvorspann blockiert — inklusive aller Passwort-Hashes. Umbenannt zu `data/store-before-accounts-backup.php`, Schutzvorspann wird jetzt zusätzlich garantiert geschrieben. Dieselbe Falle steckte in den in README.md/GITHUB_SETUP.md dokumentierten manuellen Backup-Befehlen (`cp data/store.php data/store.php.backup-manual`) — dort ebenfalls korrigiert.
- XSS-Lücke im WoW-Erfolge-Widget: Charakter- und Dungeon-Namen von Raider.IO wurden ungefiltert per `innerHTML` eingefügt. Auf sichere DOM-Erstellung umgestellt, Profil-Links werden zusätzlich auf `https://`-Schema geprüft.

**Ergänzt:**
- Security-Header: Content-Security-Policy (mit Nonce für das Inline-Skript), X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy.
- `check.php` bekommt `noindex`-Header und Basis-Härtung (sollte nach der Einrichtung dennoch vom Produktivserver entfernt werden).
- Verzeichnisrechte für `data/` vereinheitlicht (0750 statt 0775).
- Eingabereihenfolge bei der Link-Validierung der Erfolge-Widgets robuster gemacht (Längenprüfung vor Formatprüfung).

**Geprüft und für sicher befunden:** Passwort-Hashing (bcrypt), CSRF-Schutz, Session-Fixation-Schutz, automatische Session-Invalidierung bei Passwortänderung, Zugriffskontrolle auf allen Admin- und Besitzer-geschützten Aktionen (inkl. Schutz vor Admin-Namen-Übernahme durch normale Nutzer, Schutz des letzten Administrator-Kontos vor Löschung), Avatar-Upload-Validierung, keine SQL-Injection-Fläche (Flat-File-Storage), kein `eval`/`exec`, Service-Worker cached keine sensiblen Daten, keine offenen CORS-Header.

**Hinweis für den Betrieb:** `data/.htaccess` wirkt nur unter Apache — falls der Server (wie bei dieser Installation) mit Caddy läuft, hat diese Datei keine Wirkung. Der Schutz für `data/store.php` läuft dann ausschließlich über den PHP-Schutzvorspann; eine zusätzliche Caddy-Regel wird empfohlen (siehe Dokumentation/Chat).

## 2.3.2

- WoW-Erfolge-Widget zuverlässiger gemacht: Charaktere fielen bisher gelegentlich komplett aus der Liste, wenn eine einzelne Raider.IO-Anfrage fehlschlug (z. B. Timeout) — jetzt gibt es pro Charakter einen Retry sowie einen Fallback auf den letzten bekannten Stand, statt den Charakter unsichtbar zu machen
- Timeout je Charakter wieder auf 6 Sekunden angehoben, dazu ein User-Agent-Header für die Raider.IO-Anfragen ergänzt

## 2.3.1

- Hintergrundgrafiken aller drei Themes überarbeitet: cartoonhafte Elemente (Sonnen-Icon mit Strahlen, Emoji-Zeile, Christbäume, geschmückter Kaminofen) durch abstrakte, zur jeweiligen Farbpalette passende Lichteffekte ersetzt (Glow-Flächen, Aurora-Streifen, Horizont-Verläufe)
- Admin-Passwort-Reset für andere Benutzer benötigt keine Komplexitätsregeln mehr (nur noch: nicht leer, beide Felder identisch); bei Neuanlage eines Kontos sowie bei der eigenen Passwortänderung gelten die Regeln unverändert weiter
- Versionsnummer wird ab sofort bei jeder Auslieferung mitgeführt (Datei- und Footer-Version)

## 2.3.0

- Erfolge-Bereich unter dem Kalender ergänzt: pro Spiel (WoW, Heroes of the Storm, Diablo IV, Rocket League) ein Statistik- und ein Link-Kästchen, per Pfeilen durchblätterbar
- WoW-Mythisch-Plus-Statistik läuft automatisch über die Raider.IO-API (Charakterliste konfigurierbar)
- Statistik- und Link-Kästchen (Überschrift, Inhalte) sind für die anderen drei Spiele sowie die Links aller Spiele über die Adminoberfläche einzeln bearbeitbar
- Ausführlicher Erklärtext („So funktioniert der Kalender“) aus der Hauptseite in einen eigenen „Was soll das?“-Dialog ausgelagert
- „Angemeldet bleiben“-Option beim Anmelden/Registrieren (30 Tage, gerätebezogen)
- PHP-Session-Sperre wird beim Erfolge-Abruf sofort freigegeben, damit lang laufende externe Anfragen nicht mehr andere Anfragen (z. B. Admin-Speichern) blockieren
- Ladeanzeigen im gesamten Kalender vereinheitlicht

## 2.2.0

- Spielwunsch je Spieler und Termin ergänzt
- Bereits genannte Spiele werden als gemeinsame Dropdown-Vorschläge angeboten
- Spielwünsche werden direkt in den Kalenderfeldern angezeigt
- PWA-Manifest, Service Worker und App-Symbole ergänzt
- Smartphone-Schaltfläche oben rechts startet die Installation oder zeigt gerätespezifische Hinweise
- Dynamischer Footer mit „Created by Fischje with ♥ Version 2.2.0“ ergänzt
- Bestehende Datendateien werden ohne Migration weiterverwendet

## 2.1.1

- Öffnen des Spieltag-Dialogs für normale Benutzer repariert
- Erkennung sichtbarer Sonderzeichen bei neuen Passwörtern robuster umgesetzt
- Umlaute werden korrekt als Buchstaben bewertet

## 2.1.0

- Neue Passwörter benötigen mindestens 8 Zeichen
- Mindestens ein Buchstabe, eine Zahl und ein Sonderzeichen werden serverseitig geprüft
- Passwortregeln werden bei Registrierung, Passwortänderung und Admin-Passwortreset angezeigt
- Bestehende Passwörter bleiben bis zur nächsten Änderung weiterhin gültig
- Alle angemeldeten Benutzer dürfen zusätzliche Spieltage anlegen
- Das Löschen zusätzlicher Spieltage bleibt Administratoren vorbehalten

## 2.0.0

- Benutzerregistrierung und Login ergänzt
- Persönliche Zuordnung eines Accounts zu einem Spieler
- Normale Benutzer dürfen ausschließlich den eigenen Spieler und eigene Statusangaben bearbeiten
- Vollständiger Adminbereich für Benutzer, Spieler, Termine und Status
- Adminrechte über `settings.admin_player_names` in der Datendatei
- Erster registrierter Account wird automatisch erster Administrator
- Frei wählbare Passwörter ohne Mindestlänge oder Zeichensatzvorgaben
- Sichere Passwort-Hashes, Sitzungen und CSRF-Schutz
- Admin-Passwortreset erzwingt Passwortwechsel bei der nächsten Anmeldung
- Bestehende Sitzung wird nach einem Admin-Passwortreset ungültig
- Wiederkehrende Online-Wochentage pro Benutzer
- Einzelne Termine können den Wochenstandard überschreiben
- Bestehende Version-1.5-Daten werden automatisch übernommen
- Automatische Sicherung der alten Datendatei vor der Account-Migration
- Öffentliche Kalenderansicht bleibt erhalten
- Discord-API bleibt mit `/kalender` kompatibel

## 1.5

- Automatische Grundtermine für die nächsten drei Mittwoche und Sonntage
- Zusätzliche, frei wählbare Spieltage
- Genau ein vergangener Termin wird angezeigt
- Zusätzliche Spieltage können wieder gelöscht werden
- Discord-Hinweis auf den Befehl `/kalender`
- Status: Online, später, verhindert, Urlaub und offen
