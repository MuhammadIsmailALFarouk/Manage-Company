<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Home</title>

</head>

<body>
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Daftar Perusahaan</h1>
                <p class="text-sm text-gray-500">Kelola semua informasi mitra dan profil perusahaan terdaftar.</p>
            </div>
            <a href="{{ route('create-company') }}"
                class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow transition">
                + Tambah Perusahaan
            </a>
        </div>
        <form>
            <div
                class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 justify-between">
                <div class="relative flex-1">
                    <input type="text" placeholder="Cari nama perusahaan" name="search"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <div class="absolute left-3 top-2.5 text-gray-400">
                        🔍
                    </div>
                </div>
                <button type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow transition">
                    Cari</button>

            </div>

        </form>


        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600 border-2-black">
                    <thead
                        class="bg-gray-50 border-b border-gray-100 text-gray-700 uppercase font-semibold text-xs tracking-wider">
                        <tr>
                            <th class="py-3.5 px-4">Perusahaan</th>
                            <th class="py-3.5 px-4">Industri</th>
                            <th class="py-3.5 pl-4">Kontak</th>
                            <th class="py-3.5 px-4">Lokasi</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 border-1-black border-black">

                        @forelse ($companies as $company)
                            <tr>
                                <td class="py-3.5 px-4">{{ $company['name'] }}</td>
                                <td class="py-3.5 px-4">{{ $company['industry'] }}</td>
                                <td class="py-3.5 pl-4">
                                    <div> Email: {{ $company['email'] }}</div>
                                    <div> Phone Number: {{ $company['phone'] }}</div>
                                    <div>Website: {{ $company['website'] }}</div>
                                </td>
                                <td class="py-3.5 px-4">{{ $company['city'] }}</td>
                                <td class="py-3.5">
                                    @if ($company['status'] == 'active')
                                        <span class="flex justify-center">
                                            <svg width="34px" height="34px" viewBox="0 -0.5 21 21" version="1.1"
                                                xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                    stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <title>done_fill [#ffffff]</title>
                                                    <desc>Created with Sketch.</desc>
                                                    <defs> </defs>
                                                    <g id="Page-1" stroke="none" stroke-width="1" fill="none"
                                                        fill-rule="evenodd">
                                                        <g id="Dribbble-Light-Preview"
                                                            transform="translate(-219.000000, -360.000000)"
                                                            fill="#0414f6">
                                                            <g id="icons"
                                                                transform="translate(56.000000, 160.000000)">
                                                                <path
                                                                    d="M173.0527,213.753 L173.0527,213.753 L173.05165,213.753 L169.3399,210.217 L170.8246,208.803 L173.0527,210.925 L177.50785,206.682 L178.99255,208.096 L173.0527,213.753 Z M163,220 L184,220 L184,200 L163,200 L163,220 Z"
                                                                    id="done_fill-[#ffffff]"> </path>
                                                            </g>
                                                        </g>
                                                    </g>
                                                </g>
                                            </svg>
                                        </span>
                                    @else
                                        <span class="flex justify-center">
                                            <svg width= "34px" height="34px" viewBox="0 0 14 14"
                                                xmlns="http://www.w3.org/2000/svg" fill="#ffffff" stroke="#ffffff">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                    stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <g fill-rule="evenodd">
                                                        <path d="M0 7a7 7 0 1 1 14 0A7 7 0 0 1 0 7z"></path>
                                                        <path d="M13 7A6 6 0 1 0 1 7a6 6 0 0 0 12 0z" fill="#FFF"
                                                            style="fill: var(--svg-status-bg, #f50000);"></path>
                                                        <path
                                                            d="M7 5.969L5.599 4.568a.29.29 0 0 0-.413.004l-.614.614a.294.294 0 0 0-.004.413L5.968 7l-1.4 1.401a.29.29 0 0 0 .004.413l.614.614c.113.114.3.117.413.004L7 8.032l1.401 1.4a.29.29 0 0 0 .413-.004l.614-.614a.294.294 0 0 0 .004-.413L8.032 7l1.4-1.401a.29.29 0 0 0-.004-.413l-.614-.614a.294.294 0 0 0-.413-.004L7 5.968z">
                                                        </path>
                                                    </g>
                                                </g>
                                            </svg>
                                        </span>
                                    @endif

                                </td>


                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('detail-company', $company->id) }}"
                                            class="p-1.5 bg-green-500 text-black hover:text-blue-600 rounded-md hover:bg-blue-50 transition"
                                            title="Detail">
                                            <button> Lihat</button>
                                        </a>
                                        {{-- <a href="#"
                                            class="p-1.5 bg-yellow-500 text-black hover:text-amber-600 rounded-md hover:bg-amber-50 transition"
                                            title="Edit">
                                            Edit
                                        </a> --}}
                                        <form action="{{ route('company-destroy', $company->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus {{ $company['name'] }}perusahaan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 bg-red-600 text-black hover:text-red-600 rounded-md hover:bg-red-50 transition"
                                                title="Hapus">
                                                Hapus
                                            </button>

                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">
                                    Belum ada data perusahaan.
                                </td>
                            </tr>
                        @endforelse



                        {{-- Looping Data dari Controller --}}
                        {{-- @forelse ($companies as $company)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $company->logo ? asset('storage/' . $company->logo) : 'https://via.placeholder.com/40' }}"
                                            alt="{{ $company->name }}"
                                            class="w-10 h-10 rounded-lg object-cover border border-gray-200">
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $company->name }}</div>
                                            @if ($company->website)
                                                <a href="{{ $company->website }}" target="_blank"
                                                    class="text-xs text-blue-600 hover:underline">
                                                    {{ Str::replace(['http://', 'https://'], '', $company->website) }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 font-medium text-gray-700">
                                    {{ $company->industry }}
                                </td>

                                <td class="py-3.5 px-4">
                                    <div class="text-gray-900">{{ $company->email }}</div>
                                    <div class="text-xs text-gray-500">{{ $company->phone ?? '-' }}</div>
                                </td>

                                <td class="py-3.5 px-4">
                                    {{ $company->city }}, {{ $company->country }}
                                </td>

                                <td class="py-3.5 px-4">
                                    @if ($company->status === 'active')
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            Non-Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="#"
                                            class="p-1.5 text-gray-500 hover:text-blue-600 rounded-md hover:bg-blue-50 transition"
                                            title="Detail">
                                            👁️
                                        </a>
                                        <a href="#"
                                            class="p-1.5 text-gray-500 hover:text-amber-600 rounded-md hover:bg-amber-50 transition"
                                            title="Edit">
                                            ✏️
                                        </a>
                                        <form action="#" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus perusahaan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 text-gray-500 hover:text-red-600 rounded-md hover:bg-red-50 transition"
                                                title="Hapus">
                                                🗑️
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">
                                    Belum ada data perusahaan.
                                </td>
                            </tr>
                        @endforelse --}}

                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $companies->links() }}
            </div>
        </div>

    </div>

</body>

</html>
