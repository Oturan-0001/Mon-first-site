<?php
include ("header.php");
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body">
    <h2 class="anonce">Parcourez nos articles et trouvez facilement les tenues et chaussures qui répondront à vos envies du moment.</h2>
    <h2>.....Catégorie Femme</h2>

  <div class="all">
    
    <div class="card" style="width: 18rem;">
      <img src="./images/lacost.jpeg" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Card title</h5>
          <p class="card-text">Il y en a pour tous vos goùt et à prix abordable</p>
          <a href="pour femme.php" class="btn btn-primary">Tout voir</a>
          <i class="fas fa-shopping-cart"></i>
          


        </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="./images/vetement.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">Il y en a pour tous vos goùt et à prix abordable</p>
        <a href="nos articles.php" class="btn btn-primary">Tout voir</a>
        <i class="fas fa-shopping-cart"></i>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="./shoes of women/corde.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">Il y en a pour tous vos goùt et à prix abordable</p>
        <a href="pour femme.php" class="btn btn-primary">Tout voir</a>
        <i class="fas fa-shopping-cart"></i>
      </div>
    </div>
    
  </div>

  <h2>.....Catégories enfants</h2>
    
<section class="articles">
  <div class="row row-cols-1 row-cols-md-3 g-4">
  <div class="col">
    <div class="card">
      <img src="./images/vetement.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">Pour le confort et la beauté de vos enfants.</p>
        <a href="pour femme.php" class="btn btn-primary">Tout voir</a>

      </div>
    </div>
  </div>
  <div class="col">
    <div class="card">
      <img src="./images/lacost.jpeg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">Pour le confort et la beauté de vos enfants.</p>
         <a href="pour femme.php" class="btn btn-primary">Tout voir</a>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card">
      <img src="./images/jean.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">Pour le confort et la beauté de vos enfants.</p>
         <a href="pour femme.php" class="btn btn-primary">Tout voir</a>
      </div>
    </div>
  </div>
</div>

<h2>.....Catégories Hommes</h2>
<div class="all">
  <div class="col">
    <div class="card">
      <img src="./images/vetement.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">Nous avons des pentalons, des jean , et bien d'autres encore.</p>
        <a href="pour femme.php" class="btn btn-primary">Tout voir</a>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card">
      <img src="./images/vetement.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">Des chemises élégante pour vous présentez au Bureau et n'importe où ailleurs.</p>
        <a href="pour femme.php" class="btn btn-primary">Tout voir</a>
      </div>
    </div>
  </div>

  <div class="col">
    <div class="card">
      <img src="./images/vetement.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Card title</h5>
        <p class="card-text">Des culottes pour la homme, rester vous même à l'aise </p>
        <a href="pour femme.php" class="btn btn-primary">Tout voir</a>
      </div>
    </div>
  </div>
</div>

</section>

</body>
</html>

<?php
include ("footer.php");
?>