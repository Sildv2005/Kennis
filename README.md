# Kennisquiz voor Zorg & Welzijn

Dit is een kennisquiz applicatie voor Zorg & Welzijn, ontwikkeld voor het bedrijf Consortium. De applicatie biedt een interactieve quiz functionaliteit met vragen over relevante onderwerpen in de zorgsector. Het omvat een frontend voor de quiz (index.php, quiz.php, result.php), styling (style.css), een CMS-deel (cms_Jesse/) voor beheer, en een login-systeem (login_systeem/) met MFA-ondersteuning en Twig templating.

## Installatie Stappen

Volg deze stappen om de applicatie te installeren en te configureren. Er zijn aparte instructies voor Linux en Windows (met XAMPP). Zorg ervoor dat je een webserver hebt geïnstalleerd met PHP-ondersteuning, en een MySQL/MariaDB database-server.

### Algemene Vereisten
- PHP 7.4+ met PDO en MySQL extensies.
- MySQL 5.7+ of MariaDB.
- Composer voor dependencies (download van getcomposer.org).
- Webserver (Apache/Nginx) met mod_rewrite voor URL-routing (optioneel).

### Voor Linux

#### 1. Download de Repository
- Clone of download de repository naar je lokale machine via GitHub of een ZIP-download.
- Voorbeeld commando (als je Git hebt geïnstalleerd):
  ```
  git clone <repository-url> kennisquiz
  cd kennisquiz
  ```

#### 2. Kopieer naar de Root van de Website
- Kopieer alle bestanden en mappen uit de gedownloade repository naar de root directory van je website. Dit is meestal `/var/www/html/` op een Linux-server met Apache, of een vergelijkbare webroot op je hosting.
- Zorg ervoor dat de bestanden de juiste permissies hebben (bijv. 644 voor bestanden en 755 voor mappen). Gebruik commando's zoals:
  ```
  sudo cp -r /pad/naar/kennisquiz/* /var/www/html/
  sudo chown -R www-data:www-data /var/www/html/
  sudo chmod -R 755 /var/www/html/
  ```
- Pas de database-configuratie aan in bestanden zoals `login_systeem/connect.php` en `cms_Jesse/db_connectie.php` met je eigen database-gegevens (host, username, password, database naam).

#### 3. Draai Composer Update
- De applicatie gebruikt Composer voor dependencies, zoals Twig voor templating en TwoFactorAuth voor MFA.
- Navigeer naar de `login_systeem/` map (waar `composer.json` staat) en voer het volgende uit:
  ```
  cd login_systeem
  composer update
  ```
- Dit installeert de vereiste packages (Twig ^3.5 en robthree/twofactorauth ^2.0).

#### 4. Importeer Benodigde SQL Bestanden
- Maak een MySQL/MariaDB database aan voor de applicatie (bijv. `kennisquiz_db`).
- Importeer de SQL-bestanden om de database-structuur, gebruiker en vragen te initialiseren. Gebruik phpMyAdmin, MySQL Workbench, of de command line.

  **Stap-voor-stap import:**
  - Eerst, maak de database en gebruiker aan (uit `login_systeem/`):
    ```
    mysql -u root -p < login_systeem/create_database.sql
    mysql -u root -p < login_systeem/create_database_user.sql
    ```
    - Dit creëert de database en een gebruiker met rechten.

  - Importeer de hoofd-database structuur en tabellen (uit root):
    ```
    mysql -u <db_user> -p kennisquiz_db < kennisquiz.sql
    ```
    - Dit zet de basis tabellen op voor de quiz (vragen, antwoorden, etc.).

  - Importeer extra SQL voor recente vragen (uit root):
    ```
    mysql -u <db_user> -p kennisquiz_db < grab_10_latest_answered_questions.sql
    ```
    - Dit voegt voorbeeldvragen of recente data toe.

  - Optioneel, pas user-info tabellen aan (uit `login_systeem/`):
    ```
    mysql -u <db_user> -p kennisquiz_db < login_systeem/alter_table_user_info.sql
    ```
    - Dit wijzigt user-gerelateerde tabellen voor extra velden.

- Vervang `<db_user>` en `<p>` met je database-gegevens. Zorg ervoor dat de database-gebruiker lees-/schrijfrechten heeft op de tabellen.

#### 5. Test de Installatie
- Start je webserver (bijv. `sudo systemctl restart apache2`).
- Open je browser en ga naar `http://localhost/kennisquiz/` (of je domein).
- Test de quiz-functionaliteit, login (via `login_systeem/index.php`), en CMS (via `cms_Jesse/index.php`).
- Controleer op fouten in de server-logs (bijv. `/var/log/apache2/error.log`).

### Voor Windows (met XAMPP)

#### 1. Download en Installeer XAMPP
- Download XAMPP voor Windows van https://www.apachefriends.org/download.html.
- Installeer XAMPP in de standaard directory (bijv. `C:\xampp`).
- Start het XAMPP Control Panel en start Apache en MySQL modules.

#### 2. Download de Repository
- Clone of download de repository naar je lokale machine via GitHub of een ZIP-download.
- Voorbeeld commando (als je Git hebt geïnstalleerd):
  ```
  git clone <repository-url> kennisquiz
  cd kennisquiz
  ```

#### 3. Kopieer naar de Root van de Website
- Kopieer alle bestanden en mappen uit de gedownloade repository naar de `htdocs` directory van XAMPP. Dit is meestal `C:\xampp\htdocs\kennisquiz`.
- Zorg ervoor dat de bestanden de juiste permissies hebben (standaard in Windows).
- Pas de database-configuratie aan in bestanden zoals `login_systeem\connect.php` en `cms_Jesse\db_connectie.php` met je eigen database-gegevens (host: localhost, username: root, password: (leeg als standaard), database naam: kennisquiz_db).

#### 4. Draai Composer Update
- Download en installeer Composer voor Windows van https://getcomposer.org/download/.
- Navigeer naar de `login_systeem\` map (waar `composer.json` staat) en voer het volgende uit in de Command Prompt:
  ```
  cd login_systeem
  composer update
  ```
- Dit installeert de vereiste packages (Twig ^3.5 en robthree/twofactorauth ^2.0).

#### 5. Importeer Benodigde SQL Bestanden
- Open phpMyAdmin via XAMPP door naar `http://localhost/phpmyadmin` te gaan in je browser.
- Maak een nieuwe database aan (bijv. `kennisquiz_db`).
- Importeer de SQL-bestanden om de database-structuur, gebruiker en vragen te initialiseren.

  **Stap-voor-stap import:**
  - Selecteer de database `kennisquiz_db` in phpMyAdmin.
  - Ga naar Import tab en upload/importeer de volgende bestanden:
    - `login_systeem/create_database.sql` (hoewel dit mogelijk niet nodig is als je handmatig de database maakt).
    - `login_systeem/create_database_user.sql` (voor gebruiker aanmaken, pas aan indien nodig).
    - `kennisquiz.sql` (hoofd-database structuur en tabellen).
    - `grab_10_latest_answered_questions.sql` (extra data).
    - `login_systeem/alter_table_user_info.sql` (optioneel voor user-info).

- Alternatief, gebruik MySQL Command Line Client via XAMPP:
  ```
  mysql -u root -p kennisquiz_db < kennisquiz.sql
  ```
  (Vervang met de juiste paden).

#### 6. Test de Installatie
- Zorg ervoor dat Apache en MySQL draaien in het XAMPP Control Panel.
- Open je browser en ga naar `http://localhost/kennisquiz/`.
- Test de quiz-functionaliteit, login (via `login_systeem/index.php`), en CMS (via `cms_Jesse/index.php`).
- Controleer op fouten in de XAMPP logs (bijv. `C:\xampp\apache\logs\error.log`).

Als je problemen tegenkomt, controleer de PHP error logs of database connecties. Voor meer details, bekijk de specifieke bestanden zoals `login_systeem/README.md` of `login_systeem/TODO.md`.
