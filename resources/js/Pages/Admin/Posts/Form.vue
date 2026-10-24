<script setup>
import { computed, ref } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const p = defineProps({ post: Object, categories: Array, canPublish: Boolean })
const currentDateTime = () => {
  const date = new Date()
  const pad = (value) => String(value).padStart(2, '0')
  return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate()) + 'T' + pad(date.getHours()) + ':' + pad(date.getMinutes())
}
const toDateTimeLocal = (value) => {
  if (!value) return currentDateTime()
  const date = new Date(value)
  const localDate = new Date(date.getTime() - date.getTimezoneOffset() * 60000)
  return localDate.toISOString().slice(0, 16)
}
const imagePreview = ref(p.post?.featured_image ? `/${p.post.featured_image}` : '')
const videoPreview = ref(p.post?.video_file ? `/${p.post.video_file}` : '')
const f = useForm({
  category_id: p.post?.category_id || '', sub_category_id: p.post?.sub_category_id || '', byline: p.post?.byline || '', top_subheadline: p.post?.top_subheadline || '', title: p.post?.title || '', bottom_subheadline: p.post?.bottom_subheadline || '', slug: p.post?.slug || '', short_description: p.post?.short_description || '', content: p.post?.content || '',
  featured_image: null, image_caption: p.post?.image_caption || '', remove_featured_image: false, video_file: null, video_url: p.post?.video_url || '', status: p.post?.status || 'draft', is_featured: p.post?.is_featured || false, is_breaking: p.post?.is_breaking || false, published_at: toDateTimeLocal(p.post?.published_at), meta_title: p.post?.meta_title || '', meta_description: p.post?.meta_description || '',
})
const children = computed(() => p.categories.find((category) => category.id == f.category_id)?.children || [])
const chooseImage = (event) => { f.featured_image = event.target.files[0]; if (f.featured_image) { f.remove_featured_image = false; imagePreview.value = URL.createObjectURL(f.featured_image) } }
const chooseVideo = (event) => { f.video_file = event.target.files[0]; if (f.video_file) videoPreview.value = URL.createObjectURL(f.video_file) }
const save = () => {
  f.transform((data) => ({
    ...data,
    published_at: data.published_at ? new Date(data.published_at).toISOString() : null,
  }))

  return p.post ? f.post(route('admin.posts.update', p.post.id)) : f.post(route('admin.posts.store'))
}
</script>

<template>
  <Head title="News post" />
  <AdminLayout>
    <Link :href="route('admin.posts.index')">← All posts</Link>
    <form class="grid gap-5 lg:grid-cols-3" @submit.prevent="save">
      <section class="space-y-4 rounded-xl border bg-white p-5 lg:col-span-2">
        <h2 class="text-2xl font-bold">{{ post ? 'Edit' : 'Write' }} news post</h2>
        <label>Top Sub Headline <small>ঐচ্ছিক · মূল শিরোনামের উপরে দেখাবে</small><input v-model="f.top_subheadline" class="input" placeholder="উদাহরণ: বিশেষ প্রতিবেদন" /></label>
        <label>Headline<input v-model="f.title" class="input" required /></label>
        <label>Bottom Sub Headline <small>ঐচ্ছিক · মূল শিরোনামের নিচে দেখাবে</small><input v-model="f.bottom_subheadline" class="input" placeholder="উদাহরণ: ঘটনার বিস্তারিত বিবরণ" /></label>
        <label>Slug <small>Optional; generated automatically for Bengali titles</small><input v-model="f.slug" class="input" placeholder="optional-news-slug" /></label>
        <label>Short description<textarea v-model="f.short_description" class="input" rows="3" /></label>
        <label>Article content<textarea v-model="f.content" class="input" rows="14" required /></label>
        <label>Meta title<input v-model="f.meta_title" class="input" /></label>
        <label>Meta description<input v-model="f.meta_description" class="input" /></label>
      </section>

      <aside class="space-y-4 rounded-xl border bg-white p-5">
        <label>Category<select v-model="f.category_id" class="input" required><option value="">Choose</option><option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name_bn }}</option></select></label>
        <label>Subcategory<select v-model="f.sub_category_id" class="input"><option value="">None</option><option v-for="category in children" :key="category.id" :value="category.id">{{ category.name_bn }}</option></select></label>
        <label>Author's Name <small>ঐচ্ছিক · যেমন: নিজস্ব সংবাদদাতা</small><input v-model="f.byline" class="input" placeholder="নিজস্ব সংবাদদাতা" /></label>
        <label>Featured image <small>JPG, PNG or WebP · maximum 5 MB</small><input type="file" accept="image/jpeg,image/png,image/webp" class="input" @change="chooseImage" /></label>
        <img v-if="imagePreview && !f.remove_featured_image" :src="imagePreview" alt="Featured image preview" class="h-32 w-full rounded object-contain" />
        <label v-if="post?.featured_image" class="flex items-center gap-2 text-sm font-medium text-rose-700"><input v-model="f.remove_featured_image" type="checkbox" /> Remove current featured image when saving</label>
        <label>Image caption <small>ঐচ্ছিক · ছবির নিচে প্রদর্শিত হবে</small><textarea v-model="f.image_caption" class="input" rows="2" placeholder="ছবির ক্যাপশন লিখুন" /></label>
        <div class="space-y-3 border-t border-slate-200 pt-4"><label class="font-semibold">ভিডিও আপলোড করুন <small>ঐচ্ছিক · MP4, WebM, OGG বা MOV · সর্বোচ্চ 50 MB</small><input type="file" accept="video/mp4,video/webm,video/ogg,video/quicktime" class="input" @change="chooseVideo" /></label><video v-if="videoPreview" :src="videoPreview" controls preload="metadata" class="aspect-video w-full rounded bg-slate-950" /><label>অথবা YouTube লিংক <small>ঐচ্ছিক · সম্পূর্ণ YouTube URL দিন</small><input v-model="f.video_url" type="url" class="input" placeholder="https://www.youtube.com/watch?v=..." /></label></div>
        <label>Status<select v-model="f.status" class="input"><option value="draft">Draft</option><option value="pending">Pending review</option><option v-if="canPublish" value="published">Published</option></select></label>
        <label v-if="canPublish">Schedule publish<input v-model="f.published_at" type="datetime-local" class="input" /></label>
        <template v-if="canPublish"><label><input v-model="f.is_featured" type="checkbox" /> Feature post</label><label><input v-model="f.is_breaking" type="checkbox" /> Breaking</label></template>
        <p v-if="Object.keys(f.errors).length" class="text-rose-600">{{ Object.values(f.errors)[0] }}</p>
        <button class="w-full rounded bg-rose-700 py-3 font-bold text-white" :disabled="f.processing">{{ f.processing ? 'Saving…' : 'Save post' }}</button>
      </aside>
    </form>
  </AdminLayout>
</template>

<style scoped>
.input { display: block; width: 100%; margin-top: .3rem; border: 1px solid #cbd5e1; border-radius: .5rem; padding: .6rem; }
small { color: #64748b; font-weight: 400; }
</style>
