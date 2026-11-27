import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Inter', 'Manrope', ...defaultTheme.fontFamily.sans],
                serif: ['"Playfair Display"', 'Cinzel', 'Libre Baskerville', ...defaultTheme.fontFamily.serif],
                display: ['Cinzel', '"Playfair Display"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                primary: {
                    50: '#F0F5FA',
                    100: '#E1ECF6',
                    200: '#C3DAED',
                    300: '#95C0DF',
                    400: '#5F9ECD',
                    500: '#2A6FAD',
                    600: '#173F78', // Primary Royal Blue
                    700: '#133565',
                    800: '#102B50', // Deep Navy
                    900: '#0B1E38', // Midnight Navy
                    950: '#061324', // Ultra Deep Midnight
                },
                gold: {
                    50: '#FDFBF4',
                    100: '#F9F4E3',
                    200: '#F2E6C2',
                    300: '#E8D499',
                    400: '#DCBF6D',
                    500: '#C89D3C', // Rich Institutional Gold
                    600: '#B0832C',
                    700: '#8E6421',
                    800: '#734E1D',
                    900: '#5E3E1A',
                    950: '#38220B',
                },
                ivory: {
                    DEFAULT: '#F8F5EC',
                    50: '#FCFBF8',
                    100: '#F8F5EC',
                    200: '#EFE9D7',
                },
                surface: {
                    DEFAULT: '#F3F5F8',
                    card: '#FFFFFF',
                    border: '#E3E7ED',
                    text: '#202B3A',
                    muted: '#687386',
                }
            },
            boxShadow: {
                'institutional': '0 4px 20px -2px rgba(16, 43, 80, 0.08), 0 2px 6px -1px rgba(16, 43, 80, 0.04)',
                'institutional-lg': '0 12px 32px -4px rgba(16, 43, 80, 0.12), 0 4px 12px -2px rgba(16, 43, 80, 0.06)',
            }
        },
    },

    plugins: [forms],
};
