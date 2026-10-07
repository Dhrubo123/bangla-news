<script setup>
import { computed, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import ArticleCard from '@/Components/Public/ArticleCard.vue'
import LatestNewsWidget from '@/Components/Public/LatestNewsWidget.vue'

const props = defineProps({ post: Object, relatedPosts: Array, latestPosts: Array })
const settings = usePage().props.siteSettings || {}
const categoryFallbackImage = props.post.category?.image || ''
const displayImage = props.post.featured_image || categoryFallbackImage
const image = props.post.featured_image ? `/${props.post.featured_image}` : `/${settings.default_placeholder_image || 'images/nbc-news24-logo.png'}`
const date = new Intl.DateTimeFormat('bn-BD', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(props.post.published_at))
const shareUrl = computed(() => typeof window === 'undefined' ? '' : window.location.href)
const encodedUrl = computed(() => encodeURIComponent(shareUrl.value))
const encodedTitle = computed(() => encodeURIComponent(props.post.title))
const youtubeEmbedUrl = computed(() => {
  const url = props.post.video_url || ''
  const match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([A-Za-z0-9_-]{6,})/i)
  return match ? `https://www.youtube-nocookie.com/embed/${match[1]}` : null
})
const showShareOptions = ref(false)
const copied = ref(false)
const copyLink = async () => {
  if (typeof navigator !== 'undefined' && navigator.clipboard) {
    await navigator.clipboard.writeText(shareUrl.value)
    copied.value = true
    setTimeout(() => { copied.value = false }, 2000)
  }
}
const shareArticle = async () => {
  if (typeof navigator !== 'undefined' && navigator.share) {
    try {
      await navigator.share({ title: props.post.title, text: props.post.short_description || props.post.title, url: shareUrl.value })
    } catch {
      // Closing the native share sheet is not an error for the reader.
    }
    return
  }
  showShareOptions.value = !showShareOptions.value
}
</script>

<template>
  <PublicLayout>
    <div class="mb-5 border-b border-slate-200 pb-3 text-sm text-slate-500"><Link :href="route('home')" class="hover:text-rose-800">প্রচ্ছদ</Link><span class="mx-2">/</span><Link :href="route('category.show', post.category.slug)" class="hover:text-rose-800">{{ post.category.name_bn }}</Link></div>
    <div class="grid items-start gap-8 lg:grid-cols-12 lg:gap-10">
      <article class="min-w-0 lg:col-span-9">
        <p class="text-[12px] font-extrabold text-rose-800">{{ post.category.name_bn }}</p>
        <p v-if="post.top_subheadline" class="mt-3 font-headline text-lg font-bold leading-7 text-slate-700 sm:text-xl">{{ post.top_subheadline }}</p>
        <h1 class="mt-2 font-headline text-[28px] font-black leading-[1.3] text-slate-950 sm:text-4xl">{{ post.title }}</h1>
        <p v-if="post.bottom_subheadline" class="mt-3 text-base leading-7 text-slate-600 sm:text-lg">{{ post.bottom_subheadline }}</p>
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-y border-slate-200 py-3 text-[12px] text-slate-500"><div class="flex flex-wrap gap-x-4 gap-y-1"><span class="font-semibold text-slate-700">{{ post.byline || post.author.name }}</span><time>{{ date }}</time><span>{{ post.views }} বার দেখা হয়েছে</span></div><button type="button" class="inline-flex items-center gap-2 border border-rose-800 px-3 py-1.5 text-[12px] font-bold text-rose-800 transition hover:bg-rose-800 hover:text-white" :aria-expanded="showShareOptions" @click="shareArticle"><span aria-hidden="true">↗</span> শেয়ার করুন</button></div>
        <div v-if="showShareOptions" class="flex flex-wrap items-center gap-2 border-b border-slate-200 py-3"><span class="mr-1 text-[12px] font-bold text-slate-600">শেয়ার করুন:</span><a :href="`https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`" target="_blank" rel="noopener noreferrer" class="border border-slate-300 px-3 py-1.5 text-[12px] font-bold hover:border-rose-800 hover:text-rose-800">Facebook</a><a :href="`https://wa.me/?text=${encodedTitle}%20${encodedUrl}`" target="_blank" rel="noopener noreferrer" class="border border-slate-300 px-3 py-1.5 text-[12px] font-bold hover:border-rose-800 hover:text-rose-800">WhatsApp</a><a :href="`https://x.com/intent/post?text=${encodedTitle}&url=${encodedUrl}`" target="_blank" rel="noopener noreferrer" class="border border-slate-300 px-3 py-1.5 text-[12px] font-bold hover:border-rose-800 hover:text-rose-800">X</a><button type="button" class="border border-slate-300 px-3 py-1.5 text-[12px] font-bold hover:border-rose-800 hover:text-rose-800" @click="copyLink">{{ copied ? 'লিংক কপি হয়েছে' : 'লিংক কপি' }}</button></div>
        <figure v-if="!post.image_intentionally_removed" class="mt-6">
          <div class="bg-slate-100"><img :src="displayImage ? '/' + displayImage : image" :alt="post.title" fetchpriority="high" class="block h-auto w-full" :class="displayImage ? 'object-contain' : 'object-contain p-8'" /></div>
          <figcaption v-if="post.featured_image && post.image_caption" class="mt-2 border-l-2 border-rose-700 pl-3 text-sm leading-6 text-slate-600">{{ post.image_caption }}</figcaption>
        </figure>
        <section v-if="post.video_file" class="mt-7 border-y border-slate-200 py-5"><h2 class="mb-3 font-headline text-xl font-black text-slate-900">ভিডিও সংবাদ</h2><video :src="`/${post.video_file}`" controls preload="metadata" class="aspect-video w-full bg-slate-950" /></section>
        <section v-if="youtubeEmbedUrl" class="mt-7 border-y border-slate-200 py-5"><h2 class="mb-3 font-headline text-xl font-black text-slate-900">ভিডিও সংবাদ</h2><iframe :src="youtubeEmbedUrl" :title="`${post.title} ভিডিও`" class="aspect-video w-full bg-slate-950" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen /></section>
        <div class="article-body mt-7 whitespace-pre-line text-[16px] leading-8 text-slate-800 sm:text-lg sm:leading-9" v-html="post.content"></div>
        <section v-if="relatedPosts.length" class="mt-10"><h2 class="news-section-heading mb-5">সম্পর্কিত সংবাদ</h2><div class="grid gap-6 sm:grid-cols-2"><ArticleCard v-for="item in relatedPosts" :key="item.id" :post="item" /></div></section>
      </article>
      <aside class="lg:col-span-3"><LatestNewsWidget :posts="latestPosts" /></aside>
    </div>
  </PublicLayout>
</template>
