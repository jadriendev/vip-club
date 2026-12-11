<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_password = $_POST['password'];

    $stmt = $conn->prepare("SELECT presentation_password FROM settings WHERE presentation_name = 'part1'");
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && $input_password === $row['presentation_password']) {
        $_SESSION['authenticated']['part1'] = true;
        header("Location: part1.php");
        exit();
    } else {
        $error = "Wrong VIP access code!";
    }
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
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Part 1 | THE VIP CLUB EXCLUSIVE ACCESS</title>
</head>
<body class="bg-[#0D0D0D] flex items-center justify-center">
    <!-- 🔥 TERMS POPUP MODAL -->
<div id="termsModal" class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50">

    <div class="bg-[#1f1f1f] border-2 border-yellow-500 rounded-lg max-w-xl w-full p-6 text-white space-y-4">

        <h2 class="text-yellow-400 font-bold text-lg">
            Important: Please READ before watching.
        </h2>

        <p class="font-bold">
            👉 This presentation is designed step-by-step.<br>
            Para maintindihan mo nang buo ang Business na ito, kailangan mong panoorin bawat part hanggang dulo.
        </p>

        <p class="font-bold">
            ⚠️ Huwag mag-skip.<br>
            ⚠️ Full attention is required.<br>
            💡 Every part will unlock the next step.
        </p>

        <p class="font-bold">
            👉 Hindi tayo makakapag proceed sa next Video hangga’t wala kaming natatanggap na feedback mula sayo kung ano ang natutunan mo.
        </p>

        <p class="font-bold">
            💡 This is to make sure na hindi ka lang nanonood kundi naiintindihan mo talaga ang Video.
        </p>

        <p class="text-yellow-400 font-bold">
            If you wish to proceed sa Part <span class="text-xl">1</span>, click YES I UNDERSTAND.
        </p>

        <!-- BUTTON -->
        <button id="agreeBtn"
            class="bg-gradient-to-r from-yellow-500 to-yellow-600 w-full py-2 rounded-lg font-semibold text-black hover:from-yellow-400 hover:to-yellow-500 transition">
            YES I UNDERSTAND
        </button>

    </div>
</div>
    <main class="min-h-screen max-w-xl flex items-center justify-center">
        <form class="w-full max-w-lg border-2 border-yellow-500 rounded-lg py-6 px-4 md:px-8" method="POST">
            <div class="py-5 px-2">
                <div class="flex items-center justify-center gap-1">
                    <img class="w-24 sm:w-28" src="images/vip_club.png">
                    <img class="w-28 sm:w-32" src="images/diamonds_empire.png">
                </div>

                <div class="flex items-center justify-center flex-col gap-3">
                    <h1 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-2xl text-center">THE VIP CLUB <br> <span class="text-4xl">7</span> FUNDAMENTALS</h1>
                    <h3 class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-2xl text-center">PART <span class="text-4xl">1</span></h3>
                </div>
            </div>
            <div class="border-t-2 w-full border-yellow-500"></div>
            
            <div class="relative flex items-center justify-center flex-col py-12 px-2 gap-5">
                <i class="text-xl text-yellow-500 absolute translate-y-12 top-2 left-3 translate-x-1 top-0 fa fa-lock"></i>
                <input class="py-2 pl-12 border bg-[#1f1f1f] border-yellow-500 rounded-lg w-full text-white  focus:outline-none" id="password" type="password" name="password" placeholder="Enter password">
                 <input class="bg-gradient-to-r from-yellow-500 to-yellow-600 lg:hover:from-yellow-400 lg:hover:to-yellow-500 transition-all duration-700 py-2 w-full rounded-lg font-semibold cursor-pointer" type="submit" value="CONTINUE TO ACCESS THE VIDEO">
                <i id="togglePassword" class="absolute right-5 top-16 -translate-y-2 text-xl fa fa-eye cursor-pointer text-yellow-500"></i>
            </div>
            <label class="bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-600 bg-clip-text text-transparent font-bold text-sm" for="password">Enter your password to unlock the video. Don’t forget to share your feedback on what you’ve learned so we can proceed to the next step.</label>
            <p class="text-red-600 text-center"><?php echo $error ?></p>
        </form>
    </main>
</body>
<script>
    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');

    toggle.addEventListener('click', () => {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        toggle.classList.toggle('fa-eye');
        toggle.classList.toggle('fa-eye-slash');
    });
    
    const modal = document.getElementById("termsModal");
const agreeBtn = document.getElementById("agreeBtn");

agreeBtn.addEventListener("click", function () {
modal.classList.add("hidden");
});
</script>
</html>