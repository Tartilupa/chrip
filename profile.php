<?php

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

session_start();

$profile = $_GET["name"] ?? '';

$servername = "localhost";
$dbname = "chirp";
$dbusername = "root";
$dbpassword = "";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

$username = $_SESSION['username'] ?? '';

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $profile);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$profile_fullname = $row['fullname'] ?? '';
$profile_username = $row['username'] ?? '';
$profile_age = $row['age'] ?? '';
$bio = $row['bio'] ?? '';
$privacy = $row['privacy'] ?? '';
$contact = $row['email'] ?? '';
$user_school = $row['school'] ?? '';
$user_interests = $row['interests'] ?? '';

$idt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$idt->bind_param("s", $profile);
$idt->execute();
$id_result = $idt->get_result()->fetch_assoc();
$profile_id = $id_result['id'] ?? null;

if (isset($_POST["add"]) && $profile_id && $username) {
    $addsql = "UPDATE users SET friends = 
               CASE 
                   WHEN friends = '' OR friends IS NULL THEN ? 
                   ELSE CONCAT(friends, ',', ?) 
               END
               WHERE username = ?";
    $addstmt = $conn->prepare($addsql);
    $addstmt->bind_param("sss", $profile_id, $profile_id, $username);
    $addstmt->execute();
}

$owner = ($username === $profile_username) ? 1 : 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <style>
        body { font-family: sans-serif; }
        .main {
            padding: 20px;
            background-color: white;
            border: 3px #03a5fc solid;
            width: 300px;
            position: relative;
            margin-bottom: 20px;
        }
        .main ul { list-style: none; padding-left: 0; }
        .main hr { border-color: black; border-style: solid; }
        .main .labeldet {
            position: absolute;
            top: -10px;
            left: 10px;
            background: white;
            padding: 0 5px;
            font-weight: bold;
            font-size: 16px;
        }

        .basicinfo {
            float: right;
            background-color: white;
            border: 3px #03a5fc solid;
            width: 300px;
            position: relative;
            padding: 20px;
            
        }
        .basicinfo .label {
            position: absolute;
            top: -10px;
            left: 10px;
            background: white;
            padding: 0 5px;
            font-weight: bold;
            font-size: 16px;
        }
        .basicinfo ul { list-style: none; padding-left: 0; }

        .all {
            display: flex;
            justify-content: flex-start;
            gap: 20px;
        }
        .all p {
            overflow-wrap: break-word;
            white-space: normal;
        }
        .basicinfo hr { border-color: black; border-style: solid; }
    </style>
</head>
<body>
<?php include 'overall-header.php'; ?>

<?php if ($privacy == "private" && $owner == 0): ?>
    <h1>Account does not exist or is set to private.</h1>
<?php else: ?>
<div class="all">
    <div class="main">
        <div class="detailes">
            <span class="labeldet">Details</span>
            <h1><?php echo htmlspecialchars($profile_fullname, ENT_QUOTES, 'UTF-8'); ?></h1>
            <ul>
                <hr>
                <li><p>Username: <?php echo htmlspecialchars($profile_username, ENT_QUOTES, 'UTF-8'); ?></p></li>
                <hr>
                <li><p>Age: <?php echo htmlspecialchars($profile_age, ENT_QUOTES, 'UTF-8'); ?></p></li>
                <hr>
                <li><p>Sex: male/female</p></li>
                <hr>
                <li><p>Bio: <?php echo htmlspecialchars($bio, ENT_QUOTES, 'UTF-8'); ?></p></li>

                <?php if ($privacy == "public" || $owner == 1): ?>
                    <hr>
                    <li><p>Contact: <?php echo htmlspecialchars($contact, ENT_QUOTES, 'UTF-8'); ?></p></li>
                <?php endif; ?>
                <hr>
            </ul>
            <form method="post">
                <button type="submit" name="add">Add friend</button>
            </form>
        </div>
    </div>

    <div class="basicinfo">
        <span class="label">Basic Info</span>
        <ul>
            <hr>
            <li><p>School: <?php echo htmlspecialchars($user_school, ENT_QUOTES, 'UTF-8'); ?></p></li>
            <hr>
            <li><p>Interests: <?php echo htmlspecialchars($user_interests, ENT_QUOTES, 'UTF-8'); ?></p></li>
            <hr>
        </ul>
    </div>
</div>
<?php endif; ?>

<?php include 'overall-footer.html'; ?>
</body>
</html>
