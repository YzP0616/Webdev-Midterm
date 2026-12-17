import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Bootstrap 5.3 Color Mode Toggler
 * Supports: light, dark, and auto (System) using data-bs-theme + localStorage.
 */
(() => {
    'use strict';

    const STORAGE_KEY = 'theme';
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

    const getStoredTheme = () => localStorage.getItem(STORAGE_KEY);
    const setStoredTheme = (theme) => localStorage.setItem(STORAGE_KEY, theme);

    const getPreferredTheme = () => {
        const storedTheme = getStoredTheme();
        if (storedTheme === 'light' || storedTheme === 'dark' || storedTheme === 'auto') {
            return storedTheme;
        }
        return 'auto';
    };

    const resolveTheme = (theme) => {
        if (theme === 'auto') {
            return mediaQuery.matches ? 'dark' : 'light';
        }
        return theme;
    };

    const setTheme = (theme) => {
        document.documentElement.setAttribute('data-bs-theme', resolveTheme(theme));
    };

    const ICON_CLASSES = {
        light: 'bi-sun-fill',
        dark: 'bi-moon-stars-fill',
        auto: 'bi-circle-half',
    };

    const LABELS = {
        light: 'Light',
        dark: 'Dark',
        auto: 'System',
    };

    const showActiveTheme = (theme, focus = false) => {
        document.querySelectorAll('.theme-switcher').forEach((switcher) => {
            const button = switcher.querySelector('.theme-switcher-btn');
            const activeIcon = switcher.querySelector('.theme-icon-active');
            const activeLabel = switcher.querySelector('.theme-label-active');

            if (activeIcon) {
                activeIcon.className = `bi ${ICON_CLASSES[theme] || ICON_CLASSES.auto} theme-icon-active`;
            }

            if (activeLabel) {
                activeLabel.textContent = LABELS[theme] || LABELS.auto;
            }

            switcher.querySelectorAll('[data-bs-theme-value]').forEach((item) => {
                const isSelected = item.getAttribute('data-bs-theme-value') === theme;
                item.classList.toggle('active', isSelected);
                item.setAttribute('aria-pressed', isSelected ? 'true' : 'false');

                const checkIcon = item.querySelector('.theme-check-icon');
                if (checkIcon) {
                    checkIcon.classList.toggle('invisible', !isSelected);
                }
            });

            if (button) {
                button.setAttribute('aria-label', `Toggle theme (${LABELS[theme] || LABELS.auto})`);
                if (focus) {
                    button.focus();
                }
            }
        });
    };

    setTheme(getPreferredTheme());

    mediaQuery.addEventListener('change', () => {
        const storedTheme = getStoredTheme();
        if (!storedTheme || storedTheme === 'auto') {
            setTheme('auto');
            showActiveTheme(getPreferredTheme());
        }
    });

    window.addEventListener('DOMContentLoaded', () => {
        showActiveTheme(getPreferredTheme());

        document.querySelectorAll('[data-bs-theme-value]').forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const theme = toggle.getAttribute('data-bs-theme-value');
                setStoredTheme(theme);
                setTheme(theme);
                showActiveTheme(theme, true);
            });
        });
    });
})();
