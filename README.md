# Pharmacy MANAGEMENT SYSTEM 
DBMS PROJECT - Using PHP, MySQL, HTML, CSS
Server-XAMPP
Multi User Login System- Customer , Pharmacist, Admin.
Create Database in PHPMyAdmin 
-----------------------------------------------------------------------
# hi Everyone my Name Shivam I make This Website To Easy Way This Webiste Work On Php Base and use Data Basr in Php Admin And hedsql To Import THe Data Easy Way 
HedSql Software Link --- [HediSql](https://www.heidisql.com/)


## I Explain EveryThing this Website How to Work on your Pc and Rpd 







## Hi i tell About how To Connect The Database File For EasyWay Because This Is Mosty important Part And Dont Skip Vishu Chandra 
## Fist fall make a Script To Conncet the Database file How 
## make a Config.php file 
 <?php
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'pharmacy');
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>
## Read This File And See The File are work on Define Section 
| Line          | Meaning                                                         |
| ------------- | --------------------------------------------------------------- |
| `DB_SERVER`   | Database server ka naam (localhost matlab same computer pe hai) |
| `DB_USERNAME` | MySQL ka username (default root hota hai XAMPP me)              |
| `DB_PASSWORD` | Password (XAMPP me by default khaali hota hai)                  |
| `DB_NAME`     | Database ka naam (yahan “pharmacy”)                             |
## you can See The particular line kya kam kar rha he 
|$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
## Ye MySQL se connection banane ki koshish kar rahi hai.
|if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
## Ye safety check hai 🔐
# Matlab:
# Agar connection fail ho gaya
# To error message dikha dega
##
------------------------------------------------------------
<!-- New Data base Add in Php Admin 
First Create The Table and make a product  -->
------------------------------------------------------------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price DECIMAL(10,2),
    image VARCHAR(255)
);
------------------------------------------------------------
<!-- And then Insert This table to Work On This Section  -->
------------------------------------------------------------
INSERT INTO products (name, price, image) VALUES
('Paracetamol', 50, 'para.jpg'),
('Vitamin C', 120, 'vitc.jpg'),
('Cough Syrup', 95, 'syrup.jpg'),
('Antibiotic Capsules', 180, 'capsule.jpg'),
('Pain Relief Gel', 210, 'gel.jpg'),
('Multivitamin', 300, 'multi.jpg'),
('Insulin', 450, 'insulin.jpg'),
('Bandage', 30, 'bandage.jpg'),
('Thermometer', 150, 'thermo.jpg'),
('Glucose Powder', 80, 'glucose.jpg');
------------------------------------------------------------
# Admin Drug DataBase To Update medicen Section 
CREATE TABLE drugs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    drug_name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    availability VARCHAR(20) NOT NULL,
    stock INT DEFAULT 0
);
## make a Register Data base FOr Sql 
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff','member') NOT NULL DEFAULT 'member',
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);




### All User Data Username And Passwords In Admin Only 
UserName            -               Passwords 
Spike               -               admin12@   (Doctor Id here )
Admin               -               admin12@  (Admin Id here )
Doc                 -               dco123@   (Staff Id here )
member              -               Member12@ (menber id here )