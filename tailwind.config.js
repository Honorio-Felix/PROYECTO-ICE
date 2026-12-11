/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.html",
    "./src/**/*.{html,js}",
    "./admin/**/*.{php,js}",
    "./app/**/*.php",
    "./js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        ice: {
          blue: '#123BFF',
          night: '#101B3D',
          jade: '#00A889',
          'jade-hover': '#008F73'
        }
      }
    }
  },
  plugins: []
};
