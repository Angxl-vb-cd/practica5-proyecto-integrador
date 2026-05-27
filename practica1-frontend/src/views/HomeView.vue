<script setup>
import { ref, onMounted } from 'vue'

const productosDestacados = ref([])
const errorCarga = ref(false)
const loading = ref(true)

onMounted(async () => {
  try {
    const res = await fetch('http://localhost:8000/api/productos')
    const json = await res.json()
    
    // Extrae la propiedad .data si viene de un API Resource, si no usa el json directo
    const lista = json.data ? json.data : json
    productosDestacados.value = Array.isArray(lista) ? lista.slice(0, 3) : []
  } catch (err) {
    errorCarga.value = true
    console.error('Error en HomeView:', err)
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="home-container">
    <div class="hero-section">
      <h1>Bienvenido a Nuestra Tienda</h1>
      <p>Explora componentes informáticos con navegación instantánea Single Page Application.</p>
      <router-link to="/catalogo" class="btn-hero">Ir al Catálogo Completo</router-link>
    </div>

    <div class="destacados-section">
      <h2>Productos Recién Agregados</h2>
      
      <div v-if="loading" class="loading-msg">Buscando productos en el servidor...</div>
      
      <div v-else-if="errorCarga" class="error-msg">
        No se pudieron cargar los productos destacados.
      </div>

      <div v-else-if="productosDestacados.length > 0" class="destacados-grid">
        <div v-for="prod in productosDestacados" :key="prod.id" class="mini-card">
          <img :src="prod.imagen_url || 'https://placehold.co/300x200?text=Sin+Imagen'" alt="Preview" />
          <h3>{{ prod.nombre }}</h3>
          <p class="price">${{ prod.precio }}</p>
        </div>
      </div>
      
      <p v-else class="no-data">No hay productos disponibles por el momento.</p>
    </div>
  </div>
</template>

<style scoped>
.home-container { max-width: 1000px; margin: 0 auto; padding: 20px; font-family: sans-serif; }
.hero-section { background: linear-gradient(135deg, #1abc9c, #2c3e50); color: white; padding: 40px; text-align: center; border-radius: 8px; margin-bottom: 30px; }
.btn-hero { display: inline-block; background: #e67e22; color: white; padding: 12px 24px; text-decoration: none; font-weight: bold; border-radius: 4px; margin-top: 15px; }
.destacados-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
.mini-card { background: white; border: 1px solid #ddd; padding: 15px; border-radius: 6px; text-align: center; }
.mini-card img { width: 100%; height: 140px; object-fit: cover; border-radius: 4px; }
.price { color: #2ecc71; font-weight: bold; font-size: 18px; }
.error-msg { color: #721c24; background: #f8d7da; padding: 15px; border-radius: 4px; font-weight: bold; text-align: center; }
.loading-msg { text-align: center; color: #7f8c8d; font-style: italic; }
</style>