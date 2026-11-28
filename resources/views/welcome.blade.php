<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Aplikasi Pengelolaan Data') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold shadow-sm">
                    PD
                </div>
                <div>
                    <h1 class="font-bold text-slate-900 text-sm sm:text-base leading-tight">
                        {{ config('app.name', 'Sistem Pengelolaan Data') }}
                    </h1>
                    <p class="text-xs text-slate-500">Laravel {{ Illuminate\Foundation\Application::VERSION }} • Cloud Hosting</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Server Online (HTTPS)
                </span>
                <div class="text-right">
                    <p class="text-xs font-semibold text-slate-700">Bagas Rizvito</p>
                    <p class="text-[11px] text-slate-400">Administrator</p>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 flex-1">

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Dashboard Pengelolaan Data</h2>
                <p class="text-sm text-slate-500 mt-0.5">Kelola, cari, dan perbarui data aplikasi secara terpusat.</p>
            </div>
            <button onclick="openModal()" class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm transition cursor-pointer">
                <span>+ Tambah Data Baru</span>
            </button>
        </div>

        <!-- Statistik Ringkas -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Total Data Tercatat</p>
                <p id="statTotal" class="text-2xl font-bold text-slate-900 mt-1">0</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Status Aktif</p>
                <p id="statAktif" class="text-2xl font-bold text-emerald-600 mt-1">0</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Dalam Proses</p>
                <p id="statProses" class="text-2xl font-bold text-amber-600 mt-1">0</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Environment</p>
                <p class="text-lg font-bold text-indigo-600 mt-1.5 uppercase">{{ app()->environment() }}</p>
            </div>
        </div>

        <!-- Card Tabel Data -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <!-- Filter & Pencarian -->
            <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row gap-3 justify-between">
                <input type="text" id="searchInput" onkeyup="renderTable()" placeholder="Cari kode, nama data, atau kategori..."
                    class="w-full sm:w-80 px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <select id="filterStatus" onchange="renderTable()"
                    class="w-full sm:w-44 px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Proses">Proses</option>
                </select>
            </div>

            <!-- Tabel Responsif -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600 uppercase">
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama Data / Entitas</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Tanggal Input</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody" class="divide-y divide-slate-200 text-sm">
                        <!-- Diisi otomatis oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 mt-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-2">
            <p>&copy; {{ date('Y') }} Aplikasi Pengelolaan Data — Praktikum Pemrograman Web</p>
            <p>PHP v{{ PHP_VERSION }} • Deployed on Vercel</p>
        </div>
    </footer>

    <!-- Modal Form Tambah / Edit -->
    <div id="dataModal" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
            <h3 id="modalTitle" class="text-lg font-bold text-slate-900 mb-4">Tambah Data Baru</h3>
            <form id="dataForm" onsubmit="saveData(event)" class="space-y-4">
                <input type="hidden" id="editIndex">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Data</label>
                    <input type="text" id="kode" required placeholder="Contoh: DT-005"
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Data / Entitas</label>
                    <input type="text" id="nama" required placeholder="Masukkan nama data..."
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                    <select id="kategori" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="Akademik">Akademik</option>
                        <option value="Administrasi">Administrasi</option>
                        <option value="Inventaris">Inventaris</option>
                        <option value="Keuangan">Keuangan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                    <select id="status" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="Aktif">Aktif</option>
                        <option value="Proses">Proses</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg cursor-pointer">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const defaultData = [
            { kode: 'DT-001', nama: 'Data Mahasiswa Praktikum Web', kategori: 'Akademik', status: 'Aktif', tanggal: '2026-11-25' },
            { kode: 'DT-002', nama: 'Arsip Laporan Modul 6 - 11', kategori: 'Administrasi', status: 'Aktif', tanggal: '2026-11-26' },
            { kode: 'DT-003', nama: 'Perangkat Server & Cloud Hosting', kategori: 'Inventaris', status: 'Aktif', tanggal: '2026-11-27' },
            { kode: 'DT-004', nama: 'Verifikasi Pengujian Sistem Live', kategori: 'Akademik', status: 'Proses', tanggal: '2026-11-28' }
        ];

        let items = JSON.parse(localStorage.getItem('laravel_pengelolaan_data')) || defaultData;

        function renderTable() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const filter = document.getElementById('filterStatus').value;
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = '';

            const filtered = items.filter(item => {
                const matchText = item.kode.toLowerCase().includes(search) ||
                                  item.nama.toLowerCase().includes(search) ||
                                  item.kategori.toLowerCase().includes(search);
                const matchStatus = filter === '' || item.status === filter;
                return matchText && matchStatus;
            });

            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="py-8 text-center text-slate-400">Data tidak ditemukan.</td></tr>`;
            } else {
                filtered.forEach((item) => {
                    const realIndex = items.indexOf(item);
                    const badgeClass = item.status === 'Aktif'
                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                        : 'bg-amber-50 text-amber-700 border-amber-200';

                    tbody.innerHTML += `
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-mono text-xs font-semibold text-indigo-600">${item.kode}</td>
                            <td class="py-3.5 px-4 font-medium text-slate-900">${item.nama}</td>
                            <td class="py-3.5 px-4 text-slate-600">${item.kategori}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border ${badgeClass}">${item.status}</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 text-xs">${item.tanggal}</td>
                            <td class="py-3.5 px-4 text-right space-x-2">
                                <button onclick="editData(${realIndex})" class="text-xs font-medium text-indigo-600 hover:underline cursor-pointer">Ubah</button>
                                <button onclick="deleteData(${realIndex})" class="text-xs font-medium text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </td>
                        </tr>
                    `;
                });
            }

            document.getElementById('statTotal').innerText = items.length;
            document.getElementById('statAktif').innerText = items.filter(i => i.status === 'Aktif').length;
            document.getElementById('statProses').innerText = items.filter(i => i.status === 'Proses').length;
            localStorage.setItem('laravel_pengelolaan_data', JSON.stringify(items));
        }

        function openModal() {
            document.getElementById('modalTitle').innerText = 'Tambah Data Baru';
            document.getElementById('dataForm').reset();
            document.getElementById('editIndex').value = '';
            document.getElementById('dataModal').classList.remove('hidden');
            document.getElementById('dataModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('dataModal').classList.add('hidden');
            document.getElementById('dataModal').classList.remove('flex');
        }

        function saveData(e) {
            e.preventDefault();
            const idx = document.getElementById('editIndex').value;
            const newItem = {
                kode: document.getElementById('kode').value,
                nama: document.getElementById('nama').value,
                kategori: document.getElementById('kategori').value,
                status: document.getElementById('status').value,
                tanggal: new Date().toISOString().split('T')[0]
            };

            if (idx === '') {
                items.unshift(newItem);
            } else {
                items[idx] = newItem;
            }

            closeModal();
            renderTable();
        }

        function editData(index) {
            const item = items[index];
            document.getElementById('modalTitle').innerText = 'Ubah Data';
            document.getElementById('editIndex').value = index;
            document.getElementById('kode').value = item.kode;
            document.getElementById('nama').value = item.nama;
            document.getElementById('kategori').value = item.kategori;
            document.getElementById('status').value = item.status;
            document.getElementById('dataModal').classList.remove('hidden');
            document.getElementById('dataModal').classList.add('flex');
        }

        function deleteData(index) {
            if (confirm('Hapus data "' + items[index].nama + '"?')) {
                items.splice(index, 1);
                renderTable();
            }
        }

        renderTable();
    </script>
</body>
</html>