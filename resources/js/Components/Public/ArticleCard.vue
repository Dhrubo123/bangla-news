<script setup>
import { Link, usePage } from '@inertiajs/vue3'

defineProps({ post: Object, compact: Boolean, priorityImage: Boolean })
const settings = usePage().props.siteSettings || {}
const image = (post) => {
  const path = post.featured_image || post.category?.image || settings.default_placeholder_image || 'images/nbc-news24-logo.png'
  return '/' + path
}
const hasStoryOrCategoryImage = (post) => Boolean(!post.image_intentionally_removed && (post.featured_image || post.category?.image))
const formatDate = (date) => date ? new Intl.DateTimeFormat('bn-BD', { day: 'numeric', month: 'short' }).format(new Date(date)) : ''
</script>

<template>
  <article class="min-w-0">
    <Link :href="route('news.show', post.slug)" class="group block">
      <div v-if="!post.image_intentionally_removed" class="aspect-video overflow-hidden bg-slate-100">
        <img :src="image(post)" :alt="post.title" :loading="priorityImage ? 'eager' : 'lazy'" :fetchpriority="priorityImage ? 'high' : 'auto'" class="h-full w-full" :class="hasStoryOrCategoryImage(post) ? 'object-contain' : 'object-contain p-5'" />
      </div>
      <p v-if="post.category" class="mt-2 text-[12px] font-bold text-rose-800">{{ post.category.name_bn }}</p>
      <p v-if="post.top_subheadline" class="mt-1 text-sm font-bold leading-5 text-slate-600">{{ post.top_subheadline }}</p>
      <h3 class="mt-1 font-headline font-extrabold leading-[1.35] text-slate-900 transition group-hover:text-rose-800" :class="compact ? 'text-base' : 'text-xl sm:text-[20px]'">{{ post.title }}</h3>
      <p v-if="!compact && post.short_description" class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">{{ post.short_description }}</p>
      <p v-if="!compact" class="news-meta mt-2">{{ formatDate(post.published_at) }}<span v-if="post.views !== undefined"> · {{ post.views }} বার দেখা হয়েছে</span></p>
    </Link>
  </article>
</template>
