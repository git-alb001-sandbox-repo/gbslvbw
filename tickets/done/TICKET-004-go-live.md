# TICKET-004 – Go-Live gbs-landesverband-bw.de (ohne HTTPS)

## Kontext und Entscheidungen

- Andreas-Entscheid 07.12.2026: Auf das SSL-Zertifikat wird VORERST
  verzichtet (IONOS-Kontingent erschöpft, Bezahl-Zertifikat abgelehnt).
  TICKET-002 (HTTPS) bleibt auf Eis im Backlog.
- Go-Live der neuen Statamic-Site unter **http://gbs-landesverband-bw.de**.
- Basis: DEPLOY-CHECKLISTE aus gbsbod (TICKET-022/028, erprobt), angepasst:
  kein Kalender, keine Termine, kein SSL-Schritt, gbslvbw-Seitenliste.

## Vorbedingung (CLI, VOR dem Paket-Schnüren)

- **Offenen Befund aus dem Logo-Austausch schließen:** Der Global-Wert
  `header_footer:logo` ist nur VM-lokal gesetzt, nicht committet.
  Logo-Referenz in die versionierte Global-Datei committen (Wert in
  `content/globals/default/header_footer.yaml`; die Set-Definition
  `content/globals/header_footer.yaml` bleibt title-only) – sonst FEHLT
  die Logo-Referenz im Release und auf der Live-Site. Nach dem Commit
  im VM-Baum gegenprüfen.

## Phase 0 – Release-Paket (CLI)

- Frischer Vite-Build (`npm run build`),
  `composer install --no-dev --optimize-autoloader`.
- Produktive `.env`: APP_ENV=production, APP_DEBUG=false,
  **APP_URL=http://gbs-landesverband-bw.de** (HTTP, NICHT https),
  APP_KEY aus der VM-.env übernehmen.
- Paket: komplettes `statamic-site/` als tar.gz + SHA256-Datei; OHNE
  node_modules, .git, dev-.env, Logs, Tests.
- Gegenprobe: Archiv in frischem Verzeichnis entpackt starten – alle
  Seitentypen müssen 200 liefern: Startseite, Meldungs-Detail,
  Ethikunterricht, Regionalgruppen, Impressum, Assets (Logo-SVG,
  Meldungsbilder, PDFs unter /assets/).
- Paket NICHT ins Repo committen; Übergabe an Andreas über den
  geteilten Ordner (sf_hostmount).

## Phase 1 – IONOS-Setup + Inbetriebnahme (Andreas)

1. PHP: artisan NUR als `php8.3` aufrufen (Shell-`php` ist das
   CGI-Fossil); Webserver-PHP unkritisch (vendor ist 8.3-Build).
2. Laborsubdomain **neu.gbs-landesverband-bw.de** anlegen (Domain-
   Verwaltung, gleicher Vertrag), OHNE SSL (HTTP genügt ohne Zertifikat).
   Alternativ Laborphase überspringen und Phase 3 direkt mit Phase 1
   zusammenlegen – empfohlen bleibt der Laborumweg (IONOS-Fallstricke).
3. Zielverzeichnis: **/gbs-bw-27/statamic-site** (analog gbs-bodensee-27;
   die alte LV-Site bleibt unangetastet in /gbs-bw als Rollback).
   DocRoot der Subdomain auf `…/statamic-site/public` setzen
   (das public/ INNERHALB des Pakets, nicht das Paketverzeichnis selbst).
4. Upload per FileZilla/SFTP, SHA256-Gegenprüfung, entpacken, dann
   PRO-DATEI-Gegenprüfung auf dem Server VOR jedem Cache-Leeren
   (FileZilla-Teilupload-Falle aus gbsbod).
5. Inbetriebnahme per SSH (alle Befehle mit env-Präfix):
   ```
   cd <ziel>/statamic-site
   touch database/database.sqlite
   APP_RUNNING_IN_CONSOLE=true php8.3 artisan migrate --force
   php8.3 artisan storage\:link
   APP_RUNNING_IN_CONSOLE=true php8.3 artisan config\:clear
   APP_RUNNING_IN_CONSOLE=true php8.3 artisan cache\:clear
   APP_RUNNING_IN_CONSOLE=true php8.3 artisan statamic\:stache\:clear
   APP_RUNNING_IN_CONSOLE=true php8.3 artisan view\:clear
   chmod -R ug+rwX storage bootstrap/cache
   ```
6. `public/.htaccess`: `Options +SymLinksIfOwnerMatch` +
   `RewriteBase /` prüfen/ergänzen (IONOS-Rewrite-Falle, sonst 500 auf
   allen Rewrite-Requests; Diagnose per /index.php/<seite>-Isolationstest).
7. PHP-Errorlog per eigener php.ini im DocRoot aktivieren (IONOS liefert
   kein Server-Errorlog).
8. BasicAuth optional – Hinweis: über HTTP nur Klartext-Schutz; bei
   kurzer Laborphase verzichtbar (Andreas entscheidet).

## Phase 2 – Abnahme auf der Labor-URL (Andreas)

Browser-Rundgang Desktop + mobil 375 px, gbslvbw-Seitenliste:

- [ ] Startseite: Denkfabrik → Landesverband → Meldungen (9, neueste
      oben, Bild links auf Karte) → Regionalgruppen-Block; keine graue
      Querlinie; Logo (SVG) korrekt; Card-Titel einzeilig
- [ ] Meldungs-Detail `/meldung/<slug>`: ohne Titel-H1 und Datumzeile;
      PDF-Links (nach /assets/-Fix) erreichbar
- [ ] Nav: Sterbehilfe → Meldung 2023-07-13; Ethikunterricht-Seite
      (Workshop-Block + PDF-Hinweise am Seitenanfang);
      Regionalgruppen-Seite (6 Links, Ulm als mailto); Impressum;
      Kirchenaustritt extern (↗ + visually-hidden)
- [ ] Mailadressen-Bilder (info@, anmlv@, derautor) laden
- [ ] Mobile: Menü, Karten, Abstände
- [ ] cURL-Runde: alle Seiten 200, Titel gegen Erwartung vergleichen;
      bei Struktur-Anomalien ZUERST content/trees/ ansehen

## Phase 3 – Schaltung (Andreas)

1. DocRoot der Hauptdomain von /gbs-bw (alte Site) auf
   **/gbs-bw-27/statamic-site/public** umstellen
   (Rollback in Minuten = DocRoot zurück auf /gbs-bw).
2. `.env`: APP_URL auf `http://gbs-landesverband-bw.de` stellen.
3. Volle Cache-Runde wie Phase 1 (mit env-Präfix).
4. cURL-Prüfrunde auf der Live-Domain: alle Seiten 200,
   Startseiten-Reihenfolge, Nav-Ziele, kein 404; Browser Desktop + mobil.
5. Alte Site bleibt unangetastet in /gbs-bw (Rollback).
6. Optional: Redirect-Map alte Altsite-URLs (index.php etc.) – kann
   entfallen (Andreas entscheidet; bei gbsbod ebenfalls verschoben).

## Phase 4 – Nach der Schaltung

- Erst-Backup: komplettes Live-Archiv per SSH (tar.gz inkl. content/,
  .env, users/, public/assets, vendor) + SHA256-Vergleich, Ablage auf
  dem NAS, Archiv vom Server löschen (Routine wie gbsbod).
- Falls gbslvbw eine Suche hat: Reindex per env-Präfix + Cron-Thema
  (CGI-Falle) klären; ohne Suche entfällt das.
- HTTPS später NUR über TICKET-002-Nachtrag, mit den dort gesammelten
  Themen: Redirect muss den DocRoot-Wechsel überleben, APP_URL auf
  https, cURL-Nachprüfung des Redirects, www-Variante mit abdecken.

## Akzeptanzkriterien

- Logo-Global-Wert committet (Befund aus dem Logo-Austausch geschlossen)
- Release-Paket entpackt-lauffähig, SHA256 dokumentiert
- Labor-URL: alle Smoke-Checks grün (Seiten, Assets, Mobile)
- Live-Schaltung: DocRoot umgestellt, cURL-Runde grün, alte Site als
  Rollback vorhanden
- Erst-Backup erstellt und außerhalb des Servers abgelegt
- Bewusst KEIN HTTPS-Anteil in diesem Ticket (Andreas-Entscheid 07.12.2026)

## Vermerk Agent (Phase 0 – CLI, erledigt)

- **Vorbedingung Logo:** `logo: gbs-lvbw_logo_neg_rgb.svg` ist in
  `content/globals/default/header_footer.yaml` committed (seit 893ccef);
  SVG liegt in `public/assets/`. Befund geschlossen.
- **Vite-Build:** `npm run build` erfolgreich (3 Module, Manifest +
  gehashte Assets in `public/build/`).
- **Composer:** `composer install --no-dev --optimize-autoloader` ohne Fehler.
- **Produktive .env:** APP_ENV=production, APP_DEBUG=false,
  APP_URL=http://gbs-landesverband-bw.de, APP_KEY aus VM-.env übernommen.
- **Paket:** `/media/sf_hostmount/gbslvbw-release.tar.gz` (34 MB) +
  `gbslvbw-release.tar.gz.sha256`
  (SHA256: 9c525732c58dc65d3f9212fbe5fa5ad960b328ab34411d015b38bf39ce956282).
  Ohne node_modules, .git, dev-.env, Logs, Tests. Nicht im Repo.
- **Gegenprobe:** Archiv in frischem Verzeichnis entpackt, `artisan serve`
  auf Port 8899 – alle Seitentypen 200: Startseite, alle 9 Meldungs-Details,
  Ethikunterricht, Regionalgruppen, Impressum, Logo-SVG, Meldungsbilder,
  PDFs, Mailadressen-Bilder (anmlv_0, derautor_0, derlv_0), manifest.json.
  Dev-.env danach wiederhergestellt, Gegenprobe-Verzeichnis entfernt.

## Vermerk (Durchführung, 07.12.2026)

- **Durchgeführt von Andreas, Schritt-für-Schritt mit Vibe geführt
  (je ein Schritt pro Nachricht); Abnahme Andreas 07.12.2026.**
- Ablauf: Subdomain neu.gbs-landesverband-bw.de angelegt (kurzzeitig im
  Kundencenter nicht erstellbar, dann verfügbar), DocRoot auf
  gbs-bw-27/statamic-site/public. Inbetriebnahme gem. Phase 1:
  migrate --force, storage:link, config/cache/stache/view-Clears (alle
  mit APP_RUNNING_IN_CONSOLE=true-Präfix, php8.3), Schreibrechte auf
  storage + bootstrap/cache. .htaccess-Prüfung grün
  (SymLinksIfOwnerMatch + RewriteBase /). Labor-cURL-Runde grün
  (200er auf allen Seiten, 404 auf Phantom-URL).
- **Befund 1 (Labor-Abnahme, gelöst):** Logo-SVG fehlte auf der Seite.
  Ursache: Dateirechte aus dem tar (-rwx------) → Webserver erhielt 403.
  Fix: chmod 644 auf public/assets/gbs-lvbw_logo_neg_rgb.svg, danach
  200. Berechtigungs-Scan über public/ (`find -type f ! -perm -o=r`)
  leer, keine weiteren Dateien betroffen.
  Lehre: Nach dem Entpacken eines Deploy-tar.gz Dateirechte prüfen;
  find-Scan in die Deploy-Checkliste aufnehmen.
- Schaltung 07.12.: DocRoot der Hauptdomain von /gbs-bw auf
  gbs-bw-27/statamic-site/public umgestellt, .env APP_URL zurück auf
  http://gbs-landesverband-bw.de, volle Cache-Runde. cURL-Endkontrolle:
  alle Seiten 200, 404-Phantom korrekt, Logo 200. Browser-Endkontrolle
  Desktop + mobil grün.
- Nach der Schaltung: Erst-Backup gbs-lvbw-backup-2026-12-07.tar.gz
  (35 MB, SHA256 01bb73e0…f6048), Checksummen-Vergleich lokal, Ablage
  auf dem NAS, Archiv vom Server gelöscht (Reste-Regel).
- Rollback bleibt verfügbar: alte Site unangetastet in /gbs-bw
  (DocRoot zurückdrehen genügt).
- Bewusst offen (Andreas-Entscheid 07.12.2026): HTTPS (TICKET-002,
  Backlog) und optional Redirect-Map alte Altsite-URLs.
