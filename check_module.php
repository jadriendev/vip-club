<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$module = $_POST['module'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($module) || empty($password)) {
    echo json_encode([
        "success" => false
    ]);
    exit();
}

/*
TABLE EXAMPLE:
presentation_name = mod3
presentation_name = mod4
presentation_name = mod5
etc
*/

$stmt = $conn->prepare("
    SELECT presentation_password 
    FROM settings 
    WHERE presentation_name = ?
");

$stmt->bind_param("s", $module);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row && $password === $row['presentation_password']) {

    $_SESSION['authenticated'][$module] = true;

    $redirects = [
        'presentation2'  => 'presentation2.php',
        'mod3'           => 'mod3.php',
        'mod4'           => 'mod4.php',
        'mod5'           => 'mod5.php',
        'mod6'           => 'mod6.php',
        'mod7'           => 'mod7.php',
        'mod10'          => 'mod10.php',
        'bonustraining' => 'bonustraining.php'
    ];

    $redirect = $redirects[$module] ?? null;

    if (!$redirect) {
        echo json_encode([
            "success" => false
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "redirect" => $redirect
    ]);

} else {

    echo json_encode([
        "success" => false
    ]);

}
?>