/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./*.html",
    "./src/**/*.{js,ts,jsx,tsx}",
    "./assets/**/*.{js,ts,jsx,tsx,css}",
  ],
  theme: {
    extend: {
      colors: {
        primary: '#7B2CBF',
        lavender: '#C77DFF',
        pastel: '#E0AAFF',
        cream: '#FFF8F0',
        beige: '#F5E6CA',
        chocolate: '#5C4033',
        pink: '#FFD6E7',
        gold: '#F4C542',
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        display: ['Outfit', 'sans-serif'],
      },
      boxShadow: {
        'glass': '0 8px 32px 0 rgba(123, 44, 191, 0.2)',
      }
    },
  },
  plugins: [],
}
