<?php
header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if ($input && isset($input['template_letter']) && isset($input['student_text'])) {
    // Prepare input data
    $input_data = [
        'template_letter' => trim($input['template_letter']),
        'student_text' => trim($input['student_text'])
    ];
    
    // Add timestamp for debugging
    $input_data['last_updated'] = date('Y-m-d H:i:s');
    
    try {
        // Save to input.json
        $result = file_put_contents('input.json', json_encode($input_data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        
        if ($result !== false) {
            echo json_encode([
                'success' => true, 
                'message' => 'input.json updated successfully',
                'word_count' => str_word_count($input_data['student_text']),
                'timestamp' => $input_data['last_updated']
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to write to file']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input data']);
}
?> 