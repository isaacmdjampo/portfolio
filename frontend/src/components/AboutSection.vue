<script setup>
import { profile } from '../data/profile'
</script>

<template>
  <section id="a-propos" class="section-shell about-section">
    <div class="section-heading reveal"><span class="section-number">01</span><div><p class="eyebrow">À propos</p><h2>Un profil hybride, <em>orienté produit.</em></h2></div></div>
    <div class="about-grid">
      <div class="about-intro reveal"><p v-for="paragraph in profile.about" :key="paragraph">{{ paragraph }}</p><a class="text-link" href="/CV/CV_Isaac_Schamir_Mdjampo.pdf" download>Télécharger mon CV <span>↗</span></a></div>
      <div class="facts reveal reveal-delay"><div><span>Formation</span><strong>Licence Développement Web<br />Master 1 Big Data</strong></div><div><span>Localisation</span><strong>{{ profile.location }}</strong></div><div><span>Email</span><strong>{{ profile.email }}</strong></div><div><span>Disponibilité</span><strong class="accent-text">Immédiate · Temps plein</strong></div></div>
    </div>
  </section>
</template>
