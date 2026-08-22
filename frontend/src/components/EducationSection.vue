<script setup>
import { education } from '../data/education'
</script>

<template>
  <section id="formation" class="section-shell education-section"><div class="section-heading reveal"><span class="section-number">05</span><div><p class="eyebrow">Formation</p><h2>Apprendre pour <em>aller plus loin.</em></h2></div></div><div class="education-list"><article v-for="item in education" :key="item.title" class="education-item reveal"><span>{{ item.date }}</span><div><h3>{{ item.title }}</h3><p>{{ item.school }}</p></div><b>↗</b></article></div></section>
</template>
