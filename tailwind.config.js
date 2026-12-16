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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                heading: ['Fraunces', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                primary: { 50: '#F1FAF1', 100: '#DCF3DD', 200: '#BBE6BE', 300: '#8DD293', 400: '#5AB863', 500: '#34A043', 600: '#25832F', 700: '#206828', 800: '#1E5324', 900: '#1A4520' },
                accent: { 100: '#FFEBD4', 500: '#FF6D12', 700: '#C73E07' },
                berry: { 600: '#D6264A' }, star: '#F5B50A', cream: '#FFFBF2', surface: '#FFFFFF',
                ink: { DEFAULT: '#1F2A1F', muted: '#5B6B5B' }, line: '#E7E5DA',
            },
        },
    },

    plugins: [forms],
};
