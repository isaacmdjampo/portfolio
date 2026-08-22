<script setup>
import { skillGroups, languages } from '../data/skills'
</script>

<template>
  <section id="competences" class="section-shell tinted-section">
    <div class="section-heading reveal"><span class="section-number">02</span><div><p class="eyebrow">Savoir-faire</p><h2>Les outils pour <em>bien construire.</em></h2></div></div>
    <div class="skill-grid">
      <article v-for="group in skillGroups" :key="group.title" class="skill-card reveal"><div class="card-top"><span>{{ group.number }}</span><span>↗</span></div><h3>{{ group.title }}</h3><p>{{ group.description }}</p><div class="skill-list"><div v-for="skill in group.skills" :key="skill.name" class="skill-row"><div><span>{{ skill.name }}</span><b>{{ skill.level }}%</b></div><div class="progress"><i :style="{ width: `${skill.level}%` }"></i></div></div></div></article>
    </div>
    <div class="languages reveal"><span class="eyebrow">Langues</span><div v-for="language in languages" :key="language.name"><strong>{{ language.name }}</strong><span>{{ language.detail }}</span></div></div>
  </section>
</template>
