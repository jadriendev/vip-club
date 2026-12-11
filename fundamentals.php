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
    <title>7 Fundamentals | VIP CLUB</title>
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

            <!-- HEADER -->
            <div class="text-center mt-10 mb-12">

                <div class="flex justify-center mb-5">
                    <div class="w-24 h-24 rounded-full bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center shadow-xl shadow-yellow-500/10">
                        <i class="fa-solid fa-crown text-yellow-400 text-4xl"></i>
                    </div>
                </div>

                <h1 class="text-4xl md:text-5xl font-black text-white">
                    7 <span class="text-yellow-500">Fundamentals</span>
                </h1>

            </div>

            <!-- PARTS GRID -->
            <!-- PARTS GRID -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

    <!-- PART 1 -->
    <div onclick="openModal('part1')"
    class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-8 h-[180px]
    transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 flex flex-col justify-center items-center cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <h1 class="text-white text-3xl font-extrabold tracking-wide relative z-10">
            Part 1
        </h1>

    </div>

    <!-- PART 2 -->
    <div onclick="openModal('part2')"
    class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-8 h-[180px]
    transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 flex flex-col justify-center items-center cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <h1 class="text-white text-3xl font-extrabold tracking-wide relative z-10">
            Part 2
        </h1>

    </div>

    <!-- PART 3 -->
    <div onclick="openModal('part3')"
    class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-8 h-[180px]
    transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 flex flex-col justify-center items-center cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <h1 class="text-white text-3xl font-extrabold tracking-wide relative z-10">
            Part 3
        </h1>

    </div>

    <!-- PART 4 -->
    <div onclick="openModal('part4')"
    class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-8 h-[180px]
    transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 flex flex-col justify-center items-center cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <h1 class="text-white text-3xl font-extrabold tracking-wide relative z-10">
            Part 4
        </h1>

    </div>

    <!-- PART 5 -->
    <div onclick="openModal('part5')"
    class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-8 h-[180px]
    transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 flex flex-col justify-center items-center cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <h1 class="text-white text-3xl font-extrabold tracking-wide relative z-10">
            Part 5
        </h1>

    </div>

    <!-- PART 6 -->
    <div onclick="openModal('part6')"
    class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-8 h-[180px]
    transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 flex flex-col justify-center items-center cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <h1 class="text-white text-3xl font-extrabold tracking-wide relative z-10">
            Part 6
        </h1>

    </div>

    <!-- PART 7 -->
    <div onclick="openModal('part7')"
    class="group relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-white/5 backdrop-blur-xl p-8 h-[180px]
    transition duration-500 hover:-translate-y-2 hover:border-yellow-500 hover:shadow-2xl hover:shadow-yellow-500/20 flex flex-col justify-center items-center cursor-pointer">

        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>

        <h1 class="text-white text-3xl font-extrabold tracking-wide relative z-10">
            Part 7
        </h1>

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

    document.getElementById("modalTitle").innerText =
    "Enter Password for " + partName;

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

    // GET EXISTING PROGRESS
    let progress = JSON.parse(localStorage.getItem("fundamentals_progress")) || {};

    // MARK THIS PART AS DONE
    progress[currentPart] = true;

    // SAVE BACK
    localStorage.setItem("fundamentals_progress", JSON.stringify(progress));

    // RECOMPUTE PROGRESS
    let completed = 0;

    for (let i = 1; i <= 7; i++) {
        if (progress["part" + i]) completed++;
    }

    let percent = Math.round((completed / 7) * 100);

    // SAVE GLOBAL PROGRESS
    localStorage.setItem("module1_progress", percent);

    // MARK COMPLETED IF 100%
    if (completed === 7) {
        localStorage.setItem("module1_completed", "true");
    }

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

function togglePassword() {

    const passwordInput =
        document.getElementById("passwordInput");

    const icon =
        document.getElementById("togglePassword");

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


/* ENTER KEY SUPPORT */
document.addEventListener("keydown", function(e) {

    if(e.key === "Enter") {

        const modal =
        document.getElementById("passwordModal");

        if(!modal.classList.contains("hidden")) {

            checkPassword();

        }

    }

});

</script>
</html>