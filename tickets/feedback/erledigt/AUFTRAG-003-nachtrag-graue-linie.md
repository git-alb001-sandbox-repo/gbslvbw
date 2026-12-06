# AUFTRAG-003 Nachtrag: Graue Linie – Ursache gefunden, Fix

## Ursache (Vibe-Analyse, gbsbod-Abgleich)
Die graue Querlinie ist `.news-card-more::after` in site.css:
2 px hoch, #808080, position:absolute, left:0; right:0; bottom:-10px.
Im gbsbod-Original trägt `.news-card-more` `position: relative` – in der
gbslvbw-Kopie fehlt das. Ohne positionierten Anker verankert das ::after
am Initial Containing Block: eine Vollseiten-Linie ca. eine Fensterhöhe
unter dem Seitenanfang, unabhängig vom Inhalt (deshalb im Denkfabrik-Bild),
alle 9 Karten-Kopien exakt übereinander. Kein eigener DOM-Knoten → in
DevTools nicht als Element sichtbar.

## Fix
site.css, Regel `.news-card-more` um `position: relative;` ergänzen
(wie gbsbod). Damit wird die Linie zur kurzen grauen Unterstreichung
10 px unter jedem „Weiterlesen".
Falls die Unterlinie gar nicht gewünscht ist: stattdessen die komplette
Regel `.news-card-more::after` löschen. Standard = gbsbod-Optik behalten.

## Akzeptanz
- Keine graue Linie quer über die Seite mehr (Desktop + mobil prüfen).
- Pro Kommentar-Karte höchstens die kurze Unterlinie unter „Weiterlesen".
