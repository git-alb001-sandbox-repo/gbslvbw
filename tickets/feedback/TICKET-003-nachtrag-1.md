# TICKET-003 – NACHTRAG 1: Befunde aus Andreas' Abnahme-Rundgang (04.12.2026)

## Befunde von Andreas (Browser-Prüfung in der VM, bindend)

### Befund A: Meldungen erscheinen doppelt
Auf der Startseite wird jede Meldung (bzw. die Liste) doppelt angezeigt.
Repo-Analyse (Vibe, 04.12.): Im Repo liegen exakt 9 Entries unter
`content/collections/meldungen/`, Frontmatter-Daten sind konsistent mit
den Datei-Präfixen, Template sortiert `date:desc`, Collection ist dated
(`sort_dir: desc`). Aus diesem Stand sollte keine Duplizierung entstehen.
Diagnose-Reihenfolge für die CLI:
1. VM-Working-Tree prüfen: `git status` + vollständiges Listing von
   `content/collections/meldungen/` - Verdacht: untracked/lokale Reste
   aus einem früheren Migrationsversuch (z. B. zusätzlich unpräfixierte
   Kopien), die im Repo nicht sichtbar sind.
2. Cache-Runde: `php artisan cache:clear && php artisan statamic:stache:clear`.
3. Falls weiterhin doppelt: Loop/Partial im Home-Template prüfen.
Erwartung danach: jede Meldung genau einmal.

### Befund B: Sortierung teilweise falsch (ältere vor jüngeren)
Gewünscht: strikt neueste oben. Nach Fix muss die Reihenfolge sein:
1. Mit Gottes Segen ... (21.06.26)
2. Koalitionsvertrag: Planung Ethikunterricht (27.02.26)
3. Online-Workshop 10.09.24: Ethik für Alle! (22.08.24)
4. Wo bleibt Ethikunterricht ... Teil 2 (07.05.24)
5. Wo bleibt Ethikunterricht ... Teil 1 (07.05.24) - bei gleichem
   Datum Altsite-Reihenfolge als Sekundärkriterium (Teil 2 vor Teil 1)
6. Online-Workshop 30.01.24: Ethik statt Reli (24.01.24)
7. Online-Workshop 19.09.23: Ethik statt Reli (07.09.23)
8. Wie geht es weiter mit der Suizid-Beihilfe? (13.07.23)
9. Ethikunterricht an Grundschulen in Baden-Württemberg (11.07.23)
Wahrscheinlich gleiche Ursache wie Befund A (Reste/Cache) - beide
gemeinsam verifizieren.

### Befund C: Kartenlayout der Meldungen (Andreas-Vorgabe)
- Der alte Titel der Meldung erscheint als ÜBERSCHRIFT, aber etwas
  kleiner als bisher, sodass er auf jeden Fall in EINE Zeile passt
  (längerste Titel beachten, gerendert auf 375 px und 1920 px prüfen).
- Direkt darunter die alte Zeile aus der Altsite-Liste (Datum +
  Kurzbeschreibung) als normaler Text.
- „Weiterlesen" rechtsbündig am Ende derselben Zeile (in derselben
  Zeile wie die Kurzbeschreibung).
- Bild links bleibt unverändert (Quadrat-Crop bzw. Dummy).
- Die Kurzbeschreibungen existieren bisher nirgends im Content -
  Quelle: `alt-site/linklists/001LinksHomepage.php` (articledesc-Zeilen):
  * Koalitionsvertrag: Planung Ethikunterricht - 27.02.26 - Seit 2011
    „in Planung": Ethikunterricht an Grundschulen
  * Mit Gottes Segen ... - 21.06.26 - Konstituierende Sitzung des
    Landtags mit ökumenischem Gottesdienst
  * Online-Workshop am Dienstag 10.09.24: Ethik für Alle! - 22.08.24 -
    Ethik für alle - vom Ersatzfach zum Favoriten!
  * Wo bleibt Ethikunterricht in den Grundschulen? - Teil 2 - 07.05.24 -
    Die Antwort des Kultusministeriums Baden-Württemberg
  * Wo bleibt Ethikunterricht in den Grundschulen? - Teil 1 - 07.05.24 -
    Die weltanschauliche Schieflage der Landesregierung Baden-Württemberg
  * Online-Workshop am Dienstag 30.01.24: Ethik statt Reli - 24.01.24 -
    Wie man vom Religionsunterricht in den Ethikunterricht wechselt
  * Online-Workshop am Dienstag 19.09.23: Ethik statt Reli - 07.09.23 -
    Wie man vom Religionsunterricht in den Ethikunterricht wechselt
  * Wie geht es weiter mit der Suizid-Beihilfe? - 13.07.23 - Eine
    persönliche Meinung von Michael Rux: Besser kein Gesetz als ein
    schlechtes
  * Ethikunterricht an Grundschulen in Baden-Württemberg - 11.07.23 -
    Der GBS-Landesverband Baden-Württemberg fordert bekenntnisfreie
    Schulen und Ethikunterricht für alle
- Umsetzung: pro Meldung ein einzeiliges Textfeld `beschreibung`
  (Kurzbeschreibung, optional, im CP pflegbar) und die 9 Texte aus der
  Altsite-Liste migrieren. Damit wird das Einfachheitsprinzip bewusst um
  dieses eine Anzeigefeld erweitert (kurz im Vermerk vermerken; falls
  Andreas das anders gelöst haben will, Rückfrage).

### Befund D: Menüpunkt „Startseite" entfernen
Der Menüpunkt START/Startseite soll aus der Hauptnavigation ENTFERNEN
werden (das Logo verlinkt bereits auf die Startseite). Nav-Baum
(`content/trees/navigation/main.yaml`) entsprechend bereinigen.

## Weiterhin offen (Verifikations-Befunde, vom 04.12.2026)

- V1: PDF-Links zeigen auf `/rsc/` (Sterbehilfe, Ethikunterricht,
  Meldung „Ethikunterricht an Grundschulen"), Assets liegen in
  `/assets/` → Pfade auf `/assets/` umbiegen.
- V2: Meldung „Koalitionsvertrag": Quelle-2-Link zeigt auf die alte
  Domain (http://gbs-landesverband-bw.de/rsc/..., Pfad als Linktext)
  → auf lokales Asset `/assets/gbs LV BW Ethikunterricht4.pdf` umbiegen,
  Linktext sinnvoll setzen.
- V3: gbsbod-Rest löschen:
  `resources/blueprints/collections/news/news.yaml` (orphaned).
- V4: Ticket-Vermerk ausfüllen (Entscheidungen der CLI dokumentieren).

## Abnahme des Nachtrags

- Jede Meldung genau einmal, Reihenfolge gemäß Befund B.
- Karte: einzeiliger Titel (kleiner), darunter Datum + Kurzbeschreibung,
  „Weiterlesen" rechtsbündig in derselben Zeile; Bild links.
- Kein „Startseite"-Menüpunkt mehr.
- V1-V4 erledigt; gerenderte Verifikation mit Screenshots (375 px +
  1920 px) inkl. einer Meldung mit langem Titel.
- Statuswechsel doing→done weiterhin NUR nach manueller Abnahme durch
  Andreas.
