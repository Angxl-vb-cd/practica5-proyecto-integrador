<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useCarritoStore } from './stores/carrito'

const route = useRoute()
const carrito = useCarritoStore()

const esAdminView = computed(() => {
  return route && route.path ? route.path.startsWith('/admin') : false
})
</script>

<template>
  <div id="app-wrapper">
    <nav class="main-nav" v-if="!esAdminView">
      <router-link to="/">Inicio</router-link> | 
      <router-link to="/catalogo">Catálogo</router-link> | 
      <router-link to="/login">Admin Panel</router-link> |
      
      <router-link to="/carrito" class="cart-link">
        🛒 <span v-if="carrito.totalItems > 0" class="badge">{{ carrito.totalItems }}</span>
      </router-link>
    </nav>

    <router-view />
  </div>
</template>

<style>
body { margin: 0; font-family: Arial, sans-serif; background-color: #f4f6f7; }
.main-nav { background: #34495e; padding: 15px; text-align: center; font-size: 16px; }
.main-nav a { color: white; text-decoration: none; font-weight: bold; margin: 0 10px; }
.main-nav a.router-link-exact-active { color: #2ecc71; }
.cart-link { position: relative; display: inline-block; margin-left: 15px; font-size: 18px; text-decoration: none; }
.badge { background: #e74c3c; color: white; border-radius: 50%; padding: 2px 7px; font-size: 12px; position: absolute; top: -10px; right: -12px; font-weight: bold; }
</style>