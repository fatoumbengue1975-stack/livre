<?php require_once 'data.php';
      require_once 'nav.php';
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
                <a href="ajoutauteur.php"
                    class="bg-white px-4  text-yellow-900 py-2 rounded-lg hover:bg-yellow-400 ml-57">
                    + Ajouter 
                </a>
            </li>

        </ul>
    </div>
</body>
 </html>