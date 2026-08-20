<script setup>
import { Head, Link } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import ArticleCard from '@/Components/Public/ArticleCard.vue'
import Pagination from '@/Components/Public/Pagination.vue'
defineProps({ category: Object, posts: Object })
</script>

<template>
  <Head :title="`${category.name_bn} সংবাদ | বাংলা নিউজ`" />
  <PublicLayout>
    <div class="mb-5 border-b border-slate-200 pb-3 text-sm text-slate-500"><Link :href="route('home')" class="hover:text-rose-800">প্রচ্ছদ</Link><span class="mx-2">/</span>{{ category.name_bn }}</div>
    <h1 class="news-section-heading mb-6 text-[28px]">{{ category.name_bn }}</h1>
    <section v-if="posts.data.length"><ArticleCard :post="posts.data[0]" priority-image class="mb-7 max-w-4xl border-b border-slate-200 pb-7" /><div class="grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-3"><ArticleCard v-for="post in posts.data.slice(1)" :key="post.id" :post="post" /></div><Pagination :links="posts.links" /></section>
    <p v-else class="border border-dashed border-slate-300 py-12 text-center text-slate-500">এই বিভাগে এখনো কোনো প্রকাশিত সংবাদ নেই।</p>
  </PublicLayout>
</template>
