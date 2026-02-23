<?php
$url = "http://localhost/pet_adoption_api/add_pet.php";

$data = [
    "name" => "Milo",
    "breed" => "Aspin",
    "age" => "2 years",
    "gender" => "Male",
    "description" => "Friendly and playful dog. Vaccinated.",
    "health_status" => "Healthy",
    "image" => "",
    "status" => "available"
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