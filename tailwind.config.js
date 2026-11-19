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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50:  '#FDF2F2',
                    100: '#FBE4E5',
                    200: '#F5C2C5',
                    500: '#C4262E',
                    600: '#B81820',
                    700: '#AA0F17',
                    800: '#8A0C12',
                    900: '#6B090E',
                },
            },
        },
    },

    plugins: [forms],
};
