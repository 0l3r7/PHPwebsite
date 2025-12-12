<?php
require "users.php";

$error = "";
$username = "";
$email = "";

if (isset($_POST["reset"])) {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);

    // Check if user exists and email matches
    if (isset($users[$username]) && $users[$username]["email"] === $email) {
         echo '
        <!DOCTYPE html>
        <html>
        <head>
            <title>Password Reset</title>
            <style>
                body {
                    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    background: #f0f2f5;
                    margin: 0;
                }
                .card {
                    background: #fff;
                    padding: 2em 2.5em;
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    width: 360px;
                    text-align: center;
                }
                h3 {
                    color: #1877f2;
                    margin-bottom: 1em;
                }
                p {
                    font-size: 1em;
                    margin-bottom: 1.5em;
                }
                a {
                    display: inline-block;
                    padding: 10px 20px;
                    text-decoration: none;
                    color: #fff;
                    background-color: #1877f2;
                    border-radius: 6px;
                    font-weight: bold;
                    transition: background 0.2s ease;
                }
                a:hover {
                    background-color: #165ec9;
                }
                @media (max-width: 600px) {
                    .card {
                        width: 90%;
                        padding: 2em;
                    }
                }
            </style>
        </head>
        <body>
            <div class="card">
                <h3>Reset Password Link (Demo Only)</h3>
                <p>A reset link for <b>' . htmlspecialchars($email) . '</b> would be emailed.</p>
                <a href="index.php">Back to Login</a>
            </div>
        </body>
        </html>';
        exit;
    } else {
        $error = "Username or email does not match our records.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>
<form method="post" action="">
    <h2>Forgot Password</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <input type="text" name="username" placeholder="Enter your username" value="<?php echo htmlspecialchars($username); ?>" required>
    <input type="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($email); ?>" required>
    <button type="submit" name="reset">Reset Password</button>
    <a href="index.php">Back to Login</a>
</form>

<style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f0f2f5;
            margin: 0;
        }
        form {
            background: #fff;
            padding: 2em;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            width: 360px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h2 { margin-bottom: 1.5em; color: #1877f2; }
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 12px;
            border: 1px solid #ccd0d5;
            border-radius: 6px;
            font-size: 1em;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #1877f2;
            color: #fff;
            font-size: 1.1em;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #165ec9;
        }
        .error {
            color: red;
            margin-bottom: 1em;
            text-align: center;
        }
        a {
            margin-top: 10px;
            text-decoration: none;
            color: #1877f2;
        }
        a:hover { text-decoration: underline; }
</style>
</body>
</html>
