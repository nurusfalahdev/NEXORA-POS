<template>
    <div class="container">
        <!-- HEADER -->
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle flex-shrink-0"
                style="width: 65px; height: 65px; font-size: 30px; color: white;">
                <i class="bi bi-bag"></i>
            </div>

            <div>
                <h2 class="fw-bold mb-1" style="font-family: 'Poppins', 'Times New Roman', serif;">
                    Penjualan
                </h2>
                <p class="text-secondary mb-0">Input Transaksi Penjualan</p>
            </div>
        </div>

        <!-- INFORMASI PENJUALAN -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    Informasi Penjualan
                </h6>

                <div class="d-flex flex-row flex-wrap gap-3">

                    <!-- NOMOR NOTA -->
                    <div class="flex-grow-1" style="flex-basis: 0; min-width: 200px;">
                        <label class="form-label fw-semibold small">Nomor Nota</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-receipt text-primary"></i>
                            </span>
                            <input v-model="nomorNota" type="text" class="form-control" placeholder="Nomor nota"
                                readonly>
                        </div>
                    </div>

                    <!-- PELANGGAN -->
                    <div class="flex-grow-1" style="flex-basis: 0; min-width: 200px;">
                        <label class="form-label fw-semibold small">Pelanggan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-person-circle"></i>
                            </span>
                            <select v-model="customerId" class="form-control">
                                <option value="">PILIH PELANGGAN</option>
                                <option v-for="customer in customers" :key="customer.id" :value="customer.id">
                                    {{ customer.nama }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- TANGGAL -->
                    <div class="flex-grow-1" style="flex-basis: 0; min-width: 200px;">
                        <label class="form-label fw-semibold small">Tanggal</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-calendar-event text-primary"></i>
                            </span>
                            <input v-model="tanggal" type="date" class="form-control">
                        </div>
                    </div>

                    <!-- KETERANGAN -->
                    <div class="flex-grow-1" style="flex-basis: 0; min-width: 200px;">
                        <label class="form-label fw-semibold small">Keterangan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-chat-left-text text-primary"></i>
                            </span>
                            <select v-model="keterangan" class="form-control">
                                <option value="">Pilih keterangan</option>
                                <option value="Tunai/Transfer">Tunai/Transfer</option>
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
            <h5 style="color: white;" class="mb-0 text-white fw-bold">
                <i class="bi bi-box-seam me-2"></i>
                Data Barang
            </h5>
        </div>

        <!-- TABEL BARANG -->
        <div class="table-responsive border border-top-0 rounded-bottom">
            <table class="table table-bordered table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light text-center">
                    <tr>
                        <th class="py-3">Kode</th>
                        <th class="py-3">Nama Barang</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3">Qty</th>
                        <th class="py-3">Subtotal</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody class="small">
                    <tr v-for="(baris, index) in barisBarang" :key="index">
                        <td class="text-center">
                            <input type="text" v-model="baris.kode" class="form-control input-kode"
                                placeholder="Kode Barang" @change="cariProduk(index)" @keyup.enter="enterKode(index)">
                        </td>

                        <td class="fw-semibold">
                            <input type="text" class="form-control" :value="baris.produk?.nama || ''"
                                placeholder="Nama Barang" readonly>
                        </td>

                        <td>
                            <input type="text" class="form-control text-end" :value="formatRupiah(hargaProduk(baris))"
                                readonly>
                        </td>

                        <td>
                            <input type="number" min="1" class="form-control input-qty" v-model.number="baris.qty"
                                @keyup.enter="enterQty(index)" placeholder="Qty">
                        </td>

                        <td>
                            <input type="text" class="form-control text-end fw-bold"
                                :value="formatRupiah(subtotal(baris))" readonly>
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <!-- <button v-if="index === barisBarang.length - 1" type="button"
                                    class="btn btn-sm btn-primary" @click="tambahBaris">
                                    <i class="bi bi-plus-lg"></i>
                                </button> -->

                                <button type="button" class="btn btn-sm btn-solid theme-danger" title="Hapus"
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
            <div class="card border-0 shadow-sm rounded-3" style="width: 350px; max-width: 100%;">
                <div class="card-body p-3">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold text-secondary">
                            <i class="bi bi-box-seam text-primary me-2"></i>
                            Total Item
                        </span>
                        <span class="fw-bold">{{ totalItem }}</span>
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold fs-6">
                            <i class="bi bi-wallet me-2"></i>
                            Grand Total
                        </span>
                        <span class="fw-bold fs-4 text-primary">
                            {{ formatRupiah(grandTotal) }}
                        </span>
                    </div>
                </div>

                <!-- BUTTON -->
                <div class="card-footer bg-light d-flex justify-content-end gap-2 flex-wrap">
                    <button type="button" @click="resetInvoice" class="btn btn-outline theme-secondary"
                        :disabled="sedangSimpan">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </button>

                    <button type="button" @click="router.back()" class="btn btn-solid theme-danger">
                        <i class="bi bi-arrow-bar-left"></i>
                        Kembali
                    </button>

                    <button type="button" @click="simpanNota" class="btn btn-solid theme-primary"
                        :disabled="sedangSimpan">
                        <span v-if="sedangSimpan" class="spinner-border spinner-border-sm me-1"></span>
                        <i v-else class="bi bi-printer me-1"></i>
                        {{ sedangSimpan ? 'Menyimpan...' : 'Print' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, nextTick, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import Swal from 'sweetalert2';

const router = useRouter();

// API
const API_URL = 'http://localhost:8000/api';

// DATA
const customers = ref([]);
const dataProduk = ref([]);

const customerId = ref('');
const keterangan = ref('');

const loadingData = ref(false);
const sedangSimpan = ref(false);

// TANGGAL
const tanggal = ref(new Date().toISOString().slice(0, 10));

// NOMOR NOTA
const nomorNota = ref('');

const generateNota = () => {
    const now = new Date();

    const tahun = now.getFullYear();
    const bulan = String(now.getMonth() + 1).padStart(2, '0');
    const hari = String(now.getDate()).padStart(2, '0');
    const jam = String(now.getHours()).padStart(2, '0');
    const menit = String(now.getMinutes()).padStart(2, '0');
    const detik = String(now.getSeconds()).padStart(2, '0');

    nomorNota.value = `TGH-${tahun}${bulan}${hari}-${jam}${menit}${detik}`;
};

// AMBIL CUSTOMER
const getCustomer = async () => {
    loadingData.value = true;

    try {
        const response = await fetch(`${API_URL}/customer`);
        const hasil = await response.json();

        if (!response.ok) {
            throw new Error(hasil.message || 'Gagal mengambil data customer');
        }

        customers.value = hasil.data || [];

    } catch (error) {
        Swal.fire('Gagal', error.message, 'error');
    } finally {
        loadingData.value = false;
    }
};

// AMBIL PRODUK
const getProduk = async () => {
    loadingData.value = true;

    try {
        const response = await fetch(`${API_URL}/produk`);
        const hasil = await response.json();

        if (!response.ok) {
            throw new Error(hasil.message || 'Gagal mengambil data produk');
        }

        dataProduk.value = hasil.data || [];

    } catch (error) {
        Swal.fire('Gagal', error.message, 'error');
    } finally {
        loadingData.value = false;
    }
};

// BARIS BARANG
const barisBarang = ref([
    {
        kode: '',
        produk: null,
        qty: '',
    }
]);

// CARI PRODUK
const cariProduk = (index) => {
    const baris = barisBarang.value[index];
    const kode = baris.kode.trim().toLowerCase();

    if (!kode) {
        baris.produk = null;
        baris.qty = '';
        return;
    }

    // CEK DUPLIKAT
    const produkDuplikat = barisBarang.value.some((item, i) =>
        i !== index &&
        item.kode.trim().toLowerCase() === kode
    );

    if (produkDuplikat) {
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'DATA SUDAH ADA',
            showConfirmButton: false,
            timer: 1500,
        });

        baris.produk = null;
        baris.qty = '';
        return;
    }

    // CARI PRODUK
    baris.produk = dataProduk.value.find(
        produk => String(produk.kode).toLowerCase() === kode
    ) || null;

    if (baris.produk) {
        baris.qty = '';
    } else {
        baris.qty = '';

        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'DATA TIDAK DITEMUKAN',
            showConfirmButton: false,
            timer: 1500,
        });
    }
};

// ENTER KODE KE QTY
const enterKode = async (index) => {
    cariProduk(index);

    if (barisBarang.value[index]?.produk) {
        await nextTick();
        document.querySelectorAll('.input-qty')[index]?.focus();
    }
};

// ENTER QTY KE BARIS SELANJUTNYA
const enterQty = async (index) => {
    const baris = barisBarang.value[index];

    if (!baris.produk || Number(baris.qty) < 1) {
        return;
    }

    if (index === barisBarang.value.length - 1) {
        tambahBaris();
    }

    await nextTick();
    document.querySelectorAll('.input-kode')[index + 1]?.focus();
};

// HARGA PRODUK
const hargaProduk = (baris) => {
    return Number(
        baris.produk?.harga ??
        baris.produk?.Harga ??
        0
    ) || 0;
};

// TAMBAH BARIS
const tambahBaris = () => {
    const barisTerakhir = barisBarang.value[barisBarang.value.length - 1];

    if (!barisTerakhir.produk) {
        Swal.fire('Peringatan', 'Isi kode barang pada baris terakhir.', 'warning');
        return;
    }

    if (Number(barisTerakhir.qty) < 1) {
        Swal.fire('Peringatan', 'Jumlah barang minimal 1.', 'warning');
        return;
    }

    barisBarang.value.push({
        kode: '',
        produk: null,
        qty: '',
    });
};

// HAPUS BARIS
const hapusBaris = (index) => {
    if (barisBarang.value.length === 1) {
        barisBarang.value[0] = {
            kode: '',
            produk: null,
            qty: '',
        };
        return;
    }

    barisBarang.value.splice(index, 1);
};

// FORMAT RUPIAH
const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(Number(angka) || 0);
};

// SUBTOTAL
const subtotal = (baris) => {
    return hargaProduk(baris) * (Number(baris.qty) || 0);
};

// TOTAL ITEM
const totalItem = computed(() => {
    return barisBarang.value.reduce((total, baris) => {
        return total + (baris.produk ? Number(baris.qty) || 0 : 0);
    }, 0);
});

// GRAND TOTAL
const grandTotal = computed(() => {
    return barisBarang.value.reduce((total, baris) => {
        return total + subtotal(baris);
    }, 0);
});

// RESET INVOICE
const resetInvoice = async () => {
    const konfirmasi = await Swal.fire({
        title: 'Reset Invoice?',
        text: 'Semua data invoice akan dikosongkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Reset',
        cancelButtonText: 'Batal',
    });

    if (!konfirmasi.isConfirmed) return;

    customerId.value = '';
    keterangan.value = '';
    tanggal.value = new Date().toISOString().slice(0, 10);

    barisBarang.value = [
        {
            kode: '',
            produk: null,
            qty: '',
        }
    ];

    generateNota();

    Swal.fire({
        icon: 'success',
        title: 'Invoice berhasil direset',
        timer: 1200,
        showConfirmButton: false,
    });
};

// SIMPAN NOTA
const simpanNota = async () => {

    // VALIDASI CUSTOMER
    if (!customerId.value) {
        Swal.fire('Peringatan', 'Pilih pelanggan terlebih dahulu.', 'warning');
        return;
    }

    // VALIDASI KETERANGAN
    if (!keterangan.value) {
        Swal.fire('Peringatan', 'Pilih metode pembayaran terlebih dahulu.', 'warning');
        return;
    }

    // VALIDASI NOMOR NOTA
    if (!nomorNota.value) {
        generateNota();
    }

    // FILTER BARANG VALID
    const itemsValid = barisBarang.value.filter(baris =>
        baris.produk &&
        baris.produk.id &&
        Number(baris.qty) >= 1
    );

    if (itemsValid.length === 0) {
        Swal.fire('Peringatan', 'Masukkan barang terlebih dahulu.', 'warning');
        return;
    }

    if (itemsValid.length !== barisBarang.value.length) {
        Swal.fire('Peringatan', 'Periksa kembali kode barang dan qty.', 'warning');
        return;
    }

    try {
        sedangSimpan.value = true;

        // PAYLOAD KE LARAVEL
        const payload = {
            no_nota: nomorNota.value,
            tanggal: tanggal.value,
            customer_id: customerId.value,
            keterangan: keterangan.value,
            total: grandTotal.value,

            items: itemsValid.map(baris => ({
                product_id: baris.produk.id,
                kode: baris.produk.kode,
                qty: Number(baris.qty),
            })),
        };

        console.log('Payload dikirim:', payload);

        const response = await fetch(`${API_URL}/penjualan`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });

        const hasil = await response.json();

        console.log('STATUS RESPONSE:', response.status);
        console.log('HASIL RESPONSE API:', hasil);
        console.log('DATA RESPONSE:', hasil.data);


        if (!response.ok) {
            const pesanError = hasil.errors
                ? Object.values(hasil.errors).flat().join("\n")
                : hasil.error || hasil.message || 'Gagal menyimpan invoice';

            throw new Error(pesanError);
        }


        // AMBIL ID TAGIHAN DARI RESPONS API
        const idTagihan = hasil.data?.id ?? hasil.data?.tagihan?.id;

        if (!idTagihan) {
            throw new Error('ID tagihan tidak ditemukan dari respons API.');
        }

        // SIMPAN ID TAGIHAN
        sessionStorage.setItem('tagihanId', idTagihan);

        // NOTIFIKASI BERHASIL
        await Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: 'Invoice berhasil disimpan.',
            timer: 1500,
            showConfirmButton: false,
        });

        // ARAHKAN KE HALAMAN CETAK NOTA
        router.push({
            name: 'notaTagihan',
            params: {
                id: idTagihan
            }
        });

    } catch (error) {
        console.error('Error simpan invoice:', error);

        Swal.fire(
            'Gagal',
            error.message,
            'error'
        );

    } finally {
        sedangSimpan.value = false;
    }
};

// MOUNTED
onMounted(() => {
    getCustomer();
    getProduk();
    generateNota();
});
</script>

<style scoped>
.table-responsive {
    overflow-x: auto;
    width: 100%;
    max-width: 100%;
}

.table-responsive table {
    min-width: 850px;
}
</style>
