<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const handleLogout = () => {
  localStorage.removeItem('token')
  router.push('/')
}
</script>

<template>
  <div class="admin-container">
    <aside class="sidebar">
      <h3>Panel Admin</h3>
      <p>Bienvenido, <strong>Administrador</strong></p>
      
      <nav class="sidebar-nav">
        <router-link to="/admin" class="nav-link">Dashboard</router-link>
        <router-link to="/admin/productos" class="nav-link">Gestionar Inventario</router-link>
        <router-link to="/admin/nuevo" class="nav-link">Añadir Producto</router-link>
        <router-link to="/catalogo" class="nav-link">Ir a la Tienda</router-link>
      </nav>

      <button @click="handleLogout" class="btn-logout">Cerrar Sesión</button>
    </aside>

    <main class="admin-content">
      <router-view />
    </main>
  </div>
</template>

<style scoped>
.admin-container { display: flex; min-height: 100vh; }
.sidebar { width: 240px; background: #2c3e50; color: white; padding: 20px; display: flex; flex-direction: column; }
.sidebar h3 { margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #34495e; }
.sidebar-nav { display: flex; flex-direction: column; gap: 5px; margin-top: 15px; }
.nav-link { color: #ecf0f1; display: block; padding: 10px; text-decoration: none; border-radius: 4px; }
.nav-link:hover, .router-link-exact-active { background: #34495e; color: #2ecc71; }
.btn-logout { margin-top: auto; background: #e74c3c; color: white; border: none; padding: 10px; border-radius: 4px; cursor: pointer; font-weight: bold; }
.admin-content { flex: 1; padding: 30px; background: #f8f9fa; }
</style>