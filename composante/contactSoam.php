<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../style/navAnimation.css">
  <link rel="stylesheet" href="../style/styleContacte.css">
  <link rel="stylesheet" href="../style/style.css">
  <title>Contactez-Nous</title>
</head>
<body>
    <!-- NAVBAR -->
    <nav id="main-nav" class="nav">
      <div class="nav-inner">
        <div class="nav-left">
          <div class="logo-circle" aria-hidden="true">S</div>

          <div class="brand">
            <h1>Coopérative Soamila</h1>
            <p class="tagline">SOAM <br>Tél: 034 00 000 00 <br>Email: soam@gmail.com</p>
          </div>
        </div>

        <!-- BOUTON MENU BURGER -->
        <button id="nav-toggle" class="nav-burger" aria-label="Ouvrir le menu">
          <span></span>
          <span></span>
          <span></span>
        </button>

        <div class="nav-right" id="nav-links">
          <a href="../index.html" class="nav-link">Accueil</a>
          <a href="produitSoam.html" class="nav-link">Nos Produits</a>
          <a href="contactSoam.php" class="nav-link">Contactez-Nous</a>
        </div>
      </div>
    </nav>

   <header>
      <h1>Contactez-nous</h1>
   </header>

   <main class="container">
    <section id="left-section" class="left">
      <div id="buttons-container">
        <button id="infoBtn" class="action-btn">Demander plus d'information</button>
        <button id="orderBtn" class="action-btn">Commander</button>
      </div>
    </section>

    <section class="right">
      <div class="electric-circle">
        <h2>SOAM</h2>
      </div>
    </section>
  </main>

  <script>
    const left = document.getElementById("left-section");
    const infoBtn = document.getElementById("infoBtn");
    const orderBtn = document.getElementById("orderBtn");

    // Fonction pour afficher les boutons initiaux
    function showButtons() {
      left.innerHTML = `
        <div id="buttons-container">
          <button id="infoBtn" class="action-btn">Demander plus d'information</button>
          <button id="orderBtn" class="action-btn">Commander</button>
        </div>
      `;
      attachEventListeners(); // Réattacher les événements
    }

    // --- FORMULAIRE Demande d'information ---
    function showInfoForm() {
      left.innerHTML = `
        <h2>Demande d'information</h2>
        <form id="infoForm" method="POST" action="contactroot.php">
          <input name="nom" type="text" placeholder="Nom" style="animation-delay:0.1s" required>
          <input name="email" type="email" placeholder="Email" style="animation-delay:0.2s" required>
          <input name="entreprise" type="text" placeholder="Entreprise (facultatif)" style="animation-delay:0.3s">
          <textarea name="question" placeholder="Votre question" style="animation-delay:0.4s"></textarea>
          <button type="submit" style="animation-delay:0.5s">Envoyer</button>
        </form>
        <button class="back-btn" id="backBtn">⬅ Retour</button>
      `;
      document.getElementById("backBtn").addEventListener("click", showButtons);
    }

    // --- FORMULAIRE Commander ---
    function showOrderForm() {
      left.innerHTML = `
        <h2>Passer une commande</h2>
        <form id="orderForm">
          <input type="text" id="nom" placeholder="Nom" style="animation-delay:0.1s" required>
          <input type="email" id="email" placeholder="Email" style="animation-delay:0.2s" required>
          <select id="product" style="animation-delay:0.3s">
            <option value="">Choisir un produit</option>
            <option value="Huile d'Arachide Pure">Huile d'Arachide Pure</option>
            <option value="Huile Bio">Huile Bio</option>
            <option value="Huile Artisanale">Huile Artisanale</option>
            <option value="Pack Familial">Pack Familial</option>
          </select>
          <input type="number" id="quantity" placeholder="Quantité" min="1" style="animation-delay:0.4s">
          <div class="btn-group" style="animation-delay:0.5s">
            <button type="button" id="addBtn">Ajouter le produit</button>
            <button type="submit">Envoyer</button>
          </div>
        </form>
        <table id="orderTable">
          <thead>
            <tr><th>Produit</th><th>Quantité</th></tr>
          </thead>
          <tbody></tbody>
        </table>
        <button class="back-btn" id="backBtn">⬅ Retour</button>
      `;

      document.getElementById("backBtn").addEventListener("click", showButtons);

      const addBtn = document.getElementById("addBtn");
      const productInput = document.getElementById("product");
      const quantityInput = document.getElementById("quantity");
      const tbody = document.querySelector("#orderTable tbody");

      addBtn.addEventListener("click", () => {
        const product = productInput.value;
        const quantity = quantityInput.value;
        if (product && quantity > 0) {
          const row = document.createElement("tr");
          row.innerHTML = `<td>${product}</td><td>${quantity}</td>`;
          tbody.appendChild(row);
          productInput.value = "";
          quantityInput.value = "";
        } else {
          alert("Veuillez remplir tous les champs !");
        }
      });
    }

    // Attacher les événements aux boutons initiaux
    function attachEventListeners() {
      document.getElementById("infoBtn").addEventListener("click", showInfoForm);
      document.getElementById("orderBtn").addEventListener("click", showOrderForm);
    }

    attachEventListeners();

    // --- MENU BURGER RESPONSIVE ---
    const burger = document.getElementById("nav-toggle");
    const navLinks = document.getElementById("nav-links");

    burger.addEventListener("click", () => {
      burger.classList.toggle("open");
      navLinks.classList.toggle("active");
    });

  </script>
</body>
</html>
