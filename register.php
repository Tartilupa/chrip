<?php

$servername = "localhost";
$dbname = "chirp";
$dbusername = "root";
$dbpassword = "";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $username = htmlspecialchars($_POST["username"]);
    $password = htmlspecialchars($_POST["password"]);
    $fullname = htmlspecialchars($_POST["fullname"]);
    $mail = htmlspecialchars($_POST["email"]);
    $age = htmlspecialchars($_POST["age"]);

    if (isset($username, $password, $fullname, $age)) {
        $hashedPwd = password_hash($password, PASSWORD_DEFAULT);

        $check = "SELECT * FROM users WHERE username = ?;";
        $chc = $conn->prepare($check);
        $chc->bind_param("s", $username);
        $chc->execute();
        $result = $chc->get_result();

        if ($result->num_rows === 0) {
            $sql = "INSERT INTO users (username, password, fullname, age, email) VALUES (?, ?, ?, ?, ?);";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$username, $hashedPwd, $fullname, $age, $mail]);

            $conn = null;
            $stmt = null;

            die();
        } else {
            echo "User already exist.";
        }
    }
    else {
        echo "something went wrong";
    }


}