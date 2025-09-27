<?php
// Get the evaluation data from session
$evaluation_data = $_SESSION['result']['data'] ?? null;
$student_text = $_SESSION['result']['student_text'] ?? '';

if (!$evaluation_data) {
    echo "<p>Keine Bewertungsdaten verfügbar.</p>";
    return;
}

// Extract the evaluation content from Gemini API response
$evaluation_content = null;

// Try different possible structures for the API response
if (isset($evaluation_data['candidates'][0]['content']['parts'][0]['text'])) {
    $text = $evaluation_data['candidates'][0]['content']['parts'][0]['text'];
} elseif (isset($evaluation_data['text'])) {
    $text = $evaluation_data['text'];
} else {
    // If it's already a JSON string, use it directly
    $text = is_string($evaluation_data) ? $evaluation_data : json_encode($evaluation_data);
}

// Remove markdown code blocks if present
if (strpos($text, '```json') !== false) {
    $text = preg_replace('/^```json\s*/', '', $text);
    $text = preg_replace('/\s*```$/', '', $text);
}

// Try to decode JSON
$evaluation_content = json_decode($text, true);

// If JSON decode failed, try to extract JSON from the text
if (!$evaluation_content && strpos($text, '{') !== false) {
    $start = strpos($text, '{');
    $end = strrpos($text, '}');
    if ($start !== false && $end !== false) {
        $json_part = substr($text, $start, $end - $start + 1);
        $evaluation_content = json_decode($json_part, true);
    }
}

// Debug: If still no content, show the raw data
if (!$evaluation_content) {
    echo "<div style='background: #f0f0f0; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
    echo "<h3>Debug: Raw Evaluation Data</h3>";
    echo "<pre>" . htmlspecialchars(print_r($evaluation_data, true)) . "</pre>";
    echo "<h3>Debug: Processed Text</h3>";
    echo "<pre>" . htmlspecialchars($text) . "</pre>";
    echo "</div>";
    return;
}
?>

<style>
/* Modern B1 Textkorrektur System - Enhanced Attractive Design */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');

:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    --danger-gradient: linear-gradient(135deg,rgb(255, 0, 76) 0%,rgb(239, 119, 119) 100%);
    --glass-bg: rgba(255, 255, 255, 0.1);
    --glass-border: rgba(255, 255, 255, 0.2);
    --shadow-light: 0 8px 32px rgba(31, 38, 135, 0.37);
    --shadow-medium: 0 15px 35px rgba(0, 0, 0, 0.1);
    --shadow-heavy: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    --border-radius: 20px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Enhanced Result Container Styles */
.result-container {
    font-family: 'Poppins', sans-serif;
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.overall-grade {
    background: var(--primary-gradient);
    color: white;
    padding: 32px;
    border-radius: 20px;
    text-align: center;
    margin: 24px 0;
    box-shadow: var(--shadow-heavy);
    position: relative;
    overflow: hidden;
}

.overall-grade::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: rotate 10s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.overall-score {
    font-size: 3.5rem;
    font-weight: 900;
    margin: 16px 0;
    text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    position: relative;
    z-index: 1;
}

.status {
    font-size: 1.3em;
    font-weight: 700;
    padding: 12px 24px;
    border-radius: 30px;
    display: inline-block;
    position: relative;
    z-index: 1;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: var(--shadow-light);
}

.passed {
    background: var(--success-gradient);
    color: white;
    animation: pulse 2s infinite;
}

.failed {
    background: var(--danger-gradient);
    color: white;
    animation: shake 0.5s ease-in-out;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.grades-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 24px 0;
}

.grade-item {
    background: rgba(255, 255, 255, 0.95);
    padding: 24px;
    border-radius: 16px;
    border: 1px solid rgba(0, 0, 0, 0.1);
    box-shadow: var(--shadow-light);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.grade-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--primary-gradient);
    transform: scaleY(0);
    transition: transform 0.3s ease;
}



.grade-label {
    font-weight: 600;
    color: #2d3748;
    font-size: 1.1em;
    margin-bottom: 8px;
}

.grade-score {
    font-size: 2rem;
    color: #2d3748;
    font-weight: 800;
}

.text-comparison {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin: 24px 0;
}

.text-box {
    background: rgba(255, 255, 255, 0.95);
    padding: 24px;
    border-radius: 16px;
    border: 1px solid rgba(0, 0, 0, 0.1);
    box-shadow: var(--shadow-light);
    transition: var(--transition);
}



.text-box h4 {
    margin-top: 0;
    color: #2d3748;
    font-size: 1.3em;
    font-weight: 600;
    margin-bottom: 16px;
}

.text-box p {
    color: #4a5568;
    line-height: 1.7;
}

.comments {
    background: rgba(255, 255, 255, 0.95);
    padding: 24px;
    border-radius: 16px;
    border: 1px solid rgba(0, 0, 0, 0.1);
    margin: 24px 0;
    box-shadow: var(--shadow-light);
}

.comment-item {
    margin-bottom: 20px;
    padding: 16px;
    background: rgba(102, 126, 234, 0.05);
    border-radius: 12px;
    border-left: 4px solid #667eea;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}



.original-text {
    color: #ff6b6b;
    font-weight: 600;
}

.corrected-text {
    color: #51cf66;
    font-weight: 600;
}

.evaluation-text {
    background: rgba(255, 255, 255, 0.95);
    padding: 28px;
    border-radius: 16px;
    border: 1px solid rgba(0, 0, 0, 0.1);
    white-space: pre-line;
    margin: 24px 0;
    box-shadow: var(--shadow-light);
    color: #4a5568;
    line-height: 1.8;
}

/* Enhanced Responsive Design */
@media (max-width: 768px) {
    .text-comparison {
        grid-template-columns: 1fr;
    }

    .grades-grid {
        grid-template-columns: 1fr;
    }

    .overall-score {
        font-size: 2.5rem;
    }
}
</style>

<div class="result-container">
    <!-- Overall Grade -->
    <div class="overall-grade">
        <h3>Gesamtbewertung</h3>
        <div class="overall-score"><?php echo $evaluation_content['grades']['Gesamtnote'] ?? '0'; ?>/40</div>
        <div class="status <?php echo (($evaluation_content['grades']['Gesamtnote'] ?? 0) >= 25) ? 'passed' : 'failed'; ?>">
            <?php echo (($evaluation_content['grades']['Gesamtnote'] ?? 0) >= 25) ? 'BESTANDEN' : 'NICHT BESTANDEN'; ?>
        </div>
    </div>

    <!-- Individual Grades -->
    <div class="grades-grid">
        <div class="grade-item">
            <div class="grade-label">Inhalt (Content)</div>
            <div class="grade-score"><?php echo $evaluation_content['grades']['Inhalt'] ?? '0'; ?>/10</div>
        </div>
        <div class="grade-item">
            <div class="grade-label">Stil (Style)</div>
            <div class="grade-score"><?php echo $evaluation_content['grades']['Stil'] ?? '0'; ?>/10</div>
        </div>
        <div class="grade-item">
            <div class="grade-label">Grammatik (Grammar)</div>
            <div class="grade-score"><?php echo $evaluation_content['grades']['Grammatik'] ?? '0'; ?>/10</div>
        </div>
        <div class="grade-item">
            <div class="grade-label">Wortschatz (Vocabulary)</div>
            <div class="grade-score"><?php echo $evaluation_content['grades']['Wortschatz'] ?? '0'; ?>/10</div>
        </div>
    </div>

    <!-- Text Comparison -->
    <div class="text-comparison">
        <div class="text-box">
            <h4>Ihr Originaltext</h4>
            <p><?php echo nl2br(htmlspecialchars($student_text)); ?></p>
        </div>
        <div class="text-box">
            <h4>Korrigierter Text</h4>
            <p><?php echo nl2br(htmlspecialchars($evaluation_content['corrected_text'] ?? '')); ?></p>
        </div>
    </div>

    <!-- Comments -->
    <?php if (!empty($evaluation_content['comments'])): ?>
    <div class="comments">
        <h3>Detaillierte Kommentare</h3>
        <?php foreach ($evaluation_content['comments'] as $comment): ?>
        <div class="comment-item">
            <div><strong>Original:</strong> <span class="original-text"><?php echo htmlspecialchars($comment['original'] ?? ''); ?></span></div>
            <div><strong>Korrigiert:</strong> <span class="corrected-text"><?php echo htmlspecialchars($comment['corrected'] ?? ''); ?></span></div>
            <div><strong>Kommentar:</strong> <?php echo htmlspecialchars($comment['comment'] ?? ''); ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Overall Evaluation -->
    <div class="evaluation-text">
        <h3>Detaillierte Bewertung</h3>
        <?php echo nl2br(htmlspecialchars($evaluation_content['overall_evaluation_text'] ?? '')); ?>
    </div>
</div>

<!-- Feedback Form -->
<div class="section" style="margin-top: 40px;">
    <h3>💬 Feedback zur Bewertung</h3>
    <form method="POST" action="submit_proposed.php">
        <input type="hidden" name="template_letter" value="<?= htmlspecialchars($evaluation_content['template_letter'] ?? '') ?>">
        <input type="hidden" name="student_text" value="<?= htmlspecialchars($evaluation_content['student_text'] ?? $student_text) ?>">
        <input type="hidden" name="corrected_text" value="<?= htmlspecialchars($evaluation_content['corrected_text'] ?? '') ?>">
        <input type="hidden" name="inhalt" value="<?= htmlspecialchars($evaluation_content['grades']['Inhalt'] ?? '') ?>">
        <input type="hidden" name="stil" value="<?= htmlspecialchars($evaluation_content['grades']['Stil'] ?? '') ?>">
        <input type="hidden" name="grammatik" value="<?= htmlspecialchars($evaluation_content['grades']['Grammatik'] ?? '') ?>">
        <input type="hidden" name="wortschatz" value="<?= htmlspecialchars($evaluation_content['grades']['Wortschatz'] ?? '') ?>">
        <input type="hidden" name="gesamtnote" value="<?= htmlspecialchars($evaluation_content['grades']['Gesamtnote'] ?? '') ?>">
        <input type="hidden" name="gesamtbewertung" value="<?= htmlspecialchars($evaluation_content['overall_evaluation_text'] ?? '') ?>">
        <input type="hidden" name="detaillierte_bewertung" value="<?= htmlspecialchars($evaluation_content['detaillierte_bewertung'] ?? '') ?>">
        <input type="hidden" name="errors_json" value='<?= htmlspecialchars(json_encode($evaluation_content['comments'] ?? []), ENT_QUOTES, 'UTF-8') ?>'>
        <label for="proposed_comments"><b>Sind Sie zufrieden mit der Bewertung? Was würden Sie verbessern? Schreiben Sie Ihre Noten und Kommentare.</b></label>
        <textarea name="proposed_comments" id="proposed_comments" rows="4" style="width:100%;margin-top:10px;" required></textarea>
        <button type="submit" style="margin-top:10px;">Feedback absenden</button>
    </form>
</div> 