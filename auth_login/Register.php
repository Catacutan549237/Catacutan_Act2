<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'Auth.php';
require_once 'Database.php';

redirect_if_authenticated();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        if (find_user_by_email($email)) {
            $error = 'This email is already registered. Try logging in.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            if (create_user($email, $hashed_password, $username)) {
                $success = 'Registration successful! You can now <a href="login.php" class="font-semibold text-blue-600 hover:text-blue-700">log in</a>.';
                $_POST = [];
            } else {
                $error = 'A database error occurred during registration.';
            }
        }
    }
}

function render_header(string $title) {
    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: sans-serif;
        }
        body {
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .card h2 {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            color: #1f2937;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 5px;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }
        .btn-submit {
            width: 100%;
            padding: 10px;
            background-color: #3b82f6;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #2563eb;
        }
        .message {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 0.9rem;
            font-weight: bold;
            border: 1px solid;
        }
        .message.error {
            background-color: #fcebeb;
            color: #ef4444;
            border-color: #ef4444;
        }
        .message.success {
            background-color: #d1fae5;
            color: #10b981;
            border-color: #10b981;
        }
        .footer-text {
            text-align: center;
            margin-top: 15px;
            font-size: 0.85rem;
            color: #6b7280;
        }
        .footer-text a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }
        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Register Account</h2>
HTML;
}

function render_footer() {
    return <<<HTML
    </div>
</body>
</html>
HTML;
}

echo render_header('Register');

if ($error) {
    echo '<div class="message error">' . htmlspecialchars($error) . '</div>';
}
if ($success) {
    echo '<div class="message success">' . $success . '</div>';
}
?>

<form action="register.php" method="POST">
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="form-group">
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </div>
    <button type="submit" class="btn-submit">Register</button>
</form>
<p class="footer-text">
    Already have an account? <a href="login.php">Login here</a>
</p>

<?php echo render_footer(); ?>

