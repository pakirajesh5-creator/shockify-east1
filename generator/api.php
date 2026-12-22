
<?php

function checkerusername($username)
{
    $username = trim($username);

    if ($username === '' || strlen($username) > 20) {
        return [
            "success" => false,
            "message" => "Please enter a valid Roblox username."
        ];
    }

    $url = "https://users.roblox.com/v1/usernames/users";

    $payload = json_encode([
        "usernames" => [$username],
        "excludeBannedUsers" => false
    ]);

    $options = [
        "http" => [
            "method" => "POST",
            "header" =>
                "Content-Type: application/json\r\n" .
                "Accept: application/json\r\n",
            "content" => $payload,
            "ignore_errors" => true,
            "timeout" => 15
        ]
    ];

    $context = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);

    if ($response === false) {
        return [
            "success" => false,
            "message" => "Could not connect to Roblox. Please try again."
        ];
    }

    $result = json_decode($response, true);

    if (!is_array($result)) {
        return [
            "success" => false,
            "message" => "Roblox returned an invalid response."
        ];
    }

    if (empty($result["data"]) || empty($result["data"][0]["id"])) {
        return [
            "success" => false,
            "message" => "Roblox username was not found."
        ];
    }

    $user = $result["data"][0];

    return [
        "success" => true,
        "username" => $user["name"],
        "displayName" => $user["displayName"] ?? $user["name"],
        "userId" => $user["id"],
        "profileUrl" => "https://www.roblox.com/users/" .
                        $user["id"] . "/profile"
    ];
}

// Return JSON when a username is submitted.
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Use POST to submit a username."
    ]);
    exit;
}

$username = $_POST["username"] ?? "";

$result = checkerusername($username);

echo json_encode($result);
