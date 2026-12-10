<script setup>
import ArticleCard from '@/Components/Public/ArticleCard.vue'
import CompactNewsItem from '@/Components/Public/CompactNewsItem.vue'
import { computed } from 'vue'
const props = defineProps({ section: Object })
const posts = computed(() => props.section.sources?.[0]?.posts || [])
</script>

<template>
  <section v-if="posts.length" class="border-t-2 border-slate-900 pb-6 pt-4">
    <h1 class="news-section-heading mb-5" :style="{ color: section.heading_color || undefined }">{{ section.title_bn }}</h1>
    <div class="grid items-start gap-6 lg:grid-cols-12 lg:gap-8">
      <div class="lg:col-span-9"><ArticleCard :post="posts[0]" priority-image headline-first /></div>
      <div class="border-t border-slate-200 pt-4 lg:col-span-3 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0"><CompactNewsItem v-for="post in posts.slice(1, 7)" :key="post.id" :post="post" /></div>
    </div>
  </section>
</template>
