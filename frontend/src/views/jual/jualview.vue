<template>
    <div class="container-fluid px-3 px-lg-4 py-3">

        <!-- HEADER -->
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="header-icon">
                <i class="bi bi-file-bar-graph"></i>
            </div>

            <div>
                <h2 class="fw-bold mb-1 page-title">Penjualan</h2>
                <p class="text-secondary mb-0 page-subtitle">
                    Kelola data penjualan dan cetak nota
                </p>
            </div>
        </div>

        <!-- FILTER DAN STATISTIK -->
        <div class="filter-card">

            <div class="filter-toolbar">

                <!-- SEARCH -->
                <div class="search-filter">
                    <i class="bi bi-search input-icon"></i>
                    <input type="text" class="form-control input-with-icon" placeholder="Cari penjualan..."
                        v-model="keyword">
                </div>

                <!-- DATE RANGE PICKER -->
                <button type="button" class="date-filter" id="datepicker4"
                    aria-labelledby="datepicker4Label datepicker4Value" data-bs-locale="id-ID"
                    data-bs-date-format='{"day":"2-digit","month":"2-digit","year":"numeric"}'
                    data-bs-toggle="datepicker" data-bs-selection-mode="multiple-ranged" data-bs-selected-dates="[]">
                    <span class="visually-hidden" id="datepicker4Label">
                        Rentang tanggal
                    </span>

                    <i class="bi bi-calendar-week"></i>

                    <span id="datepicker4Value" data-bs-datepicker-display
                        data-bs-datepicker-end-placeholder="DD/MM/YYYY">
                        DD/MM/YYYY – DD/MM/YYYY
                    </span>
                </button>

                <!-- FILTER KETERANGAN -->
                <div class="category-filter">
                    <i class="bi bi-funnel input-icon"></i>

                    <select class="form-select input-with-icon" v-model="pilihKategori" aria-label="Filter keterangan">
                        <option value="">Semua Keterangan</option>
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                        <option value="tunai/transfer">Tunai/Transfer</option>
                        <option value="pending">Pending</option>
                        <option value="done">Done</option>
                    </select>
                </div>

                <!-- RESET -->
                <button type="button" @click="resetFilter" class="btn-reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </button>

            </div>

            <!-- STATISTIK -->
            <div class="stats-grid">

                <!-- TOTAL TRANSAKSI -->
                <div class="stat-card transaksi">
                    <div class="stat-icon">
                        <i class="bi bi-cart-check-fill"></i>
                    </div>

                    <div class="stat-info">
                        <small>Total Transaksi</small>
                        <h5>{{ totalTransaksi }}</h5>
                    </div>
                </div>

                <!-- TERBAYAR -->
                <div class="stat-card penjualan">
                    <div class="stat-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>

                    <div class="stat-info">
                        <small>Status Terbayar</small>
                        <h5>{{ totalTerbayar }} Transaksi</h5>
                    </div>
                </div>

                <!-- PENDING -->
                <div class="stat-card rata-rata">
                    <div class="stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>

                    <div class="stat-info">
                        <small>Status Pending</small>
                        <h5>{{ totalPending }} Transaksi</h5>
                    </div>
                </div>

                <!-- CUSTOMER -->
                <div class="stat-card customer">
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div class="stat-info">
                        <small>Total Customer</small>
                        <h5>{{ totalCustomer }} Customer</h5>
                    </div>
                </div>

            </div>
        </div>

        <!-- CONTENT -->
        <div style="color: white;" class="content mt-4">

            <!-- HEADER TABEL -->
            <div
                class="table-header d-flex flex-wrap justify-content-between align-items-center gap-2 bg-accent p-3 rounded-top">

                <h5 class="mb-0 text-white fw-bold">
                    <i class="bi bi-list-columns me-2"></i>
                    Daftar Penjualan
                </h5>

                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-solid theme-success btn-sm" type="button" @click="exportExcel">
                        <i class="bi bi-file-earmark-excel me-1"></i>
                        Export Excel
                    </button>

                    <button class="btn btn-solid theme-primary btn-sm text-primary" type="button" @click="cetakHalaman">
                        <i class="bi bi-printer me-1"></i>
                        Print
                    </button>
                </div>
            </div>

            <!-- TABEL -->
            <div class="table-responsive border border-top-0 rounded-bottom">
                <table class="table table-bordered table-hover align-middle mb-0 text-nowrap">

                    <thead class="table-light text-center">
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">No Nota</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Customer</th>
                            <th class="py-3">Jenis</th>
                            <th class="py-3">Keterangan</th>
                            <th class="py-3">Total</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="small">

                        <tr v-for="(item, index) in dataPagination" :key="item.id">

                            <!-- NOMOR -->
                            <td class="text-center">
                                {{ (currentPage - 1) * perPage + index + 1 }}
                            </td>

                            <!-- NO NOTA -->
                            <td class="fw-semibold">
                                {{ item.no_nota }}
                            </td>

                            <!-- TANGGAL -->
                            <td class="text-center">
                                {{
                                    item.tanggal
                                        ? new Date(item.tanggal + 'T00:00:00').toLocaleDateString('id-ID')
                                        : '-'
                                }}
                            </td>

                            <!-- CUSTOMER -->
                            <td>
                                {{ item.customer?.nama || '-' }}
                            </td>

                            <!-- ID CUSTOMER -->
                            <td class="text-center">
                                {{ item.customer?.customer_id || '-' }}
                            </td>

                            <!-- KETERANGAN -->
                            <td>
                                <span class="status-badge" :class="kelasStatus(item.keterangan)">
                                    {{ tampilanStatus(item.keterangan) }}
                                </span>
                            </td>

                            <!-- TOTAL -->
                            <td class="text-end fw-bold">
                                {{ formatRupiah(item.total) }}
                            </td>

                            <!-- AKSI -->
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">

                                    <button @click="showNota(item)" class="btn btn-solid theme-warning" type="button"
                                        title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <button @click="hapusNota(item)" class="btn btn-solid theme-danger" type="button"
                                        title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>

                        <!-- LOADING -->
                        <tr v-if="loading">
                            <td colspan="8" class="text-center text-secondary py-4">
                                <div class="spinner-border spinner-border-sm me-2"></div>
                                Memuat data penjualan...
                            </td>
                        </tr>

                        <!-- DATA KOSONG -->
                        <tr v-else-if="dataPagination.length === 0">
                            <td colspan="8" class="text-center text-secondary py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                Tidak ada data penjualan
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- FOOTER -->
            <div
                class="table-footer d-flex flex-wrap justify-content-between align-items-center gap-3 bg-white border border-top-0 rounded-bottom p-3">

                <small class="text-secondary">
                    Menampilkan
                    {{ cari.length ? (currentPage - 1) * perPage + 1 : 0 }}
                    -
                    {{ Math.min(currentPage * perPage, cari.length) }}
                    dari {{ cari.length }} data
                </small>

                <!-- PAGINATION -->
                <nav v-if="totalPages > 1">
                    <ul class="pagination pagination-sm mb-0">

                        <li class="page-item" :class="{ disabled: currentPage === 1 }">
                            <button class="page-link" @click="changePage(currentPage - 1)"
                                :disabled="currentPage === 1">
                                «
                            </button>
                        </li>

                        <li v-for="halaman in totalPages" :key="halaman" class="page-item"
                            :class="{ active: currentPage === halaman }">
                            <button class="page-link" @click="changePage(halaman)">
                                {{ halaman }}
                            </button>
                        </li>

                        <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                            <button class="page-link" @click="changePage(currentPage + 1)"
                                :disabled="currentPage === totalPages">
                                »
                            </button>
                        </li>

                    </ul>
                </nav>

            </div>
        </div>
    </div>
</template>

<script setup>
import {
    ref,
    onMounted,
    onBeforeUnmount,
    computed,
    watch
} from "vue";

import { useRouter } from "vue-router";
import Swal from "sweetalert2";

const router = useRouter();

const API_URL = 'http://localhost:8000/api';

// DATA
const dataPenjualan = ref([]);
const currentPage = ref(1);
const perPage = ref(5);
const keyword = ref('');
const loading = ref(false);

// FILTER
const pilihKategori = ref('');
const tanggalAwal = ref('');
const tanggalAkhir = ref('');

// DATEPICKER
const datepickerElement = ref(null);

// KETERANGAN YANG DIANGGAP PENDING
const daftarPending = [
    'tunai/transfer',
    'pending',
    'panding'
];

// NORMALISASI
const normalisasi = (nilai) => {
    return String(nilai || '').trim().toLowerCase();
};

// FORMAT RUPIAH
const formatRupiah = (angka) => {
    return Number(angka || 0).toLocaleString('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });
};

// TAMPILAN STATUS DI TABEL
const tampilanStatus = (nilai) => {
    const status = normalisasi(nilai);

    if (status === 'tunai/transfer') {
        return 'Panding';
    }

    return nilai || '-';
};

// KELAS WARNA STATUS
const kelasStatus = (nilai) => {
    const status = normalisasi(nilai);

    if (status === 'tunai') {
        return 'status-tunai';
    }

    if (status === 'transfer') {
        return 'status-transfer';
    }

    if (daftarPending.includes(status)) {
        return 'status-pending';
    }

    if (status === 'done') {
        return 'status-done';
    }

    return 'status-default';
};

// KONVERSI TANGGAL KE YYYY-MM-DD
const formatTanggalFilter = (tanggal) => {
    if (!tanggal) return '';

    if (tanggal instanceof Date) {
        const tahun = tanggal.getFullYear();
        const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
        const hari = String(tanggal.getDate()).padStart(2, '0');

        return `${tahun}-${bulan}-${hari}`;
    }

    const nilai = String(tanggal);

    if (/^\d{4}-\d{2}-\d{2}/.test(nilai)) {
        return nilai.slice(0, 10);
    }

    const bagian = nilai.split('/');

    if (bagian.length === 3) {
        return `${bagian[2]}-${bagian[1].padStart(2, '0')}-${bagian[0].padStart(2, '0')}`;
    }

    return nilai.slice(0, 10);
};

// AMBIL DATA PENJUALAN
const getData = async () => {
    loading.value = true;

    try {
        const response = await fetch(`${API_URL}/penjualan`, {
            headers: {
                Accept: 'application/json'
            }
        });

        const hasil = await response.json();

        if (!response.ok) {
            throw new Error(
                hasil.message || 'Gagal mengambil data penjualan'
            );
        }

        dataPenjualan.value = Array.isArray(hasil.data)
            ? hasil.data
            : [];

    } catch (error) {
        console.error(error);

        Swal.fire({
            title: 'Gagal Mengambil Data',
            text: error.message,
            icon: 'error'
        });

    } finally {
        loading.value = false;
    }
};

// FILTER DATA
const cari = computed(() => {

    return dataPenjualan.value.filter((item) => {

        const pencarian = keyword.value.trim().toLowerCase();
        const keterangan = normalisasi(item.keterangan);

        // PENCARIAN
        const cocokPencarian =
            !pencarian ||
            String(item.no_nota || '').toLowerCase().includes(pencarian) ||
            String(item.customer?.nama || '').toLowerCase().includes(pencarian) ||
            String(item.customer?.customer_id || '').toLowerCase().includes(pencarian) ||
            keterangan.includes(pencarian) ||
            tampilanStatus(item.keterangan).toLowerCase().includes(pencarian);

        // FILTER TANGGAL
        const tanggal = String(item.tanggal || '').slice(0, 10);

        const cocokTanggalAwal =
            !tanggalAwal.value || tanggal >= tanggalAwal.value;

        const cocokTanggalAkhir =
            !tanggalAkhir.value || tanggal <= tanggalAkhir.value;

        // FILTER KETERANGAN
        let cocokKategori = true;

        if (pilihKategori.value === 'pending') {
            cocokKategori = daftarPending.includes(keterangan);
        } else if (pilihKategori.value) {
            cocokKategori = keterangan === pilihKategori.value;
        }

        return (
            cocokPencarian &&
            cocokTanggalAwal &&
            cocokTanggalAkhir &&
            cocokKategori
        );
    });
});

// TOTAL HALAMAN
const totalPages = computed(() => {
    return Math.ceil(cari.value.length / perPage.value);
});

// DATA PAGINATION
const dataPagination = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;

    return cari.value.slice(start, start + perPage.value);
});

// TOTAL TRANSAKSI
const totalTransaksi = computed(() => {
    return cari.value.length;
});

// TOTAL TERBAYAR
// HANYA STATUS DONE YANG DIHITUNG TERBAYAR
const totalTerbayar = computed(() => {
    return cari.value.filter((item) => {
        return normalisasi(item.keterangan) === 'done';
    }).length;
});

// TOTAL PENDING
// TUNAI/TRANSFER JUGA DIHITUNG PENDING
const totalPending = computed(() => {
    return cari.value.filter((item) => {
        return daftarPending.includes(normalisasi(item.keterangan));
    }).length;
});

// TOTAL CUSTOMER UNIK
const totalCustomer = computed(() => {
    const customerUnik = new Set(
        cari.value
            .map(item => item.customer_id ?? item.customer?.id)
            .filter(id => id !== null && id !== undefined && id !== '')
            .map(id => String(id))
    );

    return customerUnik.size;
});

// RESET HALAMAN SAAT FILTER BERUBAH
watch(
    [keyword, pilihKategori, tanggalAwal, tanggalAkhir],
    () => {
        currentPage.value = 1;
    }
);

// JAGA PAGINATION
watch(totalPages, (jumlah) => {
    if (currentPage.value > jumlah) {
        currentPage.value = Math.max(1, jumlah);
    }
});

// GANTI HALAMAN
const changePage = (page) => {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
    }
};

// EVENT DATEPICKER
const handleDateChange = (event) => {

    const dates = event.dates || [];

    if (dates.length >= 2) {
        const tanggal1 = formatTanggalFilter(dates[0]);
        const tanggal2 = formatTanggalFilter(dates[1]);

        tanggalAwal.value = tanggal1 <= tanggal2 ? tanggal1 : tanggal2;
        tanggalAkhir.value = tanggal1 <= tanggal2 ? tanggal2 : tanggal1;

    } else {
        tanggalAwal.value = '';
        tanggalAkhir.value = '';
    }
};

// RESET FILTER
const resetFilter = () => {

    keyword.value = '';
    pilihKategori.value = '';
    tanggalAwal.value = '';
    tanggalAkhir.value = '';
    currentPage.value = 1;

    if (datepickerElement.value) {

        const datepicker = window.bootstrap?.Datepicker?.getInstance(
            datepickerElement.value
        );

        if (datepicker && typeof datepicker.setSelectedDates === 'function') {
            datepicker.setSelectedDates([]);
        }

        datepickerElement.value.setAttribute(
            'data-bs-selected-dates',
            '[]'
        );

        const display = datepickerElement.value.querySelector(
            '[data-bs-datepicker-display]'
        );

        if (display) {
            display.textContent = 'DD/MM/YYYY – DD/MM/YYYY';
        }
    }
};

// HAPUS NOTA
const hapusNota = async (item) => {

    if (!item || !item.id) {
        Swal.fire({
            title: 'Gagal!',
            text: 'ID invoice tidak ditemukan.',
            icon: 'error'
        });

        return;
    }

    const konfirmasi = await Swal.fire({
        title: 'Hapus Invoice?',
        text: `Apakah kamu yakin ingin menghapus ${item.no_nota}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    });

    if (!konfirmasi.isConfirmed) return;

    try {

        const response = await fetch(`${API_URL}/penjualan/${item.id}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json'
            }
        });

        const hasil = await response.json();

        if (!response.ok || hasil.success === false) {
            throw new Error(
                hasil.message || 'Gagal menghapus invoice'
            );
        }

        await Swal.fire({
            title: 'Berhasil!',
            text: 'Invoice berhasil dihapus.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        });

        await getData();

    } catch (error) {

        console.error(error);

        Swal.fire({
            title: 'Gagal!',
            text: error.message,
            icon: 'error'
        });
    }
};

// DETAIL NOTA
const showNota = (item) => {
    router.push({
        name: 'show',
        params: {
            id: item.id
        }
    });
};

// CETAK HALAMAN
const cetakHalaman = () => {
    window.print();
};

// EXPORT EXCEL
// Hubungkan fungsi ini ke endpoint export jika API export sudah tersedia.
const exportExcel = () => {
    Swal.fire({
        icon: 'info',
        title: 'Export Excel',
        text: 'Fitur export Excel belum dihubungkan ke endpoint API.'
    });
};

// EVENT DATEPICKER
onMounted(() => {

    getData();

    datepickerElement.value = document.getElementById('datepicker4');

    if (datepickerElement.value) {
        datepickerElement.value.addEventListener(
            'change.bs.datepicker',
            handleDateChange
        );
    }
});

// LEPAS EVENT LISTENER
onBeforeUnmount(() => {

    if (datepickerElement.value) {
        datepickerElement.value.removeEventListener(
            'change.bs.datepicker',
            handleDateChange
        );
    }
});
</script>

<style scoped>
/* HALAMAN */
.container-fluid {
    max-width: 1600px;
}

/* HEADER */
.header-icon {
    width: 65px;
    height: 65px;
    min-width: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #087cf0;
    color: white;
    font-size: 29px;
    box-shadow: 0 4px 12px rgba(8, 124, 240, 0.18);
}

.page-title {
    font-family: 'Poppins', 'Times New Roman', serif;
    font-size: 28px;
}

.page-subtitle {
    font-size: 14px;
}

/* FILTER CARD */
.filter-card {
    background: white;
    padding: 18px;
    border-radius: 12px;
    border: 1px solid #edf0f5;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
}

/* FILTER TOOLBAR */
.filter-toolbar {
    display: grid;
    grid-template-columns: minmax(200px, 1fr) 280px 190px auto;
    gap: 10px;
    align-items: center;
}

/* SEARCH DAN KATEGORI */
.search-filter,
.category-filter {
    position: relative;
    min-width: 0;
}

.search-filter .form-control,
.category-filter .form-select {
    min-height: 40px;
    font-size: 13px;
    border-radius: 8px;
    border-color: #dce2e9;
}

.input-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 5;
    color: #64748b;
    pointer-events: none;
}

.input-with-icon {
    padding-left: 36px;
}

/* DATE FILTER */
.date-filter {
    width: 100%;
    min-width: 0;
    min-height: 40px;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 0 12px;
    border: 1px solid #dce2e9;
    border-radius: 8px;
    background: white;
    color: #475569;
    font-size: 13px;
    text-align: left;
    transition: 0.2s ease;
}

.date-filter:hover {
    border-color: #0d83ed;
    background: #f8fbff;
}

.date-filter i {
    font-size: 16px;
    flex-shrink: 0;
}

#datepicker4Value {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* RESET BUTTON */
.btn-reset {
    min-height: 40px;
    padding: 0 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border: 0;
    border-radius: 8px;
    background: #087cf0;
    color: white;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    transition: 0.2s ease;
}

.btn-reset:hover {
    background: #0667c9;
    box-shadow: 0 3px 8px rgba(8, 124, 240, 0.2);
}

/* STATISTIK GRID */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-top: 16px;
}

/* STAT CARD */
.stat-card {
    min-width: 0;
    min-height: 90px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 14px;
    border: 1px solid;
    border-radius: 9px;
    font-family: Arial, sans-serif;
    transition: 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(15, 23, 42, 0.06);
}

.stat-info {
    min-width: 0;
}

.stat-card small {
    display: block;
    margin-bottom: 5px;
    color: #64748b;
    font-size: 11px;
    font-weight: 500;
}

.stat-card h5 {
    margin: 0;
    color: #172554;
    font-size: 17px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

/* STAT ICON */
.stat-icon {
    width: 45px;
    height: 45px;
    min-width: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 21px;
}

/* TRANSAKSI */
.transaksi {
    background: #eff6ff;
    border-color: #bfdbfe;
}

.transaksi .stat-icon {
    background: #dbeafe;
    color: #0875e1;
}

/* TERBAYAR */
.penjualan {
    background: #ecfdf3;
    border-color: #bbf7d0;
}

.penjualan .stat-icon {
    background: #d1fae5;
    color: #16a34a;
}

/* PENDING */
.rata-rata {
    background: #fff7e9;
    border-color: #fed7aa;
}

.rata-rata .stat-icon {
    background: #ffedd5;
    color: #ea8a13;
}

/* CUSTOMER */
.customer {
    background: #f3f0ff;
    border-color: #ddd6fe;
}

.customer .stat-icon {
    background: #e9d5ff;
    color: #7c3aed;
}

/* TABLE HEADER */
.table-header h5 {
    font-size: 16px;
}

/* TABLE */
.table {
    font-size: 13px;
}

.table thead th {
    color: #334155;
    font-weight: 700;
    background: #f8fafc;
}

.table tbody td {
    padding: 12px 10px;
}

/* STATUS BADGE */
.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 7px 13px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    border: 1px solid transparent;
}

/* TUNAI */
.status-tunai {
    background: #dcfce7 !important;
    color: #15803d !important;
    border-color: #86efac !important;
}

/* TRANSFER */
.status-transfer {
    background: #dbeafe !important;
    color: #1d4ed8 !important;
    border-color: #93c5fd !important;
}

/* PENDING / PANDING */
.status-pending {
    background: #fef3c7 !important;
    color: #b45309 !important;
    border-color: #fcd34d !important;
}

/* DONE */
.status-done {
    background: #f3e8ff !important;
    color: #7e22ce !important;
    border-color: #d8b4fe !important;
}

/* DEFAULT */
.status-default {
    background: #f1f5f9 !important;
    color: #475569 !important;
    border-color: #cbd5e1 !important;
}

/* TABLE FOOTER */
.table-footer {
    min-height: 60px;
}

/* TABLET */
@media (max-width: 1100px) {
    .filter-toolbar {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* MOBILE */
@media (max-width: 576px) {
    .container-fluid {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }

    .header-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        font-size: 23px;
    }

    .page-title {
        font-size: 23px;
    }

    .page-subtitle {
        font-size: 12px;
    }

    .filter-card {
        padding: 12px;
    }

    .filter-toolbar {
        grid-template-columns: 1fr;
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .stat-card {
        min-height: 76px;
        padding: 12px;
    }

    .stat-card h5 {
        font-size: 16px;
    }

    .table-header {
        align-items: flex-start;
    }

    .table-header h5 {
        font-size: 14px;
    }

    .table-footer {
        justify-content: center !important;
    }
}

/* PRINT */
@media print {
    body {
        background: white !important;
    }

    .filter-card,
    .table-header button,
    .table-footer nav,
    .table tbody td:last-child {
        display: none !important;
    }

    .container-fluid {
        max-width: 100%;
    }

    .content {
        margin-top: 0 !important;
    }
}
</style>
