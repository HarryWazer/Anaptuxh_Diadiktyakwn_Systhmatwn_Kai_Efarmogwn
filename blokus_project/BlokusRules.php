<?php
/**
 * BlokusRules.php
 *
 * Περιλαμβάνει συναρτήσεις/κλάσεις για τον έλεγχο εγκυρότητας
 * των κινήσεων Blokus:
 *   - Έλεγχος αν τοποθετείται εντός board
 *   - Μη επικαλύψεις
 *   - Corner contact (διαγώνια)
 *   - Απαγόρευση side-contact
 *   - Έλεγχος πρώτης κίνησης στο "corner"
 *   - κ.λπ.
 */

class BlokusRules
{
    public function validateMove($boardData, $move, $playerId, $conn, $gameId)
    {
        $pieceId = $move['piece'];
    
        // 1. Έλεγχος αν το κομμάτι έχει ήδη χρησιμοποιηθεί
        if ($this->hasPieceBeenUsed($conn, $playerId, $pieceId, $gameId)) {
            error_log("Piece $pieceId has already been used by player $playerId.");
            return false;
        }
    
        // 2. Παίρνουμε τις συντεταγμένες του κομματιού
        $baseCoords = $this->getShapeCoordinates($pieceId);
        if (!$baseCoords) {
            error_log("Piece $pieceId does not exist.");
            return false;
        }
    
        // 3. Εφαρμόζουμε rotation/flip
        $coordsTransformed = $this->applyRotationAndFlip($baseCoords, $move['rotation'], $move['flip']);
    
        // 4. Μετατόπιση στο board
        $placedCoords = [];
        foreach ($coordsTransformed as $c) {
            $placedCoords[] = [
                'x' => $move['x'] + $c['x'],
                'y' => $move['y'] + $c['y']
            ];
        }
    
        // 5. Έλεγχος αν είναι η πρώτη κίνηση
        $isFirstMove = $this->isFirstMove($conn, $gameId, $playerId);
        if ($isFirstMove) {
            if (!$this->checkCoversCorner($boardData, $placedCoords, $playerId)) {
                error_log("First move does not cover the corner for player $playerId. Coords: " . json_encode($placedCoords));
                return false;
            }
        }
    
        // 6. Έλεγχος ορίων του πίνακα
        if (!$this->checkInBounds($boardData, $placedCoords)) {
            error_log("Move is out of bounds. Coords: " . json_encode($placedCoords));
            return false;
        }
    
        // 7. Έλεγχος αν υπάρχει επικάλυψη
        if ($this->checkOverlap($boardData, $placedCoords)) {
            error_log("Move overlaps with existing pieces. Coords: " . json_encode($placedCoords));
            return false;
        }
    
        // 8. Έλεγχος corner-contact
        if (!$this->checkCornerContact($boardData, $placedCoords, $playerId, $isFirstMove)) {
            error_log("Move does not have corner contact for player $playerId. Coords: " . json_encode($placedCoords));
            return false;
        }
    
        // Όλα πέρασαν
        return true;
    }
    

    private function hasPieceBeenUsed($conn, $playerId, $pieceId, $gameId)
    {
        return false; // Για επίδειξη, το αφήνουμε false
    }
    //Αναλαμβάνει να επιστρέψει τις συντεταγμένες ενός κομματιού (piece) με βάση το ID του
    public function getShapeCoordinates($pieceId)
    {
        $shapes = [
            "P1" => [["x" => 0, "y" => 0]],
            "P2" => [["x" => 0, "y" => 0], ["x" => 1, "y" => 0]],
        ];
        return $shapes[$pieceId] ?? null;
    }
    //Εφαρμόζει περιστροφή (rotation) και αναστροφή (flip) στις συντεταγμένες ενός κομματιού.
    public function applyRotationAndFlip($coords, $rotation, $flip)
    {
        $rotated = $this->applyRotation($coords, $rotation);
        if ($flip) {
            $rotated = $this->applyFlip($rotated);
        }
        return $rotated;
    }
    //Εφαρμόζει περιστροφή στις συντεταγμένες
    private function applyRotation($coords, $angle)
    {
        $out = [];
        foreach ($coords as $c) {
            $x = $c['x'];
            $y = $c['y'];
            switch ($angle) {
                case 90:
                    $out[] = ['x' => $y, 'y' => -$x];
                    break;
                case 180:
                    $out[] = ['x' => -$x, 'y' => -$y];
                    break;
                case 270:
                    $out[] = ['x' => -$y, 'y' => $x];
                    break;
                default:
                    $out[] = ['x' => $x, 'y' => $y];
            }
        }
        return $out;
    }
    //Εφαρμόζει αναστροφή στις συντεταγμένες
    private function applyFlip($coords)
    {
        $out = [];
        foreach ($coords as $c) {
            $out[] = ['x' => -$c['x'], 'y' => $c['y']];
        }
        return $out;
    }
    //Ελέγχει αν είναι η πρώτη κίνηση του παίκτη
    private function isFirstMove($conn, $gameId, $playerId)
    {
        $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM moves WHERE game_id=? AND player_id=?");
        $stmt->bind_param("ii", $gameId, $playerId);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return ($res['cnt'] == 0);
    }
    //Ελέγχει αν η πρώτη κίνηση καλύπτει τη γωνία του παίκτη
    private function checkCoversCorner($boardData, $coords, $playerId)
    {
        $cornerX = 0;
        $cornerY = 0;

        if (!isset($boardData['corner_player2'])) {
            $boardData['corner_player2'] = 2;
        }

        if ($playerId == $boardData['corner_player2']) {
            $cornerX = $boardData['width'] - 1;
            $cornerY = $boardData['height'] - 1;
        }

        error_log("Player $playerId: Expected corner at ($cornerX, $cornerY)");
        error_log("Player $playerId: Checking coordinates: " . json_encode($coords));

        foreach ($coords as $c) {
            if ($c['x'] == $cornerX && $c['y'] == $cornerY) {
                error_log("Player $playerId successfully covers the corner at ($cornerX, $cornerY).");
                return true;
            }
        }

        error_log("Player $playerId does NOT cover their corner. Expected at ($cornerX, $cornerY).");
        return false;
    }
    //Ελέγχει αν οι συντεταγμένες του κομματιού βρίσκονται εντός του πίνακα
    private function checkInBounds($boardData, $coords)
    {
        $w = $boardData['width'];
        $h = $boardData['height'];
        foreach ($coords as $c) {
            if ($c['x'] < 0 || $c['x'] >= $w || $c['y'] < 0 || $c['y'] >= $h) {
                return false;
            }
        }
        return true;
    }
    //Ελέγχει αν το κομμάτι επικαλύπτει υπάρχοντα κομμάτια στον πίνακα
    private function checkOverlap($boardData, $coords)
{
    $cells = $boardData['cells'];
    foreach ($coords as $c) {
        if ($cells[$c['y']][$c['x']] != 0) {
            error_log("Overlap detected at ({$c['x']}, {$c['y']}).");
            return true;
        }
    }
    return false;
}
    //Ελέγχει αν υπάρχει διαγώνια επαφή με άλλο κομμάτι του ίδιου παίκτη
    private function checkCornerContact($boardData, $coords, $playerId, $isFirstMove = false)
{
    $w = $boardData['width'];
    $h = $boardData['height'];
    $cells = $boardData['cells'];

    // Αν είναι η πρώτη κίνηση, παρακάμπτουμε την απαίτηση διαγώνιας επαφής
    if ($isFirstMove) {
        return true; // Δεν απαιτείται corner contact στην πρώτη κίνηση
    }

    $hasCornerContact = false;

    // offsets: πλευρικά
    $sideOffsets = [[-1, 0], [1, 0], [0, -1], [0, 1]];
    // διαγώνια
    $diagOffsets = [[-1, -1], [1, -1], [-1, 1], [1, 1]];

    foreach ($coords as $c) {
        $x = $c['x'];
        $y = $c['y'];

        // Έλεγχος side-contact με τον ίδιο player
        foreach ($sideOffsets as $ofs) {
            $sx = $x + $ofs[0];
            $sy = $y + $ofs[1];
            if ($sx >= 0 && $sx < $w && $sy >= 0 && $sy < $h) {
                if ($cells[$sy][$sx] == $playerId) {
                    return false; // Side-contact με δικό του κομμάτι => παράνομο
                }
            }
        }

        // Έλεγχος διαγώνιας επαφής
        foreach ($diagOffsets as $ofs) {
            $dx = $x + $ofs[0];
            $dy = $y + $ofs[1];
            if ($dx >= 0 && $dx < $w && $dy >= 0 && $dy < $h) {
                if ($cells[$dy][$dx] == $playerId) {
                    $hasCornerContact = true;
                }
            }
        }
    }

    return $hasCornerContact; // Πρέπει να είναι true για να ισχύει
}

}


