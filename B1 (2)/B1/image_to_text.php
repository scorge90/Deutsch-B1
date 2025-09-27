<?php
// image_to_text.php: Receives an image upload, sends it to OCR.space API, returns extracted text as JSON
header('Content-Type: application/json');

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'error' => 'No image uploaded or upload error.']);
    exit;
}

// OCR.space API endpoint and key (free tier, no key required, but you can add one for higher limits)
$api_url = 'https://api.ocr.space/parse/image';
$api_key = '';

// Prepare POST fields
$post_fields = [
    'file' => new CURLFile($_FILES['image']['tmp_name'], $_FILES['image']['type'], $_FILES['image']['name']),
    'language' => $_POST['language'] ?? 'ger', // Default to German
    'isOverlayRequired' => 'false',
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'apikey: ' . $api_key
]);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo json_encode(['success' => false, 'error' => 'Curl error: ' . curl_error($ch)]);
    curl_close($ch);
    exit;
}
curl_close($ch);

$data = json_decode($response, true);
if (isset($data['ParsedResults'][0]['ParsedText'])) {
    echo json_encode(['success' => true, 'text' => $data['ParsedResults'][0]['ParsedText']]);
} else {
    $error = $data['ErrorMessage'] ?? 'OCR failed.';
    echo json_encode(['success' => false, 'error' => $error]);
} 