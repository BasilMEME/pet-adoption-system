<?php
$url = "http://localhost/pet_adoption_api/verify_qr.php";

$data = [
    "record_id" => 1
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