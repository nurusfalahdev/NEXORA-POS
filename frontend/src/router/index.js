
import Dashboardview from "@/views/dashboardview.vue";
import { createRouter, createWebHistory } from "vue-router";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),

  routes: [
    // REDIRECT
    {
      path: "/",
      redirect: "/dashboard",
    },

    // DASHBOARD
    {
      path: "/dashboard",
      name: "dashboard",
      component: Dashboardview,
    },

    // MASTER DATA
    {
      path: "/produk",
      name: "produk",
      component: () => import("@/views/mastrerdata/produkview.vue"),
    },
    {
      path: "/customer",
      name: "customer",
      component: () => import("@/views/mastrerdata/customerview.vue"),
    },
    // PENGIRIMAN
    {
      path: "/kirim",
      name: "kirim",
      component: () => import("@/views/kirim/kirimview.vue"),
    },
    {
      path: "/kirim/tambah",
      name: "tambahkirim",
      component: () => import("@/views/kirim/tambahkirimview.vue"),
    },

    // NOTA KIRIM
    {
      path: "/nota",
      name: "notaKirim",
      component: () => import("@/views/notaview.vue"),
    },
    {
      path: "/nota/:id",
      name: "cetakNotaKirim",
      component: () => import("@/views/notaview.vue"),
    },
    {
      path: "/detailnota/:id",
      name: "detailNotaKirim",
      component: () => import("@/views/kirim/detailnotaview.vue"),
    },


    // PENJUALAN
    {
      path: "/terjual",
      name: "terjual",
      component: () => import("@/views/jual/jualview.vue"),
    },
    {
      path: "/terjual/tambah",
      name: "tambahterjual",
      component: () => import("@/views/jual/formPenjualanview.vue"),
    },
    {
      path: "/show/:id",
      name: "show",
      component: () => import("@/views/jual/showview.vue"),
    },

    // NOTA PENJUALAN
    {
      path: "/notaTagihan/:id",
      name: "notaTagihan",
      component: () => import("@/views/notaTagihanview.vue"),
    },
  ],
});

export default router;
