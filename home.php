<?php
session_start();

if (!isset($_SESSION['userId'])) {
    header('Location: index.php');
    exit;
}

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit;
}

$title = "DevOps Terminal";
$subtitle = "Dashboard";
require_once("includes/header.php");
?>

<body>
    <main class="login-page">
        <section class="home-card">
            <h1>Logged in Successfully!</h1>

            <p class="subtitle">
                Welcome to the DevOps Terminal Exam application.
            </p>

            <p>
                Signed in as:
                <strong><?php echo htmlspecialchars($_SESSION['userEmail']); ?></strong>
            </p>

            <a href="home.php?logout=1" class="login-button"
               style="display:block; text-decoration:none;">
                Logout
            </a>
        </section>
    </main>
</body>
</html>
