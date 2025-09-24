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

if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

$get = "SELECT * FROM users WHERE username = ?;";
$gstmt = $conn->prepare($get);
$gstmt->bind_param("s", $username);
$gstmt->execute();

$result = $gstmt->get_result();
$row = $result->fetch_assoc();

$grinch = $row['privacy'];
$bioio = $row['bio'];
$interests = $row['interests'];
$schoolget = $row['school'];


if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $privacy = htmlspecialchars($_POST["privacy"]);
    $bio = htmlspecialchars($_POST["bio"]);
    $interestsdf = htmlspecialchars($_POST["interests"]);
    $school = htmlspecialchars($_POST["school"]);

    $sql = "UPDATE users SET privacy = ?, bio = ?, interests = ?, school = ? WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $privacy, $bio, $interestsdf, $school, $username);

    $stmt->execute();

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
            display: inline;
            font-family: sans-serif;
            padding: 20px;
        }
        .right {
            float: right;
        }
        .right a {
            text-decoration: none;
        }
    </style>
</head>
<?php include 'overall-header.php'; ?>
    <div class="main">
        <div class="right">
            <a href="profile.php?name=<?php echo $username; ?>">See your public profile.</a>
        </div>
        <form action="editprofile.php" method="post">
            <h1>Edit profile:</h1>
            <span>
                <label for="privacy">Change privacy (right now its on <?php echo $grinch; ?>)</label>
                <select name="privacy" id="privacy">
                    <option value="public"  <?= $grinch == 'public'  ? 'selected' : '' ?>>public</option>
                    <option value="private"  <?= $grinch == 'private'  ? 'selected' : '' ?>>private</option>
                    <option value="hc"  <?= $grinch == 'hc'  ? 'selected' : '' ?>>Hide Contact Only</option>
                </select>
            </span>
            <br>
            <br>
            <br>
            <span>
                <p style="display: inline;">Type your bio: </p>
                <textarea placeholder="type your bio" name="bio"><?php echo $bioio; ?></textarea>
            </span>
            <br>
            <br>
            <span>
                <p style="display: inline;">Set your interests: </p>
                <textarea placeholder="type your interests" name="interests"><?php echo $interests; ?></textarea>
            </span>
            <br>
            <br>
            <br>
            <span>
                <p style="display: inline;">Set your school: </p>
                <input name="school" value="<?php echo $schoolget; ?>">
            </span>

            <button type="submit">Save changes</button>
        </form>

    </div>
    <?php include 'overall-footer.html'; ?>
</body>
</html>
