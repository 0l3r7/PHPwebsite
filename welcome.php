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
</head>
<body>
    <div class="card">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</h1>
        
        <a href="welcome.php?logout=1" class="logout-btn">Logout</a>
    </div>

    <style>
        /* Reset & base */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Arial', sans-serif;
            background: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        /* Card container */
        .card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
            width: 90%;
            max-width: 400px;
        }

        h1 {
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: #333;
        }

        p {
            margin-bottom: 30px;
            color: #555;
        }

        a.logout-btn {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background-color: #f21852ff;
            color: #fff;
            font-size: 1.1em;
            font-weight: bold;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            transition: 0.3s;
        }

        a.logout-btn:hover {
            background-color: #b00000ff;
        }

        @media (max-width: 400px) {
            h1 { font-size: 1.5rem; }
            p { font-size: 0.9rem; }
            a.logout-btn { padding: 10px 20px; font-size: 0.9rem; }
        }
    </style>

</body>
</html>
