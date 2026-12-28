<template>
    <div class="container-fluid py-4">

        <!-- HEADER -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Detail Penjualan</h4>
                <p class="text-secondary small mb-0">
                    Informasi lengkap mengenai transaksi penjualan.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-solid theme-success" @click="kembali">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali
                </button>

                <button class="btn btn-solid theme-warning" @click="updateNota" :disabled="loading || loadingData">
                    <i class="bi bi-save me-2"></i>
                    {{ loading ? 'Menyimpan...' : 'Simpan Perubahan' }}
                </button>

            </div>
        </div>

        <!-- LOADING DATA -->
        <div v-if="loadingData" class="text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="text-secondary mt-2 mb-0">
                Memuat data penjualan...
            </p>
        </div>

        <template v-else>

            <!-- INFORMASI NOTA -->


            <div class="row g-3 align-items-end mb-4">

                <!-- NOMOR NOTA -->
                <div class="col">
                    <label class="form-label small text-secondary">Nomor Nota</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-receipt text-primary"></i>
                        </span>
                        <input type="text" class="form-control" v-model="nota.no_nota" disabled>
                    </div>
                </div>

                <!-- TANGGAL -->
                <div class="col">
                    <label class="form-label small text-secondary">Tanggal Transaksi</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-calendar-event text-primary"></i>
                        </span>
                        <input type="date" class="form-control" v-model="nota.tanggal">
                    </div>
                </div>

                <!-- CUSTOMER -->
                <div class="col">
                    <label class="form-label small text-secondary">Pelanggan / Toko</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-shop text-primary"></i>
                        </span>
                        <select class="form-control" v-model="nota.customer_id" :disabled="loading">
                            <option value="" disabled>Pilih Customer</option>
                            <option v-for="customer in customers" :key="customer.id" :value="String(customer.id)">
                                {{ customer.nama }}
                            </option>
                        </select>
                    </div>
                </div>

                <!-- KETERANGAN -->
                <div class="col">
                    <label class="form-label small text-secondary">Keterangan</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-wallet2 text-primary"></i>
                        </span>
                        <select class="form-control" v-model="nota.keterangan" :disabled="loading">
                            <option value="">Pilih keterangan</option>
                            <option value="Tunai/Transfer">Tunai/Transfer</option>
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="Panding">Panding</option>
                            <option value="Done">Done</option>
                        </select>
                    </div>
                </div>

                <!-- TOTAL -->
                <div class="col">
                    <label class="form-label small text-secondary">Total Transaksi</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-cash-stack text-success"></i>
                        </span>
                        <input type="text" class="form-control fw-semibold" :value="formatRupiah(subtotal)" disabled>
                    </div>
                </div>

            </div>



            <!-- DETAIL PRODUK -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <div>
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-box-seam me-2 text-primary"></i>
                                Detail Produk
                            </h5>
                            <small class="text-secondary">
                                Ubah kode produk atau jumlah transaksi.
                            </small>
                        </div>
                    </div>

                    <!-- TABEL -->
                    <div class="table-responsive">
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
                                <tr v-for="(item, index) in items" :key="item.rowId">
                                    <td>{{ index + 1 }}</td>

                                    <!-- KODE PRODUK -->
                                    <td>
                                        <input type="text" class="form-control" v-model="item.kode"
                                            @input="cariProduk(item)" @keydown.enter.prevent="pindahKeQty(index)"
                                            :ref="el => setInputKode(el, index)" placeholder="Kode produk"
                                            :disabled="loading">
                                    </td>

                                    <!-- NAMA PRODUK -->
                                    <td>
                                        <input type="text" class="form-control text-start"
                                            :value="item.product?.nama || ''" readonly>
                                    </td>

                                    <!-- HARGA -->
                                    <td>
                                        <input type="text" class="form-control text-end"
                                            :value="formatRupiah(item.harga)" readonly>
                                    </td>

                                    <!-- JUMLAH -->
                                    <td>
                                        <input type="number" class="form-control text-center" v-model.number="item.qty"
                                            min="1" @keydown.enter.prevent="tambahBaris(index)"
                                            :ref="el => setInputQty(el, index)" :disabled="loading">
                                    </td>

                                    <!-- SUBTOTAL -->
                                    <td class="fw-semibold">
                                        {{ formatRupiah(hitungSubtotal(item)) }}
                                    </td>

                                    <!-- AKSI -->
                                    <td>
                                        <button class="btn btn-danger btn-sm" @click="hapusItem(index)"
                                            :disabled="loading">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- DATA KOSONG -->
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
                        Perubahan akan tersimpan ke database setelah menekan
                        tombol Simpan Perubahan.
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

        </template>

    </div>
</template>

<script setup>
import { ref, onMounted, computed, nextTick } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import Swal from 'sweetalert2';

const router = useRouter();
const route = useRoute();

// DATA
const nota = ref({
    id: null,
    no_nota: '',
    tanggal: '',
    customer_id: '',
    keterangan: ''
});

const items = ref([]);
const customers = ref([]);
const products = ref([]);

const loading = ref(false);
const loadingData = ref(false);

const API_URL = 'http://localhost:8000/api';

// REFERENSI INPUT
const inputKode = ref([]);
const inputQty = ref([]);

let rowCounter = 0;

// MEMASANG REFERENSI INPUT KODE
const setInputKode = (el, index) => {
    if (el) {
        inputKode.value[index] = el;
    }
};

// MEMASANG REFERENSI INPUT QTY
const setInputQty = (el, index) => {
    if (el) {
        inputQty.value[index] = el;
    }
};

// MEMBUAT BARIS PRODUK
const buatBaris = (item = {}) => {
    return {
        rowId: ++rowCounter,
        kode: item.kode || '',
        product_id: item.product_id || item.product?.id || null,
        product: item.product || null,
        harga: Number(item.harga || 0),
        qty: Number(item.qty ?? 1)
    };
};

// PINDAH DARI KODE KE QTY
const pindahKeQty = async (index) => {
    await nextTick();

    inputQty.value[index]?.focus();
};

// TAMBAH BARIS PRODUK
const tambahBaris = async (index = null) => {

    // Jika dipanggil dari tombol Enter, validasi baris sebelumnya
    if (index !== null) {
        const item = items.value[index];

        if (!item.product_id) {
            Swal.fire({
                icon: 'warning',
                title: 'Produk Belum Dipilih',
                text: 'Masukkan kode produk yang benar.'
            });

            inputKode.value[index]?.focus();
            return;
        }

        if (!Number.isInteger(Number(item.qty)) || Number(item.qty) < 1) {
            Swal.fire({
                icon: 'warning',
                title: 'Jumlah Tidak Valid',
                text: 'Jumlah produk minimal 1.'
            });

            inputQty.value[index]?.focus();
            return;
        }
    }

    items.value.push(buatBaris({
        qty: 1
    }));

    await nextTick();

    const indexBaru = items.value.length - 1;
    inputKode.value[indexBaru]?.focus();
};

// CARI PRODUK BERDASARKAN KODE
const cariProduk = (item) => {
    const kode = String(item.kode || '').trim();

    const produk = products.value.find(
        p => String(p.kode || '').trim().toLowerCase() === kode.toLowerCase()
    );

    if (produk) {
        item.product_id = produk.id;
        item.product = produk;
        item.harga = Number(produk.harga ?? produk.Harga ?? 0);
    } else {
        item.product_id = null;
        item.product = null;
        item.harga = 0;
    }
};

// MENGAMBIL DETAIL PENJUALAN
const getdata = async () => {
    loadingData.value = true;

    try {
        const response = await fetch(
            `${API_URL}/penjualan-items/${route.params.id}`,
            {
                headers: {
                    Accept: 'application/json'
                }
            }
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(
                hasil.message || 'Gagal mengambil data penjualan.'
            );
        }

        const dataTagihan = hasil.data?.tagihan;

        if (!dataTagihan) {
            throw new Error('Data tagihan tidak ditemukan dalam respons API.');
        }

        // SIMPAN DATA NOTA
        nota.value = {
            id: dataTagihan.id,
            no_nota: dataTagihan.no_nota || '',
            tanggal: dataTagihan.tanggal || '',
            customer_id: String(dataTagihan.customer_id || ''),
            keterangan: dataTagihan.keterangan || ''
        };

        // SIMPAN DETAIL PRODUK
        items.value = (hasil.data.items || []).map(item => {
            const produk = item.product || null;

            return buatBaris({
                ...item,
                product: produk,
                product_id: item.product_id || produk?.id,
                harga: Number(item.harga || 0),
                qty: Number(item.qty ?? 1)
            });
        });

    } catch (error) {
        console.error('Gagal mengambil data penjualan:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal Memuat Data',
            text: error.message
        });

    } finally {
        loadingData.value = false;
    }
};

// MENGAMBIL DATA CUSTOMER
const getCustomers = async () => {
    try {
        const response = await fetch(`${API_URL}/customer`, {
            headers: {
                Accept: 'application/json'
            }
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(
                hasil.message || 'Gagal mengambil data customer.'
            );
        }

        customers.value = hasil.data || [];

    } catch (error) {
        console.error('Gagal mengambil customer:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal Mengambil Customer',
            text: error.message
        });
    }
};

// MENGAMBIL DATA PRODUK
const getProducts = async () => {
    try {
        const response = await fetch(`${API_URL}/produk`, {
            headers: {
                Accept: 'application/json'
            }
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(
                hasil.message || 'Gagal mengambil data produk.'
            );
        }

        products.value = hasil.data || [];

    } catch (error) {
        console.error('Gagal mengambil produk:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal Mengambil Produk',
            text: error.message
        });
    }
};

// HITUNG SUBTOTAL ITEM
const hitungSubtotal = (item) => {
    return Number(item.harga || 0) * Number(item.qty || 0);
};

// HAPUS PRODUK
const hapusItem = async (index) => {
    const konfirmasi = await Swal.fire({
        title: 'Hapus Produk?',
        text: 'Produk ini akan dihapus dari detail transaksi.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545'
    });

    if (konfirmasi.isConfirmed) {
        items.value.splice(index, 1);

        await nextTick();

        if (items.value.length > 0) {
            const indexFokus = Math.min(index, items.value.length - 1);
            inputKode.value[indexFokus]?.focus();
        }
    }
};

// FORMAT RUPIAH
const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(Number(angka) || 0);
};

// TOTAL PRODUK
const totalProduk = computed(() => {
    return items.value.reduce((total, item) => {
        return total + (Number(item.qty) || 0);
    }, 0);
});

// TOTAL TRANSAKSI
const subtotal = computed(() => {
    return items.value.reduce((total, item) => {
        return total + hitungSubtotal(item);
    }, 0);
});

// UPDATE NOTA PENJUALAN
const updateNota = async () => {

    if (!nota.value.customer_id) {
        Swal.fire({
            icon: 'warning',
            title: 'Customer Belum Dipilih',
            text: 'Silakan pilih customer terlebih dahulu.'
        });
        return;
    }

    if (!nota.value.tanggal) {
        Swal.fire({
            icon: 'warning',
            title: 'Tanggal Belum Diisi',
            text: 'Silakan isi tanggal transaksi.'
        });
        return;
    }

    if (!nota.value.keterangan) {
        Swal.fire({
            icon: 'warning',
            title: 'Keterangan Belum Dipilih',
            text: 'Silakan pilih keterangan transaksi.'
        });
        return;
    }

    if (items.value.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Detail Produk Kosong',
            text: 'Minimal harus ada satu produk.'
        });
        return;
    }

    const produkTidakValid = items.value.some(item =>
        !item.product_id ||
        !item.kode ||
        !Number.isInteger(Number(item.qty)) ||
        Number(item.qty) < 1
    );

    if (produkTidakValid) {
        Swal.fire({
            icon: 'warning',
            title: 'Data Produk Tidak Valid',
            text: 'Periksa kembali kode produk dan jumlah produk.'
        });
        return;
    }

    const konfirmasi = await Swal.fire({
        title: 'Simpan dan Cetak Nota?',
        text: 'Perubahan akan disimpan dan halaman akan diarahkan ke cetak nota.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Simpan & Cetak',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#0d6efd'
    });

    if (!konfirmasi.isConfirmed) return;

    loading.value = true;

    try {
        const data = {
            no_nota: nota.value.no_nota,
            tanggal: nota.value.tanggal,
            customer_id: nota.value.customer_id,
            keterangan: nota.value.keterangan,
            total: subtotal.value,

            items: items.value.map(item => ({
                product_id: item.product_id,
                kode: item.kode,
                qty: Number(item.qty)
            }))
        };

        const response = await fetch(
            `${API_URL}/penjualan/${route.params.id}`,
            {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json'
                },
                body: JSON.stringify(data)
            }
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            if (hasil.errors) {
                throw new Error(
                    Object.values(hasil.errors).flat().join('\n')
                );
            }

            throw new Error(
                hasil.error ||
                hasil.message ||
                'Gagal memperbarui penjualan.'
            );
        }

        // TAMPILKAN NOTIFIKASI BERHASIL
        await Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data penjualan berhasil diperbarui.',
            timer: 1500,
            showConfirmButton: false
        });

        // LANGSUNG KE HALAMAN CETAK
        router.push(`/notaTagihan/${route.params.id}`);

    } catch (error) {
        console.error('Gagal update penjualan:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan',
            text: error.message
        });

    } finally {
        loading.value = false;
    }
};


// CETAK NOTA PENJUALAN
const cetak = () => {
    router.push({
        name: 'notaTagihan',
        params: {
            id: route.params.id
        }
    });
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
