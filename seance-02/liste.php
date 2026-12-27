<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
      <div class="container-fluid">
        <h1 class="mb-0"><a class="navbar-brand" href="index.html">Prêt de matériel</a></h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.html">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.html">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Équipements</h2>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge text-bg-success">Disponible</span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.html">Voir</a></td>
        </tr>
        <tr>
          <td>PC-001</td><td>Ordinateur portable</td><td><span class="badge text-bg-warning">Prêté</span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.html">Voir</a></td>
        </tr>
        <tr>
          <td>CAM-001</td><td>Caméra numérique</td><td><span class="badge text-bg-danger">En panne</span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.html">Voir</a></td>
        </tr>
        <tr>
          <td>MIC-001</td><td>Micro-casque</td><td><span class="badge text-bg-success">Disponible</span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.html">Voir</a></td>
        </tr>
      </tbody>
    </table>
  </main>

  <footer class="text-center text-muted mt-5 border-top pt-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>