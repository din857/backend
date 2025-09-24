<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Notere - Obiliq | Marigona Paloj Shabani</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #0f172a , #1e3a8a, #0ea5e9);
    }

    .glass {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .card-3d:hover {
      transform: perspective(1000px) rotateY(3deg);
    }

    .fade-in-left {
      animation: fadeInLeft 1s ease forwards;
    }

    @keyframes fadeInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .social-icon:hover {
      transform: scale(1.2);
      transition: 0.3s ease-in-out;
    }
  </style>
</head>
<body class="bg-slate-900 text-slate-100 font-sans p-4">

  <!-- Container që e qendron vertikalisht dhe horizontalisht -->
  <div class="min-h-screen flex items-center justify-center">
    <div class="max-w-6xl w-full glass rounded-3xl shadow-2xl p-8 text-white transition-transform duration-500 card-3d hover:scale-105 flex flex-col md:flex-row items-center gap-10 min-h-[500px]">
      <div class="flex-1 fade-in-left">

        <h1 class="text-4xl font-bold mb-1">Marigona Paloj Shabani</h1>
        <p class="text-indigo-200 font-semibold mb-3">Notere - Obiliq</p>

        <h2 class="text-lg font-semibold mb-2">Biografia</h2>
        <p class="text-white/90 text-sm mb-5 leading-relaxed">
          Zyra Noteriale e Marigona Paloj Shabanit ofron shërbime profesionale noteriale në qytetin e Obiliqit, duke përfshirë përgatitjen dhe legalizimin e dokumenteve, kontratave dhe akt-marrëveshjeve. Vendndodhja është në Rr. "Adem Jashari", nr 30/1, Obiliq.
        </p>

        <div class="space-y-2 text-sm">
          <div class="flex items-center gap-3">
            <i class="fas fa-birthday-cake text-indigo-300"></i>
            <span><strong>Mosha:</strong> 38 vjeç</span> 
          </div>
          <div class="flex items-center gap-3">
            <i class="fas fa-clock text-indigo-300"></i>
            <span><strong>Orari:</strong> 09:00 - 16:00 (E hënë - E premte)</span>
          </div>
          <div class="flex items-center gap-3">
            <i class="fas fa-phone-alt text-indigo-300"></i>
            <span><strong>Tel:</strong> 045-275-286</span>
          </div>
          <div class="flex items-center gap-3">
            <i class="fas fa-envelope text-indigo-300"></i>
            <span><strong>Email:</strong> noteremarigona@gmail.com</span>
          </div>
        </div>

        <div class="mt-5 flex gap-4">
          <a href="#" class="text-white text-xl social-icon"><i class="fab fa-facebook"></i></a>
          <a href="#" class="text-white text-xl social-icon"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-white text-xl social-icon"><i class="fab fa-linkedin"></i></a>
          <a href="#" class="text-white text-xl social-icon"><i class="fab fa-twitter"></i></a>
        </div>

        <div class="mt-6">
          <button
          class="bg-gradient-to-r from-[#0f172a] to-[#1e3a8a] hover:from-[#0ea5e9] hover:to-[#060928] text-white py-3 px-6 rounded-full shadow-lg flex items-center gap-2 font-bold transition-all hover:scale-110 hover:shadow-xl hover:shadow-[#0f0843]/50">
          <a href="http://localhost:8000/appointments"><i class="fas fa-calendar-check text-xl"></i>
           Rezervo Takim
           </a>
           </button>
        </div>
      </div>

      <div class="flex-shrink-0">
        <img src="image/Marigonë Shkoza.jpg" 
             alt="Marigona Paloj Shabani"
             class="w-80 h-80 object-cover rounded-full border-4 border-white shadow-2xl hover:scale-105 transition-transform duration-300" />
      </div>
    </div>
  </div>

</body>
</html>
