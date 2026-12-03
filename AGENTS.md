# AGENTS.md – Regeln für den KI-Agenten

## Projekt
gbs-Landesverband Baden-Württemberg baut seine Website gbs-bw.de neu.
Die alte Site ist von Hand gestrickt (nur HTML, CSS, PHP; keine
Datenbank) und wird als Basis ins Repo übernommen. Künftig Statamic
(PHP/Laravel, Flat-File). Design-Vorlage ist das neue GBS-Design, wie
im Schwesterprojekt gbsbod umgesetzt (Referenz: gbs-stuttgart.de,
gbs-karlsruhe.de). WordPress ist explizit keine Option.

Der Neubau bleibt BEWUSST EINFACHER als gbsbod: deutlich weniger
Meldungen und sonstige Aktivität. KEINE Kalender-Integration – weder
der humanistische Veranstaltungskalender (gbs-termine.de) noch andere
Kalender sind vorgesehen.

Kein Mischen mit dem Schwesterprojekt gbsbod: eigenes Repo, eigene
Ticket-Nummerierung, eigene Akten.

## Arbeitsweise
- Vor größeren Änderungen kurz den Plan nennen, dann umsetzen.
- Einfachheitsprinzip: Bei mehrdeutigen Anforderungen oder
  Entweder-oder-Entscheidungen im Design die einfachste sinnvolle
  Variante wählen und die getroffene Entscheidung in der Commit-Message
  dokumentieren. Nichts Zusätzliches implementieren (Dropdowns,
  Unterseiten, eigene Scripts), wenn der Tickettext es nicht verlangt.
  Bei grundsätzlicher Unsicherheit: im Ticket-Vermerk fragen statt
  bauen.
- Alle Änderungen über Git committen (aussagekräftige Messages, Deutsch).
- Keine Änderungen außerhalb dieses Projektordners.
- Teilergebnisse sofort committen (max. 30 Min).

## Genehmigungen
- Entwicklungswerkzeuge dürfen nach ~/.local installiert werden
  (z. B. portable Node/PHP-Versionen). Alles andere bleibt
  außerhalb des Projektordners tabu.
- Alle Aktionen im Projektordner ohne Rückfrage: Dateien erstellen,
  bearbeiten, verschieben, löschen, Commits und git push ausführen.
- Installation neuer Pakete (apt/pip/composer): vorher kurz ankündigen.
- EINZIGE Ausnahme: Statuswechsel doing→done nur auf ausdrückliche
  Anweisung des Nutzers (bleibt die manuelle Abnahme).

## Konventionen
- Python 3.12, Virtualenvs pro Teilprojekt (`.venv/`).
- README.md pro Teilprojekt mit Kurzbeschreibung.
- PHP 8.x / Composer für Statamic (späteres Teilprojekt im Ordner
  `statamic-site/`).
- Keine Geheimnisse (Passwörter, Tokens) im Git – Konfiguration
  gehört in .env (gitignored).

## Ticket-Workflow
- Agent bearbeitet NUR das aktuelle Ticket aus tickets/doing/.
- Vor Beginn: Ticket von backlog/ nach doing/ verschieben (git mv).
- Akzeptanzkriterien prüfen, aber: Statuswechsel doing→done ist
  VERBOTEN ohne ausdrückliche Anweisung des Nutzers. Nach Erledigung
  warten und den Nutzer zum manuellen Test auffordern.
- Keine Arbeiten außerhalb des aktuellen Tickets.
