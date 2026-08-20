<template>
  <div class="min-h-screen bg-[#f7f6f3] font-[Noto_Sans_Bengali,ui-sans-serif,system-ui,sans-serif] text-slate-900">
    <div class="mx-auto grid min-h-screen max-w-[1440px] lg:grid-cols-[1.05fr_.95fr]">
      <aside class="hidden border-r border-slate-200 bg-white px-12 py-14 lg:flex lg:flex-col lg:justify-between xl:px-20">
        <a href="/" class="inline-block self-start"><img src="/images/admin-login-logo.jpg" alt="দৈনিক পূর্বদেশ" class="h-auto w-[360px] max-w-full object-contain object-left" /></a>
        <div class="max-w-lg">
          <p class="text-[12px] font-bold uppercase tracking-[.2em] text-rose-800">Newsroom CMS</p>
          <h1 class="mt-4 font-[Noto_Serif_Bengali,Georgia,serif] text-4xl font-black leading-tight">সংবাদ প্রকাশের জন্য নিরাপদ কর্মক্ষেত্র</h1>
          <p class="mt-5 max-w-md text-base leading-8 text-slate-600">অনুমোদিত সম্পাদকীয় দলের সদস্যরা এখান থেকে সংবাদ, বিভাগ, বিজ্ঞাপন এবং ই-পেপার পরিচালনা করতে পারবেন।</p>
        </div>
        <p class="border-t border-slate-200 pt-5 text-[12px] text-slate-500">© {{ new Date().getFullYear() }} দৈনিক পূর্বদেশ। সংবাদ ব্যবস্থাপনা পোর্টাল।</p>
      </aside>

      <main class="flex items-center justify-center px-5 py-10 sm:px-8 lg:px-14">
        <div class="w-full max-w-md">
          <a href="/" class="mb-9 block lg:hidden"><img src="/images/admin-login-logo.jpg" alt="দৈনিক পূর্বদেশ" class="h-auto w-56 max-w-full object-contain" /></a>
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>
