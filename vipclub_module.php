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
    <title>Modules | VIP CLUB</title>
    <style>
@keyframes premiumBounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

.bounce-card {
    animation: premiumBounce 2s ease-in-out infinite;
}

.bms-content {
    transition:
        filter 3s ease,
        opacity 3s ease,
        transform 3s ease;
}

.bms-locked {
    filter: blur(12px);
    opacity: .45;
    user-select: none;
}

.bms-unlocking {
    filter: blur(12px);
    opacity: .45;
}

.bms-unlocked {
    filter: blur(0);
    opacity: 1;
}

@keyframes bmsReveal {
    0% {
        filter: blur(12px);
        opacity: .25;
        transform: translateY(18px);
    }

    40% {
        filter: blur(7px);
        opacity: .55;
    }

    70% {
        filter: blur(3px);
        opacity: .8;
    }

    100% {
        filter: blur(0);
        opacity: 1;
        transform: translateY(0);
    }
}

.bms-reveal {
    animation: bmsReveal 3s ease-out forwards;
}
</style>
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

    <main class="flex-1 mt-[100px] md:mt-[140px]">
       <!-- PREMIUM PASSWORD MODAL -->
<div id="passwordModal"
class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50 px-4">

    <!-- MODAL BOX -->
    <div class="relative w-full max-w-md overflow-hidden rounded-3xl border border-yellow-500/30 bg-[#121212]/95 shadow-2xl shadow-yellow-500/10">

        <!-- TOP GLOW -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600"></div>

        <!-- CONTENT -->
        <div class="p-8">

            <!-- ICON -->
            <div class="flex justify-center mb-5">
                <div class="w-20 h-20 rounded-full bg-yellow-500/10 border border-yellow-500/30 flex items-center justify-center shadow-lg shadow-yellow-500/10">
                    <i class="fa-solid fa-lock text-yellow-400 text-3xl"></i>
                </div>
            </div>

            <!-- TITLE -->
            <h1 id="modalTitle"
            class="text-white text-2xl font-extrabold text-center tracking-wide">
                Enter Password
            </h1>

            <!-- SUBTEXT -->
            <p class="text-gray-400 text-sm text-center mt-2 mb-6">
                Secure access required to unlock this premium module.
            </p>

            <!-- INPUT -->
            <div class="relative">
                <input
                    id="passwordInput"
                    type="password"
                    placeholder="Enter your password"
                    class="w-full bg-[#1b1b1b] border border-yellow-500/20 focus:border-yellow-500 text-white rounded-2xl py-4 px-5 outline-none transition duration-300 focus:shadow-lg focus:shadow-yellow-500/10"
                >

                <i id="togglePassword"
   onclick="togglePassword()"
   class="fa-solid fa-eye absolute right-5 top-1/2 -translate-y-1/2 text-yellow-500/70 cursor-pointer hover:text-yellow-400 transition">
</i>
            </div>

            <!-- ERROR -->
            <p id="errorText"
            class="text-red-400 text-sm mt-3 hidden text-center font-medium">
                Incorrect password. Please try again.
            </p>

            <!-- BUTTONS -->
            <div class="flex flex-col gap-3 mt-7">

                <!-- UNLOCK -->
                <button
                    onclick="checkPassword()"
                    class="w-full bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 hover:scale-[1.02] active:scale-[0.98] transition duration-300 text-black font-bold py-4 rounded-2xl shadow-lg shadow-yellow-500/20"
                >
                    <i class="fa-solid fa-unlock mr-2"></i>
                    Unlock Module
                </button>

                <!-- CANCEL -->
                <button
                    onclick="closeModal()"
                    class="w-full border border-white/10 hover:border-white/20 bg-white/5 hover:bg-white/10 transition duration-300 text-gray-300 font-medium py-4 rounded-2xl"
                >
                    Cancel
                </button>

            </div>

        </div>

    </div>

</div>
        <section class="px-5 md:px-10 py-10">

    <!-- HEADER -->
    <div class="text-center mb-10">
        <!-- PROGRESS BAR -->
<div class="max-w-5xl mx-auto mb-10 px-4">
    <div class="flex justify-between text-sm text-gray-400 mb-2">
        <span>Module Progress</span>
        <span id="progressText">0%</span>
    </div>


    <div class="w-full h-3 bg-white/10 rounded-full overflow-hidden border border-yellow-500/20">
        <div id="progressBar"
            class="h-full bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 transition-all duration-500"
            style="width: 0%">
        </div>
    </div>
    <div class="flex justify-center mt-4">
    <!--<button
        onclick="resetProgress()"
        class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2 rounded-xl transition duration-300">
        <i class="fa-solid fa-rotate-left mr-2"></i>
        Reset Progress
    </button> -->
</div>
</div>
        <img class="w-[140px] md:w-[260px] lg:w-[220px] mx-auto mb-2" src="images/767.png" alt="">

        <p class="text-gray-300 mt-3 text-sm md:text-base leading-relaxed">
    <span class="font-bold text-yellow-500">
        7 STEPS TO EARN 6 FIGURES THROUGH 7 PROVEN ACTIONS
    </span>
    <br><br>
    Diamonds Empire 767 Blueprint a proven 7-action system designed to help
    members build a 6-figure business and achieve success through a
    step-by-step framework.
</p>
    </div>

    <!-- GRID -->
    <!-- GRID -->
<section class="">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">

    <!-- MODULE 1 -->
    <div onclick="openTermsModal()"
    class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 min-h-[270px]
    transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6">
            <i class="fa-solid fa-crown text-yellow-400 text-xl"></i>
        </div>

        <p class="text-yellow-500 font-semibold text-lg tracking-widest uppercase">
            Module 1
        </p>

        <h1 class="text-white text-2xl font-bold mt-2 leading-tight">
            7 Fundamentals
        </h1>

        <p class="text-gray-400 text-sm mt-2 leading-relaxed">
    Build the right foundation for long-term success
</p>

        <div class="flex items-center gap-2 text-gray-400 text-sm">
            <span>Access Module</span>
            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition"></i>
        </div>
        <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
    <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
    <p class="text-white text-sm font-semibold">
        Complete Previous Module
    </p>
</div>
    </div>

    <!-- MODULE 2 -->
    <div id="mod2"
onclick="handleModuleClick(2, 'presentation2')"
class="module-card group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 min-h-[270px] transition duration-500 cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6">
            <i class="fa-solid fa-chart-line text-yellow-400 text-xl"></i>
        </div>

        <p class="text-yellow-500 font-semibold text-lg tracking-widest uppercase">
            Module 2
        </p>

        <h1 class="text-white text-xl font-bold mt-2 leading-tight">
            Top Secret Exclusive Access
        </h1>

        <p class="text-gray-400 text-sm mt-2 leading-relaxed">
    Discover insider strategies used by successful leaders.
</p>

        <div class="absolute bottom-6 left-6 flex items-center gap-2 text-gray-400 text-sm">
    <span>Access Module</span>
    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition"></i>
</div>
    <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
    <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
    <p class="text-white text-sm font-semibold">
        Complete Previous Module
    </p>
</div>
    </div>

    <!-- MODULE 3 -->
    <div id="mod3"
onclick="handleModuleClick(3, 'mod3')"
class="module-card group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 min-h-[270px] transition duration-500 cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6">
            <i class="fa-solid fa-brain text-yellow-400 text-xl"></i>
        </div>

        <p class="text-yellow-500 font-semibold text-lg tracking-widest uppercase">
            Module 3
        </p>

        <h1 class="text-white text-xl font-bold mt-2 leading-tight">
            Untold Secrets
        </h1>

            <p class="text-gray-400 text-sm mt-2 leading-relaxed">
        Learn the hidden lessons most people never discover.
    </p>

        <div class="absolute bottom-6 left-6 flex items-center gap-2 text-gray-400 text-sm">
    <span>Access Module</span>
    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition"></i>
</div>
    <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
    <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
    <p class="text-white text-sm font-semibold">
        Complete Previous Module
    </p>
</div>
    </div>

    <!-- MODULE 4 -->
    <div id="mod4"
onclick="handleModuleClick(4, 'mod4')"
class="module-card group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 min-h-[270px] transition duration-500 cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6">
            <i class="fa-solid fa-gem text-yellow-400 text-xl"></i>
        </div>

        <p class="text-yellow-500 font-semibold text-lg tracking-widest uppercase">
            Module 4
        </p>

        <h1 class="text-white text-2xl font-bold mt-2 leading-tight">
            Reinvent Mastery
        </h1>

        <p class="text-gray-400 text-sm mt-2 leading-relaxed">
    Develop the mindset and skills needed for growth.
</p>

        <div class="absolute bottom-6 left-6 flex items-center gap-2 text-gray-400 text-sm">
    <span>Access Module</span>
    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition"></i>
</div>
<div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
    <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
    <p class="text-white text-sm font-semibold">
        Complete Previous Module
    </p>
</div>
    </div>

    <!-- MODULE 5 -->
    <div id="mod5"
onclick="handleModuleClick(5, 'mod5')"
class="module-card group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 min-h-[290px] transition duration-500 cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6">
            <i class="fa-solid fa-bolt text-yellow-400 text-xl"></i>
        </div>

        <p class="text-yellow-500 font-semibold text-lg tracking-widest uppercase">
            Module 5
        </p>

        <h1 class="text-white text-xl font-bold mt-2 leading-tight">
            Life of Royalty
        </h1>
        <p class="text-gray-400 text-sm mt-2 leading-relaxed">
            Develop the mindset of a leader and discover the lifestyle behind long-term success.
        </p>

        <div class="absolute bottom-6 left-6 flex items-center gap-2 text-gray-400 text-sm">
    <span>Access Module</span>
    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition"></i>
</div>
    <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
    <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
    <p class="text-white text-sm font-semibold">
        Complete Previous Module
    </p>
</div>
    </div>

    <!-- MODULE 6 -->
    <div id="mod6"
    onclick="handleModuleClick(6, 'mod6')"
    class="module-card group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 min-h-[270px] transition duration-500 cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6">
            <i class="fa-solid fa-rocket text-yellow-400 text-xl"></i>
        </div>

        <p class="text-yellow-500 font-semibold text-lg tracking-widest uppercase">
            Module 6
        </p>

        <h1 class="text-white text-md lg:text-lg sm:text-sm font-bold mt-2 leading-tight">
            Fast & The Furious
        </h1>

        <p class="text-gray-400 text-sm mt-2 leading-relaxed">
            Learn how to take massive action and build momentum.
        </p>

        <div class="flex items-center gap-2 text-gray-400 text-sm">
    <span>Access Module</span>
    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition"></i>
</div>
<div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
    <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
    <p class="text-white text-sm font-semibold">
        Complete Previous Module
    </p>
</div>
    </div>

    <!-- MODULE 7 -->
    <div id="mod7"
    onclick="handleModuleClick(7, 'mod7')"
    class="module-card group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 min-h-[270px] transition duration-500 cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6">
            <i class="fa-solid fa-money-bill-trend-up text-yellow-400 text-xl"></i>
        </div>

        <p class="text-yellow-500 font-semibold text-lg tracking-widest uppercase">
            Module 7
        </p>

        <h1 class="text-white text-xl font-bold mt-2 leading-tight">
            The Millionaires Blueprint
        </h1>
    
        <p class="text-gray-400 text-sm mt-2 leading-relaxed">
            Understand the proven roadmap used by top earners.
        </p>

        <div class="flex items-center gap-2 text-gray-400 text-sm">
    <span>Access Module</span>
    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition"></i>
</div>
<div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
    <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
    <p class="text-white text-sm font-semibold">
        Complete Previous Module
    </p>
</div>
    </div>

</section>

<section class="max-w-6xl mx-auto mt-20 mb-10 px-4">

    <div class="relative overflow-hidden rounded-3xl border border-yellow-500/30 bg-white/5 backdrop-blur-xl shadow-2xl shadow-yellow-500/10">

        <!-- top glow -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600"></div>

        <div class="p-8 md:p-10">

            <!-- HEADER -->
            <h2 class="text-3xl md:text-4xl font-extrabold text-yellow-500 mb-2">
                🏆 FINAL QUALIFICATION
            </h2>

            <p class="text-white text-xl font-semibold mb-6">
                "THE NEXT LEVEL EXPERIENCE"
            </p>

            <!-- CONTENT -->
            <div id="bmsTextContent"
class="text-gray-300 leading-relaxed space-y-4 text-sm md:text-base blur-lg select-none">

                <p class="text-yellow-400 font-bold text-lg">
                    BMS (BODY, MIND & SOUL)
                </p>

                <p>
                    The breakthrough training that helps you understand the business at a deeper level and prepares you for your next level of growth.
                </p>

                <p class="text-white font-semibold">
                    Congratulations on completing the 7 Proven Actions!
                </p>

                <p>
                    Your next step is to attend the BMS (Body, Mind & Soul) Personal Training.
                    BMS is a special training designed to help you gain a deeper understanding of the business,
                    develop the right mindset, and learn the principles behind the success of many leaders and top earners.
                </p>

                <p class="text-red-400 font-semibold">
                    ⚠️ Attendance in BMS is required to complete your training journey and module progress.
                </p>

                <p>
                    If you are serious about growing your business and achieving bigger results,
                    we highly encourage you to attend this training.
                </p>

                <p>
                    Before attending BMS, please watch the insight videos below to better understand the value and impact of this special training.
                </p>

                <p class="text-yellow-300 font-bold">
                    🚀 Learn More. Understand More. Grow More.
                </p>

                <p class="italic text-white">
                    "If you're serious about your growth and success, BMS is a training you shouldn't miss." 💎🚀
                </p>

            </div>

        </div>
    </div>

</section>

</section>

<section class="max-w-5xl mx-auto mb-10 px-4">
    <h1 class="text-2xl lg:text-5xl  text-center font-extrabold text-yellow-500 mb-6">
        BMS (BODY, MIND & SOUL)
    </h1>
    <div class="grid grid-cols-1">
        <!-- MODULE 10 -->
    <div id="mod10"
    onclick="handleSpecialModule('mod10')"
    class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 h-[230px] transition duration-500 cursor-pointer hover:-translate-y-1 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20">

    <!-- hover glow -->
    <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

    <!-- icon -->
    <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-5">
        <i class="fa-solid fa-spa text-yellow-400 text-xl"></i>
    </div>

    <!-- title -->
    <h1 class="text-white text-2xl font-bold mt-1 leading-tight">
        BMS (Body, Mind & Soul)
    </h1>

    <!-- subtitle -->
    <p class="text-gray-400 text-sm mt-2">
        Your next breakthrough starts here.
    </p>

    <!-- footer -->
    <div class="absolute bottom-5 left-6 right-6 flex items-center justify-between text-gray-400 text-sm">
        <span>Access Module</span>

        <div class="flex items-center gap-2 group-hover:translate-x-1 transition">
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </div>
    </div>

    <!-- LOCK OVERLAY -->
    <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl z-20">
        <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
        <p class="text-white text-sm font-semibold">
            Complete Module 7 First
        </p>
    </div>

</div>
    </div>


</div>
    </div>
</section>

<section class="bounce-card max-w-2xl mx-auto mt-20 mb-20 px-4">
    <div class="">
        <h1 class="text-2xl lg:text-5xl text-center font-extrabold text-yellow-500 mb-4">
            BEYOND THE MODULES
        </h1>

        <p class="text-gray-400 text-center text-sm md:text-base">
            Where Growth Continues and Leaders Are Built.
        </p>
    </div>
 <div class="grid grid-cols-1 mt-4">
    <div id="bonusTraining"
onclick="handleSpecialModule('bonustraining')"
class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-6 min-h-[250px]
transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <div class="w-14 h-14 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6">
            <i class="fa-solid fa-crown text-yellow-400 text-xl"></i>
        </div>

        <p class="text-yellow-500 font-semibold text-lg tracking-widest uppercase">
            The Diamonds Empire Advantage
        </p>

        <h1 class="text-white text-xl lg:text-2xl font-bold mt-2 leading-tight">
            Exclusive Bonus Training Library
        </h1>

        <div class="flex items-center gap-2 mt-4 text-gray-400 text-sm">
            <span>Access Library</span>
            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition"></i>
        </div>
        <div class="lock-overlay hidden absolute inset-0 bg-black/70 backdrop-blur-sm flex flex-col items-center justify-center rounded-3xl">
    <i class="fa-solid fa-lock text-yellow-500 text-4xl mb-2"></i>
    <p class="text-white text-sm font-semibold">
        Complete Module 7 First
    </p>
</div>
</div>
 </div>
</section>
    </main>

    <footer class="flex flex-col md:flex-row items-center justify-between gap-5 py-4 px-5 md:px-10 border-t-2 border-yellow-500 text-center md:text-left">
        <div class="flex items-center gap-3">
            <img id="viplogo" class="w-[50px] md:w-[70px]" src="images/vip_club.png" alt="">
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
    <!-- TERMS MODAL -->
<!-- TERMS MODAL -->
<div id="termsModal"
class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm flex items-start justify-center z-50 px-4 py-4 overflow-y-auto">

    <div class="bg-[#121212] border border-yellow-500/30 rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-5 md:p-8 text-white">

        <h2 class="text-yellow-400 font-bold text-xl md:text-2xl mb-5">
    ⚠️ IMPORTANT: Please Read Before Watching
</h2>

        <div class="space-y-4 text-gray-300 text-sm md:text-base">

            <p>
                This is not just a series of videos.
            </p>

            <p>
                It is a guided learning system designed to help you build the right foundation, one module at a time.
            </p>

            <p class="font-semibold text-white">
                For this reason:
            </p>

            <div class="space-y-2">
                <p>⚠️ Please do not skip any part of the training.</p>
                <p>⚠️ Watch each module with full attention.</p>
                <p>⚠️ Complete each lesson before moving to the next.</p>
            </div>

            <p>
                📌 After every module, send your Coach a brief feedback sharing your most valuable learnings and takeaways.
            </p>

            <p>
                🔐 Once your feedback has been received, your Coach will provide the password for the next module.
            </p>

            <p>
                This process ensures that every lesson is understood, appreciated, and applied—not simply watched.
            </p>

            <p class="font-semibold text-white">
                Remember:
            </p>

            <p class="italic text-yellow-300">
                Knowledge only creates results when it is understood and implemented.
            </p>

            <p>
                If you are ready to commit to the process and continue your learning journey, click:
            </p>

        </div>

        <div class="sticky bottom-0 bg-[#121212] pt-4 mt-6">
    <button id="agreeBtn"
        onclick="proceedToModule1()"
        class="w-full bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 text-black font-bold py-4 rounded-2xl">
        YES, I UNDERSTAND
    </button>
</div>

    </div>

</div>
</body>
<script>
let currentModule = "";

/* OPEN MODAL */
function openModal(moduleName) {
    currentModule = moduleName;

    document.getElementById("passwordModal").classList.remove("hidden");
    document.getElementById("passwordInput").value = "";
    document.getElementById("errorText").classList.add("hidden");

    // 🔥 FIX: extract number instead of raw name
    if (moduleName === "mod10") {
        document.getElementById("modalTitle").innerText = "Enter Password for BMS";
    } else if (moduleName === "bonustraining") {
        document.getElementById("modalTitle").innerText = "Enter Password for Bonus Training";
    } else {
        const match = moduleName.match(/\d+/);
        const num = match ? match[0] : moduleName;
        document.getElementById("modalTitle").innerText = `Enter Password for Module ${num}`;
    }

    setTimeout(() => {
        document.getElementById("passwordInput").focus();
    }, 100);
}

function isBMSUnlocked() {
    const data = getUnlockedModules();
    return data.includes("mod7");
}

function handleSpecialModule(moduleName) {
    const progress = getUnlockedModules();

    // BMS
    if (moduleName === "mod10") {
        if (!progress.includes("mod7")) {
            alert("Complete Module 7 first.");
            return;
        }
        openModal("mod10");
        return;
    }

    // BONUS TRAINING
    // BONUS TRAINING
if (moduleName === "bonustraining") {
    if (!progress.includes("mod10")) {
        alert("Complete BMS first.");
        return;
    }
    openModal("bonustraining");
    return;
}
}

function openTermsModal() {
    document.getElementById("termsModal").classList.remove("hidden");
}

function proceedToModule1() {
    markProgress("mod1");
    window.location.href = "fundamentals.php";
}

function updateBMSContent() {
    const content = document.getElementById("bmsTextContent");
    if (!content) return;

    // once lang ever
    if (sessionStorage.getItem("bms_revealed")) {
        content.classList.remove("blur-lg");
        content.classList.remove("select-none");
        return;
    }

    if (isBMSUnlocked()) {

        content.classList.remove("bms-locked");

        content.classList.add("bms-reveal");

        sessionStorage.setItem("bms_revealed", "true");

        setTimeout(() => {
            content.classList.remove("blur-lg");
            content.classList.remove("select-none");
        }, 3000);
    }
}

/* CLOSE MODAL */
function closeModal() {
    document.getElementById("passwordModal").classList.add("hidden");
    document.getElementById("passwordInput").value = "";
    document.getElementById("errorText").classList.add("hidden");
    currentModule = "";
}

/* GET PROGRESS */
function getUnlockedModules() {
    try {
        return JSON.parse(localStorage.getItem("vip_progress")) || [];
    } catch {
        return [];
    }
}

/* NORMALIZE (IMPORTANT FIX) */
function normalize(module) {
    if (module === "fundamentals") return "mod1";
    if (module === "presentation2") return "mod2";
    return module;
}

/* SAVE MODULE */
function saveProgress(module) {
    let data = getUnlockedModules();
    module = normalize(module);

    if (!data.includes(module)) {
        data.push(module);
        localStorage.setItem("vip_progress", JSON.stringify(data));
    }

    updateProgress();
}

/* SAVE + GO */
function saveAndGo(e, module, el) {
    e.preventDefault();

    let data = getUnlockedModules();
    module = normalize(module);

    if (!data.includes(module)) {
        data.push(module);
        localStorage.setItem("vip_progress", JSON.stringify(data));
    }

    updateProgress();

    setTimeout(() => {
        window.location.href = el.href;
    }, 150);
}

/* UPDATE PROGRESS */
function updateProgress() {
    const data = getUnlockedModules();

    const requiredModules = ["mod1","mod2","mod3","mod4","mod5","mod6","mod7"];

    let completed = requiredModules.filter(mod => data.includes(mod)).length;

    let percent = Math.round((completed / requiredModules.length) * 90);

    // FINAL OVERRIDE
    if (data.includes("bms_completed")) {
        percent = 100;
    }

    document.getElementById("progressBar").style.width = percent + "%";
    document.getElementById("progressText").innerText = percent + "%";
}

function isUnlocked(moduleNumber) {
    if (moduleNumber === 1) return true;

    // 🔥 FORCE UNLOCK BONUS TRAINING (8–10)
    if (moduleNumber >= 8) return true;

    const data = getUnlockedModules();
    return data.includes("mod" + (moduleNumber - 1));
}

function markProgress(module) {
    let data = getUnlockedModules();

    if (!data.includes(module)) {
        data.push(module);
        localStorage.setItem("vip_progress", JSON.stringify(data));
    }

    updateProgress();
}

/* CHECK PASSWORD */
function checkPassword() {
    const password = document.getElementById("passwordInput").value;
    if (!currentModule) return;

    fetch("check_module.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `module=${encodeURIComponent(currentModule)}&password=${encodeURIComponent(password)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const module = normalize(currentModule);
            saveProgress(module);

            // ✅ IF BMS MODULE
            if (module === "mod10") {
    let currentData = getUnlockedModules();

    if (!currentData.includes("mod10")) {
        currentData.push("mod10");
        localStorage.setItem("vip_progress", JSON.stringify(currentData));
    }
}

            window.location.href = data.redirect;
        } else {
            document.getElementById("errorText").classList.remove("hidden");
        }
    })
    .catch(() => {
        document.getElementById("errorText").classList.remove("hidden");
    });
}

function handleModuleClick(moduleNumber, moduleName) {
    if (!isUnlocked(moduleNumber)) {
        alert(`Complete Module ${moduleNumber - 1} first.`);
        return;
    }
    openModal(moduleName);
}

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

/* ENTER KEY */
document.addEventListener("keydown", function(e) {
    if (e.key === "Enter") {
        const modal = document.getElementById("passwordModal");
        if (modal && !modal.classList.contains("hidden")) {
            checkPassword();
        }
    }
});

function resetProgress() {
    if (!confirm("Reset all module progress?")) {
        return;
    }

    localStorage.removeItem("vip_progress");

    updateProgress();
    refreshModules();

    alert("Progress has been reset.");
}

function refreshModules() {
    updateProgress();

    // Modules 2-7
    for (let i = 2; i <= 7; i++) {
        const card = document.getElementById("mod" + i);
        if (!card) continue;

        const overlay = card.querySelector(".lock-overlay");

        if (isUnlocked(i)) {
            card.classList.remove("opacity-60");
            if (overlay) overlay.classList.add("hidden");
        } else {
            card.classList.add("opacity-60");
            if (overlay) overlay.classList.remove("hidden");
        }
    }

    // Check if Module 7 completed
    const progress = getUnlockedModules();
    const module7Completed = progress.includes("mod7");
    const bmsCompleted = progress.includes("bms_completed");
    const bonusUnlocked = progress.includes("mod10");

    // BMS Card
    const bmsCard = document.getElementById("mod10");
    if (bmsCard) {
        const overlay = bmsCard.querySelector(".lock-overlay");

        if (module7Completed) {
            bmsCard.classList.remove("opacity-60");
            overlay?.classList.add("hidden");
        } else {
            bmsCard.classList.add("opacity-60");
            overlay?.classList.remove("hidden");
        }
    }

    // Bonus Training Card
    const bonusCard = document.getElementById("bonusTraining");
    if (bonusCard) {
        const overlay = bonusCard.querySelector(".lock-overlay");

        if (bonusUnlocked) {
            bonusCard.classList.remove("opacity-60");
            overlay?.classList.add("hidden");
        } else {
            bonusCard.classList.add("opacity-60");

            const text = overlay?.querySelector("p");
            if (text) text.textContent = "Complete BMS First";

            overlay?.classList.remove("hidden");
        }
    }

    updateBMSContent();
}

/* PAGE LOAD */
document.addEventListener("DOMContentLoaded", () => {
    refreshModules();
    updateProgress();

    const vipLogo = document.getElementById("viplogo");

if (vipLogo) {
    vipLogo.addEventListener("click", () => {
        resetProgress();
    });
}
});

/* BACK BUTTON / MESSENGER CACHE */
window.addEventListener("pageshow", refreshModules);
</script>
</html>