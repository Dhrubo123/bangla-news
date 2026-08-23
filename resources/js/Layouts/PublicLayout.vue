<script setup>
import { ref } from 'vue'
import { Head, usePage } from '@inertiajs/vue3'
import TopBar from '@/Components/Public/TopBar.vue'
import MainHeader from '@/Components/Public/MainHeader.vue'
import CategoryMenu from '@/Components/Public/CategoryMenu.vue'
import BreakingNewsTicker from '@/Components/Public/BreakingNewsTicker.vue'
import AdvertisementSlot from '@/Components/Public/AdvertisementSlot.vue'
import Footer from '@/Components/Public/Footer.vue'
import MobileMenu from '@/Components/Public/MobileMenu.vue'

const page = usePage()
const settings = page.props.siteSettings || {}
const mobileMenuOpen = ref(false)
</script>

<template>
  <Head :title="page.props.seo?.title || settings.default_seo_title || settings.site_name || 'বাংলা নিউজ'">
    <meta head-key="description" name="description" :content="page.props.seo?.description || settings.default_seo_description || ''" />
    <link head-key="canonical" rel="canonical" :href="page.props.seo?.canonical" />
    <meta property="og:type" :content="page.props.seo?.type || 'website'" />
    <meta property="og:title" :content="page.props.seo?.title || settings.default_seo_title || settings.site_name" />
    <meta property="og:description" :content="page.props.seo?.description || settings.default_seo_description" />
    <meta property="og:image" :content="page.props.seo?.image || `/${settings.default_placeholder_image || 'images/nbc-news24-logo.png'}`" />
    <meta name="twitter:card" content="summary_large_image" />
  </Head>
  <div class="public-newspaper min-h-screen bg-white text-slate-900">
    <TopBar />
    <MainHeader :advertisement="page.props.headerAdvertisement" :settings="settings" :menu-open="mobileMenuOpen" @toggle-menu="mobileMenuOpen = !mobileMenuOpen" />
    <CategoryMenu :categories="page.props.menuCategories || []" />
    <MobileMenu :open="mobileMenuOpen" :categories="page.props.menuCategories || []" :settings="settings" @close="mobileMenuOpen = false" />
    <AdvertisementSlot v-if="page.props.belowMenuAdvertisement" :advertisement="page.props.belowMenuAdvertisement" class="mx-auto max-w-[1280px]" />
    <BreakingNewsTicker :items="page.props.breakingNews || []" />
    <main class="mx-auto max-w-[1280px] px-4 py-6 sm:px-6 lg:px-8"><slot /></main>
    <Footer :categories="page.props.menuCategories || []" :settings="settings" />
  </div>
</template>
