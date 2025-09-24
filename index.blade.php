<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista e Rezervimeve – Noterët e Kosovës</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .glass { background: linear-gradient(to right, #1e3a8a); }
        .gold-glow { box-shadow: 0 0 20px #0ea5e9 }
        .hover-lift:hover { transform: translateY(-4px); transition: all 0.3s ease; }
    </style>
</head>
<body style="background: linear-gradient(to right, #0f172a, #1e3a8a, #0ea5e9);" class="text-white min-h-screen">


    <header class="glass fixed top-0 left-0 right-0 z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-r from-amber-400 to-amber-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-gavel text-slate-900 text-lg"></i>
                </div>
                <span class="text-xl font-bold bg-gradient-to-r from-amber-400 to-amber-600 bg-clip-text text-transparent">
                    Noterët e Kosovës
                </span>
            </div>
            <nav class="hidden md:flex items-center gap-6">
                <a href="http://localhost:8000/home" class="text-slate-300 hover:text-amber-400 transition">home</a>
                <a href="http://localhost:8000/appointments/create" class="text-slate-300 hover:text-amber-400 transition">Rezervime</a>
                
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- Hero Section -->
            <div class="text-center mb-12">
                <h1 class="text-5xl md:text-6xl font-bold mb-4">
                    <span class="bg-gradient-to-r from-amber-400 via-amber-300 to-amber-500 bg-clip-text text-transparent">
                        Lista e Rezervimeve
                    </span>
                </h1>
                <p class="text-slate-400 text-lg max-w-2xl mx-auto">
                    Menaxhoni rezervimet tuaja me elegancë dhe lehtësi. Sistemi ynë premium ju ofron kontroll të plotë.
                </p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-8 max-w-md mx-auto">
                    <div class="glass rounded-2xl p-4 border-l-4 border-green-400">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-green-400 text-xl"></i>
                            <span class="text-green-200">{{ session('success') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="glass rounded-2xl p-6 text-center hover-lift">
                    <div class="text-3xl font-bold text-amber-400 mb-2">{{ count($appointments) }}</div>
                    <div class="text-slate-300">Rezervime Totale</div>
                </div>
                <div class="glass rounded-2xl p-6 text-center hover-lift">
                    <div class="text-3xl font-bold text-green-400 mb-2">0</div>
                    <div class="text-slate-300">Sot</div>
                </div>
                <div class="glass rounded-2xl p-6 text-center hover-lift">
                    <div class="text-3xl font-bold text-blue-400 mb-2">0</div>
                    <div class="text-slate-300">Këtë Javë</div>
                </div>
            </div>

            <div class="glass rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                    <thead style="background: linear-gradient(to right,rgb(19, 6, 85));" class="rounded-lg">

                            <tr>
                                <th class="py-4 px-6 text-left text-amber-300 font-semibold">Emri</th>
                                <th class="py-4 px-6 text-left text-amber-300 font-semibold">Qyteti</th>
                                <th class="py-4 px-6 text-left text-amber-300 font-semibold">Data</th>
                                <th class="py-4 px-6 text-left text-amber-300 font-semibold">Ora</th>
                                <th class="py-4 px-6 text-center text-amber-300 font-semibold">Veprime</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($appointments as $appointment)
                            <tr class="border-b border-slate-700 hover:bg-slate-800/50 transition">
                                <td class="py-4 px-6">{{ $appointment->emri }}</td>
                                <td class="py-4 px-6">{{ $appointment->qyteti }}</td>
                                <td class="py-4 px-6">{{ $appointment->data->format('d.m.Y') }}</td>
                                <td class="py-4 px-6">{{ $appointment->ora }}</td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex justify-center gap-3">
                                        <a href="{{ route('appointments.edit', $appointment->id) }}" 
                                           class="text-amber-400 hover:text-amber-300 transition">
                                            <i class="fas fa-edit text-lg"></i>
                                        </a>
                                        <form method="POST" action="{{ route('appointments.destroy', $appointment->id) }}" 
                                              onsubmit="return confirm('A je i sigurt që dëshiron ta fshish?')" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition">
                                                <i class="fas fa-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-slate-400">
                                    <i class="fas fa-inbox text-4xl mb-2"></i>
                                    <p>Nuk ka rezervime të regjistruara</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="mt-8 text-center">
                <a href="{{ route('appointments.create') }}" 
                   class="inline-flex items-center gap-3 bg-gradient-to-r from-amber-400 to-amber-600 text-slate-900 font-bold px-8 py-4 rounded-2xl shadow-lg hover:shadow-amber-500/50 transition transform hover:scale-105">
                    <i class="fas fa-plus-circle text-xl"></i>
                    Rezervo Tani
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-8 text-slate-400">
        <p>&copy; 2025 Noterët e Kosovës. Të gjitha të drejtat e rezervuara.</p>
    </footer>
</body>
</html>
