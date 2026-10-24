<script setup>
import { Link } from '@inertiajs/vue3'
import SocialLinks from './SocialLinks.vue'
const date = new Intl.DateTimeFormat('bn-BD', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }).format(new Date())
</script>

<template>
  <div class="border-b border-slate-800 bg-slate-950 text-slate-300">
    <div class="mx-auto flex max-w-[1280px] items-center justify-between gap-4 px-4 py-1.5 text-[12px] sm:px-6 lg:px-8">
      <time class="truncate">{{ date }}</time>
      <div class="flex shrink-0 items-center gap-3 whitespace-nowrap">
        <SocialLinks class="text-slate-200" />
        <Link :href="route('epaper')" class="hover:text-white">ই-পেপার</Link>
        <a href="https://dailypurbodesh.com/" target="_blank" rel="noopener noreferrer" class="hidden hover:text-white sm:inline">আর্কাইভ</a>
        <Link :href="route('contact')" class="hover:text-white">যোগাযোগ</Link>
        <Link :href="route('search')" class="font-semibold text-white hover:text-rose-200" aria-label="Search">⌕</Link>
      </div>
    </div>
  </div>
</template>
