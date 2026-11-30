<template>
    <div class="container my-4" style="max-width: 960px">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">📄 Nota / Invoice</h1>
                <p class="text-secondary small mb-4">
                    Form invoice dengan produk dinamis
                </p>

                <!-- HEADER INVOICE -->
                <div class="mb-4" style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px;">

                    <!-- KOLOM KIRI -->
                    <div class="d-flex flex-column gap-3">

                        <div>
                            <label class="form-label fw-semibold small">
                                Nomor Nota (otomatis)
                            </label>
                            <input type="text" class="form-control" placeholder="Nomor invoice otomatis" readonly>
                            <div class="form-text">
                                Dibuat otomatis oleh sistem
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-semibold small">
                                Tanggal
                            </label>
                            <input type="date" class="form-control">
                        </div>

                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="d-flex flex-column gap-3">

                        <div>
                            <label class="form-label fw-semibold small">
                                Nama Toko / Customer
                            </label>
                            <select class="form-control">
                                <option value="" selected disabled>
                                    -- Pilih Customer --
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label fw-semibold small">
                                Keterangan
                            </label>
                            <textarea class="form-control" rows="2" placeholder="Keterangan tambahan..."></textarea>
                        </div>
                    </div>
                </div>


                <!-- PRODUK -->
                <hr>

                <h2 class="h6 fw-bold mb-3">
                    🛒 Produk yang Dikirim
                </h2>

                <div class="row g-2 align-items-end mb-3">

                    <!-- KODE BARANG -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">
                            Kode Barang
                        </label>
                        <div class="position-relative">
                            <input type="text" class="form-control" placeholder="Ketik kode..." autocomplete="off">
                        </div>
                    </div>

                    <!-- NAMA BARANG -->
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">
                            Nama Barang
                        </label>
                        <input type="text" class="form-control" placeholder="Nama barang" readonly>
                    </div>

                    <!-- HARGA -->
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">
                            Harga
                        </label>
                        <input type="text" class="form-control" placeholder="Rp0" readonly>
                    </div>

                    <!-- QTY -->
                    <div class="col-md-1">
                        <label class="form-label small fw-semibold">
                            Qty
                        </label>
                        <input type="number" class="form-control" placeholder="0" min="1">
                    </div>

                    <!-- SUBTOTAL -->
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">
                            Subtotal
                        </label>
                        <input type="text" class="form-control" placeholder="Rp0" readonly>
                    </div>

                    <!-- BUTTON ADD -->
                    <div class="col-md-1 d-grid">
                        <button type="button" class="btn btn-primary" disabled>
                            + Add
                        </button>
                    </div>

                </div>

                <!-- TABEL PRODUK -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th style="width: 40px">No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center" style="width: 80px">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-2 text-secondary"></i>
                                    <div class="text-secondary small mt-2">
                                        Belum ada produk ditambahkan
                                    </div>
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

                <!-- TOTAL -->
                <div class="d-flex justify-content-end mt-3">
                    <div class="card bg-primary-subtle border-info-subtle" style="min-width: 300px">
                        <div class="card-body py-3">

                            <div class="d-flex justify-content-between small mb-1">
                                <span>Total Item</span>
                                <span class="fw-semibold">0</span>
                            </div>

                            <hr class="my-2">

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">
                                    Grand Total
                                </span>
                                <span class="h5 mb-0 fw-bold text-primary">
                                    Rp0
                                </span>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- ACTIONS -->
                <hr class="mt-4">

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary">
                        Reset
                    </button>

                    <button type="button" class="btn btn-primary" disabled>
                        Simpan Invoice
                    </button>
                </div>

            </div>
        </div>
    </div>
</template>


<script setup>

</script>
