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

$requestUri = trim($_SERVER['REQUEST_URI'], '/');
$code = basename($requestUri);

if (empty($code)) {
    showError();
}

$stmt = $conn->prepare("UPDATE urls SET clicks = clicks + 1 WHERE code = ?");
$stmt->bind_param("s", $code);
$stmt->execute();
$stmt->close();

$stmt = $conn->prepare("SELECT url FROM urls WHERE code = ?");
$stmt->bind_param("s", $code);
$stmt->execute();
$stmt->bind_result($url);
if (!$stmt->fetch()) {
    $stmt->close();
    showError();
}
$stmt->close();

$conn->close();

header("Location: $url", true, 302);
exit;

function showError() {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <title>Invalid URL</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Short URL not found!',
                text: 'Contact Support',
                confirmButtonText: 'Contact Support'
            }).then(() => {
                window.location.href = '/';
            });
        </script>
    </body>
    </html>
    <?php
    exit;
}
?>
