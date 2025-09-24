
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ndrysho Rezervimin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(to right, #0f172a, #1e3a8a, #0ea5e9);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }
    
    .form-container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 2.5rem;
      max-width: 450px;
      width: 100%;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    }
    
    .btn-primary {
      background: linear-gradient(to right, #0ea5e9, #1e3a8a);
      border: none;
      border-radius: 12px;
      padding: 1rem 2rem;
      color: white;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
    }
    
    .glass-input {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 12px;
      padding: 1rem;
      color: white;
      width: 100%;
    }
    
    .glass-input:focus {
      background: rgba(255, 255, 255, 0.15);
      border-color: rgba(255, 255, 255, 0.3);
      outline: none;
    }
    
    .glass-input::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }
    
    select {
      color: white;
    }
    
    select option {
      background: #1e3a8a;
      color: white;
    }
  </style>
</head>
<body>


  <div class="form-container">
  <h2 class="text-3xl font-extrabold mb-8 text-yellow-300 flex items-center gap-3 justify-center">
  <i class="fas fa-pencil-alt text-4xl"></i> Ndrysho Rezervimin</h2>
    
    <form method="POST" action="{{ route('appointments.store') }}">
      @csrf
      
      <div class="space-y-4">
        <input type="text" name="emri" placeholder="Emri juaj" required class="glass-input">
        <select name="qyteti" required class="glass-input">
          <option value="">Zgjidh qytetin</option>
          @foreach ([
          'Prishtinë', 'Prizren', 'Ferizaj', 'Pejë', 'Gjakovë', 'Mitrovicë', 'Gjilan',
          'Vushtrri', 'Podujevë', 'Fushë Kosovë', 'Suharekë', 'Rahovec', 'Lipjan',
          'Malishevë', 'Drenas', 'Skenderaj', 'Kaçanik', 'Kamenicë', 'Istog',
          'Klinë', 'Dragash'] as $qytet)
            <option value="{{ $qytet }}">{{ $qytet }}</option>
          @endforeach
        </select>
        <input type="date" name="data" required class="glass-input">
        <select name="ora" required class="glass-input">
          <option value="">Zgjidh orën</option>
          @for ($i = 9; $i <= 16; $i++)
          <option value="{{ $i }}:00">{{ $i }}:00</option>
          @if(!($i == 16 && 30 > 0)) {{-- mos e shto 16:30 nëse nuk e do --}}
         <option value="{{ $i }}:30">{{ $i }}:30</option>
        @endif
      @endfor

        </select>
      </div>
      
      <button type="submit" class="btn-primary w-full mt-6">
        Shto Rezervim
      </button>
    </form>
  </div>
    
</body>
</html>
