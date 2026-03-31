/* ============================================
   AI CONTENT REPHRASER - JAVASCRIPT
   ============================================ */

// ============================================
// DOCUMENT READY
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// ============================================
// APP INITIALIZATION
// ============================================
function initializeApp() {
    // Get DOM Elements
    const inputText = document.getElementById('inputText');
    const outputText = document.getElementById('outputText');
    const rephraseBtn = document.getElementById('rephraseBtn');
    const clearBtn = document.getElementById('clearBtn');
    const copyBtn = document.getElementById('copyBtn');
    const toneSelect = document.getElementById('toneSelect');
    const themeToggle = document.getElementById('themeToggle');
    
    // Event Listeners
    inputText.addEventListener('input', updateStats);
    rephraseBtn.addEventListener('click', handleRephrase);
    clearBtn.addEventListener('click', handleClear);
    copyBtn.addEventListener('click', handleCopy);
    themeToggle.addEventListener('click', toggleTheme);
    
    // Initialize theme from localStorage
    initializeTheme();
}

// ============================================
// THEME TOGGLE FUNCTIONALITY
// ============================================
function initializeTheme() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        updateThemeIcon();
    }
}

function toggleTheme() {
    document.body.classList.toggle('dark-mode');
    const isDark = document.body.classList.contains('dark-mode');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    updateThemeIcon();
}

function updateThemeIcon() {
    const themeToggle = document.getElementById('themeToggle');
    const isDark = document.body.classList.contains('dark-mode');
    themeToggle.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
}

// ============================================
// UPDATE STATISTICS
// ============================================
function updateStats() {
    const inputText = document.getElementById('inputText');
    const text = inputText.value;
    
    // Character count
    const charCount = text.length;
    document.getElementById('charCount').textContent = charCount;
    document.getElementById('displayCharCount').textContent = charCount;
    
    // Word count
    const wordCount = text.trim() === '' ? 0 : text.trim().split(/\s+/).filter(word => word.length > 0).length;
    document.getElementById('wordCount').textContent = wordCount;
    
    // Disable button if no text
    const rephraseBtn = document.getElementById('rephraseBtn');
    rephraseBtn.disabled = text.trim() === '';
    
    // Check character limit
    if (charCount > 2000) {
        inputText.value = text.substring(0, 2000);
        document.getElementById('charCount').textContent = 2000;
        document.getElementById('displayCharCount').textContent = 2000;
        showToast('Maximum 2000 characters allowed!', 'warning');
    }
}

// ============================================
// REPHRASE FUNCTION
// ============================================
async function handleRephrase() {
    const inputText = document.getElementById('inputText');
    const text = inputText.value.trim();
    const tone = document.getElementById('toneSelect').value;
    const rephraseBtn = document.getElementById('rephraseBtn');
    
    // Validation
    if (!text) {
        showToast('Please enter some text to rephrase!', 'error');
        return;
    }
    
    // Show loading state
    rephraseBtn.disabled = true;
    showLoading(true);
    
    try {
        // Send request to backend API
        const response = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'rephrase',
                text: text,
                tone: tone
            })
        });
        
        // Parse response
        const data = await response.json();
        
        if (data.success) {
            displayOutput(data.rephrased_text);
            showToast('Content rephrased successfully!', 'success');
        } else {
            showToast(data.message || 'Failed to rephrase content. Please try again.', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('An error occurred. Please check your API key and try again.', 'error');
    } finally {
        // Hide loading state
        showLoading(false);
        rephraseBtn.disabled = false;
    }
}

// ============================================
// DISPLAY OUTPUT
// ============================================
function displayOutput(rephasedText) {
    const outputText = document.getElementById('outputText');
    const outputSection = document.getElementById('outputSection');
    const emptyState = document.getElementById('emptyState');
    
    // Set output text
    outputText.value = rephasedText;
    
    // Show output section
    outputSection.classList.remove('d-none');
    emptyState.classList.add('d-none');
    
    // Add fade-in animation
    outputSection.classList.add('fade-in');
    
    // Update output statistics
    updateOutputStats(rephasedText);
}

// ============================================
// UPDATE OUTPUT STATISTICS
// ============================================
function updateOutputStats(text) {
    // Character count
    const charCount = text.length;
    document.getElementById('outputCharCount').textContent = charCount;
    
    // Word count
    const wordCount = text.trim() === '' ? 0 : text.trim().split(/\s+/).filter(word => word.length > 0).length;
    document.getElementById('outputWordCount').textContent = wordCount;
}

// ============================================
// COPY TO CLIPBOARD
// ============================================
async function handleCopy() {
    const outputText = document.getElementById('outputText');
    const copyBtn = document.getElementById('copyBtn');
    
    try {
        // Copy to clipboard
        await navigator.clipboard.writeText(outputText.value);
        
        // Visual feedback
        copyBtn.classList.add('copied');
        const originalText = copyBtn.innerHTML;
        copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        
        // Show toast
        showToast('Text copied to clipboard!', 'success');
        
        // Reset button after 2 seconds
        setTimeout(() => {
            copyBtn.classList.remove('copied');
            copyBtn.innerHTML = originalText;
        }, 2000);
    } catch (error) {
        console.error('Copy failed:', error);
        showToast('Failed to copy text. Please try again.', 'error');
    }
}

// ============================================
// CLEAR FUNCTION
// ============================================
function handleClear() {
    const inputText = document.getElementById('inputText');
    const outputSection = document.getElementById('outputSection');
    const emptyState = document.getElementById('emptyState');
    
    // Clear input
    inputText.value = '';
    
    // Reset stats
    document.getElementById('charCount').textContent = '0';
    document.getElementById('displayCharCount').textContent = '0';
    document.getElementById('wordCount').textContent = '0';
    
    // Hide output
    outputSection.classList.add('d-none');
    emptyState.classList.remove('d-none');
    
    // Disable rephrase button
    document.getElementById('rephraseBtn').disabled = true;
    
    // Focus on input
    inputText.focus();
    
    showToast('Content cleared!', 'info');
}

// ============================================
// LOADING INDICATOR
// ============================================
function showLoading(isLoading) {
    const loadingSpinner = document.getElementById('loadingSpinner');
    const outputSection = document.getElementById('outputSection');
    const emptyState = document.getElementById('emptyState');
    
    if (isLoading) {
        loadingSpinner.classList.remove('d-none');
        outputSection.classList.add('d-none');
        emptyState.classList.add('d-none');
    } else {
        loadingSpinner.classList.add('d-none');
    }
}

// ============================================
// TOAST NOTIFICATION
// ============================================
function showToast(message, type = 'info') {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    
    // Update message and styling
    toastMessage.textContent = message;
    
    // Update toast header innerHTML based on type
    const toastHeader = toast.querySelector('.toast-header');
    let icon = '';
    
    switch(type) {
        case 'success':
            icon = '<i class="fas fa-check-circle text-success"></i>';
            break;
        case 'error':
            icon = '<i class="fas fa-exclamation-circle text-danger"></i>';
            break;
        case 'warning':
            icon = '<i class="fas fa-warning text-warning"></i>';
            break;
        case 'info':
        default:
            icon = '<i class="fas fa-info-circle text-info"></i>';
            break;
    }
    
    toastHeader.innerHTML = `${icon} <strong class="me-auto">${type.charAt(0).toUpperCase() + type.slice(1)}</strong>
                             <button type="button" class="btn-close" data-bs-dismiss="toast"></button>`;
    
    // Show toast using Bootstrap
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
}

// ============================================
// KEYBOARD SHORTCUTS
// ============================================
document.addEventListener('keydown', function(event) {
    // Ctrl+Enter or Cmd+Enter to rephrase
    if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
        const inputText = document.getElementById('inputText');
        if (document.activeElement === inputText) {
            document.getElementById('rephraseBtn').click();
        }
    }
    
    // Ctrl+Shift+C to copy (when output is visible)
    if ((event.ctrlKey || event.metaKey) && event.shiftKey && event.key === 'C') {
        const outputSection = document.getElementById('outputSection');
        if (!outputSection.classList.contains('d-none')) {
            document.getElementById('copyBtn').click();
        }
    }
});

// ============================================
// PREVENT MULTIPLE SUBMISSIONS
// ============================================
let isSubmitting = false;

function setSubmitting(value) {
    isSubmitting = value;
}

// ============================================
// PAGE VISIBILITY HANDLER
// ============================================
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        console.log('User left the page');
    } else {
        console.log('User returned to the page');
    }
});

// ============================================
// ERROR BOUNDARY
// ============================================
window.addEventListener('error', function(event) {
    console.error('Global error:', event.error);
    showToast('An unexpected error occurred. Please refresh the page.', 'error');
});

// ============================================
// UNLOAD WARNING
// ============================================
window.addEventListener('beforeunload', function(event) {
    const inputText = document.getElementById('inputText').value;
    if (inputText.trim()) {
        event.preventDefault();
        event.returnValue = '';
    }
});

// ============================================
// PERFORMANCE OPTIMIZATION
// ============================================
// Debounce function for input events
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Apply debounce to updateStats
const debouncedUpdateStats = debounce(updateStats, 300);

// Console log for debugging
console.log('%cAI Content Rephraser v1.0', 'color: #6366f1; font-size: 16px; font-weight: bold;');
console.log('%cLoaded successfully!', 'color: #10b981; font-size: 12px;');
