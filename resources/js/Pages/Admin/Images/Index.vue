<script setup>
import { computed, ref } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Pagination from '@/Components/Public/Pagination.vue'
import { Head, router } from '@inertiajs/vue3'

const props = defineProps({ images: Object, categories: Array, filters: Object })
const selectedIds = ref([])
const allSelected = computed(() => props.images.data.length > 0 && selectedIds.value.length === props.images.data.length)
const changeCategory = (event) => router.get(route('admin.images.index'), { category_id: event.target.value || undefined }, { preserveState: true, preserveScroll: true })
const toggleSelectAll = () => { selectedIds.value = allSelected.value ? [] : props.images.data.map((post) => post.id) }
const removeOne = (post) => {
  if (confirm(`Move the image from “${post.title}” to Media Trash? The news post will remain unchanged.`)) {
    router.post(route('admin.images.destroy', post.id), {}, { preserveScroll: true })
  }
}
const removeSelected = () => {
  if (selectedIds.value.length && confirm(`Move images from ${selectedIds.value.length} selected visible news post(s) to Media Trash? Their articles will remain unchanged.`)) {
    router.post(route('admin.images.remove-selected'), {
      post_ids: selectedIds.value,
      page: props.images.current_page,
      category_id: props.filters.category_id || null,
    }, { preserveScroll: true, onSuccess: () => { selectedIds.value = [] } })
  }
}
const date = (value) => value ? new Intl.DateTimeFormat('bn-BD', { dateStyle: 'medium' }).format(new Date(value)) : ''
</script>

<template>
  <Head title="Image Manager" />
  <AdminLayout>
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4"><div><h2 class="text-2xl font-bold">Image Manager</h2><p class="mt-1 text-sm text-slate-500">View news-post images. Removed images go to Media Trash for 30 days; category automatic images are managed only from Categories → Edit Category.</p></div><div class="flex gap-2"><button class="secondary-btn" :disabled="!images.data.length" @click="toggleSelectAll">{{ allSelected ? 'Clear selection' : 'Select all on this page' }}</button><button class="danger-btn" :disabled="!selectedIds.length" @click="removeSelected">Move selected to trash</button></div></div>
    <div class="mb-5 max-w-xs"><label class="text-sm font-semibold">Filter by category<select class="input" :value="filters.category_id || ''" @change="changeCategory"><option value="">All categories</option><option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name_bn }}</option></select></label></div>
    <div v-if="images.data.length" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
      <article v-for="post in images.data" :key="post.id" class="flex min-h-[335px] flex-col overflow-hidden rounded-xl border border-slate-200 bg-white"><img :src="'/' + post.featured_image" :alt="post.title" class="aspect-video w-full object-contain" /><div class="flex min-h-[112px] flex-1 flex-col p-4"><p class="text-xs font-bold text-rose-700">{{ post.category?.name_bn || 'Uncategorised' }}</p><h3 class="mt-1 line-clamp-2 min-h-12 font-semibold leading-6 text-slate-900">{{ post.title }}</h3><p class="mt-auto pt-2 text-xs text-slate-500">Updated {{ date(post.updated_at) }}</p></div><div class="flex min-h-14 items-center justify-end gap-4 border-t border-slate-200 px-4 py-3"><button class="text-sm font-semibold text-rose-700" @click="removeOne(post)">Move to trash</button><label class="flex items-center gap-2 text-sm font-semibold"><input v-model="selectedIds" :value="post.id" type="checkbox" /> Select</label></div></article>
    </div>
    <div v-else class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">No news-post images match this filter.</div>
    <Pagination :links="images.links" />
  </AdminLayout>
</template>

<style scoped>
.input { display:block; width:100%; margin-top:.35rem; border:1px solid #cbd5e1; border-radius:.5rem; padding:.6rem .75rem }.secondary-btn,.danger-btn{border:1px solid #cbd5e1;border-radius:.5rem;padding:.6rem .85rem;font-size:.875rem;font-weight:600}.danger-btn{border-color:#fecdd3;color:#be123c}.secondary-btn:disabled,.danger-btn:disabled{cursor:not-allowed;opacity:.45}
</style>
