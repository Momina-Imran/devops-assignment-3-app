<?php
date_default_timezone_set('Asia/Karachi');

session_start();

$title = "DevOps Lab Terminal";
$subtitle = "Login";

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = (int)(getenv('DB_PORT') ?: 3306);
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASSWORD') ?: 'root';
$dbName = getenv('DB_NAME') ?: 'devopsterminal';

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

if ($conn->connect_error) {
    die("Database connection failed. Please try again later.");
}

$conn->set_charset("utf8mb4");

$loginError = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $loginError = "Please enter a valid email and password.";
    } else {
        $sql = "SELECT user_id, user_email, user_isactive
                FROM theusers
                WHERE user_email = ? AND user_password = ?";

        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ss", $email, $password);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if ((int)$user['user_isactive'] === 1) {
                    session_regenerate_id(true);
                    $_SESSION['userId'] = $user['user_id'];
                    $_SESSION['userEmail'] = $user['user_email'];

                    $stmt->close();
                    $conn->close();

                    header('Location: home.php');
                    exit;
                } else {
                    $loginError = "Your account is inactive.";
                }
            } else {
                $loginError = "Incorrect email or password. Please try again.";
            }

            $stmt->close();
        } else {
            $loginError = "Unable to process your request.";
        }
    }
}

$conn->close();
?>

<?php require_once("includes/header.php"); ?>

<body>
    <main class="login-page">
        <section class="login-card">
            <img class="logo" src="assets/img/logo.png" alt="Application logo">

            <h1>Welcome Back</h1>
            <p class="subtitle">DevOps Terminal Exam</p>

            <?php if ($loginError !== ''): ?>
                <div class="alert" role="alert">
                    <?php echo htmlspecialchars($loginError); ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button type="submit" id="m_login_signin_submit" class="login-button">
                    Sign In
                </button>
            </form>

            <p class="subtitle" style="margin: 24px 0 0;">
                Department of Computer Science<br>
                COMSATS University Islamabad
            </p>
        </section>
    </main>
</body>
</html>
