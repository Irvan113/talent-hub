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
                sans: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                indigo: {
                    250: '#8c94ff',
                    650: '#4f46e5', // or a custom shade between 600 and 700
                },
                slate: {
                    350: '#cbd5e1', 
                    450: '#94a3b8',
                    850: '#1e293b',
                },
                amber: {
                    350: '#fcd34d',
                },
                orange: {
                    350: '#fdba74',
                }
            }
        },
    },

    plugins: [forms],
};
