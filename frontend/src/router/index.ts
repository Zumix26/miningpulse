import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  scrollBehavior(to, from, savedPosition) {
    return savedPosition || { left: 0, top: 0 }
  },
  routes: [
    {
      path: '/',
      name: 'Dashboard',
      component: () => import('../views/Dashboard.vue'),
      meta: { title: 'Панель управления' },
    },
    {
      path: '/devices',
      name: 'Devices',
      component: () => import('../views/Devices/DevicesList.vue'),
      meta: { title: 'Устройства' },
    },
    {
      path: '/customers',
      name: 'Customers',
      component: () => import('../views/Customers/CustomersList.vue'),
      meta: { title: 'Клиенты' },
    },
    {
      path: '/customers/:id',
      name: 'CustomerDetail',
      component: () => import('../views/Customers/CustomerDetail.vue'),
      meta: { title: 'Детали клиента' },
    },
    {
      path: '/buildings',
      name: 'Buildings',
      component: () => import('../views/Buildings/BuildingsList.vue'),
      meta: { title: 'Здания' },
    },
    {
      path: '/buildings/:id',
      name: 'BuildingDetail',
      component: () => import('../views/Buildings/BuildingDetail.vue'),
      meta: { title: 'Здание' },
    },
    {
      path: '/events',
      name: 'Events',
      component: () => import('../views/Events/EventsList.vue'),
      meta: { title: 'События отлова' },
    },
    {
      path: '/profile',
      name: 'Profile',
      component: () => import('../views/Others/UserProfile.vue'),
      meta: { title: 'Профиль' },
    },
    {
      path: '/:pathMatch(.*)*',
      name: 'NotFound',
      component: () => import('../views/Errors/FourZeroFour.vue'),
      meta: { title: 'Страница не найдена' },
    },
  ],
})

router.beforeEach((to, from, next) => {
  document.title = `${to.meta.title} | Pest Control Pro`
  next()
})

export default router