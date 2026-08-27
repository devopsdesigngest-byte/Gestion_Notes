<?php
namespace App\Model\Entity;
enum StatutInscription: string
{
    case EN_ATTENTE = "EN ATTENTE";
    case INSCRIT = "INSCRIT";
    case NON_AFFECTE = "NON AFFECTE";
}


// CREATE TYPE statut_inscription AS ENUM (
//     'EN ATTENTE',
//     'INSCRIT',
//     'NON AFFECTE'
// );
