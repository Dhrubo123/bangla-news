<script setup>
import { Head } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import ArticleCard from '@/Components/Public/ArticleCard.vue'
import Pagination from '@/Components/Public/Pagination.vue'
defineProps({ posts: Object })
</script>

<template><Head title="সর্বশেষ সংবাদ | বাংলা নিউজ" /><PublicLayout><h1 class="news-section-heading mb-6 text-[28px]">সর্বশেষ সংবাদ</h1><div class="grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-3"><ArticleCard v-for="post in posts.data" :key="post.id" :post="post" /></div><p v-if="!posts.data.length" class="py-12 text-center text-slate-500">কোনো সংবাদ পাওয়া যায়নি।</p><Pagination :links="posts.links" /></PublicLayout></template>
