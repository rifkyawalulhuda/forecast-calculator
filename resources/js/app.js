import './bootstrap';
import Alpine from 'alpinejs';
import { createApp } from 'vue';
import GuestCalculator from './components/GuestCalculator.vue';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const calculatorRoot = document.getElementById('public-calculator');

    if (calculatorRoot) {
        const parseJson = (value, fallback = {}) => {
            if (!value) {
                return fallback;
            }

            try {
                return JSON.parse(value);
            } catch {
                return fallback;
            }
        };

        createApp(GuestCalculator, {
            calculateUrl: calculatorRoot.dataset.calculateUrl,
            storeUrl: calculatorRoot.dataset.storeUrl,
            loginUrl: calculatorRoot.dataset.loginUrl,
            registerUrl: calculatorRoot.dataset.registerUrl,
            defaults: parseJson(calculatorRoot.dataset.defaults),
            prefill: parseJson(calculatorRoot.dataset.prefill),
        }).mount(calculatorRoot);
    }
});
