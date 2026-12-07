WEB TECHNOLOGY II - QUESTIONS 47 TO 63

1. Extract this folder's contents into C:\xampp\htdocs\anurag.
2. Open database_setup.sql in MySQL Workbench and execute it.
3. Make sure PHP's MySQLi extension is enabled in XAMPP's php.ini.
4. Start Apache and MySQL in XAMPP.
5. Open http://localhost/anurag/52.php to test the PHP connection.

DATABASE LOGIN:
The included db.php starts with:
host: localhost
username: root
password: blank
database: bim_lab

IMPORTANT:
Not being asked for a password when opening Workbench does not prove that the
MySQL password is blank. Workbench may have saved it. If 52.php reports
"Access denied", edit db.php and replace the third argument "" with your
actual MySQL root password.

Also ensure Workbench and XAMPP use the same MySQL Server instance/port.
Questions 53-56 require the tables created by database_setup.sql.
Questions 62-63 need SMTP configuration before mail() can send real email.
