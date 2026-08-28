import { createRouter, createWebHistory } from 'vue-router'
import HomePage from './views/HomePage.vue'
import ProjectDetail from './views/ProjectDetail.vue'

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', component: HomePage },
    { path: '/projets/:slug', component: ProjectDetail }
  ],
  scrollBehavior: (to) => to.hash
    ? { el: to.hash, behavior: 'smooth' }
    : { top: 0 }
})
