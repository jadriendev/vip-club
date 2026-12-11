<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$part = $_POST['part'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($part) || empty($password)) {
    echo json_encode([
        "success" => false
    ]);
    exit();
}

/*
TABLE EXAMPLE:
presentation_name = part1
presentation_name = part2
presentation_name = part3
etc
*/

$stmt = $conn->prepare("
    SELECT presentation_password 
    FROM settings 
    WHERE presentation_name = ?
");

$stmt->bind_param("s", $part);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row && $password === $row['presentation_password']) {

    $_SESSION['authenticated'][$part] = true;

    echo json_encode([
        "success" => true,
        "redirect" => "https://thevipclubdiamonds.com/$part.php"
    ]);

} else {

    echo json_encode([
        "success" => false
    ]);

}
?>