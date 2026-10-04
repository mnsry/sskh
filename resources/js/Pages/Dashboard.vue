<script setup>
import { computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);
const user = computed(() => page.props.auth?.user);

const logoutForm = useForm({});

function logout() {
    logoutForm.post(routes.value.auth.logout);
}
</script>

<template>
    <div class="container-fluid px-3 px-md-4 py-3 py-md-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div class="d-flex align-items-center gap-2">
                <div
                    class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center"
                    style="width: 44px; height: 44px;"
                >
                    <i class="bi bi-lightning-charge-fill fs-4"></i>
                </div>

                <div>
                    <div class="fw-bold">
                        منصوری
                    </div>

                    <small class="text-secondary">
                        مدیریت سیستم
                    </small>
                </div>
            </div>

            <button
                type="button"
                class="btn btn-light border rounded-3"
                :disabled="logoutForm.processing"
                @click="logout"
            >
                <i class="bi bi-box-arrow-left text-danger"></i>
            </button>

        </div>

        <div
            v-if="page.props.flash?.message"
            class="alert"
            :class="`alert-${page.props.flash?.message_type ?? 'secondary'}`"
        >
            {{ page.props.flash.message }}
        </div>

        <!-- Welcome -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
            <div class="card-body p-3 p-md-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <div class="text-secondary small mb-1">
                            خوش آمدید
                        </div>

                        <h4 class="fw-bold mb-1">
                            {{ user?.name || user?.mobile || 'کاربر' }}
                        </h4>

                        <div class="text-secondary small">
                            امروز چه کاری انجام می‌دهید؟
                        </div>
                    </div>

                    <div
                        class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 52px; height: 52px;"
                    >
                        <i class="bi bi-person fs-3"></i>
                    </div>

                </div>

            </div>
        </div>


        <!-- Quick Actions -->
        <div class="mb-3">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">
                    دسترسی سریع
                </h6>
            </div>

            <div class="row g-2">

                <div class="col-6 col-md-3">
                    <Link
                        :href="routes.users.index"
                        class="card border-0 shadow-sm rounded-4 text-decoration-none h-100"
                    >
                        <div class="card-body p-3">

                            <div
                                class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center mb-3"
                                style="width: 42px; height: 42px;"
                            >
                                <i class="bi bi-people fs-5"></i>
                            </div>

                            <div class="fw-semibold text-dark">
                                کاربران
                            </div>

                            <small class="text-secondary">
                                مدیریت کاربران
                            </small>

                        </div>
                    </Link>
                </div>


                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3">

                            <div
                                class="bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center mb-3"
                                style="width: 42px; height: 42px;"
                            >
                                <i class="bi bi-box-seam fs-5"></i>
                            </div>

                            <div class="fw-semibold">
                                تجهیزات
                            </div>

                            <small class="text-secondary">
                                محصولات و تجهیزات
                            </small>

                        </div>
                    </div>
                </div>


                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3">

                            <div
                                class="bg-warning-subtle text-warning rounded-3 d-flex align-items-center justify-content-center mb-3"
                                style="width: 42px; height: 42px;"
                            >
                                <i class="bi bi-send fs-5"></i>
                            </div>

                            <div class="fw-semibold">
                                درخواست‌ها
                            </div>

                            <small class="text-secondary">
                                درخواست‌های تأمین
                            </small>

                        </div>
                    </div>
                </div>


                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3">

                            <div
                                class="bg-info-subtle text-info rounded-3 d-flex align-items-center justify-content-center mb-3"
                                style="width: 42px; height: 42px;"
                            >
                                <i class="bi bi-building fs-5"></i>
                            </div>

                            <div class="fw-semibold">
                                شرکت‌ها
                            </div>

                            <small class="text-secondary">
                                مجموعه‌ها و اعضا
                            </small>

                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- Overview -->
        <div class="mb-3">

            <h6 class="fw-bold mb-2">
                نمای کلی
            </h6>

            <div class="row g-2">

                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-3">

                            <div class="text-secondary small mb-2">
                                کاربران
                            </div>

                            <div class="fs-4 fw-bold">
                                —
                            </div>

                            <small class="text-secondary">
                                کاربران سیستم
                            </small>

                        </div>
                    </div>
                </div>


                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-3">

                            <div class="text-secondary small mb-2">
                                درخواست‌ها
                            </div>

                            <div class="fs-4 fw-bold">
                                —
                            </div>

                            <small class="text-secondary">
                                درخواست فعال
                            </small>

                        </div>
                    </div>
                </div>


                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-3">

                            <div class="text-secondary small mb-2">
                                تجهیزات
                            </div>

                            <div class="fs-4 fw-bold">
                                —
                            </div>

                            <small class="text-secondary">
                                ثبت شده
                            </small>

                        </div>
                    </div>
                </div>


                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-3">

                            <div class="text-secondary small mb-2">
                                شرکت‌ها
                            </div>

                            <div class="fs-4 fw-bold">
                                —
                            </div>

                            <small class="text-secondary">
                                مجموعه‌ها
                            </small>

                        </div>
                    </div>
                </div>

            </div>

        </div>


        <!-- Main Menu -->
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body p-3">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h6 class="fw-bold mb-0">
                        منوی سیستم
                    </h6>

                    <i class="bi bi-grid text-secondary"></i>

                </div>


                <div class="list-group list-group-flush">

                    <Link
                        :href="routes.users.index"
                        class="list-group-item list-group-item-action border-0 px-0 py-3"
                    >
                        <div class="d-flex align-items-center">

                            <div
                                class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center me-3"
                                style="width: 42px; height: 42px;"
                            >
                                <i class="bi bi-people"></i>
                            </div>

                            <div class="flex-grow-1">
                                <div class="fw-semibold">
                                    مدیریت کاربران
                                </div>

                                <small class="text-secondary">
                                    ایجاد، ویرایش و مدیریت کاربران
                                </small>
                            </div>

                            <i class="bi bi-chevron-left text-secondary"></i>

                        </div>
                    </Link>


                    <div class="list-group-item border-0 px-0 py-3">

                        <div class="d-flex align-items-center">

                            <div
                                class="bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center me-3"
                                style="width: 42px; height: 42px;"
                            >
                                <i class="bi bi-lightning-charge"></i>
                            </div>

                            <div class="flex-grow-1">
                                <div class="fw-semibold">
                                    تجهیزات برق
                                </div>

                                <small class="text-secondary">
                                    محصولات و تجهیزات الکتریکی
                                </small>
                            </div>

                            <span class="badge bg-secondary-subtle text-secondary">
                                به‌زودی
                            </span>

                        </div>

                    </div>


                    <div class="list-group-item border-0 px-0 py-3">

                        <div class="d-flex align-items-center">

                            <div
                                class="bg-warning-subtle text-warning rounded-3 d-flex align-items-center justify-content-center me-3"
                                style="width: 42px; height: 42px;"
                            >
                                <i class="bi bi-send"></i>
                            </div>

                            <div class="flex-grow-1">
                                <div class="fw-semibold">
                                    درخواست‌های تأمین
                                </div>

                                <small class="text-secondary">
                                    مدیریت درخواست‌های خرید و تأمین
                                </small>
                            </div>

                            <span class="badge bg-secondary-subtle text-secondary">
                                به‌زودی
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</template>
