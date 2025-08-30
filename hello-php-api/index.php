<?php
// Set header for JSON response
header("Content-Type: application/json");

// Define a simple REST response
$response = [
    "message" => "Hello World from KRISHNA's REST API!"
];

// Return as JSON
echo json_encode($response);
?>

