import { createRouter, createWebHistory } from 'vue-router'
import Login from '@/views/login/Login.vue'
import Users from '@/views/usuarios/Users.vue'
import UserProducts from '@/views/produtos/UserProducts.vue'

const routes = [
  { path: '/', component: Login },
  { path: '/users', component: Users },
{ path: '/products', component: UserProducts }, // 👈 NOVO
{
  path: '/users/:id/products',
  component: UserProducts
}
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// proteção
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')

  if (to.path !== '/' && !token) {
    return next('/')
  }

  next()
})

export default router