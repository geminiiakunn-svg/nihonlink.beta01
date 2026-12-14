import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Zen Kaku Gothic New"', ...defaultTheme.fontFamily.sans],
                heading: ['"Shippori Mincho"', 'Georgia', 'serif'],
            },
            colors: {
                // Token tema: mengikuti CSS variables di :root / html.dark
                bg: 'var(--bg)',
                surface: {
                    DEFAULT: 'var(--surface)',
                    muted: 'var(--color-surface-muted)',
                },
                ink: 'var(--text)',
                muted: 'var(--text-muted)',
                accent: 'var(--accent)',
                'accent-strong': 'var(--accent-strong)',
                line: 'var(--border)',

                // Alias yang sudah dipakai komponen lama
                krem: 'var(--bg)',
                kertas: 'var(--surface)',
                tinta: 'var(--text)',
                merah: {
                    DEFAULT: '#C8362B',
                    dark: '#8E1F1A',
                },
                sakura: '#F4B6C2',
                abu: 'var(--text-muted)',
                garis: 'var(--border)',
            },
        },
    },

    plugins: [forms],
};
