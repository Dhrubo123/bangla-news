<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="অ্যাডমিন লগইন" />
        <section class="border border-slate-200 bg-white p-6 shadow-[0_12px_32px_rgba(15,23,42,.06)] sm:p-9">
            <p class="text-[12px] font-bold uppercase tracking-[.2em] text-rose-800">Admin access</p>
            <h1 class="mt-3 font-[Noto_Serif_Bengali,Georgia,serif] text-[28px] font-black leading-tight">অ্যাডমিন প্যানেলে প্রবেশ করুন</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">আপনার অনুমোদিত ইমেইল ও পাসওয়ার্ড ব্যবহার করুন।</p>

            <div v-if="status" class="mt-6 border-l-2 border-emerald-600 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ status }}</div>

            <form class="mt-7 space-y-5" @submit.prevent="submit">
                <div>
                    <label for="email" class="text-sm font-bold text-slate-700">ইমেইল ঠিকানা</label>
                    <input id="email" v-model="form.email" type="email" required autofocus autocomplete="username" class="mt-2 block w-full border-slate-300 px-3 py-3 text-sm shadow-none focus:border-rose-800 focus:ring-rose-800" placeholder="admin@example.com" />
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <div>
                    <div class="flex items-center justify-between gap-3"><label for="password" class="text-sm font-bold text-slate-700">পাসওয়ার্ড</label><Link v-if="canResetPassword" :href="route('password.request')" class="text-[12px] font-bold text-rose-800 hover:text-rose-950">পাসওয়ার্ড ভুলে গেছেন?</Link></div>
                    <input id="password" v-model="form.password" type="password" required autocomplete="current-password" class="mt-2 block w-full border-slate-300 px-3 py-3 text-sm shadow-none focus:border-rose-800 focus:ring-rose-800" placeholder="আপনার পাসওয়ার্ড" />
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600"><Checkbox v-model:checked="form.remember" name="remember" /><span>আমাকে মনে রাখুন</span></label>
                <button type="submit" :disabled="form.processing" class="w-full border border-rose-800 bg-rose-800 px-4 py-3 text-sm font-bold text-white transition hover:bg-rose-950 disabled:cursor-not-allowed disabled:opacity-60">{{ form.processing ? 'প্রবেশ করা হচ্ছে…' : 'লগইন করুন' }}</button>
            </form>

            <p class="mt-7 border-t border-slate-200 pt-4 text-center text-[12px] leading-5 text-slate-500">এই অংশটি শুধুমাত্র অনুমোদিত সম্পাদকীয় দলের জন্য।</p>
        </section>
    </GuestLayout>
</template>
