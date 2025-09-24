<!DOCTYPE html>
<html lang="sq" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Noterët e Kosovës</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-indigo-800 to-blue-900 text-white">
  

 <nav class="flex justify-between items-center px-6 py-4 bg-white/10 backdrop-blur-md shadow-md sticky top-0 z-50">
  <div class="flex items-center gap-3">
    <img src="image/logo.png" class="w-12 h-12 rounded-full ring-2 ring-yellow-400" />
    <span class="text-2xl font-bold text-yellow-300 tracking-wide"></span>
  </div>
  <ul class="hidden md:flex gap-6 font-semibold items-center">
    <li><a href="http://localhost:8000/home" class="hover:text-yellow-300 transition">Home</a></li>
    <li><a href="http://localhost:8000/appointments" class="hover:text-yellow-300 transition">Rezervim</a></li>
    <button id="searchBtn" aria-label="Open search" class="text-yellow-300 hover:text-white transition text-2xl">
      <i class="fas fa-magnifying-glass"></i>
    </button>
  </ul>
</nav>


  <div id="searchOverlay"
    class="fixed top-0 left-0 w-full h-full bg-black/60 backdrop-blur-sm flex justify-center items-start pt-24 px-4 hidden z-50">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-4">
      <div class="flex items-center gap-3">
        <input type="text" id="searchInput" placeholder="Kërko qytet ose noter..."
          class="flex-1 border border-gray-300 rounded-full px-4 py-2 text-gray-800 focus:outline-none" />
        <button onclick="toggleSearch()" class="text-red-500 text-lg font-bold">✕</button>
      </div>
      <div id="searchResults" class="mt-3 text-gray-800 text-sm">
      </div>
    </div>
  </div>


  <section class="text-center py-20 px-4">
    <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Mirë se vini në Hartën Kosovë</h1>
    <p class="text-lg text-indigo-200 mb-8">Klikoni qytetin për të parë noterët përkatës</p>
    <a href="notary-list.html"
      class="inline-block bg-yellow-300 text-indigo-900 hover:bg-yellow-400 px-6 py-3 rounded-full font-bold transition">
      Shiko Noterët
    </a>
  </section>

  <div class="relative max-w-6xl mx-auto px-4">
    <img src="image/kosova.png" alt="Harta e Kosovës" class="rounded-lg shadow-xl w-full" />

    <div
      class="absolute top-[16.8%] left-[43%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Leposavic">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/leposaviq">Leposaviq</a>
      </span>
    </div>

    <div
      class="absolute top-[25.2%] left-[46.9%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Zvecan">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/zveqan">Zveçan</a>
      </span>
    </div>

    <div
      class="absolute top-[27.3%] left-[38.5%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Zubin Potok">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/zubinpotok">Zubin Potok</a>
      </span>
    </div>

    <div
      class="absolute top-[22.3%] left-[52.7%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Mitrovica">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/mitrovice ">Mitrovicë</a>
      </span>
    </div>

    <div
      class="absolute top-[31.1%] left-[50.3%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Vushtrri">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/vushtrri">Vushtrri</a>
      </span>
    </div>

    <div
      class="absolute top-[28.4%] left-[58.5%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Podujevo">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/podujeve">Podujevë</a>
      </span>
    </div>

    <div
      class="absolute top-[35.9%] left-[54.6%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Obilic">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/obiliq">Obiliq</a>
      </span>
    </div>

    <div
      class="absolute top-[37.3%] left-[64.2%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Prishtina">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
         <a href="http://localhost:8000/prishtina">Prishtinë</a>
      </span>
    </div>

    <div
      class="absolute top-[44.3%] left-[66.7%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Novoberd">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
      <a href="http://localhost:8000/novoberde">Novobërdë</a>
    </span>
    </div>

    <div
      class="absolute top-[42.7%] left-[74.6%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Kamenica">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
      <a href="http://localhost:8000/kamenic">Kamenicë</a>
    </span>
    </div>

    <div
      class="absolute top-[52.2%] left-[69.2%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Gjilan">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/gjilan">Gjilan</a>
      </span>
    </div>

    <div
      class="absolute top-[60.3%] left-[67.2%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Vitina">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/viti ">Viti</a>
      </span>
    </div>

    <div
      class="absolute top-[64.2%] left-[62.7%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Kacanik">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/kaqanik">Kaçanik</a>
      </span>
    </div>

    <div
      class="absolute top-[56.0%] left-[57.9%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Ferizaj">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
       <a href="http://localhost:8000/ferizaj">Ferizaj</a>
     </span>
    </div>

    <div
      class="absolute top-[48.1%] left-[58.2%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Lipjan">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/lipjan">Lipjan</a>
      </span>
    </div>

    <div
      class="absolute top-[40.7%] left-[54.6%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Fushë Kosova">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/fushekosove">Fushë Kosovë</a>
      </span>
    </div>

    <div
      class="absolute top-[50.2%] left-[52.4%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Shtime">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/shtime">Shtime</a>
      </span>
    </div>

    <div
      class="absolute top-[57.3%] left-[46.8%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Suva Reka">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/suhareka">Suhareka</a>
      </span>
    </div>

    <div
      class="absolute top-[47.9%] left-[44.2%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Malishevo">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/malisheve">Malishevë</a>
      </span>
    </div>

    <div
      class="absolute top-[54.7%] left-[38.2%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Orahovac">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/rahovec">Rahovec</a>
      </span>
    </div>

    <div
      class="absolute top-[42.7%] left-[48.6%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Glogovac">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/drenas">Drenasi</a>
      </span>
    </div>

    <div
      class="absolute top-[34.9%] left-[43.2%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Skenderaj">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/skenderaj">Skenderaj</a>
      </span>
    </div>

    <div
      class="absolute top-[35.1%] left-[32.8%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Istog">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/istog">Istog</a>
      </span>
    </div>

    <div
      class="absolute top-[42.6%] left-[37.5%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Klina">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/kline">Klina</a>
      </span>
    </div>

    <div
      class="absolute top-[40.5%] left-[23.1%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Pec">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/peje">Pejë</a>
      </span>
    </div>

    <div
      class="absolute top-[49.0%] left-[26.3%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Decan">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/deqan">Deçan</a>
      </span>
    </div>

    <div
      class="absolute top-[56.1%] left-[29.1%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Gjakova">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/gjakove">Gjakovë</a>
      </span>
    </div>

    <div
      class="absolute top-[64.8%] left-[41.5%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Prizren">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/prizern">Prizren</a>
      </span>
    </div>

    <div
      class="absolute top-[77.3%] left-[41.3%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Dragash">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
        <a href="http://localhost:8000/dragash">Dragash</a>
      </span>
    </div>

    <div
      class="absolute top-[64.8%] left-[52.3%] transform -translate-x-1/2 -translate-y-1/2 text-center cursor-pointer group"
      data-city="Strpce">
      <div
        class="w-3 h-3 bg-yellow-400 rounded-full shadow-lg mx-auto group-hover:scale-150 transition-transform duration-300 ease-in-out">
      </div>
      <span class="text-xs text-white font-semibold mt-1 block group-hover:text-[#00BF] group-hover:drop-shadow-[0_0_8px_#00BFFF] transition duration-300">
      <a href="http://localhost:8000/shterpce">Shtërpcë</a>
    </span>
    </div>
  </div>


  <section class="py-20 px-6 bg-white/5 backdrop-blur-lg mt-20">
    <h2 class="text-3xl font-bold text-center mb-10 text-yellow-300">Shërimet Kryesore</h2>
    <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
      <div class="bg-white/10 border border-white/20 rounded-xl p-6 shadow-lg">
        <h3 class="text-xl font-semibold mb-2">Rezervim Online</h3>
        <p class="text-sm text-indigo-100">Mundëson rezervimin e noterëve direkt nga faqja.</p>
      </div>
      <div class="bg-white/10 border border-white/20 rounded-xl p-6 shadow-lg">
        <h3 class="text-xl font-semibold mb-2">Lista Noterëve</h3>
        <p class="text-sm text-indigo-100">Shih listën e noterëve për çdo qytet në Kosovë.</p>
      </div>
      <div class="bg-white/10 border border-white/20 rounded-xl p-6 shadow-lg">
        <h3 class="text-xl font-semibold mb-2">Kontakt Direkt</h3>
        <p class="text-sm text-indigo-100">Kontakto noterët lehtësisht përmes faqes sonë.</p>
      </div>
    </div>
  </section>

  <footer class="text-center py-6 text-sm text-indigo-200 mt-20">
    2025 &copy; Noterët e Kosovës. Të gjitha të drejtat e rezervuara.
  </footer>

  <script src="js/script.js"></script>
</body>
</html>