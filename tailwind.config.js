import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Space Grotesk"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                ink: {
                    950: '#020617',
                    900: '#060c1f',
                    800: '#0c1530',
                    700: '#131e3d',
                    600: '#1c2a50',
                },
                brand: {
                    50: '#eff6ff',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                },
            },
            boxShadow: {
                glow: '0 0 60px -15px rgba(37, 99, 235, 0.55)',
            },
            backgroundImage: {
                'brand-gradient': 'linear-gradient(135deg, #2563eb 0%, #06b6d4 100%)',
                'mesh': 'radial-gradient(60% 60% at 15% 10%, rgba(37,99,235,0.22) 0%, transparent 60%), radial-gradient(50% 50% at 90% 20%, rgba(6,182,212,0.14) 0%, transparent 55%)',
            },
        },
    },

    plugins: [forms],
};
