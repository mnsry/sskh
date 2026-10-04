<script setup>
import {computed, ref} from 'vue';
import {Link, router, usePage} from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);
const roles = computed(() => page.props.roles);

const search = ref(page.props.filters?.search ?? '');

function fillRoute(template, id) {
    return template.replace(':id', String(id));
}

function showUrl(id) {
    return fillRoute(routes.value.roles.show, id);
}

function editUrl(id) {
    return fillRoute(routes.value.roles.edit, id);
}

function destroyUrl(id) {
    return fillRoute(routes.value.roles.destroy, id);
}

function searchRoles() {
    router.get(
        routes.value.roles.index,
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
        routes.value.roles.index,
        {},
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    );
}

function deleteRole(role) {
    if (!confirm(`نقش «${role.name}» حذف شود؟`)) {
        return;
    }

    router.delete(
        destroyUrl(role.id),
        {
            preserveScroll: true,
        }
    );
}
</script>

<template>
    <div class="container-fluid px-3 py-3">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h5 class="mb-1">
                    نقش‌ها
                </h5>

                <div class="text-secondary small">
                    مدیریت نقش‌ها و دسترسی‌ها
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
                    :href="routes.users.index"
                    class="btn btn-sm btn-success"
                    title="کاربران"
                >
                    <i class="bi bi-person"></i>
                </Link>

                <Link
                    :href="routes.roles.create"
                    class="btn btn-sm btn-primary"
                    title="افزودن نقش"
                >
                    <i class="bi bi-plus-lg"></i>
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
                    @submit.prevent="searchRoles"
                >

                    <input
                        v-model="search"
                        type="search"
                        class="form-control"
                        placeholder="جستجوی نقش..."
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


        <!-- Roles -->
        <div class="row g-3">

            <div
                v-for="role in roles.data"
                :key="role.id"
                class="col-12"
            >

                <div class="card shadow-sm">

                    <div class="card-body">

                        <!-- Title -->
                        <h5 class="card-header text-center">
                            {{ role.name }}
                        </h5>


                        <!-- Actions -->
                        <div class="d-flex justify-content-end gap-2 p-1">

                            <Link
                                :href="showUrl(role.id)"
                                class="btn btn-sm btn-outline-primary"
                                title="مشاهده"
                            >
                                <i class="bi bi-eye"></i>
                            </Link>

                            <Link
                                :href="editUrl(role.id)"
                                class="btn btn-sm btn-warning"
                                title="ویرایش"
                            >
                                <i class="bi bi-pencil"></i>
                            </Link>

                            <button
                                @click.prevent="deleteRole(role)"
                                class="btn btn-sm btn-danger"
                                title="حذف"
                            >
                                <i class="bi bi-trash"></i>
                            </button>

                        </div>


                        <!-- Details -->
                        <ul class="list-group list-group-flush small mt-2">

                            <!-- Users -->
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center p-1"
                            >
                                <span>
                                    کاربران
                                </span>

                                <span class="badge bg-primary">
                                    {{ role.users_count }}
                                </span>
                            </li>


                            <!-- Permissions -->
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center p-1"
                            >
                                <span>
                                    دسترسی‌ها
                                </span>

                                <span class="badge bg-secondary">
                                    {{ role.permissions_count }}
                                </span>
                            </li>


                            <!-- Guard -->
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center p-1"
                            >
                                <span>
                                    Guard
                                </span>

                                <span class="text-muted">
                                    {{ role.guard_name }}
                                </span>
                            </li>

                        </ul>

                    </div>

                </div>

            </div>


            <!-- Empty -->
            <div
                v-if="!roles.data.length"
                class="col-12"
            >

                <div class="card shadow-sm">

                    <div class="card-body text-center py-5">

                        <i class="bi bi-shield-lock fs-1 text-secondary"></i>

                        <div class="mt-3">
                            نقشی پیدا نشد.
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
            v-if="roles.links && roles.links.length > 3"
            class="mt-3"
        >

            <div class="d-flex justify-content-center">

                <div class="btn-group">

                    <Link
                        v-for="(link, index) in roles.links"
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