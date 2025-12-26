<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jerma Shopping</title>
    <link rel="stylesheet" href="./assets/css/header.css" />
    <link rel="stylesheet" href="./assets/css/men_page.css" />
    <link rel="stylesheet" href="./assets/css/footer.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <!--Header-->
    <header>
      <div class="top-bar">
        <p>Livraison Gratuite à partir de 50 000 CFA</p>

        <div class="langue">
          <i class="fa-solid fa-globe"></i>
          <select id="lang-switch">
            <option value="fr" selected>Français</option>
            <option value="en">English</option>
          </select>
        </div>
      </div>

      <div class="main-header container">
        <a href="./index.html"><div class="logo">JERMA SHOPPING</div></a>

        <nav class="nav-menu">
          <a href="./men_page.html">HOMMES</a>
          <a href="./women_page.html">FEMMES</a>
          <a href="./enfant.html">ENFANTS</a>
          <a href="./solde.html">SOLDES</a>
        </nav>

        <div class="actions">
          <a href="./recherche.html"
            ><i class="fa-solid fa-magnifying-glass"></i
          ></a>
          <a href="./panier.html"><i class="fa-solid fa-cart-shopping"></i></a>
          <a href="./connexion.html"><i class="fa-regular fa-user"></i></a>
        </div>

        <button class="burger"><i class="fa-solid fa-bars"></i></button>
      </div>
    </header>

    <!--Categories-->
    <div class="rectangle">
      <button class="rounded-btn">CHAUSSURES</button>
      <button class="rounded-btn">PANTALONS</button>
      <button class="rounded-btn selected">HAUTS</button>
      <button class="rounded-btn">ENSEMBLES</button>
      <button class="rounded-btn">ACCESSOIRES</button>
    </div>

    <div class="page-layout">
      <!-- Sidebar -->
      <aside class="sidebar">
        <h4 class="highlightable">Nouveautés<span class="dot"></span></h4>
        <hr />
        <h4>Populaire</h4>
        <ul>
          <li class="highlightable">Gen Z (14-25 ans)</li>
          <li class="highlightable">Millennials (26-40 ans)</li>
          <li class="highlightable">Génération X / Seniors (41 ans+)</li>
        </ul>
        <hr />

        <h4>Style / Thème</h4>
        <ul>
          <li class="highlightable">Casual / Décontracté</li>
          <li class="highlightable">Business / Travail</li>
          <li class="highlightable">Sport / Fitness</li>
          <li class="highlightable">Rétro / Vintage</li>
          <li class="highlightable">Élégant / Soirée</li>
        </ul>
        <hr />

        <h4>Promotions / Collections</h4>
        <ul>
          <li class="highlightable">Soldes / Promotions</li>
          <li class="highlightable">Best-sellers</li>
          <li class="highlightable">Éco-responsable / Durable</li>
          <li class="highlightable">Collection limitée</li>
        </ul>
        <hr />

        <h4>Filtres rapides</h4>

        <h5>Couleur</h5>
        <ul>
          <li>
            <label><input type="checkbox" /> Rouge</label>
          </li>
          <li>
            <label><input type="checkbox" /> Bleu</label>
          </li>
          <li>
            <label><input type="checkbox" /> Vert</label>
          </li>
          <li>
            <label><input type="checkbox" /> Noir</label>
          </li>
        </ul>

        <h5>Matière</h5>
        <ul>
          <li>
            <label><input type="checkbox" /> Coton</label>
          </li>
          <li>
            <label><input type="checkbox" /> Laine</label>
          </li>
          <li>
            <label><input type="checkbox" /> Synthétique</label>
          </li>
        </ul>

        <h5>Disponibilité</h5>
        <ul>
          <li>
            <label><input type="checkbox" /> En stock</label>
          </li>
          <li>
            <label><input type="checkbox" /> Précommande</label>
          </li>
        </ul>

        <h5>Taille</h5>
        <ul>
          <li>
            <label><input type="checkbox" /> S</label>
          </li>
          <li>
            <label><input type="checkbox" /> M</label>
          </li>
          <li>
            <label><input type="checkbox" /> L</label>
          </li>
          <li>
            <label><input type="checkbox" /> XL</label>
          </li>
        </ul>
      </aside>

      <!-- Contenu principal -->
      <div class="main-content">
        <!--Filtres-->
        <div class="filters">
          <div class="filter">
            <label for="taille">Taille:</label>
            <select id="taille">
              <option value="" selected disabled hidden></option>
              <option>S</option>
              <option>M</option>
              <option>L</option>
              <option>XL</option>
              <option>2XL</option>
              <option>3XL</option>
            </select>
          </div>

          <div class="filter">
            <label for="categorie">Catégorie:</label>
            <select id="categorie">
              <option value="" selected disabled hidden></option>
              <option>Sport</option>
              <option>Veste</option>
              <option>T-shirt</option>
              <option>autres...</option>
            </select>
          </div>

          <div class="filter">
            <label for="prix">Prix(XAF):</label>
            <select id="prix">
              <option value="" selected disabled hidden></option>
              <option>5000</option>
              <option>10000</option>
              <option>20000</option>
              <option>autres...</option>
            </select>
          </div>

          <div class="filter">
            <label for="prix">Marque:</label>
            <select id="marque">
              <option value="" selected disabled hidden></option>
              <option>Luis Vuitton</option>
              <option>Nike</option>
              <option>Adidas</option>
              <option>Calvin Klein</option>
              <option>autres...</option>
            </select>
          </div>

          <!--tri-->
          <div class="tri">
            <label for="tri">Trier par:</label>
            <select id="tri">
              <option value="" selected disabled hidden></option>
              <option>récent</option>
              <option>ordre alphabétique</option>
              <option>prix</option>
              <option>autres...</option>
            </select>
          </div>
        </div>

        <section class="first-video-section">
          <div class="video-container">
            <video autoplay muted loop playsinline>
              <source
                src="assets/videos/Robert Pattinson Embodies the Dior Spring 2023 Men s Campaign.mp4"
                type="video/mp4"
              />
            </video>
            <div class="overlay-hero"></div>
          </div>

          <div class="video-text">
            <h2>Nouvelle Collection DIOR 2025</h2>
            <p>
              Élégance, style et classe — Robert Pattinson incarne la campagne
              masculine Dior Printemps 2025.
            </p>
            <button class="cta-btn">Découvrir la Collection</button>
          </div>
        </section>

        <!--Products-->
        <div id="produit-1" class="grille-de-produits">
          <!--produit 1-->
          <div class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/736x/b2/a0/52/b2a052fb7a9beb29fe830852dffd47fc.jpg"
                title="Sportwear"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-light-golden-yellow"></span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">
              Barcelona 25-26 Away Kit
            </h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Nike Mamba FC Barcelona 25-26 Away Kit
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled"
                >&#9733; &#9733; &#9733; &#9733; &#9733;</span
              >
              <span style="font-size: 12px; color: green">(5869)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">12000XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 2-->
          <div id="produit-2" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/1200x/b8/18/1c/b8181ce9d735b6f2def2032e3dc63dce.jpg"
                title="Long Sleeve Shirt"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-light-blue"></span>
              <span class="color-dot color-black"></span>
              <span class="color-dot color-grey"></span>
              <span class="color-dot color-light-red"></span>
              <span class="color-dot color-pink"></span>
              <span class="color-dot more-colors">+5</span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">
              Open Front Long Sleeve Shirt
            </h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Spring/Autumn Casual Business Plaid Patchwork
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled">&#9733; &#9733; &#9733;</span>
              <span class="star half">&#9733;</span>
              <span class="star empty">&#9733;</span>
              <span style="font-size: 12px; color: green">(1338)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">6500XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 3-->
          <div id="produit-3" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/736x/86/79/6d/86796dc0c8164840d7a476b0ee143e65.jpg"
                title="Tunic Suit"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-white"></span>
              <span class="color-dot color-black"></span>
              <span class="color-dot color-grey"></span>
              <span class="color-dot color-red"></span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">
              Traditional Uniform Groom Dress
            </h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Chinese Tunic Suits Mandarin Collar Formal Jacket Slim
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled"
                >&#9733; &#9733; &#9733; &#9733; &#9733;</span
              >
              <span style="font-size: 12px; color: green">(3409)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">17000XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 4-->
          <div id="produit-4" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/1200x/08/4d/24/084d24434a1de87b9e26213846299d97.jpg"
                title="Sports Jacket"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-dark-blue"></span>
              <span class="color-dot color-orange"></span>
              <span class="color-dot color-green"></span>
              <span class="color-dot color-yellow"></span>
              <span class="color-dot color-brown"></span>
              <span class="color-dot more-colors">+3</span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">
              Baseball Uniform Jacket
            </h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Casual Outdoor Sports Stand Collar Zipper Jacket
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled">&#9733; &#9733; &#9733;</span>
              <span class="star empty">&#9733; &#9733;</span>
              <span style="font-size: 12px; color: green">(875)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">8000XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 5-->
          <div id="produit-5" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/736x/42/1e/ff/421eff7ae9a0a5d48f1d222c20bf281e.jpg"
                title="Pullover"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-light-brown"></span>
              <span class="color-dot color-indigo"></span>
              <span class="color-dot color-blue"></span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">
              Manfinity Sporsity Men Slogan
            </h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Graphic Two Tone Varsity Jacket
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled">&#9733; &#9733; &#9733; &#9733;</span>
              <span class="star empty">&#9733;</span>
              <span style="font-size: 12px; color: green">(2002)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">10000XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 6-->
          <div id="produit-6" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/1200x/05/b6/10/05b6107c5bc8e694d1b4948994af160d.jpg"
                title="Summer Shirt"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-black"></span>
              <span class="color-dot color-blue"></span>
              <span class="color-dot color-pink"></span>
              <span class="color-dot color-red"></span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">Summer print shirt</h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Striped & Letter Graphic Patch Detail Short Sleeve
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled">&#9733; &#9733; &#9733;</span>
              <span class="star half">&#9733;</span>
              <span class="star empty">&#9733;</span>
              <span style="font-size: 12px; color: green">(1036)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">4000XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 7-->
          <div id="produit-7" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/736x/1c/c1/47/1cc14744915f9056b2aa74c37e6b9aab.jpg"
                title="Corset"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-white"></span>
              <span class="color-dot color-black"></span>
              <span class="color-dot color-grey"></span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">Gilet Gentleman</h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Gilet pour smoking 3 pièces avec noeud papillon
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled">&#9733; &#9733; &#9733;</span>
              <span class="star half">&#9733;</span>
              <span class="star empty">&#9733;</span>
              <span style="font-size: 12px; color: green">(998)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">4500XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 8-->
          <div id="produit-8" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/736x/f4/1c/4d/f41c4d80edab57caa580aab4bbd0ab7d.jpg"
                title="Veste"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-dark-grey"></span>
              <span class="color-dot color-dark-blue"></span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">Veste de service</h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Veste de costume élégant et sur mesure
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled">&#9733; &#9733; &#9733; &#9733;</span>
              <span class="star half">&#9733;</span>
              <span style="font-size: 12px; color: green">(2505)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">13000XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 9-->
          <div id="produit-9" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/736x/04/bc/45/04bc45275f94eed46ecacc4f49e93d4a.jpg"
                title="Manteau pour costume"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-dark-blue"></span>
              <span class="color-dot color-black"></span>
              <span class="color-dot color-grey"></span>
              <span class="color-dot color-dark-grey"></span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">
              Slim fit Winter coat
            </h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Elegant Trench Coats Wool Winter Long Jackets
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled"
                >&#9733; &#9733; &#9733; &#9733; &#9733;</span
              >
              <span style="font-size: 12px; color: green">(4137)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">16500XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 10-->
          <div id="produit-10" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/736x/bb/1c/06/bb1c0617ee42e58becf1d02e6d5d394e.jpg"
                title="T-Shirt"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-black"></span>
              <span class="color-dot color-blue"></span>
              <span class="color-dot color-red"></span>
              <span class="color-dot color-violet"></span>
              <span class="color-dot color-yellow"></span>
              <span class="color-dot more-colors">+2</span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">
              MHA designed t-shirt
            </h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              MHA Anime t-shirt with representaton of Shoto Todoroki
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled">&#9733; &#9733; &#9733; &#9733;</span>
              <span class="star half">&#9733;</span>
              <span style="font-size: 12px; color: green">(3470)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">5000XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 11-->
          <div id="produit-11" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/1200x/08/24/13/082413fb74e6e334623c998e302d08a1.jpg"
                title="Polo T-Shirt"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-light-brown"></span>
              <span class="color-dot color-light-golden-yellow"></span>
              <span class="color-dot color-indigo"></span>
              <span class="color-dot color-white"></span>
              <span class="color-dot color-orange"></span>
              <span class="color-dot more-colors">+8</span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">
              Polo à manches courtes
            </h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">LACOSTE regular fit</p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled">&#9733; &#9733; &#9733; &#9733;</span>
              <span class="star empty">&#9733;</span>
              <span style="font-size: 12px; color: green">(2244)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">5500XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>

          <!--produit 12-->
          <div id="produit-12" class="produit">
            <!--image-->
            <figure>
              <img
                class="img"
                src="https://i.pinimg.com/736x/68/71/7a/68717a602c361637da027b36a222d338.jpg"
                title="Survette de sport"
              />
            </figure>
            <!--couleurs-->
            <div class="color-options">
              <span class="color-dot color-red"></span>
              <span class="color-dot color-blue"></span>
              <span class="color-dot color-yellow"></span>
              <span class="color-dot color-green"></span>
              <span class="color-dot color-orange"></span>
              <span class="color-dot more-colors">+10</span>
            </div>
            <!--nom du produit-->
            <h4 style="margin-top: 0; margin-bottom: 0">Adicolor Firebird</h4>
            <!--description-->
            <p style="margin-top: 5px; margin-bottom: 0">
              Adidas Original veste de survêtement
            </p>
            <!--rating-->
            <div class="star-rating">
              <span class="star filled">&#9733; &#9733; &#9733;</span>
              <span class="star half">&#9733;</span>
              <span class="star empty">&#9733;</span>
              <span style="font-size: 12px; color: green">(965)</span>
            </div>
            <!--Prix-->
            <h2 style="margin-top: 5px; margin-bottom: 30px">8500XAF</h2>
            <!--Ajouter au panier-->
            <div class="ajouter">
              <span style="margin-right: 5px; font-size: 18px">&#43;</span>
              Ajouter au panier
            </div>
          </div>
        </div>

        <section class="transition-soft">
          <h2>La beauté ne s’imite pas, elle s’exprime.</h2>
          <p>
            Découvrez l’élégance à travers chaque détail de notre collection
            exclusive.
          </p>
        </section>

        <section class="pagination-section">
          <p>
            Plus de <strong>2500 hauts</strong> à découvrir — continuer à
            explorer nos collections
          </p>
          <div class="pagination">
            <a href="#" class="prev">‹</a>
            <a href="#" class="page active">1</a>
            <a href="#" class="page">2</a>
            <a href="#" class="page">3</a>
            <span class="dots">...</span>
            <a href="#" class="page">10</a>
            <a href="#" class="next">›</a>
          </div>
        </section>
      </div>
    </div>

    <footer>
      <div class="footer-container">
        <div class="footer-grid">
          <div class="footer-col">
            <h3>SERVICE</h3>
            <ul>
              <li><a href="./faq.html">Questions fréquentes</a></li>
              <li><a href="./about.html">About</a></li>
              <li><a href="./cgv.html">Condition Generale de Vente</a></li>
              <li><a href="./contact.html">Contact</a></li>
            </ul>

            <b><h3>NOUS ENVOYONS AVEC</h3></b>
            <img
              class="img"
              src="https://i.pinimg.com/736x/0c/a0/86/0ca086b10bbbb64516a3af8f70a51946.jpg"
              alt=""
            />
          </div>

          <div class="footer-col">
            <h3>CONTACT</h3>
            <p>
              <b>Soutien et conseils au :<br /></b>
              <a href="tel:+237678850780">+237 678 850 780</a>
            </p>

            <p>
              <b>Ou écrivez-nous à :<br /></b>
              <a href="mailto:peguy.pangui@jerma.cm">peguy.pangui@jerma.cm</a>
            </p>

            <p><b>MODE DE PAIEMENT</b></p>
            <div class="paiement">
              <i class="fa-brands fa-cc-paypal"></i>
              <i class="fa-brands fa-cc-visa"></i>
              <i class="fa-brands fa-cc-mastercard"></i>
              <img src="assets/images/logoMomo.png" class="payment-icon" />
              <img src="assets/images/logoOM.png" class="payment-icon" />
            </div>
          </div>

          <div class="footer-col">
            <h3>SUIVEZ-NOUS</h3>
            <div class="social">
              <a href="#" aria-label="Facebook"
                ><i class="fa-brands fa-facebook"></i
              ></a>
              <a href="#" aria-label="Instagram"
                ><i class="fa-brands fa-instagram"></i
              ></a>
            </div>

            <div class="avis">
              <h3><p>AVIS BOUTIQUE</p></h3>
              <div class="stars">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <span>5/5</span>
              </div>
            </div>

            <h3><strong>JERMA SHOPPING INTERNATIONAL</strong></h3>
            <div class="flags">
              <img
                src="https://flagcdn.com/cm.svg"
                alt="Cameroun"
                class="flag"
              />
              <img src="https://flagcdn.com/fr.svg" alt="France" class="flag" />
              <img
                src="https://flagcdn.com/us.svg"
                alt="États-Unis"
                class="flag"
              />
              <img src="https://flagcdn.com/cn.svg" alt="Chine" class="flag" />
              <img src="https://flagcdn.com/jp.svg" alt="Japon" class="flag" />
            </div>
          </div>
        </div>
      </div>
    </footer>
  </body>
</html>
