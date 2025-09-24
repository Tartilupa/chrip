<?php

if (isset($_COOKIE['username'])) {
    $_SESSION['username'] = $_COOKIE['username'];
    $username = $_SESSION['username'];
}
else {
    $username = null;
}
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    setcookie('username', $username, time() + 86400, "/");
}
else {
    $username = null;
}





?>

<!DOCTYPE html>
<html>
<head>
    <title>Chirp</title>
    <style>
        .post-box {
            background-color: #fff;
            border: 3px solid #03a5fc;
            width: 300px;
            padding: 15px;
            margin: 15px auto;
            overflow-wrap: break-word;
        }

        .post-box a {
            text-decoration: none;
            color: #000;
            font-weight: bold;
        }

        .post-box a:hover {
            color: #03a5fc;
        }

        .top-menu {
            display: flex;
            height: 72px;
            color: black;
            font-family: sans-serif;
            background: #144e61;
            background: linear-gradient(90deg,rgba(20, 78, 97, 1) 0%, rgba(76, 155, 186, 1) 35%, rgba(112, 165, 230, 1) 64%, rgba(28, 117, 153, 1) 100%);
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
        .status {
            flex: 1;
            font-size: 11px;
        }
        .getpost a {
            text-decoration: none;
        }
        .getpost {
            float: right;
            margin-right: 72px;
        }
        .getpost p {
            width: 300px;
            overflow-wrap: break-word;
            white-space: normal;
        }
        .posts {
            text-align: right;
            margin-right: 72px;
        }
    </style>
</head>
<body>
    <div class="top-menu">
        <div class="title"><img style="height: 150px; margin-top: 55px;"  src="logo.png"></div>
        <div class="menu">
            <?php if ($username): ?>
                Welcome, <?php echo htmlspecialchars($username); ?> |
                <a href="index.php">Home</a> |
                <a href="friends.php">Friends</a> |
                <a href="editprofile.php">Edit profile</a> |
                <a href="members.php">Members</a> |
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="register.html">Register</a> |
                <a href="login.html">Login</a> |
            <?php endif; ?>
        </div>
    </div>

    <hr>