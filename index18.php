<!DOCTYPE <!DOCTYPE html>
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<title>Qui a ete akumatise?</title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="#">
	</head>
	<body>
		<h1>Decouvrez qui a ete akumatise et rentrez avec des pieces d'or🤩</h1>
		<p>Ce matin a Paris tous les journaux televises parlent des ravages faits parlent
			des ravages faits par un akumatise des batiments detruits et les blesses se comptent par #
			centaines nous avons interoges Lady Bug a ce sujet.
		</p>
		<img alt="chloe" src="chloe.jpg">
		<p>Ridicule totalement ridicule!</p>
	    <img alt="Lila" src="Lila.jpg">
		<p>C est absurde je ne pense qu au bien de mes camarades</p>
		<img alt="Mr pigeon" src="pigeon.jpg">
		<p>Les pigeons sont magnifiques</p>
		 
      <button type="submit">Miser</button>
         <form method="POST">
		
		<input type="text" name="perso" placeholder="Qui a ete akumatise?">
		</form>
	</body>
</html>
<?php

$personnages = [
    "chloe",
    "Lila","pigeon"
];

$akumatise = array_rand($personnages);
if(isset($_POST['perso'])) {

    if($_POST['perso'] == $personnages[$akumatise]) {

        echo "Bravo !";

    } else {

        echo "Perdu !";
		echo "Le personnage akumatisé était : "
         . $personnages[$akumatise];

    }

}

?>