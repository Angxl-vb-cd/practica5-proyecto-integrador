<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const props = defineProps({
  id: String
})

const router = useRouter()
const producto = ref(null)
const cargando = ref(true)

onMounted(async () => {
  try {
    const res = await fetch(`http://localhost:8000/api/productos/${props.id}`)
    if (!res.ok) throw new Error()
    const data = await res.json()
    producto.value = data
  } catch (err) {
    console.error('Error cargando el producto:', err)
  } finally {
    cargando.value = false
  }
})
</script>

<template>
  <div class="specs-container">
    <button @click="router.back()" class="btn-return">← Volver al catálogo</button>

    <div v-if="cargando" class="loading">Consultando especificaciones con el servidor...</div>
    
    <div v-else-if="producto" class="specs-card">
      <h1>{{ producto.nombre }}</h1>
      <p class="extended-desc">{{ producto.descripcion }}</p>
      <hr />
      <div class="specs-meta">
        <p><strong>Costo Unitario:</strong> ${{ producto.precio }}</p>
        <p><strong>Unidades en Almacén:</strong> {{ producto.stock }} piezas</p>
      </div>
    </div>

    <div v-else class="error-specs">
      <h3>Error 404</h3>
      <p>El identificador de componente solicitado no existe en la base de datos actual.</p>
    </div>
  </div>
</template>

<style scoped>
.specs-container { max-width: 700px; margin: 40px auto; padding: 0 20px; font-family: sans-serif; }
.btn-return { background: #95a5a6; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-weight: bold; margin-bottom: 20px; }
.specs-card { background: white; padding: 30px; border-radius: 8px; border: 1px solid #ddd; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
.extended-desc { font-size: 16px; color: #34495e; line-height: 1.6; }
.specs-meta p { margin: 8px 0; font-size: 15px; }
.error-specs { background: #fde8e8; border: 1px solid #f7b7b7; color: #c53030; padding: 20px; border-radius: 6px; text-align: center; }
</style>