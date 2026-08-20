<script setup>
import EpaperWidget from '@/Components/Public/EpaperWidget.vue'
import { computed } from 'vue'
const props = defineProps({ section: Object })
const epaper = computed(() => props.section.sources?.[0]?.epaper)
</script>

<template>
  <section class="border-t border-slate-300 py-5"><h2 class="news-section-heading mb-4" :style="{ color: section.heading_color || undefined }">{{ section.title_bn }}</h2><div class="max-w-xs"><EpaperWidget :epaper="epaper" /></div></section>
</template>
