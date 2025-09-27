<?php
session_start();

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_text = trim($_POST['student_text'] ?? '');
    $template_letter = $_POST['template_letter'] ?? '';
    $template_key = $_POST['template_key'] ?? '';

    // Validate input
    if (empty($student_text)) {
        $_SESSION['error'] = 'Bitte geben Sie einen Text ein.';
        header('Location: index.php');
        exit;
    }

    if (empty($template_letter)) {
        $_SESSION['error'] = 'Bitte wählen Sie einen Brief aus.';
        header('Location: index.php');
        exit;
    }

    // Save data to input.json
    $input_data = [
        'template_letter' => $template_letter,
        'student_text' => $student_text,
        'template_key' => $template_key
    ];
    
    file_put_contents('input.json', json_encode($input_data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

    // Call Python web service instead of shell_exec
    $data = [
        'template_letter' => $template_letter,
        'student_text' => $student_text,
        'template_key' => $template_key
    ];
    
    $options = [
        'http' => [
            'header'  => "Content-type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data, JSON_UNESCAPED_UNICODE),
            'timeout' => 30
        ],
    ];
    
    $context = stream_context_create($options);
    $result = file_get_contents('http://localhost:5000/evaluate', false, $context);
    
    if ($result === false) {
        $_SESSION['error'] = 'Fehler bei der Verbindung zum Python-Service.';
        header('Location: index.php');
        exit;
    }
    
    $evaluation_data = json_decode($result, true);
        
        if ($evaluation_data && !isset($evaluation_data['error'])) {
            // Store results in session
            $_SESSION['result'] = [
                'student_text' => $student_text,
                'template_key' => $template_key,
                'data' => $evaluation_data
            ];
            // Extract the real JSON from the Gemini output
            if (isset($evaluation_data['candidates'][0]['content']['parts'][0]['text'])) {
                $text = $evaluation_data['candidates'][0]['content']['parts'][0]['text'];
            } elseif (isset($evaluation_data['text'])) {
                $text = $evaluation_data['text'];
            } else {
                $text = is_string($evaluation_data) ? $evaluation_data : json_encode($evaluation_data);
            }

            // Remove markdown code block if present
            if (strpos($text, '```json') !== false) {
                $text = preg_replace('/^```json\\s*/', '', $text);
                $text = preg_replace('/\\s*```$/', '', $text);
            }

            $eval = json_decode($text, true);

            $db_data = [
                'template_letter' => $template_letter,
                'student_text' => $student_text,
                'corrected_text' => $eval['corrected_text'] ?? '',
                'grades' => $eval['grades'] ?? [],
                'gesamtbewertung' => $eval['overall_evaluation_text'] ?? '',
                'detaillierte_bewertung' => '', // You can add more detail if needed
                'errors' => $eval['comments'] ?? []
            ];
            insert_evaluation($db_data);
        } else {
            $_SESSION['error'] = 'Fehler bei der Bewertung.';
        }
    } else {
        $_SESSION['error'] = 'Die Bewertung konnte nicht erstellt werden.';
    }

// Redirect back to index
header('Location: index.php');
exit;
?> 