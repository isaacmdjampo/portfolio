<script setup>
import { tools } from '../data/tools'

const splitIndex = Math.ceil(tools.length / 2)
const toolRows = [tools.slice(0, splitIndex), tools.slice(splitIndex)]
</script>

<template>
  <section id="outils" class="tools-section" aria-labelledby="tools-title">
    <div class="tools-inner">
      <div class="tools-heading reveal">
        <p class="eyebrow">Écosystème technique</p>
        <h2 id="tools-title">Les outils qui font avancer <em>mes projets.</em></h2>
      </div>
      <div class="tools-marquee" aria-label="Outils et environnements maîtrisés">
        <div v-for="(row, rowIndex) in toolRows" :key="rowIndex" class="tools-row" :class="{ reverse: rowIndex === 1 }">
          <div class="tools-track">
            <div v-for="(tool, index) in [...row, ...row]" :key="`${tool.name}-${rowIndex}-${index}`" class="tool-item" aria-hidden="true">
              <img :src="tool.logo" :alt="tool.name" loading="lazy" />
              <span>{{ tool.name }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>