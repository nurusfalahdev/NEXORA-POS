<template>
    <div class="container">
        <div class="d-flex align-items-center gap-3 mb-4">

            <!-- ICON -->
            <div class="d-flex align-items-center justify-content-center 
                bg-primary rounded-circle  flex-shrink-0"
                style="width: 65px; height: 65px; font-size: 30px; color: white;">
                <i class="bi bi-bag"></i>
            </div>

            <!-- TEXT -->
            <div>
                <h2 class="fw-bold mb-1" style="font-family: 'Poppins', 'Times New Roman', serif;">
                    Penjualan
                </h2>

                <p class="text-secondary mb-0">
                    Input Transaksi Penjualan
                </p>
            </div>
        </div>
        <!-- INFORMASI PENJUALAN -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">

                <h6 class="fw-bold mb-4">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    Informasi Penjualan
                </h6>

                <!-- INPUT SEJAJAR -->
                <div class="d-flex flex-row flex-wrap gap-3">

                    <!-- NOMOR NOTA -->
                    <div class="flex-grow-1" style="flex-basis: 0; min-width: 200px;">
                        <label for="nota" class="form-label fw-semibold small">
                            Nomor Nota
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-receipt text-primary"></i>
                            </span>
                            <input v-model="nomorNota" type="text" class="form-control" id="nota"
                                placeholder="Nomor nota">
                        </div>
                    </div>

                    <!-- produk TOKO -->
                    <div class="flex-grow-1" style="flex-basis: 0; min-width: 200px;">
                        <label for="nama-toko" class="form-label fw-semibold small">
                            Pelanggan
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-person-circle"></i>
                            </span>
                            <select class="form-control" id="nama-toko">
                                <option value="">
                                    PILIH PELANGGAN
                                </option>
                                <option v-for="customer in customers" :key="customer.id" :value="customer.id">
                                    {{ customer.nama }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- TANGGAL -->
                    <div class="flex-grow-1" style="flex-basis: 0; min-width: 200px;">
                        <label for="tanggal" class="form-label fw-semibold small">
                            Tanggal
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-calendar-event text-primary"></i>
                            </span>
                            <input v-model="tanggal" type="date" class="form-control" id="tanggal">
                        </div>
                    </div>

                    <!-- KETERANGAN -->
                    <div class="flex-grow-1" style="flex-basis: 0; min-width: 200px;">
                        <label for="keterangan" class="form-label fw-semibold small">
                            Keterangan
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-chat-left-text text-primary"></i>
                            </span>
                            <select class="form-control" id="keterangan">
                                <option value="">Pilih keterangan</option>
                                <option value="Tunai/Transfer">Tunai/Transfer (default)</option>
                                <option value="Tunai">Tunai</option>
                                <option value="Transfer">Transfer</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- HEADER TABEL -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 bg-accent p-3 rounded-top">

            <h5 class="mb-0 text-white fw-bold" style="color: white;">
                <i class="bi bi-box-seam me-2"></i>
                Data Barang
            </h5>
        </div>
        <!-- table  -->
        <div class="table-responsive border border-top-0 rounded-bottom">

            <table class="table table-bordered table-hover align-middle mb-0 text-nowrap">

                <thead class="table-light text-center">
                    <tr>
                        <th class="py-3">Kode </th>
                        <th class="py-3">Nama Barang</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3">Qty</th>
                        <th class="py-3">Subtotal</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody class="small">
                    <tr v-for="(barisBarang, index) in barisBarang" :key="index">
                        <td class="text-center">
                            <input type="text" v-model="barisBarang.kode" class="form-control input-kode"
                                placeholder="Kode Barang" @change="cariProduk(index)" @keyup.enter="enterKode(index)">
                        </td>
                        <td class="fw-semibold">
                            <input type="text" class="form-control" :value="barisBarang.produk?.nama"
                                placeholder="Nama Barang" readonly>
                        </td>
                        <td class="text-center">
                            <input type="text" class="form-control" :value="formatRupiah(hargaProduk(barisBarang))"
                                placeholder="Harga Barang" readonly>
                        </td>
                        <td>
                            <input type="text" class="form-control input-qty" v-model.number="barisBarang.qty"
                                @keyup.enter="enterQty(index)" placeholder="Qty">
                        </td>
                        <td class="text-end fw-bold">
                            <!-- {{ formatRupiah(subtotal(barisBarang)) }} -->
                            <input type="text" class="form-control" :value="formatRupiah(subtotal(barisBarang))">
                        </td>
                        <td class="text-canter">
                            <div class="d-flex justify-content-center gap-1">
                                <button v-if="index === barisBarang.length - 1" type="button"
                                    class="btn btn-sm btn-solid theme-primary" @click="tambahBaris">
                                    <i class="bi bi-plus-lg"></i>
                                </button>


                                <button type="button" class="btn btn-solid theme-danger btn-sm" title="Hapus"
                                    @click="hapusBaris(index)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>

        <!-- GRAND TOTAL -->
        <div class="d-flex justify-content-end mt-3">
            <div class="card border-0 shadow-sm rounded-3 bg-secondary" style="width: 350px;">

                <div class="card-body p-3">

                    <!-- TOTAL ITEM -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold text-secondary">
                            <i class="bi bi-box-seam text-primary me-2"></i>
                            Total Item
                        </span>
                        <span class="fw-bold">
                            {{ totalItem }}
                        </span>
                    </div>

                    <hr class="my-2">

                    <!-- GRAND TOTAL -->
                    <div class="d-flex justify-content-between align-items-center ">
                        <span class="fw-bold fs-6">
                            <i class="bi bi-wallet me-2"></i>
                            Grand Total
                        </span>
                        <span class="fw-bold fs-4 text-primary">
                            {{ formatRupiah(grandTotal) }}
                        </span>
                    </div>
                </div>

                <!-- button action -->
                <div class="card-footer bg-light d-flex justify-content-end gap-2">

                    <button class="btn btn-outline theme-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </button>

                    <button class="btn btn-solid theme-danger">
                        <i class="bi bi-arrow-bar-left"></i>
                        Kembali
                    </button>

                    <button class="btn btn-solid theme-primary">
                        <i class="bi bi-printer"></i>
                        Print
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, nextTick, onMounted, ref } from 'vue';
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

// api
const API_URL = 'http://localhost:8000/api';
const inputKode = ref([]);
const inputqty = ref([]);

// TANGGAL
const tanggal = ref(new Date().toISOString().slice(0, 10));
// generate nomor nota
const nomorNota = ref('');

const generateNota = () => {
    const now = new Date();
    const tahun = now.getFullYear();
    const bulan = String(now.getMonth() + 1).padStart(2, '0');
    const hari = String(now.getDate()).padStart(2, '0'); //maksud nya ini untuk mengambil tanggal sekarang panjang nya 2 digit di mulai dari 0 misal tanggal 1 maka akan menjadi 01
    const jam = String(now.getHours()).padStart(2, '0');
    const menit = String(now.getMinutes()).padStart(2, '0');
    const detik = String(now.getSeconds()).padStart(2, '0');

    nomorNota.value = `TGH-${tahun}${bulan}${hari}-${jam}${menit}${detik}`;
}

const getCustomer = async () => {
    loadingData.value = true;
    try {
        const response = await fetch(`${API_URL}/customer`);
        const hasil = await response.json();

        if (!response.ok) {
            throw new Error('Failed to fetch customer data');
        }

        customers.value = hasil.data;
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Terjadi kesalahan saat mengambil data customer.',
        });
    } finally {
        loadingData.value = false;
    }
};

const dataProduk = ref([]);

const getProduk = async () => {
    loadingData.value = true;
    try {
        const response = await fetch(`${API_URL}/produk`);
        const hasil = await response.json();

        if (!response.ok) {
            throw new Error('Failed to fetch product data');
        }

        dataProduk.value = hasil.data || [];
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Terjadi kesalahan saat mengambil data produk.',
        });
    } finally {
        loadingData.value = false;
    }
}

const barisBarang = ref([
    {
        kode: '',
        produk: null,
        qty: "",
    }
]);

const cariProduk = (index) => {
    const baris = barisBarang.value[index];
    const kode = baris.kode.trim().toLowerCase();

    // cek produk duplikat berdasarkan kode
    const produkDuplikat = barisBarang.value.some((item, i) => i !== index && item.kode.trim().toLowerCase() === kode);

    // wajib kode
    const wajibKode = baris.kode.trim().toLowerCase();

    if (!wajibKode) {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: "Harap Isi kode",
            showConfirmButton: false,
            timer: 1500,
        });
    }


    if (produkDuplikat) {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: "DATA SUDAH ADA",
            showConfirmButton: false,
            timer: 1500,
        });
        baris.produk = null;
        return;
    }

    if (!baris.kode.trim()) {
        baris.produk = null;
        return;
    }


    baris.produk = dataProduk.value.find(produk => String(produk.kode).toLowerCase() === kode) || null;

    // jika produk barang ditemukan, maka qty akan dikosongkan, jika tidak ditemukan maka akan menampilkan alert
    if (baris.produk) {
        baris.qty = '';
    } else {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: "DATA TIDAK DITEMUKAN",
            showConfirmButton: false,
            timer: 1500,
        });
    }
}

// ENTER KODE -> PINDAH KE QTY
const enterKode = async (index) => {
    cariProduk(index);

    if (barisBarang.value[index].produk) {
        await nextTick();

        document.querySelectorAll('.input-qty')[index]?.focus();
    }
}
// ENTER QTY -> PINDAH KE KODE BARIS SELANJUTNYA
const enterQty = async (index) => {
    if (index === barisBarang.value.length - 1) {
        tambahBaris();
    }

    await nextTick();
    document.querySelectorAll('.input-kode')[index + 1]?.focus();
}

// HARGA PRODUK
const hargaProduk = (baris) => {
    return (
        Number(
            baris.produk?.harga ??
            baris.produk?.Harga ??
            0
        ) || 0
    );
};

const tambahBaris = () => {
    const barisTerakhir = barisBarang.value[barisBarang.value.length - 1];
    if (!barisTerakhir.produk) {
        Swal.fire({
            icon: "warning",
            title: "Pilih produk terlebih dahulu",
            text: "Isi kode barang pada baris terakhir.",
        });

        return;
    }

    if (Number(barisTerakhir.qty) < 1) {
        Swal.fire({
            icon: "warning",
            title: "Qty tidak valid",
            text: "Jumlah barang minimal 1.",
        });

        return;
    }

    barisBarang.value.push({
        kode: "",
        produk: null,
        qty: "",
    });
}

// HAPUS BARIS
const hapusBaris = (index) => {
    barisBarang.value.splice(index, 1);
};

// FORMAT RUPIAH
const formatRupiah = (angka) => {
    const nilai = Number(angka) || 0;

    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
    }).format(nilai);
};

// total item
const totalItem = computed(() => {
    return barisBarang.value.reduce((total, baris) => {
        if (baris.produk) {
            return total + (Number(baris.qty) || 0);
        }
        return total;
    }, 0);
})

// subtoal
const subtotal = (baris) => {
    const harga = hargaProduk(baris);
    const jumlah = Number(baris.qty) || 0;
    return harga * jumlah
}

// grand total
const grandTotal = computed(() => {
    return barisBarang.value.reduce((total, baris) => {
        return total + subtotal(baris);
    }, 0)
});


onMounted(() => {
    getCustomer();
    generateNota();
    getProduk();
});
</script>

<style scoped>
.table-responsive {
    overflow-x: auto;
    width: 100%;
}
</style>