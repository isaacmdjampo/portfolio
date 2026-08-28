<script setup>
import { computed, ref } from 'vue'
import { projects } from '../data/projects'

const filters = ['Tous les projets', 'Frontend', 'Frontend & Backend', 'Machine-Learning & Big Data']
const activeFilter = ref(filters[0])
const filteredProjects = computed(() => activeFilter.value === filters[0]
  ? projects
  : projects.filter((project) => project.category === activeFilter.value))
</script>

<template>
  <section id="projets" class="section-shell projects-section tinted-section">
    <div class="section-heading reveal"><span class="section-number">04</span><div><p class="eyebrow">Sélection</p><h2>Des projets qui répondent à <em>un besoin réel.</em></h2></div><a class="text-link heading-link" href="https://github.com/isaacmdjampo" target="_blank" rel="noopener noreferrer">Voir GitHub <span>↗</span></a></div>
    <div class="project-filters reveal" role="group" aria-label="Filtrer les projets">
      <button v-for="filter in filters" :key="filter" type="button" :class="{ active: activeFilter === filter }" :aria-pressed="activeFilter === filter" @click="activeFilter = filter">{{ filter }}</button>
    </div>
    <p class="project-count reveal">{{ filteredProjects.length }} projet{{ filteredProjects.length > 1 ? 's' : '' }} affiché{{ filteredProjects.length > 1 ? 's' : '' }}</p>
    <RouterLink v-for="project in filteredProjects" :key="project.number" :to="`/projets/${project.slug}`" class="project-row"><div class="project-image"><img :src="project.image" :alt="`Aperçu du projet ${project.title}`" /><span>{{ project.category }}</span></div><div class="project-info"><div class="project-number">{{ project.number }}</div><h3>{{ project.title }}</h3><p>{{ project.description }}</p><small>Rôle : {{ project.role }}</small><div class="tag-list"><span v-for="tech in project.technologies" :key="tech">{{ tech }}</span></div><div class="project-links"><span>Voir les détails ↗</span><a v-if="project.demo" :href="project.demo" target="_blank" rel="noopener noreferrer" @click.stop>Voir la démo ↗</a><a v-if="project.code" :href="project.code" target="_blank" rel="noopener noreferrer" @click.stop>Code source ↗</a></div></div></RouterLink>
  </section>
</template>
