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
         echo <<<HTML
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <title>Reset Password</title>
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <script src="https://cdn.tailwindcss.com"></script>
                </head>
                <body class="min-h-screen flex items-center justify-center bg-gray-300">

                    <div class="bg-white m-4 w-full max-w-xl p-14 sm:max-w-sm sm:p-10 rounded-2xl shadow-lg text-center">
                        
                        <h3 class="text-3xl font-bold text-blue-600 mb-6">
                            Reset Password Link (Demo Only)
                        </h3>

                        <p class="text-lg text-gray-700 mb-8">
                            A reset link for <b>{$email}</b> would be emailed.
                        </p>

                        <a href="index.php"
                        class="inline-block w-full bg-green-600 text-white py-4 rounded-xl
                                font-bold text-lg hover:bg-green-700 transition">
                            Back to Login
                        </a>

                    </div>

                </body>
                </html>
            HTML;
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-300">

<form method="post"
      class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm flex flex-col">

    <h2 class="text-2xl font-bold text-black text-center mb-6">
        Forgot Password
    </h2>

    <?php if (!empty($error)) echo "<p class='text-red-500 text-sm text-center mb-4'>$error</p>"; ?>

    <input type="text" name="username"
           placeholder="Enter your username"
           value="<?php echo htmlspecialchars($username); ?>"
           required
           class="mb-4 px-4 py-3 border border-gray-300 rounded-lg
                  focus:outline-none focus:ring-2 focus:ring-blue-500">

    <input type="email" name="email"
           placeholder="Enter your email"
           value="<?php echo htmlspecialchars($email); ?>"
           required
           class="mb-6 px-4 py-3 border border-gray-300 rounded-lg
                  focus:outline-none focus:ring-2 focus:ring-blue-500">

    <button type="submit" name="reset"
            class="bg-blue-600 text-white py-3 rounded-lg font-semibold
                   hover:bg-blue-700 transition active:scale-95">
        Reset Password
    </button>

    <a href="index.php"
       class="text-sm text-blue-600 text-center mt-4 hover:underline">
        Back to Login
    </a>
</form>

</body>
</html>