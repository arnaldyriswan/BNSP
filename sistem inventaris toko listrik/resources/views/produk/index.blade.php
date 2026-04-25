@extends('layouts.app')

@section('content')
    {{-- Dashboard Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Produk</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_produk'] }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4m0 0L4 7m16 0v10l-8 4m0 0l-8-4m0 0v-10l8-4m0 0l8 4m0 0l0 10a2 2 0 01-2 2h-12a2 2 0 01-2-2V7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Stok</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_stok'] }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Nilai Inventaris</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format($stats['nilai_inventaris'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Stok Menipis</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['stok_menipis'] }}</p>
                </div>
                <div class="bg-red-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 5v1m0-12a9 9 0 1-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex flex-col lg:flex-row gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Produk</label>
                <div class="relative">
                    <svg class="absolute left-3 top-3 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" id="search" placeholder="Cari berdasarkan nama atau ID..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition-colors">
                </div>
            </div>

            <button onclick="openCreateModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition-colors duration-200 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Produk</span>
            </button>

            <div class="flex gap-2">
                <button onclick="exportData('csv')" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 flex items-center space-x-2" title="Export CSV">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>CSV</span>
                </button>
                <button onclick="exportData('excel')" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 flex items-center space-x-2" title="Export Excel">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Excel</span>
                </button>
                <button onclick="exportData('pdf')" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200 flex items-center space-x-2" title="Export PDF">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <span>PDF</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Tabel Produk --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table id="tabel-produk" class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-200" onclick="sortData('id_produk')">
                            <div class="flex items-center space-x-1">
                                <span>ID</span>
                                <span id="sort-id_produk" class="text-xs">↕</span>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-200" onclick="sortData('nama_produk')">
                            <div class="flex items-center space-x-1">
                                <span>Nama Produk</span>
                                <span id="sort-nama_produk" class="text-xs">↕</span>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-200" onclick="sortData('harga')">
                            <div class="flex items-center space-x-1">
                                <span>Harga</span>
                                <span id="sort-harga" class="text-xs">↕</span>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-200" onclick="sortData('stok')">
                            <div class="flex items-center space-x-1">
                                <span>Stok</span>
                                <span id="sort-stok" class="text-xs">↕</span>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-200" onclick="sortData('created_at')">
                            <div class="flex items-center space-x-1">
                                <span>Tanggal Dibuat</span>
                                <span id="sort-created_at" class="text-xs">↓</span>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-produk" class="divide-y divide-gray-200">
                    {{-- Diisi via JavaScript --}}
                </tbody>
            </table>
        </div>
        <div id="empty-state" class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <p class="mt-4 text-gray-500">Tidak ada produk</p>
        </div>
        
        {{-- Pagination --}}
        <div class="bg-gray-50 px-6 py-4 border-t">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Menampilkan <span id="from" class="font-semibold">0</span> hingga <span id="to" class="font-semibold">0</span> dari <span id="total" class="font-semibold">0</span> produk
                </div>
                <div id="pagination-buttons" class="flex gap-2 flex-wrap">
                    {{-- Diisi via JavaScript --}}
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>

    {{-- Modal Form Create/Edit --}}
    <div id="modalBackdrop" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40 transition-opacity duration-300"></div>
    <div id="modal" class="hidden fixed inset-0 flex items-center justify-center z-50 p-4 transition-all duration-300">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                <h2 id="modal-title" class="text-xl font-bold text-white">Tambah Produk</h2>
            </div>

            <form id="form-produk" class="p-6 space-y-4">
                @csrf
                <input type="hidden" id="id_produk" name="id_produk">
                <input type="hidden" id="method" name="_method" value="POST">

                <div>
                    <label for="nama_produk" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input id="nama_produk" name="nama_produk" type="text" placeholder="Masukkan nama produk" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition-colors" required>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi_produk" placeholder="Masukkan deskripsi produk" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition-colors"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="harga" class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                        <input id="harga" name="harga" type="number" placeholder="0" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition-colors" required>
                    </div>
                    <div>
                        <label for="stok" class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input id="stok" name="stok" type="number" placeholder="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition-colors" required>
                    </div>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition-colors duration-200">Simpan</button>
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 rounded-lg transition-colors duration-200">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Toast Notification --}}
    <div id="toast" class="hidden fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2 z-50 animate-fade-in">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
        </svg>
        <span id="toast-message">Operasi berhasil!</span>
    </div>
@endsection

@push('scripts')
<script>
    const BASE_URL = '{{ url("/") }}';
    const CSRF = '{{ csrf_token() }}';
    
    // State tracking untuk pagination dan sorting
    let currentSort = 'created_at';
    let currentOrder = 'desc';
    let currentPage = 1;
    let perPage = 5;
    let currentSearch = '';
    let paginationData = {};

    // Load produk via AJAX dengan pagination dan sorting
    async function loadProduk(search = null, page = 1) {
        try {
            // Update currentSearch hanya jika ada perubahan dari search input
            if (search !== null && typeof search !== 'undefined') {
                const newSearch = search.toString().trim();
                if (newSearch !== currentSearch) {
                    currentSearch = newSearch;
                    page = 1; // Reset ke halaman 1 hanya saat search berubah
                }
            }
            
            const params = new URLSearchParams({
                search: currentSearch,
                sort: currentSort,
                order: currentOrder,
                per_page: perPage,
                page: page
            });
            
            const res = await fetch(`${BASE_URL}/produk?${params}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const json = await res.json();
            
            currentPage = page;
            paginationData = json.pagination || {};
            
            renderTable(json.data || []);
            renderPagination();
            updateSortIndicators();
        } catch (error) {
            console.error('Error loading produk:', error);
            showToast('Gagal memuat data produk', 'error');
        }
    }

    // Update sort indicators pada header
    function updateSortIndicators() {
        document.querySelectorAll('[id^="sort-"]').forEach(el => {
            el.textContent = '↕';
        });
        const indicator = document.getElementById(`sort-${currentSort}`);
        if (indicator) {
            indicator.textContent = currentOrder === 'asc' ? '↑' : '↓';
        }
    }

    // Sort function
    function sortData(column) {
        if (currentSort === column) {
            currentOrder = currentOrder === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort = column;
            currentOrder = 'desc';
        }
        loadProduk(currentSearch, 1);
    }

    // Render baris tabel dengan styling yang lebih baik
    function renderTable(data) {
        const tbody = document.getElementById('tbody-produk');
        const emptyState = document.getElementById('empty-state');

        if (!data || data.length === 0) {
            tbody.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        tbody.innerHTML = data.map((p, idx) => {
            const stokClass = p.stok <= 5 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800';
            return `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${p.id_produk}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${p.nama_produk}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">Rp ${Number(p.harga).toLocaleString('id-ID')}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold ${stokClass}">${p.stok}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${new Date(p.created_at).toLocaleDateString('id-ID')}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2 flex">
                        <button onclick="openEditModal('${p.id_produk}')" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded transition-colors">Edit</button>
                        <button onclick="hapusProduk('${p.id_produk}')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition-colors">Hapus</button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Render pagination buttons
    function renderPagination() {
        const container = document.getElementById('pagination-buttons');
        
        // Update pagination info
        if (paginationData.from) document.getElementById('from').textContent = paginationData.from;
        if (paginationData.to) document.getElementById('to').textContent = paginationData.to;
        if (paginationData.total) document.getElementById('total').textContent = paginationData.total;

        if (!paginationData.last_page) {
            container.innerHTML = '';
            return;
        }

        const buttons = [];
        const maxPages = paginationData.last_page;
        const cp = paginationData.current_page;
        
        // First and Previous
        if (cp > 1) {
            buttons.push({label: '«', page: 1});
            buttons.push({label: '‹', page: cp - 1});
        }

        // Page numbers
        const start = Math.max(1, cp - 2);
        const end = Math.min(maxPages, cp + 2);
        
        if (start > 1) {
            buttons.push({label: '1', page: 1});
            if (start > 2) buttons.push({label: '...', separator: true});
        }

        for (let i = start; i <= end; i++) {
            buttons.push({label: i, page: i, active: i === cp});
        }

        if (end < maxPages) {
            if (end < maxPages - 1) buttons.push({label: '...', separator: true});
            buttons.push({label: maxPages, page: maxPages});
        }

        // Next and Last
        if (cp < maxPages) {
            buttons.push({label: '›', page: cp + 1});
            buttons.push({label: '»', page: maxPages});
        }

        container.innerHTML = '';
        buttons.forEach(btn => {
            if (btn.separator) {
                const span = document.createElement('span');
                span.className = 'px-2';
                span.textContent = btn.label;
                container.appendChild(span);
            } else {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = btn.active
                    ? 'px-3 py-1 bg-blue-600 text-white rounded transition-colors'
                    : 'px-3 py-1 border border-gray-300 rounded hover:bg-gray-100 transition-colors';
                button.textContent = btn.label;
                button.addEventListener('click', () => loadProduk(null, btn.page));
                container.appendChild(button);
            }
        });
    }

    // Buka modal tambah
    function openCreateModal() {
        document.getElementById('form-produk').reset();
        document.getElementById('modal-title').textContent = 'Tambah Produk';
        document.getElementById('method').value = 'POST';
        document.getElementById('id_produk').value = '';
        openModal();
    }

    // Buka modal edit
    async function openEditModal(id) {
        try {
            const res = await fetch(`${BASE_URL}/produk/${id}`);
            const json = await res.json();
            const p = json.data;

            document.getElementById('modal-title').textContent = 'Edit Produk';
            document.getElementById('method').value = 'PUT';
            document.getElementById('id_produk').value = p.id_produk;
            document.getElementById('nama_produk').value = p.nama_produk;
            document.getElementById('deskripsi').value = p.deskripsi_produk || '';
            document.getElementById('harga').value = p.harga;
            document.getElementById('stok').value = p.stok;
            openModal();
        } catch (error) {
            console.error('Error loading produk detail:', error);
            showToast('Gagal memuat detail produk', 'error');
        }
    }

    // Submit form (create / update)
    document.getElementById('form-produk').addEventListener('submit', async function (e) {
        e.preventDefault();
        const id = document.getElementById('id_produk').value;
        const url = id ? `${BASE_URL}/produk/${id}` : `${BASE_URL}/produk`;
        const form = new FormData(this);

        try {
            const res = await fetch(url, {
                method: 'POST',
                body: form,
                headers: { 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' }
            });
            const json = await res.json();

            if (json.success) {
                closeModal();
                loadProduk(currentSearch, currentPage);
                showToast(json.message);
            } else {
                showToast('Terjadi kesalahan: ' + JSON.stringify(json.errors ?? json.message), 'error');
            }
        } catch (error) {
            console.error('Error submitting form:', error);
            showToast('Gagal menyimpan data', 'error');
        }
    });

    // Hapus produk dengan konfirmasi
    async function hapusProduk(id) {
        if (!confirm('Yakin ingin menghapus produk ini?')) return;

        const form = new FormData();
        form.append('_method', 'DELETE');
        form.append('_token', CSRF);

        try {
            const res = await fetch(`${BASE_URL}/produk/${id}`, {
                method: 'POST',
                body: form,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const json = await res.json();
            showToast(json.message);
            loadProduk(currentSearch, currentPage);
        } catch (error) {
            console.error('Error deleting produk:', error);
            showToast('Gagal menghapus produk', 'error');
        }
    }

    // Export
    function exportData(format) {
        window.open(`${BASE_URL}/export/${format}`, '_blank');
    }

    // Modal functions
    function openModal() {
        const modal = document.getElementById('modal');
        const backdrop = document.getElementById('modalBackdrop');
        modal.classList.remove('hidden');
        backdrop.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('modal');
        const backdrop = document.getElementById('modalBackdrop');
        modal.classList.add('hidden');
        backdrop.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Close modal on backdrop click
    document.getElementById('modalBackdrop').addEventListener('click', closeModal);

    // Toast notification
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');

        toast.className = `fixed bottom-4 right-4 ${type === 'error' ? 'bg-red-500' : 'bg-green-500'} text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2 z-50 animate-fade-in`;
        toastMessage.textContent = message;
        toast.classList.remove('hidden');

        setTimeout(() => {
            toast.classList.add('hidden');
        }, 3000);
    }

    // Search real-time dengan debounce
    let searchTimeout;
    document.getElementById('search').addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            loadProduk(this.value);
        }, 300);
    });

    // Init - Load data on page load
    window.addEventListener('load', function () {
        loadProduk();
    });
</script>
@endpush
