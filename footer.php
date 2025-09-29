<style>
    .footer {
        background-color: #fff;
        color: #333;
        padding: 60px 20px 30px;
        font-family: 'Segoe UI', system-ui, sans-serif;
        border-top: 1px solid #eee;
        box-shadow: 0 -2px 15px rgba(0,0,0,0.05);
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        justify-content: space-between;
    }

    .footer-section {
        flex: 1 1 250px;
    }

    .footer-logo {
        height: 60px;
        width: 60px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #f5f5f5;
        margin-bottom: 20px;
        transition: transform 0.3s ease;
    }

    .footer-logo:hover {
        transform: scale(1.05);
    }

    .footer-section h3 {
        font-size: 1.3rem;
        margin-bottom: 20px;
        color: rgb(206, 60, 20);
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
    }

    .footer-section h3::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 3px;
        background-color: rgb(206, 60, 20);
        border-radius: 3px;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-section ul li {
        margin: 12px 0;
    }

    .footer-section ul li a {
        color: #333;
        text-decoration: none;
        font-size: 0.95rem;
        transition: color 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        position: relative;
    }

    .footer-section ul li a:hover {
        color: rgb(206, 60, 20);
    }

    .footer-section ul li a::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 0;
        height: 2px;
        background-color: rgb(206, 60, 20);
        transition: width 0.3s ease;
    }

    .footer-section ul li a:hover::after {
        width: 70%;
    }

    .footer-section p {
        font-size: 0.95rem;
        color: #555;
        margin: 15px 0;
        line-height: 1.6;
    }

    .contact-info {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 15px 0;
        color: #555;
        font-size: 0.95rem;
    }

    .social-icons {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }

    .social-icons a {
        color: #333;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }

    .social-icons a:hover {
        color: rgb(206, 60, 20);
        transform: translateY(-3px);
    }

    .footer-bottom {
        text-align: center;
        font-size: 0.85rem;
        margin-top: 50px;
        padding-top: 20px;
        border-top: 1px solid #eee;
        color: #777;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .footer-container {
            gap: 30px;
        }
    }

    @media (max-width: 768px) {
        .footer-container {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 30px;
        }

        .footer-section {
            width: 100%;
        }

        .footer-section h2::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .social-icons {
            justify-content: center;
        }
    }
</style>

<footer class="footer">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <div class="footer-container">
        <!-- Logo + description -->
        <div class="footer-section">
            <img src="img/Screenshot 2025-04-10 184948.png" alt="Logo" class="footer-logo">
            <p>Bienvenue sur notre boutique. Profitez d'une expérience de shopping en ligne agréable, rapide et sécurisée.</p>
        </div>

        <!-- Liens -->
        <div class="footer-section">
            <h3>Navigation</h3>
            <ul>
                <li><a href="homme.php"><i class="fas fa-chevron-right"></i> Produits Homme</a></li>
                <li><a href="#"><i class="fas fa-chevron-right"></i> Produits Femme</a></li>
                <li><a href="panier.php"><i class="fas fa-chevron-right"></i> Mon Panier</a></li>
                <li><a href="profil.php"><i class="fas fa-chevron-right"></i> Mon Profil</a></li>
                <li><a  for="contact"><i class="fas fa-chevron-right"></i> Contactez-nous</a></li>
            </ul>
        </div>

        <!-- Contact & Réseaux -->
        <div class="footer-section">
            <h3 id="concat">Contact</h3>
            <div class="contact-info">
                <i class="fas fa-envelope"></i>
                <span>support@boutique.com</span>
            </div>
            <div class="contact-info">
                <i class="fas fa-phone"></i>
                <span>+212 6 12 34 56 78</span>
            </div>
            <div class="contact-info">
                <i class="fas fa-map-marker-alt"></i>
                <span>Fès, Maroc</span>
            </div>

            <div class="social-icons">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        &copy; <?= date("Y") ?> Boutique en ligne. Tous droits réservés. | 
        <a href="#" style="color: #777; text-decoration: none;">Politique de confidentialité</a> | 
        <a href="#" style="color: #777; text-decoration: none;">Conditions générales</a>
    </div>
</footer>