<?php

require_once 'templates/header.php';

require_once 'libs/listing.php';

if (isset($_GET["id"])){
  $id =($_GET["id"]);
  $listing = getListingById($id);
}

$listing = getListingById(1);
?>


<div class="container col-xxl-8 px-1 py-5">
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
      <div class="col-10 col-sm-8 col-lg-6">
        <img src="/uploads/listing/Love on the Brain.jpeg" class="d-block mx-lg-auto img-fluid" alt=<?=$listing["image"]?> width="700" height="500" loading="lazy">
      </div>
      < class="col-lg-6">
        <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"><?=$listing["tilte"]?></h1>
        <h2>30€</h2>
        <p class="lead"><font style=<?=$listing["description"]?>><font style="vertical-align: inherit;">Concevez et personnalisez rapidement des sites mobiles réactifs avec Bootstrap, la boîte à outils open source front-end la plus populaire au monde, comprenant des variables et des mixins Sass, un système de grille réactif, de nombreux composants prédéfinis et de puissants plugins JavaScript.</font></font></p>
</div>
    </div>
  </div>



<?php
require_once 'templates/footer.php';
?>