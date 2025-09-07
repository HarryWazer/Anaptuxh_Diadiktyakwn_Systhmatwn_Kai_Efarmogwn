Blokus Game Project 

Περιγραφή 

Το Blokus Game Project είναι μια διαδικτυακή εφαρμογή που επιτρέπει σε δύο παίκτες να παίξουν το δημοφιλές παιχνίδι Blokus. Ο στόχος είναι να τοποθετήσουν τα κομμάτια τους στο ταμπλό σύμφωνα με τους κανόνες του παιχνιδιού: 

Τα κομμάτια πρέπει να αγγίζουν ένα άλλο κομμάτι του ίδιου παίκτη μέσω γωνίας (corner contact). 

Δεν επιτρέπεται η πλευρική επαφή (side contact) με κομμάτια του ίδιου παίκτη. 

Κάθε παίκτης ξεκινά από μία συγκεκριμένη γωνία του ταμπλό. 

Τα κομμάτια δεν μπορούν να επικαλύπτονται ή να βγαίνουν εκτός ορίων. 

Η εφαρμογή περιλαμβάνει λειτουργικότητα για δημιουργία χρηστών, εκκίνηση παιχνιδιών, και καταγραφή κινήσεων. 

http://localhost/blokus_project/ 

( το link με το URL του project.) 

API Αναλυτικά 

 

1. create_user.php 

Σκοπός 

Δημιουργεί έναν νέο χρήστη στο σύστημα. 

Παράμετροι 

username (string): Το όνομα χρήστη. 

Παράδειγμα Χρήσης 

bash 

Copy code 

curl -X POST -F "username=Alice" http://localhost/blokus_project/create_user.php 
 

Αποτελέσματα 

Επιτυχία: 

json 

Copy code 

{"message":"User created successfully","user_id":<ID>} 
 

Αποτυχία: 

json 

Copy code 

{"error":"<Error Message>"} 
 

 

2. create_game.php 

Σκοπός 

Δημιουργεί ένα νέο παιχνίδι ανάμεσα σε δύο παίκτες. 

Παράμετροι 

player1_id (int): Το ID του πρώτου παίκτη. 

player2_id (int): Το ID του δεύτερου παίκτη. 

Παράδειγμα Χρήσης 

bash 

Copy code 

curl -X POST -F "player1_id=30" -F "player2_id=32" http://localhost/blokus_project/create_game.php 
 

Αποτελέσματα 

Επιτυχία: 

json 

Copy code 

{"message":"Game created successfully","game_id":<ID>} 
 

Αποτυχία: 

json 

Copy code 

{"error":"<Error Message>"} 
 

Το αρχείο αυτό επίσης: 

Δημιουργεί το αρχικό ταμπλό (board_state) στη βάση δεδομένων. 

Καθορίζει τις γωνίες εκκίνησης για τους δύο παίκτες. 

 

3. make_move.php 

Σκοπός 

Καταγράφει μια νέα κίνηση σε ένα παιχνίδι, αφού πρώτα ελέγξει αν είναι έγκυρη. 

Παράμετροι 

game_id (int): Το ID του παιχνιδιού. 

player_id (int): Το ID του παίκτη που κάνει την κίνηση. 

move_data (JSON): Οι λεπτομέρειες της κίνησης: 

piece: Το κομμάτι που παίζει, π.χ., "P1". 

rotation: Περιστροφή του κομματιού σε μοίρες (0, 90, 180, 270). 

flip: Αν είναι κατοπτρισμένο (0 = όχι, 1 = ναι). 

x, y: Συντεταγμένες τοποθέτησης. 

Παράδειγμα Χρήσης 

bash 

Copy code 

curl -X POST -F "game_id=31" -F "player_id=30" -F "move_data={\"piece\":\"P1\",\"rotation\":0,\"flip\":0,\"x\":0,\"y\":0}" http://localhost/blokus_project/make_move.php 
 

Αποτελέσματα 

Επιτυχία: 

json 

Copy code 

{"message":"Move added successfully"} 
 

Αποτυχία: 

json 

Copy code 

{"error":"<Error Message>"} 
 

Το αρχείο καλεί το BlokusRules.php για να ελέγξει την εγκυρότητα της κίνησης. 

4. update_board.php 

Σκοπός 

Ενημερώνει την κατάσταση του ταμπλό (board state) στη βάση δεδομένων αφού γίνει μια έγκυρη κίνηση. 

Παράμετροι 

game_id (int): Το ID του παιχνιδιού που ενημερώνεται. 

board (JSON): Το ενημερωμένο ταμπλό. Περιλαμβάνει: 

width: Πλάτος του ταμπλό. 

height: Ύψος του ταμπλό. 

cells: Πίνακας με τις καταστάσεις κάθε κελιού (0 = κενό, 1 = Παίκτης 1, 2 = Παίκτης 2, κ.λπ.). 

corner_player2: Η γωνία εκκίνησης για τον Παίκτη 2. 

Παράδειγμα Χρήσης 

bash 

Copy code 

curl -X POST -F "game_id=31" -F "board={\"width\":20,\"height\":20,\"cells\":[...],\"corner_player2\":32}" http://localhost/blokus_project/update_board.php 
 

Υλοποίηση 

Το αρχείο: 

Παίρνει το game_id και το νέο board από το αίτημα. 

Ενημερώνει τη βάση δεδομένων με τη νέα κατάσταση του ταμπλό. 

Επιστρέφει μήνυμα επιτυχίας ή αποτυχίας. 

Αποτελέσματα 

Επιτυχία: 

json 

Copy code 

{"message":"Board updated successfully"} 
 

Αποτυχία: 

json 

Copy code 

{"error":"<Error Message>"} 
 

 

5. get_game_status.php 

Σκοπός 

Επιστρέφει την τρέχουσα κατάσταση ενός παιχνιδιού, περιλαμβάνοντας το ταμπλό, τον παίκτη που παίζει τώρα και το ιστορικό κινήσεων. 

Παράμετροι 

game_id (int): Το ID του παιχνιδιού. 

Παράδειγμα Χρήσης 

bash 

Copy code 

curl -X GET "http://localhost/blokus_project/get_game_status.php?game_id=31" 
 

Υλοποίηση 

Το αρχείο: 

Παίρνει το game_id από το αίτημα. 

Ερωτά τη βάση δεδομένων για την τρέχουσα κατάσταση του παιχνιδιού. 

Επιστρέφει τις παρακάτω πληροφορίες: 

id: Το ID του παιχνιδιού. 

player1_id και player2_id: Τα IDs των παικτών. 

status: Κατάσταση του παιχνιδιού (in_progress, completed, κ.λπ.). 

current_turn: Το ID του παίκτη που έχει τη σειρά του. 

created_at: Η ημερομηνία δημιουργίας του παιχνιδιού. 

board_state: Το τρέχον ταμπλό, περιλαμβάνοντας το width, height, cells, και corner_player2. 

Αποτελέσματα 

Επιτυχία: 

json 

Copy code 

{ 
  "id": "31", 
  "player1_id": "30", 
  "player2_id": "32", 
  "status": "in_progress", 
  "current_turn": "30", 
  "created_at": "2025-01-01 12:00:00", 
  "board_state": { 
    "width": 20, 
    "height": 20, 
    "cells": [...], 
    "corner_player2": 32 
  } 
} 
 

Αποτυχία: 

json 

Copy code 

{"error":"<Error Message>"} 
 

 

6. db_connect.php 

Σκοπός 

Εγκαθιστά σύνδεση με τη βάση δεδομένων και παρέχει αυτόματη διαχείριση αποσφαλμάτων. 

Υλοποίηση 

Αυτό το αρχείο περιλαμβάνει κώδικα για τη δημιουργία μιας σύνδεσης MySQL, χρησιμοποιώντας αντικείμενο mysqli: 

php 

Copy code 

<?php 
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "blokus_db"; 
 
$conn = new mysqli($servername, $username, $password, $dbname); 
 
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
} 
?> 
 

Σημεία Χρήσης 

Το αρχείο περιλαμβάνεται σε όλα τα υπόλοιπα αρχεία PHP του API, επιτρέποντας την πρόσβαση στη βάση δεδομένων χωρίς επανάληψη του κώδικα. 

7. BlokusRules.php 

Σκοπός 

Περιγράφει τους κανόνες του παιχνιδιού και παρέχει μεθόδους για την επαλήθευση των κινήσεων. 

Σημαντικές Μέθοδοι 

validateMove 

Ελέγχει αν μια κίνηση είναι έγκυρη. 

Ελέγχει για: 

Γωνιακή κάλυψη στην πρώτη κίνηση (checkCoversCorner). 

Επικάλυψη κομματιών (checkOverlap). 

Επαφή μέσω γωνίας με άλλα κομμάτια του ίδιου παίκτη (checkCornerContact). 

Όρια του ταμπλό (checkInBounds). 

checkCoversCorner 

Βεβαιώνεται ότι η πρώτη κίνηση καλύπτει τη γωνία εκκίνησης. 

checkCornerContact 

Ελέγχει αν το κομμάτι έχει διαγώνια επαφή με άλλα κομμάτια του ίδιου παίκτη. 

checkInBounds 

Ελέγχει αν η κίνηση είναι εντός των ορίων του ταμπλό. 

checkOverlap 

Ελέγχει αν η κίνηση επικαλύπτεται με ήδη τοποθετημένα κομμάτια. 

Σημαντικότητα 

Το αρχείο αυτό αποτελεί τον πυρήνα του συστήματος κανόνων, διασφαλίζοντας τη νομιμότητα των κινήσεων. 

 

Εγκατάσταση 

Προαπαιτούμενα 

PHP >= 8.0 

MySQL >= 5.7 

Apache ή άλλο web server (π.χ. XAMPP) 

Βήματα Εγκατάστασης 

Κλωνοποιήστε το αποθετήριο: 

bash 

Copy code 

git clone https://github.com/username/blokus_project.git 
 

Εισάγετε το αρχείο blokus_db.sql στη βάση δεδομένων σας. 

Ενημερώστε τα στοιχεία σύνδεσης στο αρχείο db_connect.php: 

php 

Copy code 

$conn = new mysqli('localhost', 'root', 'password', 'blokus_db'); 
 

Εκκινήστε τον τοπικό server (π.χ. μέσω XAMPP). 

 Συγγραφέας 

Όνομα: [ΚΩΤΣΗΣ ΧΑΡΙΛΑΟΣ ] 

Α.Μ: 2019090 

Email: [xariskts1@hotmail.com] 

GitHub: [https://github.com/HarryWazer] 

 