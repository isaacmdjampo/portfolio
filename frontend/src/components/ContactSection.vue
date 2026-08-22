<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { profile } from '../data/profile'

const form = ref({ name: '', surname: '', email: '', subject: '', message: '' })
const sent = ref(false)
const submitting = ref(false)
const formError = ref('')

const submitForm = async () => {
  submitting.value = true
  sent.value = false
  formError.value = ''
  try {
    const endpoint = import.meta.env.VITE_CONTACT_ENDPOINT || '/backend/api/contact.php'
    const { data } = await axios.post(endpoint, form.value)
    if (data.success) {
      sent.value = true
      form.value = { name: '', surname: '', email: '', subject: '', message: '' }
    } else formError.value = data.message || 'Une erreur est survenue.'
  } catch (error) {
    formError.value = error.response?.data?.message || 'Impossible d’envoyer le message pour le moment.'
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <section id="contact" class="contact-section">
    <div class="section-shell contact-inner">
      <div class="contact-copy reveal">
        <p class="eyebrow">07 · Contact</p>
        <h2>Une opportunité ?<br /><em>Échangeons.</em></h2>
        <p>CDI, CDD, stage, alternance, freelance ou mission ponctuelle : je suis ouvert aux opportunités adaptées aux besoins de votre structure.</p>
        <div class="contact-details">
          <a :href="`mailto:${profile.email}`"><span>Email</span>{{ profile.email }} ↗</a>
          <a :href="`tel:${profile.phone.replaceAll(' ', '')}`"><span>Téléphone</span>{{ profile.phone }} ↗</a>
          <div><span>Localisation</span>{{ profile.location }}</div>
        </div>
        <div class="social-links">
          <a :href="profile.socials.github" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
          <a v-if="profile.socials.linkedin" :href="profile.socials.linkedin" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
        </div>
      </div>
      <form class="contact-form reveal reveal-delay" @submit.prevent="submitForm">
        <div class="form-heading"><span>Écrire un message</span><i></i></div>
        <p v-if="sent" class="form-state success">Message envoyé. Merci, je reviendrai vers vous rapidement.</p>
        <p v-if="formError" class="form-state error">{{ formError }}</p>
        <div class="form-row">
          <label><span>Nom</span><input v-model="form.name" required type="text" placeholder="Votre nom" /></label>
          <label><span>Prénoms</span><input v-model="form.surname" required type="text" placeholder="Vos prénoms" /></label>
        </div>
        <label><span>Email</span><input v-model="form.email" required type="email" placeholder="vous@exemple.com" /></label>
        <label><span>Sujet</span><input v-model="form.subject" required type="text" placeholder="Une opportunité fullstack" /></label>
        <label><span>Message</span><textarea v-model="form.message" required rows="5" placeholder="Bonjour Isaac,"></textarea></label>
        <button class="button button-primary" :disabled="submitting" type="submit">{{ submitting ? 'Envoi en cours...' : 'Envoyer le message ↗' }}</button>
      </form>
    </div>
  </section>
</template>
