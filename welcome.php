<?php
session_start();

// If user is NOT logged in → block access and redirect
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Logout handler
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-300">

    <div class="bg-white p-10 rounded-xl shadow-2xl text-center w-[90%] max-w-md">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!
        </h1>

        <a href="welcome.php?logout=1"
           class="block w-full py-3 bg-rose-600 text-white text-lg font-bold
                  rounded-lg hover:bg-rose-700 transition active:scale-95">
            Logout
        </a>

    </div>

</body>
</html>
