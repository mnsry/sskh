<script setup>
import {computed, reactive} from 'vue';
import {Link, router, usePage} from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);
const role = computed(() => page.props.role);
const permissions = computed(() => page.props.permissions ?? []);

const isEdit = computed(() => !!role.value);

const form = reactive({
    name: role.value?.name ?? '',
    permissions: role.value?.permissions ?? [],
});

const errors = reactive({});

function fillRoute(template, id) {
    return template.replace(':id', String(id));
}

function backUrl() {
    if (isEdit.value) {
        return fillRoute(
            routes.value.roles.show,
            role.value.id
        );
    }

    return routes.value.roles.index;
}

function clearErrors() {
    Object.keys(errors).forEach(key => {
        delete errors[key];
    });
}

function validateName(name) {
    return /^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(name);
}

function togglePermission(permissionName) {
    const index = form.permissions.indexOf(permissionName);

    if (index === -1) {
        form.permissions.push(permissionName);
        return;
    }

    form.permissions.splice(index, 1);
}

function hasPermission(permissionName) {
    return form.permissions.includes(permissionName);
}

function submit() {
    clearErrors();

    if (!validateName(form.name)) {
        errors.name =
            'نام نقش فقط باید شامل حروف انگلیسی کوچک، عدد و خط تیره باشد.';

        return;
    }

    if (isEdit.value) {
        router.put(
            fillRoute(
                routes.value.roles.update,
                role.value.id
            ),
            {
                name: form.name,
                permissions: form.permissions,
            },
            {
                preserveScroll: true,

                onError: (validationErrors) => {
                    Object.assign(errors, validationErrors);
                },
            }
        );

        return;
    }

    router.post(
        routes.value.roles.store,
        {
            name: form.name,
            permissions: form.permissions,
        },
        {
            preserveScroll: true,

            onError: (validationErrors) => {
                Object.assign(errors, validationErrors);
            },
        }
    );
}

function permissionGroup(permissionName) {
    return permissionName.split('.')[0];
}

function permissionAction(permissionName) {
    return permissionName.split('.')[1] ?? permissionName;
}

function groupTitle(group) {
    const titles = {
        users: 'کاربران',
        roles: 'نقش‌ها',
        permissions: 'دسترسی‌ها',
    };

    return titles[group] ?? group;
}

const permissionGroups = computed(() => {
    const groups = {};

    permissions.value.forEach(permission => {
        const group = permission.name.split('.')[0];

        if (!groups[group]) {
            groups[group] = [];
        }

        groups[group].push(permission);
    });

    return groups;
});
</script>

<template>
    <div class="container-fluid px-3 py-3">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h5 class="mb-1">
                    {{ isEdit ? 'ویرایش نقش' : 'ایجاد نقش' }}
                </h5>

                <div class="text-secondary small">
                    {{
                        isEdit
                            ? 'ویرایش نقش و دسترسی‌های آن'
                            : 'ثبت نقش جدید و تعیین دسترسی‌ها'
                    }}
                </div>
            </div>

            <div>

                <Link
                    :href="backUrl()"
                    class="btn btn-sm btn-outline-secondary"
                    title="بازگشت"
                >
                    <i class="bi bi-arrow-right"></i>
                </Link>

            </div>

        </div>


        <!-- Flash -->
        <div
            v-if="page.props.flash?.message"
            class="alert"
            :class="`alert-${page.props.flash?.message_type ?? 'secondary'}`"
        >
            {{ page.props.flash.message }}
        </div>


        <!-- Form -->
        <div class="card shadow-sm">

            <div class="card-body">

                <form @submit.prevent="submit">

                    <!-- Name -->
                    <div class="mb-4">

                        <label class="form-label">
                            نام نقش
                        </label>

                        <input
                            v-model="form.name"
                            type="text"
                            class="form-control"
                            :class="{
                                'is-invalid': errors.name
                            }"
                            placeholder="مثلاً user-manager"
                            dir="ltr"
                            autocomplete="off"
                        >

                        <div
                            v-if="errors.name"
                            class="invalid-feedback"
                        >
                            {{ errors.name }}
                        </div>

                        <div class="small text-secondary mt-1">
                            فقط حروف انگلیسی کوچک، عدد و خط تیره.
                        </div>

                    </div>


                    <!-- Permissions -->
                    <div class="mb-3">

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <label class="form-label mb-0">
                                دسترسی‌های نقش
                            </label>

                            <span class="badge bg-secondary">
                                {{ form.permissions.length }}
                                دسترسی انتخاب شده
                            </span>

                        </div>


                        <div
                            v-if="errors.permissions"
                            class="alert alert-danger py-2"
                        >
                            {{ errors.permissions }}
                        </div>


                        <!-- Permission Groups -->
                        <div
                            v-for="(groupPermissions, group) in permissionGroups"
                            :key="group"
                            class="card border mb-3"
                        >

                            <div class="card-header">
                                <strong>
                                    {{ groupTitle(group) }}
                                </strong>
                            </div>

                            <div class="card-body">

                                <div class="row g-2">

                                    <div
                                        v-for="permission in groupPermissions"
                                        :key="permission.id"
                                        class="col-12 col-md-6"
                                    >

                                        <div
                                            class="form-check border rounded p-2"
                                        >

                                            <input
                                                :id="`permission-${permission.id}`"
                                                class="form-check-input ms-0 me-2"
                                                type="checkbox"
                                                :checked="hasPermission(permission.name)"
                                                @change="togglePermission(permission.name)"
                                            >

                                            <label
                                                :for="`permission-${permission.id}`"
                                                class="form-check-label"
                                            >
                                                <span class="d-block">
                                                    {{ permissionAction(permission.name) }}
                                                </span>

                                                <small class="text-muted">
                                                    {{ permission.name }}
                                                </small>
                                            </label>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <div
                            v-if="!permissions.length"
                            class="text-center text-muted py-4"
                        >
                            هیچ دسترسی‌ای برای سیستم تعریف نشده است.
                        </div>

                    </div>


                    <!-- Actions -->
                    <div class="d-flex gap-2 pt-2">

                        <Link
                            :href="backUrl()"
                            class="btn btn-outline-secondary flex-fill"
                        >
                            <i class="bi bi-x-lg me-1"></i>
                            انصراف
                        </Link>

                        <button
                            type="submit"
                            class="btn btn-primary flex-fill"
                        >
                            <i
                                :class="isEdit
                                    ? 'bi bi-check-lg'
                                    : 'bi bi-shield-plus'"
                                class="me-1"
                            ></i>

                            {{ isEdit ? 'ذخیره تغییرات' : 'ایجاد نقش' }}
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</template>