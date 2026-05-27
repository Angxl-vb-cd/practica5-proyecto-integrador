<script setup>
import { ref, onMounted } from 'vue'

const productos = ref([])
const nombre = ref('')
const descripcion = ref('')
const precio = ref(0)
const stock = ref(0)

const apiURL = 'http://localhost:8000/api/productos'

const cargarTabla = async () => {
  const res = await fetch(apiURL)
  productos.value = await res.json()
}

const agregarItem = async () => {
  await fetch(apiURL, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ nombre: nombre.value, descripcion: descripcion.value, precio: precio.value, stock: stock.value })
  })
  nombre.value = ''
  descripcion.value = ''
  precio.value = 0
  stock.value = 0
  cargarTabla()
}

onMounted(() => cargarTabla())
</script>

<template>
  <div class="admin-crud-panel">
    <h2>Control de Inventario</h2>
    <div class="panel-layout">
      <form @submit.prevent="agregarItem" class="crud-form">
        <input type="text" v-model="nombre" placeholder="Nombre" required />
        <input type="text" v-model="descripcion" placeholder="Descripción" required />
        <input type="number" v-model="precio" placeholder="Precio" step="0.01" required />
        <input type="number" v-model="stock" placeholder="Stock" required />
        <button type="submit">Añadir Existencia</button>
      </form>
      
      <table class="crud-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in productos" :key="p.id">
            <td>{{ p.id }}</td>
            <td>{{ p.nombre }}</td>
            <td>${{ p.precio }}</td>
            <td>{{ p.stock }} u</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<style scoped>
.panel-layout { display: flex; gap: 20px; margin-top: 20px; }
.crud-form { width: 30%; display: flex; flex-direction: column; gap: 10px; background: white; padding: 15px; border-radius: 6px; border: 1px solid #ddd; height: fit-content; }
.crud-form input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
.crud-form button { padding: 10px; background: #2ecc71; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
.crud-table { width: 70%; border-collapse: collapse; background: white; }
.crud-table th, .crud-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
.crud-table th { background: #f4f6f7; }
</style>