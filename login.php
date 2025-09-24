<?php
$servername = "localhost";
$dbname     = "chirp";
$dbusername = "root";
$dbpassword = "";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // 1️⃣  iščemo samo po uporabniškem imenu
    $sql  = "SELECT password FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $hashDb = $row['password'];

        // 2️⃣  preverimo hash
        if (password_verify($password, $hashDb)) {
            $_SESSION['username'] = $username;
            header("Location: index.php");
            exit;
        } else {
            echo "Napačno geslo.";
        }
    } else {
        echo "Uporabnik ne obstaja.";
    }

    $stmt->close();
    $conn->close();
}
