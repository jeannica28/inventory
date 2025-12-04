export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                gray: {
                    900: '#0f172a',
                    800: '#1e293b',
                    700: '#334155',
                },
            },
        },
    },
    plugins: [],
}