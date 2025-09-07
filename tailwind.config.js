/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            keyframes: {
                bounceFade: {
                    '0%': {
                        opacity: 1,
                        transform: 'translateY(-25%)',
                        'animation-timing-function': 'cubic-bezier(0.8, 0, 1, 1)',
                    },
                    '50%': {
                        transform: 'translateY(0)',
                        'animation-timing-function': 'cubic-bezier(0, 0, 0.2, 1)',
                    },
                    '80%': {
                        opacity: 1,
                        transform: 'translateY(-25%)',
                        'animation-timing-function': 'cubic-bezier(0.8, 0, 1, 1)',
                    },
                    '100%': {
                        opacity: 0,
                    },
                },
            },
            animation: {
                'bounce-fade': 'bounceFade 2s ease-in-out forwards',
            },
        }
    },

    plugins: [
        require('flowbite/plugin')
    ]

}

