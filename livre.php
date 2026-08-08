<?php
session_start();
require_once 'data.php';

if (!isset($_SESSION['liste_livres'])) {
    $_SESSION['liste_livres'] = isset($livres) ? $livres : [];
}

if (isset($_POST['ajout'])) {
  
    $nouveau_livre = [
        'id'           => $_POST['id'],
        'titre'        => $_POST['titre'],
        'auteur_id'    => $_POST['auteur_id'],
        'categorie_id' => $_POST['categorie_id']
    ];

    $_SESSION['liste_livres'][] = $nouveau_livre;

    header('Location: livre.php');
    exit();
}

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
                <a href="ajoutlivre.php"
                    class="bg-white px-4  text-yellow-900 py-2 rounded-lg hover:bg-yellow-400 ml-57">
                    + Ajouter
                </a>
            </li>

        </ul>
    </div>


    <div><h1 class="mt-40  ml-25 font-bold text-2xl">Listes des livres</h1>
    <p class=" ml-25 mt-5">Découvrez tous nos titres actuellement disponibles en librairie.</p>
</div>


    <div class="w-full max-w-6xl mx-auto mt-10 border border-yellow-600 shadow-3xl rounded-2xl p-6 bg-white">
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-3">ID</th>
                    <th class="border p-3">Titre</th>
                    <th class="border p-3">Id_auteur</th>
                    <th class="border  p-3">Id_catégorie</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['liste_livres'] as $livres) { ?>
                    <tr>

                        <td class="border p-3">
                            <?= $livres["id"] ?>
                        </td>

                        <td class="border p-3">
                            <?= $livres["titre"] ?>
                        </td>

                        <td class="border p-3">
                            <?= $livres["auteur_id"] ?>
                        </td>

                        <td class="border p-3">
                            <?= $livres["categorie_id"] ?>
                        </td>

                    </tr>

                <?php } ?>

            </tbody>
        </table>
    </div>

</body>

</html>