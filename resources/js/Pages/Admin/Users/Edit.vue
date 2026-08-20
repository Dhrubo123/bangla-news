<script setup>import MemberForm from './MemberForm.vue';defineProps({member:Object,roles:Array});</script><template><MemberForm :member="member" :roles="roles" /></template>
