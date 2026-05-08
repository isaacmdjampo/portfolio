<script setup>
import { onMounted, ref } from 'vue'
import axios from 'axios'

const navItems = ['Profil', 'Compétences', 'Projets', 'Formation', 'Contact']

const skills = [
  { title: 'Frontend', icon: '💻', techs: ['HTML5/CSS3 (Excellent)', 'JavaScript (Très bien)', 'Vue.js / TypeScript (Très bien)', 'Tailwind / Responsive (Très bien)'] },
  { title: 'Backend', icon: '⚙️', techs: ['PHP natif / REST API (Très bien)', 'MySQL / Base de données (Très bien)', 'Python native (Très bien)'] },
  { title: 'CMS & Outils', icon: '🛠️', techs: ['WordPress / WooCommerce', 'Git / GitHub', 'VS Code', 'XAMPP / WAMP'] }
]

const projets = [
  { title: 'Ivoire Poignet', tech: 'WordPress, WooCommerce, PHP', desc: 'Boutique e-commerce complète avec paiement et gestion des stocks.', link: 'https://ivoirepoignet.com' },
  { title: "Système d'État Civil", tech: 'PHP, MySQL, JS', desc: "Gestion des dossiers d'état civil avec recherche avancée.", link: 'https://github.com/isaacmdjampo/gestion_civil' },
  { title: 'Application Météo', tech: 'Vue.js, API REST', desc: 'Affichage météo dynamique via API externe.', link: 'https://github.com/isaacmdjampo/Meteo' },
  { title: 'Pokédex', tech: 'Vue.js, PokéAPI', desc: 'Recherche et filtrage de Pokémon en temps réel.', link: 'https://github.com/isaacmdjampo/Pokedex' }
]

const formations = [
  { title: 'Master 1 Big Data', school: "Université Virtuelle de Côte d'Ivoire (UVCI) - Abidjan", date: '09/2025 - En cours...' },
  { title: 'Licence en Développement Web', school: "Université Virtuelle de Côte d'Ivoire (UVCI)", date: '09/2022 - 07/2025' },
  { title: 'Baccalauréat Série D', school: 'Groupe Scolaire Nahaclain - Anyama', date: '10/2021 - 05/2022' },
  { title: "Brevet d'Études du Premier Cycle (BEPC)", school: 'Groupe Scolaire Nahaclain - Anyama', date: '10/2018 - 05/2019' }
]

// ── Formulaire de contact ──────────────────────────────────
const form       = ref({ name: '', surname: '', email: '', message: '' })
const sent       = ref(false)
const submitting = ref(false)
const formError  = ref('')

const resetForm = () => { form.value = { name: '', surname: '', email: '', message: '' } }

const submitForm = async () => {
  submitting.value = true
  sent.value       = false
  formError.value  = ''

  try {
    const { data } = await axios.post(
      'http://localhost/portfolio/backend/api/contact.php',
      form.value
    )

    if (data.success) {
      sent.value = true
      resetForm()
    } else {
      formError.value = data.message || 'Une erreur est survenue.'
    }

  } catch (err) {
    formError.value = err.response?.data?.message
      || 'Impossible de contacter le serveur. Vérifiez votre connexion.'
  } finally {
    submitting.value = false
  }
}

// ── Animation au scroll ────────────────────────────────────
onMounted(() => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('animate-fade-in-up')
    })
  }, { threshold: 0.1 })

  document.querySelectorAll('section').forEach(section => observer.observe(section))
})
</script>

<template>
  <div class="min-h-screen text-gray-900 relative">

    <!-- Background -->
    <div class="fixed inset-0 -z-10">
      <div class="absolute inset-0 bg-gradient-to-br from-blue-900/90 via-gray-900/85 to-black/90 z-10"></div>
      <img
        src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1600&q=80"
        alt="Computer background"
        class="w-full h-full object-cover"
      />
    </div>

    <!-- Header -->
    <header class="relative py-16 text-white overflow-hidden">
      <div class="container mx-auto px-4 text-center">
        <div class="flex justify-center mb-6 animate-bounce-in">
          <div class="relative group">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full blur-lg opacity-75 group-hover:opacity-100 transition duration-500"></div>
            <img
              src="./assets/Schamir.jpg"
              alt="Isaac Schamir M'Djampo"
              class="w-32 h-32 rounded-full object-cover border-4 border-white relative z-10 hover:scale-105 transition-transform duration-300"
            />
          </div>
        </div>

        <h1 class="text-5xl font-bold animate-fade-in-down">ISAAC SCHAMIR M'DJAMPO</h1>
        <p class="text-2xl mt-3 opacity-90 animate-fade-in-up animation-delay-200">Développeur Web Frontend & Fullstack</p>
        <div class="flex justify-center gap-6 mt-5 text-lg animate-fade-in-up animation-delay-400">
          <p>📍 Abidjan, Côte d'Ivoire</p>
          <p>🎓 Master 1 Big Data</p>
        </div>

        <!-- Bouton CTA — scroll vers #contact -->
        <div class="mt-8 animate-pulse-slow">
          <a
            href="#contact"
            class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-8 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-xl inline-block"
          >
            Me contacter
          </a>
        </div>
      </div>
    </header>

    <!-- Navigation -->
    <nav class="sticky top-4 z-50 w-full px-4">
      <div class="container mx-auto">
        <div class="bg-white/90 backdrop-blur-md rounded-full shadow-lg py-3 px-6 mx-auto max-w-fit transition-all duration-300 hover:bg-white/95">
          <ul class="flex justify-center space-x-8">
            <li v-for="(item, index) in navItems" :key="item">
              <a
                :href="'#' + item.toLowerCase()"
                class="text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 hover:scale-110 inline-block animate-fade-in-down"
                :style="{ animationDelay: `${index * 100}ms` }"
              >
                {{ item }}
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Profil -->
    <section id="profil" class="py-16 bg-white/95 backdrop-blur-sm m-6 rounded-2xl shadow-xl opacity-0 transform translate-y-8 transition-all duration-700">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-8 relative inline-block w-full">
          Profil
          <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-blue-500 rounded-full"></span>
        </h2>
        <p class="text-lg text-center max-w-3xl mx-auto leading-relaxed">
          Étudiant en Master 1 Big Data, titulaire d'une Licence en Développement Web, à la recherche d'un stage en développement frontend ou fullstack.
          Expérience en conception d'applications web performantes (e-commerce WordPress, applications Vue.js connectées à des API REST, backend PHP/MySQL).
          Intérêt pour les projets innovants et le travail collaboratif. Disponibilité : Immédiate, temps plein.
        </p>
      </div>
    </section>   


    <!-- Compétences -->
    <section id="compétences" class="py-16 bg-gray-50/95 backdrop-blur-sm m-6 rounded-2xl shadow-xl opacity-0 transform translate-y-8 transition-all duration-700">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 relative inline-block w-full">
          Compétences
          <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-blue-500 rounded-full"></span>
        </h2>
        <div class="grid md:grid-cols-3 gap-8">
          <div
            v-for="(skill, idx) in skills" :key="idx"
            class="bg-white rounded-xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 hover:scale-105"
          >
            <div class="text-4xl mb-4">{{ skill.icon }}</div>
            <h3 class="text-xl font-semibold mb-4">{{ skill.title }}</h3>
            <ul class="space-y-2">
              <li v-for="tech in skill.techs" :key="tech" class="flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0"></span>
                {{ tech }}
              </li>
            </ul>
          </div>
        </div>

        <div class="mt-12 text-center">
          <h3 class="text-xl font-semibold mb-4">Langues</h3>
          <div class="flex justify-center gap-8">
            <div class="text-center group cursor-pointer">
              <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">🇫🇷</div>
              <p>Français : Natif</p>
            </div>
            <div class="text-center group cursor-pointer">
              <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">🇬🇧</div>
              <p>Anglais : B1/B2</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Projets -->
    <section id="projets" class="py-16 bg-white/95 backdrop-blur-sm m-6 rounded-2xl shadow-xl opacity-0 transform translate-y-8 transition-all duration-700">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 relative inline-block w-full">
          Projets Réalisés
          <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-blue-500 rounded-full"></span>
        </h2>
        <div class="grid md:grid-cols-2 gap-8">
          <div
            v-for="(projet, idx) in projets" :key="idx"
            class="bg-gray-50 rounded-xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 cursor-pointer group"
          >
            <div class="flex justify-between items-start mb-3">
              <h3 class="text-xl font-semibold group-hover:text-blue-600 transition-colors">{{ projet.title }}</h3>
              <span class="text-3xl group-hover:rotate-12 transition-transform">📁</span>
            </div>
            <p class="mb-2"><strong class="text-blue-600">Technologies :</strong> {{ projet.tech }}</p>
            <p class="mb-3">{{ projet.desc }}</p>
            <a :href="projet.link" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-1 group-hover:gap-2 transition-all">
              Voir le projet →
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Formation -->
    <section id="formation" class="py-16 bg-gray-50/95 backdrop-blur-sm m-6 rounded-2xl shadow-xl opacity-0 transform translate-y-8 transition-all duration-700">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 relative inline-block w-full">
          Formation
          <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-blue-500 rounded-full"></span>
        </h2>
        <div class="relative">
          <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-blue-300 hidden md:block"></div>
          <div v-for="(edu, idx) in formations" :key="idx" class="relative pl-0 md:pl-16 mb-8 group">
            <div class="hidden md:block absolute left-0 top-2 w-4 h-4 bg-blue-500 rounded-full group-hover:scale-150 transition-transform"></div>
            <div class="bg-white p-5 rounded-xl shadow-md group-hover:shadow-xl transition-all">
              <h3 class="text-xl font-semibold text-blue-600">{{ edu.title }}</h3>
              <p class="text-gray-600">{{ edu.school }}</p>
              <p class="text-sm text-gray-500">{{ edu.date }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact — infos + formulaire combinés -->
    <section id="contact" class="py-16 bg-gradient-to-r from-blue-600 to-blue-800 m-6 rounded-2xl shadow-2xl opacity-0 transform translate-y-8 transition-all duration-700">
      <div class="container mx-auto px-4 text-white">
        <h2 class="text-3xl font-bold text-center mb-10 relative inline-block w-full">
          Contact
          <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-white rounded-full"></span>
        </h2>

        <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-10 items-start">

          <!-- Infos de contact -->
          <div class="space-y-4">
            <h3 class="text-xl font-semibold mb-4">Mes coordonnées</h3>
            <div class="flex items-center gap-3 bg-white/20 rounded-lg p-3 backdrop-blur-sm hover:bg-white/30 transition">
              <span>📍</span> Anyama Extension 2, Anyama
            </div>
            <div class="flex items-center gap-3 bg-white/20 rounded-lg p-3 backdrop-blur-sm hover:bg-white/30 transition">
              <span>📞</span> 05 07 36 22 92
            </div>
            <div class="flex items-center gap-3 bg-white/20 rounded-lg p-3 backdrop-blur-sm hover:bg-white/30 transition">
              <span>✉️</span> isaac.mdjampo@uvci.edu.ci
            </div>
            <div class="flex items-center gap-3 bg-white/20 rounded-lg p-3 backdrop-blur-sm hover:bg-white/30 transition">
              <span>🎂</span> 21 ans
            </div>
            <div class="flex gap-6 mt-6 flex-wrap">
              <a href="https://ivoirepoignet.com" target="_blank" class="hover:scale-110 transition-transform inline-block">
                🌐 ivoirepoignet.com
              </a>
              <a href="https://github.com/isaacmdjampo" target="_blank" class="hover:scale-110 transition-transform inline-block">
                🐙 GitHub
              </a>
            </div>
          </div>

          <!-- Formulaire -->
          <div class="bg-white rounded-xl p-6 text-gray-800 shadow-xl">
            <h3 class="text-xl font-semibold mb-4 text-blue-700">Envoyer un message</h3>

            <p v-if="sent" class="mb-4 rounded-lg bg-green-100 border border-green-200 text-green-800 px-4 py-3 text-sm">
              ✅ Message envoyé avec succès ! Je vous répondrai dès que possible.
            </p>

            <p v-if="formError" class="mb-4 rounded-lg bg-red-100 border border-red-200 text-red-800 px-4 py-3 text-sm">
              ❌ {{ formError }}
            </p>

            <form @submit.prevent="submitForm" class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                <input
                  type="text"
                  v-model="form.name"
                  placeholder="Dupont"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prénoms</label>
                <input
                  type="text"
                  v-model="form.surname"
                  placeholder="Jean"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input
                  type="email"
                  v-model="form.email"
                  placeholder="jean@example.com"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <textarea
                  v-model="form.message"
                  rows="4"
                  placeholder="Décris ton besoin..."
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                ></textarea>
              </div>
              <button
                :disabled="submitting || !form.name || !form.surname || !form.email || !form.message"
                class="w-full bg-blue-500 text-white py-2 px-4 rounded-md transition duration-300 hover:bg-blue-600 disabled:cursor-not-allowed disabled:bg-blue-300 font-medium"
              >
                {{ submitting ? 'Envoi...' : 'Envoyer le message' }}
              </button>
            </form>
          </div>

        </div>
      </div>
    </section>

    <footer class="text-center py-6 text-white/80">
      <p>&copy; 2026 Isaac Schamir M'Djampo - Tous droits réservés</p>
    </footer>

  </div>
</template>

<style scoped>
@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes bounceIn {
  0%   { opacity: 0; transform: scale(0.3); }
  50%  { opacity: 1; transform: scale(1.05); }
  70%  { transform: scale(0.9); }
  100% { transform: scale(1); }
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0.7; }
}

.animate-fade-in-down  { animation: fadeInDown 0.8s ease-out forwards; }
.animate-fade-in-up    { animation: fadeInUp 0.8s ease-out forwards; opacity: 0; }
.animate-bounce-in     { animation: bounceIn 0.8s ease-out forwards; }
.animate-pulse-slow    { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
.animation-delay-200   { animation-delay: 0.2s; }
.animation-delay-400   { animation-delay: 0.4s; }

html { scroll-behavior: smooth; }

section {
  transition: opacity 0.7s ease-out, transform 0.7s ease-out;
}
section.animate-fade-in-up {
  opacity: 1 !important;
  transform: translateY(0) !important;
}
</style>