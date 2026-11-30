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
            fontFamily: {
                sans: ['Manrope', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                forest: '#203D2B',
                leaf: '#426B49',
                sage: '#A7B99A',
                mint: '#E9EFE4',
                cream: '#F7F7F1',
                sand: '#D9CBB7',
                charcoal: '#343B35',
            },
        },
    },

    plugins: [forms],
};