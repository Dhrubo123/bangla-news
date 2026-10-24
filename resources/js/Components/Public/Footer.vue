<script setup>
import { Link } from '@inertiajs/vue3'
import SocialLinks from './SocialLinks.vue'
defineProps({ categories: Array, settings: Object })
</script>

<template>
  <footer class="mt-12 border-t-4 border-rose-800 bg-slate-950 text-slate-300">
    <div class="mx-auto grid max-w-[1280px] gap-8 px-4 py-10 sm:px-6 md:grid-cols-[1.25fr_1fr_1fr] lg:px-8">
      <div><p class="font-headline text-2xl font-black text-white">{{ settings?.site_name || 'বাংলা নিউজ' }}</p><p class="mt-3 max-w-md text-sm leading-6 text-slate-400">{{ settings?.footer_text || 'দেশ ও বিশ্বের নির্ভরযোগ্য সংবাদ জানাতে বাংলা নিউজ প্রতিদিন কাজ করে।' }}</p><SocialLinks :settings="settings" with-labels class="mt-5 text-slate-200" /><div v-if="settings?.twitter_url || settings?.youtube_url" class="mt-3 flex gap-4 text-sm"><a v-if="settings?.twitter_url" :href="settings.twitter_url" target="_blank" rel="noopener noreferrer" class="hover:text-white">X</a><a v-if="settings?.youtube_url" :href="settings.youtube_url" target="_blank" rel="noopener noreferrer" class="hover:text-white">YouTube</a></div></div>
      <div><h3 class="font-headline text-lg font-bold text-white">বিভাগসমূহ</h3><div class="mt-3 grid grid-cols-2 gap-x-4 gap-y-2 text-sm"><Link v-for="category in categories" :key="category.id" :href="route('category.show', category.slug)" class="hover:text-white">{{ category.name_bn }}</Link></div></div>
      <div><h3 class="font-headline text-lg font-bold text-white">যোগাযোগ</h3><p class="mt-3 text-sm leading-6 text-slate-400">{{ settings?.contact_email || 'newsroom@dailypurbodesh.com' }}<br>{{ settings?.contact_phone }}<br>{{ settings?.contact_address || 'ঢাকা, বাংলাদেশ' }}</p><Link :href="route('about')" class="mt-3 inline-block text-sm font-bold text-rose-300 hover:text-rose-200">আমাদের সম্পর্কে</Link></div>
    </div>
    <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500"><p>© {{ new Date().getFullYear() }} {{ settings?.site_name || 'বাংলা নিউজ' }}। সর্বস্বত্ব সংরক্ষিত।</p><p class="mt-1">Developed by <span class="font-semibold text-slate-300">W3xplorer's Bangladesh</span></p></div>
  </footer>
</template>
