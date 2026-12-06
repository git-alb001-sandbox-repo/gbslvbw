# AUFTRAG-003: Startseite & Navigation – Befunde Andreas (06.12.2026)

## 1. Graue Linie im Denkfabrik-Bereich entfernen
Auf der Startseite zieht im Bereich des ersten seitenbreiten Bildes
(leitkultur.jpg) eine graue Linie quer über die Seite (wohl ein
Bereichstrenner). Element per DevTools identifizieren und entfernen.
Hinweis: Im Markdown steht kein <hr>, in site.css kein passender Border –
Ursache lokal ermitteln (z. B. Überlauf/Rand der section--gray darunter
oder Bild-Block).
Akzeptanz: Keine graue Querlinie mehr im Denkfabrik-Abschnitt.

## 2. Mailadressen-Bilder in Site-Font neu rendern
Landesverband-Abschnitt: zwei Mailadressen (info@…, anmeldung@…) als Bilder
– Bilder bleiben (Spam-Schutz), aber im Site-Font neu rendern, Rezept wie
derautor_0.png: Bitter Medium 500, 22px (--size-body), line-height 1.7,
Farbe #707070 (--color-text-base), transparenter Hintergrund.
Gleiche Dateinamen beibehalten (derlv_0.png, anmlv_0.png) → home.md
unverändert. Adressen exakt aus den bisherigen Bildern übernehmen
(alt-site/rsc/derlv_0.png bzw. anmlv_0.png).
Danach cache:clear + stache:clear (Asset-Container-Liste im Laravel-Cache).
Akzeptanz: Adressen erscheinen nicht mehr als Fremd-Font im Umfeld.

## 3. Titel umbenennen
home.antlers.html: `<h2 class="section-heading">Aktuelle Meldungen</h2>`
→ „Kommentare (neueste oben)".

## 4. Meldungs-/Kommentar-Titel eine Stufe größer
.news-card-title: Desktop 20px → 25px (= var(--size-card-title)),
line-height anpassen (~32px); mobil (≤640px) 15px → 18px.
Einzeiligkeit bleibt Pflicht (nowrap/ellipsis): alle 9 Titel auf
Abschneiden prüfen.

## 5. Nav „Sterbehilfe" direkt auf die Meldung verlinken
/sterbehilfe ist 1:1-Duplikat der Meldung 2023-07-13 („Wie geht es weiter
mit der Suizid-Beihilfe?", Michael Rux).
- content/navigation/main.yaml: ersten Tree-Eintrag (entry-UUID
  12b1c008-…) ersetzen durch title/url-Eintrag (Muster wie Kirchenaustritt,
  intern): title: Sterbehilfe,
  url: /meldung/wie-geht-es-weiter-mit-der-suizid-beihilfe
- sterbehilfe.md löschen (Site noch nicht live, keine externen Links);
  content/trees (pages) mitprüfen und Tree-Referenz auf die UUID
  entfernen; grep auf /sterbehilfe in Templates/Content.
Akzeptanz: Menüpunkt führt direkt auf die Meldung; keine Tree-Leichen.

## 6. Ethikunterricht-Seite: Duplikat durch Link ersetzen
Auf der Seite ist der Bereich ab „# Ethikunterricht an Grundschulen in
Baden-Württemberg" bis zum Ende (inkl. Anlagen & Quellen) 1:1-Duplikat der
Meldung 2023-07-11 von Werner Koch. Bereich ersatzlos streichen, durch
kurzen Verweis ersetzen, z. B.:
**Ethikunterricht an Grundschulen in Baden-Württemberg** – dazu der
Kommentar von Werner Koch: [Ethikunterricht an Grundschulen in
Baden-Württemberg](/meldung/ethikunterricht-an-grundschulen)
Seiten-Anfang (Ethik für Alle, Abmeldung RU, Ethik oder Reli) bleibt
unverändert.

## Abwicklung
Nach allen Punkten: volle Cache-Runde (cache:clear + stache:clear +
view:clear) und Browser-Rundgang; Teilergebnisse committen.
