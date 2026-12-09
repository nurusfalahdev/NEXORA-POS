<template>
    <div class="container py-4">

        <!-- HEADER -->
        <div class="d-flex align-items-center gap-3 mb-1">
            <i class="bi bi-person-fill fs-1"></i>
            <h3 class="fw-bold mb-0">
                {{ editingId ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}
            </h3>
        </div>

        <p class="text-secondary mb-4">
            Masukkan data pelanggan baru dengan lengkap.
        </p>

        <!-- FORM CUSTOMER -->
        <div ref="formSection" class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <div class="d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-person-lines-fill fs-4 text-primary"></i>
                    <h5 class="fw-bold mb-0">
                        Informasi Pelanggan / Toko
                    </h5>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <div class="flex-fill" style="flex-basis: 45%;">
                        <label for="customer" class="form-label fw-semibold">
                            Kode Customer
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-upc-scan"></i>
                            </span>

                            <input v-model="formCustomer.customer_id" type="text" id="customer_id" class="form-control"
                                placeholder="Contoh: Cust-0001" readonly>
                        </div>
                    </div>

                    <!-- NAMA -->
                    <div class="flex-fill" style="flex-basis: 45%;">
                        <label for="nama" class="form-label fw-semibold">
                            Nama Lengkap / Nama Toko
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input v-model="formCustomer.nama" type="text" id="nama" class="form-control"
                                placeholder="Masukkan nama pelanggan/toko...">
                        </div>
                    </div>

                    <!-- TELEPON -->
                    <div class="flex-fill" style="flex-basis: 45%;">
                        <label for="telepon" class="form-label fw-semibold">
                            No. Telepon
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-telephone"></i>
                            </span>

                            <input v-model="formCustomer.no_tlp" type="tel" id="telepon" class="form-control"
                                placeholder="Contoh: 081234567890">
                        </div>
                    </div>

                    <!-- ALAMAT -->
                    <div class="flex-fill" style="flex-basis: 45%;">
                        <label for="alamat" class="form-label fw-semibold">
                            Alamat
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-geo-alt"></i>
                            </span>

                            <textarea id="alamat" class="form-control" rows="2"
                                placeholder="Masukkan alamat pelanggan..." v-model="formCustomer.alamat"></textarea>
                        </div>
                    </div>


                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-end gap-2 mt-3">

                    <button type="button" class="btn-solid theme-secondary border" @click="resetForm">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </button>

                    <button @click="tambahdata" type="button" class="btn-solid theme-primary" :disabled="loading">
                        <i class="bi bi-save me-1"></i>

                        {{
                            loading
                                ? 'Menyimpan...'
                                : editingId
                                    ? 'Update Pelanggan'
                                    : 'Simpan Pelanggan'
                        }}
                    </button>

                </div>

            </div>
        </div>

        <!-- FILTER -->
        <div class="filter mt-4">

            <div class="cari">
                <div class="form-field">

                    <label for="adornField" class="form-label">
                        Search
                    </label>

                    <label class="form-control form-adorn">

                        <div class="form-adorn-icon" aria-hidden="true">
                            <i class="bi bi-search"></i>
                        </div>

                        <input type="search" class="form-ghost" id="adornField" placeholder="Search..."
                            v-model="keyword">

                    </label>

                </div>
            </div>

            <div class="print"></div>

        </div>

        <!-- TABLE CUSTOMER -->
        <table class="table table-striped table-hover text-center">

            <thead>
                <tr>
                    <th scope="col">Nomor</th>
                    <th scope="col">Kode Customer</th>
                    <th scope="col">Nama Lengkap</th>
                    <th scope="col">No Telp</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>

                <tr v-for="(cust, index) in datacari" :key="cust.customer_id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ cust.customer_id }}</td>
                    <td>{{ cust.nama }}</td>
                    <td>{{ cust.no_tlp }}</td>
                    <td>{{ cust.alamat }}</td>

                    <td>

                        <!-- EDIT -->
                        <button class="btn-solid theme-success" @click="editCustomer(cust)">
                            Edit
                        </button>

                        <!-- HAPUS -->
                        <button class="btn-solid theme-danger" @click="destroy(cust.id)">
                            Hapus
                        </button>

                    </td>
                </tr>

                <!-- EMPTY DATA -->
                <tr v-if="datacari.length === 0">

                    <td colspan="5" class="text-center py-5">

                        <i class="bi bi-box-seam fs-1 text-secondary"></i>

                        <h5 class="mt-3">
                            {{
                                keyword
                                    ? 'Data Tidak Ditemukan'
                                    : 'Data Customer Kosong'
                            }}
                        </h5>

                        <p class="text-secondary">
                            {{
                                keyword
                                    ? 'Coba pencarian lainnya.'
                                    : 'Daftarkan Customer Anda.'
                            }}
                        </p>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from "vue";
import Swal from "sweetalert2";

// DATA CUSTOMER
const customer = ref([]);
const keyword = ref('');
const loading = ref(false);

// FORM CUSTOMER
const formCustomer = ref({
    nama: '',
    customer_id: '',
    no_tlp: '',
    alamat: ''
});

// ID CUSTOMER YANG DIEDIT
const editingId = ref(null);

// REFERENSI FORM
const formSection = ref(null);


// GET CUSTOMER
const getCustomer = async () => {
    try {
        const response = await fetch(
            'http://localhost:8000/api/customer'
        );

        if (!response.ok) {
            throw new Error('Gagal mengambil data pelanggan');
        }

        const hasil = await response.json();

        customer.value = hasil.data;

    } catch (error) {
        console.error('Error:', error);
    }
};


// SEARCH CUSTOMER
const datacari = computed(() => {
    const cari = keyword.value.toLowerCase();

    return customer.value.filter((cust) => {

        return (
            String(cust.nama ?? '').toLowerCase().includes(cari) ||
            String(cust.no_tlp ?? '').toLowerCase().includes(cari) ||
            String(cust.alamat ?? '').toLowerCase().includes(cari)
        );

    });
});


// EDIT CUSTOMER
const editCustomer = async (cust) => {

    // Ambil ID pelanggan
    editingId.value = cust.id;

    // Isi form dengan data pelanggan
    formCustomer.value = {
        nama: cust.nama ?? '',
        customer_id: cust.customer_id ?? '',
        no_tlp: cust.no_tlp ?? '',
        alamat: cust.alamat ?? ''
    };

    // Tunggu DOM selesai
    await nextTick();

    // Scroll menuju form
    formSection.value?.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });

    if (!editingId.value) {
        const duplikat = customer.value.some((cust) =>
            cust.nama.toLowerCase() === formCustomer.value.nama.toLowerCase() &&
            cust.no_tlp === formCustomer.value.no_tlp
        );

        if (duplikat) {
            Swal.fire({
                icon: 'warning',
                title: 'Data Duplikat!',
                text: 'Customer dengan nama dan nomor telepon tersebut sudah terdaftar.'
            });
            return;
        }
    }

};


// RESET FORM
const resetForm = () => {

    editingId.value = null;

    formCustomer.value = {
        nama: '',
        customer_id: '',
        no_tlp: '',
        alamat: ''
    };

};


// TAMBAH DAN EDIT CUSTOMER
const tambahdata = async () => {

    if (loading.value) return;

    loading.value = true;

    try {

        // Tentukan URL
        const url = editingId.value
            ? `http://localhost:8000/api/customer/${editingId.value}`
            : 'http://localhost:8000/api/customer';

        // Tentukan method
        const method = editingId.value ? 'PUT' : 'POST';

        // Kirim data
        console.log('Data Customer:', formCustomer.value);

        const response = await fetch(url, {

            method: method,

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },

            body: JSON.stringify(formCustomer.value)

        });

        const result = await response.json();

        // VALIDASI ERROR
        if (!response.ok) {

            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',

                text: Object.values(result.errors || {})
                    .flat()
                    .join('\n') || result.message || 'Terjadi kesalahan.'
            });

            return;
        }

        // NOTIFIKASI BERHASIL
        await Swal.fire({
            icon: 'success',
            title: 'Berhasil!',

            text: editingId.value
                ? 'Data pelanggan berhasil diperbarui.'
                : 'Data pelanggan berhasil ditambahkan.',

            timer: 2000,
            showConfirmButton: false
        });

        // RESET FORM
        resetForm();

        // REFRESH DATA
        await getCustomer();

    } catch (error) {

        console.error('Error:', error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.message
        });

    } finally {

        loading.value = false;

    }

};

// LOAD DATA
onMounted(() => {
    getCustomer();
});


// nomor customer otomatis
const kode_cust = ref('cust001');


const generatekode = async () => {
    const response = await fetch('http://localhost:8000/api/customer')
    const result = await response.json()

    kode_cust.value = 'CUST' + '-' +
        String(result.data.length + 1).padStart(3, '0')
    formCustomer.value.customer_id = kode_cust.value

    //Tapi ini hanya cocok jika customer_id bukan AUTO_INCREMENT 
    // numerik. Kalau customer_id kamu AUTO_INCREMENT, 
    // kode CUST001 harus disimpan di kolom terpisah kode_customer. 
}

onMounted(() => {
    generatekode()
})


// delete data

const destroy = async (id) => {
    try {
        const konfirmasi = await Swal.fire({
            title: 'Hapus customer?',
            text: 'Data customer yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        });
        if (!konfirmasi.isConfirmed) {
            return;
        }

        const response = await fetch(`http://127.0.0.1:8000/api/customer/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json'
            }
        });

        const hasil = await response.json();

        if (!response.ok) {
            throw new Error(hasil.message || "gagal menghapus customer");
        }

        await Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'customer berhasil dihapus.',
            timer: 2000,
            showConfirmButton: false
        });

        await getCustomer();
    } catch (error) {
        console.error(error);

        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.message
        });
    }
}

</script>
