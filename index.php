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
<html>

<head>
  <title>Login</title>
  
</head>

<body>



  <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

    <h2 class="title">Login</h2>

    <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

    <input name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required>

    <div class="forgot-container">
        <a href="forgotPassword.php">Forgot Password?</a>
    </div>
    <button name="login">Login</button>


  </form>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background: #f0f2f5; /* FB-like background */
        margin: 0;
    }

  
    form {
        background-color: #fff; /* solid white card */
        padding: 2em 2.5em;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        width: 360px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

  
    .title {
        text-align: center;
        font-size: 2em;
        font-weight: bold;
        color: #1877f2; /* FB blue */
        margin-bottom: 1.5em;
    }


    input {
        width: 100%;
        padding: 12px 15px;
        
        border: 1px solid #ccd0d5;
        border-radius: 6px;
        font-size: 1em;
        transition: all 0.2s ease;
    }


    input:hover {
        border-color: #1877f2;
        box-shadow: 0 0 5px rgba(24, 119, 242, 0.3);
    }


    input:focus {
        outline: none;
        border-color: #1877f2;
        box-shadow: 0 0 5px rgba(24, 119, 242, 0.5);
        background-color: #f0f8ff;
    }


    .forgot-container {
        width: 100%;
        display: flex;
        justify-content: flex-end; 
        margin-bottom: 20px; 
    }

    .forgot-container a {
        font-size: 0.9em;
        color: #1877f2;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .forgot-container a:hover {
        text-decoration: underline;
        color: #165ec9;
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
        transition: background 0.2s ease;
        margin-top: 5px;
    }

    button:hover {
        background-color: #165ec9;
    }

    .error {
        color: red;
        margin-bottom: 1em;
        text-align: center;
        font-size: 0.9em;
    }




    @media (max-width: 400px) {
        form {
            width: 90%;
            padding: 1.5em;
        }
    }
</style>



</body>

</html>