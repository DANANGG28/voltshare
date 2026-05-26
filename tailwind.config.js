import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/breeze/stubs/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                volt: {
                    50:  '#fffbe6',
                    100: '#fff3b0',
                    200: '#ffe680',
                    300: '#ffd84d',
                    400: '#ffc91a',
                    500: '#f5b800',
                    600: '#cc9900',
                    700: '#a37a00',
                    800: '#7a5c00',
                    900: '#523d00',
                },
                solar: {
                    50:  '#ecfdf5',
                    100: '#d1fae5',
                    200: '#a7f3d0',
                    300: '#6ee7b7',
                    400: '#34d399',
                    500: '#10b981',
                    600: '#059669',
                    700: '#047857',
                    800: '#065f46',
                    900: '#064e3b',
                },
                grid: {
                    50:  '#f8fafc',
                    100: '#f1f5f9',
                    200: '#e2e8f0',
                    300: '#cbd5e1',
                    400: '#94a3b8',
                    500: '#64748b',
                    600: '#475569',
                    700: '#334155',
                    800: '#1e293b',
                    900: '#0f172a',
                },
            },
            boxShadow: {
                'volt': '0 10px 30px -10px rgba(245, 184, 0, 0.4)',
                'solar': '0 10px 30px -10px rgba(16, 185, 129, 0.35)',
            },
        },
    },

    plugins: [forms],
};
