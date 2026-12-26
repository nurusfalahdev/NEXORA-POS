<template>
    <div class="container">
        <div class="d-flex align-items-center gap-3 mb-4">

            <!-- ICON -->
            <div class="d-flex align-items-center justify-content-center 
                bg-primary rounded-circle  flex-shrink-0"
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
                        <input type="text" class="form-control input-with-icon" placeholder="Cari penjualan...">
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
                    <div class=" col">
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
                    <div class=" col">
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
                    <div class=" col">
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
                    <div class=" col">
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

                        <tr>
                            <td class="text-center">1</td>

                            <td class="fw-semibold">
                                INV-20261218-102530
                            </td>

                            <td class="text-center">
                                18/12/2026
                            </td>

                            <td>
                                WISATA BUAH ANTASARI
                            </td>

                            <td class="text-center">
                                TRANSFER
                            </td>

                            <td>
                                Penjualan Tunai
                            </td>

                            <td class="text-end fw-bold">
                                Rp 240.000
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-1">

                                    <button class="btn btn-solid theme-warning btn-sm" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <button class="btn btn-solid theme-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

            <!-- FOOTER -->
            <div
                class="d-flex flex-wrap justify-content-between align-items-center gap-3 bg-white border border-top-0 rounded-bottom p-3">

                <small class="text-secondary">
                    Menampilkan 1 - 2 dari 15 data
                </small>

                <nav>
                    <ul class="pagination pagination-sm mb-0">

                        <li class="page-item disabled">
                            <a class="page-link">«</a>
                        </li>

                        <li class="page-item active">
                            <a class="page-link">1</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link">2</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link">3</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link">»</a>
                        </li>

                    </ul>
                </nav>

            </div>

        </div>

    </div>

</template>

<script setup>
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