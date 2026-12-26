<template>
    <div class="container-fluid py-4">

        <!-- HEADER HALAMAN -->
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <h4 class="fw-bold mb-1">Nota Tagihan</h4>
                <p class="text-secondary mb-0 small">
                    Pratinjau nota transaksi
                </p>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-solid theme-inverse" @click="router.back()">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali
                </button>

                <button class="btn btn-solid theme-accent" @click="cetakNota" :disabled="!invoice || loading">
                    <i class="bi bi-printer me-2"></i>
                    Print
                </button>
            </div>
        </div>

        <!-- LOADING -->
        <div v-if="loading" class="text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="text-secondary mt-2">Memuat data tagihan...</p>
        </div>

        <!-- NOTA -->
        <div v-else-if="invoice" class="nota-wrapper">
            <div id="nota-cetak">

                <!-- HEADER TOKO -->
                <div class="nota-header">
                    <div>
                        <h2 class="fw-bold mb-1">SUUR LEMOEN</h2>
                        <div class="fw-bold">NOTA / INVOICE</div>

                        <div class="text-muted small mt-2">
                            Alamat: {{ namaPelanggan }}
                        </div>

                        <div class="text-muted small">
                            Telepon: {{ teleponPelanggan }}
                        </div>
                    </div>

                    <div class="nota-identitas">
                        <table>
                            <tbody>
                                <tr>
                                    <td>No. Nota</td>
                                    <td class="px-2">:</td>
                                    <td class="fw-bold">{{ nomorNota }}</td>
                                </tr>

                                <tr>
                                    <td>Tanggal</td>
                                    <td class="px-2">:</td>
                                    <td>{{ tanggalNota }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr class="nota-divider">

                <!-- INFORMASI PELANGGAN -->
                <div class="nota-pelanggan">
                    <div class="fw-bold mb-1">Kepada Yth.</div>

                    <div class="fs-6 fw-bold">
                        {{ namaPelanggan }}
                    </div>

                    <div>{{ alamatPelanggan }}</div>

                    <div>{{ teleponPelanggan }}</div>
                </div>

                <!-- TABEL BARANG -->
                <div class="tabel">
                    <table class="table text-ceter nota-table mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Barang</th>
                                <th width="12%">Qty</th>
                                <th width="18%">Harga</th>
                                <th width="20%">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="(barang, index) in daftarBarang" :key="index">
                                <td class="text-center">
                                    {{ index + 1 }}
                                </td>

                                <td class="text-center">
                                    {{ barang.nama || "-" }}
                                </td>

                                <td class="text-center">
                                    {{ barang.qty }}
                                </td>

                                <td class="text-center">
                                    {{ formatRupiah(barang.harga) }}
                                </td>

                                <td class="text-center">
                                    {{ formatRupiah(barang.subtotal) }}
                                </td>
                            </tr>

                            <tr v-if="daftarBarang.length === 0">
                                <td colspan="5" class="text-center py-3">
                                    Tidak ada detail barang.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- KETERANGAN DAN TOTAL -->
                <div class="row mt-3">
                    <div class="col-7">
                        <div class="fw-bold mb-1">Keterangan:</div>

                        <div class="keterangan">
                            <p class="mb-1">
                                {{ invoice.keterangan || "-" }}
                            </p>

                            <div v-if="grandTotal >= 1000000">
                                <p class="mb-1">KIRIM KE REKENING BERIKUT</p>
                                <p>6965229438 (BCA, Frendy Setiawan)</p>
                            </div>

                            <div v-else>
                                <p class="mb-1">CASH / KIRIM KE REKENING BERIKUT</p>
                                <p>6965229438 (BCA, Frendy Setiawan)</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-5">
                        <table class="table table-sm nota-total mb-0">
                            <tbody>
                                <tr>
                                    <td>Total Item</td>
                                    <td class="text-end">
                                        {{ totalItem }}
                                    </td>
                                </tr>

                                <tr class="grand-total">
                                    <td>GRAND TOTAL</td>
                                    <td class="text-end">
                                        {{ formatRupiah(grandTotal) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TANDA TANGAN -->
                <div class="row text-center tanda-tangan">
                    <div class="col-6">
                        Pengirim,
                        <div class="tt-space"></div>
                        <div>(................................)</div>
                    </div>

                    <div class="col-6">
                        Penerima,
                        <div class="tt-space"></div>
                        <div>(................................)</div>
                    </div>
                </div>

                <!-- FOOTER -->
                <div class="nota-footer text-center">
                    Terima kasih atas kepercayaan Anda.
                </div>

            </div>
        </div>

        <!-- DATA TIDAK DITEMUKAN -->
        <div v-else class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ errorMessage || "Data tagihan tidak ditemukan." }}
        </div>

    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";

const route = useRoute();
const router = useRouter();

const API_URL = "http://localhost:8000/api";

const invoice = ref(null);
const loading = ref(false);
const errorMessage = ref("");

// ID TAGIHAN
const tagihanId = computed(() => {
    return route.params.id || sessionStorage.getItem("tagihanId");
});

// MENGAMBIL DATA TAGIHAN
const getData = async () => {
    try {
        loading.value = true;
        errorMessage.value = "";
        invoice.value = null;

        if (!tagihanId.value) {
            throw new Error("ID tagihan tidak ditemukan.");
        }

        const response = await fetch(
            `${API_URL}/penjualan-items/${tagihanId.value}`,
            {
                headers: {
                    Accept: "application/json"
                }
            }
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(
                hasil.message || "Gagal mengambil data tagihan."
            );
        }

        const tagihan = hasil.data.tagihan;
        const items = hasil.data.items;

        if (!tagihan) {
            throw new Error("Informasi tagihan tidak ditemukan.");
        }

        if (!Array.isArray(items)) {
            throw new Error("Format detail barang tidak sesuai.");
        }

        // SUSUN DATA TAGIHAN
        invoice.value = {
            id: tagihan.id,
            no_nota: tagihan.no_nota,
            tanggal: tagihan.tanggal,
            keterangan: tagihan.keterangan,
            total: Number(tagihan.total) || 0,

            customer: {
                nama:
                    tagihan.customer?.nama ||
                    tagihan.customer?.nama_toko ||
                    "-",

                alamat: tagihan.customer?.alamat || "",

                telepon:
                    tagihan.customer?.no_tlp ||
                    tagihan.customer?.no ||
                    tagihan.customer?.telepon ||
                    "-"
            },

            barang: items.map(item => ({
                kode: item.kode || item.product?.kode || "-",

                nama:
                    item.product?.nama ||
                    item.nama ||
                    "-",

                qty: Number(item.qty) || 0,

                harga: Number(item.harga) || 0,

                subtotal: Number(item.subtotal) || 0
            }))
        };

    } catch (error) {
        console.error("Gagal mengambil tagihan:", error);
        errorMessage.value = error.message;

    } finally {
        loading.value = false;
    }
};

// INFORMASI NOTA
const nomorNota = computed(() => {
    return invoice.value?.no_nota || "-";
});

const namaPelanggan = computed(() => {
    return invoice.value?.customer?.nama || "-";
});

const alamatPelanggan = computed(() => {
    return invoice.value?.customer?.alamat || "";
});

const teleponPelanggan = computed(() => {
    return invoice.value?.customer?.telepon || "";
});

// INFORMASI TOKO
const alamatToko = ref("");
const teleponToko = ref("");

// TANGGAL NOTA
const tanggalNota = computed(() => {
    const tanggal = invoice.value?.tanggal;

    if (!tanggal) return "-";

    const tanggalSaja = tanggal.split("T")[0];
    const [tahun, bulan, hari] = tanggalSaja.split("-");

    return new Date(
        Number(tahun),
        Number(bulan) - 1,
        Number(hari)
    ).toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "long",
        year: "numeric"
    });
});

// DETAIL BARANG
const daftarBarang = computed(() => {
    return invoice.value?.barang || [];
});

// TOTAL ITEM
const totalItem = computed(() => {
    return daftarBarang.value.reduce((total, barang) => {
        return total + barang.qty;
    }, 0);
});

// GRAND TOTAL
const grandTotal = computed(() => {
    if (!invoice.value) return 0;

    // Gunakan total dari database jika tersedia.
    return Number(invoice.value.total) ||
        daftarBarang.value.reduce((total, barang) => {
            return total + barang.subtotal;
        }, 0);
});

// FORMAT RUPIAH
const formatRupiah = (angka) => {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0
    }).format(Number(angka) || 0);
};

// CETAK NOTA
const cetakNota = () => {
    const nota = document.getElementById("nota-cetak");

    if (!nota) {
        alert("Elemen nota tidak ditemukan!");
        return;
    }

    document.body.classList.add("mode-cetak");

    window.addEventListener(
        "afterprint",
        () => {
            document.body.classList.remove("mode-cetak");
        },
        { once: true }
    );

    window.print();
};

// SAAT HALAMAN DIBUKA
onMounted(() => {
    getData();
});
</script>

<style>
/* TAMPILAN LAYAR */
.nota-wrapper {
    max-width: 1050px;
    margin: auto;
    padding: 35px;
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
}

#nota-cetak {
    font-family: Arial, sans-serif;
    font-size: 13px;
    color: #000;
}

.nota-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
}

.nota-header h2 {
    font-size: 25px;
    letter-spacing: 1px;
}

.nota-identitas table td {
    padding: 4px 0;
    white-space: nowrap;
}

.nota-divider {
    border-top: 2px solid #000;
    opacity: 1;
    margin: 18px 0;
}

.nota-pelanggan {
    margin-bottom: 18px;
}

.nota-table {
    width: 100%;
    border-collapse: collapse !important;
    border: none !important;
}

.nota-table thead {
    border-top: 1px dashed #000;
    border-bottom: 1px dashed #000;
}

.nota-table th {
    text-align: center;
    vertical-align: middle;
    font-weight: 700;
    white-space: nowrap;
    border: none !important;
    padding: 6px 4px;
    background: transparent !important;
}

.nota-table td {
    vertical-align: middle;
    padding: 5px 4px;
    border: none !important;
}

.nota-table tbody tr {
    border-bottom: 1px dashed #000;
}

.nota-table tbody tr:last-child {
    border-bottom: none;
}

.nota-total {
    width: 100%;
    border-collapse: collapse;
}

.nota-total td {
    padding: 5px;
    border: none !important;
}

.grand-total {
    font-weight: bold;
    border-top: 1px dashed #000;
}

.tanda-tangan {
    margin-top: 45px;
}

.tt-space {
    height: 65px;
}

.nota-footer {
    margin-top: 30px;
    font-weight: bold;
}

/* CETAK */
@media print {
    @page {
        size: A4 portrait;
        margin: 10mm;
    }

    body.mode-cetak * {
        visibility: hidden !important;
    }

    body.mode-cetak #nota-cetak,
    body.mode-cetak #nota-cetak * {
        visibility: visible !important;
    }

    body.mode-cetak #nota-cetak {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        display: block !important;
        width: 100% !important;
        background: white !important;
        color: black !important;
    }

    body.mode-cetak .no-print {
        display: none !important;
    }

    body.mode-cetak .nota-wrapper {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: none !important;
        border: none !important;
        box-shadow: none !important;
    }

    body.mode-cetak .table-responsive {
        overflow: visible !important;
    }
}
</style>
