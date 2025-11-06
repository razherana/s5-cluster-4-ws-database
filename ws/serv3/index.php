<?php require_once "code.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <title>Serveur</title>
</head>

<body>
  <section class="container pt-4">
    <h1 class="mb-5">Serveur 3</h1>

    <div class="card border-primary">
      <div class="card-body">
        <?php if (isset($nom)) : ?>
          <h4 class="card-title">Votre nom est: <i><?= $nom ?></i></h4>
        <?php else: ?>
          <h4 class="card-title mb-3">Entrez votre nom:</h4>
        <?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input
              type="text"
              class="form-control"
              name="nom"
              id="nom"
              aria-describedby="nomId"
              placeholder="Rakoto Edouard..." />
            <small id="nomId" class="form-text text-muted">Écrivez votre nom!</small>
          </div>

          <button
            type="submit"
            class="btn btn-primary">
            Envoyer
          </button>
        </form>
      </div>
    </div>


  </section>
</body>

</html>