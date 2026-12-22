
<?php

$username = "roblox";

$url = "https://users.roblox.com/v1/usernames/users";

$data = json_encode([
    "usernames" => [$username],
    "excludeBannedUsers" => false
]);

$options = [
    "http" => [
        "method" => "POST",
        "header" => "Content-Type: application/json\r\n",
        "content" => $data,
        "ignore_errors" => true,
        "timeout" => 15
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

if ($response === false) {
    die("Could not contact Roblox API.");
}

$result = json_decode($response, true);

if (!isset($result["data"][0]["id"])) {
    die("Username not found or Roblox returned an unexpected response.");
}

echo "Roblox API connection successful!<br>";
echo "Username: " .
    htmlspecialchars($result["data"][0]["name"]) . "<br>";
echo "User ID: " .
    htmlspecialchars((string)$result["data"][0]["id"]);

?>
