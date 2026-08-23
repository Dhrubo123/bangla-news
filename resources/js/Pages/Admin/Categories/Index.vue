<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import PageHeader from '@/Components/Admin/PageHeader.vue'
import { Head, Link, router } from '@inertiajs/vue3'

defineProps({ categories: Array })

const remove = (category) => {
  const relatedPosts = category.posts_count ? ` and its ${category.posts_count} news post(s)` : ''
  if (confirm(`Permanently delete ${category.name_bn}${relatedPosts}? This cannot be undone.`)) {
    router.delete(route('admin.categories.destroy', category.id))
  }
}
</script>

<template>
  <Head title="Categories" />
  <AdminLayout>
    <template #title>Categories</template>
    <PageHeader title="Categories" description="Organize the news desk and navigation menu.">
      <template #action><Link :href="route('admin.categories.create')" class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white">+ New category</Link></template>
    </PageHeader>
    <div class="overflow-hidden rounded-2xl border bg-white">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 text-slate-500"><tr><th class="p-4">Bangla name</th><th class="p-4">Slug</th><th class="p-4">Posts</th><th class="p-4">Menu</th><th class="p-4"></th></tr></thead>
        <tbody class="divide-y">
          <tr v-for="category in categories" :key="category.id">
            <td class="p-4 font-semibold">{{ category.name_bn }}<span v-if="category.parent" class="ml-2 text-xs font-normal text-slate-400">/ {{ category.parent.name_bn }}</span></td>
            <td class="p-4 text-slate-500">{{ category.slug }}</td>
            <td class="p-4"><span :class="category.posts_count ? 'text-amber-700' : 'text-slate-500'">{{ category.posts_count }}</span></td>
            <td class="p-4"><span :class="category.is_active ? 'text-emerald-600' : 'text-slate-400'">{{ category.is_active ? 'Active' : 'Inactive' }}</span></td>
            <td class="p-4 text-right"><Link :href="route('admin.categories.edit', category.id)" class="mr-3 font-medium text-rose-600">Edit</Link><button class="text-rose-700" @click="remove(category)">Delete</button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </AdminLayout>
</template>
