/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        /* ── Warna utama sesuai logo GRADASI ── */
        'gradasi-primary':   '#1B3A6B',   /* Navy Blue  – teks "GRADASI" & topi wisuda */
        'gradasi-secondary': '#C97A10',   /* Amber Gold – angka "4" & gradien hangat    */
        'gradasi-purple':    '#6B3FA0',   /* Ungu       – lingkaran kiri-atas & kanan-bawah */
        'gradasi-teal':      '#1E88E5',   /* Biru Muda  – lingkaran kanan-atas          */
        'gradasi-red':       '#E84A0A',   /* Merah-Jingga – lingkaran kiri-bawah        */
        'gradasi-dark':      '#0E1C35',   /* Navy sangat gelap – untuk teks / footer    */
        'gradasi-light':     '#F8FAFC',   /* Off-white  – background section bersih     */
      },
      fontFamily: {
        sans: ['Poppins', 'sans-serif'],
      },
    },
  },
  plugins: [],
}