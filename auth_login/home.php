<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'Auth.php';
require_once 'Database.php';

redirect_if_not_authenticated();

$username = $_SESSION['username'] ?? 'User';
$user_email = $_SESSION['user_email'] ?? 'N/A';
$user_count = get_user_count();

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
            max-width: 500px;
            text-align: center;
        }
        .card h2 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2563eb;
        }
        .card p {
            font-size: 1rem;
            color: #4b5563;
            margin-bottom: 20px;
        }
        .info-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: left;
        }
        .info-box strong {
            display: block;
            font-size: 0.85rem;
            color: #2563eb;
            margin-bottom: 4px;
        }
        .info-box span {
            display: block;
            font-size: 1.05rem;
            font-weight: bold;
            color: #1f2937;
        }
        .btn-logout {
            display: inline-block;
            padding: 10px 20px;
            background-color: #ef4444;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-logout:hover {
            background-color: #dc2626;
        }
    </style>
</head>
<body>
    <div class="card">
HTML;
}

function render_footer() {
    return <<<HTML
    </div>
</body>
</html>
HTML;
}

echo render_header('Welcome Home');
?>

    <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
    <p>You have successfully authenticated and reached the protected area.</p>

    <div class="info-box">
        <strong>Your Email:</strong>
        <span><?php echo htmlspecialchars($user_email); ?></span>
    </div>

    <div class="info-box">
        <strong>Total Users Registered:</strong>
        <span><?php echo $user_count; ?></span>
    </div>

    <a href="logout.php" class="btn-logout">Logout</a>

<?php echo render_footer(); ?>
