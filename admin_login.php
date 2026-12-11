<?php
session_start();
include 'db.php';

$error = "";

// Redirect if already logged in
if (isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true) {
    header("Location: admin.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM tblaccount WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $account = $result->fetch_assoc();

    if ($account) {
        // Check if password is hashed (starts with $2y$) or plain text
        if (strpos($account['password'], '$2y$') === 0) {
            // Password is hashed
            if (password_verify($password, $account['password'])) {
                $_SESSION['admin_authenticated'] = true;
                header("Location: admin.php");
                exit();
            } else {
                $error = "Incorrect username or password!";
            }
        } else {
            // Password is plain text
            if ($password === $account['password']) {
                // Automatically hash it for security
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare("UPDATE tblaccount SET password = ? WHERE username = ?");
                $updateStmt->bind_param("ss", $hashed, $username);
                $updateStmt->execute();
                $updateStmt->close();

                $_SESSION['admin_authenticated'] = true;
                header("Location: admin.php");
                exit();
            } else {
                $error = "Incorrect username or password!";
            }
        }
    } else {
        $error = "Admin account not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en" style="font-family: 'Playfair Display', serif;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="images/vip.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Login</title>
</head>
<body class="bg-[#0D0D0D] flex items-center justify-center min-h-screen">
    <main class="w-full max-w-lg border-2 border-yellow-500 rounded-lg py-6 px-6 md:px-8 flex flex-col items-center">
        <div class="flex items-center justify-center gap-3 mb-6">
            <img class="w-24 sm:w-28" src="images/vip_club.png" alt="VIP Club">
            <img class="w-28 sm:w-32" src="images/diamonds_empire.png" alt="Diamonds Empire">
        </div>

        <div class="text-center mb-6">
            <h1 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-2xl sm:text-3xl">ADMIN LOGIN</h1>
            <h3 class="text-yellow-400 font-medium text-lg mt-2">Enter your credentials</h3>
            <p class="text-gray-400 text-sm mt-1">This portal is for authorized admin users only.</p>
        </div>

        <form method="POST" class="w-full flex flex-col gap-4">
            <input type="text" name="username" placeholder="Username" required 
            class="py-2 px-4 border bg-[#1f1f1f] border-yellow-500 rounded-lg w-full text-white focus:outline-none">
            <div class="relative">
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    placeholder="Password" 
                    required 
                    class="py-2 px-4 pr-12 border bg-[#1f1f1f] border-yellow-500 rounded-lg w-full text-white focus:outline-none">

                <span 
                    onclick="togglePassword()" 
                    class="absolute right-4 top-1/2 transform -translate-y-1/2 cursor-pointer text-gray-400">
                    <i id="eyeIcon" class="fa-solid fa-eye text-yellow-500"></i>
                </span>
            </div>

            <input type="submit" value="LOGIN" 
            class="bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-400 hover:to-yellow-500 transition-all duration-700 py-2 w-full rounded-lg font-semibold cursor-pointer">

            <?php if(isset($error)): ?>
                <p class="text-red-600 text-center mt-2"><?php echo $error; ?></p>
            <?php endif; ?>

        </form>
        <p class="text-gray-500 text-sm text-center mt-4">Keep your credentials safe. Only authorized admins should login.</p>
    </main>
</body>
<script>
function togglePassword() {
    const passwordInput = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
    } else {
        passwordInput.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    }
}
</script>
</html>