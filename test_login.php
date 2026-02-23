<?php
$url = "http://localhost/pet_adoption_api/login.php";

$data = [
    "email" => "john@example.com",
    "password" => "123456"
];

$options = [
    "http" => [
        "header"  => "Content-type: application/x-www-form-urlencoded",
        "method"  => "POST",
        "content" => http_build_query($data)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

echo $result;
?>