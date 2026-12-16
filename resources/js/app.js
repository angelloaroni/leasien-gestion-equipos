import './bootstrap';
import { createApp } from 'vue';
import PrimeVue from 'primevue/config';
import EquiposApp from './EquiposApp.vue';

createApp(EquiposApp)
    .use(PrimeVue, { unstyled: true })
    .mount('#app');
