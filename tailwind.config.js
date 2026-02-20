import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";
import typography from "@tailwindcss/typography";

/** @type {import("tailwindcss").Config} */
export default {
  content: [
    "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
    "./vendor/laravel/jetstream/**/*.blade.php",
    "./storage/framework/views/*.php",
    "./resources/views/**/*.blade.php",
    "./resources/js/**/*.js",
    "./public/js/**/*.js",
  ],

  theme: {
    extend: {
      fontFamily: {
        sans: ["Figtree", ...defaultTheme.fontFamily.sans],
      },

      colors: {
        gg: {
          bg: "rgb(var(--gg-bg) / <alpha-value>)",
          text: "rgb(var(--gg-text) / <alpha-value>)",
          muted: "rgb(var(--gg-muted) / <alpha-value>)",
          primary: "rgb(var(--gg-primary) / <alpha-value>)",
          primary2: "rgb(var(--gg-primary-2) / <alpha-value>)",
          accent: "rgb(var(--gg-accent) / <alpha-value>)",
        },
      },

      borderRadius: {
        "2xl": "1.25rem",
      },

      boxShadow: {
        gg: "0 0 0 1px rgb(255 255 255 / 0.06), 0 12px 30px rgb(0 0 0 / 0.35)",
        "gg-inset": "0 0 0 1px rgb(255 255 255 / 0.08) inset",
      },

      keyframes: {
        floaty: {
          "0%, 100%": { transform: "translateY(0px)" },
          "50%": { transform: "translateY(-6px)" },
        },
        shimmer: {
          "0%": { transform: "translateX(-40%)" },
          "100%": { transform: "translateX(140%)" },
        },
      },

      animation: {
        floaty: "floaty 6s ease-in-out infinite",
        shimmer: "shimmer 1.8s linear infinite",
      },
    },
  },

  plugins: [forms, typography],
};
