<script setup>
import ArticleCard from '@/Components/Public/ArticleCard.vue'
import { computed } from 'vue'
const props = defineProps({ section: Object })
const posts = computed(() => props.section.sources?.[0]?.posts || [])
</script>

<template>
  <section v-if="posts.length" class="border-t border-slate-300 py-5">
    <h2 class="news-section-heading mb-5" :style="{ color: section.heading_color || undefined }">{{ section.title_bn }}</h2>
    <ArticleCard :post="posts[0]" />
    <div v-if="posts.length > 1" class="mt-5 grid gap-5 border-t border-slate-200 pt-5 sm:grid-cols-2 lg:grid-cols-4"><ArticleCard v-for="post in posts.slice(1)" :key="post.id" :post="post" compact /></div>
  </section>
</template>
