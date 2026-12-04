# TICKET-003: Statamic-Skeleton übernehmen, LV-BW-Grundstruktur aufbauen, Altsite-Inhalte migrieren

## Aufgabe

Das ausgereifte Statamic-Skeleton aus dem Schwesterprojekt gbsbod
(VM: `~/ki-projekte/gbsbod/statamic-site`) als Basis übernehmen, für
gbslvbw bewusst ABSPECKEN, die Seitenstruktur und das Startseiten-Layout
gemäß den Andreas-Vorgaben vom 04.12.2026 (bindend, siehe unten) aufbauen
und die Inhalte der Altsite (`alt-site/` im Repo) 1:1 als Startbestand
migrieren.

## Vorgaben von Andreas (04.12.2026, bindend)

1. **Meldungen auf der Startseite:** Es wird auch künftig deutlich weniger
   Meldungen geben als bei gbsbod. KEINE eigene Meldungen-Seite wie bei
   gbsbod (`/aktuelles` mit Pagination): ALLE Meldungen werden direkt auf
   der Startseite untereinander gelistet, neueste oben (wie bisher auf der
   Altsite).
2. **Meldungs-Bild:** Aus dem Inhalt jeder Meldung soll ein Bild extrahiert
   werden, das LINKS neben dem Meldungstext in der Karte eingeblendet wird.
   Quadratisch, sinnvoll beschneiden (Crop, nicht verzerren). Gibt es kein
   sinnvolles Bild im Inhalt: festes Dummy-Bild. Wichtig: KEIN separates
   Bild-Datenfeld, die Bildauswahl erfolgt aus dem einen Inhaltsfeld
   (Einfachheitsprinzip, siehe Vorgabe 6).
3. **Seitenstruktur (Navigation):** Startseite, Sterbehilfe, Ethikunterricht
   (beides eigene Seiten) sowie Kirchenaustritt - letzteres bleibt
   ausschließlich ein EXTERNER Link (https://www.kirchenaustritt.de/).
   Impressum unten wie bei gbsbod (Impressum-Inhalte im gbsbod-Muster als
   EIN Markdown-Feld, im Footer verlinkt).
4. **Regionalgruppen:** Der komplette Bereich der bisherigen Rechts-Spalte
   der Startseite („Zu den Regionalgruppen" mit den 6 Links, „Ethik für
   Alle"-Workshop-Block mit Video-Screenshot, „Abmeldung vom
   Religionsunterricht"-PDF, „Ethik oder Religionsunterricht"-PDF) soll
   auf der neuen Startseite UNTERHALB der Meldungen erscheinen - die ganze
   Spalte als Block, nicht nur die Regionalgruppen-Links.
5. **Startseiten-Reihenfolge (neu):**
   1. Abschnitt „Denkfabrik für Humanismus und Aufklärung" - bleibt,
      inkl. des seitenbreiten Bilds (Altsite: `rsc/leitkultur.jpg`).
   2. Abschnitt „Landesverband Baden-Württemberg" - bleibt.
   3. Meldungs-Liste (alle Meldungen, neueste oben, Bild links bzw. Dummy).
   4. Regionalgruppen-Block (siehe Vorgabe 4).
6. **Einfachheitsprinzip (wie gbsbod, TICKET-032/033/034):** Jeder Inhalt
   ist EIN Feld, das Andreas selbst mit Markup formatiert. KEINE einzelnen
   Datenfelder. Ausnahmen nur, wo technisch nötig (Meldungen brauchen
   `title` und `date` für Sortierung/Datumsanzeige; `content` ist das
   einzige Inhaltsfeld - KEIN Teaser-Feld, kein card_title-Feld, kein
   Bild-Feld).

## Schritte

1. **Skeleton kopieren + sofort committen** (Zwischenstand sichern), dann
   abspecken. Raus aus dem gbsbod-Stand: Kalender-Integration komplett
   (Service, Teaser-Partial, `/termine`, „Nächster Treff"-Global),
   Aktuelles-Seite mit Pagination, Verbindungen-Collection, Über-uns-,
   Kontakt-Struktur, Slider-Karussell, Newsletter/Mitglied-werden/
   PayPal-Blöcke, alle gbsbod-/hbbk-/Bodensee-Texte und -Assets.
   DRIN bleiben: Header-/Footer-Design, Impressum-Muster (EIN Feld),
   Vite-Build, Basis-Layout/CSS, Deploy-Checklisten-Struktur.
   Vorschlag: Suchfunktion NICHT übernehmen (Site ist klein); falls
   Zweifel: kurze Rückfrage im Ticket-Vermerk statt Eigenentscheidung.
2. **Navigation aufbauen:** Startseite, Sterbehilfe, Ethikunterricht,
   Kirchenaustritt (externer Link, extern kennzeichnen) + Impressum im
   Footer (Link auf Impressum-Seite, Copyright-Zeile wie gbsbod).
3. **Collections anlegen:** `meldungen` (Felder: title, date, content) -
   Sortierung neueste zuerst; `pages` für Sterbehilfe, Ethikunterricht,
   Impressum. Startseiten-Abschnitte (Denkfabrik, Landesverband,
   Regionalgruppen-Block) als EIN Markdown-Feld je Abschnitt im
   Home-Entry (CP-editierbar, gbsbod-TICKET-030-Muster, auf die
   tatsächlich vorhandenen Inhalte reduziert).
4. **Startseiten-Template** komponieren (gbsbod-Architekturmuster:
   Eintrag + Template-Komposition, CP zeigt nur die Inhalte):
   Denkfabrik → Landesverband → Meldungsliste → Regionalgruppen-Block.
5. **Meldungs-Karte (Partial):** erstes Bild aus dem gerenderten Content
   extrahieren (Partial/Tag, kein Datenfeld), über Glide quadratisch
   croppen (fit=crop, gleiche Breite/Höhe, z. B. 320x320), links neben
   Datum + Titel anzeigen. Fallback: festes Dummy-Asset (quadratisch)
   für Meldungen ohne sinnvolles Bild. Auf der Meldungs-DETAIL-Seite:
   Bilder in voller Größe im Fluss darstellen (gbsbod-Lehre: einleitende
   Bilder nie beschneiden), kein Crop auf der Detailseite.
6. **Migration der Altsite-Inhalte aus `alt-site/` (Startbestand):**
   - 9 Meldungen `ix003` bis `ix011`: Datum + Kurztitel/Text aus der
     Liste `linklists/001LinksHomepage.php` und den ix-Dateien
     übernehmen. Achtung: `ix003` (Ethikunterricht an Grundschulen)
     und `ix004` (Suizid-Beihilfe) sind in der Altsite zugleich
     Meldung UND Nav-Seite - beides übernehmen: je eine Meldung UND
     je eine Inhaltsseite mit demselben Inhalt.
   - Seiten Sterbehilfe (aus ix004) und Ethikunterricht (aus ix003).
   - Denkfabrik-Abschnitt aus `articles/001Kurzbeschreibung.php`,
     Landesverband-Abschnitt aus `articles/002Landesverband.php`.
     Hinweis: Kontakt-/Anmeldeadressen stehen in der Altsite als
     eingebettete BILDER (`rsc/derlv_0.png`, `rsc/anmlv_0.png` -
     Spam-Schutz): Bilder 1:1 übernehmen, NICHT als Text auflösen.
   - Regionalgruppen-Block aus der Aside-Spalte in
     `includes/bottom.php` (6 Regionalgruppen-Links inkl. Ulm als
     mailto-Link, Workshop-Block mit Video-Screenshot,
     2 PDF-Links aus `rsc/`).
   - Impressum aus dem Altsite-Footer (`includes/bottom.php`:
     Verantwortlich, Haftungsausschluss, Distanzierung,
     Datenschutz-Hinweise) als EIN Markdown-Feld, Copyright-Zeile
     im Footer.
   - Assets aus `alt-site/rsc/` ins Asset-Verzeichnis übernehmen
     (leitkultur.jpg, Logos, Adress-Bilder, Screenshot, PDFs).
7. **Konventionen von gbsbod von Anfang an einhalten:** deutsches
   Datumsformat `{{ date iso_format="DD. MMM[.] YYYY" }}` (nie PHP
   date()-M), Silbentrennung (hyphens: auto, lang="de"), Tree-Dateien
   referenzieren Entry-IDs, Ein-Feld-Fließtexte (keine harten
   Zeilenumbrüche in Absätzen), overflow-wrap-Regel.
8. **Lokale Verifikation in der VM:** alle Seiten 200, Startseiten-
   Reihenfolge korrekt, je Meldung Bild oder Dummy, Datum deutsch,
   Mobile-Check (375 px) und Desktop (1920 px), Screenshots ins
   docs/-Verzeichnis.
9. **Commits:** Zwischenstände max. 30 Min committen + pushen; alle
   Entscheidungen (v. a. Abspeck-Auswahl) im Ticket-Vermerk
   dokumentieren; blockierende Unsicherheiten kurz nachfragen.

## Akzeptanzkriterien

- Startseite zeigt in dieser Reihenfolge: Denkfabrik-Abschnitt (mit
  seitenbreitem Bild), Landesverband-Abschnitt, Meldungs-Liste (ALLE
  Meldungen, neueste oben, je Karte quadratisches Bild links bzw.
  Dummy-Bild), Regionalgruppen-Block (komplette frühere Spalte).
- Navigation: Startseite, Sterbehilfe, Ethikunterricht, Kirchenaustritt
  (nur externer Link); Footer mit Impressum-Link und Copyright-Zeile
  im gbsbod-Stil.
- Jeder Inhalt über EIN Markdown-Feld im CP pflegbar; Meldungen
  zusätzlich nur `title` + `date`, keine weiteren Datenfelder.
- Kein Kalender, keine Aktuelles-/Meldungen-Einzelseite, keine
  gbsbod-/hbbk-/Bodensee-Reste in Code, Content oder Assets.
- Altsite-Inhalte vollständig migriert: 9 Meldungen, 2 Themen-Seiten,
  Regionalgruppen-Block, Impressum, Assets; Adress-Bilder als
  eingebettete Bilder erhalten (kein Text-Listing).
- Datum überall im deutschen Format (DD. MMM[.] YYYY), Silbentrennung
  aktiv.
- Gerenderte Verifikation mit Screenshots (375 px + 1920 px):
  Startseite, eine Meldungs-Detailseite (Bild in voller Größe),
  Sterbehilfe, Ethikunterricht, Impressum.
- Statuswechsel doing→done NUR nach manueller Abnahme durch Andreas.

## Vermerk (Bearbeitung)

- (von der CLI ausfüllen: Abspeck-Entscheidungen, Sonderfälle der
  Migration, offene Rückfragen)
