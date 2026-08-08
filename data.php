<?php
session_start();

$categories = [
    ["id" => 1, "libelle" => "Roman"],
    ["id" => 2, "libelle" => "Informatique"],
    ["id" => 3, "libelle" => "Histoire"],
    ["id" => 4, "libelle" => "Science"]
];

$auteurs = [
    [
        "id" => 1,
        "nom" => "Diop",
        "prenom" => "Moussa",
        "email" => "moussa@gmail.com",
        "tel" => "771112233",
        "photo" => "https://img.magnific.com/vecteurs-premium/homme-professionnel-affaires-decontracte-jeune-avatar-illustration-icone_1277826-629.jpg?semt=ais_test_b&w=740&q=80"
    ],

    [
        "id" => 2,
        "nom" => "Fall",
        "prenom" => "Ousmane",
        "email" => "awa@gmail.com",
        "tel" => "772223344",
        "photo" => "https://st3.depositphotos.com/15648834/17930/v/450/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg"
    ],

    [
        "id" => 3,
        "nom" => "Ndiaye",
        "prenom" => "Fatou",
        "email" => "fatou@gmail.com",
        "tel" => "773334455",
        "photo" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTU8TFJ7iUwyhF0_LOmPpst5aFLBQUYvRcuREn63JTVvg&s=10"
    ]
];

$livres = [

    [
        "id" => 1,
        "titre" => "PHP Débutant",
        "auteur_id" => 1,
        "categorie_id" => 2
    ],

    [
        "id" => 2,
        "titre" => "Histoire du Sénégal",
        "auteur_id" => 2,
        "categorie_id" => 3
    ],

    [
        "id" => 3,
        "titre" => "Les Misérables",
        "auteur_id" => 3,
        "categorie_id" => 1
    ],

    [
        "id" => 4,
        "titre" => "Sous l'orage",
        "auteur_id" => 1,
        "categorie_id" => 1
    ]

];

if (!isset($_SESSION['liste_livres'])) {
    $_SESSION['liste_livres'] = $livres;
}

if (!isset($_SESSION["liste_categorie"])) {
    $_SESSION["liste_categorie"] = $categories;
}

?>