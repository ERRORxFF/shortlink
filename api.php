<?php
$dbHost = 'localhost';
$dbUser = 'indiaeve_ERRORxFF';
$dbPass = '@ERRORxFF';
$dbName = 'indiaeve_UrlShortener';

$allowedDomains = [
    'example.com',
    'anotherdomain.com'
];

$baseDomain = 'game.biobattle.me';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function generateShortCode($length = 5) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $result = '';
    for ($i = 0; $i < $length; $i++) {
        $result .= $characters[random_int(0, strlen($characters) - 1)];
    }
    return $result;
}

$shortUrl = '';
$showError = '';
$showSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetUrl = $_POST['url'] ?? '';
    $referrer = parse_url($targetUrl, PHP_URL_HOST);

    if (!in_array($referrer, $allowedDomains)) {
        $showError = "Domain is not registered for shortner access";
    } else {
        do {
            $shortCode = generateShortCode();
            $stmt = $conn->prepare("SELECT id FROM urls WHERE code = ?");
            $stmt->bind_param("s", $shortCode);
            $stmt->execute();
            $stmt->store_result();
            $exists = $stmt->num_rows > 0;
            $stmt->close();
        } while ($exists);

        $stmt = $conn->prepare("INSERT INTO urls (code, url) VALUES (?, ?)");
        $stmt->bind_param("ss", $shortCode, $targetUrl);
        if ($stmt->execute()) {
            $shortUrl = "https://$baseDomain/$shortCode";
            $showSuccess = true;
        } else {
            $showError = "Database error.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Web Shortener</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; text-align: center; margin: 0; }
        .header { background: #fff; padding: 15px; font-weight: bold; font-size: 18px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .container { max-width: 400px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        input, button { font-size: 14px; padding: 10px; margin: 5px 0; width: 100%; border-radius: 6px; }
        button { background: #5A4FFF; color: #fff; border: none; cursor: pointer; }
        .result-box { margin-top: 20px; padding: 15px; border-radius: 8px; background: #e6f9ec; border: 1px solid #b3f2c7; text-align: left; }
        .copy-btn { margin-top: 10px; background: #e0e0e0; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer; }
        a { text-decoration: none; color: #5A4FFF; word-break: break-word; }
    </style>
</head>
<body>

    <div class="header">Web Shortener</div>

    <div class="container">
        <h2>Shorten Your URL</h2>
        <form method="POST" action="">
            <input type="text" name="url" placeholder="Enter full URL" required>
            <button type="submit">Shorten URL →</button>
        </form>

        <?php if ($showSuccess): ?>
            <div class="result-box">
                <div style="color: #28a745; font-weight: bold;">Short URL created!</div>
                <a href="<?= $shortUrl ?>" target="_blank"><?= $shortUrl ?></a><br>
                <button class="copy-btn" onclick="copyLink()">📋 Copy</button>
            </div>
        <?php endif; ?>
    </div>

    <script>
        <?php if ($showError): ?>
            Swal.fire({
                icon: 'error',
                title: '<?= $showError ?>'
            });
        <?php endif; ?>

        <?php if ($showSuccess): ?>
            Swal.fire({
                icon: 'success',
                title: 'Shortner generated',
                timer: 2000,
                timerProgressBar: true,
                toast: true,
                position: 'top'
            });
        <?php endif; ?>

        function copyLink() {
            const link = "<?= $shortUrl ?>";
            navigator.clipboard.writeText(link).then(function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied to clipboard!',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1500
                });
            });
        }
    </script>

</body>
</html>
