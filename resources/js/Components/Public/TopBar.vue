<script setup>
import { Link } from '@inertiajs/vue3'
const date = new Intl.DateTimeFormat('bn-BD', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }).format(new Date())
</script>

<template>
  <div class="border-b border-slate-800 bg-slate-950 text-slate-300">
    <div class="mx-auto flex max-w-[1280px] items-center justify-between gap-4 px-4 py-1.5 text-[12px] sm:px-6 lg:px-8">
      <time class="truncate">{{ date }}</time>
      <div class="flex shrink-0 items-center gap-3 whitespace-nowrap">
        <span class="hidden items-center gap-1.5 sm:flex" aria-label="Social media links"><span class="grid h-4 w-4 place-items-center border border-slate-600 text-[9px]">f</span><span class="grid h-4 w-4 place-items-center border border-slate-600 text-[9px]">X</span><span class="grid h-4 w-4 place-items-center border border-slate-600 text-[9px]">▶</span></span>
        <Link :href="route('epaper')" class="hover:text-white">ই-পেপার</Link>
        <Link :href="route('news.latest')" class="hidden hover:text-white sm:inline">আর্কাইভ</Link>
        <Link :href="route('contact')" class="hover:text-white">যোগাযোগ</Link>
        <Link :href="route('search')" class="font-semibold text-white hover:text-rose-200" aria-label="Search">⌕</Link>
      </div>
    </div>
  </div>
</template>
