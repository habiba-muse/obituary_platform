<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Meta Tags - Task 6 -->
    <meta name="title" content="Submit an Obituary - Memorial Platform">
    <meta name="description" content="Submit an obituary to honour and remember a loved one on our memorial platform.">
    <meta name="keywords" content="obituary, memorial, tribute, death notice, remembrance, funeral">
    <meta name="robots" content="index, follow">

    <!-- Open Graph Tags for Social Media - Task 6 -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="http://localhost/obituary_platform/obituary_form.html">
    <meta property="og:title" content="Submit an Obituary - Memorial Platform">
    <meta property="og:description" content="Honour and remember your loved ones by submitting an obituary on our memorial platform.">
    <meta property="og:image" content="http://localhost/obituary_platform/assets/og-image.jpg">

    <!-- Twitter Card Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Submit an Obituary - Memorial Platform">
    <meta name="twitter:description" content="Honour and remember your loved ones by submitting an obituary.">

    <!-- Canonical Tag - Task 6 -->
    <link rel="canonical" href="http://localhost/obituary_platform/obituary_form.html">

    <title>Submit Obituary - Memorial Platform</title>

    <!-- Schema.org Structured Data - Task 6 -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "Submit Obituary",
        "description": "A form to submit obituaries for loved ones.",
        "url": "http://localhost/obituary_platform/obituary_form.html",
        "publisher": {
            "@type": "Organization",
            "name": "Memorial Platform"
        }
    }
    </script>

    <style>
        /* ===== RESET ===== */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        /* ===== BODY ===== */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            color: #333;
        }

        /* ===== HEADER ===== */
        header {
            background: rgba(0,0,0,0.4);
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        header .logo {
            color: white;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        header .logo span { color: #e2b96f; }
        nav a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            margin-left: 25px;
            font-size: 14px;
            transition: color 0.2s;
        }
        nav a:hover { color: #e2b96f; }
        nav a.active { color: #e2b96f; border-bottom: 2px solid #e2b96f; padding-bottom: 2px; }

        /* ===== MAIN CONTENT ===== */
        main {
            display: flex;
            justify-content: center;
            padding: 40px 20px;
        }

        /* ===== FORM CARD ===== */
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 620px;
            overflow: hidden;
        }
        .form-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 28px 35px;
            text-align: center;
        }
        .form-header h1 { font-size: 22px; margin-bottom: 6px; }
        .form-header p { font-size: 13px; opacity: 0.8; }
        .form-body { padding: 35px; }

        /* ===== ALERTS ===== */
        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background: #eafaf1; border-left: 4px solid #27ae60; color: #1e8449; }
        .alert-error { background: #fdecea; border-left: 4px solid #e74c3c; color: #c0392b; }

        /* ===== FORM ELEMENTS ===== */
        .form-group { margin-bottom: 20px; }
        label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
            margin-bottom: 6px;
        }
        label span.req { color: #e74c3c; margin-left: 3px; }
        input[type="text"],
        input[type="date"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #e0e0e0;
            border-radius: 7px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fafafa;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #2c3e50;
            box-shadow: 0 0 0 3px rgba(44,62,80,0.1);
            background: white;
        }
        textarea { height: 140px; resize: vertical; }
        .error-msg {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }
        .error-msg.show { display: block; }
        input.invalid, textarea.invalid { border-color: #e74c3c; }

        /* ===== PHOTO PREVIEW ===== */
        .photo-preview {
            margin-top: 10px;
            display: none;
            align-items: center;
            gap: 12px;
        }
        .photo-preview.show { display: flex; }
        .photo-preview img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
        }
        .photo-preview p { font-size: 12px; color: #777; }

        /* ===== SUBMIT BUTTON ===== */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.5px;
            transition: transform 0.1s, box-shadow 0.2s;
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(44,62,80,0.3);
        }
        .btn-submit:active { transform: translateY(0); }

        /* ===== FOOTER LINK ===== */
        .form-footer {
            text-align: center;
            padding: 18px;
            border-top: 1px solid #f0f0f0;
            font-size: 13px;
            color: #777;
        }
        .form-footer a { color: #2c3e50; font-weight: 600; text-decoration: none; }

        /* ===== PAGE FOOTER ===== */
        footer {
            text-align: center;
            padding: 20px;
            color: rgba(255,255,255,0.4);
            font-size: 12px;
        }
    </style>
</head>
<body>

<!-- HEADER / NAVIGATION -->
<header>
    <div class="logo">Memorial<span>Platform</span></div>
    <nav>
        <a href="obituary_form.html" class="active">Submit Obituary</a>
        <a href="view_obituaries.php">View Obituaries</a>
    </nav>
</header>

<!-- MAIN FORM -->
<main>
    <div class="form-card">
        <div class="form-header">
            <h1>Submit an Obituary</h1>
            <p>Honour and remember your loved ones</p>
        </div>

        <div class="form-body">

            <!-- Status messages from PHP redirect -->
            <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'success') {
                    echo '<div class="alert alert-success">✅ Obituary submitted successfully! <a href="view_obituaries.php">View all obituaries &rarr;</a></div>';
                } elseif ($_GET['status'] == 'error') {
                    echo '<div class="alert alert-error">❌ Something went wrong. Please try again.</div>';
                } elseif ($_GET['status'] == 'duplicate') {
                    echo '<div class="alert alert-error">❌ An obituary with this name already exists.</div>';
                } elseif ($_GET['status'] == 'filetype') {
                    echo '<div class="alert alert-error">❌ Invalid file type. Please upload a JPG, PNG, or GIF image.</div>';
                }
            }
            ?>

            <!-- Task 3: HTML Form with POST method and action to submit_obituary -->
            <form id="obituaryForm" method="POST" action="submit_obituary.php" enctype="multipart/form-data" novalidate>

                <!-- Name -->
                <div class="form-group">
                    <label for="name">Full Name of Deceased <span class="req">*</span></label>
                    <input type="text" id="name" name="name" placeholder="e.g. John Kamau Mwangi">
                    <span class="error-msg" id="nameError">Please enter the full name.</span>
                </div>

                <!-- Date of Birth -->
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth <span class="req">*</span></label>
                    <input type="date" id="date_of_birth" name="date_of_birth">
                    <span class="error-msg" id="dobError">Please select the date of birth.</span>
                </div>

                <!-- Date of Death -->
                <div class="form-group">
                    <label for="date_of_death">Date of Death <span class="req">*</span></label>
                    <input type="date" id="date_of_death" name="date_of_death">
                    <span class="error-msg" id="dodError">Please select the date of death.</span>
                </div>

                <!-- Content -->
                <div class="form-group">
                    <label for="content">Obituary Content <span class="req">*</span></label>
                    <textarea id="content" name="content" placeholder="Write a tribute and obituary for your loved one..."></textarea>
                    <span class="error-msg" id="contentError">Please write the obituary content.</span>
                </div>

                <!-- Author -->
                <div class="form-group">
                    <label for="author">Submitted By (Author) <span class="req">*</span></label>
                    <input type="text" id="author" name="author" placeholder="Your full name">
                    <span class="error-msg" id="authorError">Please enter your name as the author.</span>
                </div>

                <!-- Photo Upload -->
                <div class="form-group">
                    <label for="photo">Photo of Deceased <span style="font-weight:normal;color:#777;">(optional — JPG, PNG, GIF)</span></label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewPhoto(this)">
                    <div class="photo-preview" id="photoPreview">
                        <img id="previewImg" src="#" alt="Photo preview">
                        <p>Photo preview — this will be displayed with the obituary.</p>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Submit Obituary</button>
            </form>
        </div>

        <div class="form-footer">
            Want to read obituaries? <a href="view_obituaries.php">View all obituaries &rarr;</a>
        </div>
    </div>
</main>

<footer>
    &copy; <?php echo date('Y'); ?> Memorial Platform. All rights reserved.
</footer>

<!-- Task 3 Step 5: JavaScript validation -->
<script>
    // Live photo preview
    function previewPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('photoPreview').classList.add('show');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Form validation before submission
    document.getElementById('obituaryForm').addEventListener('submit', function(e) {
        let valid = true;

        // Helper functions
        function showError(inputId, errorId, message) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            input.classList.add('invalid');
            error.textContent = message;
            error.classList.add('show');
            valid = false;
        }
        function clearError(inputId, errorId) {
            document.getElementById(inputId).classList.remove('invalid');
            document.getElementById(errorId).classList.remove('show');
        }

        // Validate Name
        const name = document.getElementById('name').value.trim();
        if (!name) {
            showError('name', 'nameError', 'Please enter the full name.');
        } else {
            clearError('name', 'nameError');
        }

        // Validate Date of Birth
        const dob = document.getElementById('date_of_birth').value;
        if (!dob) {
            showError('date_of_birth', 'dobError', 'Please select the date of birth.');
        } else {
            clearError('date_of_birth', 'dobError');
        }

        // Validate Date of Death
        const dod = document.getElementById('date_of_death').value;
        if (!dod) {
            showError('date_of_death', 'dodError', 'Please select the date of death.');
        } else if (dob && new Date(dod) < new Date(dob)) {
            showError('date_of_death', 'dodError', 'Date of death cannot be before date of birth.');
        } else {
            clearError('date_of_death', 'dodError');
        }

        // Validate Content
        const content = document.getElementById('content').value.trim();
        if (!content) {
            showError('content', 'contentError', 'Please write the obituary content.');
        } else if (content.length < 20) {
            showError('content', 'contentError', 'Content is too short. Please write at least 20 characters.');
        } else {
            clearError('content', 'contentError');
        }

        // Validate Author
        const author = document.getElementById('author').value.trim();
        if (!author) {
            showError('author', 'authorError', 'Please enter your name as the author.');
        } else {
            clearError('author', 'authorError');
        }

        // Stop submission if errors
        if (!valid) {
            e.preventDefault();
            // Scroll to first error
            const firstError = document.querySelector('.error-msg.show');
            if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    // Real-time validation on input
    ['name','author'].forEach(function(id) {
        document.getElementById(id).addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('invalid');
                document.getElementById(id + 'Error').classList.remove('show');
            }
        });
    });
    document.getElementById('content').addEventListener('input', function() {
        if (this.value.trim().length >= 20) {
            this.classList.remove('invalid');
            document.getElementById('contentError').classList.remove('show');
        }
    });
</script>

</body>
</html>
