<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Jersey Family Order</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'soccer-green': '#113F67',
                        'soccer-dark': '#EB5B00',
                        'soccer-accent': '#FEA405'
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-futbol text-3xl text-soccer-green"></i>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                        <p class="text-sm text-gray-600">Statistik Pemesanan Baju Bola Keluarga</p>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('pesanan.list') }}" 
                        class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                        <i class="fas fa-list mr-2"></i>Daftar Pesanan
                    </a>
                    <a href="{{ route('pesanan.index') }}" 
                        class="bg-soccer-green text-white px-4 py-2 rounded-lg hover:bg-soccer-dark transition-colors">
                        <i class="fas fa-plus mr-2"></i>Tambah Pesanan
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Pesanan -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pesanan</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_pesanan'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Pendapatan -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-money-bill-wave text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pendapatan</p>
                        <p class="text-2xl font-bold text-gray-900">Rp{{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Baju Terjual -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-tshirt text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Baju Terjual</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_baju_terjual'] }} pcs</p>
                    </div>
                </div>
            </div>

            <!-- Pesanan Pending -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pending</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['pesanan_pending'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Pesanan -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Status Distribution -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Distribusi Status Pesanan</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-yellow-500 rounded-full mr-3"></div>
                            <span class="text-sm text-gray-600">Pending</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $stats['pesanan_pending'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-blue-500 rounded-full mr-3"></div>
                            <span class="text-sm text-gray-600">Confirmed</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $stats['pesanan_confirmed'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-purple-500 rounded-full mr-3"></div>
                            <span class="text-sm text-gray-600">Processing</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $stats['pesanan_processing'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                            <span class="text-sm text-gray-600">Completed</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $stats['pesanan_completed'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Statistik Per Ukuran -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Penjualan Per Ukuran</h3>
                <div class="space-y-3">
                    @foreach($statistikUkuran as $ukuran)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">{{ $ukuran->ukuran_baju }}</span>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-medium text-gray-900">{{ $ukuran->jumlah_terjual }} pcs</span>
                            <span class="text-sm text-green-600">Rp{{ number_format($ukuran->total_pendapatan, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Pendapatan Bulanan -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Pendapatan Bulanan</h3>
                <canvas id="pendapatanChart" width="400" height="200"></canvas>
            </div>

            <!-- Jumlah Pesanan Bulanan -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Jumlah Pesanan Bulanan</h3>
                <canvas id="pesananChart" width="400" height="200"></canvas>
            </div>
        </div>
    </main>

    <script>
        // Data untuk chart
        const statistikBulanan = @json($statistikBulanan);
        
        // Chart Pendapatan
        const pendapatanCtx = document.getElementById('pendapatanChart').getContext('2d');
        new Chart(pendapatanCtx, {
            type: 'line',
            data: {
                labels: statistikBulanan.map(item => item.bulan),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: statistikBulanan.map(item => item.total_pendapatan),
                    borderColor: '#113F67',
                    backgroundColor: 'rgba(17, 63, 103, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Chart Jumlah Pesanan
        const pesananCtx = document.getElementById('pesananChart').getContext('2d');
        new Chart(pesananCtx, {
            type: 'bar',
            data: {
                labels: statistikBulanan.map(item => item.bulan),
                datasets: [{
                    label: 'Jumlah Pesanan',
                    data: statistikBulanan.map(item => item.jumlah_pesanan),
                    backgroundColor: '#EB5B00',
                    borderColor: '#EB5B00',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
