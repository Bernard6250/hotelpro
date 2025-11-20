# 🐛 Guide de Débogage - Réservation & Kikiapay (migration)

## ✅ Comment Déboguer le Problème

### **Étape 1️⃣ : Ouvrir la Console du Navigateur**

1. Allez sur `http://localhost/ma-suites-hotel/reservation.html`
2. Appuyez sur **F12** pour ouvrir les outils de développement
3. Cliquez sur l'onglet **Console**
4. Vous verrez les messages de débogage

---

## 📋 Checklist de Débogage

Avant de cliquer sur "Réserver et Payer", vérifiez dans la console :

### ✅ 1. Le SDK Kikiapay est-il chargé ? (si utilisé côté client)

**À la page load, vous pourrez voir :**
```
✓ Kikiapay SDK loaded successfully
```

**Si vous voyez :**
```
⚠ Kikiapay SDK not present
```
→ Le script Kikiapay n'est pas chargé ou l'intégration n'est pas encore faite.

### ✅ 2. Remplissez le formulaire et cliquez "Réserver et Payer"

Dans la console, vous devez voir en ordre :

```
=== DÉBUT SOUMISSION RÉSERVATION ===
Formulaire soumis - lancement du processus de réservation...
Données saisies: {...}
Calculs: {nights: X, pricePerNight: 15000, total: Y}
Données d'envoi à l'API: {...}
📡 Envoi de la réservation à l'API...
Réponse API status: 200 OK
✅ Réservation créée avec ID: 123
ℹ️ Paiement externe (Kikiapay) : intégration à venir
```

---

## 🚨 Si Ça Ne Fonctionne Pas

### **Problème 1 : SDK Kikiapay non présent / intégration incomplète**

**Cause :** L'intégration du SDK Kikiapay (ou du flux client) n'a pas été réalisée.

**Solution :**
1. Vérifiez la documentation Kikiapay pour le SDK client ou le flux redirect
2. Implémentez la clé publique côté client si nécessaire
3. Vérifiez la console et les erreurs réseau (F12 → Network)

### **Problème 2 : "Erreur: Réponse serveur invalide" ou "Erreur API"**

**Cause :** L'API ne répond pas ou retourne une erreur.

**Solution :**
1. Testez l'API directement :
```
http://localhost/ma-suites-hotel/api/reservations.php
```

2. Allez à `test-db.php` pour vérifier que la base de données est connectée
3. Vérifiez les logs Apache : `C:\xampp\apache\logs\error.log`

### **Problème 3 : La réservation est créée mais le checkout (Kikiapay) ne s'ouvre pas**

**Cause :** Intégration du checkout client non configurée ou flux redirect non implémenté.

**Solution :**
1. Vérifiez la documentation Kikiapay pour la méthode d'ouverture du checkout
2. Vérifiez que la clé publique (si nécessaire côté client) est définie
3. Vérifiez que le montant n'est pas 0 ou négatif
4. Rechargez la page et réessayez

### **Problème 4 : "Aucune chambre disponible"**

**Cause :** Les chambres ne se chargent pas depuis la base de données.

**Solution :**
1. Allez à `test-db.php` et vérifiez que 15 chambres sont affichées
2. Testez l'API : `http://localhost/ma-suites-hotel/api/chambres.php`
3. Vérifiez que `db.sql` a été importé

---

## 📱 Messages Console Clés

| Message | Signification |
|---------|---------------|
| `✓ Kikiapay SDK loaded successfully` | ✅ SDK est chargé |
| `✅ Réservation créée avec ID` | ✅ Réservation enregistrée |
| `ℹ️ Paiement Kikiapay` | ⚠️ Intégration Kikiapay requise |
| `❌ Kikiapay SDK not present` | ❌ Script Kikiapay ne s'est pas chargé |
| `Réponse API status: 500` | ❌ Erreur serveur |
| `❌ Erreur mise à jour réservation` | ⚠️ Le paiement s'est fait mais la mise à jour a échoué |

---

## 🔧 Commandes de Test dans la Console

Vous pouvez copier-coller ces commandes dans la console (F12) :

### Test 1 : Vérifier si le SDK Kikiapay est chargé (si utilisé)
```javascript
console.log('Kikiapay chargé ?', typeof Kikiapay !== 'undefined');
```

### Test 2 : Récupérer les chambres depuis l'API
```javascript
fetch('api/chambres.php').then(r => r.json()).then(d => console.log('Chambres:', d));
```

### Test 3 : Créer une réservation de test
```javascript
fetch('api/reservations.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
        nom: 'Test',
        email: 'test@example.com',
        telephone: '+22900000000',
        numero_chambre: 'CH-01',
        date_arrivee: new Date().toISOString(),
        date_depart: new Date(Date.now() + 86400000).toISOString(),
        nuit: 1,
        prix_total: 15000,
        statut: 'en_attente',
        payment_status: 'non_paye'
    })
}).then(r => r.json()).then(d => console.log('Réservation créée:', d));
```

---

## 📞 Si Vous Êtes Bloqué

1. **Ouvrez F12** → Console
2. **Remplissez le formulaire** et cliquez "Réserver et Payer"
3. **Copiez-collez tout** ce qui s'affiche en console
4. **Vérifiez** si l'une des erreurs ci-dessus s'applique
5. **Testez l'API** directement via `test-db.php`

---

## ✨ Résumé des Flux

### Flux Normal (Fonctionnement)

```
1. Page charge
   ↓
2. SDK Kikiapay se charge (si utilisé côté client)
   ↓
3. Vous remplissez le formulaire
   ↓
4. Vous cliquez "Réserver et Payer"
   ↓
5. Données envoyées à api/reservations.php
   ↓
6. ✅ Réservation créée (ID reçu)
   ↓
7. Checkout Kikiapay s'ouvre (ou redirection selon configuration)
   ↓
8. Vous payez
   ↓
9. ✅ Paiement réussi (confirmé via webhook côté serveur)
   ↓
10. Réservation mise à jour (statut = confirmée)
   ↓
11. 🎉 Modal de confirmation s'affiche
```

### Flux avec Erreur

Si n'importe quelle étape échoue, vous verrez une erreur rouge dans la console.

---

**Bon débogage ! 🔍**
