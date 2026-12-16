import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // Situs hanya bertema terang (PRD 14.1); cegah gaya gelap bawaan pagination.
    darkMode: 'class',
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
                berry: { 600: '#D6264A' },
                star: '#F5B50A',
                cream: '#FFFBF2',
                surface: '#FFFFFF',
                ink: { DEFAULT: '#1F2A1F', muted: '#5B6B5B' },
                line: '#E7E5DA',
            },
            keyframes: {
                naik: { from: { opacity: 0, transform: 'translateY(16px)' }, to: { opacity: 1, transform: 'none' } },
                melayang: { '0%,100%': { transform: 'translateY(0) rotate(-4deg)' }, '50%': { transform: 'translateY(-16px) rotate(6deg)' } },
                pantul: { '0%,100%': { transform: 'scale(1)' }, '35%': { transform: 'scale(1.45)' }, '65%': { transform: 'scale(.9)' } },
                goyang: { '0%,100%': { transform: 'rotate(0)' }, '25%': { transform: 'rotate(-10deg)' }, '75%': { transform: 'rotate(10deg)' } },
                gumpal: { '0%,100%': { transform: 'translate(0,0) scale(1)' }, '50%': { transform: 'translate(24px,-18px) scale(1.12)' } },
                jatuh: { '0%': { transform: 'translateY(-10vh) rotate(0)', opacity: 1 }, '100%': { transform: 'translateY(105vh) rotate(540deg)', opacity: 0 } },
                denyut: { '0%': { boxShadow: '0 0 0 0 rgba(255,109,18,.55)' }, '100%': { boxShadow: '0 0 0 14px rgba(255,109,18,0)' } },
            },
            animation: {
                naik: 'naik .6s cubic-bezier(.2,.7,.2,1) both',
                melayang: 'melayang 6s ease-in-out infinite',
                pantul: 'pantul .7s ease-in-out 2',
                goyang: 'goyang .6s ease-in-out',
                gumpal: 'gumpal 12s ease-in-out infinite',
                jatuh: 'jatuh 3.2s linear forwards',
                denyut: 'denyut 1.6s ease-out infinite',
            },
        },
    },

    plugins: [forms],
};
