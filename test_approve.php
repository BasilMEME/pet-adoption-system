<?php
$url = "http://localhost/pet_adoption_api/update_application_status.php";

$data = [
    "application_id" => 1,
    "status" => "approved"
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