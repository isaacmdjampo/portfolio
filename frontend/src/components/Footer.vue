<script setup>
import { profile } from '../data/profile'
</script>

<template>
  <footer class="site-footer"><div><a class="brand" href="#accueil"><span>{{ profile.initials }}</span></a><p>{{ profile.name }} · {{ profile.role }}</p></div><p>Conçu et développé à Abidjan · © 2026</p><a class="back-top" href="#accueil">Retour en haut ↑</a></footer>
</template>
