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
                primary: {
                    DEFAULT: '#0055D4', // Vibrant Blue
                    light: '#2E86DE',
                    dark: '#003A94',
                },
                secondary: {
                    DEFAULT: '#00C2CB', // Bright Teal
                    light: '#48E5EC',
                },
                accent: {
                    DEFAULT: '#FFB703', // Golden Yellow
                    hover: '#FFA200',
                },
            }
        },
    },

    plugins: [forms],
};
