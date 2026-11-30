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
                // WINE PRIMARY - DARK RED #6C151E - backgrounds, headers, navs (~60%)
                park: {
                    50: '#f7edee',
                    100: '#eedbdd',
                    200: '#e0b6bc',
                    300: '#d2929b',
                    400: '#c46d79',
                    500: '#6C151E',  // Base WINE DARK RED
                    600: '#571119',
                    700: '#420d14',
                    800: '#2d090f',
                    900: '#180407',
                },
                // WINE SECONDARY - DARK TEAL #0F3D3A - secondary actions, accents (~30%)
                parkGreen: {
                    50: '#eaf4f3',
                    100: '#d5e9e8',
                    200: '#bcdede',
                    300: '#a3c3c3',
                    400: '#89a8a9',
                    500: '#0F3D3A',  // Base DEEPSEA DARK TEAL
                    600: '#0c312e',
                    700: '#092523',
                    800: '#071917',
                    900: '#040e0c',
                },
                // PEACH - LIGHT #F5DABF - hover states, highlight (~10%)
                parkHover: {
                    50: '#fdf7f3',
                    100: '#fbecea',
                    200: '#f8dedc',
                    300: '#f5d3c8',
                    400: '#f2c8b4',
                    500: '#F5DABF',  // Base PEACH LIGHT
                    600: '#d4bab9',
                    700: '#b39a94',
                    800: '#927a6f',
                    900: '#715a4a',
                },
                // PEACH TEXT - LIGHT PEACH #F5DABF - text on dark backgrounds (readable)
                parkText: {
                    50: '#fdf7f3',
                    100: '#fbecea',
                    200: '#f8dedc',
                    300: '#f5d3c8',
                    400: '#f2c8b4',
                    500: '#F5DABF',  // Base PEACH LIGHT
                    600: '#d4bab9',
                    700: '#b39a94',
                    800: '#927a6f',
                    900: '#715a4a',
                },
                // Supporting dark text for light backgrounds
                ink: {
                    DEFAULT: '#1a1a1a',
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
                // Legacy aliases kept for compatibility
                juniper: {
                    50: '#f0f7ee',
                    100: '#dcefd8',
                    200: '#bce0b1',
                    300: '#8ccc7f',
                    400: '#5ab55d',
                    500: '#2A7C13',
                    600: '#22660f',
                    700: '#1b4f0c',
                    800: '#133a09',
                    900: '#0c2506',
                },
                toffee: {
                    50: '#f0f7ee',
                    100: '#dcefd8',
                    200: '#bce0b1',
                    300: '#8ccc7f',
                    400: '#5ab55d',
                    500: '#2A7C13',
                    600: '#22660f',
                    700: '#1b4f0c',
                    800: '#133a09',
                    900: '#0c2506',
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
                // WINE - DARK RED #6C151E - prominent backgrounds/elements (~60% usage)
                wine: {
                    50: '#f7edee',
                    100: '#eedbdd',
                    200: '#e0b6bc',
                    300: '#d2929b',
                    400: '#c46d79',
                    500: '#6C151E',  // Base WINE DARK RED
                    600: '#571119',
                    700: '#420d14',
                    800: '#2d090f',
                    900: '#180407',
                },
                // DEEPSEA - DARK TEAL #0F3D3A - secondary elements (~30% usage)
                deepsea: {
                    50: '#eaf4f3',
                    100: '#d5e9e8',
                    200: '#bcdede',
                    300: '#a3c3c3',
                    400: '#89a8a9',
                    500: '#0F3D3A',  // Base DEEPSEA DARK TEAL
                    600: '#0c312e',
                    700: '#092523',
                    800: '#071917',
                    900: '#040e0c',
                },
                // PEACH - LIGHT #F5DABF - highlight text, hover, lines (~10% usage)
                peach: {
                    50: '#fdf7f3',
                    100: '#fbecea',
                    200: '#f8dedc',
                    300: '#f5d3c8',
                    400: '#f2c8b4',
                    500: '#F5DABF',  // Base PEACH LIGHT
                    600: '#d4bab9',
                    700: '#b39a94',
                    800: '#927a6f',
                    900: '#715a4a',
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