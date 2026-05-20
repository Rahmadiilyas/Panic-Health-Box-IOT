<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Panic Health | Premium Monitoring</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">

    @vite(['resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        @keyframes pulse-alert {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.5); }
            70% { box-shadow: 0 0 0 15px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .alert-active {
            animation: pulse-alert 2s infinite;
            border-color: #ef4444 !important;
            background-color: #fef2f2;
        }

        .glass-nav {
            background: rgba(79, 70, 229, 0.9);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-slate-800">

<div class="min-h-screen flex flex-col">

    <nav class="glass-nav text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center h-20">
            <div class="flex items-center gap-3">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="fa-solid fa-heart-pulse text-2xl animate-pulse text-white"></i>
                </div>
                <span class="font-extrabold text-2xl tracking-tight">
                    Panic<span class="text-indigo-200">Health</span>
                </span>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden md:block text-right mr-4">
                    <p class="text-[10px] uppercase tracking-widest text-indigo-200 font-bold">Status Server</p>
                    <p class="text-sm font-semibold">Terhubung</p>
                </div>

                <span class="text-xs bg-white/10 backdrop-blur-md px-4 py-2 rounded-full border border-white/20 flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Live Data
                </span>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl mx-auto w-full px-6 py-10">

        <div class="mb-10 flex flex-col md:flex-row md:justify-between md:items-center gap-6">
            <div>
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Monitoring Panel</h1>
                <p class="text-slate-500 mt-1">Laporan metrik kesehatan secara real-time.</p>
            </div>

            @if($latest)
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
                    <div class="bg-indigo-50 p-3 rounded-xl">
                        <i class="fa-solid fa-calendar-check text-indigo-600"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Update Terakhir</p>
                        <p class="font-mono text-slate-700 font-bold">
                            <span id="lastTime">{{ $latest->created_at->format('H:i:s') }}</span>
                            <span id="lastDate" class="text-slate-400 font-normal ml-1">
                                {{ $latest->created_at->format('d/m/Y') }}
                            </span>
                        </p>
                    </div>
                </div>
            @endif
        </div>

        @if($latest)

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div id="heartCard" class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 transition-all duration-300 hover:shadow-md {{ ($latest->heart_rate > 100 || $latest->heart_rate < 60) ? 'alert-active' : '' }}">
                    <div class="flex justify-between items-start mb-6">
                        <div class="bg-red-50 p-4 rounded-2xl">
                            <i class="fa-solid fa-heart text-red-500 text-3xl"></i>
                        </div>

                        <span id="heartBadge" class="text-[10px] font-black px-3 py-1.5 rounded-lg uppercase tracking-wider {{ ($latest->heart_rate > 100 || $latest->heart_rate < 60) ? 'bg-red-600 text-white' : 'bg-emerald-100 text-emerald-600' }}">
                            {{ ($latest->heart_rate > 100 || $latest->heart_rate < 60) ? 'Abnormal' : 'Normal' }}
                        </span>
                    </div>

                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Detak Jantung</p>

                    <div class="flex items-baseline gap-1 mt-2">
                        <h2 id="heartRateValue" class="text-5xl font-extrabold tracking-tighter {{ ($latest->heart_rate > 100 || $latest->heart_rate < 60) ? 'text-red-600' : 'text-slate-900' }}">
                            {{ $latest->heart_rate }}
                        </h2>
                        <span class="text-lg font-bold text-slate-300">BPM</span>
                    </div>
                </div>

                <div id="temperatureCard" class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 transition-all duration-300 hover:shadow-md {{ $latest->temperature > 38 ? 'alert-active' : '' }}">
                    <div class="flex justify-between items-start mb-6">
                        <div class="bg-orange-50 p-4 rounded-2xl">
                            <i class="fa-solid fa-temperature-half text-orange-500 text-3xl"></i>
                        </div>

                        <span id="temperatureBadge" class="text-[10px] font-black px-3 py-1.5 rounded-lg uppercase tracking-wider {{ $latest->temperature > 38 ? 'bg-red-600 text-white' : 'bg-emerald-100 text-emerald-600' }}">
                            {{ $latest->temperature > 38 ? 'Demam' : 'Normal' }}
                        </span>
                    </div>

                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Suhu Tubuh</p>

                    <div class="flex items-baseline gap-1 mt-2">
                        <h2 id="temperatureValue" class="text-5xl font-extrabold tracking-tighter {{ $latest->temperature > 38 ? 'text-red-600' : 'text-slate-900' }}">
                            {{ number_format($latest->temperature, 1) }}
                        </h2>
                        <span class="text-lg font-bold text-slate-300">°C</span>
                    </div>
                </div>

                <div id="airCard" class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 transition-all duration-300 hover:shadow-md {{ $latest->air_quality > 850 ? 'alert-active' : '' }}">
                    <div class="flex justify-between items-start mb-6">
                        <div class="bg-emerald-50 p-4 rounded-2xl">
                            <i class="fa-solid fa-wind text-emerald-500 text-3xl"></i>
                        </div>

                        <span id="airBadge" class="text-[10px] font-black px-3 py-1.5 rounded-lg uppercase tracking-wider {{ $latest->air_quality > 850 ? 'bg-red-600 text-white' : 'bg-emerald-100 text-emerald-600' }}">
                            {{ $latest->air_quality > 850 ? 'Bahaya' : 'Bersih' }}
                        </span>
                    </div>

                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Kualitas Udara</p>

                    <div class="flex items-baseline gap-1 mt-2">
                        <h2 id="airQualityValue" class="text-5xl font-extrabold tracking-tighter {{ $latest->air_quality > 850 ? 'text-red-600' : 'text-slate-900' }}">
                            {{ $latest->air_quality }}
                        </h2>
                        <span class="text-lg font-bold text-slate-300">AQI</span>
                    </div>
                </div>

            </div>

            <div class="mt-12 flex justify-center">
                <div id="statusBox" class="inline-flex items-center gap-3 px-8 py-4 rounded-2xl shadow-xl shadow-indigo-100 text-white font-black tracking-widest transition-transform hover:scale-105
                    @if($latest->status == 'normal') bg-gradient-to-r from-emerald-500 to-teal-600
                    @elseif($latest->status == 'warning') bg-gradient-to-r from-amber-500 to-orange-600
                    @else bg-gradient-to-r from-red-600 to-rose-700
                    @endif
                ">
                    <i class="fa-solid fa-shield-heart"></i>
                    <span id="statusValue">SISTEM: {{ strtoupper($latest->status) }}</span>
                </div>
            </div>

            <div class="mt-16 bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center">
                    <div>
                        <h3 class="text-2xl font-extrabold text-slate-900">Riwayat Data Sensor</h3>
                        <p class="text-slate-500 text-sm mt-1">Menampilkan 10 data sensor terbaru.</p>
                    </div>

                    <div class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-xl text-xs font-bold uppercase">
                        History
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-8 py-4">No</th>
                                <th class="px-8 py-4">Waktu</th>
                                <th class="px-8 py-4">Detak Jantung</th>
                                <th class="px-8 py-4">Suhu Tubuh</th>
                                <th class="px-8 py-4">Kualitas Udara</th>
                                <th class="px-8 py-4">Status</th>
                            </tr>
                        </thead>

                        <tbody id="historyTable" class="divide-y divide-slate-100">
                            @forelse($data as $index => $item)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-8 py-4 font-semibold text-slate-600">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-8 py-4">
                                        <div class="font-bold text-slate-700">
                                            {{ $item->created_at->format('H:i:s') }}
                                        </div>
                                        <div class="text-xs text-slate-400">
                                            {{ $item->created_at->format('d/m/Y') }}
                                        </div>
                                    </td>

                                    <td class="px-8 py-4 font-bold text-red-500">
                                        {{ $item->heart_rate }} BPM
                                    </td>

                                    <td class="px-8 py-4 font-bold text-orange-500">
                                        {{ number_format($item->temperature, 1) }} °C
                                    </td>

                                    <td class="px-8 py-4 font-bold text-emerald-500">
                                        {{ $item->air_quality }} AQI
                                    </td>

                                    <td class="px-8 py-4">
                                        @if($item->status == 'normal')
                                            <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-lg text-xs font-bold uppercase">
                                                Normal
                                            </span>
                                        @elseif($item->status == 'warning')
                                            <span class="bg-amber-100 text-amber-600 px-3 py-1 rounded-lg text-xs font-bold uppercase">
                                                Warning
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-lg text-xs font-bold uppercase">
                                                Danger
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr id="emptyRow">
                                    <td colspan="6" class="px-8 py-10 text-center text-slate-400">
                                        Belum ada riwayat data sensor.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="firstAidBox" class="mt-16 {{ $latest->status == 'normal' ? 'hidden' : '' }}">
                <div class="bg-slate-900 rounded-[2.5rem] overflow-hidden shadow-2xl">
                    <div class="px-8 py-6 border-b border-white/10 flex items-center gap-4">
                        <div class="bg-orange-500/20 p-3 rounded-xl">
                            <i class="fa-solid fa-kit-medical text-orange-400 text-2xl"></i>
                        </div>
                        <h3 class="text-white text-xl font-bold tracking-tight">Panduan Pertolongan Pertama</h3>
                    </div>

                    <div id="firstAidContent" class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        {{-- Isi panduan akan diperbarui otomatis lewat JavaScript --}}
                    </div>

                    <div class="bg-white/5 px-8 py-4 text-center">
                        <p class="text-[10px] text-slate-500 uppercase font-black tracking-widest italic">
                            Disklaimer: Hanya referensi sensor. Segera hubungi medis jika gejala berlanjut.
                        </p>
                    </div>
                </div>
            </div>

        @else

            <div class="bg-white p-24 text-center rounded-[3rem] shadow-sm border-2 border-dashed border-slate-200">
                <div class="relative inline-block mb-8">
                    <div class="absolute inset-0 bg-indigo-100 rounded-full animate-ping opacity-20"></div>
                    <div class="relative bg-indigo-50 p-10 rounded-full">
                        <i class="fa-solid fa-tower-broadcast text-7xl text-indigo-400"></i>
                    </div>
                </div>

                <h2 class="text-3xl font-extrabold text-slate-800">Sinkronisasi Perangkat...</h2>
                <p class="text-slate-500 mt-4 max-w-md mx-auto leading-relaxed">
                    Menunggu sinyal dari modul sensor. Pastikan perangkat keras Anda terhubung ke jaringan Wi-Fi yang stabil.
                </p>
            </div>

        @endif

    </main>

    <footer class="py-10 text-center">
        <p class="text-slate-400 text-xs font-medium tracking-widest uppercase">
            &copy; 2026 Panic Health System • v2.0 Professional Edition
        </p>
    </footer>

</div>

@if($latest)
<script>
    function setText(id, value) {
        const element = document.getElementById(id);
        if (element) {
            element.innerText = value;
        }
    }

    function setCardState(cardId, badgeId, valueId, isDanger, badgeText, normalText = 'Normal') {
        const card = document.getElementById(cardId);
        const badge = document.getElementById(badgeId);
        const value = document.getElementById(valueId);

        if (card) {
            card.classList.toggle('alert-active', isDanger);
        }

        if (badge) {
            badge.innerText = isDanger ? badgeText : normalText;
            badge.className = 'text-[10px] font-black px-3 py-1.5 rounded-lg uppercase tracking-wider ' +
                (isDanger ? 'bg-red-600 text-white' : 'bg-emerald-100 text-emerald-600');
        }

        if (value) {
            value.classList.remove('text-red-600', 'text-slate-900');
            value.classList.add(isDanger ? 'text-red-600' : 'text-slate-900');
        }
    }

    function updateStatusBox(status) {
        const statusBox = document.getElementById('statusBox');

        if (!statusBox) return;

        statusBox.className = 'inline-flex items-center gap-3 px-8 py-4 rounded-2xl shadow-xl shadow-indigo-100 text-white font-black tracking-widest transition-transform hover:scale-105';

        if (status === 'normal') {
            statusBox.classList.add('bg-gradient-to-r', 'from-emerald-500', 'to-teal-600');
        } else if (status === 'warning') {
            statusBox.classList.add('bg-gradient-to-r', 'from-amber-500', 'to-orange-600');
        } else {
            statusBox.classList.add('bg-gradient-to-r', 'from-red-600', 'to-rose-700');
        }
    }

    function updateFirstAid(data) {
        const firstAidBox = document.getElementById('firstAidBox');
        const firstAidContent = document.getElementById('firstAidContent');

        if (!firstAidBox || !firstAidContent) return;

        let html = '';

        if (data.heart_rate > 100 || data.heart_rate < 60) {
            html += `
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl hover:bg-white/10 transition-colors">
                    <h4 class="text-red-400 font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i> Detak Jantung Tidak Normal
                    </h4>
                    <ul class="mt-4 space-y-3 text-slate-300 text-sm">
                        <li class="flex gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Segera duduk atau berbaring tenang.</li>
                        <li class="flex gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Lakukan teknik pernapasan perlahan.</li>
                        <li class="flex gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Hindari aktivitas berat sementara.</li>
                    </ul>
                </div>
            `;
        }

        if (data.temperature > 38) {
            html += `
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl hover:bg-white/10 transition-colors">
                    <h4 class="text-orange-400 font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid fa-thermometer-high"></i> Suhu Tubuh Tinggi
                    </h4>
                    <ul class="mt-4 space-y-3 text-slate-300 text-sm">
                        <li class="flex gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Kompres air hangat pada dahi.</li>
                        <li class="flex gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Perbanyak minum air mineral.</li>
                        <li class="flex gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Gunakan pakaian tipis dan nyaman.</li>
                    </ul>
                </div>
            `;
        }

        if (data.air_quality > 900) {
            html += `
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl hover:bg-white/10 transition-colors">
                    <h4 class="text-emerald-400 font-bold text-lg flex items-center gap-2">
                        <i class="fa-solid fa-mask-face"></i> Kualitas Udara Buruk
                    </h4>
                    <ul class="mt-4 space-y-3 text-slate-300 text-sm">
                        <li class="flex gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Gunakan masker jika diperlukan.</li>
                        <li class="flex gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Jauhkan pasien dari sumber gas atau asap.</li>
                        <li class="flex gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Buka ventilasi jika kondisi aman.</li>
                    </ul>
                </div>
            `;
        }

        firstAidContent.innerHTML = html;

        if (data.status === 'normal') {
            firstAidBox.classList.add('hidden');
        } else {
            firstAidBox.classList.remove('hidden');
        }
    }

    function addHistoryRow(data) {
        const table = document.getElementById('historyTable');
        const emptyRow = document.getElementById('emptyRow');

        if (!table) return;

        if (emptyRow) {
            emptyRow.remove();
        }

        const now = new Date();

        const time = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });

        const date = now.toLocaleDateString('id-ID');

        let statusClass = 'bg-emerald-100 text-emerald-600';

        if (data.status === 'warning') {
            statusClass = 'bg-amber-100 text-amber-600';
        }

        if (data.status === 'danger') {
            statusClass = 'bg-red-100 text-red-600';
        }

        const row = `
            <tr class="hover:bg-slate-50 transition">
                <td class="px-8 py-4 font-semibold text-slate-600">Baru</td>

                <td class="px-8 py-4">
                    <div class="font-bold text-slate-700">${time}</div>
                    <div class="text-xs text-slate-400">${date}</div>
                </td>

                <td class="px-8 py-4 font-bold text-red-500">${data.heart_rate} BPM</td>
                <td class="px-8 py-4 font-bold text-orange-500">${parseFloat(data.temperature).toFixed(1)} °C</td>
                <td class="px-8 py-4 font-bold text-emerald-500">${data.air_quality} AQI</td>

                <td class="px-8 py-4">
                    <span class="${statusClass} px-3 py-1 rounded-lg text-xs font-bold uppercase">
                        ${data.status}
                    </span>
                </td>
            </tr>
        `;

        table.insertAdjacentHTML('afterbegin', row);

        while (table.children.length > 10) {
            table.removeChild(table.lastElementChild);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
    if (!window.Echo) {
        console.error('Echo belum aktif. Cek resources/js/app.js dan resources/js/echo.js');
        return;
    }

    window.Echo.channel('readings')
        .listen('.reading.created', function(e) {
            const data = e.reading;

            setText('heartRateValue', data.heart_rate);
            setText('temperatureValue', parseFloat(data.temperature).toFixed(1));
            setText('airQualityValue', data.air_quality);
            setText('statusValue', 'SISTEM: ' + data.status.toUpperCase());

            const now = new Date();

            setText('lastTime', now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }));

            setText('lastDate', now.toLocaleDateString('id-ID'));

            setCardState(
                'heartCard',
                'heartBadge',
                'heartRateValue',
                data.heart_rate > 100 || data.heart_rate < 60,
                'Abnormal',
                'Normal'
            );

            setCardState(
                'temperatureCard',
                'temperatureBadge',
                'temperatureValue',
                data.temperature > 38,
                'Demam',
                'Normal'
            );

            setCardState(
                'airCard',
                'airBadge',
                'airQualityValue',
                data.air_quality > 850,
                'Bahaya',
                'Bersih'
            );

            updateStatusBox(data.status);
            updateFirstAid(data);
            addHistoryRow(data);

            console.log('Data real-time masuk:', data);
        });
});
</script>
@endif

</body>
</html>