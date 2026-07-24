<?php
// submit_obituary.php
// Task 4: Backend script for handling form submission and storing data in the database

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: obituary_form.php");
    exit();
}

// Step 2: Capture form data
$name    = trim($_POST['name'] ?? '');
$dob     = trim($_POST['date_of_birth'] ?? '');
$dod     = trim($_POST['date_of_death'] ?? '');
$content = trim($_POST['content'] ?? '');
$author  = trim($_POST['author'] ?? '');

// Server-side validation
if (empty($name) || empty($dob) || empty($dod) || empty($content) || empty($author)) {
    header("Location: obituary_form.php?status=error");
    exit();
}

// Validate date logic
if (strtotime($dod) < strtotime($dob)) {
    header("Location: obituary_form.php?status=error");
    exit();
}

// Generate unique slug from name + timestamp
$slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name)) . '-' . time();

// Handle photo upload
$photoName = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $uploadDir  = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $fileType     = mime_content_type($_FILES['photo']['tmp_name']);

    if (!in_array($fileType, $allowedTypes)) {
        header("Location: obituary_form.php?status=filetype");
        exit();
    }

    // Max 5MB
    if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
        header("Location: obituary_form.php?status=error");
        exit();
    }

    $ext       = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $photoName = uniqid('photo_') . '.' . strtolower($ext);
    move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $photoName);
}

// Step 4: Insert data into obituaries table using prepared statement
$stmt = $conn->prepare(
    "INSERT INTO obituaries (name, date_of_birth, date_of_death, content, author, photo, slug)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    header("Location: obituary_form.php?status=error");
    exit();
}

$stmt->bind_param("sssssss", $name, $dob, $dod, $content, $author, $photoName, $slug);

// Step 5 & 6: Execute and handle result
if ($stmt->execute()) {
    header("Location: obituary_form.php?status=success");
} else {
    // Step 6: Error handling
    header("Location: obituary_form.php?status=error");
}

$stmt->close();
$conn->close();
exit();
?>
