import { createApp } from 'vue';
import App from './App.vue';

const root = document.querySelector('#app');

if (root) {
    createApp(App, {
        page: root.dataset.page,
        props: JSON.parse(root.dataset.props ?? '{}'),
    }).mount(root);
}
