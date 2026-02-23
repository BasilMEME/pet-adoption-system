<?php
$url = "http://localhost/pet_adoption_api/apply_adoption.php";

$data = [
    "user_id" => 1,
    "pet_id" => 1,
    "message" => "I would love to adopt Milo. I have a safe home."
];

$options = [
    "http" => [
        "header"  => "Content-type: application/x-www-form-urlencoded",
        "method"  => "POST",
        "content" => http_build_query($data)
    ]
];

$context = stream_context_create($options);
echo file_get_contents($url, false, $context);
?>