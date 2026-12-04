# TICKET-003 – NACHTRAG 2: Weitere Andreas-Vorgaben (04.12.2026)

## Befund E: Regionalgruppen als eigene Seite statt Startseiten-Block
- Der Bereich „Zu den Regionalgruppen" (derzeit unterhalb der
  Meldungen auf der Startseite) wird eine EIGENE SEITE.
- Neuer Menüpunkt „Regionalgruppen" in der Hauptnavigation, zwischen
  „Ethikunterricht" und „Kirchenaustritt".
- Seiteninhalt: exakt der gleiche Inhalt wie jetzt auf der Startseite
  (Regionalgruppen-Links inkl. Ulm als mailto, „Ethik für Alle"-
  Workshop-Block mit Video-Screenshot, „Abmeldung vom
  Religionsunterricht"-PDF, „Ethik oder Religionsunterricht"-PDF) -
  als EIN Markdown-Feld (Einfachheitsprinzip), Inhalt 1:1 aus dem
  jetzigen Startseiten-Abschnitt übernehmen.
- Startseite: der Regionalgruppen-Block entfällt dort ERSATZLOS
  (Startseite endet nach der Meldungs-Liste); das Feld
  `regionalgruppen` aus Home-Blueprint und Home-Entry entfernen.
- Nav-Reihenfolge danach: Sterbehilfe, Ethikunterricht,
  Regionalgruppen, Kirchenaustritt (extern); ohne „Startseite"
  (siehe Nachtrag 1, Befund D).

## Befund F: Meldungs-Detailseiten ohne Titel-/Datumswiederholung
- Auf den Meldungs-Detailseiten wird der Linktitel der Startseite
  NICHT wiederholt: die H1 mit dem Entry-Titel und die Datum-Zeile
  darunter werden ERSATZLOS entfernt (meldung.antlers.html).
- Die Detailseite zeigt nur noch den Inhalt (inkl. der im Content
  selbst enthaltenen Überschriften, z. B. „# Seit 2011 „in Planung“…"
  bei der Koalitionsvertrag-Meldung); der Zurück-Link zur Startseite
  bleibt.

## Abnahme des Nachtrags
- Navigation: Sterbehilfe, Ethikunterricht, Regionalgruppen,
  Kirchenaustritt (extern).
- Startseite endet nach der Meldungs-Liste; Regionalgruppen-Seite
  mit dem kompletten bisherigen Block-Inhalt.
- Meldungs-Detailseiten ohne Titel-H1 und ohne Datumzeile.
- Gerenderte Verifikation mit Screenshots (375 px + 1920 px):
  Startseite, neue Regionalgruppen-Seite, eine Meldungs-Detailseite.
- Statuswechsel doing→done weiterhin NUR nach manueller Abnahme
  durch Andreas.
