<script setup>
import Navbarcomponent from '@/components/navbarcomponent.vue'
import { RouterView } from 'vue-router'
</script>

<template>
    <div class="main">

        <!-- SIDEBAR -->
        <aside class="sidebar-wrapper">
            <Navbarcomponent />
        </aside>

        <!-- AREA KANAN -->
        <div class="right-content">

            <!-- TOP NAVBAR -->
            <nav class="navbar top-navbar bg-1 shadow-sm border-0">
                <div class="container-fluid">

                    <a style="color: #fff;" class="navbar-brand fw-bold mb-0" href="#">
                        <i class="bi bi-grid-fill me-2"></i>
                        Manage smarter, Sell Batter
                    </a>

                    <div class="d-flex align-items-center gap-3">
                        <span class="small">
                            <i class="bi bi-person-circle me-1"></i>
                            Administrator
                        </span>
                    </div>

                </div>
            </nav>

            <!-- KONTEN -->
            <main style="font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;" class="main-content">
                <RouterView />
            </main>

        </div>

    </div>
</template>

<style scoped>
.main {
    min-height: 100vh;
    width: 100%;
    background: #f3f6fc;
}

/* SIDEBAR */
.sidebar-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 254px;
    height: 100vh;
    z-index: 1100;
}

/* AREA KANAN */
.right-content {
    margin-left: 254px;
    width: calc(100% - 254px);
    min-height: 100vh;
    box-sizing: border-box;
}

/* NAVBAR */
.top-navbar {
    color: #fff;
    background: #276FF5;
    position: fixed;
    top: 0;
    left: 254px;
    right: 0;
    height: 64px;
    z-index: 1050;
    padding: 0 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

/* KONTEN */
.main-content {
    width: 100%;
    min-height: 100vh;
    padding: 88px 24px 24px;
    box-sizing: border-box;
}

/* MOBILE */
@media (max-width: 767.98px) {

    .sidebar-wrapper {
        width: 0;
    }

    .right-content {
        width: 100%;
        margin-left: 0;
    }

    .top-navbar {
        left: 0;
        padding: 0 16px;
    }

    .main-content {
        padding: 80px 16px 16px;
    }
}
</style>