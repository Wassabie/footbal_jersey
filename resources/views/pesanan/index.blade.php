<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Baju Bola Keluarga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'soccer-green': '#113F67',
                        'soccer-dark': '#EB5B00',
                        'soccer-accent': '#FEA405',
                        'warm-gray': '#f5f5f4'
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gradient-to-br from-soccer-green/10 to-blue-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex items-center justify-center space-x-3">
                <i class="fas fa-futbol text-3xl text-soccer-green animate-spin"></i>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Jersey Family Order</h1>
                    <p class="text-sm text-gray-600">Pesan Baju Bola untuk Seluruh Keluarga</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            
            <!-- Progress Steps -->
            <div class="bg-gradient-to-r from-soccer-green to-soccer-dark p-6">
                <div class="flex justify-between items-center text-white">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-white text-soccer-green rounded-full flex items-center justify-center font-bold">1</div>
                        <span class="font-medium">Data Pemesan</span>
                    </div>
                    <div class="flex items-center space-x-2 opacity-70">
                        <div class="w-8 h-8 border-2 border-white rounded-full flex items-center justify-center font-bold">2</div>
                        <span class="font-medium">Data Keluarga</span>
                    </div>
                    <div class="flex items-center space-x-2 opacity-70">
                        <div class="w-8 h-8 border-2 border-white rounded-full flex items-center justify-center font-bold">3</div>
                        <span class="font-medium">Konfirmasi</span>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-8">
                <form id="pesananForm" action="{{ route('pesanan.store') }}" method="POST">
                    @csrf
                    
                    <!-- Step 1: Data Pemesan Utama -->
                    <div id="step1" class="step-content">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-user-tie mr-3 text-soccer-green"></i>
                                Data Pemesan Utama
                            </h2>
                            <p class="text-gray-600">Isi data Anda sebagai pemesan utama</p>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700 flex items-center">
                                    <i class="fas fa-user mr-2 text-soccer-green"></i>
                                    Nama Pemesan *
                                </label>
                                <input type="text" name="nama_pemesan" id="namaPemesan" placeholder="Masukkan nama lengkap"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-soccer-green focus:outline-none transition-colors" required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700 flex items-center">
                                    <i class="fab fa-whatsapp mr-2 text-green-500"></i>
                                    Nomor WhatsApp *
                                </label>
                                <input type="tel" name="nomor_whatsapp" id="nomorWhatsapp" placeholder="08123456789"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-soccer-green focus:outline-none transition-colors" required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700 flex items-center">
                                    <i class="fas fa-hashtag mr-2 text-soccer-green"></i>
                                    Nomor Punggung *
                                </label>
                                <input type="number" name="nomor_punggung" id="nomorPunggung" min="1" max="999" placeholder="10"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-soccer-green focus:outline-none transition-colors" required>
                                <p class="text-xs text-gray-500">Nomor ini akan digunakan untuk semua anggota keluarga</p>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700 flex items-center">
                                    <i class="fas fa-users mr-2 text-soccer-green"></i>
                                    Jumlah Anggota Keluarga *
                                </label>
                                <select name="jumlah_anggota" id="jumlahAnggota"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-soccer-green focus:outline-none transition-colors" required>
                                    <option value="">Pilih jumlah anggota</option>
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                    <option value="3">3 Orang</option>
                                    <option value="4">4 Orang</option>
                                    <option value="5">5 Orang</option>
                                    <option value="6">6+ Orang</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="button" onclick="nextStep()" 
                                class="bg-gradient-to-r from-soccer-green to-soccer-dark text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                                Lanjut ke Data Keluarga
                                <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Data Anggota Keluarga -->
                    <div id="step2" class="step-content hidden">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-users mr-3 text-soccer-green"></i>
                                Data Anggota Keluarga
                            </h2>
                            <p class="text-gray-600">Isi data setiap anggota keluarga untuk pemesanan baju</p>
                        </div>

                        <div id="anggotaContainer" class="space-y-6">
                            <!-- Template Anggota Keluarga akan diisi dengan JavaScript -->
                        </div>

                        <div class="flex justify-between mt-8">
                            <button type="button" onclick="prevStep()" 
                                class="bg-gray-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-gray-600 transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali
                            </button>
                            <button type="button" onclick="nextStep()" 
                                class="bg-gradient-to-r from-soccer-green to-soccer-dark text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                                Lihat Ringkasan
                                <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Ringkasan & Konfirmasi -->
                    <div id="step3" class="step-content hidden">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center">
                                <i class="fas fa-receipt mr-3 text-soccer-green"></i>
                                Ringkasan Pesanan
                            </h2>
                            <p class="text-gray-600">Periksa kembali detail pesanan Anda sebelum konfirmasi</p>
                        </div>

                        <!-- Summary Cards -->
                        <div class="grid lg:grid-cols-2 gap-6 mb-8">
                            <!-- Data Pemesan -->
                            <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-xl border border-blue-200">
                                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-user-check mr-2 text-blue-600"></i>
                                    Data Pemesan
                                </h3>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Nama:</span>
                                        <span id="summaryNama" class="font-medium">-</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">WhatsApp:</span>
                                        <span id="summaryWhatsapp" class="font-medium">-</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Nomor Punggung:</span>
                                        <span id="summaryNomorPunggung" class="font-medium">-</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Pesanan -->
                            <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-xl border border-green-200">
                                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-calculator mr-2 text-green-600"></i>
                                    Total Pesanan
                                </h3>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Jumlah Baju:</span>
                                        <span id="summaryJumlahBaju" class="font-medium">0 pcs</span>
                                    </div>
                                    <!-- Total Harga disembunyikan sesuai permintaan -->
                                    <!--
                                    <div class="flex justify-between border-t pt-2">
                                        <span class="text-gray-600">Total Harga:</span>
                                        <span id="summaryTotalHarga" class="text-xl font-bold text-green-600">Rp0</span>
                                    </div>
                                    -->
                                </div>
                            </div>
                        </div>

                        <!-- Detail Anggota -->
                        <div class="bg-white border-2 border-gray-100 rounded-xl overflow-hidden mb-8">
                            <div class="bg-gray-50 px-6 py-4 border-b">
                                <h3 class="text-lg font-bold text-gray-800 flex items-center">
                                    <i class="fas fa-list mr-2 text-soccer-green"></i>
                                    Detail Anggota Keluarga
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="border-b">
                                                <th class="text-left py-2">No</th>
                                                <th class="text-left py-2">Nama</th>
                                                <th class="text-left py-2">Umur</th>
                                                <th class="text-left py-2">Gender</th>
                                                <th class="text-left py-2">Ukuran</th>
                                                <th class="text-left py-2">No. Punggung</th>
                                                <!-- <th class="text-right py-2">Harga</th> -->
                                            </tr>
                                        </thead>
                                        <tbody id="summaryTableBody">
                                            <!-- Data akan diisi dengan JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Konfirmasi -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-6">
                            <label class="flex items-start space-x-3 cursor-pointer">
                                <input type="checkbox" id="confirmCheckbox" 
                                    class="mt-1 h-5 w-5 text-soccer-green border-2 border-gray-300 rounded focus:ring-soccer-green">
                                <div>
                                    <span class="text-gray-800 font-medium">Ya, data sudah benar dan saya konfirmasi pesanan ini</span>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Dengan mencentang kotak ini, saya menyatakan bahwa semua data yang diisi sudah benar dan siap untuk diproses.
                                    </p>
                                </div>
                            </label>
                        </div>

                        <div class="flex justify-between">
                            <button type="button" onclick="prevStep()" 
                                class="bg-gray-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-gray-600 transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali
                            </button>
                            <button type="submit" id="submitBtn" disabled
                                class="bg-gradient-to-r from-green-600 to-green-700 text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transform hover:-translate-y-0.5 transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                                <i class="fas fa-paper-plane mr-2"></i>
                                Submit Pesanan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- List Pemesan Section -->
        <div class="mt-12 bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-soccer-green to-soccer-dark p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-white flex items-center">
                            <i class="fas fa-list mr-3"></i>
                            Data Pemesanan
                        </h2>
                        <p class="text-white/80 mt-1">Daftar pemesan baju bola keluarga</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Search Box -->
                        <div class="relative">
                            <input type="text" id="searchPemesan" placeholder="Cari pemesan..." 
                                class="w-64 px-4 py-2 pl-10 rounded-lg border-0 focus:ring-2 focus:ring-white/50 focus:outline-none">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        <!-- Refresh Button -->
                        <button onclick="loadPemesanList()" 
                            class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <!-- Loading State -->
                <div id="pemesanLoading" class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-3xl text-soccer-green mb-4"></i>
                    <p class="text-gray-600">Memuat data pemesan...</p>
                </div>

                <!-- Error State -->
                <div id="pemesanError" class="text-center py-8 hidden">
                    <i class="fas fa-exclamation-triangle text-3xl text-red-500 mb-4"></i>
                    <p class="text-gray-600">Gagal memuat data pemesan</p>
                    <button onclick="loadPemesanList()" 
                        class="mt-4 bg-soccer-green text-white px-4 py-2 rounded-lg hover:bg-soccer-dark transition-colors">
                        Coba Lagi
                    </button>
                </div>

                <!-- Empty State -->
                <div id="pemesanEmpty" class="text-center py-8 hidden">
                    <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600 text-lg">Belum ada pemesan</p>
                    <p class="text-gray-500 text-sm">Pesanan akan muncul di sini setelah ada yang memesan</p>
                </div>

                <!-- Pemesan List -->
                <div id="pemesanList" class="hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemesan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">WhatsApp</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Punggung</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    <!-- <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Harga</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th> -->
                                </tr>
                            </thead>
                            <tbody id="pemesanTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Data akan diisi dengan JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div id="pemesanPagination" class="mt-6 flex items-center justify-between">
                        <!-- Pagination akan diisi dengan JavaScript -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Modal -->
        <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-2xl p-8 max-w-md mx-4 text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-3xl text-green-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Pesanan Berhasil!</h3>
                <p class="text-gray-600 mb-6">Terima kasih! Pesanan Anda telah berhasil dikirim dan akan segera diproses.</p>
                <button onclick="resetForm()" 
                    class="bg-gradient-to-r from-soccer-green to-soccer-dark text-white px-6 py-3 rounded-xl font-semibold w-full">
                    Pesan Lagi
                </button>
            </div>
        </div>

        <!-- Detail Pemesan Modal -->
        <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-2xl p-8 max-w-4xl mx-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-users mr-3 text-soccer-green"></i>
                        Detail Pesanan
                    </h3>
                    <button onclick="closeDetailModal()" 
                        class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Data Pemesan -->
                <div class="bg-gradient-to-r from-blue-50 to-white p-6 rounded-xl border border-blue-200 mb-6">
                    <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user-tie mr-2 text-blue-600"></i>
                        Data Pemesan
                    </h4>
                    <div class="grid md:grid-cols-2 gap-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama:</span>
                            <span id="detailNama" class="font-medium">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">WhatsApp:</span>
                            <span id="detailWhatsapp" class="font-medium">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nomor Punggung:</span>
                            <span id="detailNomorPunggung" class="font-medium">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jumlah Baju:</span>
                            <span id="detailJumlahBaju" class="font-medium">-</span>
                        </div>
                    </div>
                </div>

                <!-- Detail Anggota Keluarga -->
                <div class="bg-white border-2 border-gray-100 rounded-xl overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b">
                        <h4 class="text-lg font-bold text-gray-800 flex items-center">
                            <i class="fas fa-list mr-2 text-soccer-green"></i>
                            Detail Anggota Keluarga
                        </h4>
                    </div>
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b">
                                        <th class="text-left py-2">No</th>
                                        <th class="text-left py-2">Nama</th>
                                        <th class="text-left py-2">Umur</th>
                                        <th class="text-left py-2">Gender</th>
                                        <th class="text-left py-2">Ukuran</th>
                                        <th class="text-left py-2">No. Punggung</th>
                                    </tr>
                                </thead>
                                <tbody id="detailTableBody">
                                    <!-- Data akan diisi dengan JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button onclick="closeDetailModal()" 
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-400">© 2024 Jersey Family Order. All rights reserved.</p>
        </div>
    </footer>

    <script>
        let currentStep = 1;
        let totalSteps = 3;
        
        // Data yang akan dikumpulkan
        let orderData = {
            pemesan: {},
            anggota: [],
            total: {
                jumlah: 0,
                harga: 0
            }
        };

        // CSRF Token untuk AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Update progress indicator
        function updateProgress() {
            for (let i = 1; i <= totalSteps; i++) {
                const stepEl = document.querySelector(`.step-content:nth-of-type(${i})`);
                if (i === currentStep) {
                    stepEl.classList.remove('hidden');
                } else {
                    stepEl.classList.add('hidden');
                }
            }
        }

        // Next step
        function nextStep() {
            if (validateCurrentStep()) {
                if (currentStep === 1) {
                    generateFamilyForms();
                } else if (currentStep === 2) {
                    generateSummary();
                }
                currentStep++;
                updateProgress();
                scrollToTop();
            }
        }

        // Previous step
        function prevStep() {
            currentStep--;
            updateProgress();
            scrollToTop();
        }

        // Validate current step
        function validateCurrentStep() {
            if (currentStep === 1) {
                const nama = document.getElementById('namaPemesan').value.trim();
                const whatsapp = document.getElementById('nomorWhatsapp').value.trim();
                const punggung = document.getElementById('nomorPunggung').value.trim();
                const jumlah = document.getElementById('jumlahAnggota').value;
                
                // Clear previous error messages
                clearValidationErrors();
                
                let isValid = true;
                let errorMessages = [];
                
                // Validate nama pemesan
                if (!nama) {
                    showFieldError('namaPemesan', 'Nama pemesan harus diisi');
                    isValid = false;
                } else if (nama.length > 100) {
                    showFieldError('namaPemesan', 'Nama pemesan maksimal 100 karakter');
                    isValid = false;
                }
                
                // Validate nomor WhatsApp
                if (!whatsapp) {
                    showFieldError('nomorWhatsapp', 'Nomor WhatsApp harus diisi');
                    isValid = false;
                } else if (!isValidIndonesianPhone(whatsapp)) {
                    showFieldError('nomorWhatsapp', 'Format nomor WhatsApp tidak valid. Gunakan format: 08123456789 atau +628123456789');
                    isValid = false;
                }
                
                // Validate nomor punggung
                if (!punggung) {
                    showFieldError('nomorPunggung', 'Nomor punggung harus diisi');
                    isValid = false;
                } else if (!isValidJerseyNumber(punggung)) {
                    showFieldError('nomorPunggung', 'Nomor punggung harus berupa angka antara 1-999');
                    isValid = false;
                }
                
                // Validate jumlah anggota
                if (!jumlah) {
                    showFieldError('jumlahAnggota', 'Jumlah anggota keluarga harus dipilih');
                    isValid = false;
                }
                
                // Check for any existing validation errors
                const hasErrors = document.querySelectorAll('.field-error').length > 0;
                if (hasErrors) {
                    isValid = false;
                }
                
                if (!isValid) {
                    alert('Mohon perbaiki data yang salah sebelum melanjutkan');
                    return false;
                }
                
                orderData.pemesan = { nama, whatsapp, punggung, jumlah };
                return true;
            }
            return true;
        }
        
        // Validate Indonesian phone number format
        function isValidIndonesianPhone(phone) {
            const cleanPhone = phone.replace(/[^0-9]/g, '');
            return /^(08|62)[0-9]{8,13}$/.test(cleanPhone);
        }
        
        // Validate jersey number
        function isValidJerseyNumber(number) {
            const num = parseInt(number);
            return !isNaN(num) && num >= 1 && num <= 999;
        }
        
        // Show field error
        function showFieldError(fieldId, message) {
            const field = document.getElementById(fieldId);
            const errorDiv = document.createElement('div');
            errorDiv.className = 'text-red-500 text-xs mt-1 field-error';
            errorDiv.textContent = message;
            field.parentNode.appendChild(errorDiv);
            field.classList.add('border-red-500');
        }
        
        // Clear validation errors
        function clearValidationErrors() {
            const errorElements = document.querySelectorAll('.field-error');
            errorElements.forEach(el => el.remove());
            
            const errorFields = document.querySelectorAll('.border-red-500');
            errorFields.forEach(field => field.classList.remove('border-red-500'));
        }

        // Generate family member forms
        function generateFamilyForms() {
            const container = document.getElementById('anggotaContainer');
            const jumlah = parseInt(orderData.pemesan.jumlah);
            container.innerHTML = '';

            for (let i = 1; i <= jumlah; i++) {
                const isMainOrder = i === 1;
                const cardHtml = `
                    <div class="anggota-card bg-gradient-to-r from-gray-50 to-white p-6 rounded-xl border-2 border-gray-100 hover:border-soccer-green/30 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-800 flex items-center">
                                <span class="w-8 h-8 bg-soccer-green text-white rounded-full flex items-center justify-center text-sm mr-3">${i}</span>
                                Anggota #${i} ${isMainOrder ? '(Pemesan Utama)' : ''}
                            </h3>
                            <div class="flex items-center space-x-2 text-sm text-gray-600">
                                <i class="fas fa-hashtag"></i>
                                <span class="nomor-punggung-display">${orderData.pemesan.punggung}</span>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700">Nama *</label>
                                <input type="text" name="anggota[${i-1}][nama_anggota]" placeholder="Nama anggota" ${isMainOrder ? `value="${orderData.pemesan.nama}" readonly` : ''}
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-soccer-green focus:outline-none ${isMainOrder ? 'bg-gray-100' : ''}" required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700">Umur *</label>
                                <input type="number" name="anggota[${i-1}][umur]" min="1" max="100" placeholder="25"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-soccer-green focus:outline-none" required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700">Jenis Kelamin *</label>
                                <div class="flex space-x-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="anggota[${i-1}][jenis_kelamin]" value="Laki-laki" class="text-soccer-green focus:ring-soccer-green" required>
                                        <span class="ml-2 text-sm">Laki-laki</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="anggota[${i-1}][jenis_kelamin]" value="Perempuan" class="text-soccer-green focus:ring-soccer-green" required>
                                        <span class="ml-2 text-sm">Perempuan</span>
                                    </label>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-700">Ukuran Baju *</label>
                                <select name="anggota[${i-1}][ukuran_baju]" class="ukuran-select w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-soccer-green focus:outline-none" onchange="updatePrice(this)" required>
                                    <option value="">Pilih ukuran</option>
                                    <optgroup label="Ukuran Anak">
                                        <option value="S Anak" data-harga="80000">S Anak</option>
                                        <option value="M Anak" data-harga="80000">M Anak</option>
                                        <option value="L Anak" data-harga="80000">L Anak</option>
                                    </optgroup>
                                    <optgroup label="Ukuran Dewasa">
                                        <option value="Dewasa S" data-harga="100000">Dewasa S</option>
                                        <option value="Dewasa M" data-harga="100000">Dewasa M</option>
                                        <option value="Dewasa L" data-harga="100000">Dewasa L</option>
                                        <option value="Dewasa XL" data-harga="110000">Dewasa XL</option>
                                        <option value="Dewasa XXL" data-harga="110000">Dewasa XXL</option>
                                        <option value="Dewasa XXXL" data-harga="120000">Dewasa XXXL</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>

                        <!-- Harga baju disembunyikan sesuai permintaan -->
                        <!--
                        <div class="mt-4 p-4 bg-green-50 rounded-lg">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium text-gray-700">Harga Baju:</span>
                                <span class="harga-display text-lg font-bold text-soccer-green">Rp0</span>
                            </div>
                        </div>
                        -->
                    </div>
                `;
                container.innerHTML += cardHtml;
            }
        }

        // Update price when size is selected
        function updatePrice(selectElement) {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const harga = selectedOption.getAttribute('data-harga') || 0;
            const card = selectElement.closest('.anggota-card');
            const hargaDisplay = card.querySelector('.harga-display');
            hargaDisplay.textContent = `Rp${parseInt(harga).toLocaleString('id-ID')}`;
        }

        // Generate summary
        function generateSummary() {
            // Collect family member data
            orderData.anggota = [];
            let totalHarga = 0;
            
            const anggotaCards = document.querySelectorAll('.anggota-card');
            anggotaCards.forEach((card, index) => {
                const nama = card.querySelector(`input[name="anggota[${index}][nama_anggota]"]`).value;
                const umur = card.querySelector(`input[name="anggota[${index}][umur]"]`).value;
                const gender = card.querySelector(`input[name="anggota[${index}][jenis_kelamin]"]:checked`)?.value;
                const ukuran = card.querySelector(`select[name="anggota[${index}][ukuran_baju]"]`).value;
                const hargaOption = card.querySelector(`select[name="anggota[${index}][ukuran_baju]"] option:checked`);
                const harga = hargaOption ? parseInt(hargaOption.getAttribute('data-harga')) : 0;
                
                if (nama && umur && gender && ukuran) {
                    orderData.anggota.push({
                        nama, umur, gender, ukuran, harga,
                        nomorPunggung: orderData.pemesan.punggung
                    });
                    totalHarga += harga;
                }
            });
            
            orderData.total.jumlah = orderData.anggota.length;
            orderData.total.harga = totalHarga;
            
            // Update summary display
            document.getElementById('summaryNama').textContent = orderData.pemesan.nama;
            document.getElementById('summaryWhatsapp').textContent = orderData.pemesan.whatsapp;
            document.getElementById('summaryNomorPunggung').textContent = orderData.pemesan.punggung;
            document.getElementById('summaryJumlahBaju').textContent = `${orderData.total.jumlah} pcs`;
            // Total harga disembunyikan sesuai permintaan
            // document.getElementById('summaryTotalHarga').textContent = `Rp${totalHarga.toLocaleString('id-ID')}`;
            
            // Generate table
            const tableBody = document.getElementById('summaryTableBody');
            tableBody.innerHTML = '';
            orderData.anggota.forEach((anggota, index) => {
                const row = `
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3">${index + 1}</td>
                        <td class="py-3 font-medium">${anggota.nama}</td>
                        <td class="py-3">${anggota.umur} thn</td>
                        <td class="py-3">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${anggota.gender === 'Laki-laki' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800'}">
                                <i class="fas ${anggota.gender === 'Laki-laki' ? 'fa-mars' : 'fa-venus'} mr-1"></i>
                                ${anggota.gender}
                            </span>
                        </td>
                        <td class="py-3 font-medium">${anggota.ukuran}</td>
                        <td class="py-3 text-center">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-soccer-green text-white">
                                #${anggota.nomorPunggung}
                            </span>
                        </td>
                        <!-- <td class="py-3 text-right font-bold text-soccer-green">Rp${anggota.harga.toLocaleString('id-ID')}</td> -->
                    </tr>
                `;
                tableBody.innerHTML += row;
            });
        }

        // Enable/disable submit button based on checkbox
        document.getElementById('confirmCheckbox').addEventListener('change', function() {
            document.getElementById('submitBtn').disabled = !this.checked;
        });

        // Handle form submission
        document.getElementById('pesananForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Check if checkbox is checked
            const confirmCheckbox = document.getElementById('confirmCheckbox');
            if (!confirmCheckbox.checked) {
                alert('Mohon centang konfirmasi pesanan terlebih dahulu');
                return;
            }
            
            // Check for any validation errors
            const hasErrors = document.querySelectorAll('.field-error').length > 0;
            if (hasErrors) {
                alert('Mohon perbaiki data yang salah sebelum mengirim pesanan');
                return;
            }
            
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';
            submitBtn.disabled = true;
            
            // Prepare form data
            const formData = new FormData(this);
            
            // Send AJAX request
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success modal
                    document.getElementById('successModal').classList.remove('hidden');
                    // Refresh pemesan list
                    loadPemesanList();
                } else {
                    // Show error message
                    let errorMessage = 'Terjadi kesalahan saat menyimpan pesanan';
                    if (data.message) {
                        errorMessage = data.message;
                    }
                    if (data.errors) {
                        const errorList = Object.values(data.errors).flat().join('\n');
                        errorMessage += '\n\nDetail error:\n' + errorList;
                    }
                    alert(errorMessage);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengirim pesanan');
            })
            .finally(() => {
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });

        // Reset form
        function resetForm() {
            location.reload();
        }

        // Format number input for WhatsApp
        document.getElementById('nomorWhatsapp').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('0')) {
                value = '62' + value.substring(1);
            } else if (!value.startsWith('62')) {
                value = '62' + value;
            }
            e.target.value = value;
            
            // Real-time validation
            validateWhatsAppField();
        });
        
        // Real-time validation for WhatsApp
        function validateWhatsAppField() {
            const field = document.getElementById('nomorWhatsapp');
            const value = field.value.trim();
            
            // Clear previous error
            const existingError = field.parentNode.querySelector('.field-error');
            if (existingError) existingError.remove();
            field.classList.remove('border-red-500', 'border-green-500');
            
            if (value && !isValidIndonesianPhone(value)) {
                showFieldError('nomorWhatsapp', 'Format nomor tidak valid. Gunakan: 08123456789');
            } else if (value && isValidIndonesianPhone(value)) {
                // AJAX validation for WhatsApp
                clearTimeout(window.whatsappValidationTimeout);
                window.whatsappValidationTimeout = setTimeout(() => {
                    validateWhatsAppAJAX(value);
                }, 500);
            }
        }
        
        // Real-time validation for nama pemesan
        document.getElementById('namaPemesan').addEventListener('input', function(e) {
            const field = e.target;
            const value = field.value.trim();
            
            // Clear previous error
            const existingError = field.parentNode.querySelector('.field-error');
            if (existingError) existingError.remove();
            field.classList.remove('border-red-500', 'border-green-500');
            
            if (value && value.length > 100) {
                showFieldError('namaPemesan', 'Nama maksimal 100 karakter');
            } else if (value && value.length >= 3) {
                // Debounce AJAX validation
                clearTimeout(window.namaValidationTimeout);
                window.namaValidationTimeout = setTimeout(() => {
                    validateCustomerNameAJAX(value);
                }, 500);
            }
        });
        
        // Real-time validation for nomor punggung
        document.getElementById('nomorPunggung').addEventListener('input', function(e) {
            const field = e.target;
            const value = field.value.trim();
            
            // Clear previous error
            const existingError = field.parentNode.querySelector('.field-error');
            if (existingError) existingError.remove();
            field.classList.remove('border-red-500', 'border-green-500');
            
            if (value && !isValidJerseyNumber(value)) {
                showFieldError('nomorPunggung', 'Nomor punggung harus 1-999');
            } else if (value && isValidJerseyNumber(value)) {
                // AJAX validation for jersey number
                clearTimeout(window.jerseyValidationTimeout);
                window.jerseyValidationTimeout = setTimeout(() => {
                    validateJerseyNumberAJAX(value);
                }, 500);
            }
        });

        // AJAX validation functions
        function validateCustomerNameAJAX(name) {
            fetch('/api/validate-customer-name', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ nama_pemesan: name })
            })
            .then(response => response.json())
            .then(data => {
                const field = document.getElementById('namaPemesan');
                const existingError = field.parentNode.querySelector('.field-error');
                if (existingError) existingError.remove();
                field.classList.remove('border-red-500', 'border-green-500');
                
                if (!data.valid) {
                    showFieldError('namaPemesan', data.message);
                } else {
                    field.classList.add('border-green-500');
                }
            })
            .catch(error => {
                console.error('Validation error:', error);
            });
        }
        
        function validateWhatsAppAJAX(phone) {
            fetch('/api/validate-whatsapp', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ nomor_whatsapp: phone })
            })
            .then(response => response.json())
            .then(data => {
                const field = document.getElementById('nomorWhatsapp');
                const existingError = field.parentNode.querySelector('.field-error');
                if (existingError) existingError.remove();
                field.classList.remove('border-red-500', 'border-green-500');
                
                if (!data.valid) {
                    showFieldError('nomorWhatsapp', data.message);
                } else {
                    field.classList.add('border-green-500');
                }
            })
            .catch(error => {
                console.error('Validation error:', error);
            });
        }
        
        function validateJerseyNumberAJAX(number) {
            fetch('/api/validate-jersey-number', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ nomor_punggung: number })
            })
            .then(response => response.json())
            .then(data => {
                const field = document.getElementById('nomorPunggung');
                const existingError = field.parentNode.querySelector('.field-error');
                if (existingError) existingError.remove();
                field.classList.remove('border-red-500', 'border-green-500');
                
                if (!data.valid) {
                    showFieldError('nomorPunggung', data.message);
                } else {
                    field.classList.add('border-green-500');
                }
            })
            .catch(error => {
                console.error('Validation error:', error);
            });
        }

        // Scroll to top function
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Pemesan List Management
        let currentPage = 1;
        let currentSearch = '';
        let pemesanData = null;

        // Load pemesan list
        function loadPemesanList(page = 1, search = '') {
            currentPage = page;
            currentSearch = search;
            
            // Show loading state
            showPemesanState('loading');
            
            const url = new URL('/api/pemesan-list', window.location.origin);
            url.searchParams.append('page', page);
            url.searchParams.append('per_page', 10);
            if (search) {
                url.searchParams.append('search', search);
            }
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        pemesanData = data.data;
                        displayPemesanList(data.data);
                        showPemesanState('list');
                    } else {
                        showPemesanState('error');
                    }
                })
                .catch(error => {
                    console.error('Error loading pemesan list:', error);
                    showPemesanState('error');
                });
        }

        // Show different states
        function showPemesanState(state) {
            const states = ['loading', 'error', 'empty', 'list'];
            states.forEach(s => {
                const element = document.getElementById(`pemesan${s.charAt(0).toUpperCase() + s.slice(1)}`);
                if (element) {
                    element.classList.toggle('hidden', s !== state);
                }
            });
        }

        // Display pemesan list
        function displayPemesanList(data) {
            const tbody = document.getElementById('pemesanTableBody');
            tbody.innerHTML = '';
            
            if (data.data.length === 0) {
                showPemesanState('empty');
                return;
            }
            
            data.data.forEach(pemesan => {
                const row = createPemesanRow(pemesan);
                tbody.innerHTML += row;
            });
            
            // Update pagination
            updatePagination(data);
        }

        // Create pemesan row
        function createPemesanRow(pemesan) {
            const statusColors = {
                'pending': 'bg-yellow-100 text-yellow-800',
                'confirmed': 'bg-blue-100 text-blue-800',
                'processing': 'bg-purple-100 text-purple-800',
                'completed': 'bg-green-100 text-green-800',
                'cancelled': 'bg-red-100 text-red-800'
            };
            
            const statusLabels = {
                'pending': 'Pending',
                'confirmed': 'Confirmed',
                'processing': 'Processing',
                'completed': 'Completed',
                'cancelled': 'Cancelled'
            };
            
            const tanggal = new Date(pemesan.tanggal_pesan).toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        #${pemesan.id_pesanan}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">${pemesan.nama_pemesan}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${pemesan.nomor_whatsapp}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-soccer-green text-white">
                            #${pemesan.nomor_punggung}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${pemesan.total_pesanan} pcs
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="showDetailPemesan(${pemesan.id_pesanan})" 
                            class="bg-soccer-green hover:bg-soccer-dark text-white px-3 py-1 rounded-md text-xs transition-colors">
                            <i class="fas fa-eye mr-1"></i>
                            Lihat Detail
                        </button>
                    </td>
                    <!-- Harga, Status, dan Tanggal disembunyikan sesuai permintaan -->
                    <!--
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">
                        Rp${parseInt(pemesan.total_harga).toLocaleString('id-ID')}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusColors[pemesan.status_pesanan]}">
                            ${statusLabels[pemesan.status_pesanan]}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${tanggal}
                    </td>
                    -->
                </tr>
            `;
        }

        // Update pagination
        function updatePagination(data) {
            const paginationDiv = document.getElementById('pemesanPagination');
            const currentPage = data.current_page;
            const lastPage = data.last_page;
            const total = data.total;
            
            let paginationHtml = `
                <div class="flex items-center text-sm text-gray-700">
                    Menampilkan ${data.from || 0} sampai ${data.to || 0} dari ${total} pemesan
                </div>
                <div class="flex items-center space-x-2">
            `;
            
            // Previous button
            if (currentPage > 1) {
                paginationHtml += `
                    <button onclick="loadPemesanList(${currentPage - 1}, '${currentSearch}')" 
                        class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                `;
            }
            
            // Page numbers
            const startPage = Math.max(1, currentPage - 2);
            const endPage = Math.min(lastPage, currentPage + 2);
            
            for (let i = startPage; i <= endPage; i++) {
                const isActive = i === currentPage;
                paginationHtml += `
                    <button onclick="loadPemesanList(${i}, '${currentSearch}')" 
                        class="px-3 py-1 rounded transition-colors ${isActive ? 'bg-soccer-green text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'}">
                        ${i}
                    </button>
                `;
            }
            
            // Next button
            if (currentPage < lastPage) {
                paginationHtml += `
                    <button onclick="loadPemesanList(${currentPage + 1}, '${currentSearch}')" 
                        class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                `;
            }
            
            paginationHtml += '</div>';
            paginationDiv.innerHTML = paginationHtml;
        }

        // Search functionality
        document.getElementById('searchPemesan').addEventListener('input', function(e) {
            const searchTerm = e.target.value.trim();
            clearTimeout(window.searchTimeout);
            window.searchTimeout = setTimeout(() => {
                loadPemesanList(1, searchTerm);
            }, 500);
        });

        // Initialize
        updateProgress();
        
        // Load pemesan list on page load
        loadPemesanList();

        // Show detail pemesan modal
        function showDetailPemesan(idPesanan) {
            console.log('Loading detail for ID:', idPesanan);
            
            // Show loading state
            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden');
            
            // Show loading in modal
            document.getElementById('detailNama').textContent = 'Loading...';
            document.getElementById('detailWhatsapp').textContent = 'Loading...';
            document.getElementById('detailNomorPunggung').textContent = 'Loading...';
            document.getElementById('detailJumlahBaju').textContent = 'Loading...';
            
            const tableBody = document.getElementById('detailTableBody');
            tableBody.innerHTML = '<tr><td colspan="6" class="py-8 text-center text-gray-500">Loading...</td></tr>';
            
            // Fetch detail data from server
            fetch(`/pesanan/${idPesanan}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    const pemesan = data.data;
                    
                    // Update modal content
                    document.getElementById('detailNama').textContent = pemesan.nama_pemesan;
                    document.getElementById('detailWhatsapp').textContent = pemesan.nomor_whatsapp;
                    document.getElementById('detailNomorPunggung').textContent = `#${pemesan.nomor_punggung}`;
                    document.getElementById('detailJumlahBaju').textContent = `${pemesan.total_pesanan} pcs`;
                    
                    // Update detail anggota table
                    tableBody.innerHTML = '';
                    
                    if (pemesan.detail_anggota && pemesan.detail_anggota.length > 0) {
                        pemesan.detail_anggota.forEach((anggota, index) => {
                            const row = `
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3">${index + 1}</td>
                                    <td class="py-3 font-medium">${anggota.nama_anggota}</td>
                                    <td class="py-3">${anggota.umur} thn</td>
                                    <td class="py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${anggota.jenis_kelamin === 'Laki-laki' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800'}">
                                            <i class="fas ${anggota.jenis_kelamin === 'Laki-laki' ? 'fa-mars' : 'fa-venus'} mr-1"></i>
                                            ${anggota.jenis_kelamin}
                                        </span>
                                    </td>
                                    <td class="py-3 font-medium">${anggota.ukuran_baju}</td>
                                    <td class="py-3 text-center">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-soccer-green text-white">
                                            #${pemesan.nomor_punggung}
                                        </span>
                                    </td>
                                </tr>
                            `;
                            tableBody.innerHTML += row;
                        });
                    } else {
                        tableBody.innerHTML = '<tr><td colspan="6" class="py-8 text-center text-gray-500">Tidak ada data anggota keluarga</td></tr>';
                    }
                } else {
                    console.error('Server returned error:', data);
                    alert('Gagal memuat detail pesanan: ' + (data.message || 'Unknown error'));
                    modal.classList.add('hidden');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                alert('Terjadi kesalahan saat memuat detail pesanan: ' + error.message);
                modal.classList.add('hidden');
            });
        }
        
        // Close detail modal
        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Add floating animation to soccer ball
        setInterval(() => {
            const ball = document.querySelector('.fa-futbol');
            ball.style.transform = 'rotate(360deg) scale(1.1)';
            setTimeout(() => {
                ball.style.transform = 'rotate(0deg) scale(1)';
            }, 500);
        }, 3000);
    </script>
</body>
</html>
