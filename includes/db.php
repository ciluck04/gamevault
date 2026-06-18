<?php
// Dane do połączenia z bazą MySQL (XAMPP: użytkownik root, brak hasła)
$host = 'localhost';
$dbname = 'gamevault';
$username = 'root';
$password = '';

// PDO - bezpieczny sposób łączenia z bazą, pozwala na prepared statements
// (chronią przed SQL Injection)
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

// Błędy SQL będą rzucane jako wyjątki - łatwiej je wykryć i debugować
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>