<?php
// Σύνδεση με τη βάση δεδομένων
include 'db_connect.php';
header("Content-Type: application/json");

// Έλεγχος μεθόδου HTTP
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ανάκτηση του game_id από την αίτηση GET
    $game_id = intval($_GET['game_id'] ?? 0);

    if (empty($game_id)) {
        // Επιστροφή λάθους αν το game_id δεν είναι ορισμένο
        echo json_encode(["error" => "game_id is required"]);
        exit();
    }

    // Ανάκτηση κατάστασης παιχνιδιού
    $sql = "SELECT * FROM games WHERE id = $game_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Επιστροφή κατάστασης παιχνιδιού
        echo json_encode($result->fetch_assoc());
    } else {
        // Παιχνίδι δεν βρέθηκε
        echo json_encode(["error" => "Game not found"]);
    }
} else {
    // Μη υποστηριζόμενη μέθοδος HTTP
    echo json_encode(["error" => "Invalid request method. Please use GET."]);
}

$conn->close();
?>

