import { createRouter, createWebHistory } from '@ionic/vue-router'
import { RouteRecordRaw } from 'vue-router'
import LoginPage from '../views/LoginPage.vue'
import CustomerHome from '../views/CustomerHome.vue'
import AdminPage from '../views/AdminPage.vue'
import CashierPage from '../views/CashierPage.vue'

const routes: Array<RouteRecordRaw> = [
  {
    path: '/',
    redirect: '/login'
  },
  {
    path: '/login',
    name: 'Login',
    component: LoginPage
  },
  {
    path: '/customer/home',
    name: 'CustomerHome',
    component: CustomerHome
  },
  {
    path: '/admin',
    name: 'Admin',
    component: AdminPage
  },
  {
    path: '/cashier',
    name: 'Cashier',
    component: CashierPage
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

export default router
