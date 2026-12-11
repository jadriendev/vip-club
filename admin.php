<?php
session_start();
if (!isset($_SESSION['admin_authenticated']) || $_SESSION['admin_authenticated'] !== true) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_presentation = $_POST['presentation'];
    $new_password = $_POST['new_password'];

    // ❌ NO HASH (plain text)
    $stmt = $conn->prepare("UPDATE settings SET presentation_password = ? WHERE presentation_name = ?");
    $stmt->bind_param("ss", $new_password, $selected_presentation);

    if ($stmt->execute()) {
        $message = "Password updated for " . $selected_presentation . "!";
    } else {
        $message = "Error updating password.";
    }

    $stmt->close();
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
    <title>Admin Panel - Change Password</title>
</head>
<body class="bg-[#0D0D0D] flex items-center justify-center min-h-screen">
    <main class="w-full max-w-lg border-2 border-yellow-500 rounded-lg py-6 px-6 md:px-8 flex flex-col items-center">
        <div class="flex items-center justify-center gap-3 mb-6">
            <img class="w-24 sm:w-28" src="images/vip_club.png" alt="VIP Club">
            <img class="w-28 sm:w-32" src="images/diamonds_empire.png" alt="Diamonds Empire">
        </div>

        <div class="text-center mb-6">
            <h1 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-2xl sm:text-3xl">ADMIN PANEL</h1>
            <h3 class="text-yellow-400 font-medium text-lg mt-2">Change Presentation Passwords</h3>
            <p class="text-gray-400 text-sm mt-1">Use this portal to update the password for each presentation.</p>
        </div>

        <form method="POST" class="w-full flex flex-col gap-4">
            <select name="presentation" required class="py-2 px-4 border bg-[#1f1f1f] border-yellow-500 rounded-lg w-full text-white focus:outline-none">
                <option value="">Select Presentation</option>
                <option value="presentation1">Business Presentation</option>
                <option value="presentation2">Project 100</option>
                <option value="part1">Part 1</option>
                <option value="part2">Part 2</option>
                <option value="part3">Part 3</option>
                <option value="part4">Part 4</option>
                <option value="part5">Part 5</option>
                <option value="part6">Part 6</option>
                <option value="part7">Part 7</option>
                <option value="mod3">Module 3</option>
                <option value="mod4">Module 4</option>
                <option value="mod5">Module 5</option>
                <option value="mod6">Module 6</option>
                <option value="mod7">Module 7</option>
                <option value="topsecret1">Top Secret 1</option>
                <option value="topsecret2">Top Secret 2</option>
                <option value="bonustraining">Bonus Training Library</option>
                <option value="bt1">Bonus Training - Perfect Mind Setting</option>
                <option value="bt2">Bonus Training - The Hidden Reasons Why People Resign Despite Earning Well
(The Truth About Success, Time, and Freedom)</option>
                <option value="bt3">Bonus Training - OBJECTION HANDLING MASTERY</option>
                <option value="bt4">Bonus Training - THE VISIONARY BEHIND THE VIP CLUB</option>
                <option value="bt5">Bonus Training - If I Could Start Over</option>
                <option value="bt6">Bonus Training - Beyond Success: A Hall of Fame Story</option>
                <option value="bt7">Bonus Training - DTC Mastery</option>
                <option value="bt8">Bonus Training - OVI Mastery</option>
                <option value="mod10">BMS - Body Mind Soul</option>
            </select>

            <input type="text" name="new_password" placeholder="New Password" required class="py-2 px-4 border bg-[#1f1f1f] border-yellow-500 rounded-lg w-full text-white focus:outline-none">
            <input type="submit" value="Update Password" class="bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-400 hover:to-yellow-500 transition-all duration-700 py-2 w-full rounded-lg font-semibold cursor-pointer">

            <?php if($message): ?>
                <p class="text-green-500 text-center mt-2"><?php echo $message; ?></p>
            <?php endif; ?>

            <div class="w-full flex justify-end mb-4">
                <a href="admin_logout.php" class="bg-red-500 hover:bg-red-600 text-white py-1 px-4 rounded-lg font-semibold transition">
                    Logout
                </a>
            </div>
            <div class="w-full mt-6 border-t border-yellow-500/20 pt-6">
    <h2 class="text-yellow-400 font-semibold text-center mb-3">
        System Tools
    </h2>

    <button type="button"
onclick="resetAllProgress()"
class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded-lg transition">
    <i class="fa-solid fa-rotate-left mr-2"></i>
    Reset All Progress (Server + Local)
</button>
</div>
        </form>
        <p class="text-gray-500 text-sm text-center mt-4">Keep your passwords safe. Only authorized users should access this panel.</p>
    </main>
</body>
<script>
function resetAllProgress() {
    if (!confirm("Reset ALL progress? This cannot be undone.")) return;

    localStorage.removeItem("vip_progress");

    fetch("reset_progress.php", {
        method: "POST"
    })
    .then(() => {
        alert("All progress reset!");
        location.reload();
    })
    .catch(() => {
        alert("Reset failed.");
    });
}
</script>
</html>