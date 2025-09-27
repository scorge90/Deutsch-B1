function handleSubmit() {
    const input = document.getElementById('userInput');
    const value = input.value.trim();
    
    if (value) {
        console.log('Submitted value:', value);
        // Add your processing logic here
        input.value = ''; // Clear the input after submission
        
        // Reload the display area to show updated content
        loadDisplay();
    } else {
        alert('Please enter some text');
    }
}

function loadDisplay() {
    fetch('display.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('displayArea').innerHTML = data;
        })
        .catch(error => {
            console.error('Error loading display:', error);
        });
} 

// Real-time input.json updater
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('student_text');
    const select = document.querySelector('select[name="selected_letter"]');
    let currentTemplateLetter = '';
    
    // Function to get the current template letter from the page
    function getCurrentTemplateLetter() {
        const preElement = document.querySelector('pre');
        if (preElement) {
            const templateText = preElement.textContent.trim();
            console.log('Found template letter:', templateText.substring(0, 50) + '...');
            return templateText;
        }
        console.log('No template letter found on page');
        return '';
    }
    
    // Function to update input.json
    function updateInputJson() {
        const studentText = textarea.value.trim();
        const templateLetter = getCurrentTemplateLetter();
        
        // Only update if we have a template letter selected
        if (!templateLetter) {
            console.log('No template letter selected yet - skipping update');
            return;
        }
        
        // Don't update if student text is empty (unless template just changed)
        if (!studentText && !currentTemplateLetter) {
            console.log('No student text entered yet - skipping update');
            return;
        }
        
        const inputData = {
            template_letter: templateLetter,
            student_text: studentText
        };
        
        console.log('🔄 Updating input.json with student text:', studentText.substring(0, 30) + '...');
        
        // Send AJAX request to update input.json
        fetch('update_input.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(inputData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('✅ input.json updated successfully with', data.word_count, 'words');
                showStatus('✅ input.json aktualisiert (' + data.word_count + ' Wörter)', 'success');
            } else {
                console.error('❌ Failed to update input.json:', data.error);
                showStatus('❌ Fehler beim Aktualisieren: ' + data.error, 'error');
            }
        })
        .catch(error => {
            console.error('❌ Error updating input.json:', error);
            showStatus('❌ Netzwerkfehler beim Aktualisieren', 'error');
        });
    }
    
    // Update input.json when textarea changes (with debouncing)
    let textareaTimeout;
    textarea.addEventListener('input', function() {
        clearTimeout(textareaTimeout);
        updateDebugInfo(); // Update debug info immediately
        textareaTimeout = setTimeout(updateInputJson, 500); // Update after 0.5 seconds of no typing
    });
    
    // Update input.json when template letter changes
    select.addEventListener('change', function() {
        console.log('Template letter selection changed');
        // Wait a bit for the page to update with the new template
        setTimeout(() => {
            const newTemplateLetter = getCurrentTemplateLetter();
            if (newTemplateLetter && newTemplateLetter !== currentTemplateLetter) {
                currentTemplateLetter = newTemplateLetter;
                console.log('✅ Template letter updated to:', currentTemplateLetter.substring(0, 50) + '...');
                updateDebugInfo();
                updateInputJson();
            } else {
                console.log('❌ Template letter not found or unchanged');
                updateDebugInfo();
            }
        }, 500); // Increased delay to ensure page updates
    });
    
    // Initial update when page loads
    setTimeout(() => {
        currentTemplateLetter = getCurrentTemplateLetter();
        updateDebugInfo(); // Initial debug update
        if (textarea.value || currentTemplateLetter) {
            console.log('Initial update with template:', currentTemplateLetter);
            updateInputJson();
        }
    }, 100);
    
    // Function to show status messages
    function showStatus(message, type) {
        const statusDiv = document.getElementById('jsonStatus');
        const statusText = document.getElementById('statusText');
        
        if (statusDiv && statusText) {
            statusText.textContent = message;
            statusDiv.style.display = 'block';
            
            // Set background color based on type
            if (type === 'success') {
                statusDiv.style.backgroundColor = '#d4edda';
                statusDiv.style.color = '#155724';
                statusDiv.style.border = '1px solid #c3e6cb';
            } else if (type === 'error') {
                statusDiv.style.backgroundColor = '#f8d7da';
                statusDiv.style.color = '#721c24';
                statusDiv.style.border = '1px solid #f5c6cb';
            }
            
            // Hide after 3 seconds
            setTimeout(() => {
                statusDiv.style.display = 'none';
            }, 3000);
        }
    }
    
    // Function to update debug information
    function updateDebugInfo() {
        const debugText = document.getElementById('debugText');
        if (debugText) {
            const studentText = textarea.value.trim();
            const templateLetter = getCurrentTemplateLetter();
            const wordCount = studentText ? studentText.split(/\s+/).length : 0;
            
            debugText.innerHTML = `
                Template Letter: ${templateLetter ? '✅ Selected (' + templateLetter.substring(0, 30) + '...)' : '❌ None selected'}<br>
                Student Text: ${studentText ? '✅ ' + wordCount + ' words (' + studentText.substring(0, 30) + '...)' : '❌ Empty'}<br>
                Last Update: ${new Date().toLocaleTimeString()}
            `;
        }
    }
}); 