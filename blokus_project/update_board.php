<?php
// Σύνδεση με τη βάση δεδομένων
include 'db_connect.php';
header("Content-Type: application/json");

// Έλεγχος μεθόδου HTTP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ανάκτηση δεδομένων από την αίτηση POST
    $game_id = intval($_POST['game_id'] ?? 0);
    $board = $_POST['board'] ?? '';

    if (empty($game_id) || empty($board)) {
        // Επιστροφή λάθους αν λείπουν δεδομένα
        echo json_encode(["error" => "game_id and board are required"]);
        exit();
    }

    // Ενημέρωση ταμπλό
    $sql = "UPDATE board_state SET board = '$board' WHERE game_id = $game_id";
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["message" => "Board updated successfully"]);
    } else {
        echo json_encode(["error" => $conn->error]);
    }
} else {
    echo json_encode(["error" => "Invalid request method. Please use POST."]);
}

$conn->close();
?>
