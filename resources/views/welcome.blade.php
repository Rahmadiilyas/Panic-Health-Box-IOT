<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring Pasien</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta http-equiv="refresh" content="30">
</head>
<body class="bg-slate-50 font-sans text-slate-800">

    <div class="min-h-screen flex flex-col">
        <nav class="bg-indigo-600 text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-heartbeat text-2xl animate-pulse"></i>
                        <span class="font-bold text-xl tracking-wider">HealthMonitor IoT</span>
                    </div>
                    <div>
                        <span class="text-sm bg-indigo-500 px-3 py-1 rounded-full"><i class="fa-regular fa-clock mr-1"></i> Auto-refresh: Aktif</span>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
            
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">Dashboard Utama</h1>
                    <p class="text-slate-500 mt-1">Pemantauan tanda vital secara real-time.</p>
                </div>
                @if($latest)
                <div class="text-right">
                    <p class="text-sm text-slate-500">Update Terakhir</p>
                    <p class="font-semibold text-slate-700">{{ $latest->created_at->format('d M Y - H:i:s') }}</p>
                </div>
                @endif
            </div>

            @if($latest)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center items-center relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-heart text-6xl text-red-500"></i>
                    </div>
                    <p class="text-slate-500 text-sm font-medium uppercase tracking-wider mb-2">Heart Rate</p>
                    <div class="flex items-baseline gap-2">
                        <h2 class="text-5xl font-extrabold {{ $latest->heart_rate > 100 ? 'text-red-600' : 'text-slate-800' }}">{{ $latest->heart_rate }}</h2>
                        <span class="text-slate-400 font-medium">BPM</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center items-center relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-lungs text-6xl text-blue-500"></i>
                    </div>
                    <p class="text-slate-500 text-sm font-medium uppercase tracking-wider mb-2">SpO2 (Oksigen)</p>
                    <div class="flex items-baseline gap-2">
                        <h2 class="text-5xl font-extrabold {{ $latest->spo2 < 95 ? 'text-red-600' : 'text-slate-800' }}">{{ $latest->spo2 }}</h2>
                        <span class="text-slate-400 font-medium">%</span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-center items-center relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-temperature-half text-6xl text-orange-500"></i>
                    </div>
                    <p class="text-slate-500 text-sm font-medium uppercase tracking-wider mb-2">Suhu Tubuh</p>
                    <div class="flex items-baseline gap-2">
                        <h2 class="text-5xl font-extrabold {{ $latest->temperature > 37.5 ? 'text-red-600' : 'text-slate-800' }}">{{ $latest->temperature }}</h2>
                        <span class="text-slate-400 font-medium">°C</span>
                    </div>
                </div>

                <div class="rounded-2xl shadow-sm p-6 flex flex-col justify-center items-center relative overflow-hidden group 
                    {{ $latest->status == 'warning' ? 'bg-red-500 text-white' : 'bg-emerald-500 text-white' }}">
                    <div class="absolute top-0 right-0 p-4 opacity-20 group-hover:scale-110 transition-transform">
                        <i class="fa-solid {{ $latest->status == 'warning' ? 'fa-triangle-exclamation' : 'fa-check-circle' }} text-6xl"></i>
                    </div>
                    <p class="text-white/80 text-sm font-medium uppercase tracking-wider mb-2">Status Saat Ini</p>
                    <h2 class="text-3xl font-extrabold capitalize">{{ $latest->status }}</h2>
                    @if($latest->status == 'warning')
                        <p class="mt-2 text-sm text-red-100 font-medium text-center"><i class="fa-solid fa-bell mr-1"></i> Kondisi Tidak Normal!</p>
                    @endif
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 mb-4"><i class="fa-solid fa-chart-line text-indigo-500 mr-2"></i> Grafik 10 Pembacaan Terakhir</h3>
                    <div class="relative h-72 w-full">
                        <canvas id="healthChart"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
                    <h3 class="text-lg font-bold text-slate-800 mb-4"><i class="fa-solid fa-list-ul text-indigo-500 mr-2"></i> Riwayat Terkini</h3>
                    <div class="overflow-y-auto flex-grow">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-xs uppercase text-slate-400 border-b border-slate-100">
                                    <th class="pb-3 font-semibold">Waktu</th>
                                    <th class="pb-3 font-semibold text-center">HR</th>
                                    <th class="pb-3 font-semibold text-center">SpO2</th>
                                    <th class="pb-3 font-semibold text-center">Suhu</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                @foreach($data as $row)
                                <tr class="border-b border-slate-50 last:border-0 hover:bg-slate-50 transition-colors">
                                    <td class="py-3 text-slate-600">{{ $row->created_at->format('H:i:s') }}</td>
                                    <td class="py-3 text-center font-medium {{ $row->heart_rate > 100 ? 'text-red-500' : 'text-slate-800' }}">{{ $row->heart_rate }}</td>
                                    <td class="py-3 text-center font-medium {{ $row->spo2 < 95 ? 'text-red-500' : 'text-slate-800' }}">{{ $row->spo2 }}</td>
                                    <td class="py-3 text-center font-medium {{ $row->temperature > 37.5 ? 'text-red-500' : 'text-slate-800' }}">{{ $row->temperature }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @else
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 flex flex-col items-center justify-center text-center">
                <i class="fa-solid fa-box-open text-6xl text-slate-300 mb-4"></i>
                <h2 class="text-2xl font-bold text-slate-700">Belum Ada Data</h2>
                <p class="text-slate-500 mt-2">Menunggu perangkat mengirimkan data ke server...</p>
            </div>
            @endif

        </main>
    </div>

    @if($latest)
    <script>
        // Siapkan data dari backend (Perlu di-reverse agar dari kiri (lama) ke kanan (baru))
        const rawData = @json($data);
        const chartData = rawData.reverse();

        const labels = chartData.map(item => {
            const date = new Date(item.created_at);
            return date.getHours().toString().padStart(2, '0') + ':' + 
                   date.getMinutes().toString().padStart(2, '0') + ':' + 
                   date.getSeconds().toString().padStart(2, '0');
        });

        const hrData = chartData.map(item => item.heart_rate);
        const spo2Data = chartData.map(item => item.spo2);

        const ctx = document.getElementById('healthChart').getContext('2d');
        const healthChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Heart Rate (BPM)',
                        data: hrData,
                        borderColor: 'rgb(239, 68, 68)', // Red-500
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        yAxisID: 'y'
                    },
                    {
                        label: 'SpO2 (%)',
                        data: spo2Data,
                        borderColor: 'rgb(59, 130, 246)', // Blue-500
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    x: {
                        grid: { display: false }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: { display: true, text: 'Heart Rate' },
                        suggestedMin: 50,
                        suggestedMax: 150
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: { display: true, text: 'SpO2 %' },
                        suggestedMin: 80,
                        suggestedMax: 100,
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });
    </script>
    @endif
</body>
</html>