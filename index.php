<?php
// Portfolio avec Navbar + Hero en PHP + Bootstrap
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon Portfolio - Mamitiana</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <!-- Style perso -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- ✅ Barre de navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#accueil">Portfolio</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#accueil">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="#competences">Compétences</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ✅ Section Hero avec robot -->
  <header id="accueil" class="hero d-flex align-items-center justify-content-center text-center">
    <div class="overlay"></div>
    <div class="content animate__animated animate__fadeInDown">
      <h1 class="text-white fw-bold">Bienvenue sur mon Portfolio</h1>
      <p class="text-light">Étudiant en Informatique | Développeur Web & Systèmes</p>
      <a href="#competences" class="btn btn-primary mt-3">Découvrir mes compétences</a>
    </div>
  </header>

  <!-- ✅ Compétences -->
  <section id="competences" class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Mes Compétences</h2>
      <div class="row text-center">
        <div class="col-md-4 mb-3 animate__animated animate__fadeInLeft">
          <div class="card shadow p-3">
            <h4>Langages</h4>
            <p>PHP, Java, C++, Python, JavaScript</p>
          </div>
        </div>
        <div class="col-md-4 mb-3 animate__animated animate__fadeInUp">
          <div class="card shadow p-3">
            <h4>Systèmes</h4>
            <p>Windows, Linux, Réseaux, Virtualisation</p>
          </div>
        </div>
        <div class="col-md-4 mb-3 animate__animated animate__fadeInRight">
          <div class="card shadow p-3">
            <h4>Outils</h4>
            <p>Git, MySQL, Bootstrap, React, Docker</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ✅ Contact -->
  <section id="contact" class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4">Contact</h2>
      <div class="row justify-content-center">
        <div class="col-md-6">
          <form class="p-4 shadow rounded bg-white">
            <div class="mb-3">
              <label for="nom" class="form-label">Nom</label>
              <input type="text" id="nom" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea id="message" rows="4" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Envoyer</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- ✅ Footer -->
  <footer class="text-center py-3 bg-dark text-light">
    <p>&copy; 2025 - Mon Portfolio | Créé avec ❤️ par Mamitiana</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
