
</main>

<footer class="site-footer">
    <div class="footer-contenu">

        <!-- Colonne 1 : Présentation -->
        <div class="footer-colonne">
            <h4 class="footer-titre">🛒 MiniShop</h4>
            <p class="footer-texte">
                Votre boutique en ligne de matériel informatique.
                Des produits de qualité, livrés rapidement partout au Maroc.
            </p>
            <div class="footer-reseaux">
                <a href="#" aria-label="Facebook" title="Facebook">📘</a>
                <a href="#" aria-label="Instagram" title="Instagram">📷</a>
                <a href="#" aria-label="Twitter" title="Twitter">🐦</a>
                <a href="#" aria-label="LinkedIn" title="LinkedIn">💼</a>
            </div>
        </div>

        <!-- Colonne 2 : Navigation -->
        <div class="footer-colonne">
            <h4 class="footer-titre">Navigation</h4>
            <ul class="footer-liens">
                <li><a href="/minishop/index.php">Catalogue</a></li>
                <?php if (estConnecte()): ?>
                    <li><a href="/minishop/panier.php">Mon panier</a></li>
                <?php else: ?>
                    <li><a href="/minishop/connexion.php">Connexion</a></li>
                    <li><a href="/minishop/inscription.php">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Colonne 3 : Informations -->
        <div class="footer-colonne">
            <h4 class="footer-titre">Informations</h4>
            <ul class="footer-liens">
                <li><a href="#">À propos</a></li>
                <li><a href="#">Conditions générales</a></li>
                <li><a href="#">Politique de confidentialité</a></li>
                <li><a href="#">Livraison &amp; retours</a></li>
            </ul>
        </div>

        <!-- Colonne 4 : Contact -->
        <div class="footer-colonne">
            <h4 class="footer-titre">Contact</h4>
            <ul class="footer-liens footer-contact">
                <li>📍 Tanger, Maroc</li>
                <li>📞 +212 6 00 00 00 00</li>
                <li>✉️ <a href="mailto:loukilimourino.hafsa@etu.uae.ac.ma">contact@minishop.ma</a></li>
                <li>🕐 Lun–Sam : 9h – 18h</li>
            </ul>
        </div>

    </div>

    <!-- Barre de copyright -->
    <div class="footer-bas">
        <p>&copy; <?= date('Y') ?> <strong>MiniShop</strong> — Tous droits réservés.</p>
        <p class="footer-credit">
            Réalisé dans le cadre du mini-projet, module PHP — Licence IDAI
        </p>
    </div>
</footer>

</body>
</html>