/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class',
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          black: '#121212',   // Main background
          surface: '#1E1E1E', // Card/Section background
          neon: '#00E676',    // Primary Accent (Neon Green)
          cyan: '#00D4FF',    // Secondary Accent (Electric Turquoise)
          light: '#F5F5F5',   // Main Text
          muted: '#A3A3A3',   // Secondary Text
        }
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
