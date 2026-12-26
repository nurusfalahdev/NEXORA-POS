<template>
    <div class="container-fluid py-4 ">

        <!-- HEADER HALAMAN -->
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <h4 class="fw-bold mb-1">Nota / Invoice</h4>
                <p class="text-secondary mb-0 small">
                    Pratinjau nota transaksi
                </p>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-solid theme-inverse" @click="$router.back()">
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
            <p class="text-secondary mt-2">Memuat data nota...</p>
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
                            Alamat: {{ namaToko }}
                        </div>

                        <div class="text-muted small">
                            Telepon: {{ teleponToko }}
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
                        {{ namaToko }}
                    </div>

                    <div v-if="alamatPelanggan">
                        {{ alamatPelanggan }}
                    </div>
                </div>

                <!-- TABEL BARANG -->
                <div class="table-responsive text-center">
                    <table class="table  nota-table mb-0">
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

                                <td>{{ barang.nama || "-" }}</td>

                                <td class="text-center">
                                    {{ barang.qty }}
                                </td>

                                <td class="text-end">
                                    {{ formatRupiah(barang.harga) }}
                                </td>

                                <td class="text-end">
                                    {{ formatRupiah(barang.subtotal) }}
                                </td>
                            </tr>

                            <tr v-if="daftarBarang.length === 0">
                                <td colspan="6" class="text-center py-3">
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
                            <!-- {{ invoice.keterangan || "-" }} -->

                            <div class="text" v-if="grandTotal > 1000000">
                                <p>KIRIM KE REKENING BERIKUT</p>
                                <p>6965229438 (BCA, Frendy Setiawan)</p>
                            </div>
                            <div class="text" v-else-if="grandTotal < 1000000">
                                <p>CASH / KIRIM KE REKENING BERIKUT</p>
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

        <!-- JIKA DATA TIDAK DITEMUKAN -->
        <div v-else class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Data nota tidak ditemukan.
            Silakan buat invoice terlebih dahulu.
        </div>

    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRoute } from "vue-router";

const route = useRoute();

const invoice = ref(null);
const loading = ref(false);
const errorMessage = ref("");

// Ambil ID dari URL atau sessionStorage
const notaId =
    route.params.id ||
    sessionStorage.getItem("notaId");

if (!notaId) {
    throw new Error("ID nota tidak ditemukan.");
}

// MENGAMBIL DATA NOTA


const getData = async () => {
    try {
        loading.value = true;
        errorMessage.value = "";
        invoice.value = null;

        // Ambil ID dari URL atau sessionStorage
        const idNota =
            route.params.id ||
            sessionStorage.getItem("notaId");

        if (!idNota) {
            throw new Error(
                "ID nota tidak ditemukan. Silakan pilih data nota terlebih dahulu."
            );
        }

        // Ambil data dari API
        const response = await fetch(
            `http://localhost:8000/api/nota-items/${idNota}`,
            {
                headers: {
                    Accept: "application/json"
                }
            }
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(
                hasil.message || "Gagal mengambil data nota."
            );
        }

        const nota = hasil.data.nota;
        const items = hasil.data.items;

        if (!nota) {
            throw new Error("Informasi nota tidak ditemukan.");
        }

        if (!Array.isArray(items)) {
            throw new Error("Format detail barang tidak sesuai.");
        }

        // Susun data nota
        invoice.value = {
            id: nota.id,
            no_nota: nota.no_nota,
            tanggal: nota.tanggal,
            keterangan: nota.keterangan,

            namaToko:
                nota.customer?.nama_toko ||
                nota.customer?.nama ||
                "-",

            teleponToko:
                nota.customer?.no_tlp ||
                nota.customer?.no ||
                nota.customer?.telepon ||
                "-",

            alamatPelanggan:
                nota.customer?.alamat || "",

            barang: items.map(item => ({
                kode: item.kode || item.product?.kode || "-",

                nama: item.product?.nama || "-",

                qty: Number(item.qty) || 0,

                harga: Number(item.harga) || 0,

                subtotal: Number(item.subtotal) || 0
            })),

            total: Number(nota.total) || 0
        };

    } catch (error) {
        console.error("Gagal mengambil nota:", error);
        errorMessage.value = error.message;

    } finally {
        loading.value = false;
    }
};




// INFORMASI NOTA


const nomorNota = computed(() => {
    return invoice.value?.no_nota || "-";
});

const namaToko = computed(() => {
    return invoice.value?.namaToko || "-";
});

const alamatPelanggan = computed(() => {
    return invoice.value?.alamatPelanggan || "";
});

const teleponToko = computed(() => {
    return invoice.value?.teleponToko || "";
});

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

// Total jumlah barang
const totalItem = computed(() => {
    return daftarBarang.value.reduce((total, barang) => {
        return total + barang.qty;
    }, 0);
});

// Grand total
const grandTotal = computed(() => {
    if (!invoice.value) return 0;

    return daftarBarang.value.reduce((total, barang) => {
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

    // Aktifkan mode cetak
    document.body.classList.add("mode-cetak");

    // Hapus mode cetak setelah dialog print selesai
    window.addEventListener(
        "afterprint",
        () => {
            document.body.classList.remove("mode-cetak");
        },
        { once: true }
    );

    // Buka preview cetak
    window.print();
};


// SAAT HALAMAN DIBUKA


onMounted(() => {
    getData();
});
</script>


<style>
/* ==============================
   TAMPILAN LAYAR
============================== */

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

/* Header tabel */
.nota-table thead {
    border-top: 1px dashed #000;
    border-bottom: 1px dashed #000;
}

/* Judul kolom */
.nota-table th {
    text-align: center;
    vertical-align: middle;
    font-weight: 700;
    white-space: nowrap;

    border: none !important;
    padding: 6px 4px;
    background: transparent !important;
}

/* Isi tabel */
.nota-table td {
    vertical-align: middle;
    padding: 5px 4px;

    border: none !important;
}

/* Garis pemisah setiap barang */
.nota-table tbody tr {
    border-bottom: 1px dashed #000;
}

/* Hilangkan garis bawah pada baris terakhir */
.nota-table tbody tr:last-child {
    border-bottom: none;
}

/* Garis pemisah bagian total */
.nota-total {
    width: 100%;
    border-collapse: collapse;
}

.nota-total td {
    padding: 5px;
    border: none !important;
}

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
