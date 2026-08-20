<script setup>
import { Head } from '@inertiajs/vue3'
import PublicLayout from '@/Layouts/PublicLayout.vue'
import HeroLeadTemplate from '@/Components/HomeTemplates/HeroLeadTemplate.vue'
import CategoryFeatureTemplate from '@/Components/HomeTemplates/CategoryFeatureTemplate.vue'
import ThreeColumnTemplate from '@/Components/HomeTemplates/ThreeColumnTemplate.vue'
import NewsGridTemplate from '@/Components/HomeTemplates/NewsGridTemplate.vue'
import CompactListTemplate from '@/Components/HomeTemplates/CompactListTemplate.vue'
import EpaperTemplate from '@/Components/HomeTemplates/EpaperTemplate.vue'
import AdvertisementTemplate from '@/Components/HomeTemplates/AdvertisementTemplate.vue'

defineProps({ sections: Array })
const templateMap = { hero_lead: HeroLeadTemplate, category_feature: CategoryFeatureTemplate, three_column: ThreeColumnTemplate, news_grid: NewsGridTemplate, compact_list: CompactListTemplate, epaper: EpaperTemplate, advertisement: AdvertisementTemplate }
</script>

<template>
  <Head title="বাংলা নিউজ | সর্বশেষ সংবাদ" />
  <PublicLayout><div class="space-y-7"><component v-for="section in sections" :key="section.id" :is="templateMap[section.template_key]" :section="section" /></div></PublicLayout>
</template>
