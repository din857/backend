<!DOCTYPE html>
<html lang="sq">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kërkim Noterësh – Karta Moderne</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome për ikonat -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />
  <style>
    .card { height: 440px; }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-slate-50 to-slate-100 text-slate-800">
  <!-- Header & Filters -->
  <header class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-6">
    <h1 class="text-2xl md:text-3xl font-semibold tracking-tight mb-5">Kërko noterët në Kosovë</h1>

    <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
      <div class="md:col-span-4">
        <label for="search" class="sr-only">Kërko noter</label>
        <div class="relative">
          <input id="search" type="text" placeholder="Kërko me emër, mbiemër ose qytet…" class="w-full rounded-full border border-slate-300 bg-white/70 backdrop-blur px-5 py-3 pr-16 shadow-sm focus:outline-none focus:ring-2 focus:ring-slate-400" />
          <button id="clearBtn" class="absolute right-12 top-1/2 -translate-y-1/2 hidden" title="Pastro">
            <i class="fa-solid fa-xmark"></i>
          </button>
          <button id="searchBtn" class="absolute right-4 top-1/2 -translate-y-1/2" title="Kërko">
            <i class="fa-solid fa-magnifying-glass"></i>
          </button>
        </div>
      </div>
      <div class="md:col-span-2">
        <label for="cityFilter" class="sr-only">Qyteti</label>
        <select id="cityFilter" class="w-full rounded-full border border-slate-300 bg-white/70 backdrop-blur px-5 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
          <option value="">Të gjithë qytetet</option>
        </select>
      </div>
    </div>
  </header>

  <!-- Grid i kartave -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div id="cardsGrid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"></div>
  </main>

  <script>
    // --- TË DHËNAT: Noterët (nga lista jote) ---
    const notaries = [
      { name: 'Adelina Ajeti-Qerimi', phone: '045-489-444', email: 'notereadelinaajeti@hotmail.com', address: 'Rr. "Dëshmorët e Kombit", nr.65, Ferizaj', city: 'Ferizaj' },
      { name: 'Adnan Imeri', phone: '044 322-933', email: 'adnanimeri@live.com', address: 'Rr. "Kongresi i Manastirit" p.n. (Objekti i Postës), Viti', city: 'Viti' },
      { name: 'Afrore Zatriqi', phone: '049-324-329', email: 'afrore.ukaj.zatriqi@gmail.com', address: 'Rr. "Mbretëresha Teutë", p.n, Pejë.', city: 'Pejë' },
      { name: 'Agim Sylejmani', phone: '044-194-285', email: 'agim.sylejmani1962@gmail.com', address: 'Rr. “Brigada 173”', city: 'Viti' },
      { name: 'Alban Janova', phone: '044-444-221', email: 'albanjanova@gmail.com', address: 'Rr. "Fehmi dhe Xhevë Lladrovci" Nr. 15', city: 'Gllogoc' },
      { name: 'Alban Musliu', phone: '044-285-545', email: 'alban.musliu@gmail.com', address: 'Rr. "28 Nëntori", obj. Veranda F2, nr. 6, Skenderaj', city: 'Skenderaj' },
      { name: 'Amir Rudaku', phone: '049-203-024', email: 'noteramirrudaku@gmail.com', address: 'Rruga "Nuhi Gashi", Nr. 138', city: 'Podujevë' },
      { name: 'Anduena Gashi-Shehu', phone: '044-711-111', email: 'notere.anduenagashishehu@gmail.com', address: 'Rr."Jusuf Gërvalla", nr. 78, (afër Qendrës Tregtare Dardha)', city: 'Prishtinë' },
      { name: 'Arben Mustafa', phone: '044-133-300', email: 'noterarbenmustafa@gmail.com', address: 'Rr. “Mulla Idrizi”, Nr.7', city: 'Gjilan' },
      { name: 'Arbena Shehu', phone: '044-115-644', email: 'arbena.shehu@gmail.com', address: 'Rr. “Garibaldi”, kati I, banesa nr.5', city: 'Prishtinë' },
      { name: 'Arber Krasniqi', phone: '045-828-828', email: 'noterarberkrasniqi@gmail.com', address: 'Rr. "Luan Haradinaj", nr.110', city: 'Prishtinë' },
      { name: 'Arbër Sadiku', phone: '044-122-699', email: 'arbersadiku.noter2012@gmail.com', address: 'Rr. “Nëna Terezë”', city: 'Gjakovë' },
      { name: 'Ardi Behrami', phone: '046-124-040', email: 'noter.ardibehrami@gmail.com', address: 'Rr. "Nënë Tereza", Nr.223', city: 'Fushë Kosovë' },
      { name: 'Ardian Sermaxhaj', phone: '044-305-008', email: 'ardiani84@hotmail.com', address: 'Rr. "Brigada 161", Nr.  62, Ferizaj', city: 'Ferizaj' },
      { name: 'Ardita Hoti Sertolli', phone: '049-285-373', email: 'hotiardita03@gmail.com', address: 'Rr. “William Walker” p.nr, pranë Gjykates Themelore në Malisheve', city: 'Malishevë' },
      { name: 'Ardonë Bahtiri', phone: '044-425-308', email: 'ardone.bahtiri@gmail.com', address: 'Rr."Zahir Pajaziti", Obj. 2, Malësia Invest, Nr.15, Podujevë', city: 'Podujevë' },
      { name: 'Arësim Avdijaj', phone: '044-265-087', email: 'avdijaj_a@yahoo.com', address: 'Rr. “Mbretëresha Teutë”, Nr. 110', city: 'Pejë' },
      { name: 'Ariana Demolli', phone: '044-664-288', email: 'demolliariana@gmail.com', address: 'Rr.”Shqipëria”, p.n., Lipjan', city: 'Lipjan' },
      { name: 'Arianë Gjoci', phone: '048-123-232', email: 'arianegjoci@gmail.com', address: 'Rr."Xhelal Hajda-Toni", p.n., Rahovec', city: 'Rahovec' }
      // Shënim: 'Arianit Shala' ishte i paplotë – shtoje kur ta kesh të plotë.
    ];

    const cardsGrid = document.getElementById('cardsGrid');
    const search = document.getElementById('search');
    const clearBtn = document.getElementById('clearBtn');
    const cityFilter = document.getElementById('cityFilter');

    function createCard(n){
      const a = document.createElement('article');
      a.className = 'card group rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 hover:shadow-lg hover:-translate-y-0.5 transition p-5 flex flex-col';
      a.dataset.name = n.name;
      a.dataset.city = n.city;
      a.innerHTML = `
        <div class="relative">
          <img src="https://picsum.photos/seed/${encodeURIComponent(n.name)}/800/450" alt="${n.name}" class="w-full h-44 object-cover rounded-xl group-hover:opacity-95 transition" onerror="this.style.display='none'">
          <span class="absolute top-3 left-3 text-xs px-2 py-1 rounded-full bg-black/70 text-white">${n.city}</span>
        </div>
        <div class="mt-4 space-y-1">
          <h3 class="text-lg font-semibold">${n.name}</h3>
          <p class="text-sm text-slate-600">Noter/Notere</p>
          <div class="text-sm text-slate-700 mt-2 space-y-1">
            <div class="flex items-center gap-2"><i class="fa-solid fa-phone"></i><a href="tel:${n.phone.replace(/\\s|-/g,'')}" class="hover:underline">${n.phone}</a></div>
            <div class="flex items-center gap-2"><i class="fa-regular fa-envelope"></i><a href="mailto:${n.email}" class="hover:underline">${n.email}</a></div>
            <div class="flex items-start gap-2"><i class="fa-solid fa-location-dot mt-1"></i><span>${n.address}</span></div>
          </div>
        </div>
        <div class="mt-auto pt-4">
          <a href="#" class="inline-flex items-center justify-center w-full rounded-xl border border-slate-300 px-4 py-2 hover:bg-slate-50">Detajet</a>
        </div>
      `;
      return a;
    }

    function render(list){
      cardsGrid.innerHTML = '';
      list.forEach(n => cardsGrid.appendChild(createCard(n)));
      if(list.length === 0){
        cardsGrid.innerHTML = '<p class="text-slate-600">Ska rezultate për këtë kërkim.</p>';
      }
    }

    function populateCities(){
      const cities = Array.from(new Set(notaries.map(n => n.city))).sort((a,b)=>a.localeCompare(b,'sq'));
      cities.forEach(c => {
        const opt = document.createElement('option');
        opt.value = c; opt.textContent = c; cityFilter.appendChild(opt);
      });
    }

    function applyFilters(){
      const q = (search.value || '').trim().toLowerCase();
      const city = cityFilter.value;
      const filtered = notaries.filter(n => {
        const matchesText = !q || n.name.toLowerCase().includes(q) || n.city.toLowerCase().includes(q);
        const matchesCity = !city || n.city === city;
        return matchesText && matchesCity;
      });
      render(filtered);
      clearBtn.classList.toggle('hidden', !q);
    }

    // Events
    search.addEventListener('input', applyFilters);
    document.getElementById('searchBtn').addEventListener('click', applyFilters);
    document.getElementById('clearBtn').addEventListener('click', () => { search.value = ''; applyFilters(); search.focus(); });
    cityFilter.addEventListener('change', applyFilters);

    // Init
    populateCities();
    render(notaries);
  </script>
</body>
</html>
