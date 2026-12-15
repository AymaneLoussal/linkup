import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // linkUp palette: cool paper, navy ink, cobalt links, marigold warmth.
                paper: '#F2F4F1',
                ink: {
                    DEFAULT: '#18233A',
                    soft: '#4A5568',
                    faint: '#5F6779',
                },
                line: '#D8DDD6',
                cobalt: {
                    50: '#EEF2FE',
                    100: '#DCE4FD',
                    200: '#B7C7FA',
                    500: '#2F5BEA',
                    600: '#2249CC',
                    700: '#1B3AA3',
                },
                marigold: {
                    100: '#FFF1D6',
                    300: '#FFD27A',
                    400: '#FFB547',
                    700: '#8A5300',
                },
            },
            fontFamily: {
                display: ['"Bricolage Grotesque"', ...defaultTheme.fontFamily.sans],
                sans: ['"Atkinson Hyperlegible"', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                card: '1.25rem',
            },
            boxShadow: {
                lift: '0 1px 0 rgba(24,35,58,.06), 0 12px 32px -16px rgba(24,35,58,.28)',
            },
        },
    },
    plugins: [forms, typography],
};
