<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Detail Company</title>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 p-6">
        <a href="{{ route('list-company') }}"
            class="inline-flex items-center text-xs font-medium text-blue-900 hover:text-gray-400 transition-colors mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar
        </a>

        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img src="https://via.placeholder.com/150" alt="Logo Perusahaan"
                class="w-32 h-32 object-contain rounded-lg border border-gray-200 p-2">
        </div>

        <!-- Detail Information -->
        <div class="space-y-4">
            <!-- Deskripsi (description) -->
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Deskripsi</h3>
                <p class="mt-1 text-gray-700 text-sm leading-relaxed text-justify">
                    {{ $data->detailCompany->description }}
                </p>
            </div>

            <hr class="border-gray-100">

            <!-- Alamat (addres) -->
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Alamat</h3>
                <p class="mt-1 text-gray-700 text-sm">
                    {{ $data->detailCompany->addres }} </p>
            </div>

            <hr class="border-gray-100">
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase">Contact</h3>
                <a href="mailto:{{ $data->email }}" class="text-blue-500 hover:underline">Hubungi Kami</a>
                <p> {{ $data->phone }}</p>
                <p><a href="{{ $data->website }}" class="text-blue-500 hover:underline">Website</a></p>
            </div>
        </div>

    </div>

</body>

</html>
