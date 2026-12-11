<?php
session_start();

if (!isset($_SESSION['authenticated']['mod9']) || $_SESSION['authenticated']['mod9'] !== true) {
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <title>Module 9 | THE VIP CLUB</title>
</head>

<body class="bg-[#0D0D0D] min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="flex justify-center items-center bg-[#0D0D0D] px-5 py-2 border-b-2 border-yellow-500">
    <div class="flex items-center gap-3">
        <img class="w-[50px] md:w-[70px]" src="images/vip_club.png" alt="">
        <h1 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-xl md:text-3xl">
            THE VIP CLUB
        </h1>
    </div>
</nav>

    <!-- CONTENT -->
    <div class="flex-grow px-4 py-10">
        <div class="w-full max-w-5xl">
    <a href="vipclub_module.php"
       class="inline-flex items-center gap-2 bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-400 hover:to-yellow-500 transition-all duration-700 py-2 px-5 rounded-lg font-semibold text-black mb-4">

        <i class="fa-solid fa-arrow-left"></i>
        Back
    </a>
</div>

        <div class="max-w-6xl mx-auto flex flex-col gap-16">

            <!-- VIDEO 1 -->
            <div>

                <h1 class="text-3xl md:text-4xl font-black text-yellow-500 text-center mb-8">
                    DTC MASTERY
                </h1>

                <div class="w-full aspect-video relative rounded-2xl overflow-hidden border border-yellow-500/20 shadow-2xl shadow-yellow-500/10">

                    <iframe 
                        src="https://www.youtube.com/embed/P2aqrID6Mck?rel=0&modestbranding=1"
                        title="DTC MASTERY"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen
                        class="absolute top-0 left-0 w-full h-full">
                    </iframe>

                </div>

            </div>

            <!-- VIDEO 2 -->
            <div>

                <h1 class="text-3xl md:text-4xl font-black text-yellow-500 text-center mb-8">
                    OVI MASTERY
                </h1>

                <div class="w-full aspect-video relative rounded-2xl overflow-hidden border border-yellow-500/20 shadow-2xl shadow-yellow-500/10">

                    <iframe 
                        src="https://www.youtube.com/embed/rdeOGK398TY?rel=0&modestbranding=1"
                        title="OVI MASTERY"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen
                        class="absolute top-0 left-0 w-full h-full">
                    </iframe>

                </div>

            </div>

            <!-- CENTER WRAPPER -->
<div style="display:flex; justify-content:center; width:100%; margin-top:20px;">

<!-- IMPORTANT REMINDER TEXT -->
<div style="
    max-width: 960px;
    width: 100%;
    background-color: #141414;
    border: 1px solid rgba(255, 193, 7, 0.25);
    padding: 16px 18px;
    border-radius: 10px;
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

    </div>

    <!-- FOOTER -->
    <footer class="flex flex-col md:flex-row items-center justify-between gap-5 py-4 px-5 md:px-10 border-t-2 border-yellow-500 text-center md:text-left">

        <div class="flex items-center gap-3">
            <img class="w-[50px] md:w-[70px]" src="images/vip_club.png" alt="">

            <h1 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-xl md:text-3xl">
                THE VIP CLUB
            </h1>
        </div>

        <div class="flex items-center gap-5">
            <a href="https://www.facebook.com/share/1c6s8wqxuV/" target="_blank">
                <i class="fa-brands fa-facebook text-white text-2xl md:text-3xl hover:scale-110 transition"></i>
            </a>

            <a href="https://youtube.com/@thevipclub.official?si=S349X5hMXecloxwL" target="_blank">
                <i class="fa-brands fa-youtube text-white text-2xl md:text-3xl hover:scale-110 transition"></i>
            </a>
        </div>

        <p class="text-xs md:text-sm font-semibold text-white">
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
</script>
</html>