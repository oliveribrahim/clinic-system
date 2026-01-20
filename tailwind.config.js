/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./index.php",
    "./routs.php",
    "./auth/**/*.php",
    "./user/**/*.php",
    "./admin/**/*.php",
    "./includes/**/*.php"
  ],
  theme: {
    extend: {
      colors: {
        medical: {
          primary: '#2563eb',
          secondary: '#1e40af',
          light: '#eff6ff',
          accent: '#dbeafe'
        }
      }
    },
  },
  plugins: [],
}
