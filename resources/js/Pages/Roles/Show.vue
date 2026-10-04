<script setup>
import {computed} from 'vue';
import {Link, router, usePage} from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);
const role = computed(() => page.props.role);

function fillRoute(template, id) {
    return template.replace(':id', String(id));
}

function editUrl() {
    return fillRoute(
        routes.value.roles.edit,
        role.value.id
    );
}

function destroyUrl() {
    return fillRoute(
        routes.value.roles.destroy,
        role.value.id
    );
}

function deleteRole() {
    if (!confirm(`نقش «${role.value.name}» حذف شود؟`)) {
        return;
    }

    router.delete(
        destroyUrl(),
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
                    اطلاعات نقش
                </h5>

                <div class="text-secondary small">
                    مشاهده اطلاعات نقش
                </div>
            </div>

            <div class="d-flex gap-2">

                <Link
                    :href="routes.roles.index"
                    class="btn btn-sm btn-outline-secondary"
                    title="بازگشت به نقش‌ها"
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
                    @click="deleteRole"
                >
                    <i class="bi bi-trash"></i>
                </button>

            </div>

        </div>


        <!-- Flash Message -->
        <div
            v-if="page.props.flash?.message"
            class="alert"
            :class="`alert-${page.props.flash?.message_type ?? 'secondary'}`"
        >
            {{ page.props.flash.message }}
        </div>


        <!-- Role Card -->
        <div class="card shadow-sm">

            <div class="card-body">

                <!-- Role Header -->
                <div class="text-center py-3">

                    <div
                        class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 72px; height: 72px;"
                    >
                        <i class="bi bi-shield-lock fs-2 text-secondary"></i>
                    </div>

                    <h5 class="mb-1">
                        {{ role.name }}
                    </h5>

                    <div class="text-muted small">
                        نقش سیستم
                    </div>

                </div>


                <!-- Details -->
                <div class="border-top pt-3 mt-2">

                    <ul class="list-group list-group-flush small">

                        <!-- ID -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                شناسه نقش
                            </span>

                            <span class="badge bg-dark">
                                #{{ role.id }}
                            </span>
                        </li>


                        <!-- Name -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                نام نقش
                            </span>

                            <span>
                                {{ role.name || '—' }}
                            </span>
                        </li>


                        <!-- Guard -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                Guard
                            </span>

                            <span class="text-muted">
                                {{ role.guard_name || '—' }}
                            </span>
                        </li>


                        <!-- Users Count -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                تعداد کاربران
                            </span>

                            <span class="badge bg-primary">
                                {{ role.users_count }}
                            </span>
                        </li>


                        <!-- Permissions Count -->
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0"
                        >
                            <span>
                                تعداد دسترسی‌ها
                            </span>

                            <span class="badge bg-secondary">
                                {{ role.permissions?.length ?? 0 }}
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
                                {{ formatDate(role.created_at) }}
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
                                {{ formatDate(role.updated_at) }}
                            </span>
                        </li>

                    </ul>

                </div>


                <!-- Permissions -->
                <div class="border-top mt-3 pt-3">

                    <div class="fw-semibold mb-2">
                        دسترسی‌های نقش
                    </div>

                    <div
                        v-if="role.permissions?.length"
                        class="d-flex flex-wrap gap-2"
                    >

                        <span
                            v-for="permission in role.permissions"
                            :key="permission"
                            class="badge bg-light text-dark border"
                        >
                            {{ permission }}
                        </span>

                    </div>

                    <div
                        v-else
                        class="text-muted small"
                    >
                        این نقش هیچ دسترسی‌ای ندارد.
                    </div>

                </div>

            </div>

        </div>


        <!-- Bottom Actions -->
        <div class="d-flex gap-2 mt-3">

            <Link
                :href="routes.roles.index"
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
                @click="deleteRole"
            >
                <i class="bi bi-trash me-1"></i>
                حذف
            </button>

        </div>

    </div>
</template>