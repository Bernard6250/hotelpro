# 🔗 Connexion du Site à la Base de Données

## ✅ Étapes pour Connecter Votre Site

### **Étape 1️⃣ : Importer la Base de Données**

Vous avez deux options :

#### **Option A - Via PhpMyAdmin (Facile)**

1. Lancez **XAMPP** (Apache + MySQL doivent être verts ✅)
2. Ouvrez `http://localhost/phpmyadmin`
3. Connectez-vous (utilisateur: `root`, pas de mot de passe)
4. Cliquez sur l'onglet **SQL** en haut
5. Copiez-collez **tout le contenu** du fichier `db.sql`
6. Cliquez sur **Exécuter**

**C'est fait !** La base de données `ma_suites_hotel` est créée avec les 15 chambres.

#### **Option B - Via Terminal**

```bash
# PowerShell ou CMD
cd C:\xampp\mysql\bin
mysql -u root < "C:\xampp\htdocs\ma-suites-hotel\db.sql"
```

---

### **Étape 2️⃣ : Vérifier la Configuration**

Votre `api/config.php` est déjà configuré pour XAMPP avec :
- **Hôte** : `127.0.0.1`
- **Base de données** : `ma_suites_hotel`
- **Utilisateur** : `root`
- **Mot de passe** : (vide)

✅ **Aucune modification nécessaire !**

---

### **Étape 3️⃣ : Tester la Connexion**

Accédez à :
```
http://localhost/ma-suites-hotel/test-db.php
```

Vous verrez :
- ✅ Connexion réussie
- ✅ Tables trouvées (chambres, reservations, contacts)
- ✅ 15 chambres (5 Standard CH-01 à CH-05 + 10 Luxe CH-201 à CH-210)
- ✅ API Chambres fonctionnelle
- ✅ API Réservations fonctionnelle

Si tout est vert → **Vous êtes prêt ! 🎉**

---

## 🧪 Tester l'API Directement

### **Récupérer les Chambres**
```
http://localhost/ma-suites-hotel/api/chambres.php
```
Vous verrez une liste JSON de toutes les chambres.

### **Récupérer les Réservations**
```
http://localhost/ma-suites-hotel/api/reservations.php
```
Vous verrez une liste JSON des réservations.

---

## 📋 Structure de la Base de Données

### **Table `chambres` (15 chambres)**
```sql
SELECT * FROM chambres;
```

| Numéro | Type | Prix | Statut |
|--------|------|------|--------|
| CH-01 à CH-05 | Standard | 15 000 FCFA | libre |
| CH-201 à CH-210 | Luxe | 25 000 FCFA | libre |

### **Table `reservations`**
```sql
SELECT * FROM reservations;
```

Colonnes : `id`, `nom`, `email`, `telephone`, `numero_chambre`, `date_arrivee`, `date_depart`, `nuit`, `prix_total`, `statut`, `payment_status`

### **Table `contacts`**
```sql
SELECT * FROM contacts;
```

---

## ✨ Noms de Colonnes Mis à Jour

L'API accepte maintenant les deux formats :

| Colonne DB | Alias Accepté | Utilité |
|------------|---------------|---------|
| `nom` | `nom_complet` | Nom du client |
| `nuit` | `nombre_nuits` | Nombre de nuits |
| `prix_total` | `montant_total` | Montant total |
| `payment_status` | `statut_paiement` | Statut du paiement |

**Exemple :** Vous pouvez envoyer les deux et l'API comprendra ! 🎯

---

## 🔗 Maintenant Vous Pouvez :

1. ✅ Accéder à `index.html` (accueil)
2. ✅ Aller à `reservation.html` (réservation)
3. ✅ Remplir le formulaire
4. ✅ Cliquer "Réserver et Payer"
5. ✅ La réservation s'enregistre dans la base de données
6. ✅ Le checkout Kikiapay (ou le flux choisi) s'ouvre pour le paiement (si configuré)

---

## 🐛 Dépannage

| Problème | Solution |
|----------|----------|
| "No database connection" | Vérifiez que MySQL est démarré dans XAMPP |
| "Table not found" | Importez le `db.sql` (Étape 1) |
| API retourne une erreur | Testez `test-db.php` pour voir le diagnostic |
| Les chambres ne s'affichent pas | Vérifiez que 15 chambres sont dans la base (test-db.php) |

---

## ✅ Checklist Finale

- [ ] XAMPP démarré (Apache + MySQL verts)
- [ ] `db.sql` importé dans PhpMyAdmin
- [ ] `test-db.php` montre ✅ partout
- [ ] Accédez à `reservation.html`
- [ ] Remplissez un formulaire de test
- [ ] Vérifiez que la réservation apparaît dans `test-db.php`
 - [ ] Testez le paiement Kikiapay (integration à venir)
 - [ ] Testez le paiement Kikiapay (integration à venir)

---

**C'est tout ! Votre site est maintenant connecté à la base de données ! 🚀**
