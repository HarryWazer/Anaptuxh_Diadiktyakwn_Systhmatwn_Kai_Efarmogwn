<?php
$servername = "127.0.0.1"; // Διεύθυνση του server
$username = "root";        // Όνομα χρήστη MySQL
$password = "";            // Κενός κωδικός MySQL
$dbname = "blokus_db";     // Όνομα της βάσης δεδομένων

// Δημιουργία σύνδεσης
$conn = new mysqli($servername, $username, $password, $dbname);

// Έλεγχος σύνδεσης
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
