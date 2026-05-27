<script setup>
import { ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()

const email = ref('')
const password = ref('')

const realizarLogin = () => {
  // Simulamos un inicio de sesión exitoso guardando el token ficticio
  localStorage.setItem('token', 'simulado_bearer_token')
  
  // 👈 IMPORTANTE: Guardamos el rol exigido por el guard de navegación para la Práctica 5
  localStorage.setItem('role', 'admin') 
  
  // Redirección post-login inteligente según la guía de la práctica
  const destino = route.query.redirect || '/admin'
  router.push(destino)
}
</script>

<template>
  <div class="login-wrapper">
    <div class="login-card">
      <h2>Ingreso al Sistema</h2>
      <form @submit.prevent="realizarLogin">
        <input type="email" v-model="email" placeholder="Correo electrónico" required />
        <input type="password" v-model="password" placeholder="Contraseña" required />
        <button type="submit">Iniciar Sesión</button>
      </form>
    </div>
  </div>
</template>

<style scoped>
.login-wrapper { display: flex; justify-content: center; align-items: center; min-height: 70vh; }
.login-card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
button { width: 100%; padding: 10px; background: #2ecc71; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
</style>