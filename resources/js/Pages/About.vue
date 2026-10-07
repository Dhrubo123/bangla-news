<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'

const page = usePage()
const siteName = computed(() => page.props.siteSettings?.site_name || 'Daily Purbodesh')
</script>

<template>
  <PublicLayout>
    <article class="mx-auto max-w-3xl rounded-xl bg-white p-7 sm:p-10">
      <h1 class="text-3xl font-black">আমাদের সম্পর্কে</h1>
      <p class="mt-5 leading-8 text-slate-600">{{ siteName }} একটি স্বাধীন ডিজিটাল সংবাদমাধ্যম। দেশের খবর, চট্টগ্রাম, বিশ্ব, অর্থনীতি, খেলা এবং মানুষের জীবনের প্রয়োজনীয় তথ্য দায়িত্বশীলতার সঙ্গে পাঠকের কাছে পৌঁছে দেওয়াই আমাদের লক্ষ্য।</p>
      <p class="mt-4 leading-8 text-slate-600">আমরা যাচাইকরণ, প্রেক্ষাপট এবং বহুমতের প্রতি শ্রদ্ধাশীল সংবাদচর্চায় বিশ্বাস করি।</p>
    </article>
  </PublicLayout>
</template>
