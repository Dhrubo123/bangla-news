<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Public/Pagination.vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'

const props = defineProps({ posts: Object, filters: Object, categories: Array, authors: Array })
const user = usePage().props.auth.user
const roles = user.roles?.map((role) => role.name) || []
const can = (permission) => user.permission_names?.includes(permission)
  || roles.includes('Super Admin')
  || (roles.includes('Editor') && ['posts.view', 'posts.create', 'posts.update.any', 'posts.delete.any', 'posts.publish', 'posts.feature'].includes(permission))
  || (roles.includes('Reporter') && ['posts.view', 'posts.create', 'posts.update.own', 'posts.delete.own'].includes(permission))
  || (roles.includes('Viewer') && permission === 'posts.view')

const filter = (event) => router.get(
  route('admin.posts.index'),
  Object.fromEntries(new FormData(event.target)),
  { preserveState: true, preserveScroll: true },
)
const remove = (post) => confirm('Delete ' + post.title + '?') && router.delete(route('admin.posts.destroy', post.id))
const formatDateTime = (value) => value
  ? new Intl.DateTimeFormat('en-BD', {
      day: '2-digit',
      month: 'short',
      year: 'numeric',
      hour: 'numeric',
      minute: '2-digit',
      hour12: true,
      timeZone: 'Asia/Dhaka',
    }).format(new Date(value))
  : '—'
</script>

<template>
  <Head title="News Posts" />
  <AdminLayout>
    <div class="mb-6 flex justify-between"><h2 class="text-2xl font-bold">News posts</h2><Link v-if="can('posts.create')" :href="route('admin.posts.create')" class="btn">+ Write post</Link></div>
    <form class="mb-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-6" @change="filter" @submit.prevent="filter">
      <div class="flex gap-2 sm:col-span-2">
        <input name="search" type="search" :value="filters.search" placeholder="Search news by title…" class="min-w-0 flex-1" aria-label="Search news" />
        <button type="submit" class="search-btn">Search</button>
      </div>
      <select name="status"><option value="">All statuses</option><option v-for="status in ['draft', 'pending', 'published']" :key="status" :selected="filters.status === status">{{ status }}</option></select>
      <select name="publication"><option value="">All publication times</option><option value="published_now" :selected="filters.publication === 'published_now'">Published now</option><option value="scheduled" :selected="filters.publication === 'scheduled'">Scheduled</option></select>
      <select name="category_id"><option value="">All categories</option><option v-for="category in categories" :key="category.id" :value="category.id" :selected="filters.category_id == category.id">{{ category.name_bn }}</option></select>
      <select name="author_id"><option value="">All authors</option><option v-for="author in authors" :key="author.id" :value="author.id" :selected="filters.author_id == author.id">{{ author.name }}</option></select>
      <input name="date" type="date" :value="filters.date" aria-label="Filter by date" />
    </form>
    <div class="overflow-x-auto rounded-xl border bg-white">
      <table class="w-full text-sm">
        <thead><tr><th>Story</th><th>Category</th><th>Author / Dates</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <tr v-for="post in posts.data" :key="post.id" class="border-t"><td>{{ post.title }}</td><td>{{ post.category?.name_bn }}</td><td>{{ post.author?.name }}<small class="mt-1 block text-slate-500">Published: {{ formatDateTime(post.published_at) }}</small><small class="block text-slate-400">Updated: {{ formatDateTime(post.updated_at) }}</small></td><td>{{ post.status }}</td><td><Link v-if="can('posts.update.any') || can('posts.update.own')" :href="route('admin.posts.edit', post.id)" class="text-rose-700">Edit</Link><button v-if="can('posts.delete.any') || can('posts.delete.own')" class="ml-3" @click="remove(post)">Delete</button></td></tr>
          <tr v-if="!posts.data.length"><td colspan="5" class="p-8 text-center">No posts found.</td></tr>
        </tbody>
      </table>
    </div>
    <Pagination :links="posts.links" />
  </AdminLayout>
</template>

<style scoped>
th,td { padding:1rem; text-align:left; }
.btn,.search-btn { background:#be123c; color:#fff; padding:.6rem 1rem; border-radius:.5rem; }
select,input { border:1px solid #cbd5e1; border-radius:.5rem; padding:.6rem; }
</style>
