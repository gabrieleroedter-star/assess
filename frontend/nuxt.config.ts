// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  runtimeConfig: {
    laravelApiBase: 'http://127.0.0.1:8000/api/v1',
    internalApiKey: '',
  },
})
