<script setup>
import { Link } from '@inertiajs/vue3'
import AdvertisementSlot from './AdvertisementSlot.vue'
defineProps({ advertisement: Object, settings: Object })
const imagePath = (path, fallback) => path ? `/${path}` : fallback
</script>

<template>
  <header class="border-b border-slate-200 bg-white">
    <div class="mx-auto grid max-w-[1280px] items-center gap-5 px-4 py-4 sm:px-6 md:grid-cols-[minmax(220px,1fr)_minmax(340px,560px)] lg:px-8">
      <Link :href="route('home')" class="justify-self-center md:justify-self-start">
        <img :src="imagePath(settings?.logo, '/images/nbc-news24-logo.png')" :alt="settings?.site_name || 'Bangla News'" class="h-16 w-48 object-contain object-center sm:h-20 sm:w-60 md:object-left" />
      </Link>
      <AdvertisementSlot :advertisement="advertisement" placement="বিজ্ঞাপন" class="hidden md:block" />
    </div>
  </header>
</template>
