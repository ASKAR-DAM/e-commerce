<?php
// confidentialite.php - Version avec design et image
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique de Confidentialité</title>
    <style>
        /* Styles principaux avec palette de couleurs */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #333;
            min-height: 100vh;
        }
        
        /* Header avec image de bienvenue */
        .welcome-header {
            background: linear-gradient(135deg, #2c3e50 0%, #4a6491 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
            position: relative;
            border-bottom: 5px solid #3498db;
        }
        
        /* Image de bienvenue ronde */
        .welcome-avatar {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 4px solid #3498db;
            background: white;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .welcome-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .welcome-text {
            display: inline-block;
            background: rgba(255,255,255,0.1);
            padding: 10px 20px;
            border-radius: 30px;
            margin-top: 10px;
            font-size: 0.9em;
            backdrop-filter: blur(5px);
        }
        
        /* Contenu principal */
        .main-content {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        /* Carte avec fond blanc */
        .privacy-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }
        
        /* Sections colorées */
        .section {
            margin-bottom: 30px;
            padding: 25px;
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .section:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        /* Palette de 4 couleurs pour les sections */
        .section:nth-child(1) {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            border-left: 5px solid #2196f3;
        }
        
        .section:nth-child(2) {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            border-left: 5px solid #9c27b0;
        }
        
        .section:nth-child(3) {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border-left: 5px solid #4caf50;
        }
        
        .section:nth-child(4) {
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            border-left: 5px solid #ff9800;
        }
        
        .section:nth-child(5) {
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd9 100%);
            border-left: 5px solid #e91e63;
        }
        
        /* Titres des sections */
        .section h2 {
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section h2::before {
            content: "";
            display: inline-block;
            width: 30px;
            height: 30px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .section:nth-child(1) h2::before { content: "1"; color: #2196f3; }
        .section:nth-child(2) h2::before { content: "2"; color: #9c27b0; }
        .section:nth-child(3) h2::before { content: "3"; color: #4caf50; }
        .section:nth-child(4) h2::before { content: "4"; color: #ff9800; }
        .section:nth-child(5) h2::before { content: "5"; color: #e91e63; }
        
        /* Liste stylée */
        .styled-list {
            list-style: none;
            padding: 0;
        }
        
        .styled-list li {
            padding: 10px 0;
            padding-left: 35px;
            position: relative;
            border-bottom: 1px dashed rgba(0,0,0,0.1);
        }
        
        .styled-list li:last-child {
            border-bottom: none;
        }
        
        .styled-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            top: 10px;
            width: 25px;
            height: 25px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #2c3e50;
        }
        
        /* Bouton de retour */
        .back-button {
            display: inline-block;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            margin-top: 20px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .back-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
            background: linear-gradient(135deg, #2980b9 0%, #2573a7 100%);
        }
        
        /* Footer */
        .page-footer {
            text-align: center;
            padding: 30px;
            background: #2c3e50;
            color: white;
            margin-top: 50px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .welcome-avatar {
                position: static;
                margin: 0 auto 20px;
                display: block;
            }
            
            .privacy-card {
                padding: 20px;
            }
            
            .section {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header avec image de bienvenue -->
    <div class="welcome-header">
        <div class="welcome-avatar">
            <!-- Remplacez "femme.jpg" par le chemin de votre image -->
            <img src="web.jpeg" alt="Accueil" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 100 100\"><circle cx=\"50\" cy=\"50\" r=\"45\" fill=\"%233498db\"/><text x=\"50\" y=\"60\" text-anchor=\"middle\" fill=\"white\" font-size=\"40\">👩</text></svg>'">
        </div>
        
        <h1 style="margin: 0; font-size: 2.5em;">🔐 Politique de Confidentialité</h1>
        <p style="opacity: 0.9; margin: 10px 0 0;">Votre sécurité numérique est notre priorité</p>
        <div class="welcome-text">Bienvenue ! Nous protégeons vos données avec soin</div>
    </div>
    
    <!-- Contenu principal -->
    <div class="main-content">
        <div class="privacy-card">
            <p style="text-align: center; color: #666; font-size: 1.1em; margin-bottom: 40px;">
                <strong>Dernière mise à jour : <?php echo date('d/m/Y'); ?></strong><br>
                Cette politique décrit comment nous traitons vos informations personnelles.
            </p>
            
            <!-- Section 1 -->
            <div class="section">
                <h2>📋 Données Collectées</h2>
                <ul class="styled-list">
                    <li><strong>Informations personnelles</strong> : Nom, prénom, adresse postale</li>
                    <li><strong>Coordonnées</strong> : Email et numéro de téléphone</li>
                    <li><strong>Données de commande</strong> : Historique d'achats et préférences</li>
                    <li><strong>Données techniques</strong> : Adresse IP, navigateur, appareil</li>
                    <li><strong>Informations de paiement</strong> : Sécurisées via nos partenaires</li>
                </ul>
            </div>
            
            <!-- Section 2 -->
            <div class="section">
                <h2>🎯 Utilisation des Données</h2>
                <ul class="styled-list">
                    <li>Traiter et livrer vos commandes efficacement</li>
                    <li>Gérer votre compte client et vos préférences</li>
                    <li>Répondre à vos questions et demandes d'assistance</li>
                    <li>Améliorer continuellement nos services</li>
                    <li>Personnaliser votre expérience de navigation</li>
                    <li>Vous informer des offres (avec votre consentement)</li>
                </ul>
            </div>
            
            <!-- Section 3 -->
            <div class="section">
                <h2>🛡️ Protection des Données</h2>
                <ul class="styled-list">
                    <li><strong>Chiffrement SSL</strong> pour toutes les transmissions</li>
                    <li><strong>Serveurs sécurisés</strong> avec protection avancée</li>
                    <li><strong>Accès restreint</strong> au personnel autorisé uniquement</li>
                    <li><strong>Audits réguliers</strong> de sécurité</li>
                    <li><strong>Sauvegardes quotidiennes</strong> des données</li>
                    <li><strong>Formation</strong> continue de notre équipe à la protection des données</li>
                </ul>
                <p style="margin-top: 15px; padding: 15px; background: rgba(255,255,255,0.5); border-radius: 5px;">
                    <strong>💡 Engagement :</strong> Nous ne vendons ni ne louons jamais vos données à des tiers.
                </p>
            </div>
            
            <!-- Section 4 -->
            <div class="section">
                <h2>🍪 Gestion des Cookies</h2>
                <ul class="styled-list">
                    <li><strong>Cookies essentiels</strong> : Indispensables au fonctionnement (panier, connexion)</li>
                    <li><strong>Cookies analytiques</strong> : Pour comprendre l'usage de notre site</li>
                    <li><strong>Cookies de préférences</strong> : Mémorisent vos choix et paramètres</li>
                    <li><strong>Cookies marketing</strong> : Uniquement avec votre autorisation préalable</li>
                </ul>
                <p style="margin-top: 15px;">
                    <strong>Contrôle :</strong> Vous pouvez gérer les cookies via les paramètres de votre navigateur.
                </p>
            </div>
            
            <!-- Section 5 -->
            <div class="section">
                <h2>⚖️ Vos Droits (RGPD)</h2>
                <ul class="styled-list">
                    <li><strong>Droit d'accès</strong> : Consulter vos données personnelles</li>
                    <li><strong>Droit de rectification</strong> : Corriger les informations inexactes</li>
                    <li><strong>Droit à l'effacement</strong> : Demander la suppression de vos données</li>
                    <li><strong>Droit à la portabilité</strong> : Recevoir vos données dans un format standard</li>
                    <li><strong>Droit d'opposition</strong> : Vous opposer au traitement de vos données</li>
                    <li><strong>Droit de retrait</strong> : Retirer votre consentement à tout moment</li>
                </ul>
                
                <div style="background: linear-gradient(135deg, #e8f4fc 0%, #d1e7ff 100%); padding: 20px; border-radius: 10px; margin-top: 20px;">
                    <h3 style="color: #2c3e50; margin-top: 0;">📬 Contact Protection des Données</h3>
                    <p><strong>Email :</strong> <a href="mailto:askardamjeromeenastic7@gmail.com" style="color: #3498db;">askardamjeromeenastic7@gmail.com</a></p>
                    <p><strong>Téléphone :</strong> +235 66 93 48 39</p>
                    <p><strong>Adresse :</strong> Service Données Personnelles<br>123 Avenue de la Boutique, Ndjaména</p>
                    <p><em>Nous répondons sous 30 jours maximum</em></p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="index.php" class="back-button">← Retour à l'Accueil</a>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="page-footer">
        <p>&copy; <?php echo date('Y'); ?> Boutique en Ligne. Tous droits réservés.</p>
        <p style="opacity: 0.8; font-size: 0.9em;">Protection de vos données personnelles</p>
    </div>
</body>
</html>