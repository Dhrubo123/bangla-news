<script setup>
defineProps({ items: Array })
</script>

<template>
  <div v-if="items?.length" class="border-b border-slate-200 bg-slate-50">
    <div class="mx-auto flex max-w-[1280px] items-center px-4 py-1.5 sm:px-6 lg:px-8">
      <span class="relative z-10 mr-3 shrink-0 bg-rose-800 px-2.5 py-1 text-[12px] font-bold text-white">শিরোনাম</span>
      <div class="ticker-lane min-w-0 flex-1 overflow-hidden">
        <div class="ticker inline-block whitespace-nowrap text-sm font-medium text-slate-700"><span v-for="item in items" :key="item.title" class="mr-10">{{ item.title }}</span></div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.ticker { animation: scroll 10s linear infinite; will-change: transform; }
@media (prefers-reduced-motion: reduce) { .ticker { animation: none; overflow: hidden; text-overflow: ellipsis; } }
@keyframes scroll { from { transform: translateX(0); } to { transform: translateX(-30%); } }
</style>
