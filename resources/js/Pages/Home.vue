
<script setup>
import { Head } from '@inertiajs/vue3';
const seo = {
    title: 'مسعود منصوری | مهندس برق و نرم‌افزار',
    description: 'مسعود منصوری، مهندس برق و نرم‌افزار؛ طراحی و اجرای پروژه‌های برق صنعتی، اتوماسیون، برنامه‌نویسی PLC و HMI، مانیتورینگ و توسعه نرم‌افزارهای صنعتی.',
    canonical: 'https://mansorysmart.ir/',
    image: 'https://mansorysmart.ir/images/logo/banner.png',
};
</script>

<template>
    <Head>
        <title>{{ seo.title }}</title>

        <meta name="description" :content="seo.description">
        <meta name="author" content="مسعود منصوری">
        <meta name="robots" content="index, follow">

        <link rel="canonical" :href="seo.canonical">

        <!-- Open Graph -->
        <meta property="og:type" content="website">
        <meta property="og:title" :content="seo.title">
        <meta property="og:description" :content="seo.description">
        <meta property="og:url" :content="seo.canonical">
        <meta property="og:site_name" content="MANSORY SMART">
        <meta property="og:locale" content="fa_IR">
        <meta property="og:image" :content="seo.image">
        <meta property="og:image:alt" content="MANSORY SMART - مسعود منصوری">

        <!-- Twitter -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" :content="seo.title">
        <meta name="twitter:description" :content="seo.description">
        <meta name="twitter:image" :content="seo.image">
        <meta name="twitter:image:alt" content="MANSORY SMART - مسعود منصوری">
    </Head>

    <main class="home-page">

        <!-- SECTION 1 : HERO -->

        <section id="home" class="hero-section">

            <div class="hero-content">

                <div class="hero-eyebrow">
                    <span class="hero-dot"></span>
                    برق، اتوماسیون و مهندسی نرم‌افزار
                </div>

                <h1 class="hero-title">
                    پروژه شما به
                    <span>راهکار فنی یکپارچه</span>
                    نیاز دارد؟
                </h1>

                <p class="hero-description">
                    از طراحی و اجرای سیستم‌های برق و کنترل
                    تا برنامه‌نویسی، اتوماسیون و توسعه نرم‌افزارهای صنعتی؛
                    راهکار متناسب با نیاز واقعی پروژه شما.
                </p>

                <div class="hero-actions">

                    <a
                        href="tel:09153903097"
                        class="hero-button hero-button-primary"
                    >
                        درخواست بررسی پروژه
                        <span aria-hidden="true">←</span>
                    </a>

                    <a
                        href="#services"
                        class="hero-button hero-button-secondary"
                    >
                        مشاهده حوزه‌های کاری
                    </a>

                </div>

                <div class="hero-specialties">

                    <span>Electrical</span>
                    <span>Automation</span>
                    <span>Industrial Software</span>

                </div>

            </div>

            <div class="hero-brand">

                <div class="hero-brand-inner">

                    <div class="hero-brand-symbol">
                        M
                    </div>

                    <div class="hero-brand-name">
                        MANSORY SMART
                    </div>

                    <div class="hero-brand-caption">
                        ENGINEERING SOLUTIONS
                    </div>

                    <div class="hero-brand-line"></div>

                    <div class="hero-brand-caption">
                        ELECTRICAL · CONTROL · SOFTWARE
                    </div>

                </div>

            </div>

        </section>

    </main>
</template>

<style scoped>

.home-page {
    direction: rtl;
    width: 100%;
    color: #e8edf5;
    background: #101722;
}

.hero-section {
    min-height: 650px;
    padding: 65px 24px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 48px;
    overflow: hidden;
    background:
        radial-gradient(
            ellipse at 85% 20%,
            rgba(24, 137, 142, 0.18),
            transparent 45%
        ),
        #101722;
}

.hero-content {
    width: 100%;
    max-width: 650px;
    margin: 0 auto;
}

.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #8dc9c9;
    font-size: 13px;
    margin-bottom: 25px;
}

.hero-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #32c5bb;
    box-shadow: 0 0 12px rgba(50, 197, 187, 0.6);
}

.hero-title {
    font-size: clamp(32px, 7vw, 48px);
    line-height: 1.8;
    font-weight: 800;
    margin: 0 0 20px;
    color: #ffffff;
}

.hero-title span {
    display: block;
    color: #42c8bd;
}

.hero-description {
    font-size: 15px;
    line-height: 2.2;
    color: #b7c1ce;
    margin-bottom: 30px;
}

.hero-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.hero-button {
    min-height: 52px;
    padding: 13px 20px;
    border-radius: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    transition: 0.2s ease;
}

.hero-button-primary {
    color: #101722;
    background: #42c8bd;
}

.hero-button-primary:hover {
    background: #6de0d6;
    color: #101722;
}

.hero-button-secondary {
    color: #e8edf5;
    border: 1px solid #435263;
    background: transparent;
}

.hero-button-secondary:hover {
    border-color: #42c8bd;
    color: #42c8bd;
}

.hero-specialties {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 9px;
    margin-top: 30px;
    direction: ltr;
}

.hero-specialties span {
    font-size: 10px;
    padding: 8px 11px;
    border-radius: 6px;
    color: #aebac8;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.hero-brand {
    width: 100%;
    max-width: 380px;
    min-height: 230px;
    margin: 0 auto;
    border: 1px solid rgba(66, 200, 189, 0.2);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    background:
        linear-gradient(
            145deg,
            rgba(38, 63, 77, 0.5),
            rgba(14, 24, 37, 0.8)
        );
    box-shadow: 0 20px 70px rgba(0, 0, 0, 0.2);
}

.hero-brand-inner {
    text-align: center;
    direction: ltr;
}

.hero-brand-symbol {
    font-size: 75px;
    font-weight: 900;
    line-height: 1.2;
    color: #42c8bd;
}

.hero-brand-name {
    font-size: 19px;
    font-weight: 800;
    letter-spacing: 3px;
    color: #ffffff;
}

.hero-brand-caption {
    font-size: 9px;
    letter-spacing: 2px;
    color: #8d9cab;
    margin-top: 12px;
}

.hero-brand-line {
    width: 55px;
    height: 2px;
    background: #42c8bd;
    margin: 16px auto;
}

@media (min-width: 768px) {

    .hero-section {
        min-height: 680px;
        padding: 80px 8%;
        flex-direction: row;
        align-items: center;
        gap: 50px;
    }

    .hero-content {
        margin: 0;
    }

    .hero-brand {
        max-width: 340px;
        min-height: 340px;
    }

    .hero-actions {
        flex-direction: row;
    }

    .hero-specialties {
        justify-content: flex-start;
    }

}

</style>
