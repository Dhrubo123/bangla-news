<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatCard from '@/Components/Admin/StatCard.vue'
import { Head, Link } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  days: Number,
  summary: Object,
  mostViewedPosts: Array,
  reporterPerformance: Array,
  categoryPerformance: Array,
  dailyViews: Array,
})

const cards = [
  ['Published', 'published', 'emerald'],
  ['Drafts', 'draft', 'amber'],
  ['Pending', 'pending', 'violet'],
  ['Total posts', 'total_posts', 'sky'],
  ['All-time views', 'total_views', 'rose'],
  ['Views in period', 'period_views', 'slate'],
]

const maxDailyViews = computed(() => Math.max(...props.dailyViews.map((item) => item.views), 1))
const maxCategoryViews = computed(() => Math.max(...props.categoryPerformance.map((item) => Number(item.total_views)), 1))
const barHeight = (views) => `${Math.max(5, (Number(views) / maxDailyViews.value) * 100)}%`
const categoryWidth = (views) => `${Math.max(4, (Number(views) / maxCategoryViews.value) * 100)}%`
const formatDate = (date) => new Intl.DateTimeFormat('bn-BD', { day: 'numeric', month: 'short' }).format(new Date(`${date}T00:00:00`))
const number = (value) => new Intl.NumberFormat('en-US').format(Number(value || 0))
</script>

<template>
  <Head title="Analytics & Reports" />

  <AdminLayout>
    <template #title>Analytics & Reports</template>

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-rose-600">Newsroom intelligence</p>
        <h2 class="mt-1 text-2xl font-bold text-slate-900">Analytics & reports</h2>
        <p class="mt-1 text-slate-500">Track publishing output and reader interest from live newsroom data.</p>
      </div>
      <div class="flex rounded-lg border border-slate-200 bg-white p-1 shadow-sm">
        <Link v-for="period in [7, 30, 90]" :key="period" :href="route('admin.analytics.index', { days: period })" class="rounded-md px-3 py-2 text-sm font-semibold" :class="days === period ? 'bg-rose-600 text-white' : 'text-slate-600 hover:bg-slate-100'">{{ period }} days</Link>
      </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
      <StatCard v-for="([label, key, tone]) in cards" :key="key" :label="label" :value="number(summary[key])" :tone="tone" />
    </div>

    <div class="mt-8 grid gap-8 xl:grid-cols-[minmax(0,1.7fr)_minmax(300px,1fr)]">
      <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-6 flex items-start justify-between gap-4">
          <div><h3 class="font-bold text-slate-900">Daily article views</h3><p class="mt-1 text-sm text-slate-500">Tracked visits to published article pages.</p></div>
          <span class="rounded-full bg-rose-50 px-3 py-1 text-sm font-bold text-rose-700">{{ number(summary.period_views) }} views</span>
        </div>
        <div v-if="dailyViews.some((item) => item.views)" class="flex h-56 items-end gap-1.5 border-b border-slate-200 pt-4 sm:gap-2">
          <div v-for="(item, index) in dailyViews" :key="item.date" class="group flex h-full min-w-0 flex-1 items-end" :title="`${formatDate(item.date)}: ${number(item.views)} views`">
            <div class="w-full rounded-t bg-rose-500 transition-colors group-hover:bg-rose-700" :style="{ height: barHeight(item.views) }"></div>
            <span v-if="index === 0 || index === dailyViews.length - 1 || (days === 7 && index % 2 === 0)" class="sr-only">{{ formatDate(item.date) }}</span>
          </div>
        </div>
        <div v-else class="grid h-56 place-items-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-center"><p class="max-w-xs text-sm text-slate-500">Views will appear here as visitors open your published article pages.</p></div>
        <div class="mt-3 flex justify-between text-xs text-slate-400"><span>{{ dailyViews[0] && formatDate(dailyViews[0].date) }}</span><span>{{ dailyViews[dailyViews.length - 1] && formatDate(dailyViews[dailyViews.length - 1].date) }}</span></div>
      </section>

      <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5"><h3 class="font-bold text-slate-900">Most viewed posts</h3><p class="mt-1 text-sm text-slate-500">All-time reader interest.</p></div>
        <div v-if="mostViewedPosts.length" class="divide-y divide-slate-100">
          <Link v-for="(post, index) in mostViewedPosts" :key="post.id" :href="route('admin.posts.edit', post.id)" class="flex gap-3 p-4 hover:bg-slate-50">
            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-slate-100 text-xs font-bold text-slate-600">{{ index + 1 }}</span>
            <div class="min-w-0 flex-1"><p class="line-clamp-2 text-sm font-semibold text-slate-800">{{ post.title }}</p><p class="mt-1 text-xs text-slate-500">{{ post.category?.name_bn }} · {{ post.author?.name }}</p></div>
            <span class="shrink-0 text-sm font-bold text-rose-600">{{ number(post.views) }}</span>
          </Link>
        </div>
        <p v-else class="p-8 text-center text-sm text-slate-500">No posts are available for this report yet.</p>
      </section>
    </div>

    <div class="mt-8 grid gap-8 xl:grid-cols-2">
      <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5"><h3 class="font-bold text-slate-900">Posts by reporter</h3><p class="mt-1 text-sm text-slate-500">Publishing output from Reporter accounts.</p></div>
        <div class="overflow-x-auto"><table v-if="reporterPerformance.length" class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Reporter</th><th class="px-4 py-3 text-right">Posts</th><th class="px-4 py-3 text-right">Published</th><th class="px-5 py-3 text-right">Views</th></tr></thead><tbody class="divide-y divide-slate-100"><tr v-for="reporter in reporterPerformance" :key="reporter.author_id"><td class="px-5 py-4 font-semibold text-slate-800">{{ reporter.author?.name }}</td><td class="px-4 py-4 text-right">{{ number(reporter.total_posts) }}</td><td class="px-4 py-4 text-right text-emerald-700">{{ number(reporter.published_posts) }}</td><td class="px-5 py-4 text-right font-semibold text-rose-600">{{ number(reporter.total_views) }}</td></tr></tbody></table><p v-else class="p-8 text-center text-sm text-slate-500">No Reporter-authored posts match this report.</p></div>
      </section>

      <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5"><h3 class="font-bold text-slate-900">Category performance</h3><p class="mt-1 text-sm text-slate-500">Posts, publishing progress, and total readership.</p></div>
        <div v-if="categoryPerformance.length" class="space-y-5 p-5"><div v-for="category in categoryPerformance" :key="category.category_id"><div class="mb-2 flex items-center justify-between gap-4 text-sm"><div class="min-w-0"><p class="truncate font-semibold text-slate-800">{{ category.category?.name_bn }}</p><p class="text-xs text-slate-500">{{ number(category.published_posts) }} published · {{ number(category.total_posts) }} total</p></div><span class="shrink-0 font-bold text-rose-600">{{ number(category.total_views) }} views</span></div><div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-rose-500" :style="{ width: categoryWidth(category.total_views) }"></div></div></div></div>
        <p v-else class="p-8 text-center text-sm text-slate-500">No category performance data is available yet.</p>
      </section>
    </div>
  </AdminLayout>
</template>
