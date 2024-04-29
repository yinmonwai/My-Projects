import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './node_modules/flowbite/**/*/.js'
    ],

    theme: {
        extend: {
            colors: {
                'primary': '#280274',
                'secondary': '#FE7A36',
                'white': '#ffff',
                'contactus-primary': "#96E9C6",
                'contactus-secondary': "#3652AD",
                'sidebar-color': 'rgba(0, 0, 0, 0.5)'
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms, typography, require('flowbite/plugin')],
};
