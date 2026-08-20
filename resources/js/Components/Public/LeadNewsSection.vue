<script setup>
import { computed } from 'vue'
import ArticleCard from './ArticleCard.vue'
import CompactNewsItem from './CompactNewsItem.vue'

const props = defineProps({ leadPost: Object, latestPosts: Array })
const supportingPosts = computed(() => (props.latestPosts || []).filter((post) => post.id !== props.leadPost?.id).slice(0, 5))
const hasFullSideList = computed(() => supportingPosts.value.length >= 3)
</script>

<template>
  <section v-if="leadPost" class="border-y-4 border-slate-900 bg-white py-4">
    <div class="mb-4 flex items-center gap-3 border-b border-slate-200 pb-3"><span class="h-3 w-3 bg-rose-700" /><h1 class="text-lg font-black">প্রধান সংবাদ</h1></div>

    <div v-if="hasFullSideList" class="grid items-start gap-5 md:grid-cols-12">
      <div class="md:col-span-7"><ArticleCard :post="leadPost" priority-image /></div>
      <div class="self-start border-t border-slate-200 md:col-span-5 md:border-l md:border-t-0 md:pl-5"><CompactNewsItem v-for="post in supportingPosts" :key="post.id" :post="post" /></div>
    </div>

    <div v-else>
      <ArticleCard :post="leadPost" priority-image />
      <div v-if="supportingPosts.length" class="mt-5 grid gap-4 border-t border-slate-200 pt-3 sm:grid-cols-2">
        <CompactNewsItem v-for="post in supportingPosts" :key="post.id" :post="post" />
      </div>
    </div>
  </section>
  <section v-else class="border bg-white p-12 text-center text-slate-500">প্রকাশিত সংবাদ পাওয়া যায়নি।</section>
</template>
