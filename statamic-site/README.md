# statamic-site – gbs Landesverband Baden-Württemberg

Statamic 6 (Flat-File, PHP/Laravel) – Neusite gbs-bw.de auf Basis des
abgespeckten gbsbod-Skeletons (siehe TICKET-003).

## Lokal starten

    composer install
    npm install && npm run build
    cp .env.example .env && php artisan key:generate
    php artisan serve

Lokalen CP-User anlegen: `php artisan make:user` (users/*.yaml ist gitignored).

## Struktur

- Collection `meldungen`: Felder nur `title`, `date`, `content` (EIN Markdown-Feld).
  Alle Meldungen werden auf der Startseite gelistet (neueste oben), Detail unter /meldung/{slug}.
  Karten-Bild: erstes Bild aus `content` (Modifier `erstes_bild`), Glide-Crop 320x320, Dummy-Fallback.
- Collection `pages`: Start (3 Markdown-Felder: denkfabrik, landesverband, regionalgruppen),
  Sterbehilfe, Ethikunterricht, Impressum (EIN Markdown-Feld).
- Navigation: Start, Sterbehilfe, Ethikunterricht, Kirchenaustritt (extern).
- Assets liegen in `public/assets/` (aus alt-site/rsc übernommen).
