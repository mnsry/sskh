<script setup>
import { computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

const page = usePage();

const routes = computed(() => page.props.routes);
const user = computed(() => page.props.auth?.user);

</script>

<template>
    <div class="container-fluid px-3 px-md-4 py-3 py-md-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">

           

        </div>

        <!-- Welcome -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
            <div class="card-body p-3 p-md-4">

                <div class="d-flex justify-content-between align-items-center">


                </div>

            </div>
        </div>

    </div>
</template>
