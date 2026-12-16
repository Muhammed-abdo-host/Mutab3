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
            colors: {
                brand: {
                    dark: '#093A36',
                    DEFAULT: '#137368',
                    light: '#E7F3F1',
                },
                page: '#F6F7F9',
                surface: '#FFFFFF',
                ink: '#18212F',
                muted: '#748091',
                line: '#E5E8EB',
            },
            fontFamily: {
                sans: ['IBM Plex Sans Arabic', 'Arial', 'sans-serif'],
            },
            boxShadow: {
                card: '0 1px 3px rgba(15, 23, 42, 0.08)',
            },
        },
    },

    plugins: [forms],
};
