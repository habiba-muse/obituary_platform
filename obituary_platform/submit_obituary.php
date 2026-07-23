<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $date_of_birth = trim($_POST['date_of_birth']);
    $date_of_death = trim($_POST['date_of_death']);
    $content = trim($_POST['content']);
    $author = trim($_POST['author']);

    // Validate fields
    if (empty($name) || empty($date_of_birth) || empty($date_of_death) || empty($content) || empty($author)) {
        header("Location: obituary_form.php?status=error");
        exit();
    }

    // Generate slug from name + timestamp
    $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name)) . '-' . time();

    // Check for duplicate slug
    $check = $conn->prepare("SELECT id FROM obituaries WHERE slug = ?");
    $check->bind_param("s", $slug);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        header("Location: obituary_form.php?status=duplicate");
        exit();
    }
    $check->close();

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO obituaries (name, date_of_birth, date_of_death, content, author, slug) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $date_of_birth, $date_of_death, $content, $author, $slug);

    if ($stmt->execute()) {
        header("Location: obituary_form.php?status=success");
    } else {
        header("Location: obituary_form.php?status=error");
    }

    $stmt->close();
    $conn->close();
    exit();

} else {
    header("Location: obituary_form.php");
    exit();
}
?>
