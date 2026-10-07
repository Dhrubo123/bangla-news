<script setup>
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Public/Pagination.vue'
import { ref } from 'vue'

defineProps({ media: Object })
const busyId = ref(null)

const restore = (item) => {
  if (confirm('Restore this image to its original news post or category?')) {
    busyId.value = item.id
    router.post(route('admin.media-trash.restore', item.id), {}, { preserveScroll: true, onFinish: () => { busyId.value = null } })
  }
}

const removeForever = (item) => {
  if (confirm('Permanently delete this image? This cannot be undone.')) {
    busyId.value = item.id
    router.post(route('admin.media-trash.force-delete', item.id), {}, { preserveScroll: true, onFinish: () => { busyId.value = null } })
  }
}

const date = (value) => value ? new Intl.DateTimeFormat('bn-BD', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(value)) : '—'
const source = (item) => ({ post_featured_image: 'News post image', category_fallback_image: 'Category fallback image', category_automatic_image: 'Category automatic image' }[item.owner_type] || 'Image')
</script>

<template>
  <Head title="Media Trash" />
  <AdminLayout>
    <section class="mb-6"><h2 class="text-2xl font-bold">Media Trash</h2><p class="mt-1 text-sm text-slate-500">Removed images are private and kept for 30 days. Restore them before their expiry date, or delete them permanently now.</p></section>
    <p v-if="$page.props.errors?.media" role="alert" class="mb-4 rounded border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800">{{ $page.props.errors.media }}</p>
    <div v-if="media.data.length" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
      <article v-for="item in media.data" :key="item.id" class="flex min-h-[350px] flex-col overflow-hidden rounded-xl border border-slate-200 bg-white">
        <img :src="route('admin.media-trash.preview', item.id)" :alt="source(item)" class="aspect-video w-full bg-slate-100 object-contain" />
        <div class="flex flex-1 flex-col p-4"><p class="font-semibold text-slate-900">{{ source(item) }}</p><p class="mt-1 text-xs text-slate-500">Removed {{ date(item.deleted_at) }}</p><p class="mt-auto pt-3 text-sm font-medium text-amber-700">Deletes permanently {{ date(item.expires_at) }}</p><p v-if="item.deleted_by" class="mt-1 text-xs text-slate-500">Removed by {{ item.deleted_by.name }}</p></div>
        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 px-4 py-3"><a :href="route('admin.media-trash.download', item.id)" class="text-sm font-semibold text-slate-600">Download</a><button :disabled="busyId !== null" class="text-sm font-semibold text-emerald-700 disabled:opacity-50" @click="restore(item)">{{ busyId === item.id ? 'Working…' : 'Restore' }}</button><button :disabled="busyId !== null" class="text-sm font-semibold text-rose-700 disabled:opacity-50" @click="removeForever(item)">Delete permanently</button></div>
      </article>
    </div>
    <div v-else class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">The media trash is empty.</div>
    <Pagination :links="media.links" />
  </AdminLayout>
</template>
