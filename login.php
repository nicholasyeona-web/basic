<?php
session_start();

// 1. If the user is already logged in, send them straight to the dashboard
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit(); // Always exit after a redirect
}

// 2. Process the login form if submitted
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = new PDO("mysql:host=localhost;dbname=b18_cms", "root", "");
    // Set PDO error mode to exception for better debugging
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "SELECT * FROM users WHERE username = :username LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->execute([':username' => $username]);
    
    // Use fetch() instead of fetchAll() since we only expect one row
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 3. Verify user exists AND password matches
    if ($user && password_verify($password, $user['password'])) {
        // Log the user in
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
        exit(); 
    } else {
        // Generic error message for security (don't tell them if the user or password was wrong)
        $error = "Invalid username or password.";
    }
}
?>

<?php if (isset($error)): ?>
    <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>