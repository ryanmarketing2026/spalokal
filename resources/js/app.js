import { createApp } from 'vue';
import App from './components/App.vue';
import RegisterBusiness from './components/RegisterBusiness.vue';

const root = document.getElementById('app');
const page = root?.dataset.page === 'register-business' ? RegisterBusiness : App;

if (root) createApp(page).mount(root);
