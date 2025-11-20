# 🧪 Guide Complet de Test - Réservation (Kikiapay placeholder)

## ✅ Test Étape par Étape

### **ÉTAPE 1️⃣ : Démarrer XAMPP**

1. Lancez **XAMPP Control Panel** (`C:\xampp\xampp-control.exe`)
2. Cliquez **Start** sur :
   - ✅ **Apache** (doit devenir VERT)
   - ✅ **MySQL** (doit devenir VERT)
3. Attendez 5 secondes

---

### **ÉTAPE 2️⃣ : Vérifier la Base de Données**

Ouvrez cette URL dans votre navigateur :
```
http://localhost/ma-suites-hotel/test-db.php
```

**Vous devez voir :**
- ✅ "Connexion réussie"
- ✅ "15 chambres trouvées"
- ✅ Tableau avec CH-01 à CH-05 et CH-201 à CH-210

**Si vous ne voyez pas ça :** Importez le `db.sql` (voir `CONNEXION_DB.md`)

---

### **ÉTAPE 3️⃣ : Ouvrir la Console du Navigateur**

1. Allez à : `http://localhost/ma-suites-hotel/reservation.html`
2. Appuyez sur **F12** sur votre clavier
3. Cliquez sur l'onglet **Console** (en bas/à côté)

**Vous devez voir :**
```
Page loaded. Checking Kikiapay SDK (if present)...
✓ Kikiapay SDK loaded successfully (or placeholder)
DOM loaded - initializing reservation page
```

Si vous voyez `⚠ Kikiapay SDK not yet loaded` → La page doit recharger. Attendez 2 secondes et réessayer.

---

### **ÉTAPE 4️⃣ : Remplir le Formulaire**

Sur la page de réservation, remplissez **Étape 1** :

| Champ | Exemple |
|-------|---------|
| **Nom complet** | `Jean Dupont` |
| **Email** | `jean@example.com` |
| **Téléphone** | `+22992685330` |

Cliquez **Suivant** →

---

### **ÉTAPE 5️⃣ : Sélectionner une Chambre**

**Étape 2** du formulaire :

| Champ | Sélection |
|-------|-----------|
| **Type de chambre** | `Standard - 15 000 FCFA / nuit` |
| **Numéro de chambre** | `CH-01` (ou une autre) |
| **Date d'arrivée** | `Demain` |
| **Date de départ** | `Après-demain` |

Cliquez **Suivant** →

---

### **ÉTAPE 6️⃣ : Vérifier le Récapitulatif**

**Étape 3** - Vous verrez :
- ✅ Toutes vos infos
- ✅ La chambre sélectionnée
- ✅ Le montant total (ex: 30 000 FCFA pour 2 nuits)

---

### **ÉTAPE 7️⃣ : Cliquer sur "Réserver et Payer"**

Cliquez sur le bouton **"🔒 Réserver et Payer"** en bas

**Dans la console (F12), vous verrez :**

```
=== DÉBUT SOUMISSION RÉSERVATION ===
Formulaire soumis - lancement du processus de réservation...
Données saisies: {nomValue: "Jean Dupont", emailValue: "jean@example.com", ...}
Calculs: {nights: 2, pricePerNight: 15000, total: 30000}
Données d'envoi à l'API: {...}
📡 Envoi de la réservation à l'API...
Réponse API status: 200 OK
✅ Réservation créée avec ID: 1
💳 Paiement externe : Kikiapay non configuré (placeholder)
Montant: 30000 FCFA
=== VÉRIFICATION KIKIAPAY (placeholder) ===
✓ Kikiapay SDK check (if used)
📝 Configuration de la transaction (server-side)
🎬 (Si configuré) Ouverture du checkout Kikiapay...
```

---

### **ÉTAPE 8️⃣ : Checkout / Paiement (placeholder)**

✅ **Comportement attendu (si Kikiapay configuré) :**
- 💳 Options de paiement Kikiapay
- 📱 Moyens de paiement disponibles
- 📝 Formulaire pour entrer les détails

---

### **ÉTAPE 9️⃣ : Tester le Paiement**

**Pour tester en SANDBOX (pas de vraie charge) :**

Utilisez les numéros/fournisseurs de test fournis par Kikiapay (si disponibles).

| Type | Numéro | Exp | CVC |
|------|--------|-----|-----|
| **Visa** | `4111 1111 1111 1111` | `12/25` | `123` |
| **Mastercard** | `5555 5555 5555 4444` | `12/25` | `123` |

Remplissez le formulaire du checkout (si présent) et cliquez **Payer**.

---

## 🎯 Résultats Attendus

### ✅ Tout Fonctionne Si...

- ✅ Vous voyez les logs dans la console
- ✅ Le checkout Kikiapay s'exécute (si configuré)
- ✅ Vous pouvez remplir les informations de paiement
- ✅ Après paiement, vous voyez "Réservation confirmée"

### ❌ Ça Ne Fonctionne Pas Si...

| Symptôme | Cause | Solution |
|----------|-------|----------|
| Rien ne se passe au clic | API ne répond pas | Allez à `test-db.php` |
| "❌ SDK not loaded" | Kikiapay SDK ne charge pas (ou non configuré) | Rechargez la page, vérifiez internet |
| "Erreur: Réponse serveur invalide" | Base de données vide | Importez `db.sql` |
| Modal s'ouvre mais rien dedans | Problème du fournisseur ou SDK non configuré | Testez sur un autre navigateur |

---

## 🔍 Dépannage Rapide

### **Si Vous Voyez une Erreur dans la Console**

Consultez ce tableau :

| Erreur | Solution |
|--------|----------|
| `"API not responding"` | 1. Vérifiez que MySQL est démarré<br>2. Allez à `test-db.php`<br>3. Vérifiez le fichier `db.sql` est importé |
| `"Kikiapay SDK not loaded"` | 1. Rechargez la page (F5)<br>2. Attendez 3 secondes<br>3. Vérifiez votre connexion internet |
| `"nom is required"` | Assurez-vous d'avoir rempli TOUS les champs |
| `"500 Server Error"` | Vérifiez les logs Apache : `C:\xampp\apache\logs\error.log` |

---

## 📱 Vue d'Ensemble du Flux

```
1. Accédez à reservation.html
   ↓
2. Ouvrez F12 (Console)
   ↓
3. Remplissez Étape 1 (Infos personnelles) → Suivant
   ↓
4. Remplissez Étape 2 (Chambre + Dates) → Suivant
   ↓
5. Vérifiez Étape 3 (Récapitulatif)
   ↓
6. Cliquez "Réserver et Payer"
   ↓
7. Observez la console (logs doivent s'afficher)
   ↓
8. Le checkout Kikiapay doit s'ouvrir si configuré
   ↓
9. Entrez une carte de test (ex: 4111111111111111)
   ↓
10. Cliquez Payer
   ↓
11. ✅ Confirmation s'affiche
```

---

## 🧪 Test Minimal (30 secondes)

**Si vous voulez juste vérifier que ça fonctionne :**

1. Allez à `test-db.php` → Doit afficher 15 chambres ✅
2. Allez à `reservation.html`
3. Ouvrez F12 → Console
4. Remplissez un formulaire rapide
5. Cliquez "Réserver et Payer"
6. Regardez la console pour les messages de débogage

**Si vous voyez que le checkout Kikiapay est lancé ou que la réservation est enregistrée (en attente de paiement) → C'est OK ! 🎉**

---

## 🚀 Maintenant, Testez !

1. **Démarrez XAMPP** (Apache + MySQL)
2. **Ouvrez F12**
3. **Allez à `reservation.html`**
4. **Suivez les étapes ci-dessus**
5. **Regardez la console pour les messages**

**Dites-moi ce que vous voyez ! 📢**

---

## 💬 Questions Rapides

**Q: Le checkout / modal de paiement ne s'ouvre pas ?**
A: Vérifiez dans la console (F12) s'il y a une erreur. Consultez la section "Dépannage".

**Q: Je dois vraiment payer ?**
A: Non ! Utilisez les numéros de test (4111 1111 1111 1111) - c'est du sandbox.

**Q: Où voir les réservations créées ?**
A: Allez à `test-db.php` et regardez la section "Réservations".

**Q: Comment réinitialiser pour tester à nouveau ?**
A: Importez `db.sql` à nouveau via PhpMyAdmin (SQL → Exécuter).

---

**C'est tout ! À vous de jouer ! 🚀**
