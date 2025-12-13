<?php
session_start();
require "users.php";

$username = $password = "";
$error = "";

function data_input($data)
{
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = data_input($_POST["username"]);
  $password = data_input($_POST["password"]);

  // Check if username exists and password matches
  if (!isset($users[$username]) || !password_verify($password, $users[$username]["password"])) {
    $error = "Invalid username or password.";
  } else {
    $_SESSION["username"] = $username;
    header("Location: welcome.php");
    exit;
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Tailwind import -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-300">

  <form method="post"
        action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>"
        class="bg-white shadow-lg w-full max-w-sm p-8 rounded-xl shadow-2xl flex flex-col">

    <h2 class="text-3xl font-extrabold text-blue-600 text-center mb-6">
      Login
    </h2>

    <?php if (!empty($error)): ?>
      <p class="text-red-500 text-sm text-center mb-4">
        <?= $error ?>
      </p>
    <?php endif; ?>

    <input
      name="username"
      placeholder="Username"
      required
      class="w-full mb-4 px-4 py-3 border border-gray-300 rounded-lg
             focus:outline-none focus:ring-2 focus:ring-blue-500
             focus:border-blue-500 transition">

    <!-- password input
      -->
    <input
      type="password"
      name="password"
      placeholder="Password"
      required
      class="w-full mb-3 px-4 py-3 border border-gray-300 rounded-lg
             focus:outline-none focus:ring-2 focus:ring-blue-500
             focus:border-blue-500 transition">
    
    <!-- forgot pasword link -->
    <div class="text-right mb-6">
      <a href="forgotPassword.php"
         class="text-sm text-blue-600 hover:underline active:scale-95">
        Forgot Password?
      </a>
    </div>

    <button
      name="login"
      class="w-full bg-blue-600 text-white py-3 rounded-lg
             font-semibold text-lg hover:bg-blue-700 transition active:scale-95">
      Login
    </button>

  </form>

</body>
</html>