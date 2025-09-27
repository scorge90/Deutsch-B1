<?php
session_start();

// Load template letters from brief_aufgaben folder
$template_letters = [];
$folder_path = __DIR__ . '/brief_aufgaben/';

foreach (glob($folder_path . '*.txt') as $file_path) {
    $key = basename($file_path, '.txt');
    $content = file_get_contents($file_path);
    if ($content) {
        $template_letters[$key] = trim($content);
    }
}

// Get selected letter
$selected_letter_key = $_POST['selected_letter'] ?? '';
$selected_letter_text = $template_letters[$selected_letter_key] ?? '';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>B1 Textkorrektur</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>📝 B1 Textkorrektur</h1>

        <!-- Template Letter Selection -->
        <div class="section">
            <h2>📬 Wählen Sie einen Brief:</h2>
            <form method="post">
                <select name="selected_letter" onchange="this.form.submit()">
                    <option value="">-- Bitte wählen --</option>
                    <?php foreach ($template_letters as $key => $text): ?>
                        <option value="<?= htmlspecialchars($key) ?>" <?= ($selected_letter_key === $key) ? 'selected' : '' ?>>
                            <?= ucfirst(htmlspecialchars($key)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <?php if (!empty($selected_letter_text)): ?>
                <h3>📄 Template Brief:</h3>
                <div class="template-letter"><?= nl2br(htmlspecialchars($selected_letter_text)) ?></div>
            <?php endif; ?>
        </div>

        <!-- Student Text Input -->
        <?php if (!empty($selected_letter_text)): ?>
        <div class="section">
            <h2>✍️ Schreiben Sie Ihre Antwort:</h2>
            <form method="POST" action="process.php" id="evaluationForm">
                <textarea name="student_text" placeholder="Schreiben Sie hier Ihre Antwort..." required></textarea>
                <div class="word-count">Wörter: <span id="wordCount">0</span></div>
                
                <input type="hidden" name="template_letter" value="<?= htmlspecialchars($selected_letter_text) ?>">
                <input type="hidden" name="template_key" value="<?= htmlspecialchars($selected_letter_key) ?>">
                
                <button type="submit" id="submitBtn">🛠️ Brief korrigieren</button>
                
                <!-- Loading Bar -->
                <div id="loadingBar" class="loading-overlay" style="display: none;">
                    <div class="loading-modal">
                        <div class="loading-text">📊 Bewertung ist momentan verarbeitet...</div>
                        <div class="loading-gif">
                            <img src="https://media.tenor.com/2uyENRmiUt0AAAAC/coding.gif" alt="Loading..." style="max-width: 300px; border-radius: 16px; display: block; margin: 0 auto;" />
                        </div>
                        <div class="loading-progress">
                            <div class="loading-fill"></div>
                        </div>
                        <div class="loading-spinner"></div>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- Results Display -->
        <?php if (isset($_SESSION['result'])): ?>
            <div class="section">
                <h2>📊 Ergebnisse:</h2>
                <?php include 'display_output.php'; ?>
            </div>
            <?php unset($_SESSION['result']); ?>
        <?php endif; ?>
    </div>

    <script>
        // Word counter
        const textarea = document.querySelector('textarea[name="student_text"]');
        const wordCount = document.getElementById('wordCount');
        
        if (textarea && wordCount) {
            textarea.addEventListener('input', function() {
                const words = this.value.trim() ? this.value.trim().split(/\s+/).length : 0;
                wordCount.textContent = words;
            });
        }

        // Loading bar functionality
        const form = document.getElementById('evaluationForm');
        const submitBtn = document.getElementById('submitBtn');
        const loadingBar = document.getElementById('loadingBar');

        if (form && submitBtn && loadingBar) {
            form.addEventListener('submit', function(e) {
                // Show loading bar
                loadingBar.style.display = 'block';
                
                // Disable submit button to prevent multiple submissions
                submitBtn.disabled = true;
                submitBtn.textContent = '⏳ Verarbeitung...';
                submitBtn.style.opacity = '0.7';
                
                // Hide any previous results
                const resultsSection = document.querySelector('.section:last-child');
                if (resultsSection && resultsSection.querySelector('h2') && resultsSection.querySelector('h2').textContent.includes('Ergebnisse')) {
                    resultsSection.style.display = 'none';
                }
                
                // Form will submit normally, loading bar will stay visible until page reloads
            });
        }
    </script>
    <script src="script.js"></script>
</body>
</html>

