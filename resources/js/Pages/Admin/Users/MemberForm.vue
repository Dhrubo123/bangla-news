<script setup>
import { computed } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const props = defineProps({ member: { type: Object, default: null }, roles: Array })
const editing = computed(() => Boolean(props.member))
const form = useForm({
  name: props.member?.name || '', email: props.member?.email || '', role: props.member?.roles?.[0]?.name || 'Reporter',
  is_active: props.member?.is_active ?? true, password: '', password_confirmation: '',
})
const submit = () => {
  if (editing.value && !form.is_active && !confirm('Deactivate this team member? They will no longer be able to sign in.')) return
  return editing.value ? form.put(route('admin.users.update', props.member.id)) : form.post(route('admin.users.store'))
}
</script>

<template>
  <AdminLayout>
    <div class="mx-auto max-w-2xl">
      <div class="mb-6 flex items-center justify-between"><div><h2 class="text-2xl font-bold">{{ editing ? 'Edit member' : 'Add team member' }}</h2><p class="mt-1 text-sm text-slate-500">Only Super Admins can manage newsroom access.</p></div><Link :href="route('admin.users.index')" class="text-sm font-semibold text-rose-700">Back to users</Link></div>
      <form class="space-y-5 rounded-xl border bg-white p-6 shadow-sm" @submit.prevent="submit">
        <label class="block text-sm font-semibold">Name<input v-model="form.name" class="field" autocomplete="name" /></label><p v-if="form.errors.name" class="error">{{ form.errors.name }}</p>
        <label class="block text-sm font-semibold">Email<input v-model="form.email" class="field" type="email" autocomplete="email" /></label><p v-if="form.errors.email" class="error">{{ form.errors.email }}</p>
        <label class="block text-sm font-semibold">Role<select v-model="form.role" class="field"><option v-for="role in roles" :key="role" :value="role">{{ role }}</option></select></label><p v-if="form.errors.role" class="error">{{ form.errors.role }}</p>
        <label class="flex items-center gap-3 rounded-lg bg-slate-50 p-3 text-sm font-semibold"><input v-model="form.is_active" type="checkbox" /> Active account</label>
        <div class="grid gap-5 sm:grid-cols-2"><label class="block text-sm font-semibold">{{ editing ? 'New password (optional)' : 'Password' }}<input v-model="form.password" class="field" type="password" autocomplete="new-password" /></label><label class="block text-sm font-semibold">Confirm password<input v-model="form.password_confirmation" class="field" type="password" autocomplete="new-password" /></label></div>
        <p v-if="form.errors.password" class="error">{{ form.errors.password }}</p>
        <button class="rounded-lg bg-rose-700 px-5 py-2.5 font-semibold text-white disabled:opacity-60" :disabled="form.processing">{{ form.processing ? 'Saving…' : (editing ? 'Save member' : 'Create member') }}</button>
      </form>
    </div>
  </AdminLayout>
</template>
<style scoped>.field{display:block;width:100%;margin-top:.4rem;border:1px solid #cbd5e1;border-radius:.5rem;padding:.65rem}.error{font-size:.875rem;color:#be123c}</style>
