<?php
session_start();

if (!isset($_SESSION['authenticated']['part4']) || $_SESSION['authenticated']['part4'] !== true) {
    header("Location: fundamentals.php");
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
    <title>PART 4 |THE VIP CLUB EXCLUSIVE ACCESS</title>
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
    <a href="fundamentals.php"
       class="inline-flex items-center gap-2 bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-400 hover:to-yellow-500 transition-all duration-700 py-2 px-5 rounded-lg font-semibold text-black mb-4">

        <i class="fa-solid fa-arrow-left"></i>
        Back
    </a>
</div>
    <!-- Video Section -->
    <!-- Video Section -->
<div id="videoContainer" class="w-full max-w-5xl aspect-video relative cursor-pointer">
    <div style="position: relative; padding-bottom: 56.25%; height: 0;">
        <div style="padding:56.25% 0 0 0;position:relative;">
    <iframe 
        src="https://www.youtube.com/embed/uQQHQqY6ln0"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        referrerpolicy="strict-origin-when-cross-origin"
        style="position:absolute;top:0;left:0;width:100%;height:100%;"
        title="VIP CLUB"
        allowfullscreen>
    </iframe>
</div>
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
<?php
session_start();

if (!isset($_SESSION['authenticated']['part3']) || $_SESSION['authenticated']['part3'] !== true) {
    header("Location: fundamentals.php");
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
    <title>PART 3 |THE VIP CLUB EXCLUSIVE ACCESS</title>
</head>
<body class="bg-[#0D0D0D] min-h-screen flex flex-col">
    <nav class="flex items-center justify-between bg-[#0D0D0D] px-5 py-2 border-b-2 border-yellow-500">
        <div class="flex items-center gap-3">
            <img class="w-[50px] md:w-[70px]" src="images/vip_club.png" alt="">
            <h1 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-xl md:text-3xl">THE VIP CLUB</h1>
        </div>

        <div class="hidden lg:inline-block">
    <a
        class="flex items-center gap-2 w-full md:w-auto text-center bg-gradient-to-r from-yellow-500 to-yellow-600 lg:hover:from-yellow-400 lg:hover:to-yellow-500 transition-all duration-700 py-2 px-6 md:px-10 text-sm md:text-lg rounded-lg font-semibold"
        href="fundamentals.php">

        <i class="fa-solid fa-arrow-left"></i>
        Back
    </a>
</div>

        <div class="relative md:hidden">
            <button id="menuBtn" class="text-white text-xl">
                <i class="fa-solid fa-caret-down"></i>
            </button>

            <div id="dropdownMenu" class="hidden absolute right-0 mt-3 w-40 bg-[#1a1a1a] border border-yellow-500 rounded-lg shadow-lg overflow-hidden">
    <a href="fundamentals.php"
       class="flex items-center justify-center gap-2 px-4 py-2 text-white hover:bg-yellow-500 hover:text-black transition">

        <i class="fa-solid fa-arrow-left"></i>
        Back
    </a>
</div>
        </div>
    </nav>

      <div class="flex-grow flex flex-col items-center justify-center px-4 py-6" style="min-height:80vh; gap: 40px;">
    
    <!-- Video Section -->
    <!-- Video Section -->
<div id="videoContainer" class="w-full max-w-5xl aspect-video relative cursor-pointer">
    <div style="position: relative; padding-bottom: 56.25%; height: 0;">
        <div style="padding:56.25% 0 0 0;position:relative;">
    <iframe 
        src="https://www.youtube.com/embed/ORdCZPXyHj4"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        referrerpolicy="strict-origin-when-cross-origin"
        style="position:absolute;top:0;left:0;width:100%;height:100%;"
        title="VIP CLUB"
        allowfullscreen>
    </iframe>
</div>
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
    🔻 <strong>IMPORTANT: CLICK ◀️ ICON THEN CLICK <i class="fa-solid fa-expand"></i> TO FULL SCREEN</strong> 🔻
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

    if (menuBtn && dropdown) {
        menuBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            dropdown.classList.toggle("hidden");
        });

        document.addEventListener("click", (e) => {
            if (!menuBtn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add("hidden");
            }
        });
    }

    function markPartComplete(partNumber) {

        let data = JSON.parse(
            localStorage.getItem("fundamentals_progress")
        ) || {};

        data["part" + partNumber] = true;

        localStorage.setItem(
            "fundamentals_progress",
            JSON.stringify(data)
        );

        window.parent.postMessage("updateProgress", "*");
    }

    // Example:
    // markPartComplete(1);
</script>
</html>