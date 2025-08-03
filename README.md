Projekta palaišanas instrukcija uz Laravel.

1. Nepieciešamā programmatūra
PHP 8.2+
Lejupielādēt: https://windows.php.net/download
Composer
Lejupielādēt:  https://getcomposer.org/download/
XAMPP (MySQL)
Lejupielādēt: https://www.apachefriends.org/index.html
Visual Studio Code – koda rediģēšanai.

2. MySQL palaišana ar XAMPP
 - Instalējiet XAMPP.
 - Atveriet XAMPP vadības paneli.
 - Noklikšķiniet uz pogas “Start” pretī MySQL (un, ja nepieciešams, Apache).
 
3. Dependenču instalēšana
composer install (konsoles komanda).

 
4. .env un datu bāzes konfigurēšana
 
- Kopējiet vides failu
- Atveriet .env jebkurā teksta redaktorā.
Atrodiet rindas:
 
•	Pēc noklusējuma XAMPP MySQL izmanto lietotāju root bez paroles. Ja esat mainījis paroli, norādiet savu.
•	Create a new database (e.g., batsoft) via phpMyAdmin:
•	    Open http://localhost/phpmyadmin
•	    Click the “Create” button, enter the database name (e.g., batsoft), and click “Create.”
 
5. API atslēgas ģenerēšana
php artisan key:generate  (konsoles komānda)
6. Migrācijas (tabulu izveide datu bāzē)
php artisan migrate (konsoles komanda)
7. SVARĪGI!
Pārbaudiet failu bootstrap -> app.php: API maršrutu pieslēgšanās rinda ir šāda:
 
Ja nav, pievienojiet to manuāli! Bez tā API nedarbojas.
8. Projekta palaišana
php artisan serve  (konsoles komanda)
9. Projekts būs pieejams pēc adreses:
http://127.0.0.1:8000/  
10. Reģistrācija un piekļuve
Reģistrējiet jaunu lietotāju (“Reģistrēties)”, autorizējieties.
 
Pēc pieslēgšanās jūs nonāksiet uz Dashboard (/dashboard) lapu.
Tālāk jūs varat nokļūt uz lapu /task, ievadot adreses joslā /task vietā /dashboard
 
Šeit var:
-	 Izveidot uzdevumus (norādīt nosaukumu, termiņu, statusu)
-	Pārskatīt uzdevumu sarakstu
-	Rediģēt un dzēst savus uzdevumus
11. API (JSON)
Lai iegūtu uzdevumu sarakstu JSON formātā, ievadiet adreses laukā šo saiti:
http://127.0.0.1:8000/api/tasks
 
 
12. Ja kaut kas nedarbojas:
- Pārstartējiet XAMPP un Laravel serveri (php artisan serve)
- Pārbaudiet .env iestatījumus
- Iztīriet kešatmiņu:
php artisan optimize:clear  (konsoles komādna). 

