<script setup>
import { Link } from '@inertiajs/vue3'
import ArticleCard from '@/Components/Public/ArticleCard.vue'
import CompactNewsItem from '@/Components/Public/CompactNewsItem.vue'
import { computed } from 'vue'
const props = defineProps({ section: Object })
const source = computed(() => props.section.sources?.[0])
const posts = computed(() => source.value?.posts || [])
const sectionLink = computed(() => source.value?.category ? route('category.show', source.value.category.slug) : route('news.latest'))
</script>

<template>
  <section v-if="posts.length" class="border-t border-slate-300 py-5" :style="{ backgroundColor: section.background_color || undefined }">
    <div class="mb-5 flex items-center justify-between gap-4"><Link :href="sectionLink" class="news-section-heading flex-1" :style="{ color: section.heading_color || undefined }">{{ section.title_bn }}</Link><Link :href="sectionLink" class="shrink-0 text-[12px] font-bold text-rose-800">আরও খবর →</Link></div>
    <div class="grid items-start gap-6 lg:grid-cols-12 lg:gap-8"><div class="lg:col-span-9"><ArticleCard :post="posts[0]" /></div><div class="border-t border-slate-200 pt-4 lg:col-span-3 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0"><CompactNewsItem v-for="post in posts.slice(1)" :key="post.id" :post="post" /></div></div>
  </section>
</template>
