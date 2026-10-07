<script setup>
import { computed, ref } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import PageHeader from '@/Components/Admin/PageHeader.vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'

const props = defineProps({ category: Object, parents: Array })
const imagePreview = ref(props.category?.image ? '/' + props.category.image : '')
const selectedAutomaticImageIds = ref([])
const automaticImages = computed(() => props.category?.automatic_images || [])
const allAutomaticImagesSelected = computed(() => automaticImages.value.length > 0 && selectedAutomaticImageIds.value.length === automaticImages.value.length)
const form = useForm({
  name_bn: props.category?.name_bn ?? '',
  name_en: props.category?.name_en ?? '',
  slug: props.category?.slug ?? '',
  image: null,
  remove_image: false,
  parent_id: props.category?.parent_id ?? '',
  menu_order: props.category?.menu_order ?? 0,
  is_active: props.category?.is_active ?? true,
  show_in_menu: props.category?.show_in_menu ?? true,
})
const automaticImageForm = useForm({ images: [] })

const chooseImage = (event) => {
  form.image = event.target.files[0]
  if (form.image) {
    form.remove_image = false
    imagePreview.value = URL.createObjectURL(form.image)
  }
}
const chooseAutomaticImages = (event) => { automaticImageForm.images = Array.from(event.target.files || []) }
const submit = () => {
  if (props.category) {
    form.transform((data) => ({ ...data, _method: 'put' }))
    form.post(route('admin.categories.update', props.category.id), { forceFormData: true })
    return
  }
  form.post(route('admin.categories.store'), { forceFormData: true })
}
const uploadAutomaticImages = () => automaticImageForm.post(route('admin.categories.automatic-images.store', props.category.id), {
  forceFormData: true,
  preserveScroll: true,
  onSuccess: () => automaticImageForm.reset(),
})
const toggleSelectAll = () => { selectedAutomaticImageIds.value = allAutomaticImagesSelected.value ? [] : automaticImages.value.map((image) => image.id) }
const removeAutomaticImage = (image) => {
  if (confirm('Move this automatic image out of the category pool to Media Trash? Existing news posts will keep it.')) {
    router.post(route('admin.categories.automatic-images.destroy', [props.category.id, image.id]), {}, { preserveScroll: true })
  }
}
const removeSelectedAutomaticImages = () => {
  if (selectedAutomaticImageIds.value.length && confirm(`Move ${selectedAutomaticImageIds.value.length} selected automatic image(s) to Media Trash? Existing news posts will keep them.`)) {
    router.post(route('admin.categories.automatic-images.remove-selected', props.category.id), { image_ids: selectedAutomaticImageIds.value }, {
      preserveScroll: true,
      onSuccess: () => { selectedAutomaticImageIds.value = [] },
    })
  }
}
</script>

<template>
  <Head :title="category ? 'Edit Category' : 'New Category'" />
  <AdminLayout>
    <PageHeader :title="category ? 'Edit category' : 'New category'"><template #action><Link :href="route('admin.categories.index')" class="text-sm font-semibold">← Back</Link></template></PageHeader>
    <form class="max-w-3xl space-y-5 rounded-2xl border bg-white p-6" @submit.prevent="submit">
      <div class="grid gap-5 sm:grid-cols-2">
        <label class="block">Bangla name<input v-model="form.name_bn" class="input" required /></label>
        <label>English name<input v-model="form.name_en" class="input" /></label>
        <label>Slug<input v-model="form.slug" class="input" required /></label>
        <label>Parent category<select v-model="form.parent_id" class="input"><option value="">None</option><option v-for="parent in parents" :key="parent.id" :value="parent.id">{{ parent.name_bn }}</option></select></label>
        <label>Menu order<input v-model="form.menu_order" type="number" min="0" class="input" required /></label>
      </div>

      <section class="border-t border-slate-200 pt-5">
        <h3 class="font-semibold">Category fallback image <small>Optional · used only when a news post has no featured or automatic image · maximum 5 MB</small></h3>
        <input type="file" accept="image/jpeg,image/png,image/webp" class="input mt-3" @change="chooseImage" />
        <img v-if="imagePreview && !form.remove_image" :src="imagePreview" alt="Category image preview" class="mt-3 h-40 w-64 rounded border object-contain" />
        <label v-if="category?.image" class="mt-3 flex items-center gap-2 text-sm font-medium text-rose-700"><input v-model="form.remove_image" type="checkbox" /> Move current category image to Media Trash when saving</label>
      </section>

      <div class="flex gap-6"><label><input v-model="form.is_active" type="checkbox" /> Active</label><label><input v-model="form.show_in_menu" type="checkbox" /> Show in menu</label></div>
      <p v-if="Object.keys(form.errors).length" class="text-sm text-rose-600">{{ Object.values(form.errors)[0] }}</p>
      <button class="rounded-lg bg-rose-600 px-5 py-2.5 font-semibold text-white" :disabled="form.processing">{{ form.processing ? 'Saving…' : 'Save category' }}</button>
    </form>

    <section v-if="category" class="mt-6 max-w-5xl rounded-2xl border bg-white p-6">
      <div class="flex flex-wrap items-end justify-between gap-4"><div><h3 class="font-semibold">Automatic news image pool</h3><p class="mt-1 text-sm text-slate-500">Upload 4–5 images for this category. A new post without a featured image permanently receives one random image from this pool.</p></div><div class="flex gap-2"><button type="button" class="secondary-btn" :disabled="!automaticImages.length" @click="toggleSelectAll">{{ allAutomaticImagesSelected ? 'Clear selection' : 'Select all' }}</button><button type="button" class="danger-btn" :disabled="!selectedAutomaticImageIds.length" @click="removeSelectedAutomaticImages">Move selected to trash</button></div></div>
      <form class="mt-5 flex flex-wrap items-center gap-3 border-y border-slate-200 py-4" @submit.prevent="uploadAutomaticImages"><input type="file" multiple accept="image/jpeg,image/png,image/webp" class="input max-w-md" @change="chooseAutomaticImages" /><button class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white" :disabled="automaticImageForm.processing || !automaticImageForm.images.length">{{ automaticImageForm.processing ? 'Uploading…' : 'Upload selected images' }}</button><p v-if="Object.keys(automaticImageForm.errors).length" class="text-sm text-rose-600">{{ Object.values(automaticImageForm.errors)[0] }}</p></form>
      <div v-if="automaticImages.length" class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <article v-for="image in automaticImages" :key="image.id" class="overflow-hidden rounded-xl border border-slate-200 bg-white"><img :src="'/' + image.path" alt="Automatic category image" class="aspect-video w-full object-contain" /><div class="flex min-h-14 items-center justify-between gap-3 border-t border-slate-200 px-3 py-2"><label class="flex items-center gap-2 text-sm font-medium"><input v-model="selectedAutomaticImageIds" :value="image.id" type="checkbox" /> Select</label><button type="button" class="text-sm font-semibold text-rose-700" @click="removeAutomaticImage(image)">Move to trash</button></div></article>
      </div>
      <p v-else class="mt-5 rounded-lg border border-dashed border-slate-300 p-6 text-sm text-slate-500">No automatic images yet. Upload category images here; they cannot be added from Image Manager.</p>
    </section>
    <p v-else class="mt-5 max-w-3xl text-sm text-slate-500">Save the category first, then you can add its automatic image pool.</p>
  </AdminLayout>
</template>

<style scoped>
.input { display:block; width:100%; margin-top:.35rem; border:1px solid #cbd5e1; border-radius:.5rem; padding:.6rem .75rem }
small { color:#64748b; font-weight:400 }
.secondary-btn,.danger-btn { border:1px solid #cbd5e1; border-radius:.5rem; padding:.55rem .8rem; font-size:.875rem; font-weight:600 }
.danger-btn { border-color:#fecdd3; color:#be123c }.secondary-btn:disabled,.danger-btn:disabled { cursor:not-allowed; opacity:.45 }
</style>
