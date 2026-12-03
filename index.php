<?php

require_once __DIR__ . "/config/database.php";

$appName = "Docker NGINX Practice";
$phpVersion = PHP_VERSION;
$serverStatus = "Running";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($appName) ?></title>
    <link rel="stylesheet" href="./docker.css">
</head>
<body>

<header>
    <nav>
        <ul>
            <li>Home</li>
            <li>About</li>
            <li>Contact</li>
            
        </ul>
    </nav>
</header>



<div class="form-container">
   <h1>Sign-up</h1>

<form method="POST" action="">

<div class="form-group">
<label for="fname">First:</label>
<input type="text" name="fname" id="fname">
</div>


<div class="form-group">
<label for="lname">Last:</label>
<input type="text" name="lname" id="lname">
</div>

<div class="form-group">
<label for="email">Email:</label>
<input type="email" name="email" id="email">
</div>


<div class="form-group">
<label for="phone">Phone:</label>
<input type="tel" name="phone" id="phone">
</div>

<button type="submit">Sign up</button>

</form>
</div>


<footer>
    <p>Devops Practice</p>
</footer>
    
</body>
</html>