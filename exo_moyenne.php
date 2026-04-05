<?php
function calculerMoyenne($note1,$note2,$note3){
    $somme = $note1 + $note2 + $note3;
    $resultat = $somme/3;
    $resultat =round($resultat, 2);
    return $resultat;

}

function afficherResultat($nom, $moyenne){
    if ($moyenne < 10){
        echo "La moyenne de $nom est insufissante car ";
    } 
    else{
        echo "La moyenne de $nom est suffisante car";
    }
}

echo afficherResultat("leo",calculerMoyenne(14,12,9));
echo calculerMoyenne(14,12,9) ;
echo "<br>";
echo afficherResultat("leo",calculerMoyenne(4,2,9));
echo calculerMoyenne(4,2,9) ;

?>