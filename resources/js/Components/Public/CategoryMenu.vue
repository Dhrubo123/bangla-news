<script setup>
import { Link } from '@inertiajs/vue3'
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'

const props = defineProps({ categories: { type: Array, default: () => [] } })
const row = ref(null)
const sizingRow = ref(null)
const more = ref(null)
const visibleCount = ref(0)
const visibleCategories = computed(() => props.categories.slice(0, visibleCount.value))
const remainingCategories = computed(() => props.categories.slice(visibleCount.value))
let observer

function fitCategories() {
  const availableWidth = row.value.clientWidth
  const [home, moreButton, ...items] = sizingRow.value.children
  const widthOf = (element) => element.getBoundingClientRect().width
  if (widthOf(sizingRow.value) - widthOf(moreButton) <= availableWidth) {
    visibleCount.value = items.length
    return
  }

  let usedWidth = widthOf(home) + widthOf(moreButton)
  let count = 0
  for (const item of items) {
    usedWidth += widthOf(item)
    if (usedWidth > availableWidth) break
    count++
  }
  visibleCount.value = count
}

function closeMore() {
  if (more.value) more.value.open = false
}

function closeOnEscape(event) {
  if (!more.value?.open) return
  event.stopPropagation()
  closeMore()
  more.value.querySelector('summary').focus()
}

onMounted(() => {
  observer = new ResizeObserver(fitCategories)
  observer.observe(row.value)
  observer.observe(sizingRow.value)
  fitCategories()
})

onBeforeUnmount(() => observer?.disconnect())
watch(() => props.categories, fitCategories, { flush: 'post', deep: true })
</script>

<template>
  <nav aria-label="Category navigation" class="hidden border-b border-slate-200 bg-white md:block">
    <div class="relative mx-auto max-w-[1280px] px-2 sm:px-4 lg:px-8">
      <div class="invisible pointer-events-none absolute inset-x-0 top-0 h-0 overflow-hidden" aria-hidden="true">
        <div ref="sizingRow" class="flex w-max">
          <span class="menu-link">প্রচ্ছদ</span>
          <span class="menu-link gap-1">আরও<span class="text-[10px]">▾</span></span>
          <span v-for="category in categories" :key="category.id" class="menu-link gap-1">
            {{ category.name_bn }}<span v-if="category.children?.length" class="text-[10px]">▾</span>
          </span>
        </div>
      </div>
      <div ref="row" class="flex items-stretch">
      <Link :href="route('home')" class="menu-link shrink-0">প্রচ্ছদ</Link>
      <div v-for="category in visibleCategories" :key="category.id" class="group relative shrink-0">
        <Link :href="route('category.show', category.slug)" class="menu-link flex items-center gap-1" :aria-haspopup="category.children?.length ? 'menu' : undefined">
          {{ category.name_bn }}<span v-if="category.children?.length" class="text-[10px]" aria-hidden="true">▾</span>
        </Link>
        <div v-if="category.children?.length" class="invisible absolute left-0 top-full z-40 min-w-52 border border-slate-200 bg-white py-1 opacity-0 shadow-lg transition duration-150 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
          <Link v-for="child in category.children" :key="child.id" :href="route('category.show', child.slug)" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-rose-50 hover:text-rose-800">{{ child.name_bn }}</Link>
        </div>
      </div>
      <details
        v-if="remainingCategories.length"
        ref="more"
        class="relative shrink-0"
        @keydown.esc="closeOnEscape"
        @focusout="!$event.currentTarget.contains($event.relatedTarget) && closeMore()"
      >
        <summary class="menu-link cursor-pointer gap-1">আরও<span class="text-[10px]" aria-hidden="true">▾</span></summary>
        <ul class="absolute right-0 top-full z-40 max-h-[50vh] w-60 overflow-y-auto border border-slate-200 bg-white py-1 shadow-lg">
          <li v-for="category in remainingCategories" :key="category.id">
            <Link :href="route('category.show', category.slug)" class="overflow-link" @click="closeMore">{{ category.name_bn }}</Link>
            <ul v-if="category.children?.length" class="pl-4">
              <li v-for="child in category.children" :key="child.id">
                <Link :href="route('category.show', child.slug)" class="overflow-link" @click="closeMore">{{ child.name_bn }}</Link>
              </li>
            </ul>
          </li>
        </ul>
      </details>
      </div>
    </div>
  </nav>
</template>

<style scoped>
.menu-link { display:flex; min-height:3rem; align-items:center; white-space:nowrap; border-bottom:2px solid transparent; padding:0 .75rem; font-size:.875rem; font-weight:700; color:#1e293b; transition:color .15s,border-color .15s; }
.menu-link:hover,.menu-link:focus { border-color:#9f1239; color:#9f1239; outline:none; }
.overflow-link { @apply block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-rose-50 hover:text-rose-800; }
</style>
