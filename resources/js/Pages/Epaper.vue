<script setup>
import { usePage } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'

defineProps({ epapers: Object })
const settings = usePage().props.siteSettings || {}
</script>

<template>
  <PublicLayout>
    <h1 class="news-section-heading mb-6 text-[28px]">ই-পেপার</h1>
    <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
      <article v-for="paper in epapers.data" :key="paper.id" class="border border-slate-200 bg-white p-4">
        <img :src="paper.cover_image ? `/${paper.cover_image}` : `/${settings.default_placeholder_image || 'images/nbc-news24-logo.png'}`" :alt="paper.title" class="aspect-[3/4] w-full object-cover" loading="lazy" />
        <h2 class="mt-3 font-headline text-lg font-bold">{{ paper.title }}</h2>
        <p class="news-meta mt-1">{{ paper.publication_date }}</p>
        <a v-if="paper.reader_url" :href="paper.reader_url" target="_blank" rel="noopener noreferrer" class="mt-4 block border border-rose-800 bg-rose-800 py-2 text-center text-sm font-bold text-white hover:bg-white hover:text-rose-800">ই-পেপার দেখুন</a>
        <a v-else-if="paper.pdf_file" :href="`/${paper.pdf_file}`" target="_blank" rel="noopener noreferrer" class="mt-4 block border border-rose-800 bg-rose-800 py-2 text-center text-sm font-bold text-white hover:bg-white hover:text-rose-800">ই-পেপার দেখুন</a>
      </article>
    </div>
    <p v-if="!epapers.data.length" class="py-12 text-slate-500">কোনো ই-পেপার পাওয়া যায়নি।</p>
  </PublicLayout>
</template>
