# SmartTask - To-Do List

Profesionálny školský projekt v čistom PHP, navrhnutý bez frameworkov a bez CMS.

## Funkcie
- registrácia a prihlásenie používateľa
- pridávanie, editácia, mazanie úloh
- označenie úlohy ako dokončenej
- filtrovanie podľa stavu a priority
- deadline pre úlohy
- vyhľadávanie
- responzívny moderný dizajn
- admin panel
- bezpečné prihlasovanie pomocou `password_hash()` a `password_verify()`
- ochrana proti SQL injection cez PDO prepared statements
- validácia formulárov
- flash správy po CRUD operáciách
- dark mode
- AJAX vyhľadávanie a filter úloh bez reloadu

## Štruktúra projektu

- `public/` - verejné súbory a vstupný bod `index.php`
- `src/` - PSR-4 triedy aplikácie
  - `Core/` - router, request, response, session, view
  - `Config/` - databázové pripojenie
  - `Controllers/` - spracovanie požiadaviek
  - `Models/` - entitné modely používateľov a úloh
  - `Services/` - biznis logika a validácia
- `templates/` - HTML šablóny stránky
- `public/assets/css/` - štýly
- `public/assets/js/` - JavaScript pre dark mode a AJAX
- `storage/logs/` - miesto pre logy

## Inštalácia

1. Skopírujte projekt do `htdocs` v XAMPP.
2. Spustite `composer install` v koreňovom adresári.
3. Vytvorte databázu `todo_app` alebo upravte premenné prostredia.
4. Naimportujte `database.sql` do MySQL/MariaDB.
5. Nastavte `public/` ako dokument root alebo použite XAMPP alias.
6. Otvorte aplikáciu v prehliadači.

## Database

SQL schéma je v súbore `database.sql`.

## Ako prezentovať

1. Predveďte používateľskú registráciu a prihlasovanie.
2. Vytvorte novú úlohu a ukážte validáciu.
3. Ukážte editáciu, vymazanie a označenie úlohy ako dokončenej.
4. Použite filter a vyhľadávanie.
5. Aktivujte dark mode.
6. Predveďte admin panel pre správu používateľov a úloh.
7. Vysvetlite architektúru: OOP, PSR-4, vrstvy `Core`, `Controllers`, `Models`, `Services`.
8. Popíšte bezpečnosť: `password_hash`, `password_verify`, PDO prepared statements, session cookies.

## Navrhované vylepšenia

- export úloh do CSV/PDF
- notifikácie deadlinu
- projekty / kategórie úloh
- CSRF tokeny
- audit log
- drag & drop pre zmenu poradia
