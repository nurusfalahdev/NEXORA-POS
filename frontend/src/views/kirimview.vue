<template>
    <div class="container">
        <h2 class="fw-bold">Halaman Invoice</h2>
        <p>Buat invoice anda dengan benar</p>

        <div class="content">
            <!-- button and filter -->
            <div class="button-filter d-flex gap gap-2">
                <div class="cari">
                    <input type="text" placeholder="Carii...." class="form-control" v-model="keyword">
                </div>

                <div class="filter">
                    <select name="" id="" class="form-control">
                        <option value="">Urutkan</option>
                    </select>
                </div>
                <div class="reset">
                    <button class="btn-solid theme-inverse" type="reset">Reset</button>
                </div>

            </div>
            <!-- table inv -->
            <div class="mt-5">
                <h3>Daftar Invoice</h3>

                <div class="table-inv">
                    <table class="table table-striped table-bordered text-center table-hover">
                        <thead>
                            <tr>
                                <th scope="col">Nomor</th>
                                <th scope="col">No Nota</th>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Customer/toko</th>
                                <th scope="col">Keterangan</th>
                                <th scope="col">Total</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(data, index) in dataPagination" :key="data.id">
                                <td>{{ (currentPage - 1) * perPage + index + 1 }}</td>
                                <td>{{ data.no_nota }}</td>
                                <td>{{ data.tanggal }}</td>
                                <td>{{ data.customer?.nama || '-' }}</td>
                                <td>{{ data.keterangan }}</td>
                                <td>{{ formatRupiah(data.total) }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn-solid theme-success" @click="showNota(data)">
                                            <i class="bi bi-eye"></i> Show
                                        </button>

                                        <button class="btn btn-solid theme-danger btn-sm" @click="hapusNota(data)">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="8" v-if="nota.length === 0">
                                    <i class="bi bi-file-earmark-text fs-1 text-secondary"></i>

                                    <h5 class="mt-3">Data Invoice Kosong</h5>

                                    <p class="text-secondary">
                                        Belum ada invoice yang tersedia.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>


<script setup>
import { ref, onMounted, computed, watch } from "vue";
import { useRouter } from 'vue-router';
import Swal from "sweetalert2";

const router = useRouter();
// Menampung data invoice
const nota = ref([]);

// Pengaturan pagination
const currentPage = ref(1);
const perPage = ref(10);

// Pencarian
const keyword = ref('');

// Filter pencarian
const cari = computed(() => {
    return nota.value.filter((item) => {
        const pencarian = keyword.value.toLowerCase();

        return (
            String(item.no_nota || '').toLowerCase().includes(pencarian) ||
            String(item.customer?.nama || '').toLowerCase().includes(pencarian) ||
            String(item.customer?.customer_id || '').toLowerCase().includes(pencarian)
        );
    });
});

// Menghitung jumlah halaman
const totalPages = computed(() => {
    return Math.ceil(cari.value.length / perPage.value);
});

// Data yang ditampilkan berdasarkan halaman
const dataPagination = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    const end = start + perPage.value;

    return cari.value.slice(start, end);
});

// Jika mencari, kembali ke halaman pertama
watch(keyword, () => {
    currentPage.value = 1;
});

// Fungsi pindah halaman
const changePage = (page) => {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
    }
};

// Mengambil data dari Laravel API
const getnota = async () => {
    try {
        const response = await fetch('http://localhost:8000/api/kirim');

        if (!response.ok) {
            throw new Error('Gagal mengambil data invoice');
        }

        const hasil = await response.json();

        nota.value = hasil.data || [];

    } catch (error) {
        console.error(error.message);
    }
};

const showNota = (data) => {
    router.push({ name: 'detailnota', params: { id: data.id } });
};



const hapusNota = async (data) => {

    const konfirmasi = await Swal.fire({
        title: 'Hapus Invoice?',
        text: `Apakah kamu yakin ingin menghapus ${data.no_nota}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    });

    if (!konfirmasi.isConfirmed) return;

    try {
        const response = await fetch(
            `http://localhost:8000/api/kirim/${data.id}`,
            {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || 'Gagal menghapus invoice');
        }

        await Swal.fire({
            title: 'Berhasil!',
            text: 'Invoice berhasil dihapus.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        });

        // Ambil ulang data invoice
        await getnota();

    } catch (error) {
        Swal.fire({
            title: 'Gagal!',
            text: error.message,
            icon: 'error'
        });

        console.error(error);
    }
};



const formatRupiah = (angka) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(angka || 0);
};

// Dijalankan ketika halaman dibuka
onMounted(() => {
    getnota();
});
</script>
