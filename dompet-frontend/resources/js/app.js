import './bootstrap';
import './confirm-modal';
import apiClient from './api-client';
import * as auth from './auth';
import * as utils from './utils';
import Alpine from 'alpinejs';
import registerComponents from './alpine-components/index';

window.apiClient = apiClient;
window.auth = auth;
window.utils = { ...window.utils, ...utils, greeting: utils.greeting };
window.Alpine = Alpine;

registerComponents(Alpine);

Alpine.start();

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
