<template>
    <div class="container">
        <div class="d-flex align-items-center gap-3 mb-4">
            <!-- ICON -->
            <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle flex-shrink-0"
                style="width: 65px; height: 65px; font-size: 30px; color: white;">
                <i class="bi bi-file-bar-graph"></i>
            </div>
            <!-- TEXT -->
            <div>
                <h2 class="fw-bold mb-1" style="font-family: 'Poppins', 'Times New Roman', serif;">
                    Penjualan
                </h2>
                <p class="text-secondary mb-0">
                    Kelola data penjualan dan cetak nota
                </p>
            </div>
        </div>
        <!-- filter -->
        <div class="row bg-white p-3 rounded shadow-sm">
            <div class="col-12">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <!-- SEARCH -->
                    <div class="position-relative flex-grow-1" style="min-width: 200px;">
                        <i class="bi bi-search input-icon"></i>
                        <input type="text" class="form-control input-with-icon" placeholder="Cari penjualan..."
                            v-model="keyword">
                    </div>
                    <!-- DATE RANGE PICKER -->
                    <button type="button"
                        class="btn-outline theme-secondary d-flex align-items-center gap-2 justify-content-start px-3"
                        style="width: 280px; min-height: 38px;" id="datepicker4"
                        aria-labelledby="datepicker4Label datepicker4Value" data-bs-locale="id-ID"
                        data-bs-date-format='{"day":"2-digit","month":"2-digit","year":"numeric"}'
                        data-bs-toggle="datepicker" data-bs-selection-mode="multiple-ranged"
                        data-bs-selected-dates='[]'>
                        <span class="visually-hidden" id="datepicker4Label">
                            Rentang tanggal
                        </span>
                        <i class="bi bi-calendar-week"></i>
                        <span id="datepicker4Value" data-bs-datepicker-display
                            data-bs-datepicker-end-placeholder="DD/MM/YYYY">
                            DD/MM/YYYY – DD/MM/YYYY
                        </span>
                    </button>
                    <!-- FILTER -->
                    <div class="position-relative" style="width: 160px;">
                        <i class="bi bi-funnel input-icon"></i>
                        <select class="form-control input-with-icon" aria-label="Filter keterangan">
                            <option selected value="">Keterangan</option>
                            <option value="customer">Terbayar Cash</option>
                            <option value="customer">Terbayar Transfer</option>
                            <option value="keterangan">Panding</option>
                        </select>
                    </div>
                    <!-- RESET -->
                    <button type="button"
                        class="btn-solid theme-primary d-flex align-items-center justify-content-center gap-1 px-3 text-nowrap"
                        style="min-height: 38px;">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </button>
                </div>
                <div class="row row-cols-4 g-5 mt-3">
                    <!-- TOTAL TRANSAKSI -->
                    <div class="col">
                        <div class="stat-card transaksi d-flex align-items-center gap-3 p-3 rounded-3 h-100">
                            <div class="stat-icon">
                                <i class="bi bi-cart-check-fill"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small>Total Transaksi</small>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="fw-bold mb-0">15</h5>
                                    <small class="growth">
                                        <i class="bi bi-arrow-up"></i> +12%
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- TOTAL PENJUALAN -->
                    <div class="col">
                        <div class="stat-card penjualan d-flex align-items-center gap-3 p-3 rounded-3 h-100">
                            <div class="stat-icon">
                                <i class="bi bi-cash-coin"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small>Stautus Terbayar</small>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="fw-bold mb-0">1 Pelanggan</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- RATA-RATA TRANSAKSI -->
                    <div class="col">
                        <div class="stat-card rata-rata d-flex align-items-center gap-3 p-3 rounded-3 h-100">
                            <div class="stat-icon">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small>Status Panding</small>
                                <h5 class="fw-bold mb-0">1 Pelanggan</h5>
                            </div>
                        </div>
                    </div>
                    <!-- TOTAL CUSTOMER -->
                    <div class="col">
                        <div class="stat-card customer d-flex align-items-center gap-3 p-3 rounded-3 h-100">
                            <div class="stat-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small>Total Customer</small>
                                <h5 class="fw-bold mb-0">8</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- CONTENT -->
        <div class="content mt-4">
            <!-- HEADER TABEL -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 bg-accent p-3 rounded-top">
                <h5 class="mb-0 text-white fw-bold" style="color: white;">
                    <i class="bi bi-list-columns me-2"></i>
                    Daftar Penjualan
                </h5>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-solid theme-success btn-sm">
                        <i class="bi bi-file-earmark-excel me-1"></i>
                        Export Excel
                    </button>
                    <button class="btn btn-solid theme-primary btn-sm text-primary">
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
                                {{ item.tanggal ? new Date(item.tanggal + 'T00:00:00').toLocaleDateString('id-ID') : '-'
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
                                <span class="status-badge" :class="{
                                    'status-tunai': String(item.keterangan || '').toLowerCase() === 'tunai',
                                    'status-transfer': String(item.keterangan || '').toLowerCase() === 'transfer',
                                    'status-gabungan': String(item.keterangan || '').toLowerCase() === 'tunai/transfer',
                                    'status-pending': ['pending', 'panding'].includes(String(item.keterangan || '').toLowerCase()),
                                    'status-done': String(item.keterangan || '').toLowerCase() === 'done',
                                    'status-default': !['tunai', 'transfer', 'tunai/transfer', 'pending', 'panding', 'done'].includes(String(item.keterangan || '').toLowerCase())
                                }">
                                    {{ item.keterangan || '-' }}
                                </span>
                            </td>

                            <!-- TOTAL -->
                            <td class="text-end fw-bold">
                                {{ Number(item.total || 0).toLocaleString('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    maximumFractionDigits: 0
                                }) }}
                            </td>
                            <td>
                                <button @click="showNota(item)" class="btn btn-solid theme-warning">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button @click="hapusNota(item)" class="btn btn-solid theme-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>

                        </tr>

                        <!-- DATA KOSONG -->
                        <tr v-if="dataPagination.length === 0">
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
                class="d-flex flex-wrap justify-content-between align-items-center gap-3 bg-white border border-top-0 rounded-bottom p-3">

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

                        <!-- SEBELUMNYA -->
                        <li class="page-item" :class="{ disabled: currentPage === 1 }">
                            <button class="page-link" @click="changePage(currentPage - 1)"
                                :disabled="currentPage === 1">
                                «
                            </button>
                        </li>

                        <!-- NOMOR HALAMAN -->
                        <li v-for="halaman in totalPages" :key="halaman" class="page-item"
                            :class="{ active: currentPage === halaman }">

                            <button class="page-link" @click="changePage(halaman)">
                                {{ halaman }}
                            </button>
                        </li>

                        <!-- SELANJUTNYA -->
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
import { ref, onMounted, computed, watch } from "vue";
import { useRouter } from "vue-router";
import Swal from "sweetalert2";

const router = useRouter();

const dataPenjualan = ref([]);
const currentPage = ref(1);
const perPage = ref(5);
const totalHalaman = ref(1);
const keyword = ref('');
const loading = ref(false);


// cari produk
const cari = computed(() => {
    return dataPenjualan.value.filter((item) => {
        const pencarian = keyword.value.toLowerCase();

        return (
            String(item.no_nota).toLowerCase().includes(pencarian) ||
            String(item.customer?.nama).toLowerCase().includes(pencarian) ||
            String(item.keterangan).toLowerCase().includes(pencarian)
        );
    });
});

const totalPages = computed(() => {
    return Math.ceil(cari.value.length / perPage.value);
});

// pagination data
const dataPagination = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    const end = start + perPage.value;

    return cari.value.slice(start, end);
});

// reset halaman ketika pencarian berubah
watch(keyword, () => {
    currentPage.value = 1;
});

// mengubah halamana  
const changePage = (page) => {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
    }
}

const getData = async () => {
    try {
        const response = await fetch('http://localhost:8000/api/penjualan');
        if (!response.ok) {
            throw new Error('gagal mengambil data');
        }

        const hasil = await response.json();
        dataPenjualan.value = hasil.data;
    } catch (error) {
        console.error(error.message);
    }
}


const hapusNota = async (item) => {

    // Pastikan ID tersedia
    if (!item || !item.id) {
        console.error('Data invoice:', item);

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
        const response = await fetch(
            `http://localhost:8000/api/penjualan/${item.id}`,
            {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        const hasil = await response.json();

        await Swal.fire({
            title: 'Berhasil!',
            text: 'Invoice berhasil dihapus.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        });

        // Ambil ulang data penjualan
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

const showNota = (item) => {
    router.push({
        name: 'show',
        params: {
            id: item.id
        }
    });
};



onMounted(() => {
    getData();
});
</script>


<style scoped>
.input-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 5;
    color: #6c757d;
    pointer-events: none;
}

.input-with-icon {
    padding-left: 36px;
}

/* information */
.stat-card {
    min-height: 76px;
    border: 1px solid;
    font-family: Arial, sans-serif;
}

.stat-card small {
    font-size: 11px;
    color: #374151;
}

.stat-card h5 {
    font-size: 16px;
    color: #172554;
}

.stat-icon {
    width: 43px;
    height: 43px;
    min-width: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 22px;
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

/* PENJUALAN */
.penjualan {
    background: #ecfdf3;
    border-color: #bbf7d0;
}

.penjualan .stat-icon {
    background: #d1fae5;
    color: #16a34a;
}

/* RATA-RATA */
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

/* PERTUMBUHAN */
.growth {
    color: #159447 !important;
    font-weight: bold;
}

/* keterangan color */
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

/* Tunai - Emerald */
.status-tunai {
    background: #DCFCE7 !important;
    color: #15803D !important;
    border-color: #86EFAC !important;
}

/* Transfer - Blue */
.status-transfer {
    background: #DBEAFE !important;
    color: #1D4ED8 !important;
    border-color: #93C5FD !important;
}

/* Tunai / Transfer - Cyan */
.status-gabungan {
    background: #CFFAFE !important;
    color: #0E7490 !important;
    border-color: #67E8F9 !important;
}

/* Pending / Panding - Amber */
.status-pending {
    background: #FEF3C7 !important;
    color: #B45309 !important;
    border-color: #FCD34D !important;
}

/* Done - Violet */
.status-done {
    background: #F3E8FF !important;
    color: #7E22CE !important;
    border-color: #D8B4FE !important;
}

/* Default - Slate */
.status-default {
    background: #F1F5F9 !important;
    color: #475569 !important;
    border-color: #CBD5E1 !important;
}

/* MOBILE */
@media (max-width: 768px) {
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
</style>
