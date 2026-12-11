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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">    
    <script src="https://cdn.tailwindcss.com"></script>
    <title>THE VIP CLUB</title>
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

    <main class="mt-[100px] md:mt-[140px]">
        <section class="relative flex items-center justify-center text-center px-6 py-24 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-black via-[#0D0D0D] to-yellow-900 opacity-80"></div>
            <div class="absolute w-[500px] h-[500px] bg-yellow-500 opacity-20 blur-[120px] rounded-full top-[-100px] left-[-100px]"></div>
            <div class="absolute w-[400px] h-[400px] bg-yellow-600 opacity-20 blur-[120px] rounded-full bottom-[-100px] right-[-100px]"></div>

            <div class="relative max-w-3xl text-white flex flex-col gap-6">
                <div class="flex flex-col items-center gap-2">
                    <span class="px-4 py-4 text-lg bg-yellow-500/10 border border-yellow-500/30 rounded-full text-red-600 font-bold">
                        VIP ACCESS (LIMITED SLOT ONLY)
                    </span>

                    <div id="countdown" class="text-4xl md:text-4xl font-bold text-red-600 tracking-widest">
                        24:00:00
                    </div>
                </div>

                <h1 class="text-3xl md:text-5xl font-bold bg-gradient-to-r from-yellow-400 to-yellow-600 bg-clip-text text-transparent">
                    Welcome
                </h1>

                <p class="text-gray-300 md:text-lg leading-relaxed">
                    Kung nandito ka ngayon, ibig sabihin isa ka sa mga napili na makakita ng opportunity
                    na hindi basta-basta ino-offer sa lahat.
                </p>

            </div>
        </section>

        <section class="bg-[#0A0A0A] py-20 px-6 flex justify-center">
            <div class="max-w-3xl w-full text-center text-white flex flex-col gap-8">
                <h2 class="text-2xl md:text-4xl font-bold text-yellow-500">
                    Paulit-ulit na lang ba???
                </h2>

                <p class="text-gray-300 text-sm md:text-lg leading-relaxed">
                    5 years mahigit ka nang nagwo-work pero ang cycle mo is 
                    <span class="text-yellow-400 font-semibold">Trabaho, Sweldo, Bayad Utang</span> 
                    tapos wala pa ring ipon?
                </p>

                <p class="text-gray-400 md:text-lg leading-relaxed">
                    Hindi ka nag-iisa… maraming pagod at sawa na.  
                    Pero <span class="text-yellow-400 font-semibold">iilan lang</span> 
                    <i class="fa-solid fa-user-check text-yellow-500 ml-1"></i> 
                    ang nakakaalis sa sitwasyon…
                    dahil <span class="text-yellow-400 font-semibold">iilan lang</span> 
                    <i class="fa-solid fa-bolt text-yellow-500 ml-1"></i> 
                    ang gumagawa ng decision para magbago ang buhay nila.
                </p>

                <div class="bg-[#111] border border-yellow-500/20 rounded-xl p-6 flex flex-col gap-3">
                    <p class="text-gray-300 md:text-lg">
                        Kung naghahanap ka ng 
                        <span class="text-yellow-400 font-semibold">extra income na LEGIT</span> 
                        para ma-clear ang loans mo at magkaroon ng savings ✅
                    </p>

                    <p class="text-yellow-400 font-semibold text-lg">
                        This might be your turning point 💯
                    </p>
                </div>

                <p class="text-gray-400 md:text-lg leading-relaxed">
                    Panoorin mo ito hanggang dulo dahil pwedeng dito magsimula ang 
                    <span class="text-yellow-400 font-semibold">extra income at pagbabago ng buhay mo.</span>
                </p>

                <div class="flex flex-col items-center gap-2">
                    <p class="text-red-400 font-semibold">
                        This access is not for everyone.
                    </p>
                    <p class="text-gray-400">
                        May reason kung bakit nandito ka ngayon.
                    </p>
                </div>

                <div class="bg-gradient-to-r from-yellow-500/10 to-yellow-600/10 border border-yellow-500/20 rounded-xl p-5">
                    <p class="text-gray-300">
                        👉 After watching this video, message the person who sent you this  
                        for the next step.
                    </p>
                    <p class="text-yellow-400 font-semibold mt-2">
                        May good news kami para sa’yo ☺️☺️
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-[#0D0D0D] py-20 px-6 flex justify-center">
            <div class="max-w-4xl w-full flex flex-col gap-8 text-white text-center">
                <h2 class="text-2xl md:text-4xl font-bold text-yellow-500">
                    🎥 VIP Access Update
                </h2>

                <p class="text-gray-400 md:text-lg">
                    Watch this carefully hanggang dulo.
                </p>

                <div class="relative w-full overflow-hidden rounded-2xl border border-yellow-500/20 shadow-lg shadow-yellow-500/10"
                    style="padding-top: 56.25%;"> <!-- 16:9 ratio -->

                    <iframe 
                        class="absolute top-0 left-0 w-full h-full"
                        src="https://www.youtube.com/embed/4BXhgRyCkJ8"
                        title="VIP Access Video"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="text-center mt-6">
    <p class="text-red-500 font-extrabold text-2xl md:text-4xl tracking-wide">
        Stop scrolling. Focus here.
    </p>

    <p class="text-yellow-400 font-bold text-xl md:text-3xl mt-2">
        Click FULL SCREEN, Focus and Finish the video.
    </p>
</div>
            </div>
        </section>

        <section class="bg-[#0A0A0A] py-20 px-6 flex justify-center">
    <div class="max-w-3xl w-full text-center text-white flex flex-col gap-8">
        <h2 class="text-2xl md:text-4xl font-bold text-yellow-500">
            🎉 Congratulations!
        </h2>

        <p class="text-gray-300 md:text-lg leading-relaxed">
            Congratulations dahil natapos mo yung video ,ibig sabihin naiintindihan mo na kung bakit maraming tao ang nagte-take action na gawin ito 
        </p>

        <p class="text-gray-400 md:text-lg leading-relaxed">
            Hindi na ito tungkol sa “kung legit ba” kasi legit talaga ang community at company namin dahil 20yrs na , madami ng natulungan kumita .
        </p>

        <div class="bg-[#111] border border-yellow-500/20 rounded-xl p-6 flex flex-col items-center gap-4">
    <p class="text-lg md:text-xl font-semibold text-yellow-400 text-center">
        👉 Ang tanong na lang ngayon ay?
    </p>

    <p class="text-gray-300 mt-2 text-center">
        Magde-decide ka ba na gawin ito para makatulong sayo financial at magkaroon ng changes sa life mo?
    </p>

    <a href="https://m.me/378524832019158" 
       class="px-5 py-3 bg-yellow-500 hover:bg-yellow-600 transition duration-300 rounded-full text-black font-bold text-lg shadow-lg shadow-yellow-500/30 inline-block text-center">
        I WANT TO AVAIL VIP ACCESS NOW!
    </a>
</div>

        <div class="bg-gradient-to-r from-yellow-500/10 to-yellow-600/10 border border-yellow-500/20 rounded-xl p-6 flex flex-col gap-3">

            <p class="text-gray-400 line-through text-2xl"> Regular Price: ₱2,000 </p> 
            
            <p class="text-yellow-400 text-3xl md:text-4xl font-bold"> ₱ <span class="text-[40px] md:text-[48px]">500</span> ONLY 😱 </p>

            <a href="https://m.me/378524832019158" 
               class="px-8 py-3 bg-yellow-500 hover:bg-yellow-600 transition duration-300 rounded-full text-black font-bold text-lg shadow-lg shadow-yellow-500/30">
                I WANT TO AVAIL VIP ACCESS NOW!
            </a>
            
            <p class="text-gray-300"> Discounted ka ng <span class="text-yellow-400 font-semibold">₱1,500</span> dahil VIP promo ngayon. </p> 
            
            <p class="text-red-400 font-semibold"> Limited slots only. </p>

            <p class="text-gray-400">
                At habang pinapanood mo itong video may mga nagde-decide ngayon…
            </p>

            <p class="text-red-400 font-semibold">
                👉 Unti-unting nauubos ang available na slot.
            </p>

            <a href="https://m.me/378524832019158" 
               class="px-8 py-3 bg-yellow-500 hover:bg-yellow-600 transition duration-300 rounded-full text-black font-bold text-lg shadow-lg shadow-yellow-500/30">
                I WANT TO AVAIL VIP ACCESS NOW!
            </a>

            <p class="text-red-400 font-semibold">
                Kapag naubos yan — babalik na ulit sa ₱2,000.
            </p>

        </div>

        <div class="flex flex-col gap-4 items-center">

            <p class="text-gray-300 md:text-lg">
                🚀 Simple lang:
            </p>

            <p class="text-gray-300 md:text-lg">
                Kung nakita mo ang value → Mag Take action ka ngayon at para maavail mo ang PROMO.
            </p>

            <p class="text-gray-400 text-sm md:text-base">
                If interested ka na mag avail ngayon balikan mo ang taong nag send sayo ng video na ito para maguide ka sa next step on how to avail VIP ACCESS🙂
            </p>
        </div>

        <a href="https://m.me/378524832019158" 
               class="px-8 py-4 bg-yellow-500 hover:bg-yellow-600 transition duration-300 rounded-full text-black font-bold text-lg shadow-lg shadow-yellow-500/30">
                I WANT TO AVAIL VIP ACCESS NOW!
        </a>
    </div>
</section>
                
                <section class="bg-[#0D0D0D] py-20 px-6 flex justify-center">
    <div class="max-w-3xl w-full text-white flex flex-col gap-6">

        <h2 class="text-2xl md:text-4xl font-bold text-yellow-500 text-center">
            FREQUENTLY ASKED QUESTIONS
        </h2>

        <!-- ITEM 1 -->
        <div class="border border-yellow-500/20 rounded-xl overflow-hidden">
            <button class="w-full text-left px-5 py-4 flex justify-between items-center faq-toggle">
                <span class="font-semibold">Ano ba talaga ang The VIP Club?</span>
                <i class="fa-solid fa-chevron-down transition-transform"></i>
            </button>
            <div class="faq-content hidden px-5 pb-4 text-gray-300">
                Ang The VIP Club ay isang Online based platform na nagbibigay ng opportunity para kumita gamit ang digital systems at guided process. Hindi mo kailangan maging expert at maging techy dito.
                Meron ka lang step by step na susundan para Ikaw naman ang kumita.
            </div>
        </div>

        <!-- ITEM 2 -->
        <div class="border border-yellow-500/20 rounded-xl overflow-hidden">
            <button class="w-full text-left px-5 py-4 flex justify-between items-center faq-toggle">
                <span class="font-semibold">Kailangan ba ng experience bago mag-start?</span>
                <i class="fa-solid fa-chevron-down transition-transform"></i>
            </button>
            <div class="faq-content hidden px-5 pb-4 text-gray-300">
                Hindi. Kahit wala kang experience sa online business, pwede kang magsimula. May simple system at guide na susundan para matuto ka habang ginagawa mo.
            </div>
        </div>

        <!-- ITEM 3 -->
        <div class="border border-yellow-500/20 rounded-xl overflow-hidden">
            <button class="w-full text-left px-5 py-4 flex justify-between items-center faq-toggle">
                <span class="font-semibold">Paano ako kikita dito?</span>
                <i class="fa-solid fa-chevron-down transition-transform"></i>
            </button>
            <div class="faq-content hidden px-5 pb-4 text-gray-300">
                Kumikita ang members sa pamamagitan ng paggamit ng online strategies at system na tinuturo sa loob ng platform. Hindi ito trial and error, may proven and tested process na sinusunod ang members namin kaya sila kumikita.
            </div>
        </div>

        <!-- ITEM 4 -->
        <div class="border border-yellow-500/20 rounded-xl overflow-hidden">
            <button class="w-full text-left px-5 py-4 flex justify-between items-center faq-toggle">
                <span class="font-semibold">Busy ako sa work ko, kailangan ba ng malaking oras dito?</span>
                <i class="fa-solid fa-chevron-down transition-transform"></i>
            </button>
            <div class="faq-content hidden px-5 pb-4 text-gray-300">
                Hindi. Designed ito para sa mga busy na tao (Public servant, Employees, OFW, Student). Pwede mo siyang gawin kahit 1–3 hours per day, depende sa schedule mo at availability mo, no pressure sa time.
            </div>
        </div> <!-- ✅ IMPORTANT: ito yung kulang -->

        <!-- ITEM 5 -->
        <div class="border border-yellow-500/20 rounded-xl overflow-hidden">
            <button class="w-full text-left px-5 py-4 flex justify-between items-center faq-toggle">
                <span class="font-semibold">Legal ba ito?</span>
                <i class="fa-solid fa-chevron-down transition-transform"></i>
            </button>
            <div class="faq-content hidden px-5 pb-4 text-gray-300">
                Yes. Ito ay isang legitimate online business model, 20 yrs na ang company at complete documents, kaya makakaasa ka na legal na legal ang company namin.
            </div>
        </div>

        <!-- ITEM 6 -->
        <div class="border border-yellow-500/20 rounded-xl overflow-hidden">
            <button class="w-full text-left px-5 py-4 flex justify-between items-center faq-toggle">
                <span class="font-semibold">Kailangan ko bang magbenta o mag recruit?</span>
                <i class="fa-solid fa-chevron-down transition-transform"></i>
            </button>
            <div class="faq-content hidden px-5 pb-4 text-gray-300">
                Hindi mo kailangan magbenta dito para kumita, dahil meron kaming effective system na kahit hindi ka magbenta ay pwede kang kumita at hindi mo rin kailangan mag invite ng tao dahil sa system na ginagawa namin, kusa nang lumalapit ang tao para mag tanong kung paano mag join dito.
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
/// 24 hours in milliseconds
const CYCLE = 24 * 60 * 60 * 1000;

// fixed anchor start time (set once only)
let startTime = localStorage.getItem("vipCountdownStart");

if (!startTime) {
    startTime = Date.now();
    localStorage.setItem("vipCountdownStart", startTime);
} else {
    startTime = parseInt(startTime);
}

function updateCountdown() {
    const now = Date.now();

    // total elapsed time since start
    const elapsed = now - startTime;

    // remaining time in current 24h cycle
    const remaining = CYCLE - (elapsed % CYCLE);

    const hours = String(Math.floor(remaining / (1000 * 60 * 60))).padStart(2, '0');
    const minutes = String(Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
    const seconds = String(Math.floor((remaining % (1000 * 60)) / 1000)).padStart(2, '0');

    document.getElementById("countdown").innerText =
        `${hours}:${minutes}:${seconds}`;
}

// run every second
setInterval(updateCountdown, 1000);
updateCountdown();

const toggles = document.querySelectorAll(".faq-toggle");

toggles.forEach(btn => {
    btn.addEventListener("click", () => {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector("i");

        content.classList.toggle("hidden");
        icon.classList.toggle("rotate-180");
    });
});
</script>
</html>