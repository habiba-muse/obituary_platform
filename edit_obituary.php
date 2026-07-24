<?php
// edit_obituary.php
// Allows editing and updating an existing obituary record

include 'db_connect.php';

// Redirect if no ID provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_obituaries.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch existing record
$stmt = $conn->prepare("SELECT * FROM obituaries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: view_obituaries.php");
    exit();
}

$obit = $result->fetch_assoc();
$stmt->close();

$errors = [];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {

    $name    = trim($_POST['name']);
    $dob     = trim($_POST['date_of_birth']);
    $dod     = trim($_POST['date_of_death']);
    $content = trim($_POST['content']);
    $author  = trim($_POST['author']);

    // Validation
    if (empty($name))    $errors[] = "Name is required.";
    if (empty($dob))     $errors[] = "Date of birth is required.";
    if (empty($dod))     $errors[] = "Date of death is required.";
    if (empty($content)) $errors[] = "Content is required.";
    if (empty($author))  $errors[] = "Author is required.";
    if ($dob && $dod && strtotime($dod) < strtotime($dob))
        $errors[] = "Date of death cannot be before date of birth.";

    // Handle photo replacement
    $photoName = $obit['photo'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir    = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType     = mime_content_type($_FILES['photo']['tmp_name']);

        if (in_array($fileType, $allowedTypes) && $_FILES['photo']['size'] <= 5 * 1024 * 1024) {
            // Delete old photo if exists
            if ($obit['photo'] && file_exists('uploads/' . $obit['photo'])) {
                unlink('uploads/' . $obit['photo']);
            }
            $ext       = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photoName = uniqid('photo_') . '.' . strtolower($ext);
            move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $photoName);
        } else {
            $errors[] = "Invalid file type or file too large (max 5MB).";
        }
    }

    if (empty($errors)) {
        $update = $conn->prepare(
            "UPDATE obituaries SET name=?, date_of_birth=?, date_of_death=?, content=?, author=?, photo=? WHERE id=?"
        );
        $update->bind_param("ssssssi", $name, $dob, $dod, $content, $author, $photoName, $id);

        if ($update->execute()) {
            header("Location: view_obituaries.php?msg=updated");
            exit();
        } else {
            $errors[] = "Update failed. Please try again.";
        }
        $update->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Edit Obituary - Memorial Platform</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
        }
        header {
            background: rgba(0,0,0,0.4);
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .logo { color: white; font-size: 22px; font-weight: bold; }
        .logo span { color: #e2b96f; }
        nav a { color: rgba(255,255,255,0.8); text-decoration: none; margin-left: 25px; font-size: 14px; }
        nav a:hover { color: #e2b96f; }
        main { display: flex; justify-content: center; padding: 40px 20px; }
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 620px;
            overflow: hidden;
        }
        .form-header {
            background: linear-gradient(135deg, #f39c12, #d68910);
            color: white;
            padding: 25px 35px;
            text-align: center;
        }
        .form-header h1 { font-size: 22px; margin-bottom: 4px; }
        .form-header p { font-size: 13px; opacity: 0.85; }
        .form-body { padding: 35px; }
        .alert-error {
            background: #fdecea;
            border-left: 4px solid #e74c3c;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            color: #c0392b;
            font-size: 13px;
        }
        .alert-error p { margin: 3px 0; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; color: #2c3e50; font-size: 14px; margin-bottom: 6px; }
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
            background: #fafafa;
            transition: border-color 0.2s;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #f39c12;
            background: white;
        }
        textarea { height: 140px; resize: vertical; }
        .current-photo {
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 7px;
            border: 1px solid #eee;
        }
        .current-photo img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
        }
        .current-photo p { font-size: 12px; color: #777; }
        .photo-hint { font-size: 12px; color: #888; margin-top: 5px; }
        .btn-row { display: flex; gap: 12px; margin-top: 25px; }
        .btn-update {
            flex: 2;
            padding: 13px;
            background: linear-gradient(135deg, #f39c12, #d68910);
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn-update:hover { opacity: 0.9; }
        .btn-cancel {
            flex: 1;
            padding: 13px;
            background: #ecf0f1;
            color: #555;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        .btn-cancel:hover { background: #dde1e3; }
        footer {
            text-align: center;
            padding: 20px;
            color: rgba(255,255,255,0.3);
            font-size: 12px;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">Memorial<span>Platform</span></div>
    <nav>
        <a href="obituary_form.php">Submit Obituary</a>
        <a href="view_obituaries.php">View Obituaries</a>
    </nav>
</header>

<main>
    <div class="form-card">
        <div class="form-header">
            <h1>✏️ Edit Obituary</h1>
            <p>Update the details for this obituary</p>
        </div>

        <div class="form-body">

            <?php if (!empty($errors)): ?>
                <div class="alert-error">
                    <?php foreach ($errors as $e): ?>
                        <p>• <?php echo htmlspecialchars($e); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Full Name <span class="req">*</span></label>
                    <input type="text" name="name"
                           value="<?php echo htmlspecialchars($obit['name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Date of Birth <span class="req">*</span></label>
                    <input type="date" name="date_of_birth"
                           value="<?php echo htmlspecialchars($obit['date_of_birth']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Date of Death <span class="req">*</span></label>
                    <input type="date" name="date_of_death"
                           value="<?php echo htmlspecialchars($obit['date_of_death']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Obituary Content <span class="req">*</span></label>
                    <textarea name="content" required><?php echo htmlspecialchars($obit['content']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Author <span class="req">*</span></label>
                    <input type="text" name="author"
                           value="<?php echo htmlspecialchars($obit['author']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Update Photo <span style="font-weight:normal;color:#777;">(optional)</span></label>

                    <?php if ($obit['photo'] && file_exists('uploads/' . $obit['photo'])): ?>
                        <div class="current-photo">
                            <img src="uploads/<?php echo htmlspecialchars($obit['photo']); ?>"
                                 alt="Current photo">
                            <p>Current photo. Upload a new image below to replace it.</p>
                        </div>
                    <?php endif; ?>

                    <input type="file" name="photo" accept="image/jpeg,image/png,image/gif,image/webp" style="margin-top:10px;">
                    <p class="photo-hint">Leave blank to keep the existing photo. Max 5MB.</p>
                </div>

                <div class="btn-row">
                    <a href="view_obituaries.php" class="btn-cancel">Cancel</a>
                    <button type="submit" name="update" class="btn-update">💾 Save Changes</button>
                </div>

            </form>
        </div>
    </div>
</main>

<footer>
    &copy; <?php echo date('Y'); ?> Memorial Platform. All rights reserved.
</footer>

</body>
</html>
