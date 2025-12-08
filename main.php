<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Factory;
use App\Core\Specialite;
use App\Entity\Employe;

$departementService = Factory::getDepartementService();
$employeService = Factory::getEmployeService();

/**

 * @return int 
 */
function afficherMenuEtLireChoix(): int
{
    echo "\n======================================================\n";
    echo "         Application Gestion des Employés (CLI)\n";
    echo "======================================================\n";
    echo "1. Ajouter un Département\n";
    echo "2. Lister tous les Départements\n";
    echo "3. Ajouter un Employé\n";
    echo "4. Lister les Employés d'un Département\n";
    echo "5. Quitter\n";
    echo "------------------------------------------------------\n";

    $choix = (int) lireEntree("Entrez votre choix (1-5) : ");
    return $choix;
}

function lireEntree(string $prompt): string
{
    echo $prompt;
    $input = trim(fgets(STDIN));
    return $input;
}

function ajouterDepartement(): void
{
    global $departementService;
    
    echo "\n--- Ajout d'un Département ---\n";
    $nom = lireEntree("Nom du département : ");

    try {
        $departement = $departementService->creerDepartement($nom);
        echo "✅ Département '{$departement->getNom()}' (ID: {$departement->getId()}) créé avec succès.\n";
    } catch (\Exception $e) {
        echo "❌ Erreur lors de la création du département : " . $e->getMessage() . "\n";
    }
}

function listerDepartements(): void
{
    global $departementService;

    echo "\n--- Liste de tous les Départements ---\n";
    $departements = $departementService->listerTousLesDepartements();

    if (empty($departements)) {
        echo "Aucun département n'est enregistré.\n";
        return;
    }

    foreach ($departements as $dept) {
        $nbEmployes = count($dept->getEmployes());
        echo "[ID: {$dept->getId()}] {$dept->getNom()} ({$nbEmployes} employé(s))\n";
    }
}

function ajouterEmploye(): void
{
    global $departementService, $employeService;

    echo "\n--- Ajout d'un Employé ---\n";
    
    $departements = $departementService->listerTousLesDepartements();
    if (empty($departements)) {
        echo "❌ Impossible d'ajouter un employé : Veuillez d'abord créer au moins un département (Option 1).\n";
        return;
    }
    
    listerDepartements();
    $departementId = (int) lireEntree("ID du département d'affectation : ");
    
    $departement = $departementService->trouverDepartementParId($departementId);
    if ($departement === null) {
        echo "❌ Département ID '{$departementId}' invalide ou introuvable.\n";
        return;
    }

    $nom = lireEntree("Nom de l'employé : ");
    $tel = lireEntree("Téléphone : ");
    $salaire = (float) lireEntree("Salaire (ex: 50000.00) : ");

    echo "\nSpécialités disponibles :\n";
    $specialites = Specialite::cases();
    foreach ($specialites as $index => $spec) {
        echo "  " . ($index + 1) . ". {$spec->value}\n";
    }
    $choixSpec = (int) lireEntree("Entrez le numéro de la spécialité : ");
    
    if (!isset($specialites[$choixSpec - 1])) {
        echo "❌ Choix de spécialité invalide.\n";
        return;
    }
    $specialite = $specialites[$choixSpec - 1];

    try {
        $employe = $employeService->creerEmploye($nom, $tel, $salaire, $specialite, $departementId);
        
        echo "✅ Employé '{$employe->getNom()}' (ID: {$employe->getId()}) affecté au département '{$departement->getNom()}' créé avec succès.\n";
    } catch (\Exception $e) {
        echo "❌ Erreur lors de la création de l'employé : " . $e->getMessage() . "\n";
    }
}

function listerEmployesParDepartement(): void
{
    global $departementService, $employeService;

    echo "\n--- Liste des Employés par Département ---\n";
    
    $departements = $departementService->listerTousLesDepartements();
    if (empty($departements)) {
        echo "Aucun département n'est enregistré, impossible de lister les employés.\n";
        return;
    }

    listerDepartements();
    $departementId = (int) lireEntree("Entrez l'ID du département pour lister les employés : ");

    try {
        $departement = $departementService->trouverDepartementParId($departementId);
        if ($departement === null) {
            echo "❌ Département ID '{$departementId}' introuvable.\n";
            return;
        }

        $employes = $employeService->listerEmployesParDepartement($departementId);

        echo "\nEmployés du département '{$departement->getNom()}' (ID: {$departementId}) :\n";

        if (empty($employes)) {
            echo "Ce département n'a pas encore d'employé.\n";
            return;
        }

        foreach ($employes as $employe) {
            echo "  - ID: {$employe->getId()}, Nom: {$employe->getNom()}, Tél: {$employe->getTel()}, Salaire: {$employe->getSalaire()}, Spécialité: {$employe->getSpecialite()->value}\n";
        }
    } catch (\Exception $e) {
        echo "❌ Erreur : " . $e->getMessage() . "\n";
    }
}

$continuer = true;
while ($continuer) {
    try {
        $choix = afficherMenuEtLireChoix();
    
        switch ($choix) {
            case 1:
                ajouterDepartement();
                break;
            case 2:
                listerDepartements();
                break;
            case 3:
                ajouterEmploye();
                break;
            case 4:
                listerEmployesParDepartement();
                break;
            case 5:
                $continuer = false;
                echo "\nAu revoir !\n";
                break;
            default:
                echo "Choix invalide. Veuillez entrer un numéro entre 1 et 5.\n";
                break;
        }
    } catch (\Throwable $e) {
        echo "Une erreur inattendue est survenue : " . $e->getMessage() . "\n";
    }
}