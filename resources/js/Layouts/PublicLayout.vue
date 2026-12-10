<script setup>
import { computed, ref } from 'vue'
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
const jsonLd = computed(() => {
  const data = page.props.seo?.json_ld
  return data ? JSON.stringify(data).replace(/</g, '\\u003c') : ''
})
</script>

<template>
  <Head :title="page.props.seo?.title || settings.default_seo_title || settings.site_name || 'বাংলা নিউজ'">
    <meta head-key="description" name="description" :content="page.props.seo?.description || settings.default_seo_description || ''" />
    <meta head-key="robots" name="robots" :content="page.props.seo?.robots || 'index,follow,max-image-preview:large'" />
    <link head-key="canonical" rel="canonical" :href="page.props.seo?.canonical" />
    <meta head-key="og:type" property="og:type" :content="page.props.seo?.type || 'website'" />
    <meta head-key="og:title" property="og:title" :content="page.props.seo?.title || settings.default_seo_title || settings.site_name" />
    <meta head-key="og:description" property="og:description" :content="page.props.seo?.description || settings.default_seo_description" />
    <meta head-key="og:url" property="og:url" :content="page.props.seo?.canonical" />
    <meta head-key="og:site_name" property="og:site_name" :content="page.props.seo?.site_name || settings.site_name" />
    <meta head-key="og:locale" property="og:locale" :content="page.props.seo?.locale || 'bn_BD'" />
    <meta head-key="og:image" property="og:image" :content="page.props.seo?.image" />
    <meta head-key="og:image:alt" property="og:image:alt" :content="page.props.seo?.image_alt || page.props.seo?.title" />
    <meta v-if="page.props.seo?.article?.published_time" head-key="article:published_time" property="article:published_time" :content="page.props.seo.article.published_time" />
    <meta v-if="page.props.seo?.article?.modified_time" head-key="article:modified_time" property="article:modified_time" :content="page.props.seo.article.modified_time" />
    <meta v-if="page.props.seo?.article?.section" head-key="article:section" property="article:section" :content="page.props.seo.article.section" />
    <meta head-key="twitter:card" name="twitter:card" content="summary_large_image" />
    <meta head-key="twitter:title" name="twitter:title" :content="page.props.seo?.title || settings.default_seo_title || settings.site_name" />
    <meta head-key="twitter:description" name="twitter:description" :content="page.props.seo?.description || settings.default_seo_description" />
    <meta head-key="twitter:image" name="twitter:image" :content="page.props.seo?.image" />
    <meta head-key="twitter:image:alt" name="twitter:image:alt" :content="page.props.seo?.image_alt || page.props.seo?.title" />
    <component :is="'script'" v-if="jsonLd" head-key="news-json-ld" type="application/ld+json">{{ jsonLd }}</component>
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
