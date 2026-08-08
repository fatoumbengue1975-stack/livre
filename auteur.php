<?php 
require_once 'data.php';
require_once 'nav.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gestionnaire de bibliothèque</title>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-gray-50">

    <div class="h-20 w-320 ml-6 mt-3 rounded-2xl bg-yellow-900 fixed top-0 flex z-50">
        <div class="text-white justify-around items-center p-6">
            <a href="">
                <h1 class="text-2xl font-bold ml-20 cursor-pointer">Bibliothèque</h1>
            </a>
        </div>
        <ul class="flex gap-12 text-white font-semibold p-7 ml-50">
            <li><a href="livre.php" class="hover:text-yellow-400">Livres</a></li>
            <li><a href="categorie.php" class="hover:text-yellow-400">Catégories</a></li>
            <li><a href="auteur.php" class="hover:text-yellow-400 ">Auteurs</a></li>
            <li>
                <a href="ajoutauteur.php" class="bg-white px-4 text-yellow-900 py-2 rounded-lg hover:bg-yellow-400 ml-57">
                    + Ajouter 
                </a>
            </li>
        </ul>
    </div>

    <div>
        <h1 class="mt-40 ml-25 font-bold text-2xl text-gray-800">Listes des auteurs</h1>
        <p class="ml-25 mt-5 text-gray-600">Explorez les visages et les esprits derrière nos ouvrages.</p>
    </div>

    <div class="w-280 ml-25 mt-10 flex flex-wrap gap-4 mb-10">

        <?php 
        // 1. Vérification que la variable $auteurs existe et contient des données
        if (isset($auteurs) && !empty($auteurs)): 
            // 2. Lancement de la boucle pour parcourir chaque auteur
            foreach ($auteurs as $auteur): 
        ?>
            
            <div class="h-70 w-90 border-3 rounded-3xl border-yellow-900 bg-white p-6 flex flex-col items-center text-center shadow-xl 0">
                
                <!-- Zone de la Photo Ronde -->
                <div class="w-24 h-24 rounded-full overflow-hidden border-2 border-yellow-700 bg-gray-100 flex items-center justify-center shadow-md">
                    <?php if (!empty($auteur['photo'])): ?>
                        <img src="<?= $auteur['photo'] ?> 
                        <?= $auteur['prenom'] ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <span class="text-4xl text-gray-400">👤</span>
                    <?php endif; ?>
                </div>
                <h2 class="text-xl font-bold text-gray-800 mt-4">
                    <?= $auteur['prenom']?> 
                    <?= $auteur ['nom'] ?>
                </h2>
                <span class="text-xs text-white font-mono bg-yellow-900 px-3 py-0.5 rounded-full mt-2">
                    ID: <?= $auteur['id'] ?>
                </span>

                <div class="mt-auto w-full text-sm text-gray-600 space-y-1 border-t border-gray-100 pt-3">
                    <p class="truncate"> 📧  <?= $auteur['email'] ?></p>
                    <p class="font-medium text-gray-700">📞 <?= $auteur['tel'] ?></p>
                </div>

            </div>

        <?php 
            endforeach; 
        else: 
        ?>
            <p class="text-gray-500 italic p-6 border border-dashed border-gray-300 rounded-2xl w-full text-center">
                Aucun auteur disponible dans le système actuellement.
            </p>
        <?php 
        endif; 
        ?>

    </div>

</body>
</html>
