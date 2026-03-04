/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.{php,html,js}",  // Ez figyeli az összes PHP fájlt
    "./*.{php,html,js}"       // a gyökérkönyvtárban is
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}