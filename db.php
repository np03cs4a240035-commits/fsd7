<?php
/* ===== Database Configuration ===== */
$host = "localhost";
$username = "NP03CS4A240035";
$password = "P6DvkRL08o";
$database = "NP03CS4A240035";


// $host = "localhost";
// $username = "root";
// $password = "";
// $database = "student_portal";

/* ===== Create Connection ===== */
$conn = new mysqli($host, $username, $password, $database);

/* ===== Check Connection ===== */
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

/* ===== Optional: Set Charset ===== */
$conn->set_charset("utf8");
?>
