<?php
// db.php - conexión simple a MySQL (XAMPP)

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";           // en XAMPP por defecto está vacío
$DB_NAME = "nutriado";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die(" Error de conexión: " . $conn->connect_error);
}

// Opcional para debug:
// echo " Conexión OK";
?>
