<?php
session_start();
require_once "db.php";

if (time() - ($_SESSION['last_activity'] ?? 0) > 300) {
    unset($_SESSION['video_unlocked']);
    $_SESSION['video_unlocked'] = [];
}

/* GET PASSWORDS FROM DB */
$passwords = [];

$result = $conn->query("
    SELECT presentation_name, presentation_password
    FROM settings
");

while ($row = $result->fetch_assoc()) {
    $passwords[$row['presentation_name']] = $row['presentation_password'];
}

/* INIT */
if (!isset($_SESSION['video_unlocked'])) {
    $_SESSION['video_unlocked'] = [];
}

/* VIDEO 1 UNLOCK */
if (isset($_POST['unlock_video1'])) {
    if ($_POST['video_password1'] === ($passwords['topsecret1'] ?? '')) {
        $_SESSION['video_unlocked']['topsecret1'] = true;
    } else {
        $error1 = "Wrong password for Top Secret 1";
    }
}

/* VIDEO 2 UNLOCK */
if (isset($_POST['unlock_video2'])) {
    if ($_POST['video_password2'] === ($passwords['topsecret2'] ?? '')) {
        $_SESSION['video_unlocked']['topsecret2'] = true;
    } else {
        $error2 = "Wrong password for Top Secret 2";
    }
}

if (!isset($_SESSION['authenticated']['mod3']) || $_SESSION['authenticated']['mod3'] !== true) {
    header("Location: vipclub_module.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en" style="font-family: 'Playfair Display', serif;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="images/vip.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quattrocento:wght@400;700&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quattrocento:wght@400;700&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Module 3 |THE VIP CLUB EXCLUSIVE ACCESS</title>
</head>
<body class="bg-[#0D0D0D] min-h-screen flex flex-col">
    <nav class="flex justify-center items-center bg-[#0D0D0D] px-5 py-2 border-b-2 border-yellow-500">
    <div class="flex items-center gap-3">
        <img class="w-[50px] md:w-[70px]" src="images/vip_club.png" alt="">
        <h1 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-xl md:text-3xl">
            THE VIP CLUB
        </h1>
    </div>
</nav>

      <div class="flex-grow flex flex-col items-center justify-center px-4 py-6" style="min-height:80vh; gap: 40px;">
    <div class="w-full max-w-5xl">
    <a href="vipclub_module.php"
       class="inline-flex items-center gap-2 bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-400 hover:to-yellow-500 transition-all duration-700 py-2 px-5 rounded-lg font-semibold text-black mb-4">

        <i class="fa-solid fa-arrow-left"></i>
        Back
    </a>
</div>
    <!-- Video Section -->
    <!-- Video Section -->
<div class="w-full max-w-5xl relative">

    <div class="relative overflow-hidden rounded-2xl border border-yellow-500/20 shadow-lg shadow-yellow-500/10">

        <div class="aspect-video">
            <iframe class="w-full h-full"
                src="https://www.youtube.com/embed/bgZ98ckyCTg?rel=0&modestbranding=1"
                frameborder="0" allowfullscreen>
            </iframe>
        </div>

        <?php if (!($_SESSION['video_unlocked']['topsecret1'] ?? false)) : ?>
        <div class="absolute inset-0 bg-black/90 flex items-center justify-center z-10">

            <form method="POST" class="bg-[#111] p-6 rounded-xl w-[90%] max-w-sm text-center border border-yellow-500/30">

                <h2 class="text-white font-bold mb-3">Unlock Video 1</h2>

                <div class="relative mb-3">
    <input
        type="password"
        id="video_password1"
        name="video_password1"
        class="w-full p-2 pr-10 rounded bg-black border border-gray-600 text-white"
        placeholder="Enter password"
        required>

    <i class="fa-solid fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer"
       onclick="togglePassword('video_password1', this)"></i>
</div>

                <button name="unlock_video1"
                    class="w-full bg-yellow-500 hover:bg-yellow-400 text-black font-bold py-2 rounded">
                    Unlock
                </button>

                <?php if (isset($error1)) : ?>
                    <p class="text-red-500 text-sm mt-2"><?= $error1 ?></p>
                <?php endif; ?>

            </form>

        </div>
        <?php endif; ?>

    </div>

    <!-- Arrow (ABSOLUTE, PATAAS, MALAPIT SA VIDEO) -->
    <img src="https://static.vecteezy.com/system/resources/thumbnails/066/394/779/small/isolated-red-arrow-pointing-downwards-on-a-transparent-background-png.png"
     style="
        position: absolute;
        right: 5px;         /* mas lapit sa pinaka-kanan */
        bottom: -90px;      /* baba pa sa instruction box */
        width: 90px;
        height: 90px;
        animation: syncMoveArrow 1.5s infinite;
     "
     alt="arrow pointing up">
</div>

<!-- Instruction Box (ilagay sa ilalim ng video) -->
<div id="instructionBox" style="
    max-width: 960px;
    background-color: #1e1e1e;
    border-left: 4px solid #ff9800;
    padding: 12px 16px;
    border-radius: 6px;
    font-family: sans-serif;
    font-size: 14px;
    color: #ffffff;
    text-align: center;
    animation: syncMove 1.5s infinite;
    margin-top: 70px;
">
    🔻 <strong>Full Screen Recommended
Watch in Full Screen Mode for the best learning experience.
</strong> 🔻</div>
                </div>

    <div class="w-full max-w-5xl mx-auto relative mt-10">

    <div class="relative overflow-hidden rounded-2xl border border-yellow-500/20 shadow-lg shadow-yellow-500/10">

        <div class="aspect-video">
            <iframe class="w-full h-full"
                src="https://www.youtube.com/embed/JSrkNnLAjIs?si=_rb45i9bTi4BoC_h"
                frameborder="0" allowfullscreen>
            </iframe>
        </div>

        <?php if (!($_SESSION['video_unlocked']['topsecret2'] ?? false)) : ?>
        <div class="absolute inset-0 bg-black/90 flex items-center justify-center z-10">

            <form method="POST" class="bg-[#111] p-6 rounded-xl w-[90%] max-w-sm text-center border border-yellow-500/30">

                <h2 class="text-white font-bold mb-3">Unlock Video 2</h2>

                <div class="relative mb-3">
    <input
        type="password"
        id="video_password2"
        name="video_password2"
        class="w-full p-2 pr-10 rounded bg-black border border-gray-600 text-white"
        placeholder="Enter password"
        required>

    <i class="fa-solid fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer"
       onclick="togglePassword('video_password2', this)"></i>
</div>

                <button name="unlock_video2"
                    class="w-full bg-yellow-500 hover:bg-yellow-400 text-black font-bold py-2 rounded">
                    Unlock
                </button>

                <?php if (isset($error2)) : ?>
                    <p class="text-red-500 text-sm mt-2"><?= $error2 ?></p>
                <?php endif; ?>

            </form>

        </div>
        <?php endif; ?>

    </div>

    <!-- Arrow (ABSOLUTE, PATAAS, MALAPIT SA VIDEO) -->
    <img src="https://static.vecteezy.com/system/resources/thumbnails/066/394/779/small/isolated-red-arrow-pointing-downwards-on-a-transparent-background-png.png"
     style="
        position: absolute;
        right: 5px;         /* mas lapit sa pinaka-kanan */
        bottom: -90px;      /* baba pa sa instruction box */
        width: 90px;
        height: 90px;
        animation: syncMoveArrow 1.5s infinite;
     "
     alt="arrow pointing up">
</div>

<div class="flex items-center justify-center flex-col mb-5">
    <!-- Instruction Box (ilagay sa ilalim ng video) -->
<div id="instructionBox" style="
    max-width: 960px;
    background-color: #1e1e1e;
    border-left: 4px solid #ff9800;
    padding: 12px 16px;
    border-radius: 6px;
    font-family: sans-serif;
    font-size: 14px;
    color: #ffffff;
    text-align: center;
    animation: syncMove 1.5s infinite;
    margin-top: 70px;
">
    🔻 <strong>Full Screen Recommended
Watch in Full Screen Mode for the best learning experience.
</strong> 🔻</div>

<!-- IMPORTANT REMINDER TEXT -->
<div style="
    max-width: 960px;
    background-color: #141414;
    border: 1px solid rgba(255, 193, 7, 0.25);
    padding: 16px 18px;
    border-radius: 10px;
    margin-top: 20px;
    font-family: 'Poppins', sans-serif;
    color: #ffffff;
    text-align: center;
    animation: syncMove 1.5s infinite;
    line-height: 1.6;
">

    ⚠️ <strong>IMPORTANT REMINDER</strong><br><br>

    Please stay focused while watching each module video. Watch every video from start to finish and take the time to understand the lessons being taught.<br><br>

    Do not skip or fast-forward the videos just to increase your module progress. The goal is not only to complete the modules, but to gain the knowledge, skills, and understanding needed to achieve real results.<br><br>

    Remember: Your success depends on what you learn and apply, not just on how quickly you finish the training.<br><br>

    Stay committed, stay focused, and enjoy the learning process! 🚀

</div>
</div>
                </div>

<style>
@keyframes syncMove {
    0% { transform: scale(1) translateY(0); }
    50% { transform: scale(1.08) translateY(-8px); }
    100% { transform: scale(1) translateY(0); }
}

/* arrow animation (rotate pataas) */
@keyframes syncMoveArrow {
    0% { transform: rotate(180deg) scale(1) translateY(0); }
    50% { transform: rotate(180deg) scale(1.08) translateY(-8px); }
    100% { transform: rotate(180deg) scale(1) translateY(0); }
}
</style>
</div>


    
    <footer class="flex flex-col md:flex-row items-center justify-between gap-5 py-4 px-5 md:px-10 border-t-2 border-yellow-500 text-center md:text-left">
        <div class="flex items-center gap-3">
            <img class="w-[50px] md:w-[70px]" src="images/vip_club.png" alt="">
            <h1 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-xl md:text-3xl">THE VIP CLUB</h1>
        </div>

        <div class="flex items-center gap-5">
            <a href="https://www.facebook.com/share/1c6s8wqxuV/" target="_blank"><i class="fa-brands fa-facebook text-white text-2xl md:text-3xl hover:scale-110 transition"></i></a>
            <a href="https://youtube.com/@thevipclub.official?si=S349X5hMXecloxwL" target="_blank"><i class="fa-brands fa-youtube text-white text-2xl md:text-3xl hover:scale-110 transition"></i></a>
        </div>

        <p style="font-family: 'Poppins';" class="text-xs md:text-sm font-semibold text-white">
            © 2023 THE VIP CLUB. All Rights Reserved.
        </p>
    </footer>
</body>
<script>
    const menuBtn = document.getElementById("menuBtn");
    const dropdown = document.getElementById("dropdownMenu");

    menuBtn.addEventListener("click", () => {
        dropdown.classList.toggle("hidden");
    });

    document.addEventListener("click", (e) => {
        if (!menuBtn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add("hidden");
        }
    });

   const playBtn = document.getElementById("playBtn");
const thumbnail = document.getElementById("thumbnail");
const playOverlay = document.getElementById("playOverlay");
const ytPlayer = document.getElementById("ytPlayer");

playBtn.addEventListener("click", () => {
    // Hide the thumbnail and overlay
    thumbnail.style.display = "none";
    playOverlay.style.display = "none";

    // Autoplay video
    ytPlayer.src += "&autoplay=1";
});
    
const fullscreenBtn = document.getElementById('fullscreenBtn');
const videoContainer = document.getElementById('videoContainer');

fullscreenBtn.addEventListener('click', () => {
    if (videoContainer.requestFullscreen) {
        videoContainer.requestFullscreen();
    } else if (videoContainer.webkitRequestFullscreen) { /* Safari */
        videoContainer.webkitRequestFullscreen();
    } else if (videoContainer.msRequestFullscreen) { /* IE11 */
        videoContainer.msRequestFullscreen();
    }
});

setInterval(() => {
    fetch("keepalive.php");
}, 30000); // every 30 sec

function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>
</html>