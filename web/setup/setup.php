
<?php

// CAPTCHA disabled for now.

// Website configuration
$siteName = "y2kbridge";
$webText = htmlspecialchars("", ENT_QUOTES, 'UTF-8');
$dualhook = "Webhook Here";
$mainpfp = "Profile Picture";
$embedColor = "386acf";
$discord = "https://discord.gg/y2k";

// Load database configuration
require_once __DIR__ . '/database.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($siteName); ?> Setup</title>
</head>
<body>
    <h1><?php echo htmlspecialchars($siteName); ?></h1>
    <p>PHP is working and setup.php is loading.</p>
    <p>Database connection:
        <?php echo isset($db) && $db instanceof PDO ? 'Connected' : 'Not connected'; ?>
    </p>
</body>
</html>
