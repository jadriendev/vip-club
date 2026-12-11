<?php
session_start();

if (!isset($_SESSION['authenticated']['presentation2']) || $_SESSION['authenticated']['presentation2'] !== true) {
    header("Location: project_100.php");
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
    <title>PROJECT 100 PRESENTATION | PROJECT 100</title>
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
    <!-- Vimeo Video Section -->
    <div id="videoContainer" class="w-full max-w-5xl aspect-video relative cursor-pointer">
        <iframe src="https://player.vimeo.com/video/1181179877?title=0&byline=0&portrait=0&badge=0&autopause=0&player_id=0&app_id=58479" 
    width="1280" height="720" frameborder="0" 
    allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share" 
    referrerpolicy="strict-origin-when-cross-origin" 
    style="position:absolute;top:0;left:0;width:100%;height:100%;" 
    title="PROJECT 100">
</iframe>

        <!-- Arrow (absolute, pataas, malapit sa video) -->
        <img src="https://static.vecteezy.com/system/resources/thumbnails/066/394/779/small/isolated-red-arrow-pointing-downwards-on-a-transparent-background-png.png"
             style="
                position: absolute;
                right: 5px;          /* lapit sa kanan */
                bottom: -90px;       /* ibaba pa ng kaunti */
                width: 90px;
                height: 90px;
                transform: rotate(180deg); /* pataas */
                animation: syncMoveArrow 1.5s infinite;
             "
             alt="arrow pointing up">
    </div>

   <!-- Instruction Box below video -->
<div id="instructionBox" style="
    margin-top: 70px;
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
">
    🔻 <strong>IMPORTANT: CLICK ◀️ ICON THEN CLICK <i class="fa-solid fa-expand"></i> TO FULL SCREEN</strong> 🔻<br>
<br>
    🚨 <strong>DO NOT SKIP. DO NOT FAST FORWARD.</strong> 🚨<br>
    ‼️ <strong>FULL ATTENTION REQUIRED</strong> ‼️<br>
    Every second of this video matters.<br>
    👉 Kapag naintindihan mo itong Video, pwede nitong baguhin ang income at direction ng buhay mo.
</div>

</div>

<style>
@keyframes syncMove {
    0% { transform: scale(1) translateY(0); }
    50% { transform: scale(1.08) translateY(-8px); }
    100% { transform: scale(1) translateY(0); }
}

@keyframes syncMoveArrow {
    0% { transform: rotate(180deg) scale(1) translateY(0); }
    50% { transform: rotate(180deg) scale(1.08) translateY(-8px); }
    100% { transform: rotate(180deg) scale(1) translateY(0); }
}
</style>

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
</script>
</html>