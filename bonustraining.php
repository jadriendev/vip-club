<!DOCTYPE html>
<html lang="en">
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">    
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Bonus Training | VIP CLUB</title>
</head>
<body class="bg-[#0D0D0D] min-h-screen flex flex-col">
    <nav class="flex items-center justify-center bg-[#0D0D0D] px-5 py-2 border-b-2 border-yellow-500 fixed top-0 left-0 w-full z-50">
        <div class="flex items-center flex-col gap-1">
            <div class="flex items-center gap-2">
                <img class="w-[50px] md:w-[70px]" src="images/vip_club.png" alt="">
                <img class="w-[60px] md:w-[80px]" src="images/diamonds_empire.png" alt="">
            </div>
            <h1 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-xl md:text-3xl">THE VIP CLUB</h1>
        </div>
    </nav>

      <main class="flex-1 mt-[120px] md:mt-[150px]">
<div id="passwordModal"
class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50 px-4">

    <div class="relative w-full max-w-md overflow-hidden rounded-3xl border border-yellow-500/30 bg-[#121212]/95 shadow-2xl shadow-yellow-500/10">

        <!-- TOP BAR -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600"></div>

        <div class="p-8">

            <!-- ICON -->
            <div class="flex justify-center mb-5">
                <div class="w-20 h-20 rounded-full bg-yellow-500/10 border border-yellow-500/30 flex items-center justify-center">
                    <i class="fa-solid fa-lock text-yellow-400 text-3xl"></i>
                </div>
            </div>

            <!-- TITLE -->
            <h1 id="modalTitle"
            class="text-white text-2xl font-extrabold text-center">
                Enter Password
            </h1>

            <p class="text-gray-400 text-sm text-center mt-2 mb-6">
                Secure access required to unlock this part.
            </p>

            <!-- INPUT -->
            <div class="relative">

                <input
                    id="passwordInput"
                    type="password"
                    placeholder="Enter password"
                    class="w-full bg-[#1b1b1b] border border-yellow-500/20 focus:border-yellow-500 text-white rounded-2xl py-4 px-5 outline-none transition duration-300 focus:shadow-lg focus:shadow-yellow-500/10"
                >

                <i id="togglePassword"
   onclick="togglePassword()"
   class="fa-solid fa-eye absolute right-5 top-1/2 -translate-y-1/2 text-yellow-500/70 cursor-pointer hover:text-yellow-400 transition">
</i>

            </div>

            <!-- ERROR -->
            <p id="errorText"
            class="text-red-400 text-sm mt-3 hidden text-center">
                Incorrect password.
            </p>

            <!-- BUTTONS -->
            <div class="flex flex-col gap-3 mt-7">

                <button
                    onclick="checkPassword()"
                    class="w-full bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 text-black font-bold py-4 rounded-2xl hover:scale-[1.02] active:scale-[0.98] transition duration-300">

                    <i class="fa-solid fa-unlock mr-2"></i>
                    Unlock Part

                </button>

                <button
                    onclick="closeModal()"
                    class="w-full border border-white/10 bg-white/5 hover:bg-white/10 text-gray-300 py-4 rounded-2xl transition duration-300">

                    Cancel

                </button>

            </div>

        </div>

    </div>

</div>

        <section class="px-5 md:px-10 py-10">

            <!-- BACK BUTTON -->
            <a href="vipclub_module.php"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 text-black font-semibold px-5 py-3 rounded-2xl shadow-lg shadow-yellow-500/20 transition duration-300 hover:scale-105">

                <i class="fa-solid fa-arrow-left"></i>
                Back

            </a>

            <!-- PARTS GRID -->
            <!-- PARTS GRID -->
<!-- BONUS TRAINING LIBRARY CARD -->
<div class="max-w-5xl mx-auto">

    <div class="relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-8 md:p-12 shadow-2xl shadow-yellow-500/10">

        <!-- HOVER GLOW -->
        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 via-transparent to-transparent"></div>

        <!-- HEADER -->
        <div class="relative z-10 text-center mb-10">

            <div class="flex justify-center mb-6">
                <div class="w-24 h-24 rounded-full bg-yellow-500/10 border border-yellow-500/30 flex items-center justify-center shadow-lg shadow-yellow-500/20">
                    <i class="fa-solid fa-gift text-yellow-400 text-4xl"></i>
                </div>
            </div>

            <h1 class="text-3xl md:text-5xl font-black text-white mb-4">
                🎁 <span class="text-yellow-500">BONUS TRAINING LIBRARY</span>
            </h1>

            <p class="text-xl md:text-2xl text-gray-300 font-semibold">
                Congratulations on completing the 7 Modules!
            </p>

        </div>

        <!-- CONTENT -->
        <div class="relative z-10 space-y-6 text-gray-300 text-lg leading-relaxed">

            <p>
                Because of your commitment, consistency, and willingness to learn,
                you have earned access to our
                <span class="text-yellow-400 font-bold">Bonus Training Library</span>
                completely FREE.
            </p>

            <p>
                This is our way of rewarding those who took the time to finish the training
                and are serious about their personal and business growth.
            </p>

            <p>
                Inside, you'll find additional trainings, leadership lessons, success insights,
                and practical strategies that can help you grow faster, think bigger,
                and become more effective in building your business.
            </p>

            <div class="rounded-2xl border border-yellow-500/20 bg-yellow-500/5 p-6">
                <p class="text-yellow-300 font-semibold text-lg">
                    ⚠️ Don't underestimate these bonus trainings.
                </p>

                <p class="mt-3">
                    Some of the most valuable lessons, mindset shifts, and breakthroughs
                    often come from the extra trainings that many people overlook.
                </p>
            </div>

            <p>
                Remember, success is not only about completing the modules
                it's about continuously learning, improving, and applying what you learn.
            </p>

            <!-- HIGHLIGHTS -->
            <div class="grid md:grid-cols-3 gap-4 py-4">

                <div class="rounded-2xl border border-yellow-500/20 bg-white/5 p-5 text-center">
                    <div class="text-3xl mb-3">💎</div>
                    <p class="font-semibold text-white">
                        Every training adds value.
                    </p>
                </div>

                <div class="rounded-2xl border border-yellow-500/20 bg-white/5 p-5 text-center">
                    <div class="text-3xl mb-3">🚀</div>
                    <p class="font-semibold text-white">
                        Every lesson can expand your perspective.
                    </p>
                </div>

                <div class="rounded-2xl border border-yellow-500/20 bg-white/5 p-5 text-center">
                    <div class="text-3xl mb-3">🏆</div>
                    <p class="font-semibold text-white">
                        Every insight can bring you one step closer to your goals.
                    </p>
                </div>

            </div>

            <div class="rounded-2xl bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 p-[1px] mt-8">

                <div class="rounded-2xl bg-[#121212] px-6 py-8 text-center">

                    <p class="text-white text-xl md:text-2xl font-bold">
                        Take advantage of this exclusive opportunity
                        and make the most of every training available to you.
                    </p>

                    <p class="text-yellow-400 text-lg mt-4 font-semibold">
                        Your commitment to learning today can create the results
                        you're hoping for tomorrow.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

</section>

<!-- BONUS TRAINING CARDS -->
<section class="px-5 md:px-10 pb-16">

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 max-w-7xl mx-auto">

        <!-- CARD 1 -->
        <div class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 h-[260px] transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 cursor-pointer"
        onclick="handleBTClick(1, 'bt1')">

            <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition"></div>

            <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
                <i class="fa-solid fa-brain text-yellow-400 text-xl"></i>
            </div>

            <p class="text-yellow-500 font-semibold uppercase tracking-widest">
                Bonus Training #1
            </p>

            <h2 class="text-white text-lg font-bold mt-3 leading-tight">
                PERFECT MINDSETTING
            </h2>
        
        </div>

        <!-- CARD 2 -->
        <div class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 h-[260px] transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 cursor-pointer"
        data-module="bt2"
        onclick="handleBTClick(2, 'bt2')">

            <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition"></div>

            <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
                <i class="fa-solid fa-user-clock text-yellow-400 text-xl"></i>
            </div>

            <p class="text-yellow-500 font-semibold uppercase tracking-widest">
                Bonus Training #2
            </p>

            <h2 class="text-white text-lg font-bold mt-3 leading-tight">
                The Hidden Reasons Why People Resign Despite Earning Well
            </h2>

            <p class="text-gray-400 text-sm mt-3">
                The Truth About Success, Time, and Freedom
            </p>
            <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
                <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
                <p class="text-white text-sm font-semibold">
                    Locked
                </p>
            </div>
        </div>

        <!-- CARD 3 -->
        <div class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 h-[260px] transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 cursor-pointer"
        data-module="bt3"
        onclick="handleBTClick(3, 'bt3')">

            <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition"></div>

            <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
                <i class="fa-solid fa-comments text-yellow-400 text-xl"></i>
            </div>

            <p class="text-yellow-500 font-semibold uppercase tracking-widest">
                Bonus Training #3
            </p>

            <h2 class="text-white text-lg font-bold mt-3 leading-tight">
                OBJECTION HANDLING MASTERY
            </h2>

            <p class="text-gray-400 text-sm mt-3">
                Turning Doubts Into Decisions and Conversations Into Opportunities
            </p>
                        <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
                <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
                <p class="text-white text-sm font-semibold">
                    Locked
                </p>
            </div>
        </div>

        <!-- CARD 4 -->
        <div class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 h-[260px] transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 cursor-pointer"
        data-module="bt4"
        onclick="handleBTClick(4, 'bt4')">

            <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition"></div>

            <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
                <i class="fa-solid fa-crown text-yellow-400 text-xl"></i>
            </div>

            <p class="text-yellow-500 font-semibold uppercase tracking-widest">
                Bonus Training #4
            </p>

            <h2 class="text-white text-lg font-bold mt-3 leading-tight">
                THE VISIONARY BEHIND THE VIP CLUB
            </h2>

            <p class="text-gray-400 text-sm mt-3">
                The Story, Vision, and Leadership That Built a Thriving Community.
            </p>
                    <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
                <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
                <p class="text-white text-sm font-semibold">
                    Locked
                </p>
            </div>
        </div>

        <!-- CARD 5 -->
        <div class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 h-[260px] transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 cursor-pointer"
        data-module="bt5"
        onclick="handleBTClick(5, 'bt5')">

            <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
                <i class="fa-solid fa-rotate-left text-yellow-400 text-xl"></i>
            </div>

            <p class="text-yellow-500 font-semibold uppercase tracking-widest">
                Bonus Training #5
            </p>

            <h2 class="text-white text-lg font-bold mt-3 leading-tight">
                If I Could Start Over
            </h2>

            <p class="text-gray-400 text-sm mt-3">
                The wisdom, mindset, and decisions that would change everything.
            </p>
                    <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
                <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
                <p class="text-white text-sm font-semibold">
                    Locked
                </p>
            </div>
        </div>

        <!-- CARD 6 -->
        <div class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 h-[260px] transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 cursor-pointer"
        data-module="bt6"
        onclick="handleBTClick(6, 'bt6')">

            <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
                <i class="fa-solid fa-trophy text-yellow-400 text-xl"></i>
            </div>

            <p class="text-yellow-500 font-semibold uppercase tracking-widest">
                Bonus Training #6
            </p>

            <h2 class="text-white text-lg font-bold mt-3 leading-tight">
                Beyond Success: A Hall of Fame Story
            </h2>

            <p class="text-gray-400 text-sm mt-3">
                More than achievements discover the character, vision, and purpose behind the journey.
            </p>
                    <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
                <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
                <p class="text-white text-sm font-semibold">
                    Locked
                </p>
            </div>
        </div>

        <!-- CARD 7 -->
        <div class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 h-[260px] transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 cursor-pointer"
        data-module="bt7"
        onclick="handleBTClick(7, 'bt7')">

            <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
                <i class="fa-solid fa-chart-line text-yellow-400 text-xl"></i>
            </div>

            <p class="text-yellow-500 font-semibold uppercase tracking-widest">
                Bonus Training #7
            </p>

            <h2 class="text-white text-lg font-bold mt-3 leading-tight">
                DTC MASTERY
            </h2>
                    <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
                <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
                <p class="text-white text-sm font-semibold">
                    Locked
                </p>
            </div>
        </div>

        <!-- CARD 8 -->
        <div class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 h-[260px] transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 cursor-pointer"
        data-module="bt8"
        onclick="handleBTClick(8, 'bt8')">

            <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
                <i class="fa-solid fa-gem text-yellow-400 text-xl"></i>
            </div>

            <p class="text-yellow-500 font-semibold uppercase tracking-widest">
                Bonus Training #8
            </p>

            <h2 class="text-white text-lg font-bold mt-3 leading-tight">
                OVI MASTERY
            </h2>
                    <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
                <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
                <p class="text-white text-sm font-semibold">
                    Locked
                </p>
            </div>
        </div>

    </div>

</section>
    </main>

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

let currentPart = "";

/* OPEN MODAL */
function openModal(partName) {

    currentPart = partName;

    document.getElementById("passwordModal")
        .classList.remove("hidden");

    document.getElementById("passwordInput").value = "";

    document.getElementById("errorText")
        .classList.add("hidden");

    const trainingTitles = {
        bt1: "Bonus Training #1",
        bt2: "Bonus Training #2",
        bt3: "Bonus Training #3",
        bt4: "Bonus Training #4",
        bt5: "Bonus Training #5",
        bt6: "Bonus Training #6",
        bt7: "Bonus Training #7",
        bt8: "Bonus Training #8"
    };

    document.getElementById("modalTitle").innerText =
        "Enter Password for " + (trainingTitles[partName] || partName);
}

/* CLOSE MODAL */
function closeModal() {
    document.getElementById("passwordModal")
        .classList.add("hidden");
}

/* CHECK PASSWORD */
function checkPassword() {

    const password = document.getElementById("passwordInput").value;

    fetch("check_part_password.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `part=${currentPart}&password=${encodeURIComponent(password)}`
    })
    .then(res => res.json())
    .then(data => {

        if (data.success) {

            // GET EXISTING PROGRESS (FIXED: OBJECT NOT ARRAY)
            let progress = JSON.parse(localStorage.getItem("bt_progress")) || {};

            // MARK THIS PART AS DONE
            progress[currentPart] = true;

            // SAVE BACK
            localStorage.setItem("bt_progress", JSON.stringify(progress));

            // RECOMPUTE PROGRESS (FIXED LOOP)
            let completed = 0;

            for (let i = 1; i <= 8; i++) {
                if (progress["bt" + i]) completed++;
            }

            let percent = Math.round((completed / 8) * 100);

            localStorage.setItem("module1_progress", percent);

            if (completed === 8) {
                localStorage.setItem("module1_completed", "true");
            }

            // 🔥 IMPORTANT: unlock UI update
            refreshBT();

            window.location.href = data.redirect;

        } else {
            document.getElementById("errorText").classList.remove("hidden");
        }

    })
    .catch(err => {
        console.log(err);
        document.getElementById("errorText").classList.remove("hidden");
    });
}

/* TOGGLE PASSWORD */
function togglePassword() {

    const passwordInput = document.getElementById("passwordInput");
    const icon = document.getElementById("togglePassword");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        passwordInput.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

/* GET PROGRESS */
function getBTProgress() {
    return JSON.parse(localStorage.getItem("bt_progress")) || {};
}

/* CHECK UNLOCK */
function isBTUnlocked(index) {
    const data = JSON.parse(localStorage.getItem("bt_progress")) || {};

    if (index === 1) return true;

    return data["bt" + (index - 1)] === true;
}

/* SAVE PROGRESS */
function markBT(module) {
    let data = JSON.parse(localStorage.getItem("bt_progress")) || [];

    if (!data.includes(module)) {
        data.push(module);
    }

    localStorage.setItem("bt_progress", JSON.stringify(data));
    refreshBT();
}

/* UPDATE UI LOCKS */
function refreshBT() {

    for (let i = 1; i <= 8; i++) {

        const card = document.querySelector(`[data-module="bt${i}"]`);
        if (!card) continue;

        const overlay = card.querySelector(".lock-overlay");

        if (isBTUnlocked(i)) {
            card.classList.remove("opacity-60");
            if (overlay) overlay.classList.add("hidden");
        } else {
            card.classList.add("opacity-60");
            if (overlay) overlay.classList.remove("hidden");
        }
    }
}

/* CLICK HANDLER */
function handleBTClick(index, moduleName) {

    if (!isBTUnlocked(index)) {
        alert(`Complete Bonus Training ${index - 1} first.`);
        return;
    }

    // ❌ REMOVED WRONG AUTO-UNLOCK
    openModal(moduleName);
}

/* INIT */
document.addEventListener("DOMContentLoaded", refreshBT);
window.addEventListener("pageshow", refreshBT);

/* ENTER KEY SUPPORT */
document.addEventListener("keydown", function(e) {

    if (e.key === "Enter") {

        const modal = document.getElementById("passwordModal");

        if (!modal.classList.contains("hidden")) {
            checkPassword();
        }

    }
});

</script>
</html>