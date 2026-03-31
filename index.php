<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Content Rephraser - Rewrite Your Content Instantly</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-dark bg-gradient sticky-top shadow">
        <div class="container-lg">
            <span class="navbar-brand mb-0 h1">
                <i class="fas fa-magic"></i> AI Content Rephraser
            </span>
            <button class="btn btn-light theme-toggle" id="themeToggle" title="Toggle Dark/Light Mode">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container-lg py-5">
        <div class="row g-4 align-items-center">
            <!-- Left Section - Input -->
            <div class="col-lg-6">
                <div class="glass-card">
                    <h2 class="mb-4">
                        <i class="fas fa-pen"></i> Your Content
                    </h2>
                    
                    <!-- Input Textarea -->
                    <div class="mb-3">
                        <label for="inputText" class="form-label fw-semibold">Paste Your Text Here</label>
                        <textarea 
                            class="form-control input-field" 
                            id="inputText" 
                            placeholder="Enter the text you want to rephrase... (Max 2000 characters)"
                            rows="8"></textarea>
                        <small class="text-muted d-block mt-2">
                            <i class="fas fa-info-circle"></i> 
                            Characters: <span id="charCount">0</span> / 2000
                        </small>
                    </div>

                    <!-- Word Count & Character Count -->
                    <div class="row text-center mb-4">
                        <div class="col-6">
                            <div class="stat-box">
                                <h5 class="mb-1"><i class="fas fa-file-alt"></i></h5>
                                <p class="mb-0 stat-value" id="wordCount">0</p>
                                <small class="text-muted">Words</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <h5 class="mb-1"><i class="fas fa-keyboard"></i></h5>
                                <p class="mb-0 stat-value" id="displayCharCount">0</p>
                                <small class="text-muted">Characters</small>
                            </div>
                        </div>
                    </div>

                    <!-- Tone Selection -->
                    <div class="mb-4">
                        <label for="toneSelect" class="form-label fw-semibold">Select Tone</label>
                        <select class="form-select tone-select" id="toneSelect">
                            <option value="formal">📋 Formal</option>
                            <option value="casual">😊 Casual</option>
                            <option value="professional">💼 Professional</option>
                            <option value="academic">🎓 Academic</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 mb-3">
                        <button class="btn btn-primary btn-lg action-btn" id="rephraseBtn">
                            <i class="fas fa-wand-magic-sparkles"></i> Rephrase Content
                        </button>
                        <button class="btn btn-outline-secondary action-btn" id="clearBtn">
                            <i class="fas fa-trash"></i> Clear
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Section - Output -->
            <div class="col-lg-6">
                <div class="glass-card">
                    <h2 class="mb-4">
                        <i class="fas fa-sparkles"></i> Rephrased Content
                    </h2>
                    
                    <!-- Loading Spinner -->
                    <div id="loadingSpinner" class="loading-container text-center d-none">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">
                            <i class="fas fa-magic"></i> AI is working on your content...
                        </p>
                    </div>

                    <!-- Output Textarea -->
                    <div id="outputSection" class="d-none">
                        <label for="outputText" class="form-label fw-semibold">Your Rephrased Text</label>
                        <textarea 
                            class="form-control output-field" 
                            id="outputText" 
                            placeholder="Rephrased content will appear here..."
                            rows="8"
                            readonly></textarea>
                        
                        <!-- Output Statistics -->
                        <div class="row text-center mt-4 mb-4">
                            <div class="col-6">
                                <div class="stat-box">
                                    <h5 class="mb-1"><i class="fas fa-file-alt"></i></h5>
                                    <p class="mb-0 stat-value" id="outputWordCount">0</p>
                                    <small class="text-muted">Words</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <h5 class="mb-1"><i class="fas fa-keyboard"></i></h5>
                                    <p class="mb-0 stat-value" id="outputCharCount">0</p>
                                    <small class="text-muted">Characters</small>
                                </div>
                            </div>
                        </div>

                        <!-- Copy Button -->
                        <button class="btn btn-success w-100 copy-btn" id="copyBtn">
                            <i class="fas fa-copy"></i> Copy to Clipboard
                        </button>
                    </div>

                    <!-- Empty State -->
                    <div id="emptyState" class="text-center py-5">
                        <i class="fas fa-smile text-muted" style="font-size: 3rem;"></i>
                        <p class="mt-3 text-muted">
                            Enter your text and click "Rephrase Content" to get started!
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row g-4 mt-5">
            <div class="col-md-4">
                <div class="feature-box">
                    <h5><i class="fas fa-bolt text-warning"></i> Lightning Fast</h5>
                    <p class="small">Get rephrased content in seconds using AI</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <h5><i class="fas fa-check-circle text-success"></i> Multiple Tones</h5>
                    <p class="small">Choose from 4 different writing tones</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <h5><i class="fas fa-shield text-info"></i> Secure & Private</h5>
                    <p class="small">Your data is processed securely</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark bg-gradient text-center py-4 mt-5">
        <div class="container-lg">
            <p class="mb-0 text-muted">
                <i class="fas fa-heart text-danger"></i> 
                AI Content Rephraser v1.0 | Built with ❤️ using Gemini API
            </p>
        </div>
    </footer>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto"><i class="fas fa-check-circle text-success"></i> Success</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toastMessage">
                Copied to clipboard!
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="script.js"></script>
</body>
</html>
