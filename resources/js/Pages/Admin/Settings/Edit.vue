<template>
    <Head>
        <title>Pengaturan Sekolah</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-10 col-lg-8">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h5><i class="fa fa-school me-2"></i>Pengaturan Identitas Sekolah</h5>
                        <hr>
                        <form @submit.prevent="submit">
                            <div class="mb-3">
                                <label class="form-label">Nama sekolah</label>
                                <input v-model="form.school_name" type="text" class="form-control" maxlength="255" required>
                                <div v-if="errors.school_name" class="text-danger mt-1">{{ errors.school_name }}</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea v-model="form.address" class="form-control" rows="3" maxlength="1000"></textarea>
                                <div v-if="errors.address" class="text-danger mt-1">{{ errors.address }}</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor telepon</label>
                                    <input v-model="form.phone" type="tel" class="form-control" maxlength="50">
                                    <div v-if="errors.phone" class="text-danger mt-1">{{ errors.phone }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input v-model="form.email" type="email" class="form-control" maxlength="255">
                                    <div v-if="errors.email" class="text-danger mt-1">{{ errors.email }}</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Logo sekolah</label>
                                <input type="file" class="form-control" accept="image/*" @input="form.logo = $event.target.files[0]">
                                <small class="form-text text-muted">Format gambar, maksimal 2 MB.</small>
                                <div v-if="errors.logo" class="text-danger mt-1">{{ errors.logo }}</div>
                                <div v-if="logoUrl" class="mt-3">
                                    <img :src="logoUrl" alt="Logo sekolah saat ini" style="max-height: 100px; max-width: 240px;">
                                </div>
                            </div>

                            <div v-if="logoUrl" class="form-check mb-3">
                                <input id="remove-logo" v-model="form.remove_logo" class="form-check-input" type="checkbox">
                                <label class="form-check-label" for="remove-logo">Hapus logo saat ini</label>
                            </div>

                            <button type="submit" class="btn btn-primary border-0 shadow">Simpan Pengaturan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import { Head } from '@inertiajs/inertia-vue3';
import { reactive } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import Swal from 'sweetalert2';

export default {
    layout: LayoutAdmin,
    components: {
        Head,
    },
    props: {
        settings: Object,
        logoUrl: String,
        errors: Object,
    },
    setup(props) {
        const form = reactive({
            school_name: props.settings.school_name || 'EduTest',
            address: props.settings.address || '',
            phone: props.settings.phone || '',
            email: props.settings.email || '',
            logo: null,
            remove_logo: false,
        });

        const submit = () => {
            Inertia.post('/admin/settings', form, {
                forceFormData: true,
                onSuccess: () => {
                    Swal.fire({
                        title: 'Tersimpan',
                        text: 'Pengaturan sekolah berhasil disimpan.',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 2000,
                    });
                },
            });
        };

        return {
            form,
            submit,
        };
    },
};
</script>
