<script setup>
import {computed} from 'vue';
import {Link, router, usePage} from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);
const user = computed(() => page.props.user);

function fillRoute(template, id) {
    return template.replace(':id', String(id));
}

function editUrl() {
    return fillRoute(
        routes.value.users.edit,
        user.value.id
    );
}

function destroyUrl() {
    return fillRoute(
        routes.value.users.destroy,
        user.value.id
    );
}

function deleteUser() {
    if (!confirm(`کاربر «${user.value.name || user.value.mobile}» حذف شود؟`)) {
        return;
    }

    router.delete(
        destroyUrl(),
        {
            preserveScroll: true,
        }
    );
}
function toggleActive() {
    router.patch(
        fillRoute(
            routes.value.users.toggleActive,
            user.value.id
        ),
        {},
        {
            preserveScroll: true,
        }
    );
}

function formatDate(value) {
    if (!value) {
        return '—';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return '—';
    }

    return new Intl.DateTimeFormat('fa-IR', {
        dateStyle: 'short',
        timeStyle: 'short',
    }).format(date);
}
</script>

<template>
    <div class="container-fluid px-3 py-3">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h5 class="mb-1">
                    اطلاعات کاربر
                </h5>

                <div class="text-secondary small">
                    مشاهده اطلاعات کاربر
                </div>
            </div>

            <div class="d-flex gap-2">

                <Link
                    :href="routes.users.index"
                    class="btn btn-sm btn-outline-secondary"
                    title="بازگشت به کاربران"
                >
                    <i class="bi bi-arrow-right"></i>
                </Link>

                <Link
                    :href="editUrl()"
                    class="btn btn-sm btn-warning"
                    title="ویرایش"
                >
                    <i class="bi bi-pencil"></i>
                </Link>

                <button
                    type="button"
                    class="btn btn-sm btn-danger"
                    title="حذف"
                    @click="deleteUser"
                >
                    <i class="bi bi-trash"></i>
                </button>

            </div>

        </div>

        <div
            v-if="page.props.flash?.message"
            class="alert"
            :class="`alert-${page.props.flash?.message_type ?? 'secondary'}`"
        >
            {{ page.props.flash.message }}
        </div>


        <!-- User Card -->
        <div class="card shadow-sm">

            <div class="card-body">

                <!-- User Header -->
                <div class="text-center py-3">

                    <div
                        class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 72px; height: 72px;"
                    >
                        <i class="bi bi-person fs-2 text-secondary"></i>
                    </div>

                    <h5 class="mb-1">
                        {{ user.name || 'بدون نام' }}
                    </h5>

                    <div class="text-muted small">
                        {{ user.mobile }}
                    </div>

                </div>


                <!-- Status -->
                <div class="border-top pt-3 mt-2">

                    <ul class="list-group list-group-flush small">

                        <!-- ID -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                شناسه کاربر
                            </span>

                            <span class="badge bg-dark">
                                #{{ user.id }}
                            </span>
                        </li>


                        <!-- Name -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                نام
                            </span>

                            <span>
                                {{ user.name || '—' }}
                            </span>
                        </li>


                        <!-- Mobile -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                موبایل
                            </span>

                            <span class="text-muted">
                                {{ user.mobile || '—' }}
                            </span>
                        </li>


                        <!-- Active -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                وضعیت
                            </span>

                            <div class="d-flex align-items-center gap-2">

                                <span
                                    :class="[
                                        'badge',
                                        user.is_active
                                            ? 'bg-success'
                                            : 'bg-secondary'
                                    ]"
                                >
                                    {{ user.is_active ? 'فعال' : 'غیرفعال' }}
                                </span>

                                <button
                                    type="button"
                                    :class="[
                                        'btn btn-sm',
                                        user.is_active
                                            ? 'btn-success'
                                            : 'btn-secondary'
                                    ]"
                                    title="تغییر وضعیت"
                                    @click="toggleActive"
                                >
                                    <i
                                        :class="user.is_active
                                            ? 'bi bi-toggle-on'
                                            : 'bi bi-toggle-off'"
                                    ></i>
                                </button>

                            </div>
                        </li>


                        <!-- Last Active -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                آخرین فعالیت
                            </span>

                            <span class="text-muted">
                                {{ formatDate(user.last_active_at) }}
                            </span>
                        </li>


                        <!-- Created -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                تاریخ ایجاد
                            </span>

                            <span class="text-muted">
                                {{ formatDate(user.created_at) }}
                            </span>
                        </li>


                        <!-- Updated -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                آخرین ویرایش
                            </span>

                            <span class="text-muted">
                                {{ formatDate(user.updated_at) }}
                            </span>
                        </li>


                        <!-- Parent -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                معرف
                            </span>

                            <span v-if="user.parent">
                                {{ user.parent.name || user.parent.mobile }}
                            </span>

                            <span
                                v-else
                                class="text-muted"
                            >
                                —
                            </span>
                        </li>

                    </ul>

                </div>

            </div>

        </div>


        <!-- Bottom Actions -->
        <div class="d-flex gap-2 mt-3">

            <Link
                :href="routes.users.index"
                class="btn btn-outline-secondary flex-fill"
            >
                <i class="bi bi-arrow-right me-1"></i>
                بازگشت
            </Link>

            <Link
                :href="editUrl()"
                class="btn btn-warning flex-fill"
            >
                <i class="bi bi-pencil me-1"></i>
                ویرایش
            </Link>

            <button
                type="button"
                class="btn btn-danger flex-fill"
                @click="deleteUser"
            >
                <i class="bi bi-trash me-1"></i>
                حذف
            </button>

        </div>

    </div>
</template>
