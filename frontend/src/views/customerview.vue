<template>
    <div class="container py-4">
        <!-- Header -->
        <div class="d-flex align-items-center gap-3 mb-1">
            <i class="bi bi-person-fill fs-1"></i>
            <h3 class="fw-bold mb-0">Tambah Pelanggan</h3>
        </div>
        <p class="text-secondary mb-4">Masukkan data pelanggan baru dengan lengkap.</p>

        <!-- Informasi Pelanggan -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-person-lines-fill fs-4 text-primary"></i>
                    <h5 class="fw-bold mb-0">Informasi Pelanggan</h5>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <!-- Nama Lengkap -->
                    <div class="flex-fill" style="flex-basis: 45%;">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" id="nama" class="form-control" placeholder="Masukkan nama pelanggan...">
                        </div>
                    </div>

                    <!-- No Telepon -->
                    <div class="flex-fill" style="flex-basis: 45%;">
                        <label for="telepon" class="form-label fw-semibold">No. Telepon</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="tel" id="telepon" class="form-control" placeholder="Contoh: 081234567890">
                        </div>
                    </div>

                    <!-- Kode Toko -->
                    <div class="flex-fill" style="flex-basis: 45%;">
                        <label for="kode_toko" class="form-label fw-semibold">Kode Toko</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shop"></i></span>
                            <input type="text" id="kode_toko" class="form-control" placeholder="Masukkan kode toko...">
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="flex-fill" style="flex-basis: 45%;">
                        <label for="alamat" class="form-label fw-semibold">Alamat</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                            <textarea id="alamat" class="form-control" rows="2"
                                placeholder="Masukkan alamat pelanggan..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn-solid theme-secondary border">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </button>
                    <button type="button" class="btn-solid theme-primary">
                        <i class="bi bi-save me-1"></i> Simpan Pelanggan
                    </button>
                </div>
            </div>
            <hr class="my-4">
        </div>

        <!-- table customer -->
          <table class="table table-striped table-hover">
            <thead>
                <th>Nomor</th>
                <th>Nama Lengkap</th>
                <th>Kode Toko</th>
                <th>No Telp</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>1</td>
                    <td>1</td>
                    <td>1</td>
                    <td>1</td>
                    <td>
                        <button class="btn-solid theme-success">Edit</button>
                        <button class="btn-solid theme-danger">Hapus</button>
                    </td>
                </tr>
            </tbody>
          </table>
    </div>
</template>

<script setup>
</script>
