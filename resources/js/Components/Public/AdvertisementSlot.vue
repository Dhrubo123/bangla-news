<script setup>
defineProps({ advertisement: Object, placement: { type: String, default: 'বিজ্ঞাপন' } })
</script>

<template>
  <a v-if="advertisement?.target_url" :href="advertisement.target_url" target="_blank" rel="noopener sponsored" class="grid h-[72px] w-full place-items-center overflow-hidden border border-slate-200 bg-slate-50 sm:h-[88px]">
    <img :src="`/${advertisement.image}`" :alt="advertisement.title || placement" class="h-full w-full object-contain" loading="lazy" />
  </a>
  <div v-else class="grid h-[72px] w-full place-items-center border border-dashed border-slate-300 bg-slate-50 text-[10px] font-semibold tracking-[.18em] text-slate-400 sm:h-[88px]">{{ placement }}</div>
</template>
