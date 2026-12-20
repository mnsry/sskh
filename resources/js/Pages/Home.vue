<script setup>
import { computed } from 'vue';
import { Link, Head, usePage } from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);
const user = computed(() => page.props.auth?.user);

</script>

<template>

    <Head>
        <title>منصوری | مهندس برق و نرم‌افزار</title>
        <meta
            name="description"
            content="مسعود منصوری، مهندس برق و نرم‌افزار؛ فعال در زمینه برق صنعتی، اتوماسیون صنعتی، برنامه‌نویسی PLC و HMI و توسعه نرم‌افزارهای صنعتی."
        >
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="https://mansorysmart.ir/">
    </Head>

    <div class="container-fluid px-3 px-md-4 py-3 py-md-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            منصوری 
        </div>

    </div>
</template>
