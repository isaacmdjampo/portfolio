<script setup>
import { projects } from '../data/projects'
</script>

<template>
  <section id="projets" class="section-shell projects-section tinted-section">
    <div class="section-heading reveal"><span class="section-number">04</span><div><p class="eyebrow">Sélection</p><h2>Des projets qui répondent à <em>un besoin réel.</em></h2></div><a class="text-link heading-link" href="https://github.com/isaacmdjampo" target="_blank" rel="noopener noreferrer">Voir GitHub <span>↗</span></a></div>
    <article v-for="project in projects" :key="project.number" class="project-row reveal"><div class="project-image"><img :src="project.image" :alt="`Aperçu du projet ${project.title}`" /><span>{{ project.category }}</span></div><div class="project-info"><div class="project-number">{{ project.number }}</div><h3>{{ project.title }}</h3><p>{{ project.description }}</p><small>Rôle : {{ project.role }}</small><div class="tag-list"><span v-for="tech in project.technologies" :key="tech">{{ tech }}</span></div><div class="project-links"><a v-if="project.demo" :href="project.demo" target="_blank" rel="noopener noreferrer">Voir la démo ↗</a><a v-if="project.code" :href="project.code" target="_blank" rel="noopener noreferrer">Code source ↗</a></div></div></article>
  </section>
</template>
