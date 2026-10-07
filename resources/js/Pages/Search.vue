<script setup>
import { useForm } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import ArticleCard from '@/Components/Public/ArticleCard.vue'
import Pagination from '@/Components/Public/Pagination.vue'

const props = defineProps({ posts: Object, searchTerm: String })
const form = useForm({ q: props.searchTerm || '' })
const submit = () => form.get(route('search'))
</script>

<template>
  <PublicLayout>
    <h1 class="news-section-heading mb-5 text-[28px]">সংবাদ খুঁজুন</h1>
    <form class="mb-7 flex max-w-2xl gap-2" @submit.prevent="submit">
      <input v-model="form.q" class="w-full border border-slate-300 px-4 py-3 text-base focus:border-rose-800 focus:ring-rose-800" placeholder="শিরোনাম দিয়ে খুঁজুন" />
      <button class="border border-rose-800 bg-rose-800 px-5 text-sm font-bold text-white hover:bg-white hover:text-rose-800">খুঁজুন</button>
    </form>
    <p v-if="searchTerm" class="mb-5 text-slate-600">“{{ searchTerm }}” এর ফলাফল</p>
    <div class="grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
      <ArticleCard v-for="post in posts.data" :key="post.id" :post="post" />
    </div>
    <p v-if="searchTerm && !posts.data.length" class="py-10 text-slate-500">কোনো সংবাদ পাওয়া যায়নি।</p>
    <Pagination :links="posts.links" />
  </PublicLayout>
</template>
