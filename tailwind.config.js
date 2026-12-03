import defaultTheme from 'tailwindcss/defaultTheme';
import colors from 'tailwindcss/colors';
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
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Warna utama mykost. Ganti `colors.teal` dengan palet lain
                // (emerald, sky, rose, ...) untuk mengubah tema seluruh aplikasi.
                brand: colors.teal,
            },
            borderColor: {
                DEFAULT: colors.stone[200],
            },
        },
    },

    plugins: [forms],
};
