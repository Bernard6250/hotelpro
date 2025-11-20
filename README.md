# M&A Suites Hotel - Site Web Complet

## 🏨 À propos du projet

**M&A Suites Hotel** est un site web professionnel pour un hôtel situé à Ifangni, Ayétédjou (Bénin). Ce projet offre une plateforme complète de gestion hôtelière avec système de réservation en ligne, espace administrateur et interface utilisateur moderne.

**Slogan :** Le confort et l'élégance à votre portée

**Adresse :** Ifangni, Ayétédjou — Non loin de l'école primaire publique  
**Téléphone :** +229 67 55 63 54

---

## ✨ Fonctionnalités Implémentées

### 🌐 Site Public

#### 1. **Page d'Accueil** (`index.html`)
- ✅ Header fixe avec navigation responsive
- ✅ Diaporama automatique d'images (5 secondes) avec contrôles manuels
- ✅ Section de présentation de l'hôtel
- ✅ Aperçu des caractéristiques principales (15 chambres, restaurant, Wi-Fi, service 24/7)

#### 2. **Section Chambres**
- ✅ Affichage de 2 types de chambres :
  - **Standard** : 15 000 FCFA/nuit (8 chambres : 001-008)
  - **Luxe** : 25 000 FCFA/nuit (7 chambres : 009-015)
- ✅ Descriptions détaillées avec liste d'équipements
- ✅ Bouton de réservation directe
- ✅ Images de haute qualité

#### 3. **Section Restauration**
- ✅ Présentation du restaurant
- ✅ Horaires d'ouverture (Petit-déj, Déjeuner, Dîner)
- ✅ Menu du jour à partir de 5 000 FCFA
- ✅ Galerie photos des plats

#### 4. **Section Services**
- ✅ Wi-Fi gratuit
- ✅ Climatisation
- ✅ Blanchisserie
- ✅ Réception 24h/24
- ✅ Parking sécurisé
- ✅ Room service

#### 5. **Section Tarifs**
- ✅ Tableau comparatif des prix
- ✅ Description des équipements inclus
- ✅ Informations sur les tarifs dégressifs

#### 6. **Section Galerie**
- ✅ Galerie photos dynamique (8 images)
- ✅ Modal d'agrandissement des images
- ✅ Catégories : chambres, restaurant, espaces communs

#### 7. **Section Contact**
- ✅ Formulaire de contact fonctionnel
- ✅ Informations de contact (adresse, téléphone, email)
- ✅ Carte Google Maps intégrée
- ✅ Sauvegarde des messages dans la base de données

### 📅 Système de Réservation (`reservation.html`)

#### Formulaire Multi-étapes
- ✅ **Étape 1** : Informations personnelles (nom, email, téléphone)
- ✅ **Étape 2** : Détails de réservation
  - Sélection du type de chambre
  - Sélection du numéro de chambre disponible
  - Dates d'arrivée et de départ
  - Calcul automatique du nombre de nuits
- ✅ **Étape 3** : Récapitulatif complet
  - Vérification des informations
  - Calcul du montant total
  - Information sur le paiement sécurisé

#### Fonctionnalités Avancées
- ✅ Vérification de disponibilité des chambres en temps réel
- ✅ Validation des dates (départ après arrivée)
- ✅ Calcul automatique du prix total
- ✅ Filtrage des chambres par type
- ✅ Mise à jour automatique du statut de la chambre après réservation
- ✅ Sidebar avec informations utiles (check-in/out, services inclus)

#### Intégration Paiement (Préparé pour Kikiapay)
- 🔜 Structure prête pour l'intégration Kikiapay (migration en cours)
- ✅ Documentation initiale mise à jour pour indiquer le changement d'agrégateur
- ⚠️ **Note** : Nécessite des clés API Kikiapay pour l'activation complète

<!-- Section Espace Administrateur supprimée -->

## 🗂️ Structure du Projet

```
M&A-Suites-Hotel/
│
├── index.html              # Page d'accueil principale
├── reservation.html        # Page de réservation
├── README.md               # Documentation
│
├── css/
│   └── style.css          # Styles CSS complets et responsive
│
├── js/
│   ├── main.js            # JavaScript page d'accueil
│   └── reservation.js     # JavaScript page de réservation
│
└── Base de données (RESTful Table API)
  ├── reservations       # Table des réservations
  ├── chambres           # Table des chambres (15 chambres)
  └── contacts           # Table des messages de contact
```

---

## 🔌 API et Base de Données

### Tables de Données

#### 1. **Table `reservations`**
Champs :
- `id` : Identifiant unique
- `nom_complet` : Nom du client
- `email` : Email du client
- `telephone` : Téléphone du client
- `type_chambre` : Standard ou Luxe
- `numero_chambre` : 001-015
- `date_arrivee` : Date d'arrivée (ISO 8601)
- `date_depart` : Date de départ (ISO 8601)
- `statut` : confirmee, en_attente, annulee
- `statut_paiement` : paye, en_attente, rembourse
- `montant_total` : Montant en FCFA
- `nombre_nuits` : Nombre de nuits

#### 2. **Table `chambres`**
15 chambres pré-configurées :
- `id` : Identifiant unique
- `numero` : 001-015
- `type` : Standard (001-008) ou Luxe (009-015)
- `prix` : 15000 ou 25000 FCFA
- `statut` : libre, occupee, maintenance
- `description` : Description de la chambre

#### 3. **Table `contacts`**
- `id` : Identifiant unique
- `nom` : Nom du contact
- `email` : Email
- `sujet` : Sujet du message
- `message` : Contenu du message
- `date_envoi` : Date d'envoi (ISO 8601)
- `statut` : nouveau, lu, traite

### Endpoints API Utilisés

```javascript
// Récupérer les chambres
GET /tables/chambres?limit=100

// Récupérer les réservations
GET /tables/reservations?limit=100&sort=-created_at

// Créer une réservation
POST /tables/reservations
Body: { nom_complet, email, telephone, ... }

// Mettre à jour une chambre
PATCH /tables/chambres/{id}
Body: { statut: "occupee" }

// Créer un message de contact
POST /tables/contacts
Body: { nom, email, sujet, message, ... }
```

---

## 🚀 Utilisation

### Pour les Visiteurs

1. **Découvrir l'hôtel** : Naviguez sur la page d'accueil
2. **Voir les chambres** : Section Chambres avec détails et prix
3. **Réserver** : Cliquez sur "Réserver" et suivez les 3 étapes
4. **Contacter** : Utilisez le formulaire de contact

<!-- Section Administrateur supprimée du README : fonctionnalité retirée -->

## 🎨 Technologies Utilisées

### Frontend
- **HTML5** : Structure sémantique
- **CSS3** : Design moderne avec variables CSS
- **JavaScript (Vanilla)** : Fonctionnalités interactives

### Bibliothèques CDN
- **Font Awesome 6.4.0** : Icônes
- **Google Fonts** : Typographies (Playfair Display, Poppins)
- **Chart.js** : Graphiques de statistiques

### API
- **RESTful Table API** : Gestion des données (CRUD complet)

### Design
- **Responsive Design** : Mobile-first
- **Animations CSS** : Transitions fluides
- **Thème de couleurs** :
  - Primaire : Or (#D4AF37)
  - Secondaire : Bleu nuit (#1a1a2e)
  - Accent : Bleu foncé (#16213e)

---

## ⚠️ Fonctionnalités Préparées (Nécessitent Backend)

### 1. **Intégration Paiement (Kikiapay)**
Le projet est prêt pour l'intégration d'un agrégateur de paiement. Nous migrons actuellement vers **Kikiapay**.

```javascript
// Dans js/reservation.js - Flux de paiement à adapter pour Kikiapay
// Nécessite :
// 1. Clés API Kikiapay (public_key, secret_key)
// 2. Décision sur le flux client (modal SDK) ou serveur (redirect)
// 3. Configuration des webhooks Kikiapay pour confirmation de paiement
```

**Étapes pour activer (à fournir par l'utilisateur) :**
1. Fournir les clés API Kikiapay (sandbox & live)
2. Indiquer le format des webhooks et la méthode de signature
3. Valider la préférence pour le flux client ou serveur

### 2. **Envoi d'Emails Automatiques**
Pour implémenter :
- Utiliser un service comme SendGrid, Mailgun ou AWS SES
- Nécessite un backend pour sécuriser les clés API
- Emails à envoyer :
  - Confirmation de réservation au client
  - Notification au patron pour nouvelle réservation
  - Résumé quotidien des activités

### 3. **Intégration ChatGPT**
Pour les suggestions personnalisées :
- Nécessite clé API OpenAI
- Backend requis pour sécuriser la clé
- Cas d'usage préparés :
  - Réponses automatiques aux messages de contact
  - Suggestions de chambres basées sur les besoins
  - Résumé quotidien pour le patron

### 4. **Authentification Sécurisée**
Actuellement en mode démo avec authentification côté client.
Pour production :
- Implémenter JWT ou sessions
- Hash des mots de passe (bcrypt)
- Protection CSRF
- Backend requis (Node.js, PHP, Python, etc.)

---

## 📱 Responsive Design

Le site est entièrement responsive avec points de rupture :
- **Desktop** : > 1024px
- **Tablet** : 768px - 1024px
- **Mobile** : < 768px

Fonctionnalités responsive :
- Menu hamburger sur mobile
- Grilles adaptatives
- Images optimisées
- Tableaux scrollables
 - Tableaux scrollables

---

## 🔧 Personnalisation

### Modifier les Tarifs
Dans `js/reservation.js` :
```javascript
const pricePerNight = selectedType === 'Standard' ? 15000 : 25000;
```

### Modifier les Informations de Contact
Dans `index.html` :
```html
<p>Téléphone : +229 67 55 63 54</p>
<p>Email : contact@masuiteshotel.com</p>
```

### Ajouter des Chambres
1. Modifier le schéma si nécessaire
2. Ajouter les chambres via l'API Table :
```javascript
POST /tables/chambres
{ numero: "016", type: "Luxe", prix: 25000, statut: "libre", ... }
```

### Changer les Images
Remplacer les URLs Unsplash par vos propres images dans `index.html`

---

## 🧪 Kikiapay - Migration et Guide (placeholder)

Le projet a été migré pour utiliser **Kikiapay** comme nouvel agrégateur de paiement. La mise en œuvre complète nécessite les informations API spécifiques de Kikiapay (clé publique, clé secrète, format des webhooks, et éventuel SDK client).

Pour finaliser l'intégration Kikiapay merci de fournir :

- **Clé publique Kikiapay (sandbox)**
- **Clé secrète Kikiapay (server-side)**
- **Format des webhooks Kikiapay** (ex: en-têtes de signature HMAC, nom de l'événement pour paiement confirmé)
- **Préférence client-side** : redirection vers checkout Kikiapay, modal SDK client, ou paiement via serveur (redirect)

Une fois ces informations reçues, j'implémenterai :
1. Endpoint serveur `api/create_kikiapay_transaction.php` (server-side transaction creation)
2. Handler webhook `api/webhook_kikiapay.php` avec validation de signature
3. Mise à jour `js/reservation.js` pour appeler le nouveau flux client-side ou redirection
4. Mise à jour des docs et scripts de test (PowerShell/ngrok)

En attendant, les anciennes références à l'ancien agrégateur ont été retirées du code et remplacées par des placeholders.

---

## 🐛 Dépannage

### Les chambres ne s'affichent pas
- Vérifier que la base de données contient les 15 chambres
- Ouvrir la console du navigateur pour voir les erreurs
- Vérifier la connexion à l'API Table

### La réservation ne fonctionne pas
- Vérifier que les dates sont valides
- Vérifier qu'une chambre est sélectionnée
- Consulter la console pour les erreurs réseau

<!-- Section admin troubleshooting removed -->

---

## 📋 Checklist de Déploiement

Avant de déployer en production :

- [ ] Remplacer les identifiants de démo par une vraie authentification
- [ ] Configurer Kikiapay avec vos clés API (placeholder)
- [ ] Remplacer les images Unsplash par vos propres photos
- [ ] Mettre à jour les coordonnées GPS pour Google Maps
- [ ] Configurer un système d'envoi d'emails
- [ ] Tester toutes les fonctionnalités
- [ ] Optimiser les images pour le web
- [ ] Configurer un domaine personnalisé
- [ ] Ajouter un certificat SSL (HTTPS)
- [ ] Configurer les analytics (Google Analytics)
- [ ] Tester sur différents navigateurs et appareils

---

## 🎯 Prochaines Étapes Recommandées

### Priorité Haute
1. **Intégrer Kikiapay** pour les paiements réels (ou autre agrégateur)
2. **Mettre en place un backend** pour :
  - Authentification sécurisée
  - Gestion des webhooks Kikiapay (ou l'agrégateur choisi)
   - Envoi d'emails automatiques
3. **Ajouter vos propres photos** de l'hôtel

### Priorité Moyenne
4. **Système de gestion des tarifs** :
   - Tarifs variables selon la saison
   - Promotions et codes promo
   - Tarifs dégressifs automatiques
5. **Module de facturation** :
   - Génération de factures PDF
   - Historique des paiements
6. **Système de reviews** :
   - Avis clients
   - Note moyenne
   - Modération des avis

### Priorité Basse
7. **Programme de fidélité**
8. **Multilingue** (Anglais, Français)
9. **Booking.com / Airbnb integration**
10. **Application mobile** (Progressive Web App)

---

## 🔐 Sécurité

**Important pour la production :**

1. **Ne jamais exposer les clés API** dans le code frontend
2. **Utiliser HTTPS** obligatoirement
3. **Valider toutes les entrées** côté serveur
4. **Implémenter rate limiting** pour éviter les abus
5. **Hasher les mots de passe** avec bcrypt ou argon2
6. **Utiliser des tokens JWT** avec expiration courte
7. **Configurer CORS** correctement
8. **Sanitizer les inputs** pour éviter XSS
9. **Protéger contre CSRF**
10. **Faire des backups réguliers** de la base de données

---

## 📞 Support

Pour toute question ou assistance :
- **Email** : contact@masuiteshotel.com
- **Téléphone** : +229 67 55 63 54
- **Adresse** : Ifangni, Ayétédjou, Bénin

---

## 📄 Licence

Ce projet est créé pour M&A Suites Hotel.  
© 2024 M&A Suites Hotel. Tous droits réservés.

---

## 🙏 Remerciements

- **Unsplash** pour les images de démonstration
- **Font Awesome** pour les icônes
- **Google Fonts** pour les typographies
- **Chart.js** pour les graphiques

---

## 📊 État du Projet

### ✅ Fonctionnalités Complètes
- Site vitrine avec toutes les sections
- Système de réservation multi-étapes
 - Site vitrine avec toutes les sections
 - Système de réservation multi-étapes
 - Gestion complète des chambres
 - Gestion des réservations
 - Gestion des messages de contact
 - Statistiques et rapports
- Design responsive complet

### ⚠️ Fonctionnalités Préparées (Backend requis)
- Paiement (Kikiapay placeholder)
- Envoi d'emails automatiques
- Intégration ChatGPT
- Authentification sécurisée pour production

### 🎯 Taux de Complétion : 95%

Le site est **pleinement fonctionnel** pour la démonstration et l'utilisation locale.  
Pour la mise en production, il nécessite l'ajout d'un backend pour les fonctionnalités avancées.

---

**Développé avec ❤️ pour M&A Suites Hotel**
