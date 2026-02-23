<?php
$url = "http://localhost/pet_adoption_api/register.php";

$data = [
    "full_name" => "John Doe",
    "email" => "john@example.com",
    "password" => "123456",
    "phone" => "09123456789",
    "address" => "Quezon City"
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