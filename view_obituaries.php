<?php
// view_obituaries.php
// Task 5: Backend script for retrieving and displaying obituaries

include 'db_connect.php';

// ---- DELETE handler ----
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $res = $conn->query("SELECT photo FROM obituaries WHERE id = $deleteId");
    if ($row = $res->fetch_assoc()) {
        if ($row['photo'] && file_exists('uploads/' . $row['photo'])) {
            unlink('uploads/' . $row['photo']);
        }
    }
    $conn->query("DELETE FROM obituaries WHERE id = $deleteId");
    header("Location: view_obituaries.php?msg=deleted");
    exit();
}

// ---- PAGINATION - Task 5 Step 6 ----
$perPage = 6;
$page    = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset  = ($page - 1) * $perPage;

$totalRes  = $conn->query("SELECT COUNT(*) as total FROM obituaries");
$totalRow  = $totalRes->fetch_assoc();
$total     = (int)$totalRow['total'];
$totalPages = $total > 0 ? ceil($total / $perPage) : 1;

// Step 3: SQL query to select all records
$stmt = $conn->prepare("SELECT * FROM obituaries ORDER BY submission_date DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Meta Tags - Task 6 Step 1 -->
    <meta name="title" content="Obituaries - Memorial Platform">
    <meta name="description" content="Browse and read obituaries submitted to our memorial platform. Honour and remember loved ones.">
    <meta name="keywords" content="obituaries, memorials, tributes, death notices, remembrance">
    <meta name="robots" content="index, follow">

    <!-- Open Graph Tags - Task 6 Step 3 -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="http://localhost/obituary_platform/view_obituaries.php">
    <meta property="og:title" content="Obituaries - Memorial Platform">
    <meta property="og:description" content="Browse obituaries and memorials for loved ones on our memorial platform.">
    <meta property="og:image" content="http://localhost/obituary_platform/assets/og-image.jpg">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Obituaries - Memorial Platform">
    <meta name="twitter:description" content="Browse obituaries and memorials for loved ones.">

    <!-- Canonical Tag - Task 6 Step 5 -->
    <link rel="canonical" href="http://localhost/obituary_platform/view_obituaries.php">

    <title>View Obituaries - Memorial Platform</title>

    <!-- Schema.org Structured Data - Task 6 Step 2 -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        "name": "Obituaries - Memorial Platform",
        "description": "A collection of obituaries submitted to the memorial platform.",
        "url": "http://localhost/obituary_platform/view_obituaries.php",
        "publisher": {
            "@type": "Organization",
            "name": "Memorial Platform"
        }
    }
    </script>

    <style>
        /* ===== RESET ===== */
        * { box-sizing: border-box; margin: 0; padding: 0; }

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
        .logo { color: white; font-size: 22px; font-weight: bold; letter-spacing: 1px; }
        .logo span { color: #e2b96f; }
        nav a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            margin-left: 25px;
            font-size: 14px;
            transition: color 0.2s;
        }
        nav a:hover, nav a.active { color: #e2b96f; }

        /* ===== MAIN ===== */
        main { max-width: 1100px; margin: 0 auto; padding: 35px 20px; }

        .page-title {
            color: white;
            font-size: 26px;
            margin-bottom: 5px;
        }
        .page-sub { color: rgba(255,255,255,0.5); font-size: 14px; margin-bottom: 20px; }

        /* ===== ALERTS ===== */
        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success { background: #eafaf1; border-left: 4px solid #27ae60; color: #1e8449; }
        .alert-error   { background: #fdecea; border-left: 4px solid #e74c3c; color: #c0392b; }

        /* ===== OBITUARY TABLE - Task 5 Step 4 ===== */
        .table-wrap {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead { background: #2c3e50; color: white; }
        th {
            padding: 14px 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        td {
            padding: 14px 16px;
            font-size: 13px;
            color: #444;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }

        /* Photo cell */
        .photo-cell img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ddd;
        }
        .photo-cell .no-photo {
            width: 55px;
            height: 55px;
            background: #ecf0f1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #bdc3c7;
        }

        /* Name cell */
        .name-cell strong { display: block; font-size: 14px; color: #2c3e50; }
        .name-cell small { color: #888; font-size: 12px; }

        /* Content preview */
        .content-preview { max-width: 220px; color: #666; line-height: 1.5; }

        /* Action buttons */
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        .btn:hover { opacity: 0.85; }
        .btn-edit   { background: #f39c12; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-fb     { background: #3b5998; color: white; }
        .btn-tw     { background: #1da1f2; color: white; }
        .btn-wa     { background: #25d366; color: white; }

        /* ===== EMPTY STATE ===== */
        .empty {
            background: white;
            border-radius: 10px;
            padding: 60px 20px;
            text-align: center;
            color: #999;
        }
        .empty p { margin-bottom: 12px; font-size: 16px; }
        .empty a { color: #2c3e50; font-weight: 600; }

        /* ===== PAGINATION - Task 5 Step 6 ===== */
        .pagination { display: flex; justify-content: center; gap: 8px; margin-top: 25px; }
        .pagination a {
            padding: 9px 16px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 13px;
            transition: background 0.2s;
        }
        .pagination a:hover { background: rgba(255,255,255,0.25); }
        .pagination a.active { background: #e2b96f; border-color: #e2b96f; color: #1a1a2e; font-weight: bold; }

        /* ===== DELETE MODAL ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-overlay.show { display: flex; }
        .modal {
            background: white;
            border-radius: 10px;
            padding: 30px;
            width: 90%;
            max-width: 400px;
            text-align: center;
        }
        .modal .icon { font-size: 40px; margin-bottom: 12px; }
        .modal h3 { color: #2c3e50; margin-bottom: 8px; }
        .modal p { color: #777; font-size: 14px; margin-bottom: 22px; }
        .modal-actions { display: flex; gap: 10px; }
        .modal-actions a {
            flex: 1;
            padding: 11px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
        }
        .btn-cancel-modal { background: #ecf0f1; color: #333; }
        .btn-confirm-modal { background: #e74c3c; color: white; }

        footer {
            text-align: center;
            padding: 25px;
            color: rgba(255,255,255,0.3);
            font-size: 12px;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header>
    <div class="logo">Memorial<span>Platform</span></div>
    <nav>
        <a href="obituary_form.php">Submit Obituary</a>
        <a href="view_obituaries.php" class="active">View Obituaries</a>
    </nav>
</header>

<!-- MAIN -->
<main>
    <h1 class="page-title">All Obituaries</h1>
    <p class="page-sub"><?php echo $total; ?> obituar<?php echo $total == 1 ? 'y' : 'ies'; ?> submitted &mdash; Page <?php echo $page; ?> of <?php echo $totalPages; ?></p>

    <!-- Messages -->
    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success">✅ Obituary deleted successfully.</div>
        <?php elseif ($_GET['msg'] == 'updated'): ?>
            <div class="alert alert-success">✅ Obituary updated successfully.</div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
    <!-- Task 5 Step 4: Display data in HTML table with CSS styling -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Name &amp; Dates</th>
                    <th>Content</th>
                    <th>Author</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php $i = $offset + 1; while ($row = $result->fetch_assoc()): ?>
                <!-- Schema.org Person markup - Task 6 Step 2 -->
                <tr itemscope itemtype="https://schema.org/Person">

                    <td><?php echo $i++; ?></td>

                    <!-- Photo -->
                    <td class="photo-cell">
                        <?php if ($row['photo'] && file_exists('uploads/' . $row['photo'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>"
                                 alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <?php else: ?>
                            <div class="no-photo">👤</div>
                        <?php endif; ?>
                    </td>

                    <!-- Name & Dates -->
                    <td class="name-cell">
                        <strong itemprop="name"><?php echo htmlspecialchars($row['name']); ?></strong>
                        <small>
                            Born: <span itemprop="birthDate"><?php echo htmlspecialchars($row['date_of_birth']); ?></span><br>
                            Died: <span itemprop="deathDate"><?php echo htmlspecialchars($row['date_of_death']); ?></span>
                        </small>
                    </td>

                    <!-- Content preview -->
                    <td class="content-preview">
                        <?php
                        $preview = htmlspecialchars(substr($row['content'], 0, 120));
                        echo nl2br($preview) . (strlen($row['content']) > 120 ? '...' : '');
                        ?>
                    </td>

                    <!-- Author -->
                    <td itemprop="author"><?php echo htmlspecialchars($row['author']); ?></td>

                    <!-- Submission date -->
                    <td><?php echo date('d M Y', strtotime($row['submission_date'])); ?></td>

                    <!-- Actions: Edit, Delete, Share - Task 6 Step 4 -->
                    <td>
                        <div class="actions">
                            <!-- Edit -->
                            <a href="edit_obituary.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>

                            <!-- Delete -->
                            <a href="#" class="btn btn-delete"
                               onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>')">
                               🗑️ Delete
                            </a>

                            <!-- Social Media Share Buttons - Task 6 Step 4 -->
                            <?php
                            $shareUrl  = urlencode("http://localhost/obituary_platform/view_obituaries.php");
                            $shareText = urlencode("In loving memory of " . $row['name']);
                            ?>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $shareUrl; ?>"
                               target="_blank" class="btn btn-fb" title="Share on Facebook">FB</a>
                            <a href="https://twitter.com/intent/tweet?text=<?php echo $shareText; ?>&url=<?php echo $shareUrl; ?>"
                               target="_blank" class="btn btn-tw" title="Share on Twitter">TW</a>
                            <a href="https://wa.me/?text=<?php echo $shareText . ' ' . $shareUrl; ?>"
                               target="_blank" class="btn btn-wa" title="Share on WhatsApp">WA</a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Task 5 Step 6: Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>">&laquo; Prev</a>
        <?php endif; ?>
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <a href="?page=<?php echo $p; ?>" class="<?php echo $p == $page ? 'active' : ''; ?>"><?php echo $p; ?></a>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>">Next &raquo;</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php else: ?>
    <div class="empty">
        <p>📋 No obituaries have been submitted yet.</p>
        <p><a href="obituary_form.php">Be the first to submit one &rarr;</a></p>
    </div>
    <?php endif; ?>
</main>

<footer>
    &copy; <?php echo date('Y'); ?> Memorial Platform &mdash; All rights reserved.
    &nbsp;|&nbsp; <a href="sitemap.xml" style="color:rgba(255,255,255,0.3);">Sitemap</a>
</footer>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="icon">⚠️</div>
        <h3>Confirm Delete</h3>
        <p id="modalText">Are you sure you want to delete this obituary? This action cannot be undone.</p>
        <div class="modal-actions">
            <a href="#" class="btn-cancel-modal" onclick="closeModal(); return false;">Cancel</a>
            <a href="#" class="btn-confirm-modal" id="confirmDeleteBtn">Yes, Delete</a>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('modalText').textContent =
        'Are you sure you want to delete the obituary for "' + name + '"? This cannot be undone.';
    document.getElementById('confirmDeleteBtn').href = 'view_obituaries.php?delete=' + id;
    document.getElementById('deleteModal').classList.add('show');
}
function closeModal() {
    document.getElementById('deleteModal').classList.remove('show');
}
// Close modal on overlay click
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

</body>
</html>
