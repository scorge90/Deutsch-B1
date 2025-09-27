<?php
// db.php: MySQL storage for B1 Textkorrektur evaluations (single table)

// Set your MySQL credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'b1_evaluations');
define('DB_USER', 'root'); // or your MySQL username
define('DB_PASS', '');     // or your MySQL password

function get_db_connection() {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $db = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    return $db;
}

function insert_evaluation($data) {
    $db = get_db_connection();
    $stmt = $db->prepare('INSERT INTO evaluations (template_letter, student_text, corrected_text, inhalt, stil, grammatik, wortschatz, gesamtnote, gesamtbewertung, detaillierte_bewertung, errors_json) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $data['template_letter'],
        $data['student_text'],
        $data['corrected_text'],
        $data['grades']['Inhalt'],
        $data['grades']['Stil'],
        $data['grades']['Grammatik'],
        $data['grades']['Wortschatz'],
        $data['grades']['Gesamtnote'],
        $data['gesamtbewertung'],
        $data['detaillierte_bewertung'],
        json_encode($data['errors'], JSON_UNESCAPED_UNICODE)
    ]);
    return $db->lastInsertId();
}

function insert_proposed($data) {
    $db = get_db_connection();
    $stmt = $db->prepare('INSERT INTO proposed (template_letter, student_text, corrected_text, inhalt, stil, grammatik, wortschatz, gesamtnote, gesamtbewertung, detaillierte_bewertung, errors_json, proposed_comments) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $data['template_letter'],
        $data['student_text'],
        $data['corrected_text'],
        $data['inhalt'],
        $data['stil'],
        $data['grammatik'],
        $data['wortschatz'],
        $data['gesamtnote'],
        $data['gesamtbewertung'],
        $data['detaillierte_bewertung'],
        $data['errors_json'],
        $data['proposed_comments']
    ]);
    return $db->lastInsertId();
} 