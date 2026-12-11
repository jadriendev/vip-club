<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$module = $_POST['module'];
$password = $_POST['password'];

// FORCE ONLY presentation2
if ($module !== "presentation2") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid module"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM settings WHERE presentation_name = 'presentation2'");
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    if ($password === $row['presentation_password']) {

        $_SESSION['authenticated']['presentation2'] = true;

        echo json_encode([
            "success" => true,
            "redirect" => "https://thevipclubdiamonds.com/presentation2.php"
        ]);

    } else {
        echo json_encode([
            "success" => false,
            "message" => "Wrong password"
        ]);
    }

} else {
    echo json_encode([
        "success" => false,
        "message" => "Module not found"
    ]);
}
?>