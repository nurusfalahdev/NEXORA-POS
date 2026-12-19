<script setup>
import { RouterLink, useRoute } from 'vue-router';
import { ref, watch } from 'vue';

const route = useRoute();

const masterDropdown = ref(
    route.path.startsWith('/produk') ||
    route.path.startsWith('/customer')
);

const kirimDropdown = ref(route.path.startsWith('/kirim'));
const terjualDropdown = ref(route.path.startsWith('/terjual'));

const sidebarOpen = ref(false);

const tutupSidebar = () => {
    sidebarOpen.value = false;
};

// Tutup sidebar ketika berpindah halaman
watch(
    () => route.path,
    (path) => {
        sidebarOpen.value = false;

        if (path.startsWith('/produk') || path.startsWith('/customer')) {
            masterDropdown.value = true;
        }

        if (path.startsWith('/kirim')) {
            kirimDropdown.value = true;
        }

        if (path.startsWith('/terjual')) {
            terjualDropdown.value = true;
        }
    }
);
</script>

<template>
    <!-- NAVBAR MOBILE -->
    <div class="mobile-navbar d-md-none">
        <button class="btn btn-dark" @click="sidebarOpen = true" aria-label="Buka menu">
            <i class="bi bi-list fs-3"></i>
        </button>

        <div class="fw-bold">
            NEXORA POS
        </div>

        <div class="mobile-logo">
            <i class="bi bi-shop"></i>
        </div>
    </div>

    <!-- OVERLAY MOBILE -->
    <div v-if="sidebarOpen" class="sidebar-overlay d-md-none" @click="tutupSidebar"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar d-flex flex-column bg-dark text-white p-3" :class="{ 'sidebar-open': sidebarOpen }">

        <!-- LOGO -->
        <div class="d-flex align-items-center gap-3 px-2 py-3 mb-4">
            <div class="bg-primary rounded-3 p-2">
                <i class="bi bi-shop fs-4"></i>
            </div>

            <div class="flex-grow-1">
                <h5 class="fw-bold mb-0">NEXORA POS</h5>
                <small class="text-secondary">Management System</small>
            </div>

            <!-- TOMBOL TUTUP MOBILE -->
            <button class="btn btn-link text-white d-md-none p-1" @click="tutupSidebar">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        </div>

        <!-- MENU UTAMA -->
        <div class="text-secondary small fw-bold px-2 mb-3">
            MENU UTAMA
        </div>

        <nav class="nav flex-column gap-2">

            <!-- DASHBOARD -->
            <RouterLink to="/dashboard" class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-3"
                exact-active-class="active">
                <i class="bi bi-grid-1x2-fill fs-5"></i>
                <span>Dashboard</span>
            </RouterLink>

            <!-- MASTER DATA -->
            <div>
                <button type="button"
                    class="nav-link w-100 d-flex align-items-center gap-3 rounded-3 px-3 py-3 border-0" :class="{
                        'dropdown-active':
                            route.path.startsWith('/produk') ||
                            route.path.startsWith('/customer')
                    }" @click="masterDropdown = !masterDropdown">
                    <i class="bi bi-database-fill fs-5"></i>

                    <span class="flex-grow-1 text-start">
                        Master Data
                    </span>

                    <i class="bi" :class="masterDropdown ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                </button>

                <div v-show="masterDropdown" class="submenu d-flex flex-column gap-1 mt-2 ms-3">
                    <RouterLink to="/produk" class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2"
                        exact-active-class="active">
                        <i class="bi bi-box-seam"></i>
                        <span>Data Produk</span>
                    </RouterLink>

                    <RouterLink to="/customer" class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2"
                        exact-active-class="active">
                        <i class="bi bi-shop-window"></i>
                        <span>Data Customer / Toko</span>
                    </RouterLink>
                </div>
            </div>

            <!-- KIRIM -->
            <div>
                <button type="button"
                    class="nav-link w-100 d-flex align-items-center gap-3 rounded-3 px-3 py-3 border-0"
                    :class="{ 'dropdown-active': route.path.startsWith('/kirim') }"
                    @click="kirimDropdown = !kirimDropdown">
                    <i class="bi bi-truck fs-5"></i>

                    <span class="flex-grow-1 text-start">
                        Kirim
                    </span>

                    <i class="bi" :class="kirimDropdown ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                </button>

                <div v-show="kirimDropdown" class="submenu d-flex flex-column gap-1 mt-2 ms-3">
                    <RouterLink to="/kirim" class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2"
                        exact-active-class="active">
                        <i class="bi bi-table"></i>
                        <span>Data Kirim</span>
                    </RouterLink>

                    <RouterLink to="/kirim/tambah" class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2"
                        exact-active-class="active">
                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Data Kirim</span>
                    </RouterLink>
                </div>
            </div>

            <!-- TERJUAL -->
            <div>
                <button type="button"
                    class="nav-link w-100 d-flex align-items-center gap-3 rounded-3 px-3 py-3 border-0"
                    :class="{ 'dropdown-active': route.path.startsWith('/terjual') }"
                    @click="terjualDropdown = !terjualDropdown">
                    <i class="bi bi-cart-check fs-5"></i>

                    <span class="flex-grow-1 text-start">
                        Terjual
                    </span>

                    <i class="bi" :class="terjualDropdown ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                </button>

                <div v-show="terjualDropdown" class="submenu d-flex flex-column gap-1 mt-2 ms-3">
                    <RouterLink to="/terjual" class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2"
                        exact-active-class="active">
                        <i class="bi bi-table"></i>
                        <span>Data Terjual</span>
                    </RouterLink>

                    <RouterLink to="/terjual/tambah"
                        class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2"
                        exact-active-class="active">
                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Data Terjual</span>
                    </RouterLink>
                </div>
            </div>

        </nav>

        <div class="flex-grow-1"></div>

        <!-- HELP -->
        <div class="d-flex align-items-center gap-3 bg-secondary bg-opacity-25 rounded-3 p-3 mb-3">
            <i class="bi bi-headset fs-4 text-info"></i>

            <div>
                <div class="fw-semibold small">
                    Butuh bantuan?
                </div>

                <small class="text-secondary">
                    Hubungi administrator
                </small>
            </div>
        </div>

        <!-- PROFILE -->
        <div class="border-top border-secondary pt-3 d-flex align-items-center gap-3">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                style="width: 40px; height: 40px; flex-shrink: 0;">
                AD
            </div>

            <div class="flex-grow-1">
                <div class="fw-semibold small">
                    Administrator
                </div>

                <small class="text-secondary">
                    Super Admin
                </small>
            </div>

            <button class="btn btn-link text-secondary p-1" title="Logout" aria-label="Logout">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </button>
        </div>

    </aside>
</template>

<style scoped>
/* SIDEBAR DESKTOP */
.sidebar {
    width: 260px;
    flex-shrink: 0;
    min-height: 100vh;
    height: 100vh;
    position: sticky;
    top: 0;
    overflow-y: auto;
    z-index: 1000;
}

.nav-link {
    color: #adb5bd;
    font-size: 14px;
    font-weight: 500;
    transition: all .2s ease;
    text-decoration: none;
}

.nav-link:hover {
    background-color: #343a40;
    color: white;
    transform: translateX(3px);
}

.nav-link.active {
    background-color: #5d5fe5;
    color: white;
    box-shadow: 0 4px 12px rgba(93, 95, 229, .2);
}

.nav-link.active:hover {
    background-color: #7475f5;
}

.dropdown-active {
    background-color: #343a40;
    color: white;
}

.submenu {
    border-left: 2px solid #495057;
    padding-left: 10px;
}

.submenu .nav-link {
    font-size: 13px;
}

.submenu .nav-link:hover {
    background-color: #343a40;
    color: white;
}

.nav-link:focus-visible {
    outline: 2px solid #a5b4fc;
    outline-offset: 3px;
}

/* NAVBAR MOBILE */
.mobile-navbar {
    display: none;
}

.sidebar-overlay {
    display: none;
}

/* MODE HP */
@media (max-width: 767.98px) {
    .main>aside {
        position: fixed !important;
        top: 0;
        left: 0;
        width: 280px !important;
        height: 100dvh;
        z-index: 1050;
        transition: transform 0.3s ease;
    }

    .main>main {
        width: 100%;
        min-width: 0;
        margin-left: 0;
    }
}
</style>
