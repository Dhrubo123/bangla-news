<script setup>
import { Link, usePage } from '@inertiajs/vue3'
defineProps({ epaper: Object })
const settings = usePage().props.siteSettings || {}
const fallback = `/${settings.default_placeholder_image || 'images/nbc-news24-logo.png'}`
</script>

<template>
  <section class="border-y border-slate-900 bg-white py-4">
    <h2 class="news-section-heading mb-4">ই-পেপার</h2>
    <template v-if="epaper">
      <img :src="epaper.cover_image ? `/${epaper.cover_image}` : fallback" :alt="epaper.title" class="mx-auto aspect-[3/4] w-full max-w-[210px] border border-slate-200 object-cover" loading="lazy" />
      <p class="mt-3 text-center font-headline text-lg font-bold">{{ epaper.title }}</p>
      <p class="news-meta mt-1 text-center">{{ epaper.publication_date }}</p>
      <a v-if="epaper.reader_url" :href="epaper.reader_url" target="_blank" rel="noopener noreferrer" class="mt-4 block border border-rose-800 bg-rose-800 py-2 text-center text-sm font-bold text-white transition hover:bg-white hover:text-rose-800">ই-পেপার দেখুন</a>
      <a v-else-if="epaper.pdf_file" :href="`/${epaper.pdf_file}`" target="_blank" rel="noopener noreferrer" class="mt-4 block border border-rose-800 bg-rose-800 py-2 text-center text-sm font-bold text-white transition hover:bg-white hover:text-rose-800">ই-পেপার দেখুন</a>
      <Link v-else :href="route('epaper')" class="mt-4 block border border-rose-800 bg-rose-800 py-2 text-center text-sm font-bold text-white transition hover:bg-white hover:text-rose-800">ই-পেপার দেখুন</Link>
    </template>
    <p v-else class="py-5 text-center text-sm text-slate-500">আজকের ই-পেপার পাওয়া যায়নি।</p>
  </section>
</template>
