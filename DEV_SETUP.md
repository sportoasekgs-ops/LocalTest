# SportOase - Lokales Entwicklungs-Setup 🛠️

## Übersicht

Dieses Dokument beschreibt, wie Sie das SportOase-Modul **lokal ohne IServ SSO** testen können. Perfekt für Entwicklung und Testing!

---

## 🚀 Schnellstart

### 1. Umgebungsvariablen setzen

Die wichtigsten Einstellungen befinden sich in `.env.local`:

```bash
# Entwicklungsmodus aktivieren
DEV_MODE=true
ENABLE_SSO=false

# Weitere Einstellungen
MAX_STUDENTS_PER_PERIOD=5
BOOKING_ADVANCE_MINUTES=60
```

### 2. Abhängigkeiten installieren

```bash
# PHP-Abhängigkeiten
composer install

# Node.js-Abhängigkeiten
npm install

# Assets kompilieren
npm run build
```

### 3. Datenbank einrichten

```bash
# Datenbank erstellen (falls nicht vorhanden)
php bin/console doctrine:database:create --if-not-exists

# Schema erstellen
php bin/console doctrine:schema:create

# Oder bei Updates
php bin/console doctrine:schema:update --force
```

### 4. Server starten

```bash
# PHP Built-in Server (Port 5000)
php -S 0.0.0.0:5000 -t public
```

### 5. Dev-Login aufrufen

Öffnen Sie im Browser:
```
http://localhost:5000/dev/login
```

Sie sehen drei Login-Optionen:
- **🔴 Administrator** - Vollzugriff auf alle Funktionen
- **🔵 Lehrer** - Buchungen erstellen und verwalten  
- **🟢 Normaler Benutzer** - Basis-Berechtigungen

---

## 🔄 Zwischen Modi wechseln

### Entwicklungsmodus (ohne SSO)

In `.env.local`:
```bash
DEV_MODE=true
ENABLE_SSO=false
```

**Login-URL:** `/dev/login`

### Produktionsmodus (mit IServ SSO)

In `.env.local`:
```bash
DEV_MODE=false
ENABLE_SSO=true

# IServ OAuth2 Credentials
ISERV_BASE_URL=https://ihre-schule.iserv.de
ISERV_CLIENT_ID=ihre-client-id
ISERV_CLIENT_SECRET=ihr-client-secret
```

**Login-URL:** `/login` (redirectet automatisch zu IServ)

---

## 🗄️ Datenbank

### PostgreSQL Connection

Die Datenbank-URL wird automatisch aus den Umgebungsvariablen gelesen:

```bash
DATABASE_URL="postgresql://user:pass@localhost:5432/sportoase_dev"
```

Bei Replit wird diese automatisch gesetzt.

### Schema-Management

```bash
# Schema anzeigen
php bin/console doctrine:schema:status

# Schema aktualisieren
php bin/console doctrine:schema:update --force

# Schema neu erstellen (VORSICHT: Löscht alle Daten!)
php bin/console doctrine:schema:drop --force --full-database
php bin/console doctrine:schema:create
```

---

## 👤 Test-Benutzer

Im Dev-Mode werden automatisch Test-Benutzer erstellt:

| Benutzername | Rolle | Berechtigungen |
|--------------|-------|----------------|
| `dev_admin` | ROLE_ADMIN | Vollzugriff |
| `dev_teacher` | ROLE_TEACHER | Buchungen verwalten |
| `dev_user` | ROLE_USER | Basis-Rechte |

---

## 🐛 Häufige Probleme

### Problem: `.env` Datei kann nicht gelesen werden

**Lösung:** Stellen Sie sicher, dass `.env` existiert und lesbar ist:
```bash
chmod 644 .env .env.local
```

### Problem: Datenbank-Verbindungsfehler

**Lösung:** Prüfen Sie `DATABASE_URL` in `.env.local`:
```bash
# Lokale PostgreSQL
DATABASE_URL="postgresql://postgres:postgres@localhost:5432/sportoase_dev"

# Replit PostgreSQL (automatisch gesetzt)
DATABASE_URL="${DATABASE_URL}"
```

### Problem: "Dev-Login ist nicht verfügbar"

**Lösung:** Prüfen Sie die Umgebungsvariablen:
```bash
echo $DEV_MODE
echo $ENABLE_SSO
```

Beide sollten in `.env.local` korrekt gesetzt sein.

### Problem: Assets nicht gefunden (CSS/JS)

**Lösung:** Assets neu kompilieren:
```bash
npm run build
```

---

## 📁 Projekt-Struktur

```
sportoase/
├── bin/
│   └── console              # Symfony CLI
├── config/
│   ├── packages/
│   │   ├── doctrine.yaml    # Datenbank-Konfiguration
│   │   ├── framework.yaml   # Symfony-Konfiguration
│   │   └── security.yaml    # Authentifizierung
│   ├── bundles.php          # Aktivierte Bundles
│   └── services.yaml        # Service-Konfiguration
├── public/
│   ├── index.php            # Entry Point
│   └── build/               # Kompilierte Assets
├── src/
│   ├── Controller/
│   │   ├── DevLoginController.php  # Dev-Login (nur im Dev-Mode)
│   │   ├── SecurityController.php  # SSO-Login
│   │   └── ...
│   ├── Entity/              # Doctrine Entities
│   ├── Security/
│   │   ├── DevAuthenticator.php    # Dev-Mode Authentifizierung
│   │   └── IServAuthenticator.php  # IServ SSO Authentifizierung
│   ├── Service/             # Business Logic
│   └── Kernel.php           # Symfony Kernel
├── templates/
│   └── dev/
│       └── login.html.twig  # Dev-Login-Seite
├── .env                     # Basis-Konfiguration
├── .env.local               # Lokale Überschreibungen
└── composer.json            # PHP-Dependencies
```

---

## 🔧 Entwickler-Kommandos

```bash
# Server starten
php -S 0.0.0.0:5000 -t public

# Assets kompilieren (Development)
npm run dev

# Assets kompilieren (Production)
npm run build

# Assets automatisch kompilieren bei Änderungen
npm run watch

# Symfony Cache leeren
php bin/console cache:clear

# Routing anzeigen
php bin/console debug:router

# Service-Container anzeigen
php bin/console debug:container

# Datenbank-Queries debuggen
php bin/console doctrine:query:sql "SELECT * FROM sportoase_users"
```

---

## 📝 Best Practices

### 1. Immer .env.local verwenden

Niemals Credentials in `.env` committen! Verwenden Sie `.env.local` für lokale Einstellungen.

### 2. Assets kompilieren

Nach CSS/JS-Änderungen immer neu kompilieren:
```bash
npm run build
```

### 3. Schema-Updates

Bei Entity-Änderungen Schema aktualisieren:
```bash
php bin/console doctrine:schema:update --force
```

### 4. Cache leeren

Nach größeren Änderungen Cache leeren:
```bash
php bin/console cache:clear
```

---

## 🌐 Browser-Testing

Öffnen Sie:
- **Dev-Login:** http://localhost:5000/dev/login
- **Dashboard:** http://localhost:5000/sportoase
- **Admin:** http://localhost:5000/sportoase/admin

---

## ✅ Checkliste: Von Development zu Production

- [ ] `DEV_MODE=false` und `ENABLE_SSO=true` setzen
- [ ] IServ OAuth2 Credentials konfigurieren
- [ ] `APP_SECRET` mit sicherem Wert ersetzen
- [ ] `APP_ENV=prod` und `APP_DEBUG=false` setzen
- [ ] Assets im Production-Mode kompilieren: `npm run build`
- [ ] Datenbank-Backup erstellen
- [ ] HTTPS aktivieren
- [ ] Firewall-Regeln prüfen

---

## 💡 Tipps

1. **Schneller entwickeln:** Nutzen Sie `npm run watch` für Auto-Reload der Assets
2. **Debugging:** Setzen Sie `APP_DEBUG=true` für detaillierte Error-Messages
3. **Profiling:** Symfony Profiler ist unter `/_profiler` verfügbar (nur in Dev)
4. **API-Testing:** Nutzen Sie Tools wie Postman oder curl für API-Endpunkte

---

## 📞 Support

Bei Problemen:
- **E-Mail:** sportoase.kg@gmail.com
- **Kontakt:** Maurizio Morelli (morelli.maurizio@kgs-pattensen.de)

---

**Viel Erfolg beim Entwickeln! 🚀**
