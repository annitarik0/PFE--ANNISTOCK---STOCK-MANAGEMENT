import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const token = (name) => `rgb(var(--${name}) / <alpha-value>)`;

/** Midnight Gold. Colours live as CSS variables in resources/css/app.css. */
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                ink: token('bg'),               // page background  #0B1220
                well: token('well'),            // sidebar, inputs  #15203A
                surface: token('surface'),      // cards            #1E2A44
                raised: token('raised'),        // hover, selected  #26355A
                line: token('line'),            // dividers         #2E3D5E
                'line-strong': token('line-strong'), // input borders #64769F
                cream: token('text'),           // primary text     #F5F1E8
                muted: token('muted'),          // secondary text   #A9B1C3
                gold: {
                    DEFAULT: token('accent'),   // #D4A84B
                    hover: token('accent-hover'),
                },
                success: token('success'),
                warning: token('warning'),
                danger: token('danger'),
                info: token('info'),
            },
            fontFamily: {
                sans: ['"Inter Variable"', 'Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Fraunces Variable"', 'Fraunces', ...defaultTheme.fontFamily.serif],
            },
            borderRadius: {
                card: '14px',
            },
            boxShadow: {
                card: '0 1px 0 rgb(255 255 255 / 0.03) inset, 0 12px 32px -16px rgb(0 0 0 / 0.6)',
                gold: '0 0 0 1px rgb(var(--accent) / 0.35), 0 8px 24px -12px rgb(var(--accent) / 0.45)',
            },
        },
    },

    plugins: [forms],
};
