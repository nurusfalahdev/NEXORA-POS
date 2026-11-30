<script setup>
import Navbarcomponent from '@/components/navbarcomponent.vue';
import { RouterView } from 'vue-router';

</script>
<template>
    <div class="main d-flex min-vh-100 bg-light">

        <aside class="flex-shrink-0 vh-100 position-sticky top-0">
            <!-- Sidebar -->
            <Navbarcomponent />
        </aside>

        <!-- Konten Utama -->
        <main class="flex-grow-1 p-4">
            <RouterView></RouterView>
        </main>

    </div>
</template>