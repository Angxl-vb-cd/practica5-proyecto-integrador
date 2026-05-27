<script setup>
import { useCarritoStore } from '../stores/carrito'

const carrito = useCarritoStore()

const cambiar = (id, actual, operacion) => {
  const nuevaCantidad = operacion === '+' ? actual + 1 : actual - 1
  carrito.cambiarCantidad(id, nuevaCantidad)
}

const vaciarConConfirmacion = () => {
  if (confirm('¿Deseas eliminar todos los elementos del carrito?')) {
    carrito.vaciar()
  }
}

const checkout = () => {
  alert('¡Compra simulada exitosamente! Tu pedido ha sido procesado.')
  carrito.vaciar()
}
</script>

<template>
  <div class="cart-container">
    <h2>Tu Carrito de Compras</h2>
    
    <div v-if="carrito.items.length > 0">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Precio Unitario</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in carrito.items" :key="item.id">
            <td><strong>{{ item.nombre }}</strong></td>
            <td>${{ item.precio }}</td>
            <td>
              <div class="quantity-controls">
                <button @click="cambiar(item.id, item.cantidad, '-')">-</button>
                <span class="qty">{{ item.cantidad }}</span>
                <button @click="cambiar(item.id, item.cantidad, '+')">+</button>
              </div>
            </td>
            <td><strong>${{ (item.precio * item.cantidad).toFixed(2) }}</strong></td>
            <td>
              <button @click="carrito.quitar(item.id)" class="btn-delete-item">×</button>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="cart-summary">
        <h3>Total General: <span class="total-amount">${{ carrito.totalPrecio.toFixed(2) }}</span></h3>
        <div class="summary-buttons">
          <button @click="vaciarConConfirmacion" class="btn-clear">Vaciar Carrito 🗑️</button>
          <button @click="checkout" class="btn-checkout">Finalizar Compra ✔️</button>
        </div>
      </div>
    </div>
    
    <div v-else class="empty-cart-msg">
      <p>El carrito está vacío. ¡Ve al catálogo para añadir tus componentes informáticos!</p>
      <router-link to="/catalogo" class="btn-back-shop">Regresar al Catálogo</router-link>
    </div>
  </div>
</template>

<style scoped>
.cart-container { max-width: 900px; margin: 30px auto; padding: 0 20px; font-family: sans-serif; }
.cart-table { width: 100%; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden; border: 1px solid #ddd; }
.cart-table th, .cart-table td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
.cart-table th { background: #f4f6f7; color: #333; }
.quantity-controls { display: flex; align-items: center; gap: 8px; }
.quantity-controls button { padding: 4px 10px; background: #e2e8f0; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
.qty { font-weight: bold; width: 20px; text-align: center; }
.btn-delete-item { background: #e74c3c; color: white; border: none; padding: 2px 8px; border-radius: 4px; font-weight: bold; cursor: pointer; }
.cart-summary { background: white; padding: 20px; border-radius: 6px; border: 1px solid #ddd; margin-top: 20px; text-align: right; }
.total-amount { color: #2ecc71; font-size: 24px; }
.summary-buttons { display: flex; justify-content: flex-end; gap: 15px; margin-top: 15px; }
.btn-clear { background: #95a5a6; color: white; border: none; padding: 10px 18px; border-radius: 4px; cursor: pointer; font-weight: bold; }
.btn-checkout { background: #2ecc71; color: white; border: none; padding: 10px 22px; border-radius: 4px; cursor: pointer; font-weight: bold; }
.empty-cart-msg { text-align: center; margin-top: 50px; color: #7f8c8d; }
.btn-back-shop { display: inline-block; background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 15px; }
</style>