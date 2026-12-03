<?php
/**
 * résumé de get_projets
 * @return array liste des projets.
 */
function get_projets(){
    $fichier= __DIR__ . '/data/projets.json';
    if(!file_exists($fichier)){
        return [];
    }
   $contenu=file_get_contents($fichier);
   $projets=json_decode($contenu,true);
   return is_array($projets)? $projets:[];
}
function get_projets_status($projets){
    if ($projets['statut'] == "en cours"){
        return "<img src='images/en cours.jpg' alt='Projet en cours' class='zom'>";
    }
        return"<img src='images/terminer.jpg' alt='Projet terminer' class='zom'>";
}