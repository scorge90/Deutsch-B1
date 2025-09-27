// Word counter functionality
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('student_text');
    const wordCountSpan = document.getElementById('wordCount');
    const wordCountDisplay = document.getElementById('wordCountDisplay');

    if (textarea && wordCountSpan) {
        // Function to count words
        function countWords(text) {
            if (!text || text.trim() === '') {
                return 0;
            }
            // Split by whitespace and filter out empty strings
            return text.trim().split(/\s+/).filter(word => word.length > 0).length;
        }

        // Function to update word count
        function updateWordCount() {
            const text = textarea.value;
            const wordCount = countWords(text);
            wordCountSpan.textContent = wordCount;
            
            // Change color based on word count
            if (wordCount < 40) {
                wordCountDisplay.style.color = '#e74c3c'; // Red for too few words
            } else if (wordCount < 80) {
                wordCountDisplay.style.color = '#f39c12'; // Orange for minimum
            } else {
                wordCountDisplay.style.color = '#27ae60'; // Green for good length
            }
        }

        // Add event listeners
        textarea.addEventListener('input', updateWordCount);
        textarea.addEventListener('paste', updateWordCount);
        textarea.addEventListener('keyup', updateWordCount);

        // Initial count
        updateWordCount();

        // Auto-resize textarea
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    }

    // Smooth scrolling to results when they appear
    const resultDiv = document.querySelector('.result');
    if (resultDiv) {
        resultDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}); 