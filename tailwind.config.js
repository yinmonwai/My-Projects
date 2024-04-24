/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./node_modules/flowbite/**/*.js"
  ],
  theme: {
    colors : {
        'primary' : '#280274',
        'secondary' : '#FE7A36',
        'white' : '#ffff',
        'contactus-primary' : "#96E9C6",
          'contactus-secondary': "#3652AD",
        'sidebar-color' : 'rgba(0, 0, 0, 0.5)'
    },
    extend: {},
  },
  plugins: [
    require('flowbite/plugin')
  ],
}
