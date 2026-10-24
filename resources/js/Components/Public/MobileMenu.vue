<script setup>
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'

defineProps({ open: Boolean, categories: Array, settings: Object })
const emit = defineEmits(['close'])
const expanded = ref([])
const toggle = (categoryId) => {
  expanded.value = expanded.value.includes(categoryId)
    ? expanded.value.filter((id) => id !== categoryId)
    : [...expanded.value, categoryId]
}
const isExpanded = (categoryId) => expanded.value.includes(categoryId)
</script>

<template>
  <Teleport to="body">
    <Transition name="fade">
      <button v-if="open" type="button" aria-label="Close menu overlay" class="fixed inset-0 z-50 cursor-default bg-slate-950/55 md:hidden" @click="emit('close')" />
    </Transition>
    <Transition name="drawer">
      <aside v-if="open" class="fixed inset-y-0 left-0 z-[60] flex w-[min(20rem,86vw)] flex-col bg-white shadow-2xl md:hidden" aria-label="Mobile navigation">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
          <Link :href="route('home')" class="min-w-0" @click="emit('close')">
            <img v-if="settings?.logo" :src="'/' + settings.logo" :alt="settings?.site_name || 'Daily Purbodesh'" class="h-10 w-36 object-contain object-left" />
            <span v-else class="font-headline text-xl font-black text-slate-950">{{ settings?.site_name || 'Daily Purbodesh' }}</span>
          </Link>
          <button type="button" class="grid h-10 w-10 place-items-center text-2xl text-slate-700" aria-label="Close menu" @click="emit('close')">×</button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4">
          <Link :href="route('home')" class="menu-link" @click="emit('close')">প্রচ্ছদ</Link>
          <div v-for="category in categories" :key="category.id" class="border-b border-slate-100">
            <div class="flex items-center">
              <Link :href="route('category.show', category.slug)" class="menu-link flex-1 border-b-0" @click="emit('close')">{{ category.name_bn }}</Link>
              <button v-if="category.children?.length" type="button" class="grid h-11 w-11 place-items-center text-slate-600" :aria-expanded="isExpanded(category.id)" :aria-label="category.name_bn + ' submenu'" @click="toggle(category.id)"><span :class="isExpanded(category.id) ? 'rotate-180' : ''" class="transition-transform">⌄</span></button>
            </div>
            <div v-if="category.children?.length && isExpanded(category.id)" class="mb-2 ml-3 border-l border-rose-200 pl-2">
              <Link v-for="child in category.children" :key="child.id" :href="route('category.show', child.slug)" class="sub-menu-link" @click="emit('close')">{{ child.name_bn }}</Link>
            </div>
          </div>
          <div class="mx-2 my-3 border-t border-slate-200" />
          <Link :href="route('news.latest')" class="menu-link" @click="emit('close')">সর্বশেষ সংবাদ</Link>
          <Link :href="route('news.popular')" class="menu-link" @click="emit('close')">জনপ্রিয় সংবাদ</Link>
          <Link :href="route('epaper')" class="menu-link" @click="emit('close')">ই-পেপার</Link>
          <a href="https://dailypurbodesh.com/" target="_blank" rel="noopener noreferrer" class="menu-link" @click="emit('close')">আর্কাইভ</a>
          <Link :href="route('about')" class="menu-link" @click="emit('close')">আমাদের সম্পর্কে</Link>
          <Link :href="route('contact')" class="menu-link" @click="emit('close')">যোগাযোগ</Link>
        </nav>
        <div class="border-t border-slate-200 p-4"><Link :href="route('search')" class="flex items-center gap-2 border border-slate-300 px-3 py-2.5 text-sm font-bold text-slate-800" @click="emit('close')">⌕ সংবাদ খুঁজুন</Link></div>
      </aside>
    </Transition>
  </Teleport>
</template>

<style scoped>
.menu-link { display:block; padding:.8rem .75rem; color:#172033; font-weight:700; }
.menu-link:hover,.sub-menu-link:hover { color:#a51137; background:#fff7f8; }
.sub-menu-link { display:block; padding:.6rem .75rem; font-size:.875rem; font-weight:600; color:#475569; }
.fade-enter-active,.fade-leave-active { transition:opacity .2s ease; }
.fade-enter-from,.fade-leave-to { opacity:0; }
.drawer-enter-active,.drawer-leave-active { transition:transform .25s ease; }
.drawer-enter-from,.drawer-leave-to { transform:translateX(-100%); }
</style>
