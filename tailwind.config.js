/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                'neon-cyan': 'var(--cx-cyan)',
                'neon-magenta': 'var(--cx-magenta)',
                'neon-green': 'var(--cx-green)',
                'neon-purple': 'var(--cx-purple)',
                'warn-amber': 'var(--cx-amber)',
                'danger-red': 'var(--cx-red)',
                'void': 'var(--cx-void)',
                'panel': 'var(--cx-panel)',
                'elevated': 'var(--cx-elevated)',
                'txt': 'var(--cx-text)',
                'txt-muted': 'var(--cx-text-muted)',
            },
            fontFamily: {
                display: ['Orbitron', 'ui-sans-serif', 'sans-serif'],
                mono: ['"Share Tech Mono"', 'ui-monospace', 'monospace'],
                body: ['Rajdhani', 'ui-sans-serif', 'sans-serif'],
            },
            boxShadow: {
                'glow-cyan': '0 0 20px rgba(0,240,255,0.35)',
                'glow-magenta': '0 0 20px rgba(255,46,151,0.35)',
                'glow-green': '0 0 20px rgba(0,255,156,0.35)',
            },
            borderColor: {
                glow: 'var(--cx-border-glow)',
            },
            keyframes: {
                'cx-grid-pan': {
                    '0%': { backgroundPosition: '0 0, 0 0' },
                    '100%': { backgroundPosition: '60px 60px, 60px 60px' },
                },
                'cx-flicker': {
                    '0%,19%,21%,23%,25%,54%,56%,100%': { opacity: '1' },
                    '20%,24%,55%': { opacity: '0.4' },
                },
                'cx-toast-in': {
                    '0%': { transform: 'translateX(120%)', opacity: '0' },
                    '100%': { transform: 'translateX(0)', opacity: '1' },
                },
            },
            animation: {
                'cx-grid-pan': 'cx-grid-pan 6s linear infinite',
                'cx-flicker': 'cx-flicker 3s linear infinite',
                'cx-toast-in': 'cx-toast-in 0.35s cubic-bezier(0.22,1,0.36,1)',
            },
        },
    },
    plugins: [],
};
