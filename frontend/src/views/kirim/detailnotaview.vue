<template>
    <div class="container-fluid py-4">

        <!-- HEADER -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Detail Nota</h4>
                <p class="text-secondary small mb-0">
                    Informasi lengkap mengenai transaksi pengiriman.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-solid theme-success" @click="kembali">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali
                </button>

                <button class="btn btn-solid theme-warning" @click="updateNota"
                    :disabled="loading || loadingData || !nota.customer_id">
                    <i class="bi bi-save me-2"></i>
                    {{ loading ? 'Menyimpan...' : 'Simpan Perubahan' }}
                </button>

                <button class="btn btn-solid theme-secondary" @click="cetak"
                    :disabled="loading || loadingData || !nota.customer_id">
                    <i class="bi bi-printer-fill me-2"></i>
                    Cetak Nota
                </button>
            </div>
        </div>

        <!-- INFORMASI NOTA -->
        <div class="d-flex flex-wrap gap-3 align-items-end">

            <!-- NOMOR NOTA -->
            <div class="flex-fill" style="min-width: 180px;">
                <label class="form-label small text-secondary">Nomor Nota</label>
                <input type="text" class="form-control" v-model="nota.no_nota" disabled>
            </div>

            <!-- TANGGAL -->
            <div class="flex-fill" style="min-width: 180px;">
                <label class="form-label small text-secondary">Tanggal Transaksi</label>
                <input type="date" class="form-control" v-model="nota.tanggal">
            </div>

            <!-- CUSTOMER -->
            <div class="flex-fill" style="min-width: 180px;">
                <label class="form-label small text-secondary">Pelanggan / Toko</label>
                <select class="form-control" v-model="nota.customer_id" :disabled="loadingData">
                    <option value="" disabled>Pilih Customer</option>
                    <option v-for="customer in customers" :key="customer.id" :value="customer.id">
                        {{ customer.nama }}
                    </option>
                </select>
            </div>

            <!-- KETERANGAN -->
            <div class="flex-fill" style="min-width: 180px;">
                <label class="form-label small text-secondary">Keterangan</label>
                <input type="text" class="form-control" v-model="nota.keterangan" disabled>
            </div>

            <!-- TOTAL -->
            <div class="flex-fill" style="min-width: 180px;">
                <label class="form-label small text-secondary">Total Transaksi</label>
                <input type="text" class="form-control" :value="formatRupiah(subtotal)" disabled>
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
                        Ubah produk, harga, atau jumlah transaksi.
                    </small>
                </div>

                <!-- LOADING -->
                <div v-if="loadingData" class="text-center py-4">
                    <div class="spinner-border text-primary"></div>
                    <p class="text-secondary small mt-2 mb-0">
                        Memuat data...
                    </p>
                </div>

                <!-- TABEL -->
                <div v-else class="table-responsive">
                    <table class="table table-hover table-bordered align-middle text-center mb-0">

                        <thead class="table-light">
                            <tr>
                                <th width="60">No</th>
                                <th width="150">Kode Produk</th>
                                <th class="text-start" style="min-width: 250px;">
                                    Nama Produk
                                </th>
                                <th width="180">Harga</th>
                                <th width="120">Jumlah</th>
                                <th width="180">Subtotal</th>
                                <th width="80">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="(item, index) in items" :key="index">
                                <td>{{ index + 1 }}</td>

                                <!-- Kode Produk -->
                                <td>
                                    <input type="text" class="form-control" v-model="item.kode"
                                        @input="cariProduk(item)" @keydown.enter.prevent="pindahKeQty(index)"
                                        :ref="el => inputKode[index] = el" placeholder="Kode produk" />
                                </td>

                                <!-- Nama Produk -->
                                <td>
                                    <input type="text" class="form-control" :value="item.product?.nama || ''" readonly>
                                </td>

                                <!-- Harga -->
                                <td>
                                    <input type="number" class="form-control" v-model.number="item.harga" readonly>
                                </td>

                                <!-- Jumlah -->
                                <td>
                                    <input type="number" class="form-control" v-model.number="item.qty" min="1"
                                        @keydown.enter.prevent="tambahBaris(index)" :ref="el => inputQty[index] = el" />
                                </td>

                                <!-- Subtotal -->
                                <td>
                                    {{ formatRupiah(hitungSubtotal(item)) }}
                                </td>

                                <!-- Aksi -->
                                <td>
                                    <button class="btn btn-danger btn-sm" @click="hapusItem(index)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- KOSONG -->
                            <tr v-if="items.length === 0">
                                <td colspan="7" class="text-secondary py-4">
                                    Tidak ada detail produk.
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <div class="small text-secondary mt-3">
                    <i class="bi bi-info-circle me-1"></i>
                    Perubahan produk saat ini hanya berlaku di tampilan dan belum tersimpan ke database.
                </div>

            </div>
        </div>

        <!-- RINGKASAN -->
        <div class="row justify-content-end mb-4">
            <div class="col-12 col-md-6 col-lg-4">

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">
                            Ringkasan Transaksi
                        </h6>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">
                                Total Produk
                            </span>

                            <span class="fw-semibold">
                                {{ totalProduk }} PCS
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">
                                Subtotal
                            </span>

                            <span class="fw-semibold">
                                {{ formatRupiah(subtotal) }}
                            </span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">
                                Total Akhir
                            </span>

                            <h5 class="fw-bold text-primary mb-0">
                                {{ formatRupiah(subtotal) }}
                            </h5>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted, computed, nextTick } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import Swal from 'sweetalert2';

const router = useRouter();
const route = useRoute();

const nota = ref({});
const items = ref([]);
const customers = ref([]);
const products = ref([]);

const loading = ref(false);
const loadingData = ref(false);

// URL API
const API_URL = 'http://localhost:8000/api';

const inputKode = ref([]);
const inputQty = ref([]);


const pindahKeQty = async (index) => {
    await nextTick();
    inputQty.value[index]?.focus();
};

const tambahBaris = async (index) => {
    const item = items.value[index];

    if (!item.product_id) {
        return;
    }

    if (!item.qty || item.qty <= 0) {
        return;
    }

    // Tambahkan satu baris baru
    items.value.push({
        kode: '',
        product_id: null,
        product: null,
        harga: 0,
        qty: 1
    });

    await nextTick();

    // Bersihkan referensi elemen lama yang tidak diperlukan
    inputKode.value[items.value.length - 1]?.focus();
};

const cariProduk = (item) => {
    const kode = String(item.kode || '').trim();

    const produk = products.value.find(
        p => String(p.kode).trim() === kode
    );

    if (produk) {
        item.product_id = produk.id;
        item.product = produk;

        // Mendukung harga dan Harga
        item.harga = Number(produk.harga ?? produk.Harga ?? 0);
    } else {
        item.product_id = null;
        item.product = null;
        item.harga = 0;
    }
};


// MENGAMBIL DETAIL NOTA
const getdata = async () => {
    loadingData.value = true;

    try {
        const response = await fetch(
            `${API_URL}/nota-items/${route.params.id}`
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || 'Gagal mengambil data nota');
        }

        nota.value = {
            ...hasil.data.nota,
            customer_id: hasil.data.nota.customer_id
        };

        items.value = (hasil.data.items || []).map(item => ({
            ...item,
            product_id: item.product_id || item.product?.id,
            harga: Number(item.harga || 0),
            qty: Number(item.qty || 1)
        }));

    } catch (error) {
        console.error('Gagal mengambil data nota:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: error.message
        });

    } finally {
        loadingData.value = false;
    }
};

// MENGAMBIL DATA CUSTOMER
const getCustomers = async () => {
    try {
        const response = await fetch(`${API_URL}/customer`);
        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || 'Gagal mengambil customer');
        }

        customers.value = hasil.data || [];

    } catch (error) {
        console.error('Gagal mengambil customer:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal mengambil customer',
            text: error.message
        });
    }
};

// MENGAMBIL DATA PRODUK
const getProducts = async () => {
    try {
        const response = await fetch(`${API_URL}/produk`);
        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || 'Gagal mengambil produk');
        }

        products.value = hasil.data || [];

    } catch (error) {
        console.error('Gagal mengambil produk:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal mengambil produk',
            text: error.message
        });
    }
};

// MENGUBAH PRODUK
const ubahProduk = (item) => {
    const produk = products.value.find(
        p => Number(p.id) === Number(item.product_id)
    );

    if (!produk) return;

    item.product = produk;
    item.kode = produk.kode;
    item.harga = Number(produk.harga || 0);
};

// MENGHITUNG SUBTOTAL ITEM
const hitungSubtotal = (item) => {
    return Number(item.harga || 0) * Number(item.qty || 0);
};

// MENGHAPUS PRODUK DARI TAMPILAN
const hapusItem = async (index) => {
    const konfirmasi = await Swal.fire({
        title: 'Hapus Produk?',
        text: 'Produk ini akan dihapus dari tampilan nota.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545'
    });

    if (konfirmasi.isConfirmed) {
        items.value.splice(index, 1);
    }
};

// FORMAT RUPIAH
const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(angka || 0);
};

// TOTAL PRODUK
const totalProduk = computed(() => {
    return items.value.reduce((total, item) => {
        return total + Number(item.qty || 0);
    }, 0);
});

// TOTAL TRANSAKSI
const subtotal = computed(() => {
    return items.value.reduce((total, item) => {
        return total + hitungSubtotal(item);
    }, 0);
});

// UPDATE NOTA

// UPDATE NOTA
const updateNota = async () => {

    if (!nota.value.customer_id) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Silakan pilih customer terlebih dahulu.'
        });
        return;
    }

    if (items.value.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: 'Minimal harus ada satu produk.'
        });
        return;
    }

    const konfirmasi = await Swal.fire({
        title: 'Simpan Perubahan?',
        text: 'Semua perubahan nota akan disimpan ke database.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#0d6efd'
    });

    if (!konfirmasi.isConfirmed) return;

    loading.value = true;

    try {

        // SUSUN DATA YANG DIKIRIM KE LARAVEL
        const data = {
            no_nota: nota.value.no_nota,
            tanggal: nota.value.tanggal,
            customer_id: nota.value.customer_id,
            keterangan: nota.value.keterangan || '',
            items: items.value.map(item => ({
                product_id: item.product_id,
                kode: item.kode,
                qty: Number(item.qty)
            }))
        };

        // VALIDASI PRODUK
        const produkTidakValid = data.items.some(item =>
            !item.product_id ||
            !item.kode ||
            !Number.isInteger(item.qty) ||
            item.qty < 1
        );

        if (produkTidakValid) {
            throw new Error(
                'Periksa kembali kode produk dan jumlah produk.'
            );
        }

        const response = await fetch(
            `${API_URL}/kirim/${route.params.id}`,
            {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            }
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            console.error('DETAIL ERROR API:', hasil);

            if (hasil.errors) {
                const pesan = Object.values(hasil.errors)
                    .flat()
                    .join('\n');

                throw new Error(pesan);
            }

            throw new Error(
                hasil.error || hasil.message || 'Gagal memperbarui nota'
            );
        }

        await getdata();

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Nota berhasil diperbarui ke database.',
            timer: 1800,
            showConfirmButton: false
        });

    } catch (error) {

        console.error('Gagal update nota:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan',
            text: error.message
        });

    } finally {
        loading.value = false;
    }
};


// CETAK NOTA
const cetak = () => {
    router.push(`/nota/${route.params.id}`);
};

// KEMBALI
const kembali = () => {
    router.back();
};

// LOAD DATA
onMounted(async () => {
    await Promise.all([
        getdata(),
        getCustomers(),
        getProducts()
    ]);
});
</script>
