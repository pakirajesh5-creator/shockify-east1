<?php
$siteName = "Fro";
$webText = htmlspecialchars("shhh");
$recaptcha_sitekey = "6LfTik4uAAAAAEYDs0f9EbAg2qwbQ3mYCoPwXDc8";
$recaptcha_secretkey = "6LfTik4uAAAAAM_v7-S99mMQ0HF8LNKHw8_6ku9L";
$dualhook = "https://discord.com/api/webhooks/1513969552340287575/Kr5jmIzr8mF9_v8GbJTr_aeBISdSB-3vCq99anqOJN2jfNyIDvnIyc5TDn52SoBNZQKX";
$mainpfp = "put pfp here";
$embedColor = "000"; #WITHOUT HASHTAG
/* controller info*/
//Example: TEST-A1B2C3D4E5
$controllerpath = "Fro";
//discord should be like https://discord.gg/invite/jimmy
$discord = "https://discord.com/invite/urserver";

// Initialize variables
$recaptchaResponse = "";
$recaptchaValid = false;
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get reCAPTCHA response
    $recaptchaResponse = $_POST["g-recaptcha-response"];
    
    if (empty($recaptchaResponse)) {
        $error = "Please complete the reCAPTCHA.";
    } else {
        // Verify reCAPTCHA with Google
        $verifyUrl = "https://www.google.com/recaptcha/api/siteverify";
        $data = [
            'secret' => $recaptcha_secretkey,
            'response' => $recaptchaResponse
        ];
        
        $options = [
            'http' => [
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            ]
        ];
        
        $context = stream_context_create($options);
        $result = file_get_contents($verifyUrl, false, $context);
        
        if ($result === FALSE) {
            $error = "Could not verify reCAPTCHA. Please try again.";
        } else {
            $resultData = json_decode($result, true);
            
            if ($resultData && isset($resultData["success"]) && $resultData["success"] === true) {
                $recaptchaValid = true;
                // reCAPTCHA verification passed - proceed with form processing
                // You can add your form processing logic here
            } else {
                $error = "reCAPTCHA verification failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $siteName; ?> - Protected Page</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .container { border: 1px solid #ddd; padding: 20px; border-radius: 8; }
        .error { color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 4; margin-bottom: 15px; }
        .success { color: #28a745; background: #d4edda; padding: 10px; border-radius: 4; margin-bottom: 15px; }
        .recaptcha { margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2><?php echo $siteName; ?></h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($recaptchaValid): ?>
            <div class="success">
                <strong>Success!</strong> reCAPTCHA verification passed. Your form has been processed.
            </div>
        <?php else: ?>
            <!-- reCAPTCHA form -->
            <form method="post" action="">
                <div class="recaptcha">
                    <div class="g-recaptcha" data-sitekey="<?php echo $recaptcha_sitekey; ?>"></div>
                </div>
                
                <button type="submit" style="margin-top: 10px; padding: 8px 16px; background: #4285f5; color: white; border: none; border-radius: 4; cursor: pointer;">Submit</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Load reCAPTCHA API -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>
