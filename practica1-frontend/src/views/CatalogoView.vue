<script setup>
import { ref, computed, onMounted } from 'vue'
import { useCarritoStore } from '../stores/carrito'

const productos = ref([])
const busqueda = ref('')
const loading = ref(true) // Spinner de carga
const carrito = useCarritoStore()

const productosFiltrados = computed(() => {
  return productos.value.filter(p =>
    p.nombre.toLowerCase().includes(busqueda.value.toLowerCase())
  )
})

onMounted(async () => {
  try {
    const res = await fetch('http://localhost:8000/api/productos')
    const json = await res.json()
    productos.value = json.data ? json.data : json // Extrae .data del Resource de Laravel
  } catch (err) {
    console.error('Error al obtener el catálogo:', err)
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="catalogo-container">
    <h2>Catálogo General con Multimedia</h2>
    
    <input type="text" v-model="busqueda" placeholder="🔍 Buscar componente en tiempo real..." class="filter-input" />

    <div v-if="loading" class="spinner">Cargando catálogo centralizado...</div>

    <div v-else-if="productosFiltrados.length > 0" class="cards-layout">
      <div v-for="prod in productosFiltrados" :key="prod.id" class="item-card">
        
        <img 
          :src="prod.imagen ? 'http://localhost:8000/storage/' + prod.imagen : 'https://placehold.co/300x200?text=Sin+Imagen'" 
          :alt="prod.nombre" 
          class="producto-imagen" 
          @error="e => e.target.src = 'https://placehold.co/300x200?text=Error+Multimedia'"
        />

        <div class="info-box">
          <h3>{{ prod.nombre }}</h3>
          <p class="description">{{ prod.descripcion }}</p>
          <p class="price">${{ prod.precio }}</p>
          
          <div class="card-buttons">
            <router-link :to="'/catalogo/' + prod.id" class="btn-inspect">Detalles</router-link>
            <button @click="carrito.agregar(prod)" class="btn-add-cart">
              {{ carrito.cantidadDeProducto(prod.id) > 0 ? `En carrito (${carrito.cantidadDeProducto(prod.id)})` : 'Añadir 🛒' }}
            </button>
          </div>
        </div>
      </div>
    </div>
    <p v-else class="no-results">No se localizaron coincidencias.</p>
  </div>
</template>

<style scoped>
.catalogo-container { max-width: 1000px; margin: 30px auto; padding: 0 20px; font-family: sans-serif; }
.filter-input { width: 100%; padding: 12px; margin-bottom: 25px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; box-sizing: border-box; }
.spinner { text-align: center; font-size: 18px; font-weight: bold; color: #3498db; margin: 40px 0; }
.cards-layout { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
.item-card { background: white; border-radius: 6px; border: 1px solid #ddd; overflow: hidden; display: flex; flex-direction: column; }
.producto-imagen { width: 100%; height: 180px; object-fit: cover; background: #eaeaea; border-bottom: 1px solid #eee; }
.info-box { padding: 15px; display: flex; flex-direction: column; flex-grow: 1; }
.description { color: #555; font-size: 14px; flex-grow: 1; margin-bottom: 10px; }
.price { font-weight: bold; color: #2ecc71; font-size: 20px; margin: 10px 0; }
.card-buttons { display: flex; gap: 10px; margin-top: auto; }
.btn-inspect { background: #34495e; color: white; text-align: center; padding: 8px; text-decoration: none; border-radius: 4px; font-weight: bold; flex: 1; }
.btn-add-cart { background: #2ecc71; color: white; border: none; padding: 8px; border-radius: 4px; font-weight: bold; cursor: pointer; flex: 1; }
</style>