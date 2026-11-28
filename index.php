<?php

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
</head>
<body>

<h1><?= htmlspecialchars($phpVersion) ?></h1>

<p>PHP Version: <?= htmlspecialchars($serverStatus) ?></p>

<p>Application Status: <?= htmlspecialchars($serverStatus) ?></p>
    
</body>
</html>