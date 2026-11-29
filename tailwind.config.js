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
                // MAIN (60%) - CREAM #F5DABF - backgrounds, cards, large surfaces
                cream: {
                    50: '#fef9f0',
                    100: '#fdf0e0',
                    200: '#fae1c1',
                    300: '#f7d2a2',
                    400: '#f5c383',
                    500: '#F5DABF',  // Base CREAM
                    600: '#e6c4a6',
                    700: '#d4a885',
                    800: '#b88a65',
                    900: '#96704f',
                },
                // SECONDARY (30%) - GREEN #0F3D3A - primary actions, navigation, headings, buttons
                green: {
                    50: '#e8f0ef',
                    100: '#d1e1e0',
                    200: '#a3c3c1',
                    300: '#75a5a2',
                    400: '#478783',
                    500: '#196966',
                    600: '#125250',
                    700: '#0F3D3A',  // Base GREEN
                    800: '#0c312f',
                    900: '#092523',
                },
                // ACCENT (10%) - BORDO #6C151E - CTAs, highlights, focus rings, special elements
                bordo: {
                    50: '#fdf0f1',
                    100: '#fbe1e3',
                    200: '#f5c3c7',
                    300: '#eda5ab',
                    400: '#e27780',
                    500: '#d64a59',
                    600: '#a83a47',
                    700: '#6C151E',  // Base BORDO
                    800: '#561118',
                    900: '#430d13',
                },
                // NEW PUBLIC UI - HYBRID LIGHT #FFFFFF + INK #03060B + SKY #38BDF8
                ink: {
                    DEFAULT: '#03060B',
                    50: '#f6f6f7',
                    100: '#e7e7e9',
                    200: '#d1d1d4',
                    300: '#b0b0b5',
                    400: '#88888f',
                    500: '#6b6b72',
                    600: '#55555b',
                    700: '#454549',
                    800: '#2a2a2d',
                    900: '#03060B',
                    950: '#020408',
                },
                // Legacy aliases used by existing inner pages, remapped to the new palette.
                juniper: {
                    50: '#f6f6f7',
                    100: '#e7e7e9',
                    200: '#d1d1d4',
                    300: '#b0b0b5',
                    400: '#a3a3a3',
                    500: '#737373',
                    600: '#525252',
                    700: '#2a2a2d',
                    800: '#111114',
                    900: '#03060B',
                },
                toffee: {
                    50: '#f0f9ff',
                    100: '#e0f2fe',
                    200: '#bae6fd',
                    300: '#7dd3fc',
                    400: '#38BDF8',
                    500: '#0ea5e9',
                    600: '#0284c7',
                    700: '#0369a1',
                    800: '#075985',
                    900: '#0c4a6e',
                },
                alabaster: {
                    50: '#ffffff',
                    100: '#fafafa',
                    200: '#f5f5f5',
                    300: '#e5e5e5',
                    400: '#d4d4d4',
                    500: '#a3a3a3',
                    600: '#737373',
                    700: '#525252',
                    800: '#404040',
                    900: '#262626',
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