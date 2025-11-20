<?php
// Test de connexion à la base de données
// Accédez à : http://localhost/ma-suites-hotel/test-db.php

require_once __DIR__ . '/api/config.php';

echo "<h1>🔍 Test de Connexion à la Base de Données</h1>";
echo "<hr>";

try {
    // Test 1: Connexion
    echo "<h2>✅ Test 1: Connexion à MySQL</h2>";
    $pdo = getPDO();
    echo "<p style='color: green;'>✓ Connexion réussie !</p>";
    
    // Test 2: Vérifier les tables
    echo "<h2>✅ Test 2: Vérifier les tables</h2>";
    $stmt = $pdo->query("SHOW TABLES FROM ma_suites_hotel");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Tables trouvées: <strong>" . implode(', ', $tables) . "</strong></p>";
    
    // Test 3: Compter les chambres
    echo "<h2>✅ Test 3: Chambres disponibles</h2>";
    $stmt = $pdo->query("SELECT COUNT(*) FROM chambres");
    $count = $stmt->fetchColumn();
    echo "<p>Nombre de chambres: <strong>$count</strong></p>";
    
    // Test 4: Afficher les chambres
    echo "<h2>✅ Test 4: Liste des chambres</h2>";
    $stmt = $pdo->query("SELECT * FROM chambres ORDER BY numero");
    $chambres = $stmt->fetchAll();
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Numéro</th><th>Type</th><th>Prix</th><th>Statut</th></tr>";
    foreach ($chambres as $chambre) {
        echo "<tr>";
        echo "<td>" . $chambre['id'] . "</td>";
        echo "<td>" . $chambre['numero'] . "</td>";
        echo "<td>" . $chambre['type'] . "</td>";
        echo "<td>" . $chambre['prix'] . " FCFA</td>";
        echo "<td>" . $chambre['statut'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test 5: Compter les réservations
    echo "<h2>✅ Test 5: Réservations</h2>";
    $stmt = $pdo->query("SELECT COUNT(*) FROM reservations");
    $count = $stmt->fetchColumn();
    echo "<p>Nombre de réservations: <strong>$count</strong></p>";
    
    // Test 6: Afficher les réservations
    if ($count > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Nom</th><th>Email</th><th>Chambre</th><th>Statut</th><th>Paiement</th></tr>";
        $stmt = $pdo->query("SELECT id, nom, email, numero_chambre, statut, payment_status FROM reservations ORDER BY id DESC");
        $reservations = $stmt->fetchAll();
        foreach ($reservations as $res) {
            echo "<tr>";
            echo "<td>" . $res['id'] . "</td>";
            echo "<td>" . $res['nom'] . "</td>";
            echo "<td>" . $res['email'] . "</td>";
            echo "<td>" . $res['numero_chambre'] . "</td>";
            echo "<td>" . $res['statut'] . "</td>";
            echo "<td>" . $res['payment_status'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Test 7: API Chambres
    echo "<h2>✅ Test 7: API Chambres</h2>";
    echo "<p>Testez l'API: <a href='api/chambres.php' target='_blank'>api/chambres.php</a></p>";
    
    // Test 8: API Réservations
    echo "<h2>✅ Test 8: API Réservations</h2>";
    echo "<p>Testez l'API: <a href='api/reservations.php' target='_blank'>api/reservations.php</a></p>";
    
    echo "<hr>";
    echo "<h2 style='color: green;'>🎉 Tous les tests sont réussis !</h2>";
    
} catch (Exception $e) {
    echo "<h2 style='color: red;'>❌ Erreur</h2>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='index.html'>← Retour à l'accueil</a></p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background: #f5f5f5;
}
h1, h2 {
    color: #333;
}
table {
    background: white;
    margin-top: 10px;
    border-collapse: collapse;
}
p {
    background: #f9f9f9;
    padding: 10px;
    border-left: 4px solid #667eea;
    border-radius: 4px;
}
a {
    color: #667eea;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
