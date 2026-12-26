<script setup>
import { RouterLink, useRoute } from 'vue-router'
import { ref, watch } from 'vue'

const route = useRoute()

// STATE DROPDOWN
const masterDropdown = ref(
    route.path.startsWith('/produk') ||
    route.path.startsWith('/customer')
)

const kirimDropdown = ref(route.path.startsWith('/kirim'))
const terjualDropdown = ref(route.path.startsWith('/terjual'))
const laporanDropdown = ref(route.path.startsWith('/laporan'))

// SIDEBAR MOBILE
const sidebarOpen = ref(false)

const tutupSidebar = () => {
    sidebarOpen.value = false
}

// OTOMATIS MEMBUKA MENU AKTIF
watch(
    () => route.path,
    (path) => {
        sidebarOpen.value = false

        if (path.startsWith('/produk') || path.startsWith('/customer')) {
            masterDropdown.value = true
        }

        if (path.startsWith('/kirim')) {
            kirimDropdown.value = true
        }

        if (path.startsWith('/terjual')) {
            terjualDropdown.value = true
        }

        if (path.startsWith('/laporan')) {
            laporanDropdown.value = true
        }
    }
)
</script>

<template>
    <!-- NAVBAR MOBILE -->
    <div class="mobile-navbar d-md-none d-flex align-items-center justify-content-between px-3">

        <button class="btn text-white p-0 border-0" @click="sidebarOpen = true" aria-label="Buka menu">
            <i class="bi bi-list fs-4"></i>
        </button>

        <div class="d-flex align-items-center gap-2 fw-bold small">
            <i class="bi bi-shop text-info"></i>
            NEXORA POS
        </div>

        <i class="bi bi-circle-fill text-success small"></i>

    </div>

    <!-- OVERLAY MOBILE -->
    <div v-if="sidebarOpen" class="sidebar-overlay d-md-none" @click="tutupSidebar">
    </div>

    <!-- SIDEBAR -->
    <aside class="sidebar d-flex flex-column" :class="{ 'sidebar-open': sidebarOpen }">

        <!-- LOGO -->
        <div class="brand-area d-flex align-items-center gap-2">

            <div class="brand-icon rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-shop"></i>
            </div>

            <div class="flex-grow-1">
                <div class="fw-bold text-white">
                    NEXORA POS
                </div>

                <small class="text-secondary">
                    Management System
                </small>
            </div>

            <button class="btn-close d-md-none" @click="tutupSidebar" aria-label="Tutup sidebar">
            </button>

        </div>

        <!-- LABEL MENU -->
        <div class="text-uppercase fw-bold text-secondary small px-2 mb-2">
            Menu Utama
        </div>

        <!-- MENU -->
        <nav class="d-flex flex-column gap-1">

            <!-- DASHBOARD -->
            <RouterLink to="/dashboard" class="menu-link d-flex align-items-center gap-2 rounded-3"
                exact-active-class="active">

                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>

            </RouterLink>

            <!-- MASTER DATA -->
            <div>

                <button class="menu-link menu-button d-flex align-items-center gap-2 rounded-3 w-100 border-0" :class="{
                    'dropdown-active':
                        route.path.startsWith('/produk') ||
                        route.path.startsWith('/customer')
                }" @click="masterDropdown = !masterDropdown">

                    <i class="bi bi-database-fill"></i>

                    <span class="flex-grow-1 text-start">
                        Master Data
                    </span>

                    <i class="bi small" :class="masterDropdown
                        ? 'bi-chevron-up'
                        : 'bi-chevron-down'">
                    </i>

                </button>

                <div v-show="masterDropdown" class="submenu">

                    <RouterLink to="/produk" class="submenu-link d-flex align-items-center gap-2 rounded-2"
                        exact-active-class="active">

                        <i class="bi bi-box-seam"></i>
                        <span>Data Produk</span>

                    </RouterLink>

                    <RouterLink to="/customer" class="submenu-link d-flex align-items-center gap-2 rounded-2"
                        exact-active-class="active">

                        <i class="bi bi-shop-window"></i>
                        <span>Data Customer / Toko</span>

                    </RouterLink>

                </div>
            </div>

            <!-- KIRIM -->
            <div>

                <button class="menu-link menu-button d-flex align-items-center gap-2 rounded-3 w-100 border-0" :class="{
                    'dropdown-active': route.path.startsWith('/kirim')
                }" @click="kirimDropdown = !kirimDropdown">

                    <i class="bi bi-truck"></i>

                    <span class="flex-grow-1 text-start">
                        Pengiriman
                    </span>

                    <i class="bi small" :class="kirimDropdown
                        ? 'bi-chevron-up'
                        : 'bi-chevron-down'">
                    </i>

                </button>

                <div v-show="kirimDropdown" class="submenu">

                    <RouterLink to="/kirim" class="submenu-link d-flex align-items-center gap-2 rounded-2"
                        exact-active-class="active">

                        <i class="bi bi-table"></i>
                        <span>Data Kirim</span>

                    </RouterLink>

                    <RouterLink to="/kirim/tambah" class="submenu-link d-flex align-items-center gap-2 rounded-2"
                        exact-active-class="active">

                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Data Kirim</span>

                    </RouterLink>

                </div>
            </div>

            <!-- TERJUAL -->
            <div>

                <button class="menu-link menu-button d-flex align-items-center gap-2 rounded-3 w-100 border-0" :class="{
                    'dropdown-active': route.path.startsWith('/terjual')
                }" @click="terjualDropdown = !terjualDropdown">

                    <i class="bi bi-cart-check-fill"></i>

                    <span class="flex-grow-1 text-start">
                        Penjualan
                    </span>

                    <i class="bi small" :class="terjualDropdown
                        ? 'bi-chevron-up'
                        : 'bi-chevron-down'">
                    </i>

                </button>

                <div v-show="terjualDropdown" class="submenu">

                    <RouterLink to="/terjual" class="submenu-link d-flex align-items-center gap-2 rounded-2"
                        exact-active-class="active">

                        <i class="bi bi-table"></i>
                        <span>Data Terjual</span>

                    </RouterLink>

                    <RouterLink to="/terjual/tambah" class="submenu-link d-flex align-items-center gap-2 rounded-2"
                        exact-active-class="active">

                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Data Terjual</span>

                    </RouterLink>

                </div>
            </div>

            <!-- LAPORAN -->
            <div>

                <button class="menu-link menu-button d-flex align-items-center gap-2 rounded-3 w-100 border-0" :class="{
                    'dropdown-active': route.path.startsWith('/laporan')
                }" @click="laporanDropdown = !laporanDropdown">

                    <i class="bi bi-file-earmark-bar-graph"></i>

                    <span class="flex-grow-1 text-start">
                        Laporan
                    </span>

                    <i class="bi small" :class="laporanDropdown
                        ? 'bi-chevron-up'
                        : 'bi-chevron-down'">
                    </i>

                </button>

                <div v-show="laporanDropdown" class="submenu">

                    <!-- INVOICE -->
                    <RouterLink to="/laporan/invoice" class="submenu-link d-flex align-items-center gap-2 rounded-2"
                        exact-active-class="active">

                        <i class="bi bi-receipt"></i>
                        <span>Invoice</span>

                    </RouterLink>

                    <!-- PENJUALAN -->
                    <RouterLink to="/laporan/penjualan" class="submenu-link d-flex align-items-center gap-2 rounded-2"
                        exact-active-class="active">

                        <i class="bi bi-graph-up-arrow"></i>
                        <span>Penjualan</span>

                    </RouterLink>

                    <!-- DATA BARANG POS -->
                    <RouterLink to="/laporan/barang-pos" class="submenu-link d-flex align-items-center gap-2 rounded-2"
                        exact-active-class="active">

                        <i class="bi bi-box-seam"></i>
                        <span>Summary </span>

                    </RouterLink>

                </div>
            </div>

        </nav>

        <!-- BAGIAN BAWAH -->
        <div class="mt-auto">

            <!-- PROFILE -->
            <div class="profile-area d-flex align-items-center gap-2 pt-3">

                <div class="profile-avatar rounded-circle d-flex align-items-center justify-content-center fw-bold">
                    AD
                </div>

                <div class="flex-grow-1">
                    <div class="small fw-semibold text-white">
                        Administrator
                    </div>

                    <small class="text-secondary">
                        Super Admin
                    </small>
                </div>

                <button class="btn text-secondary p-1" title="Logout" aria-label="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>

            </div>

        </div>

    </aside>
</template>

<style scoped>
/* SIDEBAR */
.sidebar {
    width: 254px;
    height: 100vh;
    min-height: 100vh;

    position: sticky;
    top: 0;

    padding: 16px 13px;

    background: linear-gradient(180deg,
            #102448 0%,
            #0b1b38 100%);

    color: white;

    overflow-y: auto;
    overflow-x: hidden;

    z-index: 1000;
    flex-shrink: 0;

    scrollbar-width: thin;
    scrollbar-color: #344c73 transparent;
}

/* LOGO */
.brand-area {
    padding: 8px 8px 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, .15);

    font-size: 14px;
}

.brand-icon {
    width: 38px;
    height: 38px;

    background: linear-gradient(135deg, #1684ff, #0753d9);

    color: white;
    font-size: 20px;

    box-shadow: 0 5px 15px rgba(0, 105, 255, .3);
}

/* MENU */
.menu-link {
    padding: 10px 11px;

    color: #d1dced;
    background: transparent;

    font-size: 12px;
    font-weight: 500;

    text-decoration: none;

    transition: .2s;
}

.menu-link>i:first-child {
    width: 20px;
    text-align: center;
    font-size: 16px;
}

.menu-link:hover {
    background: rgba(255, 255, 255, .09);
    color: white;
}

.menu-link.active {
    background: linear-gradient(100deg, #1477f8, #0756d5);
    color: white;
    box-shadow: 0 5px 15px rgba(0, 91, 255, .25);
}

.menu-button {
    cursor: pointer;
    font-family: inherit;
}

.menu-button.dropdown-active {
    background: rgba(37, 108, 210, .22);
    color: white;
}

/* SUBMENU */
.submenu {
    display: flex;
    flex-direction: column;
    gap: 3px;

    margin: 5px 0 7px 12px;
    padding-left: 10px;

    border-left: 2px solid rgba(116, 156, 217, .35);
}

.submenu-link {
    padding: 8px 10px;

    color: #b7c7e0;
    font-size: 11px;

    text-decoration: none;

    transition: .2s;
}

.submenu-link i {
    font-size: 13px;
}

.submenu-link:hover {
    color: white;
    background: rgba(255, 255, 255, .08);
}

.submenu-link.active {
    background: linear-gradient(100deg, #176fe9, #0753c5);
    color: white;
}

/* BANTUAN */
.help-card {
    background: rgba(61, 108, 183, .22);
    border: 1px solid rgba(255, 255, 255, .07);
}

.help-icon {
    width: 35px;
    height: 35px;

    background: rgba(255, 255, 255, .09);
    color: #b8d6ff;

    font-size: 18px;
}

/* PROFILE */
.profile-area {
    border-top: 1px solid rgba(255, 255, 255, .15);
}

.profile-avatar {
    width: 36px;
    height: 36px;
    flex-shrink: 0;

    background: linear-gradient(135deg, #1686ff, #0755d6);

    color: white;
    font-size: 12px;
}

/* MOBILE NAVBAR */
.mobile-navbar {
    display: none;
    height: 55px;
    width: 100%;

    position: sticky;
    top: 0;

    z-index: 1040;

    background: #102448;
    color: white;

    box-shadow: 0 3px 12px rgba(0, 0, 0, .15);
}

/* OVERLAY */
.sidebar-overlay {
    position: fixed;
    inset: 0;

    background: rgba(0, 0, 0, .55);
    z-index: 1050;
}

/* RESPONSIVE */
@media (max-width: 767.98px) {

    .mobile-navbar {
        display: flex;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;

        width: 260px;
        height: 100dvh;
        min-height: 100dvh;

        z-index: 1051;

        transform: translateX(-100%);
        transition: transform .3s ease;
    }

    .sidebar.sidebar-open {
        transform: translateX(0);
    }
}
</style>
