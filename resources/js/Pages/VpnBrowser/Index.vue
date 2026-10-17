
<script setup>
import { ref } from 'vue'

const address = ref('https://www.google.com/')

function navigate() {
    let url = address.value.trim()

    if (!url) return

    if (!/^https?:\/\//i.test(url)) {
        url = 'https://' + url
    }

    address.value = url

    // فعلاً فقط آدرس را اعتبارسنجی می‌کنیم.
    // نمایش کامل سایت‌ها به موتور مرورگر/پروکسی نیاز دارد.
    window.open(url, '_blank', 'noopener,noreferrer')
}
</script>

<template>
    <main class="browser">
        <header class="toolbar">
            <div class="brand">Web Browser</div>

            <form class="address-bar" @submit.prevent="navigate">
                <input
                    v-model="address"
                    type="text"
                    placeholder="آدرس سایت را وارد کنید"
                    aria-label="آدرس سایت"
                />

                <button type="submit">برو</button>
            </form>
        </header>

        <section class="notice">
            <h2>مرورگر وب</h2>
            <p>
                آدرس سایت را وارد کنید. این نسخه سایت را در تب جدید
                مرورگر دستگاه باز می‌کند؛ هنوز از VPN لپ‌تاپ عبور نمی‌دهد.
            </p>
        </section>
    </main>
</template>

<style scoped>
.browser {
    min-height: 100vh;
    background: #f4f6f8;
    color: #202124;
    font-family: sans-serif;
    direction: rtl;
}

.toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: white;
    border-bottom: 1px solid #ddd;
}

.brand {
    font-weight: 700;
    white-space: nowrap;
}

.address-bar {
    display: flex;
    flex: 1;
    min-width: 240px;
    gap: 8px;
}

.address-bar input {
    flex: 1;
    min-width: 0;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 22px;
    direction: ltr;
}

.address-bar button {
    padding: 10px 20px;
    border: 0;
    border-radius: 22px;
    background: #1967d2;
    color: white;
    cursor: pointer;
}

.notice {
    max-width: 760px;
    margin: 32px auto;
    padding: 24px;
    background: white;
    border-radius: 16px;
}

@media (max-width: 600px) {
    .toolbar {
        align-items: stretch;
    }

    .address-bar {
        flex-basis: 100%;
    }

    .notice {
        margin: 16px;
    }
}
</style>
