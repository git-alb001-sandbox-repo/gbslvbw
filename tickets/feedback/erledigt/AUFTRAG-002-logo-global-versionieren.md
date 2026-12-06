# AUFTRAG-002: Logo-Austausch – Nacharbeit

Verifikation der Commits 893ccef + 0be2dad ist GRÜN. Offen:

## 1. Global `header_footer:logo` versionieren (NACHZIEHEN)

Commit 893ccef meldet die Umstellung, aber
`statamic-site/content/globals/header_footer.yaml` enthält im Repo weiterhin
nur `title:` – der logo-Wert existiert nur VM-lokal, ein frischer Clone
hätte einen Header ohne Logo.

- `logo`-Wert in der YAML setzen, im Format, das Statamic schreibt
  (empfohlen: einmal im CP speichern und die entstehende YAML übernehmen).
- Danach lokal `cache:clear` + `statamic:stache:clear`, Header im Browser prüfen.
- Committen.

**Akzeptanz:** `git show` zeigt die geänderte YAML mit `logo`-Wert;
Header zeigt das Logo.

## 2. Kontrolle Seitenverhältnis (KURZ PRÜFEN)

SVG ist ≈ 2,61:1 (595,5 × 227,8) statt 2,4:1 wie das alte PNG → Logo wird
bei 95 px Höhe ~20 px breiter. Prüfen, dass der Header einzeilig bleibt
(Desktop/Responsive/Sticky). Optional kosmetisch: img-Attribute im
header.antlers.html auf ≈ 596 × 228 anpassen.

Keine Handlung nötig an: SVG-Pfaden (font-family-Reste wirkungslos),
alt-site (unberührt lassen).
