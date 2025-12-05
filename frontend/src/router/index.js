import { createRouter, createWebHistory } from 'vue-router'
import Dashboard from '@/components/Dashboard.vue'
import Login from '@/components/Login.vue'
import { useAuthStore } from '@/stores/auth'



const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: Login,
    },
    {
      path: '/',
      name: 'dashboard',
      component: Dashboard,
      meta: { requiresAuth: true }
    }
  ]

})

router.beforeEach(async (to, from, next)=>{
  const authStore = useAuthStore();

  if(to.meta.requiresAuth){
    const isAuth = await authStore.checkAuth();
    if (!isAuth) {
      next('/login');
    }
    else{
      next();
    }
  }
  else{
    if (to.name === 'login' && authStore.token) {
      next('/');
    }
    else{
      next();
    }
  }

});

export default router
