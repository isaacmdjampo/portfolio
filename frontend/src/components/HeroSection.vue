<script setup>
import { profile } from '../data/profile'
</script>

<template>
  <section id="accueil" class="hero section-shell">
    <div class="hero-copy reveal">
      <p class="eyebrow"><span class="status-dot"></span>{{ profile.availability }}</p>
      <p class="kicker">{{ profile.eyebrow }}</p>
      <h1>Je transforme des idées en <em>interfaces utiles.</em></h1>
      <p class="hero-role">{{ profile.role }}</p>
      <p class="hero-summary">{{ profile.summary }}</p>
      <div class="hero-actions">
        <a class="button button-primary" href="#projets">Voir mes projets <span>↗</span></a>
        <a class="button button-ghost" href="#contact">Me contacter <span>→</span></a>
      </div>
      <div class="hero-meta"><span>⌖ {{ profile.location }}</span><span>⌁ Master 1 Big Data</span></div>
    </div>
    <div class="hero-portrait reveal reveal-delay">
      <div class="portrait-frame"><img src="../assets/Schamir_CV.png" :alt="profile.name" /></div>
      <div class="portrait-label label-vue"><strong>Vue.js · React</strong><span>Frontend</span></div>
      <div class="portrait-label label-data"><strong>Big Data</strong><span>En formation</span></div>
      <div class="portrait-index">01 <span>/</span> 06</div>
    </div>
    <div class="hero-stats reveal">
      <div v-for="stat in profile.stats" :key="stat.label" class="stat"><strong>{{ stat.value }}</strong><span>{{ stat.label }}</span></div>
    </div>
    <a class="scroll-cue" href="#a-propos"><span></span>Défiler pour découvrir</a>
  </section>
</template>
