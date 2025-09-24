<?php
session_start();

$username = $_SESSION['username'];

if ($username == null) {
    header("Location: index.php");
}


$servername = "localhost";
$dbname = "chirp";
$dbusername = "root";
$dbpassword = "";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

$public_users = [];
$sql = "SELECT username FROM users WHERE privacy = 'public'";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $public_users[] = $row['username'];
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Chirp</title>
    <style>
        .top-menu {
            display: flex;
            height: 72px;
            color: black;
            font-family: sans-serif;
            background: linear-gradient(90deg,rgba(24, 109, 143, 1) 0%, rgba(133, 211, 242, 1) 52%, rgba(83, 193, 237, 1) 100%);
            padding: 0 15px;
            align-items: center;
        }
        .title {
            flex: 1;
            font-size: 24px;
        }
        .menu a {
            margin-left: 10px;
            text-decoration: none;
            color: white;
        }
        .main {
            font-family: sans-serif;
            padding: 20px;
        }
        .main a {
            text-decoration: none;
            font-size: 17px;

        }
        .getpost p {
            border: 1px solid black;
            padding: 5px;
        }
    </style>
</head>
<?php include 'overall-header.php'; ?>
    <div class="main">
        <ul>
            <?php foreach($public_users as $name): ?>
                <li>
                    <a href="profile.php?name=<?php echo urlencode($name); ?>">
                        <?php echo htmlspecialchars($name); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php include 'overall-footer.html'; ?>
</body>
</html>
