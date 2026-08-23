<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({ epaper: Object })
const form = useForm({
  title: props.epaper?.title || '',
  publication_date: props.epaper?.publication_date || '',
  pdf_file: null,
  reader_url: props.epaper?.reader_url || '',
  is_active: props.epaper?.is_active ?? true,
})

const pdf = (event) => { form.pdf_file = event.target.files[0] }
const save = () => props.epaper
  ? form.post(route('admin.epapers.update', props.epaper.id), { _method: 'put' })
  : form.post(route('admin.epapers.store'))
</script>

<template>
  <Head title="E-paper" />
  <AdminLayout>
    <Link :href="route('admin.epapers.index')">← E-papers</Link>
    <form class="form" @submit.prevent="save">
      <h2>{{ epaper ? 'Edit' : 'New' }} e-paper</h2>
      <label>Title<input v-model="form.title" required /></label>
      <label>Publication date<input v-model="form.publication_date" type="date" required /></label>
      <label>PDF file <span class="hint">(optional)</span><input type="file" accept="application/pdf" @change="pdf" /></label>
      <p v-if="form.pdf_file" class="text-sm text-emerald-600">{{ form.pdf_file.name }}</p>
      <label>External e-paper link<input v-model="form.reader_url" type="url" placeholder="https://epurbodesh.com/index.php?page=1&date=2026-08-23" /></label>
      <p class="text-xs text-slate-500">Add either a PDF or the external reader link. No cover image is required.</p>
      <label><input v-model="form.is_active" type="checkbox" /> Active</label>
      <p v-if="Object.keys(form.errors).length" class="text-rose-600">{{ Object.values(form.errors)[0] }}</p>
      <button class="btn" :disabled="form.processing">{{ form.processing ? 'Saving…' : 'Save e-paper' }}</button>
    </form>
  </AdminLayout>
</template>

<style scoped>
.form { max-width: 40rem; display: grid; gap: 1rem; background: #fff; padding: 1.5rem; border: 1px solid #e2e8f0; border-radius: 1rem }
.form input { display: block; width: 100%; margin-top: .25rem; border: 1px solid #cbd5e1; border-radius: .5rem; padding: .6rem }
.hint { font-size: .75rem; color: #64748b; font-weight: 400 }
.btn { background: #be123c; color: #fff; padding: .6rem 1rem; border-radius: .5rem }
</style>
