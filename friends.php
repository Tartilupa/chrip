<?php
session_start();

// Povezava do baze
$servername = "localhost";
$dbname = "chirp";
$dbusername = "root";
$dbpassword = "";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

// Preverimo, če je uporabnik prijavljen
if (!isset($_SESSION['username'])) {
    $username = null;
} else {
    $username = $_SESSION['username'];
}

// Če je prijavljen, pridobimo seznam ID-jev prijateljev
$friends_names = [];
if ($username) {
    $sql_friends_id = "SELECT friends FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql_friends_id);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $friends_id = $row['friends'];

    if ($friends_id) {
        // Razdelimo CSV v array
        $friends_array = explode(',', $friends_id);

        // Pripravimo placeholders za IN poizvedbo
        $placeholders = implode(',', array_fill(0, count($friends_array), '?'));
        $types = str_repeat('i', count($friends_array)); // vsi ID-ji so int

        $sql_friends_name = "SELECT username FROM users WHERE id IN ($placeholders)";
        $name_stmt = $conn->prepare($sql_friends_name);

        // Dinamično bind_param
        $name_stmt->bind_param($types, ...$friends_array);
        $name_stmt->execute();
        $name_result = $name_stmt->get_result();

        while($row = $name_result->fetch_assoc()) {
            $friends_names[] = $row['username'];
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>H4xdb</title>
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
    </style>
</head>
<?php include 'overall-header.php'; ?>

    <div class="main">
        <?php if (!$username): ?>
            <h1>Please login to continue!</h1>
        <?php else: ?>
            <h1>Friends:</h1>
            <?php if (empty($friends_names)): ?>
                <p>You don't have friends yet.</p>
            <?php else: ?>
                <ul>
                    <?php foreach($friends_names as $name): ?>
                        <li>
                            <a href="profile.php?name=<?php echo urlencode($name); ?>">
                                <?php echo htmlspecialchars($name); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php include 'overall-footer.html'; ?>
</body>
</html>
