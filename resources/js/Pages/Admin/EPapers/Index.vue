<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'

defineProps({ epapers: Object })
const remove = (paper) => confirm('Delete e-paper?') && router.delete(route('admin.epapers.destroy', paper.id))
</script>

<template>
  <Head title="E-papers" />
  <AdminLayout>
    <div class="mb-6 flex justify-between">
      <h2 class="text-2xl font-bold">E-papers</h2>
      <Link :href="route('admin.epapers.create')" class="btn">+ New e-paper</Link>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <article v-for="paper in epapers.data" :key="paper.id" class="rounded-xl border bg-white p-4">
        <img :src="paper.cover_image ? `/${paper.cover_image}` : '/images/nbc-news24-logo.png'" class="h-56 w-full rounded object-contain" />
        <b class="mt-3 block">{{ paper.title }}</b>
        <p class="text-sm text-slate-500">{{ paper.publication_date }} · {{ paper.is_active ? 'Active' : 'Inactive' }}</p>
        <div class="mt-3 flex gap-3">
          <a v-if="paper.reader_url" :href="paper.reader_url" target="_blank" rel="noopener noreferrer" class="text-sky-700">Open reader</a>
          <a v-else-if="paper.pdf_file" :href="`/${paper.pdf_file}`" target="_blank" rel="noopener noreferrer" class="text-sky-700">PDF</a>
          <Link :href="route('admin.epapers.edit', paper.id)" class="text-rose-700">Edit</Link>
          <button @click="remove(paper)">Delete</button>
        </div>
      </article>
    </div>
  </AdminLayout>
</template>

<style scoped>.btn { background: #be123c; color: #fff; padding: .6rem 1rem; border-radius: .5rem }</style>
