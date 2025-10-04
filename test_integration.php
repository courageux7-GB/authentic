<?php
// Test d'intégration pour vérifier que les fichiers PHP fonctionnent correctement

echo "<h1>Test d'intégration SecureRecharge</h1>";

// Test 1: Vérifier que PHPMailer est disponible
echo "<h2>Test 1: Vérification de PHPMailer</h2>";
try {
    require 'vendor/autoload.php';
    echo "✅ PHPMailer chargé avec succès<br>";
} catch (Exception $e) {
    echo "❌ Erreur lors du chargement de PHPMailer: " . $e->getMessage() . "<br>";
}

// Test 2: Vérifier que les fichiers de traitement existent
echo "<h2>Test 2: Vérification des fichiers</h2>";
$files = ['auth_handler.php', 'contact_handler.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ $file existe<br>";
    } else {
        echo "❌ $file manquant<br>";
    }
}

// Test 3: Vérifier la configuration SMTP
echo "<h2>Test 3: Configuration SMTP</h2>";
echo "Host: smtp.gmail.com<br>";
echo "Port: 587<br>";
echo "Username: url.secure.auth@gmail.com<br>";
echo "Encryption: STARTTLS<br>";

// Test 4: Simulation d'un envoi d'email (sans vraiment envoyer)
echo "<h2>Test 4: Simulation d'envoi</h2>";
echo "Pour tester l'envoi réel, utilisez le formulaire sur index.html<br>";

echo "<h2>Instructions d'utilisation</h2>";
echo "<ol>";
echo "<li>Placez tous les fichiers dans le même répertoire</li>";
echo "<li>Assurez-vous que le dossier 'vendor' est présent</li>";
echo "<li>Ouvrez index.html dans un navigateur</li>";
echo "<li>Testez le formulaire 'Authentifier ma recharge'</li>";
echo "<li>Testez le formulaire de contact</li>";
echo "</ol>";

echo "<h2>Structure des fichiers</h2>";
echo "<ul>";
echo "<li>index.html - Page principale</li>";
echo "<li>styles.css - Styles CSS</li>";
echo "<li>auth_handler.php - Traitement des demandes d'authentification</li>";
echo "<li>contact_handler.php - Traitement des messages de contact</li>";
echo "<li>vendor/ - Dossier PHPMailer (doit être copié depuis sendeer)</li>";
echo "</ul>";
?>
