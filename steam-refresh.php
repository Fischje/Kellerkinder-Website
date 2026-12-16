<?php
declare(strict_types=1);

// Hintergrundarbeiten der Website, nur auf der Kommandozeile, z. B. stündlich per Cron:
//
//   0 * * * * php /srv/kellerkinder-website/steam-refresh.php --force >> /var/log/kellerkinder/steam-refresh.log 2>&1
//
// Die Ausgabe immer in eine Logdatei umleiten: sonst verschickt Cron sie jede Stunde als Mail an den
// Benutzer (www-data), und die Mail geht über msmtp an eine ungültige Adresse. Logordner einmal anlegen:
//   mkdir -p /var/log/kellerkinder && chown www-data:www-data /var/log/kellerkinder
//
// 1. Steam-Erfolge für das Widget „Steam-Erfolge“ holen (Zwischenspeicher in data/cache).
// 2. Symbole der Spiele aus der Spiele-Seite und der Gameserver suchen und nach data/media laden.
// 3. Discord-Profilbilder der Spieler nach data/media laden und einmal pro Woche prüfen.
//
// Ohne --force wird nur gearbeitet, wenn nötig (veraltet bzw. Symbole fehlen).
// --force      Steam-Erfolge in jedem Fall neu holen und erfolglose Spiele-Symbole erneut suchen
// --icons-only nur Spiele-Symbole und Profilbilder bearbeiten (so startet die Website es bei Bedarf selbst)
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

define('BLOG_FEED_ONLY', true);
require __DIR__ . '/api.php';

$store = readStore();
$force = in_array('--force', $argv, true);
$iconsOnly = in_array('--icons-only', $argv, true);

// ---- 1. Steam-Erfolge
if (!$iconsOnly) {
    if (!steamApiConfigured()) {
        echo "Steam-Erfolge: STEAM_API_KEY fehlt in config.php, übersprungen.\n";
    } else {
        $members = steamMembers($store);
        $cached = steamAchievementsCached($members);
        if ($members === []) {
            echo "Steam-Erfolge: noch kein Steam-Name hinterlegt.\n";
        } elseif (!$force && $cached !== null && $cached['fresh']) {
            echo "Steam-Erfolge: Zwischenspeicher ist aktuell.\n";
        } else {
            $start = microtime(true);
            if (!steamRefreshNow($store)) {
                echo "Steam-Erfolge: Es läuft bereits eine Aktualisierung.\n";
            } else {
                $result = steamAchievementsCached($members)['data'] ?? ['entries' => [], 'missing' => []];
                printf(
                    "Steam-Erfolge: %d Spieler abgefragt, %d Erfolge, %d ohne Erfolge, %.1f s.\n",
                    count($members),
                    count($result['entries']),
                    count($result['missing'] ?? []),
                    microtime(true) - $start
                );
            }
        }
    }
}

// ---- 2./3. Spiele-Symbole und Profilbilder (alle jemals gespielten Spiele bzw. Spieler, ohne ausgeblendete)
$stats = defined('BOT_STATS_URL') && BOT_STATS_URL !== '' ? botStatsData(0, statsExcludedIds($store)) : null;
$names = is_array($stats['games'] ?? null) ? array_column($stats['games'], 'name') : [];
// Auch die Spiele der Gameserver (Seite „Server“) brauchen ein Logo.
foreach ($store['gameservers'] as $gameserver) {
    $names[] = $gameserver['game'];
}
if ($names === []) {
    echo "Spiele-Symbole: noch keine Spiele (Statistik oder Gameserver).\n";
    exit(0);
}
$before = count(array_filter(array_map(static fn(string $n): ?string => gameIconUrl(gameIconIndex()[gameIconKey($n)] ?? null), $names)));
$avatars = [];
foreach (is_array($stats['details']['players'] ?? null) ? $stats['details']['players'] : [] as $person) {
    if (validDiscordAvatarUrl($person['avatar'] ?? null) !== null) {
        $avatars[(string) ($person['id'] ?? '')] = $person['avatar'];
    }
}
$avatarsBefore = count(array_filter(array_map(static fn($id): ?string => discordAvatarLocal((string) $id, discordAvatarIndex()), array_keys($avatars))));
if (!gameIconsSyncLocked($names, 60, $force, $avatars)) {
    echo "Spiele-Symbole: Es läuft bereits eine Suche.\n";
    exit(0);
}
$after = count(array_filter(array_map(static fn(string $n): ?string => gameIconUrl(gameIconIndex()[gameIconKey($n)] ?? null), $names)));
printf("Spiele-Symbole: %d von %d Spielen haben ein Symbol (%+d neu).\n", $after, count($names), $after - $before);
$avatarsAfter = count(array_filter(array_map(static fn($id): ?string => discordAvatarLocal((string) $id, discordAvatarIndex()), array_keys($avatars))));
printf("Profilbilder: %d von %d Spielern haben ein Profilbild (%+d neu).\n", $avatarsAfter, count($avatars), $avatarsAfter - $avatarsBefore);
