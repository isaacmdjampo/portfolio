<script setup>
import { ref } from 'vue'
import { profile } from '../data/profile'

const menuOpen = ref(false)
const lightMode = ref(false)
const navItems = [
  { label: 'Accueil', href: '#accueil' },
  { label: 'À propos', href: '#a-propos' },
  { label: 'Compétences', href: '#competences' },
  { label: 'Expérience', href: '#experience' },
  { label: 'Projets', href: '#projets' },
  { label: 'Contact', href: '#contact' }
]

const closeMenu = () => { menuOpen.value = false }
const toggleTheme = () => {
  lightMode.value = !lightMode.value
  document.documentElement.classList.toggle('light-mode', lightMode.value)
}
</script>

<template>
  <header class="site-header" :class="{ 'menu-is-open': menuOpen }">
    <a class="brand" href="#accueil" aria-label="Retour à l'accueil" @click="closeMenu">
      <span>{{ profile.initials }}</span>
    </a>
    <button class="menu-toggle" type="button" :aria-expanded="menuOpen" aria-label="Ouvrir le menu" @click="menuOpen = !menuOpen">
      <span></span><span></span>
    </button>
    <nav class="main-nav" :class="{ open: menuOpen }" aria-label="Navigation principale">
      <a v-for="item in navItems" :key="item.href" :href="item.href" @click="closeMenu">{{ item.label }}</a>
      <button class="theme-toggle" type="button" :aria-label="lightMode ? 'Activer le mode sombre' : 'Activer le mode clair'" @click="toggleTheme">{{ lightMode ? 'Noir' : 'Clair' }} <span>{{ lightMode ? '◐' : '◑' }}</span></button>
      <a class="nav-cv" href="/CV/CV_Isaac_Schamir_Mdjampo.pdf" download>CV <span>↗</span></a>
    </nav>
  </header>
</template>
