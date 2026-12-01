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
                    black: '#000000',

                    // Gold (accent) — FCA311 sebagai nilai inti
                    gold: '#FCA311',
                    'gold-50': '#FFF8EB',
                    'gold-100': '#FDECC8',
                    'gold-200': '#FBD99A',
                    'gold-300': '#F9C46A',
                    'gold-400': '#FBB040',
                    'gold-500': '#FCA311',
                    'gold-600': '#D97706',      // hover gold lebih gelap
                    'gold-700': '#B45309',

                    // Navy (struktur & sidebar) — 14213D sebagai nilai inti
                    navy: '#14213D',
                    'navy-10': '#E9ECF2',       // tint 10% navy
                    'navy-50': '#F1F5F9',
                    'navy-100': '#E2E8F0',
                    'navy-200': '#C7D0DE',
                    'navy-300': '#A3B0C4',
                    'navy-400': '#6B7C98',
                    'navy-500': '#3F4F6B',
                    'navy-600': '#2A3852',
                    'navy-700': '#1E2A47',
                    'navy-800': '#0F172A',      // hover navy lebih gelap
                    'navy-900': '#080D1A',

                    // Neutral gray — E5E5E5 sebagai nilai inti
                    gray: '#E5E5E5',
                    'gray-50': '#F9FAFB',
                    'gray-100': '#F3F4F6',
                    'gray-200': '#E5E5E5',
                    'gray-300': '#D1D5DB',
                    'gray-400': '#9CA3AF',
                    'gray-500': '#6B7280',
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