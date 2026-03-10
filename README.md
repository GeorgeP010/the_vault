# The Vault - Luxe Producten Platform

## Mappenstructuur

Het project is georganiseerd in logische mappen voor betere onderhoudbaarheid:

### 📁 Root Directory
- `index.php` - Hoofdingang die gebruikers doorstuurt naar login of dashboard

### 🔐 Auth (Authenticatie)
- `auth/login.php` - Login pagina
- `auth/register.php` - Registratie pagina  
- `auth/logout.php` - Logout functionaliteit
- `auth/dashboard.php` - Gebruikers dashboard
- `auth/mijn_biedingen.php` - Overzicht van gebruikers biedingen
- `auth/profiel_bewerken.php` - Profiel bewerken pagina

### 🗄️ Database
- `database/vault_users.db` - Hoofddatabase met gebruikers, jachten, auto's, etc.
- `database/horloge_biedingen.db` - Aparte database voor horloge biedingen
- `database/*.sql` - SQL bestanden voor database setup

### ⚙️ Admin (Beheer)
- `admin/setup_autos.php` - Setup script voor auto's
- `admin/setup_jachten.php` - Setup script voor jachten
- `admin/add_detail_url_to_jachten.php` - Script om detail URLs toe te voegen
- `admin/check_db_tables.php` - Controleert de aanwezigheid van tabellen in de SQLite databases.

### 📦 Assets/Includes
- `assets/includes/config.php` - Database configuratie en functies
- `assets/includes/init_database.php` - Database initialisatie
- `assets/includes/setup_database.php` - Database setup
- `assets/includes/check_database.php` - Database controle

### 🌐 Rest (Hoofdpagina's)
- `Rest/index.php` - Hoofdpagina met hero video en categorieën
- `Rest/categorieen.php` - Overzicht van alle categorieën

### 📁 Overige Mappen
- `auto's/` - Auto detailpagina's
- `jachten/` - Jacht detailpagina's  
- `horloge/` - Horloge detailpagina's
- `over-ons/` - Over ons pagina
- `images/` - Afbeeldingen voor auto's en horloges
- `images1/` - Afbeeldingen voor jachten
- `Videos/` - Video bestanden

## Database Structuur

### Hoofddatabase (vault_users.db)
- `users` - Gebruikersgegevens
- `jachten` - Jacht informatie
- `autos` - Auto informatie  
- `horloges` - Horloge informatie
- `biedingen` - Biedingen op jachten
- `berichten` - Berichten systeem

### Horloge Database (horloge_biedingen.db)
- `horloge_biedingen` - Biedingen op horloges

## Installatie

1. **Database Setup:**
   ```bash
   php assets/includes/init_database.php
   php assets/includes/setup_database.php
   ```

2. **Categorieën Setup:**
   ```bash
   php admin/setup_jachten.php
   php admin/setup_autos.php
   ```

3. **Database Controle:**
   ```bash
   php assets/includes/check_database.php
   ```

## Functionaliteiten

- ✅ Gebruikersregistratie en login
- ✅ Dashboard voor gebruikers
- ✅ Biedingen systeem
- ✅ Berichten systeem bij biedingen
- ✅ Dark/Light mode toggle
- ✅ Responsive design
- ✅ Categorieën overzicht
- ✅ Detailpagina's voor producten

## Technologieën

- **Backend:** PHP 7.4+
- **Database:** SQLite
- **Frontend:** HTML5, CSS3, JavaScript
- **Framework:** Bootstrap 5.3
- **Fonts:** Didot (serif), Montserrat (sans-serif)

## Navigatie

Alle bestanden zijn nu correct gelinkt met relatieve paden:
- Auth bestanden: `../assets/includes/config.php`
- Rest bestanden: `../assets/includes/config.php`
- Database bestanden: `../database/`
- Afbeeldingen: `../images/` of `../images1/`
- Video's: `../Videos/`

## Beveiliging

- Wachtwoorden worden gehashed met `password_hash()`
- SQL injection bescherming via prepared statements
- Session management voor gebruikers
- Input validatie en sanitization 

### Categorieën & Detail Pagina's
De website is opgedeeld in drie hoofdcategorieën: Jachten, Auto's en Horloges. 