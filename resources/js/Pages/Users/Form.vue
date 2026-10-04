<script setup>
import {computed, reactive} from 'vue';
import {Link, router, usePage} from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);

const user = computed(() => page.props.user);

const roles = computed(() => page.props.roles ?? []);

const isEdit = computed(() => !!user.value);

const roleWarning = reactive({
    message: '',
});

const form = reactive({
    name: user.value?.name ?? '',
    mobile: user.value?.mobile ?? '',
    password: '',
    is_active: user.value?.is_active ?? true,
    roles: [...(user.value?.roles ?? [])],
});

const errors = reactive({});

function showRoleWarning(message) {
    roleWarning.message = message;

    setTimeout(() => {
        roleWarning.message = '';
    }, 4000);
}

function hasRole(roleName) {
    return form.roles.includes(roleName);
}

function toggleRole(roleName) {
    const index = form.roles.indexOf(roleName);

    // جلوگیری از حذف system-manager از حساب کاربر فعلی
    if (
        isEdit.value &&
        user.value.id === page.props.auth?.user?.id &&
        roleName === 'system-manager' &&
        index !== -1
    ) {
        showRoleWarning(
            'امکان حذف نقش مدیر سیستم از حساب کاربری خودتان وجود ندارد.'
        );

        return;
    }

    if (index === -1) {
        form.roles.push(roleName);
        return;
    }

    form.roles.splice(index, 1);
}

function fillRoute(template, id) {
    return template.replace(':id', String(id));
}

function backUrl() {
    if (isEdit.value) {
        return fillRoute(
            routes.value.users.show,
            user.value.id
        );
    }

    return routes.value.users.index;
}

function validateMobile(mobile) {
    return /^09\d{9}$/.test(mobile);
}

function validatePassword(password) {
    return password === ''
        || /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z0-9]{8,}$/.test(password);
}

function submit() {
    Object.keys(errors).forEach(key => {
        delete errors[key];
    });

    if (!validateMobile(form.mobile)) {
        errors.mobile = 'شماره موبایل باید دقیقاً ۱۱ رقم و با 09 شروع شود.';
        return;
    }

    if (!validatePassword(form.password)) {
        errors.password = 'رمز عبور باید حداقل ۸ کاراکتر و شامل حروف انگلیسی و عدد باشد.';
        return;
    }

    if (isEdit.value) {
        router.put(
            fillRoute(
                routes.value.users.update,
                user.value.id
            ),
            form,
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
        routes.value.users.store,
        form,
        {
            preserveScroll: true,
            onError: (validationErrors) => {
                Object.assign(errors, validationErrors);
            },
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
                    {{ isEdit ? 'ویرایش کاربر' : 'ایجاد کاربر' }}
                </h5>

                <div class="text-secondary small">
                    {{
                        isEdit
                            ? 'ویرایش اطلاعات کاربر'
                            : 'ثبت کاربر جدید'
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

        <!-- Role Warning -->
        <div
            v-if="roleWarning.message"
            class="alert alert-warning"
        >
            <i class="bi bi-exclamation-triangle me-1"></i>
            {{ roleWarning.message }}
        </div>

        <!-- Form -->
        <div class="card shadow-sm">
            <div class="card-body">

                <form @submit.prevent="submit">

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">
                            نام
                        </label>

                        <input
                            v-model="form.name"
                            @input="form.name = form.name.replace(/[^\p{L}\s]/gu, '')"
                            type="text"
                            class="form-control"
                            :class="{ 'is-invalid': errors.name }"
                            placeholder="نام و نام خانوادگی"
                        >

                        <div
                            v-if="errors.name"
                            class="invalid-feedback"
                        >
                            {{ errors.name }}
                        </div>
                    </div>

                    <!-- Mobile -->
                    <div class="mb-3">
                        <label class="form-label">
                            موبایل
                        </label>

                        <input
                            v-model="form.mobile"
                            type="text"
                            inputmode="numeric"
                            maxlength="11"
                            class="form-control"
                            :class="{ 'is-invalid': errors.mobile }"
                            placeholder="09121234567"
                            dir="ltr"
                            autocomplete="tel"
                        >

                        <div
                            v-if="errors.mobile"
                            class="invalid-feedback"
                        >
                            {{ errors.mobile }}
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">
                            رمز عبور
                        </label>

                        <input
                            v-model="form.password"
                            type="password"
                            minlength="8"
                            class="form-control"
                            :class="{ 'is-invalid': errors.password }"
                            placeholder="حداقل ۸ کاراکتر؛ حروف انگلیسی و عدد"
                            dir="ltr"
                            autocomplete="new-password"
                        >

                        <div
                            v-if="errors.password"
                            class="invalid-feedback"
                        >
                            {{ errors.password }}
                        </div>

                        <div
                            v-if="isEdit && !form.password"
                            class="small text-secondary mt-1"
                        >
                            برای حفظ رمز فعلی، این فیلد را خالی بگذارید.
                        </div>

                        <div
                            v-else
                            class="small text-secondary mt-1"
                        >
                            رمز عبور باید حداقل ۸ کاراکتر و شامل حروف انگلیسی و عدد باشد.
                        </div>
                    </div>

                    <!-- Active -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input
                                id="is_active"
                                v-model="form.is_active"
                                class="form-check-input"
                                type="checkbox"
                                role="switch"
                            >

                            <label
                                for="is_active"
                                class="form-check-label"
                            >
                                وضعیت کاربر
                            </label>
                        </div>

                        <div class="small text-secondary mt-1">
                            {{
                                form.is_active
                                    ? 'کاربر فعال است.'
                                    : 'کاربر غیرفعال است.'
                            }}
                        </div>
                    </div>

                    <!-- Roles -->
                    <div class="mb-3">

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <label class="form-label mb-0">
                                نقش‌های کاربر
                            </label>

                            <span class="badge bg-secondary">
                                {{ form.roles.length }}
                                نقش
                            </span>

                        </div>

                        <div
                            v-if="roles.length"
                            class="row g-2"
                        >

                            <div
                                v-for="role in roles"
                                :key="role.id"
                                class="col-12 col-md-6"
                            >

                                <div class="form-check border rounded p-2">

                                    <input
                                        :id="`role-${role.id}`"
                                        class="form-check-input ms-0 me-2"
                                        type="checkbox"
                                        :checked="hasRole(role.name)"
                                        @change="toggleRole(role.name)"
                                    >

                                    <label
                                        :for="`role-${role.id}`"
                                        class="form-check-label"
                                    >
                                        {{ role.name }}
                                    </label>

                                </div>

                            </div>

                        </div>

                        <div
                            v-else
                            class="text-muted small"
                        >
                            هیچ نقشی برای انتخاب وجود ندارد.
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
                                    : 'bi bi-person-plus'"
                                class="me-1"
                            ></i>

                            {{ isEdit ? 'ذخیره تغییرات' : 'ایجاد کاربر' }}
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</template>
