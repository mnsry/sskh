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

function showUrl(id) {
    return fillRoute(routes.value.users.show, id);
}

function editUrl(id) {
    return fillRoute(routes.value.users.edit, id);
}

function destroyUrl(id) {
    return fillRoute(routes.value.users.destroy, id);
}

function toggleActiveUrl(id) {
    return fillRoute(routes.value.users.toggleActive, id);
}

function searchUsers() {
    router.get(
        routes.value.users.index,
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
        routes.value.users.index,
        {},
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    );
}

function toggleActive(user) {
    router.patch(
        toggleActiveUrl(user.id),
        {},
        {
            preserveScroll: true,
        }
    );
}

function deleteUser(user) {
    if (!confirm(`کاربر «${user.name || user.mobile}» حذف شود؟`)) {
        return;
    }

    router.delete(
        destroyUrl(user.id),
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
                    کاربران
                </h5>

                <div class="text-secondary small">
                    مدیریت کاربران
                </div>
            </div>

            <div class="d-flex gap-2">

                <Link
                    :href="routes.dashboard"
                    class="btn btn-sm btn-secondary"
                    title="داشبورد"
                >
                    <i class="bi bi-speedometer2"></i>
                </Link>

                <Link
                    :href="routes.roles.index"
                    class="btn btn-sm btn-success"
                    title="نقش ها"
                >
                    <i class="bi bi-shield-lock"></i>
                </Link>

                <Link
                    :href="routes.users.trash"
                    class="btn btn-sm btn-outline-danger"
                    title="کاربران حذف‌شده"
                >
                    <i class="bi bi-trash"></i>
                </Link>

                <Link
                    :href="routes.users.create"
                    class="btn btn-sm btn-primary"
                    title="افزودن کاربر"
                >
                    <i class="bi bi-person-plus"></i>
                </Link>

            </div>

        </div>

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


        <!-- Users -->
        <div class="row g-3">

            <div
                v-for="user in users.data"
                :key="user.id"
                class="col-12"
            >

                <div
                    class="card shadow-sm"
                    :class="user.is_active
                        ? 'border-success'
                        : 'border-secondary'"
                >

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

                                <Link
                                    :href="showUrl(user.id)"
                                    class="btn btn-sm btn-outline-primary"
                                    title="مشاهده"
                                >
                                    <i class="bi bi-eye"></i>
                                </Link>

                                <Link
                                    :href="editUrl(user.id)"
                                    class="btn btn-sm btn-warning"
                                    title="ویرایش"
                                >
                                    <i class="bi bi-pencil"></i>
                                </Link>

                                <button
                                    @click.prevent="deleteUser(user)"
                                    class="btn btn-sm btn-danger"
                                    title="حذف"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>

                            </div>

                        </div>


                        <!-- Details -->
                        <ul class="list-group list-group-flush small mt-2">

                            <!-- Active -->
                            <li class="list-group-item d-flex justify-content-between align-items-center p-1">

                                <span>
                                    وضعیت
                                </span>

                                <div class="d-flex align-items-center gap-2">

                                <span
                                    :class="[
                                        'badge',
                                        user.is_active ? 'bg-success' : 'bg-secondary'
                                    ]"
                                >
                                    {{ user.is_active ? 'فعال' : 'غیرفعال' }}
                                </span>

                                    <button
                                        @click.prevent="toggleActive(user)"
                                        :class="[
                                            'btn btn-sm',
                                            user.is_active ? 'btn-success' : 'btn-secondary'
                                        ]"
                                        title="تغییر وضعیت"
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
                            <li class="list-group-item d-flex justify-content-between align-items-center p-1">

                                <span>
                                    آخرین فعالیت
                                </span>

                                <span class="text-muted">
                                    {{ formatDate(user.last_active_at) }}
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

                        <i class="bi bi-people fs-1 text-secondary"></i>

                        <div class="mt-3">
                            کاربری پیدا نشد.
                        </div>

                        <small class="text-muted">
                            برای جستجوی دیگری تلاش کنید.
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
