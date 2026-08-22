<script setup>
import { interests } from '../data/interests'
</script>

<template>
  <section class="section-shell interests-section"><div class="section-heading reveal"><span class="section-number">06</span><div><p class="eyebrow">À côté du code</p><h2>Ce qui nourrit ma <em>curiosité.</em></h2></div></div><div class="interest-grid"><article v-for="interest in interests" :key="interest.title" class="interest-card reveal"><span>{{ interest.icon }}</span><h3>{{ interest.title }}</h3><p>{{ interest.text }}</p></article></div></section>
</template>
