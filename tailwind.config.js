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
            colors: {
                // === Brand: Black and Gold Elegance ===
                // 60% netral: brand-white / brand-gray
                // 30% struktur: brand-navy
                // 10% aksen: brand-gold
                brand: {
                    white: '#FFFFFF',
                    gray: '#E5E5E5',
                    gold: '#FCA311',
                    navy: '#14213D',
                    black: '#000000',
                    // turunan
                    'gold-600': '#D97706',      // hover gold lebih gelap
                    'navy-800': '#0F172A',      // hover navy lebih gelap
                    'navy-50': '#F1F5F9',       // tint card
                    'gray-100': '#F3F4F6',      // tint card
                },
                // === Status fungsional (luar palet, hanya status) ===
                status: {
                    success: '#10B981',
                    'success-bg': '#ECFDF5',
                    error: '#EF4444',
                    'error-bg': '#FEF2F2',
                    warning: '#F59E0B',
                    'warning-bg': '#FFF7ED',
                },
                // === Netral untuk border dan teks reduh ===
                neutral: {
                    100: '#F3F4F6',
                    200: '#E5E5E5',
                    300: '#D1D5DB',
                    500: '#6B7280',
                    700: '#374151',
                    900: '#111827',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};