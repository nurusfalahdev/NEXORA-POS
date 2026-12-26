 <template>
    <div class="container-fluid w-100 my-3 px-3 px-lg-4">
        <div class="card shadow-sm border-0 w-100">
            <div class="card-body p-3 p-lg-4">
                <!-- HEADER -->
                <h1 class="h4 mb-1">📄 Nota / Invoice</h1>
                <p class="text-secondary small mb-4">
                    Form invoice dengan produk dinamis
                </p>

                <!-- HEADER INVOICE -->
                <div class="mb-4"
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap: 20px;">
                    <!-- KOLOM KIRI -->
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <label class="form-label fw-semibold small">
                                Nomor Nota (otomatis)
                            </label>

                            <input type="text" v-model="nomorNota" class="form-control"
                                placeholder="Nomor invoice otomatis" readonly />

                            <div class="form-text">
                                Nomor nota dibuat oleh sistem.
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-semibold small">
                                Tanggal
                            </label>

                            <input type="date" class="form-control" v-model="tanggal" />
                        </div>
                    </div>

                    <!-- KOLOM KANAN -->
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <label class="form-label fw-semibold small">
                                Nama Toko / Customer
                            </label>

                            <select v-model="customerId" class="form-control">
                                <option value="">
                                    Daftar Customer / Toko
                                </option>

                                <option v-for="customer in datacustomer" :key="customer.id" :value="customer.id">
                                    {{ customer.nama }}
                                </option>
                            </select>
                        </div>


                        <div class="mb-3 mt-5">
                            <label class="form-label fw-semibold">
                                Keterangan Pembayaran
                            </label>

                            <select class="form-control fw-semibold text-danger mt-1" v-model="keterangan">
                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="CASH">CASH</option>
                                <option value="TRANSFER">TRANSFER</option>
                                <option value="TRANSFER / CASH">TRANSFER / CASH(DEFAULT)</option>
                                <option value="BELUM BAYAR">BELUM BAYAR</option>
                            </select>

                            <div class="form-text">
                                Pilih metode pembayaran untuk nota.
                            </div>
                        </div>

                    </div>
                </div>

                <hr />

                <!-- PRODUK -->
                <h2 class="h6 fw-bold mb-3">
                    🛒 Produk yang Dikirim
                </h2>

                <!-- TABEL PRODUK -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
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
                            <tr v-for="(baris, index) in barisBarang" :key="index">
                                <!-- NOMOR -->
                                <td class="text-center">
                                    {{ index + 1 }}
                                </td>

                                <!-- KODE BARANG -->
                                <td>
                                    <input type="text" class="form-control form-control-sm input-kode"
                                        style="text-transform: uppercase" v-model="baris.kode" placeholder="Kode barang"
                                        @keyup.enter="enterKode(index)" @change="cariProduk(index)" />
                                </td>

                                <!-- NAMA BARANG -->
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        :value="baris.produk?.nama || baris.produk?.Nama || ''"
                                        placeholder="Nama barang" readonly />
                                </td>

                                <!-- HARGA -->
                                <td>
                                    <input type="text" class="form-control form-control-sm text-end"
                                        :value="formatRupiah(hargaProduk(baris))" readonly />
                                </td>

                                <!-- QTY -->
                                <td>
                                    <input type="number" min="1"
                                        class="form-control form-control-sm text-center input-qty"
                                        v-model.number="baris.qty" @keyup.enter="enterQty(index)" />
                                </td>

                                <!-- SUBTOTAL -->
                                <td class="text-end fw-semibold">
                                    {{ formatRupiah(subtotalBaris(baris)) }}
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">
                                    <button v-if="index === barisBarang.length - 1" type="button"
                                        class="btn btn-sm btn-primary" @click="tambahBaris">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>

                                    <button v-else type="button" class="btn btn-sm btn-danger"
                                        @click="hapusBaris(index)">
                                        <i class="bi bi-trash"></i>
                                    </button>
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

                                <span class="fw-semibold">
                                    {{ totalItem }}
                                </span>
                            </div>

                            <hr class="my-2" />

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">
                                    Grand Total
                                </span>

                                <span class="h5 mb-0 fw-bold text-primary">
                                    {{ formatRupiah(grandTotal) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ACTIONS -->
                <hr class="mt-4" />

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn-solid theme-inverse" @click="resetInvoice">
                        Reset
                    </button>

                    <button type="button" class="btn-solid theme-primary" @click="simpanInvoice"
                        :disabled="sedangSimpan">
                        {{ sedangSimpan ? "Menyimpan..." : "Simpan Invoice" }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from "vue";
import { useRouter } from "vue-router";
import Swal from "sweetalert2";

const router = useRouter();

// CUSTOMER
const customerId = ref("");
const datacustomer = ref([]);

const getCustomer = async () => {
    try {
        const response = await fetch(
            "http://localhost:8000/api/customer"
        );

        if (!response.ok) {
            throw new Error("Gagal mengambil data customer");
        }

        const hasil = await response.json();

        datacustomer.value = hasil.data || [];
    } catch (error) {
        console.error("Gagal mengambil data customer:", error);
    }
};

// TANGGAL DAN KETERANGAN
const tanggal = ref(new Date().toISOString().slice(0, 10));
const keterangan = ref("");

// NOMOR NOTA OTOMATIS
const nomorNota = ref("");

const generateNota = () => {
    const now = new Date();

    const tahun = now.getFullYear();
    const bulan = String(now.getMonth() + 1).padStart(2, "0");
    const hari = String(now.getDate()).padStart(2, "0");
    const jam = String(now.getHours()).padStart(2, "0");
    const menit = String(now.getMinutes()).padStart(2, "0");
    const detik = String(now.getSeconds()).padStart(2, "0");

    nomorNota.value = `INV-${tahun}${bulan}${hari}-${jam}${menit}${detik}`;
};

// PRODUK
const dataProduk = ref([]);

const getProduk = async () => {
    try {
        const response = await fetch(
            "http://localhost:8000/api/produk"
        );

        if (!response.ok) {
            throw new Error("Gagal mengambil data produk");
        }

        const hasil = await response.json();

        dataProduk.value = hasil.data || [];
    } catch (error) {
        console.error("Gagal mengambil data produk:", error);
    }
};

// BARIS INPUT BARANG
const barisBarang = ref([
    {
        kode: "",
        produk: null,
        qty: "",
    },
]);

// CARI PRODUK
const cariProduk = (index) => {
    const baris = barisBarang.value[index];

    if (!baris.kode.trim()) {
        baris.produk = null;
        return;
    }

    const kode = baris.kode.trim().toLowerCase();

    baris.produk =
        dataProduk.value.find(
            (produk) =>
                String(produk.kode ?? "").toLowerCase() === kode
        ) || null;

    if (baris.produk) {
        baris.qty = "";
    } else {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: "DATA TIDAK DITEMUKAN",
            showConfirmButton: false,
            timer: 1500,
        });
    }
};

// ENTER KODE -> PINDAH KE QTY
const enterKode = async (index) => {
    cariProduk(index);

    if (barisBarang.value[index].produk) {
        await nextTick();

        document.querySelectorAll(".input-qty")[index]?.focus();
    }
};

// ENTER QTY -> PINDAH KE KODE BARIS SELANJUTNYA
const enterQty = async (index) => {
    if (index === barisBarang.value.length - 1) {
        tambahBaris();
    }

    await nextTick();

    document.querySelectorAll(".input-kode")[index + 1]?.focus();
};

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

// FORMAT RUPIAH
const formatRupiah = (angka) => {
    const nilai = Number(angka) || 0;

    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
    }).format(nilai);
};

// SUBTOTAL BARIS
const subtotalBaris = (baris) => {
    const harga = hargaProduk(baris);
    const jumlah = Number(baris.qty) || 0;

    return harga * jumlah;
};

// TAMBAH BARIS
const tambahBaris = () => {
    const barisTerakhir =
        barisBarang.value[barisBarang.value.length - 1];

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
};



// HAPUS BARIS
const hapusBaris = (index) => {
    barisBarang.value.splice(index, 1);
};

// TOTAL ITEM
const totalItem = computed(() => {
    return barisBarang.value.reduce((total, baris) => {
        if (baris.produk) {
            return total + (Number(baris.qty) || 0);
        }

        return total;
    }, 0);
});

// GRAND TOTAL
const grandTotal = computed(() => {
    return barisBarang.value.reduce((total, baris) => {
        return total + subtotalBaris(baris);
    }, 0);
});

// RESET INVOICE
const resetInvoice = async () => {
    const konfirmasi = await Swal.fire({
        title: "Reset Invoice?",
        text: "Semua data invoice akan dikosongkan.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, Reset",
        cancelButtonText: "Batal",
    });

    if (konfirmasi.isConfirmed) {
        customerId.value = "";
        tanggal.value = new Date().toISOString().slice(0, 10);
        keterangan.value = "";

        barisBarang.value = [
            {
                kode: "",
                produk: null,
                qty: "",
            },
        ];

        generateNota();

        Swal.fire({
            icon: "success",
            title: "Invoice berhasil direset",
            timer: 1200,
            showConfirmButton: false,
        });
    }
};

// SIMPAN INVOICE
const sedangSimpan = ref(false);

const simpanInvoice = async () => {
    // VALIDASI CUSTOMER
    if (!customerId.value) {
        Swal.fire(
            "Peringatan",
            "Pilih toko terlebih dahulu",
            "warning"
        );

        return;
    }

    // VALIDASI NOMOR NOTA
    if (!nomorNota.value) {
        generateNota();
    }

    // VALIDASI BARANG
    const itemsValid = barisBarang.value.filter((baris) => {
        return (
            baris.produk &&
            baris.produk.id &&
            Number(baris.qty) >= 1
        );
    });

    const keteranganValid = keterangan.value.trim();
    if (!keteranganValid) {
        Swal.fire(
            "Peringatan",
            "Pilih metode pembayaran terlebih dahulu",
            "warning"
        );

        return;
    }

    if (itemsValid.length === 0) {
        Swal.fire(
            "Peringatan",
            "Masukkan barang terlebih dahulu",
            "warning"
        );

        return;
    }

    if (itemsValid.length !== barisBarang.value.length) {
        Swal.fire(
            "Peringatan",
            "Periksa kembali kode barang dan qty",
            "warning"
        );

        return;
    }

    try {
        sedangSimpan.value = true;

        const payload = {
            no_nota: nomorNota.value,
            tanggal: tanggal.value,
            customer_id: customerId.value,
            keterangan: keterangan.value,

            items: itemsValid.map((baris) => ({
                product_id: baris.produk.id,
                kode: baris.produk.kode,
                qty: Number(baris.qty),
            })),
        };

        const response = await fetch(
            "http://localhost:8000/api/kirim",
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                },
                body: JSON.stringify(payload),
            }
        );

        const hasil = await response.json();

        if (!response.ok) {
            const pesanError = hasil.errors
                ? Object.values(hasil.errors).flat().join("\n")
                : hasil.error || hasil.message;

            throw new Error(
                pesanError || "Gagal menyimpan invoice"
            );
        }

        // SIMPAN ID NOTA
        sessionStorage.setItem(
            "notaId",
            hasil.data.id
        );

        // BERHASIL
        await Swal.fire({
            icon: "success",
            title: "Berhasil",
            text: "Invoice berhasil disimpan",
            timer: 1500,
            showConfirmButton: false,
        });

        // PINDAH KE HALAMAN NOTA
        router.push("/nota");

    } catch (error) {
        Swal.fire(
            "Gagal",
            error.message,
            "error"
        );

        console.error("Error simpan invoice:", error);
    } finally {
        sedangSimpan.value = false;
    }
};



// LOAD DATA
onMounted(() => {
    generateNota();
    getCustomer();
    getProduk();
});
</script>