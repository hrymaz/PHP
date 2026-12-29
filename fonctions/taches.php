<?php
function lister_taches()
{
    $lignes = lire(
        'SELECT c.id, c.titre, c.date_limite, c.etat, p.nom AS projet
         FROM tache c
         JOIN projet p ON p.id = c.projet_id
         ORDER BY c.id'
    );

    return $lignes;
}

function resumer_par_etat($lignes)
{
    $resume = [];

    foreach ($lignes as $ligne) {
        $etat = $ligne['etat'];
        $resume[$etat] = ($resume[$etat] ?? 0) + 1;
    }

    return $resume;
}

function nettoyer_tache($post){
    return[
        'titre' => trim($post['titre']),
        'erreurs'=> trim($post['erreurs']),
        'etat'=> trim($post['etat']),
        'projet_id'=> trim($post['projet_id']),
    ];
}

function  ajouter_tache($taches){
      executer(
          'INSERT INTO tache(titre , erreurs , etat , projet_id)
            VALUES(:titre ,:erreurs ,:etat ,:project_id)',
             ['titre' => $taches['titre'] , 'erreurs' => $taches['erreurs'] , 'etat' => $taches['etat'] , 'project_id' => $taches['project_id'] ]
      ); 
}