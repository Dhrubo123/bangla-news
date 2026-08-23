<script setup>
import { Link } from '@inertiajs/vue3'
defineProps({ categories: Array })
</script>

<template>
  <nav aria-label="Category navigation" class="hidden border-b border-slate-200 bg-white md:block">
    <div class="mx-auto flex max-w-[1280px] overflow-x-auto px-2 sm:px-4 lg:px-8">
      <Link :href="route('home')" class="shrink-0 border-b-2 border-transparent px-3 py-3 text-sm font-bold text-slate-800 transition hover:border-rose-800 hover:text-rose-800">প্রচ্ছদ</Link>
      <Link v-for="category in categories" :key="category.id" :href="route('category.show', category.slug)" class="shrink-0 border-b-2 border-transparent px-3 py-3 text-sm font-bold text-slate-800 transition hover:border-rose-800 hover:text-rose-800">{{ category.name_bn }}</Link>
    </div>
  </nav>
</template>
