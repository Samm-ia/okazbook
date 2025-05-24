<?php
require_once 'templates/header.php';
require_once 'libs/listing.php';


$listings= getListings();

$categories = [
  ["name" => "Romance", "icon" => "heart" ],
  ["name" => "Policier", "icon" => "search" ],
  ["name" => "Fantasy", "icon" => "fire" ],
]

?>

<div class="container col-xxl-8 px-4 py-5">
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
      <div class="col-10 col-sm-8 col-lg-6">
        <img src="assets/cosmetics.png" class="d-block mx-lg-auto img-fluid" alt="Thèmes Bootstrap" width="700" height="500" loading="lazy">
      </div>
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Avec OKAZBook, achetez et vendez vos livres !</font></font></h1>
        <p class="lead"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Trouvez ce que vous cherchez ou donnez une seconde vie à vos livres en un clic ! Okazbook est la plateforme incontournable pour vendre, acheter ou échanger tout les livres que vous souhaitez : littératures, fantasys, romances, thrillers, mangas et bien plus encore !</font></font></p>
        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
          <button type="button" class="btn btn-primary btn-lg px-4 me-md-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Primaire</font></font></button>
          <button type="button" class="btn btn-outline-secondary btn-lg px-4"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Défaut</font></font></button>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <h2 class="pb-2 border-bottom">Les dernières annonces</h2>

    <?php foreach($listings as $listing) {
      require 'templates/listing_part.php';
    } ?>
</div>

<div class="container py-5" id="hanging-icons">
    <h2 class="pb-2 border-bottom">Les catégories</h2>
    <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">
      <?php
       foreach ($categories as $key => $category) {
        require 'templates/category_part.php';
       }
      ?>

      </div>
  </div>

<?php
require_once 'templates/footer.php';
?>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
