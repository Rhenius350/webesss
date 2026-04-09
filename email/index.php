<?php
header('Content-Type: application/json');

$status = "success";

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

if (empty(trim($name)) || empty(trim($email))) {
    $status = "error";
}

echo json_encode(["status" => $status]);<?php
header('Content-Type: application/json');

$status = "success";

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

if (empty(trim($name)) || empty(trim($email))) {
    $status = "error";
}

echo json_encode(["status" => $status]);<?php
header('Content-Type: application/json');

$response = [
    "status" => "success",
    "errors" => []
];

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

// Empty validation only
if (empty(trim($name))) {
    $response['status'] = 'error';
    $response['errors']['name'] = "Name is required";
}

if (empty(trim($email))) {
    $response['status'] = 'error';
    $response['errors']['email'] = "Email is required";
}

echo json_encode($response);