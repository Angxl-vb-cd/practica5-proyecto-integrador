import { createApp } from 'vue'
import { createPinia } from 'pinia' // 👈 Importamos Pinia
import App from './App.vue'
import router from './router'

const app = createApp(App)
const pinia = createPinia() // 👈 Creamos la instancia

app.use(pinia) // 👈 Enlazamos Pinia a la App
app.use(router)

app.mount('#app')