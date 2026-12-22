/** @type {import('tailwindcss').Config} */
module.exports = {
  // Fichiers où Tailwind cherche les classes utilisées
  content: ['./index.html', './js/**/*.js'],
  theme: {
    extend: {
      colors: {
        forest: '#1F3B2D',
        sage: '#EEF3EF',
        cream: '#FBFAF7',
        sand: '#E9E1CF',
        gold: '#9A8B5F',
        clay: '#9B3B2A',
      },
      fontFamily: {
        serif: ['Fraunces', 'serif'],
        sans: ['DM Sans', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
