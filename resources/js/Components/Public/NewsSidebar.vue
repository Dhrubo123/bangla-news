<script setup>
import { computed, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import CompactNewsItem from './CompactNewsItem.vue'
import EpaperWidget from './EpaperWidget.vue'

const props = defineProps({
  latestPosts: { type: Array, default: () => [] },
  popularPosts: { type: Array, default: () => [] },
  epaper: Object,
})

const activeTab = ref('latest')
const stories = computed(() => activeTab.value === 'latest' ? props.latestPosts : props.popularPosts)
</script>

<template>
  <aside class="space-y-5">
    <section class="border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex border-b-2 border-rose-700">
        <button class="px-3 py-2 text-sm font-bold" :class="activeTab === 'latest' ? 'bg-rose-700 text-white' : 'text-slate-700'" @click="activeTab = 'latest'">সর্বশেষ</button>
        <button class="px-3 py-2 text-sm font-bold" :class="activeTab === 'popular' ? 'bg-rose-700 text-white' : 'text-slate-700'" @click="activeTab = 'popular'">জনপ্রিয়</button>
        <Link :href="activeTab === 'latest' ? route('news.latest') : route('news.popular')" class="ml-auto self-center text-xs font-semibold text-rose-700">সব খবর</Link>
      </div>
      <div v-if="stories.length" class="divide-y divide-slate-100">
        <CompactNewsItem v-for="post in stories" :key="post.id" :post="post" />
      </div>
      <p v-else class="py-6 text-center text-sm text-slate-500">এখনও কোনো সংবাদ পাওয়া যায়নি।</p>
    </section>
    <EpaperWidget :epaper="epaper" />
  </aside>
</template>
