<script setup>
import { computed } from 'vue'
import AdvertisementSlot from '@/Components/Public/AdvertisementSlot.vue'
const props = defineProps({ section: Object })
const advertisement = computed(() => props.section.sources?.[0]?.advertisement)
</script>

<template>
  <section v-if="advertisement" class="border-y border-slate-200 py-4"><p class="mb-2 text-center text-[10px] font-semibold tracking-[.18em] text-slate-400">বিজ্ঞাপন</p><AdvertisementSlot :advertisement="advertisement" placement="বিজ্ঞাপন" /></section>
</template>
