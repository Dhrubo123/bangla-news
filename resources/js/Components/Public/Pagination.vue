<script setup>
import { Link } from '@inertiajs/vue3'
defineProps({ links: Array })
</script>

<template><nav v-if="links?.length > 3" aria-label="Pagination" class="mt-10 flex flex-wrap gap-1"><Link v-for="link in links" :key="link.label" :href="link.url || '#'" class="border px-3 py-2 text-sm" :class="link.active ? 'border-rose-800 bg-rose-800 text-white' : 'border-slate-300 bg-white text-slate-700 hover:border-rose-800 hover:text-rose-800'" v-html="link.label" /></nav></template>
