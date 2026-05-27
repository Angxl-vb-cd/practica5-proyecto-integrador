import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { 
      path: '/', 
      name: 'home', 
      component: () => import('../views/HomeView.vue') 
    },
    { 
      path: '/catalogo', 
      name: 'catalogo', 
      component: () => import('../views/CatalogoView.vue') 
    },
    { 
      path: '/catalogo/:id', 
      name: 'producto-detalle', 
      component: () => import('../views/ProductoDetalle.vue'), 
      props: true 
    },
    { 
      path: '/carrito', 
      name: 'carrito', 
      component: () => import('../views/CartView.vue') 
    },
    { 
      path: '/login', 
      name: 'login', 
      component: () => import('../views/LoginView.vue') 
    },
    {
      path: '/admin',
      component: () => import('../layouts/AdminLayout.vue'),
      meta: { requiresAuth: true }, // Requiere autenticación base [cite: 114]
      children: [
        { 
          path: '', 
          name: 'admin-dashboard', 
          component: () => import('../views/admin/Dashboard.vue') 
        },
        { 
          path: 'productos', 
          name: 'admin-productos', 
          component: () => import('../views/admin/Productos.vue') 
        },
        { 
          path: '/admin/nuevo', 
          name: 'nuevo-producto', 
          component: () => import('../views/admin/NuevoProducto.vue') 
        }
      ]
    },
    { 
      path: '/:pathMatch(.*)*', 
      name: 'not-found', 
      component: () => import('../views/NotFound.vue') 
    }
  ]
})

// Guard global de navegación para la protección estricta por Token y Rol Admin
router.beforeEach((to) => {
  const isAuthenticated = !!localStorage.getItem('token')
  const userRole = localStorage.getItem('role') // Recuperamos el rol guardado en la sesión

  // 1. Proteger cualquier ruta que requiera autenticación general
  if (to.meta.requiresAuth && !isAuthenticated) {
    return { path: '/login', query: { redirect: to.fullPath } } // Redirección inteligente [cite: 95]
  }

  // 2. Restricción específica de seguridad: El área /admin solo permite acceso a rol 'admin'
  if (to.path.startsWith('/admin') && userRole !== 'admin') {
    return { path: '/login', query: { redirect: to.fullPath } }
  }
})

export default router