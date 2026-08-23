<script setup>
import { Link } from '@inertiajs/vue3'
import AdvertisementSlot from './AdvertisementSlot.vue'
defineProps({ advertisement: Object, settings: Object, menuOpen: Boolean })
defineEmits(['toggle-menu'])
const imagePath = (path, fallback) => path ? `/${path}` : fallback
</script>

<template>
  <header class="border-b border-slate-200 bg-white">
    <div class="mx-auto grid max-w-[1280px] grid-cols-[2.75rem_1fr] items-center gap-3 px-4 py-3 sm:px-6 md:grid-cols-[minmax(220px,1fr)_minmax(340px,560px)] md:gap-5 md:py-4 lg:px-8">
      <button type="button" class="grid h-10 w-10 place-items-center border border-slate-300 text-slate-800 md:hidden" :aria-expanded="menuOpen" aria-label="Open category menu" @click="$emit('toggle-menu')"><span class="text-xl leading-none">☰</span></button>
      <Link :href="route('home')" class="justify-self-center md:justify-self-start">
        <img :src="imagePath(settings?.logo, '/images/nbc-news24-logo.png')" :alt="settings?.site_name || 'Bangla News'" class="h-16 w-48 object-contain object-center sm:h-20 sm:w-60 md:object-left" />
      </Link>
      <AdvertisementSlot :advertisement="advertisement" placement="বিজ্ঞাপন" class="hidden md:block" />
    </div>
  </header>
</template>
