export default defineNuxtConfig({
  modules: [
    '@nuxtjs/tailwindcss'
  ],
  runtimeConfig: {
    public: {
      apiBase: 'http://127.0.0.1:8000/api'
    }
  },
  routeRules: {
    '/api/**': {
      proxy: { to: 'http://127.0.0.1:8000/api/**' }
    }
  }
})