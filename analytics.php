<?php
$dbHost = 'localhost';
$dbUser = 'indiaeve_ERRORxFF';
$dbPass = '@ERRORxFF';
$dbName = 'indiaeve_UrlShortener';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$results = [];
$search = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search = trim($_POST['search']);
    $query = "SELECT code, url, clicks FROM urls WHERE code = ? OR url LIKE ?";
    $stmt = $conn->prepare($query);
    $likeSearch = "%$search%";
    $stmt->bind_param("ss", $search, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>URL Analytics</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; text-align: center; margin: 0; }
        .header { background: #fff; padding: 15px; font-weight: bold; font-size: 18px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .container { max-width: 600px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        input, button { font-size: 14px; padding: 10px; margin: 5px 0; width: 100%; border-radius: 6px; }
        button { background: #5A4FFF; color: #fff; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        a { color: #5A4FFF; text-decoration: none; }
    </style>
</head>
<body>

    <div class="header">URL Analytics</div>

    <div class="container">
        <h2>Search by Code or URL</h2>
        <form method="POST" action="">
            <input type="text" name="search" placeholder="Enter code or URL" value="<?= htmlspecialchars($search) ?>" required>
            <button type="submit">Search</button>
        </form>

        <?php if (!empty($results)): ?>
            <table>
                <tr>
                    <th>Code</th>
                    <th>URL</th>
                    <th>Clicks</th>
                </tr>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['code']) ?></td>
                        <td><a href="<?= htmlspecialchars($row['url']) ?>" target="_blank"><?= htmlspecialchars($row['url']) ?></a></td>
                        <td><?= $row['clicks'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <p>No results found.</p>
        <?php endif; ?>
    </div>

</body>
</html>
