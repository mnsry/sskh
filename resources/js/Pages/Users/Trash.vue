<script setup>
import {computed, ref} from 'vue';
import {Link, router, usePage} from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);
const users = computed(() => page.props.users);

const search = ref(page.props.filters?.search ?? '');

function fillRoute(template, id) {
    return template.replace(':id', String(id));
}

function restoreUrl(id) {
    return fillRoute(routes.value.users.restore, id);
}

function forceDestroyUrl(id) {
    return fillRoute(routes.value.users.forceDestroy, id);
}

function searchUsers() {
    router.get(
        routes.value.users.trash,
        {
            search: search.value || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    );
}

function clearSearch() {
    search.value = '';

    router.get(
        routes.value.users.trash,
        {},
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    );
}

function restoreUser(user) {
    if (!confirm(`کاربر «${user.name || user.mobile}» بازیابی شود؟`)) {
        return;
    }

    router.patch(
        restoreUrl(user.id),
        {},
        {
            preserveScroll: true,
        }
    );
}

function forceDeleteUser(user) {
    if (
        !confirm(
            `کاربر «${user.name || user.mobile}» برای همیشه حذف شود؟\n\nاین عملیات قابل بازگشت نیست.`
        )
    ) {
        return;
    }

    router.delete(
        forceDestroyUrl(user.id),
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
                    کاربران حذف‌شده
                </h5>

                <div class="text-secondary small">
                    مدیریت و بازیابی کاربران حذف‌شده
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
                    :href="routes.dashboard"
                    class="btn btn-sm btn-outline-secondary"
                    title="داشبورد"
                >
                    <i class="bi bi-speedometer2"></i>
                </Link>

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


        <!-- Search -->
        <div class="card border-0 shadow-sm mb-3">

            <div class="card-body p-2">

                <form
                    class="d-flex gap-2"
                    @submit.prevent="searchUsers"
                >

                    <input
                        v-model="search"
                        type="search"
                        class="form-control"
                        placeholder="جستجوی نام یا موبایل..."
                    >

                    <button
                        type="submit"
                        class="btn btn-primary px-3"
                        title="جستجو"
                    >
                        <i class="bi bi-search"></i>
                    </button>

                    <button
                        v-if="search"
                        type="button"
                        class="btn btn-outline-secondary px-3"
                        @click="clearSearch"
                        title="پاک کردن جستجو"
                    >
                        <i class="bi bi-x-lg"></i>
                    </button>

                </form>

            </div>

        </div>


        <!-- Deleted Users -->
        <div class="row g-3">

            <div
                v-for="user in users.data"
                :key="user.id"
                class="col-12"
            >

                <div class="card shadow-sm border-danger">

                    <div class="card-body">

                        <!-- Title -->
                        <h5 class="card-header text-center">
                            {{ user.name || 'بدون نام' }}
                        </h5>


                        <!-- Mobile / Actions -->
                        <div class="d-flex justify-content-between align-items-center p-1">

                            <div>
                                <small class="text-muted">
                                    {{ user.mobile }}
                                </small>
                            </div>

                            <div class="d-flex gap-2">

                                <!-- Restore -->
                                <button
                                    @click.prevent="restoreUser(user)"
                                    class="btn btn-sm btn-success"
                                    title="بازیابی"
                                >
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>

                                <!-- Permanent Delete -->
                                <button
                                    @click.prevent="forceDeleteUser(user)"
                                    class="btn btn-sm btn-danger"
                                    title="حذف دائمی"
                                >
                                    <i class="bi bi-trash3"></i>
                                </button>

                            </div>

                        </div>


                        <!-- Details -->
                        <ul class="list-group list-group-flush small mt-2">

                            <!-- Status -->
                            <li class="list-group-item d-flex justify-content-between align-items-center p-1">

                                <span>
                                    وضعیت قبل از حذف
                                </span>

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

                            </li>


                            <!-- Deleted At -->
                            <li class="list-group-item d-flex justify-content-between align-items-center p-1">

                                <span>
                                    تاریخ حذف
                                </span>

                                <span class="text-muted">
                                    {{ formatDate(user.deleted_at) }}
                                </span>

                            </li>

                        </ul>

                    </div>

                </div>

            </div>


            <!-- Empty -->
            <div
                v-if="!users.data.length"
                class="col-12"
            >

                <div class="card shadow-sm">

                    <div class="card-body text-center py-5">

                        <i class="bi bi-trash3 fs-1 text-secondary"></i>

                        <div class="mt-3">
                            کاربر حذف‌شده‌ای پیدا نشد.
                        </div>

                        <small class="text-muted">
                            کاربران حذف‌شده در این بخش نمایش داده می‌شوند.
                        </small>

                    </div>

                </div>

            </div>

        </div>


        <!-- Pagination -->
        <div
            v-if="users.links && users.links.length > 3"
            class="mt-3"
        >

            <div class="d-flex justify-content-center">

                <div class="btn-group">

                    <Link
                        v-for="(link, index) in users.links"
                        :key="index"
                        :href="link.url || '#'"
                        class="btn btn-sm"
                        :class="[
                            link.active
                                ? 'btn-primary'
                                : 'btn-outline-secondary',
                            !link.url ? 'disabled' : ''
                        ]"
                        preserve-scroll
                        v-html="link.label"
                    />

                </div>

            </div>

        </div>

    </div>
</template>
