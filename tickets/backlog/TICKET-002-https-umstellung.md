# TICKET-002 – HTTPS-Umstellung gbs-landesverband-bw.de (vor Livegang)

**Status:** backlog (Abarbeitung erst am Projektende, unmittelbar vor Livegang)
**Priorität:** niedrig – zeitlich letzter Schritt vor der Schaltung
**Typ:** Infrastruktur / Hosting
**Bearbeiter:** Andreas (IONOS-Kundencenter + Abnahme)

## Aufgabe

Zeitpunkt (Vorgabe Andreas 03.12.2026): Die HTTPS-Umstellung erfolgt ERST AM
ENDE des Projekts, unmittelbar vor dem Livegang – NICHT vorab während der
Projektvorbereitung. Die Altsite läuft bis dahin unverändert unter
http://gbs-landesverband-bw.de/index.php weiter.

Bei der Live-Schaltung der neuen Statamic-Site wird die Domain
`gbs-landesverband-bw.de` mit einem kostenfreien Let's-Encrypt-Zertifikat
auf HTTPS umgestellt (Serververzeichnis /gbs-bw).

## Schritte (bei Livegang ausführen)

1. **Zertifikat aktivieren (IONOS-Kundencenter):**
   Domain `gbs-landesverband-bw.de` → SSL/TLS → kostenloses
   Let's-Encrypt-Zertifikat aktivieren. Ggf. auch `www.gbs-landesverband-bw.de`
   mit abdecken, falls die Subdomain geschaltet ist.
2. **HTTPS-Erreichbarkeit prüfen:**
   `https://gbs-landesverband-bw.de/` muss im Browser laden
   (Schloss-Symbol, kein Zertifikatsfehler).
3. **HTTP→HTTPS-Weiterleitung aktivieren:**
   Variante A: IONOS-Option im Kundencenter (falls angeboten).
   Variante B: `.htaccess` im DocRoot von /gbs-bw ergänzen:
   ```apache
   RewriteEngine On
   RewriteCond %{HTTPS} !=on
   RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [R=301,L]
   ```
4. **Mixed-Content-Check:**
   Ausgelieferte Seiten nach hartcodierten `http://`-Ressourcen durchsuchen
   (Bilder, CSS, JS, Links) und auf relative Pfade bzw. https-URLs umstellen:
   ```bash
   grep -rn "http://gbs-landesverband-bw.de" <site-verzeichnis>
   ```
5. **Außen-Verifizierung (cURL):**
   - `curl -I http://gbs-landesverband-bw.de/` → erwartet: `301` + `Location: https://…`
   - `curl -I https://gbs-landesverband-bw.de/` → erwartet: `200`
   - Browser-Check: keine „Nicht sicher“-Warnung, keine Mixed-Content-Meldung
     in der Konsole.

## Akzeptanzkriterien

- [ ] Let's-Encrypt-Zertifikat für `gbs-landesverband-bw.de` aktiv und gültig.
- [ ] HTTP-Requests antworten mit 301 auf die https-Variante.
- [ ] Neue Site unter HTTPS vollständig nutzbar (CSS, Bilder, Navigation),
      ohne Mixed-Content-Warnungen.
- [ ] Keinerlei `http://`-Selbstreferenzen mehr im ausgelieferten HTML
      (Ausnahme: externe Drittanbieter-Links, falls bewusst belassen).
- [ ] Ergebnis der cURL-Prüfrunden im Ticket dokumentiert.

## Hinweise

- Gleicher IONOS-Vertrag wie gbsbod: dort wurde SSL über Let's Encrypt bereits
  bewährt, Ablauf analog.
- VORBEREITUNG während des Projekts (damit Schritt 4 später trivial ist):
  Bei der Migration von Anfang an nur relative Pfade und protokollrelative
  URLs verwenden; keine hartcodierten http://-Selbstreferenzen in Templates
  oder Inhalten neu einbauen.
- Die www-Subdomain (falls aktiv) muss die gleiche Weiterleitung bekommen.
