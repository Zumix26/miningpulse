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
      meta: {
        title: 'Панель управления',
      },
    },
    // Devices routes (unified Gateways and Traps)
    {
      path: '/devices',
      name: 'Devices',
      component: () => import('../views/Devices/DevicesList.vue'),
      meta: {
        title: 'Устройства',
      },
    },
    // Gateway detail route
    {
      path: '/gateways/:id',
      name: 'GatewayDetail',
      component: () => import('../views/Gateways/GatewayDetail.vue'),
      meta: {
        title: 'Детали шлюза',
      },
    },
    // Trap detail route
    {
      path: '/traps/:id',
      name: 'TrapDetail',
      component: () => import('../views/Traps/TrapDetail.vue'),
      meta: {
        title: 'Детали ловушки',
      },
    },
    // Legacy redirects for backward compatibility
    {
      path: '/gateways',
      redirect: '/devices',
    },
    {
      path: '/traps',
      redirect: '/devices',
    },
    // Customers routes
    {
      path: '/customers',
      name: 'Customers',
      component: () => import('../views/Customers/CustomersList.vue'),
      meta: {
        title: 'Клиенты',
      },
    },
    {
      path: '/customers/:id',
      name: 'CustomerDetail',
      component: () => import('../views/Customers/CustomerDetail.vue'),
      meta: {
        title: 'Детали клиента',
      },
    },
    // Facilities routes
    {
      path: '/facilities',
      name: 'Facilities',
      component: () => import('../views/Facilities/FacilitiesList.vue'),
      meta: {
        title: 'Объекты',
      },
    },
    {
      path: '/facilities/:id',
      name: 'FacilityDetail',
      component: () => import('../views/Facilities/FacilityDetail.vue'),
      meta: {
        title: 'Детали объекта',
      },
    },
    // Events routes
    {
      path: '/events',
      name: 'Events',
      component: () => import('../views/Events/EventsList.vue'),
      meta: {
        title: 'События отлова',
      },
    },
    // Profile route
    {
      path: '/profile',
      name: 'Profile',
      component: () => import('../views/Others/UserProfile.vue'),
      meta: {
        title: 'Профиль',
      },
    },
    // Error pages
    {
      path: '/:pathMatch(.*)*',
      name: 'NotFound',
      component: () => import('../views/Errors/FourZeroFour.vue'),
      meta: {
        title: 'Страница не найдена',
      },
    },
  ],
})

export default router

router.beforeEach((to, from, next) => {
  document.title = `${to.meta.title} | Pest Control Pro`
  next()
})
