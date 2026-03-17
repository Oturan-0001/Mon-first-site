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
<body>

<br>
<br>
<br>

 <section class="sec">
   <div>
     <div class="wellcome">
      <center>Bienvenue chez Alfredshop</center>
       
        <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="./images/lambo.png" class="imges" alt="...">
                <div class="carousel-caption d-none d-md-block">
        <h1>Bienvenue chez Alfredshop</h1>
        
      </div>
              </div>
              <div class="carousel-item">
                <img src="./Shoes/shoes5.jpg" class="imges" alt="...">
                <div class="carousel-caption d-none d-md-block">
           <h1>Bienvenue chez Alfredshop</h1>       
      </div>
              </div>
              <div class="carousel-item">
                <img src="./Shoes of women/corde.jpg" class="imges" alt="...">
                <div class="carousel-caption d-none d-md-block">
        <h1>Bienvenue chez Alfredshop</h1>
        
      </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>




     </div>
     <center>  
       <h2 class="v">Qui sommes nous <span >et que faisons nous.</span> </h2>
     </center>

     <div class="description">
       <p>
         Votre destination incontournable pour des tenues modernes, élégantes et accessibles pour hommes, femmes et enfants.
         Notre mission est simple : vous offrir un style qui vous ressemble, au  meilleur rapport qualité-prix.
       </p>
       <p>

         Depuis notre création, nous sélectionnons avec soin chaque article pour garantir style, confort et durabilité. Que vous recherchiez une tenue du quotidien, un look tendance ou une pièce unique pour une occasion spéciale, Alfredshop vous accompagne dans toutes vos envies mode.
       </p>
        <div>
         <p>
           Nous proposons également une large collection de chaussures alliant qualité, style et praticité, pour compléter parfaitement chacune de vos tenues.
          </p>
          <p>
           Chez Alfredshop, nous croyons que la mode doit être accessible à tous. C’est pourquoi nous mettons l’accent sur la diversité des styles, des tailles et des modèles afin que chaque client puisse trouver son bonheur.
         </p>
         <p>
           Pourquoi choisir Alfredshop ?
         </p>
         <ul class="vente">
           <li>🛍️ Une collection variée pour toute la famille</li>
           <li>👗 Des vêtements et chaussures sélectionnés avec soin</li>
           <li>💸 Des prix accessibles</li>
           <li>🚚 Une expérience d’achat simple, rapide et sécurisée</li>
           <li>🤝 Un service client proche, disponible et attentif</li>
          </ul>
        
       

         Alfredshop, c’est bien plus qu’une boutique : c’est un univers où chaque client trouve son style, sa confiance et son plaisir d’acheter.
       </div>
      </div>
   </div>
  </section>


  <div class="all">
       <div class="card" style="width: 18rem;">
      <img src="./images/lacost.jpeg" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Vêtement pour hommes</h5>
          <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
          <a href="nos articles.php" class="btn btn-primary">Voir nos articles</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="./images/vetement.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Vêtement pour femmes</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
        <a href="nos articles.php" class="btn btn-primary"> Voir nos articles</a>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="./images/enfant4.png" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Pour vos enfants</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
        <a href="nos articles.php" class="btn btn-primary">Voir nos articles</a>
      </div>
    </div>

    <div class="card" style="width: 18rem;">
      <img src="./shoes/shoes3.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Chaussures</h5>
        <p class="card-text">Découvrez nos pépites. Votre confort notre salut</p>
        <a href="nos articles.php" class="btn btn-primary">Voir nos articles</a>
      </div>
    </div>
    

  </div>

  <br>
  <br>
  <br>
  
   <br>

  




   
</body>
</html>


<?php
include ("footer.php");
?>