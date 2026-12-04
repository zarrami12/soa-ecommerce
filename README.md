# SOA E-Commerce (PHP / MVC / MySQL)

Application e-commerce développée en PHP reposant sur une Architecture Orientée Services (SOA) couplée au patron MVC (XML et JSON).

## Architecture du projet
- client_mvc/ : Application cliente (Frontend MVC)
- services_mvc/ : Fournisseur de services (Backend SOA : affichage, produit, commande)
- services_mvc/views/format_view.php : Sérialisation des réponses en XML ou JSON

## Installation
1. Cloner le dépôt dans www (WAMP) ou htdocs (XAMPP).
2. Configurer la base de données dans services_mvc/config/db.php.
3. Lancer Apache et MySQL.
