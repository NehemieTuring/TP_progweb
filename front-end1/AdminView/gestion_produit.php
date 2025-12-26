<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Jerma Shopping</title>
        <link rel="stylesheet" href="./assets/css/gestion_produit.css" />
    </head>

    <body>
        <!-- Contenu principal -->
        <div class="main-content">
            <!--Filters-->
            <div class="filters">
                <div class="userFilter">
                    <label for="userType"></label>
                    <select id="userType">
                        <option>HOMMES</option>
                        <option>FEMMES</option>
                        <option>ENFANTS</option>
                        <option>SOLDES</option>
                    </select> 
                </div>

                <div class="filter">
                    <label for="type">Type:</label>
                    <select id="type">
                        <option>Tous</option>
                        <option>Chaussures</option>
                        <option>Pantalons</option>
                        <option>Hauts</option>
                        <option>Ensembles</option>
                        <option>Accessoires</option>
                    </select> 
                
                    <label for="tri">Trier par:</label>
                    <select id="tri">
                        <option>récent</option>
                        <option>prix</option>
                        <option>ordre alphabétique</option>
                        <option>nombre en stocke</option>
                    </select>
                </div>

                <!--bouton d'ajout de produit-->
                <div class="ajouter">
                    <span style="font-size: 26px; color: #433F3F">&#43;</span>
                </div>
            </div>

            <!--compteur-->
            <div class="productCounter">
                <strong id="productCount" style="color: #25A95C">0</strong> produits enregistrés
            </div>

            <!--Liste des produits-->
            <ul id="productList"></ul>
        </div>
    </body>
</html>
