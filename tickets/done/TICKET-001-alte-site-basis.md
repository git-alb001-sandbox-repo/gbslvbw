# TICKET-001: Alte Site als Basis ins Repo übernehmen

## Aufgabe
Die komplette alte gbs-bw.de-Site von Andreas' lokalem Rechner ins Repo
übernehmen. Die alte Site ist von Hand gestrickt: nur HTML, CSS und PHP,
keine Datenbank. Sie dient als Referenz-Basis für die spätere Migration
ins Statamic-Format und als Historie.

## Schritte
1. Übertragungsweg klären (Andreas): ZIP-Upload an Vibe oder eigene
   Übergabe an die CLI; alternativ direkter Upload in den VM-Baum
   (geteilter Ordner).
2. Dateien unter `alt-site/` ablegen – Struktur 1:1, nichts umbauen,
   nichts aufräumen.
3. Commit (Message: "TICKET-001: Alte Site als Basis übernommen"),
   pushen.
4. Vollständigkeit prüfen: Dateianzahl und grobe Struktur gegen
   Andreas' lokale Übersicht abgleichen, Ergebnis im Ticket-Vermerk
   festhalten.

## Akzeptanzkriterien
- Die komplette alte Site liegt unter `alt-site/` im Repo (inkl.
  Bilder und aller PHP/CSS-Dateien).
- Struktur unverändert (1:1, keine Umgestaltung).
- Vollständigkeit im Ticket dokumentiert.
- Statuswechsel doing→done NUR nach manueller Prüfung durch Andreas.

## Vermerk (Bearbeitung)
- Quelle: `LV-Website.zip` aus dem geteilten Ordner sf_hostmount
  (gbslvbw-startstruktur.zip enthielt nur die Repo-Startstruktur, nicht die Site).
- Ablage: Inhalt von `LV-Website/` 1:1 unter `alt-site/` (Wurzelordner der
  Site direkt unter alt-site, keine Umbenennung, nichts umgebaut).
- Vollständigkeit: 80 Dateien im ZIP (87 Einträge inkl. 7 Verzeichnisse)
  == 80 Dateien unter `alt-site/`; Datei-Liste per diff abgeglichen, identisch.
  Inhalt: 25 PHP, 22 PNG, 12 JPG, 8 TTF, 6 WOFF, 4 PDF, 2 JPEG, 1 CSS;
  Ordner: articles, fonts, functions, includes, linklists, rsc.
- Status: doing (Abnahme durch Andreas steht noch aus).
