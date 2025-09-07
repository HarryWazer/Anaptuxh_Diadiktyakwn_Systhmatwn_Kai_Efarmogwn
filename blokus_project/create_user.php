<?php
// Σύνδεση με τη βάση δεδομένων
include 'db_connect.php';
header("Content-Type: application/json");

// Έλεγχος μεθόδου HTTP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ανάκτηση του username από την αίτηση POST
    $username = $_POST['username'] ?? '';

    if (empty($username)) {
        // Επιστροφή μηνύματος λάθους αν το username είναι κενό
        echo json_encode(["error" => "Username is required"]);
        exit();
    }

    // Εισαγωγή χρήστη στη βάση δεδομένων
    $sql = "INSERT INTO users (username) VALUES ('$username')";
    if ($conn->query($sql) === TRUE) {
        // Επιτυχής δημιουργία χρήστη
        echo json_encode(["message" => "User created successfully", "user_id" => $conn->insert_id]);
    } else {
        // Σφάλμα κατά την εισαγωγή
        echo json_encode(["error" => $conn->error]);
    }
} else {
    // Μη υποστηριζόμενη μέθοδος HTTP
    echo json_encode(["error" => "Invalid request method. Please use POST."]);
}

$conn->close();
?>
