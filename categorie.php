<?php require_once 'data.php';
      require_once 'nav.php';

      if (!isset($_SESSION['liste_categorie'])) {
    $_SESSION['liste_categorie'] = isset($categorie) ? $categories : [];
}

if (isset($_POST['ajoute'])) {
  
    $nouveau_categorie = [
        'id'           => $_POST['id'],
        'libelle'        => $_POST['libelle'],
    ];

    $_SESSION['liste_categorie'][] = $nouveau_categorie;

    header('Location: categorie.php');
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gestionnaire de bibliothéque</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

 <div class="h-20 w-320 ml-6  mt-3 rounded-2xl bg-yellow-900 fixed top-0 flex">
        <div class="text-white   justify-arround items-center p-6">
            <a href="">
                <h1 class="text-2xl font-bold ml-20 cursor-pointer">Bibliothéque</h1>
            </a>
        </div>
        <ul class="flex gap-12 text-white font-semibold p-7 ml-50">

            <li>
                <a href="livre.php">
                    Livres
                </a>
            </li>

            <li>
                <a href="categorie.php">
                    Catégories
                </a>
            </li>

            <li>
                <a href="auteur.php">
                    Auteurs
                </a>
            </li>

            <li>
                <a href="ajoutcategorie.php"
                    class="bg-white px-4  text-yellow-900 py-2 rounded-lg hover:bg-yellow-400 ml-57">
                    + Ajouter 
                </a>
            </li>

        </ul>
    </div>


     <div><h1 class="mt-40  ml-25 font-bold text-2xl">Listes des Catégories</h1>
    <p class=" ml-25 mt-5">Choisissez votre genre préféré pour cibler vos lectures.</p>
</div>


      <div class="w-full max-w-6xl  h-100 kkdd
      mx-auto mt-10 border border-yellow-600 shadow-3xl rounded-2xl p-6 bg-white">
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-3">ID</th>
                    <th class="border p-3">Libelle</th>
                    
                </tr>
            </thead>
            <tbody>

                <?php foreach ($_SESSION['liste_categorie'] as $categories) { ?>

                    <tr>

                        <td class="border p-3 ">
                            <?= $categories["id"] ?>
                        </td>

                        <td class="border p-3">
                            <?= $categories["libelle"] ?>
                        </td>

                        
                    </tr>

                <?php } ?>

            </tbody>
        </table>
    </div>



</body>
 </html>