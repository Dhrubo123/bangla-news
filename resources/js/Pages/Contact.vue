<script setup>
import { usePage } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'

const settings = usePage().props.siteSettings || {}
</script>

<template>
  <PublicLayout>
    <section class="mx-auto max-w-3xl rounded-xl bg-white p-7 sm:p-10">
      <h1 class="text-3xl font-black">যোগাযোগ</h1>
      <p class="mt-5 leading-8 text-slate-600">সংবাদ, মতামত ও বিজ্ঞাপন–সংক্রান্ত যেকোনো বিষয়ে আমাদের সঙ্গে যোগাযোগ করুন।</p>
      <div class="mt-7 grid gap-5 sm:grid-cols-2">
        <div class="rounded-lg bg-slate-50 p-5">
          <h2 class="font-bold">ইমেইল</h2>
          <p class="mt-2 text-slate-600">{{ settings.contact_email || 'newsroom@dailypurbodesh.com' }}</p>
        </div>
        <div class="rounded-lg bg-slate-50 p-5">
          <h2 class="font-bold">ফোন ও ঠিকানা</h2>
          <p v-if="settings.contact_phone" class="mt-2 text-slate-600">{{ settings.contact_phone }}</p>
          <p class="mt-2 text-slate-600">{{ settings.contact_address || 'ঢাকা, বাংলাদেশ' }}</p>
        </div>
      </div>
    </section>
  </PublicLayout>
</template>
