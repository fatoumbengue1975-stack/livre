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
                <a href="ajoutlivre.php"
                    class="bg-white px-4  text-yellow-900 py-2 rounded-lg hover:bg-yellow-400 ml-57">
                    + Ajouter
                </a>
            </li>

        </ul>
    </div>
    <div class="h-140 w-180 ml-80 mt-35  border border-yellow-600  shadow-3xl mt-3 rounded-2xl">

        <form action="livre.php" method="POST">
            <div class="text-2xl text-center mt-5">Remplir le formulaire</div>

            <div class="mt-5 ml-10 mr-10">

                <label class="font-semibold">
                    Id
                </label>

                <input
                    type="text"
                    name="id"
                    class="w-full border rounded-lg p-3 mt-2 outline-none focus:border-sky-900"
                    placeholder="Entrer l' id">

            </div>

            <div class="mt-5 ml-10 mr-10">

                <label class="font-semibold">
                    Titre
                </label>

                <input
                    type="text"
                    name="titre"
                    class="w-full border rounded-lg p-3 mt-2 outline-none focus:border-sky-900"
                    placeholder="Entrer le titre">

            </div>

            <div class="mt-5 ml-10 mr-10">

                <label class="font-semibold">
                    Id_auteur
                </label>
                <input
                    type="text"
                    name="auteur_id"
                    class="w-full border rounded-lg p-3 mt-2 outline-none focus:border-sky-900"
                    placeholder="Entrer l'id de l'auteur">



            </div>

            <div class="mt-5 ml-10 mr-10">

                <label class="font-semibold">
                    Id_catégorie
                </label>

                <input
                    type="text"
                    name="categorie_id"
                    class="w-full border rounded-lg p-3 mt-2 outline-none focus:border-sky-900"
                    placeholder="Entrer l'id du catégorie">

            </div>

            <!-- <button
                type="submit"
                name="ajout"
                class="w-50 mt-8 font-bold ml-60 bg-yellow-900 text-white py-3 rounded-lg hover:bg-yellow-500">

                Ajouter le livre

            </button> -->


          
            <div class="form-actions">
                <button type="submit" name="ajout" class="w-50 mt-8 font-bold ml-60 bg-yellow-900 text-white py-3 rounded-lg hover:bg-yellow-500">
                    Ajouter le livre
                </button>
            </div>


        </form>

    </div>

</body>

</html>