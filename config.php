<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'associations_db');

try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set character set to utf8mb4
    $pdo->exec("SET NAMES utf8mb4");
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}

function verifyLogin($pdo, $association_name, $email, $password) {
    try {
        // Prepare SQL statement to check credentials
        $sql = "SELECT id, username, password FROM associations WHERE username = :username AND email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'username' => $association_name,
            'email' => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify if user exists and password matches
        if ($user && password_verify($password, $user['password'])) {
            // Store user data in session
            $_SESSION['association_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            return true;
        }
        return false;
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return false;
    }
}

// Process login form if submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['association_name']) && isset($_POST['email2']) && isset($_POST['password'])) {
    $association_name = trim($_POST['association_name']);
    $email2 = trim($_POST['email2']);
    $password = $_POST['password'];

    if (verifyLogin($pdo, $association_name, $email2, $password)) {
        // If "Remember me" is checked, set a cookie
        if (isset($_POST['remember']) && $_POST['remember'] == 'on') {
            setcookie('association_login', base64_encode($email2), time() + (30 * 24 * 60 * 60), '/');
        }
        
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['login_error'] = "بيانات تسجيل الدخول غير صحيحة. يرجى المحاولة مرة أخرى.";
        header("Location: login.php");
        exit();
    }
}

// دالة للتحقق من تسجيل الدخول
function requireLogin() {
    // منع التخزين المؤقت
    header("Cache-Control: no-cache, no-store, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // إعادة التوجيه إذا لم يكن المستخدم مسجل الدخول
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }
}
?>
