<script setup>
import { onMounted } from 'vue'
import Header from '../components/Header.vue'
import HeroSection from '../components/HeroSection.vue'
import AboutSection from '../components/AboutSection.vue'
import SkillsSection from '../components/SkillsSection.vue'
import ToolsMarquee from '../components/ToolsMarquee.vue'
import ExperienceSection from '../components/ExperienceSection.vue'
import ProjectsSection from '../components/ProjectsSection.vue'
import EducationSection from '../components/EducationSection.vue'
import InterestsSection from '../components/InterestsSection.vue'
import ContactSection from '../components/ContactSection.vue'
import Footer from '../components/Footer.vue'

onMounted(() => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible')
        observer.unobserve(entry.target)
      }
    })
  }, { threshold: 0.08 })
  document.querySelectorAll('.reveal').forEach((element) => observer.observe(element))
})
</script>

<template>
  <div class="portfolio-app">
    <Header />
    <main>
      <HeroSection />
      <AboutSection />
      <SkillsSection />
      <ToolsMarquee />
      <ExperienceSection />
      <ProjectsSection />
      <EducationSection />
      <InterestsSection />
      <ContactSection />
    </main>
    <Footer />
  </div>
</template>
