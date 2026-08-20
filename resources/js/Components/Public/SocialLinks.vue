<script setup>
import { computed } from 'vue'

const props = defineProps({ settings: { type: Object, default: () => ({}) }, withLabels: Boolean })
const facebookUrl = computed(() => props.settings?.facebook_url || 'https://www.facebook.com/dailypurbodeshctg/?locale=bn_IN')
const instagramUrl = computed(() => props.settings?.instagram_url || 'https://www.instagram.com/')
</script>

<template>
  <div class="flex items-center gap-2" aria-label="Social media links">
    <a :href="facebookUrl" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Facebook" title="Facebook" class="social-link">
      <svg viewBox="0 0 24 24" aria-hidden="true" class="h-4 w-4 fill-current"><path d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5H16.8V4c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.1v2H7.7v3h2.7v8h3.1Z" /></svg>
      <span v-if="withLabels">Facebook</span>
    </a>
    <a :href="instagramUrl" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram" title="Instagram" class="social-link">
      <svg viewBox="0 0 24 24" aria-hidden="true" class="h-4 w-4 fill-none stroke-current stroke-[1.8]"><rect x="3.5" y="3.5" width="17" height="17" rx="4" /><circle cx="12" cy="12" r="4" /><circle cx="17.4" cy="6.8" r=".8" class="fill-current stroke-none" /></svg>
      <span v-if="withLabels">Instagram</span>
    </a>
  </div>
</template>

<style scoped>
.social-link { align-items: center; border: 1px solid currentColor; display: inline-flex; gap: .45rem; height: 2rem; justify-content: center; padding: 0 .5rem; transition: background-color .2s, color .2s, border-color .2s; }
.social-link:hover { background: #991b1b; border-color: #991b1b; color: white; }
</style>
