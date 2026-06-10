import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                engis: {
                    50:  '#e6eef7',
                    100: '#ccddf0',
                    200: '#99bbe0',
                    300: '#6699d1',
                    400: '#3377c1',
                    500: '#0066CC',
                    600: '#0052a3',
                    700: '#003d7a',
                    800: '#002952',
                    900: '#003366',
                    950: '#001429',
                },
            },
            transitionProperty: {
                width: 'width',
            },
        },
    },

    safelist: [
        // KPI card gradients
        'from-engis-500', 'to-engis-600',
        'from-amber-400', 'to-amber-500',
        'from-green-400', 'to-green-600',
        'from-blue-400',  'to-blue-600',
        'from-purple-400','to-purple-600',
        'from-emerald-400','to-emerald-600',
        'bg-gradient-to-r', 'bg-gradient-to-br',
    ],

    plugins: [forms, typography],
};
