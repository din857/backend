<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Noterët në Podujevë</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/9edaa6dcd0.js" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-... shumë gjatë ..." crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-slate-900 text-slate-100 font-sans p-4" style="background: linear-gradient(to right, #0f172a, #1e3a8a, #0ea5e9)">

  <h1 class="text-center text-sky-400 text-5xl font-extrabold mb-16 tracking-wide drop-shadow-lg select-none">
    Noterët në Podujevë
  </h1>

  <div class="max-w-[900px] mx-auto grid grid-cols-1 sm:grid-cols-2 gap-10 justify-items-center">

    <div class="relative group rounded-3xl overflow-hidden bg-slate-900 shadow-[0_0_40px_rgba(0,191,255,0.15)] border border-white/10 transition-all duration-500 w-80 h-[420px] flex flex-col">
      <div class="absolute inset-0 bg-gradient-to-br from-sky-700/20 via-indigo-600/20 to-purple-700/20 opacity-0 group-hover:opacity-100 transition-opacity duration-700 blur-xl rounded-3xl pointer-events-none"></div>
      <div class="absolute -top-10 -left-10 w-40 h-40 bg-sky-400/30 rounded-full blur-2xl opacity-0 group-hover:opacity-80 transition-all duration-700 animate-pulse"></div>
      <div class="absolute bottom-0 right-0 w-24 h-24 bg-indigo-500/30 rounded-full blur-2xl opacity-0 group-hover:opacity-80 transition-all duration-700 animate-pulse delay-300"></div>
      <div class="relative z-10 p-8 text-center flex flex-col flex-grow justify-between">
        <div>
          <img src="image/Sinan Visoka.jpg" alt="Sinan Visoka"
               class="mx-auto w-28 h-28 object-cover rounded-full border-4 border-sky-500 shadow-lg group-hover:scale-105 transition-transform duration-500" />
          <h3 class="text-2xl font-bold text-white mt-5 group-hover:text-sky-400 transition-colors duration-300">Sinan Visoka</h3>
          <p class="text-sm text-slate-400 mb-4">Notere - Podujevë</p>
          <div class="flex flex-col items-center gap-2 text-sky-300 text-sm font-medium mb-6">
            <div class="flex items-center gap-2">
              <i class="fas fa-phone text-sky-400"></i>
              <span>044 128 012</span>
            </div>
            <div class="flex items-center gap-2">
              <i class="fas fa-envelope text-sky-400"></i>
              <span class="break-words text-center">s_visoka@hotmail.com</span>
            </div>
          </div>
        </div>
        <button class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-indigo-600 hover:to-sky-600 text-white font-semibold py-2 px-8 rounded-full shadow-lg transition-all duration-300 hover:scale-105 active:scale-95">
         <a href="http://localhost:8000/sinanvisoka"><i class="fas fa-user-circle text-white text-lg"></i> Profili  </a> 
        </button>
      </div>
    </div>

    <div class="relative group rounded-3xl overflow-hidden bg-slate-900 shadow-[0_0_40px_rgba(0,191,255,0.15)] border border-white/10 transition-all duration-500 w-80 h-[420px] flex flex-col opacity-70">
      <div class="absolute inset-0 bg-gradient-to-br from-gray-700/30 via-gray-600/20 to-gray-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700 blur-xl rounded-3xl pointer-events-none"></div>
      <div class="relative z-10 p-8 text-center flex flex-col flex-grow justify-between">
        <div>
          <img src="image/Shkëndër Dumani.jpg" alt="Shkëndër Dumani"
               class="mx-auto w-28 h-28 object-cover rounded-full border-4 border-gray-400 shadow-md group-hover:scale-105 transition-transform duration-500 grayscale" />
          <h3 class="text-2xl font-bold text-white mt-5 group-hover:text-gray-400 transition-colors duration-300">Shkëndër Dumani</h3>
          <p class="text-sm text-slate-400 mb-4 italic">Noter - Podujevë (Pensionuar)</p>
          <div class="flex flex-col items-center gap-3 text-gray-400 text-sm font-medium">
            <div class="flex items-center gap-2">
              <i class="fas fa-phone text-gray-500"></i>
              <span>—</span>
            </div>
            <div class="flex items-center gap-2">
              <i class="fas fa-envelope text-gray-500"></i>
              <span class="break-words text-center">—</span>
            </div>
          </div>
        </div>
        <button class="inline-flex items-center gap-2 bg-gradient-to-r from-gray-600 to-gray-800 cursor-not-allowed text-white font-semibold py-2 px-8 rounded-full shadow-inner transition-all duration-300 mt-6" disabled>
          <i class="fas fa-ban text-white text-lg"></i> Jo aktiv
        </button>
      </div>
    </div>
  </div>
</body>
</html>
