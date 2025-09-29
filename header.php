<?php
//  Vérification de la connexion utilisateur
$estConnecte = isset($_SESSION['user']);
$estResponsable = $estConnecte && ($_SESSION['user']['role'] === 'responsable');
$prenomUtilisateur = $estConnecte ? htmlspecialchars($_SESSION['user']['prenom']) : 'Invité';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header E-Commerce</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        
        header {
            top: 0;
            background: #fff;
            width: 100%;
            height: 80px;
            padding: 8px 2%;
            margin: 0;
            position: fixed;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            z-index: 1000;
            display: flex;
            align-items: center;
        }  
        
        nav {
            width: 100%;
        }
        
        nav ul {
            display: flex;
            align-items: center;
            list-style: none;
            justify-content: space-between;
            height: 100%;
            gap: 10px;
        }
        
        nav li {
            position: relative;
            height: 100%;
            display: flex;
            align-items: center;
        }
        
        .logo {
            height: 60px;
            width: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #f5f5f5;
            transition: transform 0.3s ease;
        }
        
        .logo:hover {
            transform: scale(1.05);
        }
        
        nav a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            height: 100%;
            transition: color 0.3s ease;
            position: relative;
        }
        
        nav a:hover {
            color: rgb(206, 60, 20);
        }
        
        /* Effet de soulignement */
        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 70%;
            height: 3px;
            background-color: rgb(206, 60, 20);
            border-radius: 3px;
            transition: transform 0.3s ease;
        }
        
        nav a:hover::after,
        nav a.active::after {
            transform: translateX(-50%) scaleX(1);
        }
        
        .welcome {
            font-weight: 500;
            color: #555;
            padding: 0 1rem;
            white-space: nowrap;
        }
        
        .logo_cart {
            height: 24px;
            width: 24px;
            transition: transform 0.3s ease;
        }
        
        .logo_cart:hover {
            transform: scale(1.1);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            nav ul {
                gap: 5px;
            }
            
            nav a {
                padding: 0.5rem 0.8rem;
                font-size: 0.9rem;
            }
            
            .welcome {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            header {
                height: auto;
                padding: 10px 2%;
                position: relative;
            }
            
            nav ul {
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
                padding: 5px 0;
            }
            
            nav li {
                margin: 5px 0;
            }
            
            .logo {
                height: 50px;
                width: 50px;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><img class="logo" src="img/Screenshot 2025-04-10 184948.png" alt="Logo"></li>
                <li><a href="homme.php">Home</a></li>
                <?php if($estResponsable): ?>
                    <li><a href="espace-responsable.php">Espace responsable</a></li>
                    <li><a href="assigner_categories.php">categories</a></li>
                <?php endif ;?>
                <?php if($estConnecte):?>
                  <li><a href="profil.php">Profil</a></li>
                  <li><span class="welcome">Bienvenue,<?= $prenomUtilisateur ?></span></li>
                  <li><a href="deconnection.php">Déconnection</a></li>
                  <?php else:?>
                <li><a href="connection.php">Connection</a></li>
                <li><a href="inscription.php">Inscription</a></li>
                <?php endif;?>
                <li><a href="panier.php"><img class="logo_cart" src="img/logo_cart.png" alt="Panier"></a></li>
            </ul>
        </nav>
    </header>

    <script>
        // Gestion de la classe activeindex pour la navigation
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop() || 'index.html';
            const navLinks = document.querySelectorAll('nav a');
            
            navLinks.forEach(link => {
                const linkPage = link.getAttribute('href');
                
                // Vérifie si le lien correspond à la page actuelle
                if (currentPage === linkPage) {
                    link.classList.add('active');
                }
                
                // Gestion du clic pour les ancres (#)
                link.addEventListener('click', function(e) {
                    if (link.getAttribute('href').startsWith('#')) {
                        e.preventDefault();
                        
                        // Retire active de tous les liens
                        navLinks.forEach(l => l.classList.remove('active'));
                        
                        // Ajoute active au lien cliqué
                        link.classList.add('active');
                    }
                });
            });
        });
    </script>
</body>
</html>