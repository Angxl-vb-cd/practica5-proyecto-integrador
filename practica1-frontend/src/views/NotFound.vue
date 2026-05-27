<template>
  <div class="error-page">
    <h1>404</h1>
    <h2>Ruta No Encontrada</h2>
    <p>Lo sentimos, el enlace que intentas abrir no existe en esta aplicación.</p>
    <router-link to="/" class="back-home">Volver a la Página Principal</router-link>
  </div>
</template>

<style scoped>
.error-page { text-align: center; margin-top: 100px; }
h1 { font-size: 72px; color: #e74c3c; margin: 0; }
h2 { color: #2c3e50; }
p { color: #7f8c8d; margin-bottom: 25px; }
.back-home { background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold; }
</style>