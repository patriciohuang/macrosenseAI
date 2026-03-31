import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

import LoginView    from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import AnalyzeView  from '../views/AnalyzeView.vue'
import HistoryView  from '../views/HistoryView.vue'
import DailyView    from '../views/DailyView.vue'
import GoalsView    from '../views/GoalsView.vue'

const routes = [
  { path: '/',          redirect: '/analyze' },
  { path: '/login',     component: LoginView,    meta: { guest: true } },
  { path: '/register',  component: RegisterView, meta: { guest: true } },
  { path: '/analyze',   component: AnalyzeView,  meta: { auth: true } },
  { path: '/history',   component: HistoryView,  meta: { auth: true } },
  { path: '/daily',     component: DailyView,    meta: { auth: true } },
  { path: '/goals',     component: GoalsView,    meta: { auth: true } },
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Navigation guard
router.beforeEach((to) => {
  const auth = useAuthStore()
  if (to.meta.auth && !auth.token) return '/login'
  if (to.meta.guest && auth.token) return '/analyze'
})

export default router