<script setup>
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import ArticleCard from '@/Components/Public/ArticleCard.vue'
import LatestNewsWidget from '@/Components/Public/LatestNewsWidget.vue'

const props = defineProps({ post: Object, relatedPosts: Array, latestPosts: Array })
const settings = usePage().props.siteSettings || {}
const image = props.post.featured_image ? `/${props.post.featured_image}` : `/${settings.default_placeholder_image || 'images/nbc-news24-logo.png'}`
const date = new Intl.DateTimeFormat('bn-BD', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(props.post.published_at))
const shareUrl = computed(() => typeof window === 'undefined' ? '' : window.location.href)
const encodedUrl = computed(() => encodeURIComponent(shareUrl.value))
const encodedTitle = computed(() => encodeURIComponent(props.post.title))
const copyLink = async () => { if (typeof navigator !== 'undefined' && navigator.clipboard) await navigator.clipboard.writeText(shareUrl.value) }
</script>

<template>
  <Head :title="post.meta_title || post.title"><meta v-if="post.meta_description" head-key="description" name="description" :content="post.meta_description" /></Head>
  <PublicLayout>
    <div class="mb-5 border-b border-slate-200 pb-3 text-sm text-slate-500"><Link :href="route('home')" class="hover:text-rose-800">প্রচ্ছদ</Link><span class="mx-2">/</span><Link :href="route('category.show', post.category.slug)" class="hover:text-rose-800">{{ post.category.name_bn }}</Link></div>
    <div class="grid items-start gap-8 lg:grid-cols-12 lg:gap-10">
      <article class="min-w-0 lg:col-span-9">
        <p class="text-[12px] font-extrabold text-rose-800">{{ post.category.name_bn }}</p>
        <h1 class="mt-2 font-headline text-[28px] font-black leading-[1.3] text-slate-950 sm:text-4xl">{{ post.title }}</h1>
        <div class="mt-5 flex flex-wrap gap-x-4 gap-y-1 border-y border-slate-200 py-3 text-[12px] text-slate-500"><span class="font-semibold text-slate-700">{{ post.author.name }}</span><time>{{ date }}</time><span>{{ post.views }} বার দেখা হয়েছে</span></div>
        <figure class="mt-6"><div class="aspect-video overflow-hidden bg-slate-100"><img :src="image" :alt="post.title" fetchpriority="high" class="h-full w-full" :class="post.featured_image ? 'object-cover' : 'object-contain p-8'" /></div></figure>
        <div class="article-body mt-7 whitespace-pre-line text-[16px] leading-8 text-slate-800 sm:text-lg sm:leading-9" v-html="post.content"></div>
        <div class="mt-8 flex flex-wrap items-center gap-2 border-y border-slate-200 py-4"><span class="mr-2 text-sm font-bold text-slate-700">শেয়ার করুন</span><a :href="`https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`" target="_blank" rel="noopener" class="border border-slate-300 px-3 py-1.5 text-[12px] font-bold hover:border-rose-800 hover:text-rose-800">Facebook</a><a :href="`https://wa.me/?text=${encodedTitle}%20${encodedUrl}`" target="_blank" rel="noopener" class="border border-slate-300 px-3 py-1.5 text-[12px] font-bold hover:border-rose-800 hover:text-rose-800">WhatsApp</a><a :href="`https://x.com/intent/post?text=${encodedTitle}&url=${encodedUrl}`" target="_blank" rel="noopener" class="border border-slate-300 px-3 py-1.5 text-[12px] font-bold hover:border-rose-800 hover:text-rose-800">X</a><button type="button" class="border border-slate-300 px-3 py-1.5 text-[12px] font-bold hover:border-rose-800 hover:text-rose-800" @click="copyLink">লিংক কপি</button></div>
        <section v-if="relatedPosts.length" class="mt-10"><h2 class="news-section-heading mb-5">সম্পর্কিত সংবাদ</h2><div class="grid gap-6 sm:grid-cols-2"><ArticleCard v-for="item in relatedPosts" :key="item.id" :post="item" /></div></section>
      </article>
      <aside class="lg:col-span-3"><LatestNewsWidget :posts="latestPosts" /></aside>
    </div>
  </PublicLayout>
</template>
