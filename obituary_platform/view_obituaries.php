<?php
include 'db_connect.php';

// Pagination
$perPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

// Total records
$totalResult = $conn->query("SELECT COUNT(*) as total FROM obituaries");
$totalRow = $totalResult->fetch_assoc();
$total = $totalRow['total'];
$totalPages = ceil($total / $perPage);

// Fetch records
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
    <meta name="description" content="Browse and read obituaries submitted to our memorial platform.">
    <meta name="keywords" content="obituaries, memorials, tributes, remembrance">

    <!-- Open Graph -->
    <meta property="og:title" content="View Obituaries - Memorial Platform">
    <meta property="og:description" content="Browse obituaries and memorials for loved ones.">
    <meta property="og:type" content="website">

    <!-- Schema.org structured data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "Obituaries - Memorial Platform",
        "description": "A list of obituaries submitted to the memorial platform."
    }
    </script>

    <link rel="canonical" href="http://localhost/obituary_platform/view_obituaries.php">
    <title>View Obituaries - Memorial Platform</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background: #f4f4f4; padding: 0; }
        header { background: #2c3e50; color: white; text-align: center; padding: 20px; }
        header h1 { font-size: 26px; }
        header p { font-size: 13px; color: #bdc3c7; margin-top: 5px; }
        nav { margin-top: 12px; }
        nav a { color: #3498db; text-decoration: none; margin: 0 12px; font-size: 14px; }
        main { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        h2 { color: #2c3e50; margin-bottom: 20px; font-size: 20px; }
        .count { font-size: 13px; color: #777; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        thead { background: #2c3e50; color: white; }
        th { padding: 13px 15px; text-align: left; font-size: 13px; }
        td { padding: 12px 15px; font-size: 13px; color: #444; border-bottom: 1px solid #eee; vertical-align: top; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9f9f9; }
        .content-cell { max-width: 300px; }
        .share-btn { display: inline-block; padding: 5px 10px; background: #3498db; color: white; border-radius: 4px; text-decoration: none; font-size: 12px; margin-right: 4px; }
        .share-btn.tw { background: #1da1f2; }
        .share-btn.fb { background: #3b5998; }
        .empty { text-align: center; padding: 40px; color: #777; background: white; border-radius: 8px; }
        .pagination { display: flex; justify-content: center; gap: 8px; margin-top: 25px; }
        .pagination a { padding: 8px 14px; background: white; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #2c3e50; font-size: 13px; }
        .pagination a.active { background: #2c3e50; color: white; border-color: #2c3e50; }
        .pagination a:hover { background: #ecf0f1; }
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

<main>
    <h2>All Obituaries</h2>
    <p class="count">Showing <?php echo $total; ?> obituar<?php echo $total == 1 ? 'y' : 'ies'; ?>.</p>

    <?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Date of Birth</th>
                <th>Date of Death</th>
                <th>Content</th>
                <th>Author</th>
                <th>Submitted</th>
                <th>Share</th>
            </tr>
        </thead>
        <tbody>
        <?php $i = $offset + 1; while ($row = $result->fetch_assoc()): ?>
            <tr itemscope itemtype="https://schema.org/Person">
                <td><?php echo $i++; ?></td>
                <td itemprop="name"><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['date_of_birth']); ?></td>
                <td><?php echo htmlspecialchars($row['date_of_death']); ?></td>
                <td class="content-cell"><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 120))) . (strlen($row['content']) > 120 ? '...' : ''); ?></td>
                <td><?php echo htmlspecialchars($row['author']); ?></td>
                <td><?php echo date('d M Y', strtotime($row['submission_date'])); ?></td>
                <td>
                    <?php
                    $shareUrl = urlencode("http://localhost/obituary_platform/view_obituaries.php");
                    $shareText = urlencode("In memory of " . $row['name']);
                    ?>
                    <a class="share-btn fb" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $shareUrl; ?>" target="_blank">FB</a>
                    <a class="share-btn tw" href="https://twitter.com/intent/tweet?text=<?php echo $shareText; ?>&url=<?php echo $shareUrl; ?>" target="_blank">TW</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Pagination -->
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
        <p>No obituaries have been submitted yet.</p>
        <p style="margin-top:10px;"><a href="obituary_form.php">Submit the first one</a></p>
    </div>
    <?php endif; ?>

</main>

</body>
</html>
