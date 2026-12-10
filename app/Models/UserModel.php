<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modèle de gestion des utilisateurs de l'application.
 * Il représente les comptes enregistrés et leur exploitation associée.
 */
class UserModel extends Model
{
    /**
     * Table SQL des comptes utilisateurs.
     */
    protected $table            = 'users';

    /**
     * Clé primaire permettant d'identifier un utilisateur.
     */
    protected $primaryKey       = 'id';

    /**
     * Type de retour des résultats de lecture.
     */
    protected $returnType       = 'array';

    /**
     * Champs modifiables par le modèle lors des insertions et mises à jour.
     */
    protected $allowedFields    = ['name', 'email', 'password_hash', 'farm_name'];

    /**
     * Active les timestamps automatiques pour le suivi de création et de modification.
     */
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Désactive les suppressions logiques pour ce modèle.
     */
    protected $useSoftDeletes   = false;
}
