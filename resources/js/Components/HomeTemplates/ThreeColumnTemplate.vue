<script setup>
import { Link } from '@inertiajs/vue3'
import CompactNewsItem from '@/Components/Public/CompactNewsItem.vue'
defineProps({ section: Object })
</script>

<template>
  <section class="border-t border-slate-300 py-5">
    <h2 class="news-section-heading mb-4" :style="{ color: section.heading_color || undefined }">{{ section.title_bn }}</h2>
    <div class="grid divide-y divide-slate-200 lg:grid-cols-3 lg:divide-x lg:divide-y-0">
      <div v-for="source in section.sources" :key="source.id" class="py-4 first:pt-0 lg:px-5 lg:py-0 first:pl-0 last:pr-0">
        <Link v-if="source.category" :href="route('category.show', source.category.slug)" class="font-headline text-xl font-extrabold text-rose-800">{{ source.category.name_bn }}</Link>
        <div class="mt-3"><CompactNewsItem v-for="post in source.posts" :key="post.id" :post="post" /></div>
        <p v-if="!source.posts.length" class="py-4 text-sm text-slate-500">কোনো সংবাদ নেই।</p>
      </div>
    </div>
  </section>
</template>
