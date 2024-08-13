/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "node_modules/preline/dist/*.js",
        "node_modules/flowbite/**/*.js",
        "./vendor/awcodes/filament-curator/resources/**/*.blade.php",
    ],
    theme: {
        extend: {
            colors: {
                primary: "#1c64f2",
            },
            container: {
                center: true,
                padding: "1.5em",
                screens: {
                    sm: "640px",
                    md: "768px",
                    lg: "1024px",
                    xl: "1280px",
                },
            },
            fontFamily: {
                body: ["Inter", "sans-serif"],
                sans: ["Inter", "sans-serif"],
            },
        },
    },
    plugins: [require("preline/plugin"), require("flowbite/plugin")],
    darkMode: "class",
};
