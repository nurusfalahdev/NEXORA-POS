<template>
    <div class="dashboard container-fluid px-0">

        <!-- HEADER DASHBOARD -->
        <div class="dashboard-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div class="d-flex align-items-center gap-3">

                <div class="header-icon">
                    <i class="bi bi-shop-window"></i>
                </div>

                <div>
                    <h2 class="fw-bold mb-1">
                        Selamat Datang di NEXORA POS
                    </h2>

                    <p class="text-secondary mb-0">
                        Kelola bisnis Anda dengan lebih mudah dan efisien.
                    </p>
                </div>

            </div>

            <div class="date-filter">
                <i class="bi bi-calendar3"></i>

                <input type="date" v-model="tanggal" @change="getChartData('pengiriman'); getChartData('penjualan')"
                    class="form-control form-control-sm">
            </div>

        </div>

        <!-- INFORMATION CARDS -->
        <div class="d-flex flex-row gap-3 mb-3">

            <!-- JUMLAH TRANSAKSI -->
            <div class="flex-fill">
                <div class="stat-card stat-blue h-100">
                    <div class="stat-icon bg-primary text-white">
                        <i class="bi bi-cart-fill"></i>
                    </div>

                    <div class="stat-content">
                        <p>Jumlah Transaksi</p>
                        <h3>{{ totalTransaksi }}</h3>
                        <small>Total transaksi</small>
                    </div>

                    <div class="stat-decoration text-primary">
                        <i class="bi bi-bar-chart-fill"></i>
                    </div>
                </div>
            </div>

            <!-- TOTAL PENDAPATAN -->
            <div class="flex-fill">
                <div class="stat-card stat-green h-100">
                    <div class="stat-icon bg-success text-white">
                        <i class="bi bi-cash-stack"></i>
                    </div>

                    <div class="stat-content">
                        <p>Total Pendapatan</p>
                        <h3>{{ formatRupiah(totalPendapatan) }}</h3>
                        <small>Total pendapatan</small>
                    </div>

                    <div class="stat-decoration text-success">
                        <i class="bi bi-bar-chart-fill"></i>
                    </div>
                </div>
            </div>

            <!-- TOTAL CUSTOMER -->
            <div class="flex-fill">
                <div class="stat-card stat-purple h-100">
                    <div class="stat-icon bg-purple text-white">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div class="stat-content">
                        <p>Total Customer</p>
                        <h3>{{ totalCustomer }}</h3>
                        <small>Total customer</small>
                    </div>

                    <div class="stat-decoration text-purple">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>

        </div>
        <!-- GRAFIK -->
        <div class="d-flex gap-2 mb-3">
            <!-- GRAFIK PENGIRIMAN -->
            <div class="col-lg-6">

                <div class="dashboard-card chart-card">

                    <div class="card-heading">

                        <div class="d-flex align-items-center gap-2">
                            <div class="chart-heading-icon bg-primary">
                                <i class="bi bi-truck"></i>
                            </div>

                            <h5>Grafik Pengiriman Produk</h5>
                        </div>

                        <div class="period-filter">
                            <button v-for="item in pilihanPeriode" :key="item.value"
                                @click="ubahPeriode('pengiriman', item.value)"
                                :class="{ active: periodePengiriman === item.value }">
                                {{ item.label }}
                            </button>
                        </div>
                    </div>

                    <div class="chart-container">
                        <canvas ref="canvasPengiriman"></canvas>
                    </div>
                </div>
            </div>

            <!-- GRAFIK PENJUALAN -->
            <div class="col-lg-6">

                <div class="dashboard-card chart-card">

                    <div class="card-heading">

                        <div class="d-flex align-items-center gap-2">
                            <div class="chart-heading-icon bg-purple">
                                <i class="bi bi-bag-check-fill"></i>
                            </div>

                            <h5>Grafik Penjualan Produk</h5>
                        </div>

                        <div class="period-filter">
                            <button v-for="item in pilihanPeriode" :key="item.value"
                                @click="ubahPeriode('penjualan', item.value)"
                                :class="{ active: periodePenjualan === item.value }">
                                {{ item.label }}
                            </button>
                        </div>
                    </div>

                    <div class="chart-container">
                        <canvas ref="canvasPenjualan"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- BAGIAN BAWAH DASHBOARD -->
        <div class="row g-3">

            <!-- 10 PRODUK TERLARIS -->
            <div class="col-12 xl:col-5">
                <div class="card h-100">
                    <div
                        class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-trophy-fill text-warning me-2"></i>
                            10 Produk Terlaris
                        </h5>
                        <!-- <button class="btn btn-sm btn-light border">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </button> -->
                    </div>

                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode</th>
                                        <th>Nama Produk</th>
                                        <th class="text-center">Jumlah Terjual</th>
                                        <th class="text-end">Total Penjualan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(produk, index) in produkTerlaris" :key="index">
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ produk.kode }}</td>
                                        <td>{{ produk.nama }}</td>
                                        <td class="text-center">{{ produk.jumlah_terjual }}</td>
                                        <td class="text-end text-nowrap">
                                            {{ formatRupiah(produk.total_penjualan) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RINGKASAN AKTIVITAS -->
            <div class="col-12 xl:col-4">
                <div class="card h-100">
                    <div
                        class="card-header bg-transparent border-0 d-flex align-items-center justify-content-between py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-lightning-charge-fill text-primary me-2"></i>
                            Ringkasan Aktivitas
                        </h5>
                        <!-- <button class="btn btn-sm btn-light border">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </button> -->
                    </div>

                    <div class="card-body pt-0">
                        <div v-if="aktivitas.length">
                            <div v-for="(item, index) in aktivitas" :key="index"
                                class="d-flex align-items-center gap-3 border-bottom py-3">
                                <i class="bi bi-activity text-primary fs-4"></i>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">{{ item.judul }}</div>
                                    <small class="text-secondary">{{ item.keterangan }}</small>
                                </div>
                                <small class="text-secondary">{{ formatWaktu(item.waktu) }}</small>
                            </div>
                        </div>

                        <div v-else
                            class="d-flex flex-column align-items-center justify-content-center text-secondary py-5">
                            <i class="bi bi-clock-history fs-1 mb-2"></i>
                            <span>Belum ada aktivitas.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INFORMASI SISTEM -->
            <div class="col-12 xl:col-3">
                <div class="card h-100">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-info-circle-fill text-primary me-2"></i>
                            Informasi Sistem
                        </h5>
                    </div>

                    <div class="card-body pt-0">

                        <div class="d-flex align-items-center gap-3 border-bottom py-3">
                            <i class="bi bi-calendar-event fs-5"></i>
                            <div>
                                <div class="fw-semibold">Hari Ini</div>
                                <small class="text-secondary">{{ tanggalHariIni }}</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 border-bottom py-3">
                            <i class="bi bi-clock fs-5"></i>
                            <div>
                                <div class="fw-semibold">Waktu Server</div>
                                <small class="text-secondary">{{ jamServer }}</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 border-bottom py-3">
                            <i class="bi bi-database-fill fs-5"></i>
                            <div>
                                <div class="fw-semibold">Versi Aplikasi</div>
                                <small class="text-secondary">v1.0.1</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 py-3">
                            <i class="bi bi-circle-fill" :class="serverOnline ? 'text-success' : 'text-danger'"></i>
                            <div>
                                <div class="fw-semibold">Status Server</div>
                                <span style="color: white;" class="badge rounded-pill"
                                    :class="serverOnline ? 'bg-success' : 'bg-danger'">
                                    {{ serverOnline ? 'Online' : 'Offline' }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</template>


<script setup>
import { ref, onMounted, onBeforeUnmount, computed } from 'vue'
import { Chart } from 'chart.js/auto'

const API_URL = 'http://localhost:8000/api'

// DATA STATISTIK
const totalTransaksi = ref(0)
const totalPendapatan = ref(0)
const totalCustomer = ref(0)
const totalProduk = ref(0)

const produkTerlaris = ref([])
const aktivitas = ref([])

// FILTER TANGGAL
const tanggal = ref(new Date().toLocaleDateString('en-CA'))

// FILTER MASING-MASING GRAFIK
const periodePengiriman = ref('harian')
const periodePenjualan = ref('harian')

// CANVAS CHART
const canvasPengiriman = ref(null)
const canvasPenjualan = ref(null)

let chartPengiriman = null
let chartPenjualan = null

// STATUS
const serverOnline = ref(false)
const loading = ref(false)

const waktuSekarang = ref(new Date())
let jamInterval = null

const tanggalHariIni = computed(() => {
    return waktuSekarang.value.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    })
})

const jamServer = computed(() => {
    return waktuSekarang.value.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    }) + ' WIB'
})

// FORMAT RUPIAH
function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(angka || 0)
}

// FORMAT WAKTU
function formatWaktu(value) {
    if (!value) return '-'

    return new Date(value).toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit'
    })
}

// AMBIL DATA DASHBOARD

async function getDashboard() {
    try {
        const response = await fetch(`${API_URL}/dashboard`)

        if (!response.ok) {
            throw new Error('Gagal mengambil data dashboard')
        }

        const data = await response.json()

        totalTransaksi.value = data.total_transaksi ?? 0
        totalPendapatan.value = data.total_pendapatan ?? 0
        totalCustomer.value = data.total_customer ?? 0
        totalProduk.value = data.total_produk ?? 0

        produkTerlaris.value = data.produk_terlaris ?? []
        aktivitas.value = data.aktivitas ?? []

        serverOnline.value = true
        
        console.log('DATA DASHBOARD:', data)

    } catch (error) {
        serverOnline.value = false
        console.error(error)
    }
}


// AMBIL DATA GRAFIK
async function getChartData(jenis) {
    try {
        const periode = jenis === 'pengiriman'
            ? periodePengiriman.value
            : periodePenjualan.value

        const response = await fetch(
            `${API_URL}/dashboard/chart-data?periode=${periode}`
        )

        if (!response.ok) {
            throw new Error('Gagal mengambil data grafik')
        }

        const data = await response.json()

        if (jenis === 'pengiriman') {
            buatChartPengiriman(
                data.labels_kirim ?? [],
                data.data_kirim ?? []
            )
        } else {
            buatChartPenjualan(
                data.labels_terjual ?? [],
                data.data_terjual ?? []
            )
        }

    } catch (error) {
        console.error(error)
    }
}

// GRAFIK PENGIRIMAN
function buatChartPengiriman(labels, values) {
    if (!canvasPengiriman.value) return

    if (chartPengiriman) {
        chartPengiriman.destroy()
    }

    chartPengiriman = new Chart(canvasPengiriman.value, {
        type: 'line',

        data: {
            labels,

            datasets: [{
                label: 'Produk Dikirim',
                data: values,
                borderColor: '#0875e1',
                backgroundColor: 'rgba(13, 110, 253, 0.15)',
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#0875e1'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    grid: {
                        color: '#e9edf3'
                    }
                },

                x: {
                    grid: {
                        color: '#edf0f5'
                    }
                }
            }
        }
    })
}

// GRAFIK PENJUALAN
function buatChartPenjualan(labels, values) {
    if (!canvasPenjualan.value) return

    if (chartPenjualan) {
        chartPenjualan.destroy()
    }

    chartPenjualan = new Chart(canvasPenjualan.value, {
        type: 'line',

        data: {
            labels,

            datasets: [{
                label: 'Produk Terjual',
                data: values,
                borderColor: '#7135d8',
                backgroundColor: 'rgba(113, 53, 216, 0.13)',
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#7135d8'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    grid: {
                        color: '#e9edf3'
                    }
                },

                x: {
                    grid: {
                        color: '#edf0f5'
                    }
                }
            }
        }
    })
}

// GANTI FILTER
function ubahPeriode(jenis, value) {
    if (jenis === 'pengiriman') {
        periodePengiriman.value = value
    } else {
        periodePenjualan.value = value
    }

    getChartData(jenis)
}

// ICON AKTIVITAS
function iconAktivitas(jenis) {
    return jenis === 'penjualan'
        ? 'bi-cart-fill'
        : 'bi-truck'
}

function warnaAktivitas(jenis) {
    return jenis === 'penjualan'
        ? 'bg-success'
        : 'bg-primary'
}

// FILTER BUTTON
const pilihanPeriode = [
    { label: 'Harian', value: 'harian' },
    { label: 'Mingguan', value: 'mingguan' },
    { label: 'Bulanan', value: 'bulanan' },
    { label: 'Tahunan', value: 'tahunan' }
]

// LIFECYCLE
onMounted(() => {
    getDashboard()

    getChartData('pengiriman')
    getChartData('penjualan')

    jamInterval = setInterval(() => {
        waktuSekarang.value = new Date()
    }, 1000)
})

onBeforeUnmount(() => {
    if (chartPengiriman) chartPengiriman.destroy()
    if (chartPenjualan) chartPenjualan.destroy()

    if (jamInterval) {
        clearInterval(jamInterval)
    }
})
</script>

<style scoped>
.dashboard {
    color: #17233c;
}

/* HEADER */
.dashboard-header {
    min-height: 70px;
}

.header-icon {
    width: 75px;
    height: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    background: #0868e8;
    border-radius: 12px;
    font-size: 38px;
    flex-shrink: 0;
}

.dashboard-header h2 {
    font-size: 25px;
}

.date-filter {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 7px 12px;
    background: white;
    border: 1px solid #e0e5ed;
    border-radius: 10px;
}

.date-filter i {
    font-size: 20px;
}

.date-filter input {
    border: 0;
    box-shadow: none;
    width: 155px;
}

/* STATISTIC CARDS */
.stat-card {
    min-height: 116px;
    height: 100%;
    padding: 17px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    gap: 16px;
    position: relative;
    overflow: hidden;
}

.stat-blue {
    background: rgba(13, 110, 253, 0.20);
    color: #06458f;
}

.stat-green {
    background: rgba(25, 190, 105, 0.20);
    color: #08743c;
}

.stat-purple {
    background: rgba(130, 75, 220, 0.19);
    color: #5422a0;
}

.stat-icon {
    width: 65px;
    height: 65px;
    min-width: 65px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    border-radius: 18px;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
}

.bg-purple {
    background: #7135d8 !important;
    color: white;
}

.stat-content {
    flex: 1;
    min-width: 0;
}

.stat-content p {
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 3px;
}

.stat-content h3 {
    font-size: 25px;
    font-weight: 800;
    margin-bottom: 3px;
    white-space: nowrap;
}

.stat-content small {
    font-size: 11px;
    font-weight: 500;
    color: #23834b;
}

.stat-decoration {
    font-size: 38px;
    opacity: 0.35;
}

/* DASHBOARD CARDS */
.dashboard-card {
    background: #fff;
    border: 1px solid #e4e9f0;
    border-radius: 13px;
    padding: 15px;
    box-shadow: 0 2px 7px rgba(20, 40, 70, 0.04);
    min-width: 0;
}

.chart-card {
    min-height: 280px;
}

.bottom-card {
    height: 100%;
    min-height: 285px;
}

/* CARD HEADING */
.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding-bottom: 11px;
    margin-bottom: 10px;
    border-bottom: 1px solid #edf0f4;
}

.card-heading h5 {
    font-size: 16px;
    font-weight: 750;
    margin: 0;
    white-space: nowrap;
}

.chart-heading-icon {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    flex-shrink: 0;
}

/* PERIOD FILTER */
.period-filter {
    display: flex;
    align-items: center;
    background: #f3f5f9;
    border: 1px solid #e7ebf1;
    border-radius: 9px;
    padding: 3px;
    gap: 2px;
}

.period-filter button {
    border: none;
    background: transparent;
    border-radius: 7px;
    padding: 7px 10px;
    font-size: 11px;
    font-weight: 600;
    color: #293449;
    white-space: nowrap;
}

.period-filter button.active {
    background: #0875e1;
    color: white;
    box-shadow: 0 2px 5px rgba(13, 110, 253, 0.2);
}

/* CHART */
.chart-container {
    width: 100%;
    height: 215px;
    position: relative;
}

/* TABLE */
.table {
    font-size: 12px;
}

.table thead th {
    background: #f0f3f9;
    font-weight: 750;
    white-space: nowrap;
    color: #17233c;
    padding: 7px;
}

.table tbody td {
    padding: 6px 7px;
}

.table tbody tr:hover {
    background: #f7faff;
}

/* ACTIVITY */
.activity-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 12px 0;
    border-bottom: 1px solid #edf0f4;
}

.activity-item:last-child {
    border-bottom: 0;
}

.activity-icon {
    width: 37px;
    height: 37px;
    min-width: 37px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    border-radius: 50%;
    font-size: 16px;
}

.activity-content {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.activity-content strong {
    font-size: 13px;
}

.activity-content small {
    font-size: 11px;
    color: #68758b;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.activity-time {
    font-size: 11px;
    color: #657188;
    white-space: nowrap;
}

/* SYSTEM */
.system-item {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 13px 0;
    border-bottom: 1px solid #edf0f4;
}

.system-item:last-child {
    border-bottom: 0;
}

.system-item>i {
    font-size: 19px;
    width: 22px;
    flex-shrink: 0;
}

.system-item div {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.system-item strong {
    font-size: 13px;
}

.system-item small {
    font-size: 12px;
    color: #68758b;
}

.status-dot {
    width: 12px;
    height: 12px;
    margin: 4px 5px;
    border-radius: 50%;
    flex-shrink: 0;
}

.status-dot.online {
    background: #18a76b;
}

.status-dot.offline {
    background: #dc3545;
}

.empty-data {
    text-align: center;
    color: #8993a3;
    padding: 35px 10px;
}

.empty-data i {
    font-size: 30px;
}

.empty-data p {
    margin: 8px 0 0;
    font-size: 13px;
}

/* RESPONSIVE */
@media (max-width: 1200px) {
    .stat-decoration {
        display: none;
    }
}

@media (max-width: 768px) {
    .dashboard-header h2 {
        font-size: 20px;
    }

    .header-icon {
        width: 55px;
        height: 55px;
        font-size: 28px;
    }

    .stat-card {
        min-height: 100px;
    }

    .card-heading {
        align-items: flex-start;
    }

    .period-filter {
        width: 100%;
        justify-content: space-between;
    }

    .period-filter button {
        flex: 1;
        padding: 7px 5px;
    }

    .chart-container {
        height: 200px;
    }
}
</style>
