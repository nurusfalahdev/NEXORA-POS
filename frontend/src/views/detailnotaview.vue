<template>
    <div class="container-fluid py-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Detail Nota</h4>
                <p class="text-secondary small mb-0">
                    Informasi lengkap mengenai transaksi pengiriman.
                </p>
            </div>

            <button class="btn btn-solid theme-success" @click="kembali">
                <i class="bi bi-arrow-left me-2"></i>
                Kembali
            </button>
        </div>

        <!-- INFORMASI UTAMA -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-receipt text-primary me-2"></i>
                            Informasi Nota
                        </h5>
                        <small class="text-secondary">
                            Informasi identitas dan transaksi nota
                        </small>
                    </div>

                    <span class="badge bg-success-subtle text-success px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>
                        Selesai
                    </span>
                </div>

                <div class="d-flex flex-wrap gap-4">

                    <div class="flex-fill">
                        <small class="text-secondary d-block mb-2">Nomor Nota</small>
                        <h6 class="fw-bold mb-0">{{ nota.no_nota || '-' }}</h6>
                    </div>

                    <div class="flex-fill">
                        <small class="text-secondary d-block mb-2">Tanggal Transaksi</small>
                        <h6 class="fw-bold mb-0">{{ nota.tanggal || '-' }}</h6>
                    </div>

                    <div class="flex-fill">
                        <small class="text-secondary d-block mb-2">Pelanggan / Toko</small>
                        <h6 class="fw-bold mb-0">
                            {{ nota.customer?.nama || '-' }}
                        </h6>
                    </div>

                    <div class="flex-fill">
                        <small class="text-secondary d-block mb-2">Keterangan</small>
                        <h6 class="fw-bold mb-0">{{ nota.keterangan || '-' }}</h6>
                    </div>

                    <div class="flex-fill">
                        <small class="text-secondary d-block mb-2">Total Transaksi</small>
                        <h5 class="fw-bold text-primary mb-0">
                            {{ formatRupiah(nota.total) }}
                        </h5>
                    </div>

                </div>
            </div>
        </div>

        <!-- DETAIL PRODUK -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <div class="mb-4">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-box-seam me-2 text-primary"></i>
                        Detail Produk
                    </h5>
                    <small class="text-secondary">
                        Daftar produk dalam transaksi ini
                    </small>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle text-center mb-0 table-striped">
                        <thead class="table-light">
                            <tr>
                                <th width="60">No</th>
                                <th class="text-start">Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="(item, index) in items" :key="item.id">
                                <td>{{ index + 1 }}</td>
                                <td class="text-start fw-semibold">
                                    {{ item.product?.nama || '-' }}
                                </td>
                                <td>{{ formatRupiah(item.product?.Harga) }}</td>
                                <td>{{ item.qty }}</td>
                                <td class="fw-semibold">{{ formatRupiah(item.subtotal) }}</td>
                            </tr>


                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <!-- RINGKASAN -->
        <div class="row justify-content-end mb-4">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">Ringkasan Transaksi</h6>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Total Produk</span>
                            <span class="fw-semibold">{{ totalProduk }} PCS</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Subtotal</span>
                            <span class="fw-semibold">{{ formatRupiah(subtotal) }}</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Total Akhir</span>
                            <h5 class="fw-bold text-primary mb-0">
                                {{ formatRupiah(nota.total) }}
                            </h5>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</template>



<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';

const nota = ref({});
const items = ref([]);

const router = useRouter();
const route = useRoute();

const loading = ref(false);

const getdata = async () => {
    try {
        const response = await fetch(
            `http://localhost:8000/api/nota-items/${route.params.id}`
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || 'Gagal mengambil data nota');
        }

        nota.value = hasil.data.nota;
        items.value = hasil.data.items;

        console.log('Data Nota:', nota.value);
        console.log('Detail Produk:', items.value);

    } catch (error) {
        console.error('Gagal mengambil data nota:', error);
    }
};

// Format Rupiah
const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(angka || 0);
};

// Menghitung jumlah seluruh produk
const totalProduk = computed(() => {
    return items.value.reduce((total, item) => {
        return total + Number(item.qty || 0);
    }, 0);
});

// Menghitung subtotal seluruh produk
const subtotal = computed(() => {
    return items.value.reduce((total, item) => {
        return total + Number(item.subtotal || 0);
    }, 0);
});

const kembali = () => {
    router.back();
};

onMounted(() => {
    getdata();
});
</script>
