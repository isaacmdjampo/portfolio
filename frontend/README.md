# Vue 3 + Vite

This template should help get you started developing with Vue 3 in Vite. The template uses Vue 3 `<script setup>` SFCs, check out the [script setup docs](https://v3.vuejs.org/api/sfc-script-setup.html#sfc-script-setup) to learn more.

Learn more about IDE Support for Vue in the [Vue Docs Scaling up Guide](https://vuejs.org/guide/scaling-up/tooling.html#ide-support).

# Portfolio Isaac Schamir M'Djampo

Portfolio professionnel frontend realise avec Vue.js et Vite.

## Objectif

Presenter un profil de developpeur Frontend Vue.js de maniere claire, credible et professionnelle afin de faciliter la recherche d'un CDI, en Cote d'Ivoire comme a l'international.

Le portfolio doit mettre en avant :

- la maitrise de Vue.js, TypeScript, JavaScript, HTML et CSS ;
- les projets realises et leur valeur concrete ;
- l'experience professionnelle ;
- la formation en Licence Developpement Web et le Master 1 Big Data ;
- les competences techniques, certifications et centres d'interet ;
- un moyen de contact simple et professionnel.

## Principes de conception

- Conserver l'identite visuelle actuelle : theme sombre, violet principal et degrades violets.
- Donner la priorite a la qualite frontend visible par les recruteurs.
- Construire une interface responsive, accessible, rapide et agreable a parcourir.
- Utiliser une navigation claire, des appels a l'action visibles et des animations sobres.
- Presenter les projets comme de veritables realisations : contexte, fonctionnalites, technologies, liens et resultats lorsque disponibles.
- Ne pas inventer de donnees, de chiffres, d'experiences ou de resultats.

## Architecture frontend prevue

Les composants doivent rester precis et responsables d'une seule partie de l'interface :

```text
src/
├── components/
│   ├── Header.vue
│   ├── HeroSection.vue
│   ├── AboutSection.vue
│   ├── SkillsSection.vue
│   ├── ExperienceSection.vue
│   ├── ProjectsSection.vue
│   ├── EducationSection.vue
│   ├── CertificationsSection.vue
│   ├── InterestsSection.vue
│   ├── ContactSection.vue
│   └── Footer.vue
├── data/
│   ├── profile.js
│   ├── skills.js
│   ├── projects.js
│   ├── experiences.js
│   ├── education.js
│   ├── certifications.js
│   └── interests.js
├── assets/
└── App.vue
```

Les composants contiennent la structure et l'affichage. Les fichiers du dossier `data/` centralisent les informations du portfolio. Une modification de contenu doit donc se faire dans le fichier de donnees concerne, sans dupliquer les informations dans les templates.

## Formulaire de contact

Le formulaire reste connecte a PHPMailer pour le moment. Aucun nouveau backend API ne doit etre cree dans cette phase.

La logique du formulaire doit etre isolee dans `ContactSection.vue`. Le backend complet sera developpe et integre plus tard, sans melanger sa logique avec les composants visuels du frontend.

## Sections attendues

- Header fixe avec navigation et menu mobile ;
- Hero avec positionnement Frontend Vue.js, disponibilite et appels a l'action ;
- A propos ;
- Competences frontend, backend, Big Data et outils ;
- Experience professionnelle ;
- Projets avec captures, descriptions, technologies et liens ;
- Formation ;
- Certifications ;
- Centres d'interet ;
- Contact et formulaire PHPMailer ;
- Footer professionnel.

## Developpement

Installer les dependances :

```bash
npm install
```

Lancer le serveur de developpement :

```bash
npm run dev
```

Creer le build de production :

```bash
npm run build
```
