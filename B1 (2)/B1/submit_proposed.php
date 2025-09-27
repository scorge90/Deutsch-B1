<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'template_letter' => $_POST['template_letter'] ?? '',
        'student_text' => $_POST['student_text'] ?? '',
        'corrected_text' => $_POST['corrected_text'] ?? '',
        'inhalt' => $_POST['inhalt'] ?? null,
        'stil' => $_POST['stil'] ?? null,
        'grammatik' => $_POST['grammatik'] ?? null,
        'wortschatz' => $_POST['wortschatz'] ?? null,
        'gesamtnote' => $_POST['gesamtnote'] ?? null,
        'gesamtbewertung' => $_POST['gesamtbewertung'] ?? '',
        'detaillierte_bewertung' => $_POST['detaillierte_bewertung'] ?? '',
        'errors_json' => $_POST['errors_json'] ?? '[]',
        'proposed_comments' => $_POST['proposed_comments'] ?? ''
    ];
    insert_proposed($data);
    $_SESSION['feedback_success'] = 'Vielen Dank für Ihr Feedback!';
}
header('Location: index.php');
exit; 