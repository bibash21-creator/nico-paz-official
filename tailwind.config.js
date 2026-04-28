/** @type {import('tailwindcss').Config} */
module.exports = {
  // 🌓 Enable class-based dark mode
  darkMode: 'class',

  // 📁 Scan all PHP templates for utility classes
  content: [
    "./*.php",
    "./template-parts/**/*.php",
    "./inc/**/*.php",
    "./woocommerce/**/*.php",
    "./resources/js/**/*.js",
    "./page-*.php",
  ],

  // 🛡️ Safelist dynamic classes used in PHP loops
  safelist: [
    'bg-azure-cobalt-500', 'text-azure-cobalt-500', 'text-azure-cobalt-400',
    'text-azure-cobalt-600', 'border-azure-cobalt-500', 'ring-azure-cobalt-500',
    'bg-platinum-500', 'text-platinum-500', 'text-platinum-400',
    'bg-deep-slate-900', 'bg-deep-slate-950', 'bg-deep-slate-800',
    'border-deep-slate-800', 'border-deep-slate-700',
    'from-azure-cobalt-500', 'to-platinum-400',
    'animate-pulse', 'animate-ping', 'animate-float', 'animate-marquee',
    'skill-bar', 'glow-hover', 'hover-lift', 'glass', 'post-card',
    'badge', 'badge-cobalt', 'badge-platinum', 'stat-card', 'form-input',
    'line-clamp-2', 'line-clamp-3',
  ],

  // 🎨 Design System
  theme: {
    extend: {
      // 🌈 Color Palette: Deep Slate, Azure Cobalt, Platinum


      colors: {
        'deep-slate': {
          50:  '#f8fafc',
          950: '#020617',
          900: '#0f172a',
          800: '#1e293b',
        },
        'azure-cobalt': {
          50:  '#eff6ff',
          100: '#dbeafe',
          200: '#bfdbfe',
          300: '#93c5fd',
          400: '#60a5fa',
          500: '#2563eb',
          600: '#1d4ed8',
        },
        'arctic': {
          50:  '#f0f9ff',
          100: '#e0f2fe',
          200: '#bae6fd',
          300: '#7dd3fc',
        },
        'platinum': {
          50:  '#f1f5f9',
          500: '#64748b',
          400: '#94a3b8',
          200: '#e2e8f0',
        }
      },

      // 🖋️ Typography
      fontFamily: {
        display: ['Syne', 'sans-serif'],
        serif:   ['Cormorant Garamond', 'serif'],
        sans:    ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
      },

      // ✨ Extended Animations
      animation: {
        'spin-slow':    'spin 8s linear infinite',
        'pulse-slow':   'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
        'float':        'float 4s ease-in-out infinite',
        'marquee':      'marquee 30s linear infinite',
        'fade-in':      'fadeIn 0.5s ease-out forwards',
        'slide-up':     'slideUp 0.6s ease-out forwards',
      },

      keyframes: {
        float: {
          '0%, 100%': { transform: 'translateY(0px)' },
          '50%':      { transform: 'translateY(-12px)' },
        },
        marquee: {
          from: { transform: 'translateX(0)' },
          to:   { transform: 'translateX(-50%)' },
        },
        fadeIn: {
          from: { opacity: '0' },
          to:   { opacity: '1' },
        },
        slideUp: {
          from: { opacity: '0', transform: 'translateY(24px)' },
          to:   { opacity: '1', transform: 'translateY(0)' },
        },
      },

      // 📐 Extended border radius
      borderRadius: {
        '4xl': '2rem',
        '5xl': '2.5rem',
        '6xl': '3rem',
      },

      // 📏 Max width extensions for wide editorial layouts
      maxWidth: {
        '8xl': '88rem',
        '9xl': '96rem',
      },
    },
  },

  // 🔌 Plugins
  plugins: [],
}
