<script setup>
import { Link } from '@inertiajs/vue3'
import ArticleCard from './ArticleCard.vue'
import CompactNewsItem from './CompactNewsItem.vue'
import EpaperWidget from './EpaperWidget.vue'

defineProps({ section: Object, epaper: Object })
</script>

<template>
  <section v-if="section.layout_variant === 'epaper_sidebar'" class="border-t-4 border-rose-700 bg-white p-4 sm:p-5">
    <EpaperWidget :epaper="epaper" />
  </section>
  <section v-else-if="section.posts?.length && section.category" class="border-t-4 border-rose-700 bg-white p-4 shadow-sm sm:p-5" :style="{ backgroundColor: section.background_color || undefined }">
    <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-3">
      <Link :href="route('category.show', section.category.slug)" class="text-xl font-black" :style="{ color: section.heading_color || undefined }">{{ section.title_bn }}</Link>
      <Link :href="route('category.show', section.category.slug)" class="text-xs font-bold text-rose-700">আরও খবর →</Link>
    </div>
    <div v-if="section.layout_variant === 'featured_left_list_right'" class="grid gap-5 md:grid-cols-12">
      <div class="md:col-span-7"><ArticleCard :post="section.posts[0]" /></div>
      <div class="divide-y md:col-span-5"><CompactNewsItem v-for="post in section.posts.slice(1)" :key="post.id" :post="post" /></div>
    </div>
    <div v-else-if="section.layout_variant === 'three_column_lists'" class="grid divide-y divide-slate-200 md:grid-cols-3 md:divide-x md:divide-y-0">
      <div v-for="column in 3" :key="column" class="px-0 md:px-4 first:pl-0 last:pr-0">
        <CompactNewsItem v-for="post in section.posts.slice((column - 1) * 2, column * 2)" :key="post.id" :post="post" />
      </div>
    </div>
    <div v-else-if="section.layout_variant === 'featured_top_grid'">
      <ArticleCard :post="section.posts[0]" />
      <div class="mt-5 grid gap-4 border-t pt-5 sm:grid-cols-2 lg:grid-cols-4"><ArticleCard v-for="post in section.posts.slice(1)" :key="post.id" :post="post" compact /></div>
    </div>
    <div v-else class="divide-y"><CompactNewsItem v-for="post in section.posts" :key="post.id" :post="post" /></div>
  </section>
</template>
