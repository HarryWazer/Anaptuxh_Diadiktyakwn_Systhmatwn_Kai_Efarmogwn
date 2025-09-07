<?php
// make_move.php (αναθεωρημένο)

// Σύνδεση με τη βάση δεδομένων (MySQLi)
include 'db_connect.php';
// Φόρτωση κώδικα κανόνων Blokus
include 'BlokusRules.php';

header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Έλεγχος μεθόδου HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Invalid request method. Please use POST."]);
    exit();
}

// Ανάκτηση δεδομένων από POST
$game_id   = intval($_POST['game_id']   ?? 0);
$player_id = intval($_POST['player_id'] ?? 0);
$move_data = $_POST['move_data']        ?? '';

if (empty($game_id) || empty($player_id) || empty($move_data)) {
    echo json_encode(["error" => "game_id, player_id, and move_data are required"]);
    exit();
}

// 1. Βρίσκουμε το παιχνίδι & ελέγχουμε αν υπάρχει
$game_query = "SELECT current_turn, player1_id, player2_id FROM games WHERE id = $game_id";
$game_result = $conn->query($game_query);
if ($game_result->num_rows === 0) {
    echo json_encode(["error" => "Game not found"]);
    exit();
}
$game = $game_result->fetch_assoc();

// Κάνουμε cast σε int (αποφεύγουμε το string vs int)
$actualCurrentTurn = (int)$game['current_turn'];
$actualPlayer1     = (int)$game['player1_id'];
$actualPlayer2     = (int)$game['player2_id'];

// 2. Έλεγχος σειράς παιξιάς
if ($actualCurrentTurn !== $player_id) {
    echo json_encode(["error" => "It's not your turn"]);
    exit();
}

// 3. Φόρτωση board_state
$boardStateSql = "SELECT board FROM board_state WHERE game_id = $game_id";
$boardRes = $conn->query($boardStateSql);
if ($boardRes->num_rows === 0) {
    echo json_encode(["error" => "Board state not found"]);
    exit();
}
$boardRow  = $boardRes->fetch_assoc();
$boardJson = $boardRow['board']; // π.χ. {"width":20,"height":20,"cells":[...]}
$boardData = json_decode($boardJson, true);

// 4. Ανάγνωση move_data ως JSON
$moveArray = json_decode($move_data, true);
/*
  Π.χ. {
    "piece"    : "P1",
    "rotation" : 90,
    "flip"     : 0,
    "x"        : 5,
    "y"        : 3
  }
*/

// 5. Έλεγχος εγκυρότητας (Blokus rules)
$rules = new BlokusRules();
$isValid = $rules->validateMove($boardData, $moveArray, $player_id, $conn, $game_id);

if (!$isValid) {
    echo json_encode(["error" => "Invalid move (Blokus rules)"]);
    exit();
}

// --------- Αν είναι έγκυρη κίνηση: ---------

// (α) Ενημέρωση του πίνακα moves (log κίνησης)
$moveSql = "INSERT INTO moves (game_id, player_id, move_data) VALUES (?,?,?)";
$stmt = $conn->prepare($moveSql);
$stmt->bind_param("iis", $game_id, $player_id, $move_data);
$stmt->execute();
$stmt->close();

// (β) Ενημέρωση του board (cells) => Τα τετραγωνάκια που καλύπτει το piece
// Για ευκολία: εφαρμόζουμε εκ νέου rotation/flip & μετατόπιση όπως κάναμε στο validate
$coordsTransformed = $rules->applyRotationAndFlip($rules->getShapeCoordinates($moveArray['piece']), 
                                                  $moveArray['rotation'], 
                                                  $moveArray['flip']);
$placedCoords = [];
foreach ($coordsTransformed as $c) {
    $placedCoords[] = [
        'x' => $moveArray['x'] + $c['x'],
        'y' => $moveArray['y'] + $c['y']
    ];
}

// Γεμίζουμε τα cells
foreach ($placedCoords as $p) {
    $boardData['cells'][$p['y']][$p['x']] = $player_id;
}

// Μετατρέπουμε ξανά σε JSON & κάνουμε UPDATE τη board_state
$newBoardJson = json_encode($boardData);
$updateBoardSql = "UPDATE board_state SET board=? WHERE game_id=?";
$stmt2 = $conn->prepare($updateBoardSql);
$stmt2->bind_param("si", $newBoardJson, $game_id);
$stmt2->execute();
$stmt2->close();

// (γ) Προαιρετικά: Σημειώνουμε ότι το piece χρησιμοποιήθηκε. 
// π.χ. UPDATE player_pieces SET used=1 WHERE game_id=? AND player_id=? AND piece_id=?

// (δ) Αλλάζουμε current_turn => στον άλλον παίκτη
$newTurn = ($actualPlayer1 === $player_id) ? $actualPlayer2 : $actualPlayer1;
$conn->query("UPDATE games SET current_turn = $newTurn WHERE id = $game_id");

// (ε) Προαιρετικά: Έλεγχος deadlock/ completed => Αφήνεται στον αναγνώστη

echo json_encode(["message" => "Move added successfully"]);

// ---------------------------------------------------
$conn->close();



