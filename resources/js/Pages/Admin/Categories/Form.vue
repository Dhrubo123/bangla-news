<script setup>
import { ref } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import PageHeader from '@/Components/Admin/PageHeader.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({ category: Object, parents: Array })
const imagePreview = ref(props.category?.image ? '/' + props.category.image : '')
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

const chooseImage = (event) => {
  form.image = event.target.files[0]
  if (form.image) {
    form.remove_image = false
    imagePreview.value = URL.createObjectURL(form.image)
  }
}

const submit = () => {
  if (props.category) {
    form.transform((data) => ({ ...data, _method: 'put' }))
    form.post(route('admin.categories.update', props.category.id), { forceFormData: true })
    return
  }
  form.post(route('admin.categories.store'), { forceFormData: true })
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
        <h3 class="font-semibold">Category fallback image <small>Optional · used when a news post has no featured image · maximum 5 MB</small></h3>
        <input type="file" accept="image/jpeg,image/png,image/webp" class="input mt-3" @change="chooseImage" />
        <img v-if="imagePreview && !form.remove_image" :src="imagePreview" alt="Category image preview" class="mt-3 h-40 w-64 rounded border object-cover" />
        <label v-if="category?.image" class="mt-3 flex items-center gap-2 text-sm font-medium text-rose-700"><input v-model="form.remove_image" type="checkbox" /> Remove current category image when saving</label>
      </section>

      <div class="flex gap-6"><label><input v-model="form.is_active" type="checkbox" /> Active</label><label><input v-model="form.show_in_menu" type="checkbox" /> Show in menu</label></div>
      <p v-if="Object.keys(form.errors).length" class="text-sm text-rose-600">{{ Object.values(form.errors)[0] }}</p>
      <button class="rounded-lg bg-rose-600 px-5 py-2.5 font-semibold text-white" :disabled="form.processing">{{ form.processing ? 'Saving…' : 'Save category' }}</button>
    </form>
  </AdminLayout>
</template>

<style scoped>
.input { display:block; width:100%; margin-top:.35rem; border:1px solid #cbd5e1; border-radius:.5rem; padding:.6rem .75rem }
small { color:#64748b; font-weight:400 }
</style>
