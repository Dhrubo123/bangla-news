<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const open = ref(false)
const page = usePage()
const siteName = computed(() => page.props.siteSettings?.site_name?.trim() || 'Daily Purbodesh')
const user = computed(() => page.props.auth.user)
const roleNames = computed(() => user.value?.roles?.map((role) => role.name) || [])
const can = (permission) => {
  if (user.value?.permission_names?.includes(permission)) return true
  if (roleNames.value.includes('Super Admin')) return true
  const editorPermissions = ['posts.view', 'posts.create', 'posts.update.any', 'posts.delete.any', 'posts.publish', 'posts.feature', 'categories.manage', 'homepage-sections.manage', 'breaking-news.manage', 'advertisements.manage', 'epapers.manage']
  if (roleNames.value.includes('Editor')) return editorPermissions.includes(permission)
  if (roleNames.value.includes('Reporter')) return ['posts.view', 'posts.create', 'posts.update.own', 'posts.delete.own'].includes(permission)
  return roleNames.value.includes('Viewer') && permission === 'posts.view'
}
const links = computed(() => [
  ['Dashboard', 'dashboard', true],
  ['Analytics & Reports', 'admin.analytics.index', can('posts.view')],
  ['News Posts', 'admin.posts.index', can('posts.view')],
  ['Image Manager', 'admin.images.index', can('posts.update.any')],
  ['Media Trash', 'admin.media-trash.index', can('posts.update.any')],
  ['Categories', 'admin.categories.index', can('categories.manage')],
  ['Homepage Sections', 'admin.homepage-sections.index', can('homepage-sections.manage')],
  ['Breaking News', 'admin.breaking.index', can('breaking-news.manage')],
  ['Advertisements', 'admin.advertisements.index', can('advertisements.manage')],
  ['E-paper', 'admin.epapers.index', can('epapers.manage')],
  ['Users', 'admin.users.index', can('users.view')],
  ['Roles & Permissions', 'admin.roles.index', can('roles.manage')],
  ['Site Settings', 'admin.settings.edit', can('settings.manage')],
  ['View Website', 'home', true],
])
</script>

<template>
  <div class="min-h-screen bg-slate-50 text-slate-800">
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 z-30 w-72 bg-slate-950 px-5 py-7 text-slate-300 transition-transform lg:translate-x-0">
      <Link :href="route('dashboard')" class="mb-10 flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-600 text-xl font-black text-white">প</span><span><b class="block text-lg text-white">{{ siteName }}</b><small>CMS Console</small></span></Link>
      <nav class="space-y-1"><Link v-for="[label, name, allowed] in links.filter((link) => link[2])" :key="label" :href="route(name)" class="block rounded-lg px-4 py-3 text-sm font-medium hover:bg-slate-800 hover:text-white" :class="route().current(name) ? 'bg-rose-600 text-white hover:bg-rose-600' : ''">{{ label }}</Link></nav>
    </aside>
    <div class="lg:pl-72"><header class="flex h-20 items-center justify-between border-b border-slate-200 bg-white px-5 lg:px-9"><button class="rounded p-2 lg:hidden" @click="open = !open">☰</button><div><p class="text-sm text-slate-500">Bangladesh newsroom</p><h1 class="font-semibold"><slot name="title">Admin Dashboard</slot></h1></div><div class="flex items-center gap-3"><div class="hidden text-right sm:block"><p class="text-sm font-semibold">{{ user.name }}</p><p class="text-xs text-slate-500">{{ user.email }}</p></div><Link :href="route('logout')" method="post" as="button" class="rounded-lg border px-3 py-2 text-sm font-medium hover:bg-slate-50">Sign out</Link></div></header><main class="p-5 lg:p-9"><slot /></main></div>
  </div>
</template>
