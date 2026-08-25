<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({ categories: Array })
</script>

<template>
  <nav aria-label="Category navigation" class="hidden border-b border-slate-200 bg-white md:block">
    <div class="mx-auto max-w-[1280px] overflow-visible px-2 sm:px-4 lg:px-8">
      <div class="flex items-stretch overflow-visible">
      <Link :href="route('home')" class="menu-link">প্রচ্ছদ</Link>
      <div v-for="category in categories" :key="category.id" class="group relative shrink-0">
        <Link :href="route('category.show', category.slug)" class="menu-link flex items-center gap-1" :aria-haspopup="category.children?.length ? 'menu' : undefined">
          {{ category.name_bn }}<span v-if="category.children?.length" class="text-[10px]" aria-hidden="true">▾</span>
        </Link>
        <div v-if="category.children?.length" class="invisible absolute left-0 top-full z-40 min-w-52 border border-slate-200 bg-white py-1 opacity-0 shadow-lg transition duration-150 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
          <Link v-for="child in category.children" :key="child.id" :href="route('category.show', child.slug)" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-rose-50 hover:text-rose-800">{{ child.name_bn }}</Link>
        </div>
      </div>
      </div>
    </div>
  </nav>
</template>

<style scoped>
.menu-link { display:flex; min-height:3rem; align-items:center; white-space:nowrap; border-bottom:2px solid transparent; padding:0 .75rem; font-size:.875rem; font-weight:700; color:#1e293b; transition:color .15s,border-color .15s; }
.menu-link:hover,.menu-link:focus { border-color:#9f1239; color:#9f1239; outline:none; }
</style>
