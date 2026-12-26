
import Dashboardview from "@/views/dashboardview.vue";
import { createRouter, createWebHistory } from "vue-router";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),

  routes: [
    {
      path: "/",
      redirect: "/dashboard",
    },

    // Dashboard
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

    // KIRIM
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
    {
      path: "/nota",
      name: "nota",
      component: () => import("@/views/notaview.vue"),
    },
    {
      path: "/nota/:id",
      name: "cetaknota",
      component: () => import("@/views/notaview.vue"),
    },
    {
      path: "/detailnota/:id",
      name: "detailnota",
      component: () => import("@/views/kirim/detailnotaview.vue"),
    },

    // TERJUAL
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
      path: "/notaTagihan",
      name: "nota",
      component: () => import("@/views/notaTagihanview.vue"),
    },
  ],
});

export default router;
