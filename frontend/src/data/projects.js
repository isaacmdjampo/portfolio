import access1 from '../assets/Photos_projets/Access1.png'
import access2 from '../assets/Photos_projets/Access2.png'
import access3 from '../assets/Photos_projets/Access3.png'
import ivoire1 from '../assets/Photos_projets/Ivoire1.png'
import ivoire2 from '../assets/Photos_projets/Ivoire2.png'
import ivoire3 from '../assets/Photos_projets/Ivoire3.png'
import ivoire4 from '../assets/Photos_projets/Ivoire4.png'
import meteo1 from '../assets/Photos_projets/Météo1.png'
import meteo2 from '../assets/Photos_projets/Météo2.png'
import meteo3 from '../assets/Photos_projets/Météo3.png'
import meteo4 from '../assets/Photos_projets/Météo4.png'
import etatCivil1 from '../assets/Photos_projets/Etat civil 1.png'
import etatCivil2 from '../assets/Photos_projets/Etat civil 2.png'
import etatCivil3 from '../assets/Photos_projets/Etat civil 3.png'
import ml1 from '../assets/Photos_projets/ML1.png'
import ml2 from '../assets/Photos_projets/ML2.png'

export const projects = [
  {
    number: '01',
    slug: 'access-informatique',
    title: 'Access Informatique',
    category: 'Frontend & Backend',
    description: "Site vitrine d'Access Informatique, éditeur de logiciels en Côte d'Ivoire, conçu pour présenter clairement ses solutions et faciliter la prise de contact.",
    role: 'Conception d’une vitrine digitale claire et professionnelle',
    technologies: ['Vue.js', 'PHP', 'HTML/CSS', 'JavaScript'],
    image: access1,
    gallery: [{ image: access1, label: 'Accueil du site vitrine et présentation des solutions.' }, { image: access2, label: 'Présentation structurée des services proposés par Access Informatique.' }, { image: access3, label: 'Mise en avant des informations utiles et de la prise de contact.' }],
    demo: 'https://accessinformatique.com/kira/',
    code: ''
  },
  {
    number: '02',
    slug: 'ivoire-poignet',
    title: 'Ivoire Poignet',
    category: 'Frontend & Backend',
    description: 'Boutique Ivoire Poignet avec une mise en avant directe des produits et une offre de -20 % sur la deuxième commande pour encourager la fidélisation.',
    role: 'Conception et intégration d’une expérience e-commerce',
    technologies: ['WordPress', 'WooCommerce', 'PHP', 'CSS'],
    image: ivoire1,
    gallery: [{ image: ivoire1, label: 'Page d’accueil et mise en avant de l’offre commerciale.' }, { image: ivoire2, label: 'Design de la boutique et présentation des produits.' }, { image: ivoire3, label: 'Parcours de commande pour sélectionner et acheter un produit.' }, { image: ivoire4, label: 'Confirmation de commande, suivi par WhatsApp et reçu de paiement.' }],
    demo: 'https://ivoirepoignet.com',
    code: ''
  },
  {
    number: '03',
    slug: 'meteo',
    title: 'Météo',
    category: 'Frontend',
    description: 'Application météo qui permet de consulter les conditions météorologiques de toutes les villes du monde.',
    role: 'Conception d’un tableau de bord météo lisible',
    technologies: ['Vue.js', 'TypeScript', 'API REST', 'CSS3'],
    image: meteo1,
    gallery: [{ image: meteo1, label: 'Recherche d’une ville pour consulter sa météo.' }, { image: meteo2, label: 'Affichage des conditions météorologiques de la ville choisie.' }, { image: meteo3, label: 'Détails complémentaires comme la température, l’humidité et le vent.' }, { image: meteo4, label: 'Consultation de la météo pour les villes du monde.' }],
    demo: 'https://meteo-lilac-nine.vercel.app/',
    code: ''
  },
  {
    number: '04',
    slug: 'etat-civil',
    title: "Système d'État Civil",
    category: 'Frontend & Backend',
    description: "Application de gestion des dossiers d'état civil avec recherche avancée, organisation des informations et interface adaptée à un usage administratif.",
    role: 'Développement frontend et backend',
    technologies: ['PHP', 'MySQL', 'HTML/CSS', 'JavaScript'],
    image: etatCivil1,
    gallery: [{ image: etatCivil1, label: 'Accueil de la plateforme de démarches d’état civil.' }, { image: etatCivil2, label: 'Organisation des services et des documents administratifs.' }, { image: etatCivil3, label: 'Accès aux démarches et aux informations de la commune.' }],
    demo: '',
    code: 'https://github.com/isaacmdjampo/gestion_civil'
  },
  {
    number: '05',
    slug: 'detection-rouille-vegetale',
    title: 'Détection de la rouille végétale',
    category: 'Machine-Learning & Big Data',
    description: 'Application de prédiction de la rouille végétale avec saisie manuelle ou import CSV. Le modèle analyse 30 caractéristiques et distingue 2 classes : plante saine ou atteinte.',
    role: 'Analyse de données et mise en place d’un modèle de classification',
    technologies: ['Python', 'Flask', 'scikit-learn', 'pandas', 'Jupyter Notebook'],
    image: ml1,
    gallery: [{ image: ml1, label: 'Interface de prédiction et présentation du modèle de classification.' }, { image: ml2, label: 'Saisie des caractéristiques utilisées pour détecter une plante saine ou atteinte.' }],
    demo: '',
    code: 'https://github.com/isaacmdjampo/App_flask'
  }
]
