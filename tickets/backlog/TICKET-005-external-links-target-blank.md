# TICKET-005 – Externe Links in Markdown-Inhalten: target="_blank"

Status: backlog
Priorität: niedrig (kein akuter Anlass, später durchführen)
Datum: 08.12.2026
Quelle: Andreas-Auftrag 08.12.2026

## Aufgabe

Externe Links in Markdown-Inhalten (insbesondere Meldungen) sollen sich in
einem neuen Tab öffnen (target="_blank" mit rel="noopener noreferrer").
Interne Links (gbs-landesverband-bw.de inkl. www/Subdomains) und
mailto:-Links bleiben unverändert.

KEINE Inhaltsänderung: Die Meldungen, Home und Impressum werden NICHT
angefasst. Die Lösung läuft im Markdown-Parser (league/commonmark
ExternalLinkExtension, in Statamic 6 enthalten) und wirkt renderseitig
auf ALLE Markdown-Felder automatisch, inkl. CP-Vorschau.

Bewusster Geltungsbereich (Andreas-Entscheid): SITE-WEIT, d. h. alle
Markdown-Felder (Meldungen, Startseite, Impressum). NAV-/Template-Links
(z. B. Kirchenaustritt extern in main.yaml/Nav-Template) sind kein
Markdown und NICHT erfasst – falls dort ebenfalls target="_blank"
gewünscht ist, separater kleiner Template-Fix (nicht Teil dieses Tickets,
Andreas-Entscheid).

Umsetzung 1:1 wie gbsbod TICKET-035 (Schwesterprojekt), domain-spezifisch
nur internal_hosts.

Referenzen:
- https://statamic.dev/frontend/markdown (Config unter config/statamic/markdown.php)
- https://commonmark.thephpleague.com/2.x/extensions/external-links/

## Schritte

1. Sanity-Check: Extension-Klasse auflösbar
   (League\CommonMark\Extension\ExternalLink\ExternalLinkExtension).

2. Prüfen, ob config/statamic/markdown.php existiert (ggf. minimal
   anlegen). Ergänzen (nur die Overrides):

       'configs' => [
           'default' => [
               'external_link' => [
                   'internal_hosts' => ['/(^|\.)gbs-landesverband-bw\.de$/'],
                   'open_in_new_window' => true,
                   'nofollow' => '',
                   'noopener' => 'external',
                   'noreferrer' => 'external',
               ],
           ],
       ],

3. app/Providers/AppServiceProvider.php, boot():

       use League\CommonMark\Extension\ExternalLink\ExternalLinkExtension;
       use Statamic\Facades\Markdown;

       Markdown::addExtension(fn () => new ExternalLinkExtension);

4. VM-Verifikation GERENDERT (nicht nur Quellcode), Protokoll nach docs/:
   - Meldung mit externem Link (z. B. giordano-bruno-stiftung.de oder
     youtu.be): <a ... target="_blank" rel="noopener noreferrer">
   - Interner Link (relativer Pfad und Domain-Variante): OHNE target
   - mailto:-Link (Regionalgruppe Ulm): unverändert
   - CP-Vorschau einer Meldung: externer Link öffnet neuen Tab

5. Commit + Push (max.-30-Min-Regel). Statuswechsel doing→done erst nach
   Andreas-Abnahme.

## Deploy (später, separat)

Code-only, 2 Dateien (kein Vite-Build, kein Content-Deploy, kein
Such-Reindex):
Upload nach /gbs-bw-27/statamic-site → pro-Datei-Gegenprüfung auf dem
Server → volle Cache-Runde (cache:clear + statamic:stache:clear +
view:clear, alle mit APP_RUNNING_IN_CONSOLE=true php8.3-Präfix) →
Smoke-Check: gerenderte Meldung mit externem Link zeigt target="_blank"
(seite läuft weiter unter http://, das ist für dieses Ticket irrelevant).

## Akzeptanzkriterien

- [ ] Externe Links in Markdown-Inhalten rendern mit target="_blank"
      rel="noopener noreferrer"
- [ ] Interne Links (gbs-landesverband-bw.de inkl. www/Subdomains) ohne
      target
- [ ] mailto:-Links unverändert
- [ ] Keine .md-Datei geändert (git diff: nur die Code-Dateien)
- [ ] CP-Vorschau zeigt das Verhalten
- [ ] Gerenderte Verifikation dokumentiert (docs/)

## Vermerk (CLI, ausfüllen)

- Entscheidungen/Abweichungen hier dokumentieren.
