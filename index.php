<?php
session_start();

$username = $_SESSION['username'] ?? null;
if ($username) {
    setcookie('username', $username, time() + 86400, "/");
}

$servername = "localhost";
$dbname     = "chirp";
$dbusername = "root";
$dbpassword = "";

// povezava z bazo
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Povezava ni uspela: " . $conn->connect_error);
}

$sql = "
    SELECT posts.*, users.verify
    FROM posts
    JOIN users ON posts.author = users.username
    ORDER BY posts.date DESC
";
$result = $conn->query($sql);
$posts  = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<?php include 'overall-header.php'; ?>
    <div class="main">
        <?php if ($username == null): ?>
            <div class="login"><h1>Please login to continue!</h1></div>
        <?php else: ?>
            <form action="post.php" method="post">
                <div class="posts">
                    <label for="post">Post content: </label>
                    <input name="post" placeholder="Put posts content">
                    <button name="postsub" type="submit">Post</button>
                </div>
            </form>
            <br>
            <div class="getpost">
                <hr>
                <?php foreach ($posts as $post): ?>
                    <div class="post-box">
                        <strong>
                            <a href="profile.php?name=<?= htmlspecialchars($post['author'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($post['author'], ENT_QUOTES, 'UTF-8') ?>
                                <?= $post['verify'] == 1 ? "✔" : "" ?>
                            </a>
                        </strong><br>
                        <?= nl2br(htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8')) ?><br>
                        <em><?= htmlspecialchars($post['date'], ENT_QUOTES, 'UTF-8') ?></em>
                    </div>
                <?php endforeach; ?>
                <hr>
            </div>
        <?php endif; ?>
    </div>
<?php include 'overall-footer.html'; ?>
</body>
</html>
