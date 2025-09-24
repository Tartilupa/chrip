<?php

session_start();

if (isset($_SESSION['username'])){
    $username = $_SESSION['username'];
}


$servername = "localhost";
$dbname     = "chirp";
$dbusername = "root";
$dbpassword = "";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

if (isset($_POST['postsub'])) {
    $post = htmlspecialchars($_POST['post']);

    $postsql = "INSERT INTO posts (author, content) VALUES (?, ?);";
    $poststmt = $conn->prepare($postsql);
    $poststmt->bind_param("ss", $username, $post);
    $poststmt->execute();
    $post = null;
    
    header("Location: index.php");
    die();
}

$getpstmt = $conn->prepare("SELECT * FROM posts ORDER BY date DESC;");
$getpstmt->execute();
$getpresult = $getpstmt->get_result();


$posts = [];
while ($row = $getpresult->fetch_assoc()) {
    $posts[] = $row;
}