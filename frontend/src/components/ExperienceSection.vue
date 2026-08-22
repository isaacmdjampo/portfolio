<script setup>
import { experiences } from '../data/experiences'
</script>

<template>
  <section id="experience" class="section-shell">
    <div class="section-heading reveal"><span class="section-number">03</span><div><p class="eyebrow">Parcours</p><h2>Ce que j'ai <em>déjà construit.</em></h2></div></div>
    <div class="timeline"><article v-for="item in experiences" :key="item.title" class="timeline-item reveal"><div class="timeline-marker"></div><div class="timeline-date">{{ item.period }}</div><div class="timeline-content"><p class="eyebrow">{{ item.type }}</p><h3>{{ item.title }}</h3><strong>{{ item.company }}</strong><p>{{ item.description }}</p><div class="tag-list"><span v-for="tag in item.tags" :key="tag">{{ tag }}</span></div></div></article></div>
  </section>
</template>
