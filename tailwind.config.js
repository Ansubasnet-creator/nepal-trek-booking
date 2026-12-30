import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            // Our own pastel green. Use it like any colour: bg-sage-100, text-sage-800
            colors: {
                sage: {
                    50: '#F4F9F4',
                    100: '#E6F2E7',
                    200: '#CFE5D2',
                    300: '#AFD3B6',
                    400: '#86B892',
                    500: '#5F9A70',
                    600: '#467D58',
                    700: '#386648',
                    800: '#2C4F39',
                    900: '#1F3829',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Bricolage Grotesque', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
