<script setup>
import CompactNewsItem from './CompactNewsItem.vue'
import { Link } from '@inertiajs/vue3'
defineProps({ posts: Array, title: { default: 'সর্বশেষ সংবাদ' } })
</script>

<template>
  <section class="border-y border-slate-900 bg-white py-4">
    <div class="mb-2 flex items-center justify-between"><h2 class="news-section-heading flex-1">{{ title }}</h2><Link :href="route('news.latest')" class="ml-4 shrink-0 text-[12px] font-bold text-rose-800">সব খবর →</Link></div>
    <CompactNewsItem v-for="post in posts" :key="post.id" :post="post" />
    <p v-if="!posts?.length" class="py-5 text-center text-sm text-slate-500">এখনও কোনো সংবাদ নেই।</p>
  </section>
</template>
