<script setup>
import CompactNewsItem from '@/Components/Public/CompactNewsItem.vue'
import { computed } from 'vue'
const props = defineProps({ section: Object })
const posts = computed(() => props.section.sources?.[0]?.posts || [])
</script>

<template>
  <section v-if="posts.length" class="border-t border-slate-300 py-5">
    <h2 class="news-section-heading mb-4" :style="{ color: section.heading_color || undefined }">{{ section.title_bn }}</h2>
    <div class="grid gap-x-8 lg:grid-cols-2"><CompactNewsItem v-for="post in posts" :key="post.id" :post="post" /></div>
  </section>
</template>
