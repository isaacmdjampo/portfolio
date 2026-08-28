<script setup>
import { computed } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import Header from '../components/Header.vue'
import Footer from '../components/Footer.vue'
import { projects } from '../data/projects'

const route = useRoute()
const project = computed(() => projects.find((item) => item.slug === route.params.slug))
</script>

<template>
  <div v-if="project" class="portfolio-app project-detail-page">
    <Header />
    <main class="project-detail">
      <section class="section-shell detail-hero">
        <RouterLink class="back-link" :to="{ path: '/', hash: '#projets' }">← Retour aux projets</RouterLink>
        <p class="eyebrow">Projet {{ project.number }} · {{ project.category }}</p>
        <h1>{{ project.title }}</h1>
        <p class="detail-intro">{{ project.description }}</p>
        <div class="detail-meta"><span>Rôle</span><strong>{{ project.role }}</strong></div>
        <div class="detail-tags tag-list"><span v-for="technology in project.technologies" :key="technology">{{ technology }}</span></div>
      </section>
      <section class="section-shell gallery-section" aria-label="Captures du projet">
        <div class="section-heading"><span class="section-number">01</span><div><p class="eyebrow">Présentation</p><h2>Le projet en <em>images.</em></h2></div></div>
        <div class="project-gallery">
          <figure v-for="(capture, index) in project.gallery" :key="capture.image" class="gallery-item">
            <img :src="capture.image" :alt="`${project.title}, capture ${index + 1}`" />
            <figcaption><span>0{{ index + 1 }}</span>{{ capture.label }}</figcaption>
          </figure>
        </div>
      </section>
      <section class="section-shell detail-close">
        <a v-if="project.demo" class="button button-primary" :href="project.demo" target="_blank" rel="noopener noreferrer">Voir le projet ↗</a>
        <a v-if="project.code" class="button button-primary" :href="project.code" target="_blank" rel="noopener noreferrer">Voir le code ↗</a>
        <RouterLink class="button button-ghost" :to="{ path: '/', hash: '#projets' }">Tous les projets</RouterLink>
      </section>
    </main>
    <Footer />
  </div>
  <div v-else class="portfolio-app"><Header /><main class="section-shell"><h1>Projet introuvable</h1><RouterLink class="text-link" to="/">Retour à l’accueil</RouterLink></main></div>
</template>
