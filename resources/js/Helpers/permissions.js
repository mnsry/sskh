import { usePage } from '@inertiajs/vue3';

function userPermissions() {
    return usePage().props.auth?.user?.permissions ?? [];
}

export function can(permission) {
    return userPermissions().includes(permission);
}

export function canAny(permissions) {
    if (!permissions.length) {
        return false;
    }

    const currentPermissions = userPermissions();

    return permissions.some(permission =>
        currentPermissions.includes(permission)
    );
}

export function canAll(permissions) {
    if (!permissions.length) {
        return false;
    }

    const currentPermissions = userPermissions();

    return permissions.every(permission =>
        currentPermissions.includes(permission)
    );
}