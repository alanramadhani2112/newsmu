/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './*.php',
    './app/**/*.php',
    './template-parts/**/*.php',
    './page-templates/**/*.php',
    './patterns/**/*.php',
    './assets/src/js/**/*.js'
  ],
  theme: {
    extend: {
      colors: {
        newsmu: {
          primary: 'var(--nm-color-primary)',
          secondary: 'var(--nm-color-secondary)',
          accent: 'var(--nm-color-accent)',
          ink: 'var(--nm-color-ink)',
          muted: 'var(--nm-color-muted)',
          border: 'var(--nm-color-border)',
          surface: 'var(--nm-color-surface)',
          background: 'var(--nm-color-background)'
        }
      },
      fontFamily: {
        body: 'var(--nm-font-body)',
        heading: 'var(--nm-font-heading)',
        arabic: 'var(--nm-font-arabic)'
      },
      maxWidth: {
        newsmu: 'var(--nm-container)'
      },
      borderRadius: {
        newsmu: 'var(--nm-radius)'
      }
    }
  },
  plugins: []
};
