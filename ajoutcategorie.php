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

<div class="h-100 w-180 ml-80 mt-35  border border-yellow-600  shadow-3xl mt-3 rounded-2xl">

        <form action="categorie.php" method="POST">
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
                    Libelle
                </label>

                <input
                    type="text"
                    name="libelle"
                    class="w-full border rounded-lg p-3 mt-2 outline-none focus:border-sky-900"
                    placeholder="Entrer le titre">

            </div>

                        <div class="form-actions">
                <button type="submit" name="ajoute" class="w-50 mt-8 font-bold ml-60 bg-yellow-900 text-white py-3 rounded-lg hover:bg-yellow-500">
                    Ajouter un catégorie
                </button>
            </div>


        </form>

    </div>
    

</body>
 </html>