<template>
    <div class="container">
        <h2 style="font-family: 'Poppins', 'Times New Roman', Times, serif; font-weight: 600; margin-bottom: 20px;">
            <i style="color: #007bff;" class="bi bi-file-bar-graph"></i>
            Penjualan
        </h2>
        <p>Ini adalah halaman penjualan.</p>

        <!-- filter -->
        <div class="row bg-white p-3 rounded shadow-sm">
            <div class="col-12">
                <div class="d-flex flex-wrap align-items-end gap-3">

                    <!-- SEARCH -->
                    <div class="position-relative flex-grow-1" style="min-width: 200px;">
                        <i class="bi bi-search input-icon"></i>
                        <input type="text" class="form-control input-with-icon" placeholder="Cari penjualan...">
                    </div>

                    <!-- TANGGAL AWAL -->
                    <div class="position-relative" style="min-width: 170px;">
                        <i class="bi bi-calendar-event input-icon"></i>
                        <input type="date" class="form-control input-with-icon" id="start-date">
                    </div>

                    <!-- SAMPAI -->
                    <div class="pb-2 text-secondary fw-semibold">
                        Sampai
                    </div>

                    <!-- TANGGAL AKHIR -->
                    <div class="position-relative" style="min-width: 170px;">
                        <i class="bi bi-calendar-check input-icon"></i>
                        <input type="date" class="form-control input-with-icon" id="end-date">
                    </div>

                    <!-- FILTER -->
                    <div class="position-relative" style="min-width: 170px;">

                        <i class="bi bi-funnel input-icon"></i>
                        <select class="form-control input-with-icon">
                            <option selected value="">Keterangan</option>
                            <option value="customer">Customer</option>
                            <option value="keterangan">Keterangan</option>
                        </select>
                    </div>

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
                                <small>Total Penjualan</small>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="fw-bold mb-0">Rp 3.750.000</h5>
                                    <small class="growth">
                                        <i class="bi bi-arrow-up"></i> +18%
                                    </small>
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
                                <small>Rata-rata Transaksi</small>
                                <h5 class="fw-bold mb-0">Rp 250.000</h5>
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

        <!-- content -->
        <div class="content mt-4">

            <!-- action top -->
            <div class="action-top d-flex justify-content-between align-items-center mb-3 bg-primary  p-3 rounded">
                <!-- head -->
                <h3 class="d-flex align-items-center gap-2" style="color:  white;">
                    <i class="bi bi-receipt-cutoff"></i>
                    Daftar Penjualan
                </h3>

                <!-- button -->
                <div class="action-export">
                    <button class="btn btn-solid theme-success">
                        <i class="bi bi-download"></i>
                        export data
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped text-center table-hover">
                    <thead>
                        <tr>
                            <th scope="col">Nomor</th>
                            <th scope="col">No Nota</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Customer/toko</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col">Total</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>NOTA001</td>
                            <td>2023-01-01</td>
                            <td>Customer 1</td>
                            <td>Keterangan 1</td>
                            <td>100000</td>
                            <td>
                                <button class="btn btn-sm btn-solid theme-warning">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-solid theme-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
</style>