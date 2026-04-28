/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/Livewire/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#1A6B8A',
                    light: '#E8F4F8',
                    dark: '#0D4F6B',
                },
                accent: '#2DCE89',
                danger: '#F5365C',
                warning: '#FB6340',
                sidebar: '#0D3349',
                surface: '#F7F8FC',
                ink: {
                    DEFAULT: '#172B4D',
                    muted: '#6B7A99',
                },
            },
            fontFamily: {
                sans: ['DM Sans', 'sans-serif'],
                mono: ['JetBrains Mono', 'monospace'],
            },
            borderRadius: {
                xl: '12px',
                '2xl': '16px',
            },
            boxShadow: {
                card: '0 2px 12px rgba(23,43,77,0.08)',
                modal: '0 8px 40px rgba(23,43,77,0.18)',
            },
        },
    },
    plugins: [],
};
