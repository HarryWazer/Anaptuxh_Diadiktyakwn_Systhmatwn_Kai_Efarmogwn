<?php
// create_game.php

include 'db_connect.php';
header("Content-Type: application/json");

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method. Please use POST.");
    }

    // Ανάκτηση παικτών από την αίτηση POST
    $player1_id = intval($_POST['player1_id'] ?? 0);
    $player2_id = intval($_POST['player2_id'] ?? 0);

    if (empty($player1_id) || empty($player2_id)) {
        throw new Exception("Both player1_id and player2_id are required");
    }

    // Δημιουργία παιχνιδιού
    $sql = "INSERT INTO games (player1_id, player2_id, current_turn) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $player1_id, $player2_id, $player1_id);

    if (!$stmt->execute()) {
        throw new Exception("Failed to create game: " . $stmt->error);
    }

    $game_id = $stmt->insert_id; // Παίρνουμε το ID του παιχνιδιού που δημιουργήθηκε
    $stmt->close();

    // Αρχικοποίηση του board_state
    $width = 20;
    $height = 20;
    $cells = array_fill(0, $height, array_fill(0, $width, 0)); // Δημιουργούμε κενό ταμπλό

    $initialBoard = json_encode([
        "width" => $width,
        "height" => $height,
        "cells" => $cells,
        "corner_player2" => $player2_id
    ]);

    // Εισαγωγή board_state στη βάση
    $sqlBoard = "INSERT INTO board_state (game_id, board) VALUES (?, ?)";
    $stmtBoard = $conn->prepare($sqlBoard);
    $stmtBoard->bind_param("is", $game_id, $initialBoard);

    if (!$stmtBoard->execute()) {
        throw new Exception("Failed to initialize board: " . $stmtBoard->error);
    }

    $stmtBoard->close();

    // Επιστροφή επιτυχίας
    echo json_encode([
        "message" => "Game created successfully",
        "game_id" => $game_id
    ]);

} catch (Exception $e) {
    // Επιστροφή σφάλματος
    echo json_encode(["error" => $e->getMessage()]);
} finally {
    $conn->close();
}





