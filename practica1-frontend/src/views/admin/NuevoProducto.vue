<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const form = reactive({
  nombre: '',
  descripcion: '',
  precio: 0,
  stock: 0
})

const imagen = ref(null)
const preview = ref(null)
const loading = ref(false)
const msgError = ref('')

const onImageChange = (e) => {
  const file = e.target.files[0]
  if (!file) return
  imagen.value = file
  preview.value = URL.createObjectURL(file) // Muestra la vista previa local
}

const guardarProducto = async () => {
  if (!form.nombre || !form.descripcion || form.precio <= 0 || form.stock < 0) {
    msgError.value = 'Por favor, rellene todos los campos con valores válidos.'
    setTimeout(() => msgError.value = '', 4000)
    return
  }

  loading.value = true
  
  const fd = new FormData() // Envoltura obligatoria para enviar el binario de la imagen
  fd.append('nombre', form.nombre)
  fd.append('descripcion', form.descripcion)
  fd.append('precio', form.precio)
  fd.append('stock', form.stock)
  if (imagen.value) {
    fd.append('imagen', imagen.value)
  }

  try {
    const res = await fetch('http://localhost:8000/api/productos', {
      method: 'POST',
      body: fd
    })

    if (res.ok) {
      router.push('/admin/productos')
    } else {
      msgError.value = 'Error al procesar la inserción en el servidor.'
      setTimeout(() => msgError.value = '', 4000)
    }
  } catch (err) {
    msgError.value = 'Sin comunicación con la API.'
    setTimeout(() => msgError.value = '', 4000)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="form-container">
    <h2>Añadir Nuevo Componente (Proyecto Integrador)</h2>
    
    <div v-if="msgError" class="alert-error">{{ msgError }}</div>

    <form @submit.prevent="guardarProducto" class="nuevo-form">
      <input type="text" v-model="form.nombre" placeholder="Nombre de Hardware" />
      <textarea v-model="form.descripcion" placeholder="Especificaciones detalladas..." rows="3"></textarea>
      <input type="number" v-model.number="form.precio" placeholder="Precio ($)" step="0.01" />
      <input type="number" v-model.number="form.stock" placeholder="Unidades Disponibles" />

      <div v-if="preview" class="preview-box">
        <img :src="preview" alt="Vista previa" />
      </div>

      <input type="file" accept="image/*" @change="onImageChange" class="file-input" />

      <button type="submit" :disabled="loading">
        {{ loading ? 'Subiendo archivos multimedia...' : 'Guardar e Integrar Producto' }}
      </button>
    </form>
  </div>
</template>

<style scoped>
.form-container { max-width: 550px; background: white; padding: 25px; border-radius: 8px; border: 1px solid #ddd; margin: 0 auto; }
.nuevo-form { display: flex; flex-direction: column; gap: 15px; margin-top: 15px; }
.nuevo-form input, .nuevo-form textarea { padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; width: 100%; box-sizing: border-box; }
.preview-box { text-align: center; margin: 10px 0; }
.preview-box img { max-width: 100%; max-height: 150px; border-radius: 4px; border: 1px solid #eee; }
.file-input { background: #f8f9fa; border: 1px dashed #ccc !important; padding: 12px !important; cursor: pointer; }
button { padding: 12px; background: #3498db; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
button:disabled { background: #bdc3c7; cursor: not-allowed; }
.alert-error { padding: 10px; background: #fde8e8; color: #c53030; border-radius: 4px; font-weight: bold; margin-bottom: 10px; text-align: center; }
</style>