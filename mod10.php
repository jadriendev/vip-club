<?php
session_start();

if (!isset($_SESSION['authenticated']['mod10']) || $_SESSION['authenticated']['mod10'] !== true) {
    header("Location: vipclub_module.php");
    exit();
}

if (isset($_POST['submit_bms'])) {

    if (!isset($_POST['bms_attended'])) {
        echo "<script>alert('You must confirm BMS attendance first.');</script>";
    } else {

        $_SESSION['bms_completed'] = true;
        $_SESSION['bms_feedback'] = $_POST['bms_feedback'];

        echo "<script>
alert('Attendance confirmed! BMS completed.');

let data = JSON.parse(localStorage.getItem('vip_progress')) || [];

// ensure modules 1-10 are complete
['mod1','mod2','mod3','mod4','mod5','mod6','mod7','bms_completed']
.forEach(mod => {
    if (!data.includes(mod)) {
        data.push(mod);
    }
});

// ONLY HERE magiging 100% trigger
localStorage.setItem('vip_progress', JSON.stringify(data));

setTimeout(() => {
window.location.href = 'vipclub_module.php';
}, 500);
</script>";
exit;
    }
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

    <title>BMS | THE VIP CLUB</title>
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
    <div class="flex-grow flex flex-col items-center px-4 py-10" style="min-height:80vh; gap: 50px;">
<div class="w-full max-w-5xl">
    <a href="vipclub_module.php"
       class="inline-flex items-center gap-2 bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-400 hover:to-yellow-500 transition-all duration-700 py-2 px-5 rounded-lg font-semibold text-black mb-4">

        <i class="fa-solid fa-arrow-left"></i>
        Back
    </a>
</div>
    <!-- INTRO SECTION -->
    <div class="w-full max-w-5xl bg-[#161616] border border-yellow-500 rounded-2xl p-6 md:p-10 shadow-2xl">

        <div class="">
            <h1 class="text-3xl md:text-5xl font-bold text-center bg-gradient-to-r from-yellow-400 to-yellow-600 bg-clip-text text-transparent mb-6">
                BMS (BODY MIND & SOUL )
            </h1>
            <p class="text-gray-300 text-center text-lg md:text-xl font-[Poppins] mb-8">
                Your next breakthrough starts here.
            </p>
        </div>

        <h2 class="text-white text-xl md:text-2xl font-semibold text-center mb-8">
            Unlock the Next Level of Your Business Understanding
        </h2>

        <div class="space-y-6 text-gray-300 leading-8 text-[15px] md:text-lg font-[Poppins]">
            <p>
                BMS is more than just a training session. It is a transformational learning experience where you will discover why so many individuals have achieved significant results, created substantial income, and completely changed their lives through the knowledge and mentorship they received from this program.
            </p>

            <div class="bg-[#0D0D0D] border border-yellow-500 rounded-xl p-5">
                <h3 class="text-yellow-400 text-xl font-bold mb-4">
                    During the BMS Special Training, you will learn:
                </h3>

                <div class="space-y-3">
                    <p>✅ The mindset and habits of top earners</p>
                    <p>✅ Advanced business-building strategies</p>
                    <p>✅ How to maximize the system and opportunities available to you</p>
                    <p>✅ The key factors that separate successful people from those who quit too early</p>
                    <p>✅ Practical steps to accelerate your growth and results</p>
                </div>
            </div>

            <p>
                Many successful leaders and high-income earners credit BMS as one of the turning points in their journey. Through this training, they gained clarity, confidence, and a deeper understanding of what it truly takes to build a successful business.
            </p>

            <div class="bg-[#1a1a1a] border-l-4 border-yellow-500 p-5 rounded-lg">
                <h3 class="text-yellow-400 text-2xl font-bold mb-3">
                    Why Is BMS Required?
                </h3>

                <p>
                    Because success is not only about working hard — it's about understanding the right principles, strategies, and systems. BMS provides the knowledge and perspective that can help you make better decisions, avoid common mistakes, and reach your goals faster.
                </p>
            </div>

            <p class="font-semibold text-white">
                Attendance in the BMS Special Training is required to complete Module Progress.
            </p>

            <p>
                Below are some of the individuals who attended the BMS Special Training and the results they achieved after applying what they learned.
            </p>

            <div class="text-center mt-8">
                <h2 class="text-2xl md:text-4xl font-bold text-yellow-400 animate-pulse">
                    🚀 Your next breakthrough could begin with BMS.
                </h2>

                <p class="text-white mt-4 text-lg">
                    We look forward to seeing you there!
                </p>
            </div>
        </div>
    </div>

    <!-- VIDEO SECTION -->
<div class="w-full max-w-6xl mt-16 space-y-10">

    <!-- VIDEO 1 -->
    <div class="bg-[#1a1a1a] border border-yellow-500 rounded-2xl overflow-hidden shadow-lg">

        <div class="px-6 py-4 border-b border-yellow-500">
            <h2 class="text-yellow-400 text-2xl font-bold">
                BMS Special Training — OCCULAR VISIT
            </h2>
        </div>

        <div class="w-full h-[750px] md:h-[900px]">
            <iframe 
                src="https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/reel/822424740940470/&show_text=false"
                width="100%"
                height="100%"
                style="border:none;overflow:hidden"
                scrolling="no"
                frameborder="0"
                allowfullscreen="true"
                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
            </iframe>
        </div>

    </div>

    <!-- VIDEO 2 -->
    <div class="bg-[#1a1a1a] border border-yellow-500 rounded-2xl overflow-hidden shadow-lg">

        <div class="px-6 py-4 border-b border-yellow-500">
            <h2 class="text-yellow-400 text-2xl font-bold">
                BMS Special Training — SUCCESS INSIGHTS
            </h2>
        </div>

        <div class="w-full h-[750px] md:h-[900px]">
            <iframe 
                src="https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/reel/990055590107135/&show_text=false"
                width="100%"
                height="100%"
                style="border:none;overflow:hidden"
                scrolling="no"
                frameborder="0"
                allowfullscreen="true"
                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
            </iframe>
        </div>

    </div>

    <!-- VIDEO 3 -->
    <div class="bg-[#1a1a1a] border border-yellow-500 rounded-2xl overflow-hidden shadow-lg">

        <div class="px-6 py-4 border-b border-yellow-500">
            <h2 class="text-yellow-400 text-2xl font-bold">
                BMS Special Training — SUCCESS INSIGHTS
            </h2>
        </div>

        <div class="w-full h-[750px] md:h-[900px]">
            <iframe 
                src="https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/reel/1356372473019981/&show_text=false"
                width="100%"
                height="100%"
                style="border:none;overflow:hidden"
                scrolling="no"
                frameborder="0"
                allowfullscreen="true"
                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
            </iframe>
        </div>

    </div>

    <!-- VIDEO 4 -->
    <div class="bg-[#1a1a1a] border border-yellow-500 rounded-2xl overflow-hidden shadow-lg">

        <div class="px-6 py-4 border-b border-yellow-500">
            <h2 class="text-yellow-400 text-2xl font-bold">
                BMS Special Training — SUCCESS INSIGHTS
            </h2>
        </div>

        <div class="w-full h-[750px] md:h-[900px]">
            <iframe 
                src="https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/reel/2037385920369670/&show_text=false"
                width="100%"
                height="100%"
                style="border:none;overflow:hidden"
                scrolling="no"
                frameborder="0"
                allowfullscreen="true"
                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
            </iframe>
        </div>

    </div>


<div class="flex items-center justify-center w-full mt-[20px]">
    <!-- MODULE 10 COMPLETION SECTION -->
<div class="w-full max-w-4xl bg-[#161616] border border-yellow-500 rounded-2xl p-6 md:p-10 shadow-2xl">

    <h2 class="text-yellow-400 text-2xl md:text-3xl font-bold mb-6 text-center">
        Module Completion Requirement
    </h2>

    <form method="POST" class="space-y-6 text-white">

        <!-- ATTENDANCE CHECK -->
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="checkbox" name="bms_attended" class="mt-1 scale-125">
            <span class="text-gray-300">
                I confirm that I have attended the <span class="text-yellow-400 font-semibold">BMS Personal Training</span>.
            </span>
        </label>

        <!-- FEEDBACK -->
        <div>
            <p class="mb-2 text-gray-300 font-semibold">Feedback about BMS Training:</p>
            <textarea 
                name="bms_feedback"
                required
                class="w-full h-32 p-3 rounded-lg bg-[#0D0D0D] border border-yellow-500 text-white outline-none"
                placeholder="Share your experience, learnings, and insights..."
            ></textarea>
        </div>

        <!-- SUBMIT -->
        <button 
            onclick="submitBMS()"
            type="submit"
            name="submit_bms"
            class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-400 hover:to-yellow-500 transition py-3 rounded-lg font-bold text-black"
        >
            Submit & Complete Module Progress
        </button>

    </form>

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
function submitBMS() {
    let data = JSON.parse(localStorage.getItem("vip_progress")) || [];

    if (!data.includes("bms_completed")) {
        data.push("bms_completed");
        localStorage.setItem("vip_progress", JSON.stringify(data));
    }

    alert("BMS Completed!");

    // 🔥 IMPORTANT FIX: go back to correct main page
    window.location.href = "vipclub_module.php";
}
</script>
</html>