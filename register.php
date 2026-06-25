<?php
// register.php
header("Access-Control-Allow-Origin: *");

$host = "sql100.infinityfree.com";
$user = "if0_41406165";
$pass = "ghb5Lp66U20";
$db   = "if0_41406165_sandbox";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database engine unreachable.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $source   = isset($_POST['source']) ? trim($_POST['source']) : 'WEB';
    $apiKey   = isset($_POST['api_key']) ? $_POST['api_key'] : '';

    // Security check: If data is arriving from Python, validate a private token
    if ($source === 'PYTHON' && $apiKey !== 'SecretSandboxToken123') {
        die("Error: Unauthorized API submission source.");
    }

    if (empty($username) || empty($email)) {
        die("Error: Form parameters cannot be blank.");
    }

    // Insert safely via prepared statement arrays
    $stmt = $conn->prepare("INSERT INTO users (username, email, source) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $source);

    if ($stmt->execute()) {
        echo "Success: Account registered inside the sandbox database.";
    } else {
        echo "Error: Username might already exist.";
    }
    $stmt->close();
}
$conn->close();
?>
