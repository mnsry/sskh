<script setup>
import { computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);

const form = useForm({
    mobile: '',
    password: '',
});

function normalizeMobile(value) {
    return value
        .replace(/\D/g, '')
        .slice(0, 11);
}

function onMobileInput(event) {
    form.mobile = normalizeMobile(event.target.value);
}

function login() {
    form.clearErrors('mobile');

    form.post(routes.value.auth.loginStore, {
        preserveScroll: true,
    });
}
</script>

<template>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-5 col-lg-4">

                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <div class="text-center mb-4">

                            <div
                                v-if="page.props.flash?.message"
                                class="alert"
                                :class="`alert-${page.props.flash?.message_type ?? 'secondary'}`"
                            >
                                {{ page.props.flash.message }}
                            </div>

                            <div class="text-secondary">
                                سامانه حسابداری آنلاین
                            </div>

                        </div>

                        <form @submit.prevent="login">

                            <!-- Mobile -->

                            <div class="mb-3">

                                <label for="mobile" class="form-label">
                                    شماره موبایل
                                </label>

                                <input
                                    id="mobile"
                                    :value="form.mobile"
                                    @input="onMobileInput"
                                    type="text"
                                    class="form-control"
                                    dir="ltr"
                                    maxlength="11"
                                    inputmode="numeric"
                                    autocomplete="tel"
                                    placeholder="09123456789"
                                    :disabled="form.processing"
                                >

                                <div
                                    v-if="form.errors.mobile"
                                    class="text-danger small mt-2"
                                >
                                    {{ form.errors.mobile }}
                                </div>

                            </div>

                            <!-- Password -->

                            <div class="mb-3">

                                <label for="password" class="form-label">
                                    رمز عبور
                                </label>

                                <input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    class="form-control"
                                    dir="ltr"
                                    autocomplete="current-password"
                                    placeholder="رمز عبور"
                                    :disabled="form.processing"
                                >

                                <div
                                    v-if="form.errors.password"
                                    class="text-danger small mt-2"
                                >
                                    {{ form.errors.password }}
                                </div>

                            </div>

                            <!-- Login -->

                            <button
                                type="submit"
                                class="btn btn-primary w-100 mt-3"
                                :disabled="form.processing"
                            >
                                <span
                                    v-if="form.processing"
                                    class="spinner-border spinner-border-sm me-2"
                                    role="status"
                                ></span>

                                ورود
                            </button>

                            <Link
                                :href="routes.auth.forgotPassword"
                                class="btn btn-outline-secondary w-100 mt-2"
                            >
                                فراموشی رمز عبور
                            </Link>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</template>
