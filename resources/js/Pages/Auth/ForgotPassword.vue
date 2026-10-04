<script setup>
import { computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);

const form = useForm({
    mobile: '',
});

function onMobileInput(event) {
    form.mobile = event.target.value
        .replace(/\D/g, '')
        .slice(0, 11);
}

function send() {
    form.clearErrors('mobile');

    form.post(routes.value.auth.forgotPasswordStore, {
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

                            <h4 class="mb-2">
                                فراموشی رمز عبور
                            </h4>

                            <div class="text-secondary">
                                شماره موبایل خود را وارد کنید
                            </div>

                        </div>

                        <div
                            v-if="page.props.flash?.success"
                            class="alert alert-success"
                        >
                            {{ page.props.flash.success }}
                        </div>

                        <form @submit.prevent="send">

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

                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                                :disabled="form.processing"
                            >
                                <span
                                    v-if="form.processing"
                                    class="spinner-border spinner-border-sm me-2"
                                ></span>

                                دریافت رمز جدید
                            </button>

                        </form>

                        <Link
                            :href="routes.auth.login"
                            class="btn btn-secondary w-100 mt-2"
                        >
                            بازگشت به ورود
                        </Link>

                    </div>
                </div>

            </div>
        </div>
    </div>
</template>
