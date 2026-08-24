/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    safelist: [
        // Brand classes used dynamically (e.g. in components / Filament).
        'bg-gb-blue', 'text-gb-blue',
        'bg-gb-coral', 'text-gb-coral',
        'bg-gb-yellow', 'text-gb-yellow',
        'bg-gb-green', 'text-gb-green',
        'bg-gb-purple', 'text-gb-purple',
    ],
    theme: {
        extend: {
            colors: {
                // -------- Gold Brick brand palette --------
                'gb-bg':      '#d8e3ef', // soft blue-gray (page background tint)
                'gb-card':    '#ffffff',
                'gb-ink':     '#1d2940', // main dark navy text
                'gb-mute':    '#5b6b82', // secondary slate text

                'gb-blue':    '#2c6bf0', // primary accent (chips, buttons, "ИИ")
                'gb-blue-dk': '#1d4ed8',
                'gb-coral':   '#ee6c4d', // "искусственному интеллекту", урок 2
                'gb-yellow':  '#f4c52d', // highlight Gold Brick logo, "1 урок"
                'gb-green':   '#4ba76c', // "ИИ-практика", "03"
                'gb-purple':  '#7c5ed0', // звук, видео, урок 3/4
            },
            fontFamily: {
                // Body text and headings stay on the readable Manrope.
                sans:    ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                display: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                // Brand logo only — the Bounded display font (loaded via @font-face in the
                // layout head). Manrope is the fallback until the font file is in place.
                brand:   ['Bounded', 'Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            backgroundImage: {
                'gb-fon': "url('/img/fon.webp')",
            },
            boxShadow: {
                'gb-card': '0 10px 30px -12px rgba(29, 41, 64, 0.18)',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
};
