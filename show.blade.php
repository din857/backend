<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto p-8 bg-white/10 backdrop-blur-lg rounded-3xl shadow-lg border border-white/20">
    <h2 class="text-3xl font-extrabold mb-6 text-yellow-300 flex items-center gap-3 justify-center">
        <i class="ph ph-info text-4xl"></i> Detajet e Rezervimit
    </h2>

    <div class="space-y-4 text-white">
        <p><strong>Emri:</strong> {{ $reservation->emri }}</p>
        <p><strong>Qyteti:</strong> {{ $reservation->qyteti }}</p>
        <p><strong>Data:</strong> {{ $reservation->data->format('d.m.Y') }}</p>
        <p><strong>Ora:</strong> {{ $reservation->ora }}</p>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('reservations.index') }}" class="text-yellow-400 hover:text-yellow-600 font-semibold">
            <i class="ph ph-arrow-left"></i> Kthehu tek lista
        </a>
    </div>
</div>
@endsection

</body>
</html>