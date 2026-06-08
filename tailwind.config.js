import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'mahulu-blue': {
                    light: '#337ab7',
                    DEFAULT: '#005b96',
                    dark: '#003f69',
                },
                'mahulu-yellow': {
                    DEFAULT: '#f3ca20',
                },
                'mahulu-green': {
                    DEFAULT: '#1e8449',
                }
            }
        },
    },
    plugins: [],
};