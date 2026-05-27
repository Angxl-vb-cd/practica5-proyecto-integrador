import { defineStore } from 'pinia'

export const useCarritoStore = defineStore('carrito', {
  state: () => ({
    items: JSON.parse(localStorage.getItem('carrito') || '[]')
  }),

  getters: {
    totalItems: (state) => state.items.reduce((s, i) => s + i.cantidad, 0),
    totalPrecio: (state) => state.items.reduce((s, i) => s + i.precio * i.cantidad, 0),
    cantidadDeProducto: (state) => (id) => state.items.find(i => i.id === id)?.cantidad || 0
  },

  actions: {
    agregar(producto) {
      const existe = this.items.find(i => i.id === producto.id)
      if (existe) {
        existe.cantidad++
      } else {
        this.items.push({ ...producto, cantidad: 1 })
      }
      this.guardarInmediato()
    },
    quitar(id) {
      this.items = this.items.filter(i => i.id !== id)
      this.guardarInmediato()
    },
    cambiarCantidad(id, cantidad) {
      const producto = this.items.find(i => i.id === id)
      if (producto) {
        producto.cantidad = cantidad
        if (producto.cantidad <= 0) {
          this.quitar(id)
        }
      }
      this.guardarInmediato()
    },
    vaciar() {
      this.items = []
      this.guardarInmediato()
    },
    guardarInmediato() {
      localStorage.setItem('carrito', JSON.stringify(this.items))
    }
  }
})