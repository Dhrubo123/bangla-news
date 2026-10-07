<script setup>
import { Link, usePage } from '@inertiajs/vue3'

defineProps({ post: Object })
const settings = usePage().props.siteSettings || {}
const image = (post) => {
  const path = post.featured_image || post.category?.image || settings.default_placeholder_image || 'images/nbc-news24-logo.png'
  return '/' + path
}
const hasStoryOrCategoryImage = (post) => Boolean(!post.image_intentionally_removed && (post.featured_image || post.category?.image))
</script>

<template>
  <article class="border-b border-slate-200 py-3 last:border-b-0 first:pt-0">
    <Link :href="route('news.show', post.slug)" class="group items-start gap-3" :class="post.image_intentionally_removed ? 'block' : 'grid grid-cols-[96px_minmax(0,1fr)] sm:grid-cols-[112px_minmax(0,1fr)]'">
      <div v-if="!post.image_intentionally_removed" class="aspect-[4/3] overflow-hidden bg-slate-100"><img :src="image(post)" :alt="post.title" loading="lazy" class="h-full w-full" :class="hasStoryOrCategoryImage(post) ? 'object-contain' : 'object-contain p-2'" /></div>
      <div class="min-w-0"><p v-if="post.category" class="text-[12px] font-bold text-rose-800">{{ post.category.name_bn }}</p><h3 class="mt-1 font-headline text-base font-extrabold leading-[1.35] text-slate-900 group-hover:text-rose-800">{{ post.title }}</h3></div>
    </Link>
  </article>
</template>
