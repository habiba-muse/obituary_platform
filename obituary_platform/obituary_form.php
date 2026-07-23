<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Submit an obituary to our memorial platform">
    <meta name="keywords" content="obituary, memorial, tribute, death notice">

    <!-- Open Graph Tags for Social Media -->
    <meta property="og:title" content="Submit an Obituary - Memorial Platform">
    <meta property="og:description" content="Share a tribute and memorial for your loved one.">
    <meta property="og:type" content="website">

    <link rel="canonical" href="http://localhost/obituary_platform/obituary_form.php">
    <title>Submit Obituary - Memorial Platform</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; display: flex; flex-direction: column; align-items: center; padding: 40px 20px; }
        header { background: #2c3e50; color: white; width: 100%; text-align: center; padding: 20px; margin-bottom: 30px; }
        header h1 { font-size: 26px; }
        header p { font-size: 13px; color: #bdc3c7; margin-top: 5px; }
        nav { margin-top: 12px; }
        nav a { color: #3498db; text-decoration: none; margin: 0 12px; font-size: 14px; }
        .card { background: white; padding: 35px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 600px; }
        h2 { color: #2c3e50; margin-bottom: 20px; font-size: 20px; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        label { display: block; font-weight: bold; color: #333; margin-top: 15px; font-size: 14px; }
        input, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
        textarea { height: 130px; resize: vertical; }
        input:focus, textarea:focus { outline: none; border-color: #3498db; }
        .error-text { color: #e74c3c; font-size: 12px; display: none; margin-top: 3px; }
        button { width: 100%; padding: 12px; margin-top: 25px; background: #2c3e50; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        button:hover { background: #1a252f; }
        .success-box { background: #eafaf1; border-left: 4px solid #27ae60; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px; color: #1e8449; }
        .error-box { background: #fdecea; border-left: 4px solid #e74c3c; padding: 12px 15px; border-radius: 5px; margin-bottom: 20px; color: #c0392b; }
    </style>
</head>
<body>

<header>
    <h1>Memorial Platform</h1>
    <p>Honouring lives, preserving memories</p>
    <nav>
        <a href="obituary_form.php">Submit Obituary</a>
        <a href="view_obituaries.php">View Obituaries</a>
    </nav>
</header>

<div class="card">
    <h2>Submit an Obituary</h2>

    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo '<div class="success-box">Obituary submitted successfully!</div>';
    }
    if (isset($_GET['status']) && $_GET['status'] == 'error') {
        echo '<div class="error-box">Something went wrong. Please try again.</div>';
    }
    if (isset($_GET['status']) && $_GET['status'] == 'duplicate') {
        echo '<div class="error-box">An obituary with this name already exists.</div>';
    }
    ?>

    <form id="obituaryForm" method="POST" action="submit_obituary.php" novalidate>

        <label>Full Name of Deceased</label>
        <input type="text" name="name" id="name" placeholder="Enter full name">
        <span class="error-text" id="nameError">Name is required.</span>

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" id="dob">
        <span class="error-text" id="dobError">Date of birth is required.</span>

        <label>Date of Death</label>
        <input type="date" name="date_of_death" id="dod">
        <span class="error-text" id="dodError">Date of death is required.</span>

        <label>Obituary Content</label>
        <textarea name="content" id="content" placeholder="Write the obituary here..."></textarea>
        <span class="error-text" id="contentError">Content is required.</span>

        <label>Author (Submitted By)</label>
        <input type="text" name="author" id="author" placeholder="Your name">
        <span class="error-text" id="authorError">Author name is required.</span>

        <button type="submit">Submit Obituary</button>
    </form>
</div>

<script>
document.getElementById('obituaryForm').addEventListener('submit', function(e) {
    let valid = true;

    const fields = [
        { id: 'name', errorId: 'nameError' },
        { id: 'dob', errorId: 'dobError' },
        { id: 'dod', errorId: 'dodError' },
        { id: 'content', errorId: 'contentError' },
        { id: 'author', errorId: 'authorError' }
    ];

    fields.forEach(function(field) {
        const input = document.getElementById(field.id);
        const error = document.getElementById(field.errorId);
        if (!input.value.trim()) {
            error.style.display = 'block';
            valid = false;
        } else {
            error.style.display = 'none';
        }
    });

    const dob = new Date(document.getElementById('dob').value);
    const dod = new Date(document.getElementById('dod').value);
    if (dob && dod && dod < dob) {
        document.getElementById('dodError').textContent = 'Date of death cannot be before date of birth.';
        document.getElementById('dodError').style.display = 'block';
        valid = false;
    }

    if (!valid) e.preventDefault();
});
</script>

</body>
</html>
