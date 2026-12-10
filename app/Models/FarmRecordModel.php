<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modèle de gestion des enregistrements d'exploitation.
 * Il est directement relié à la table `farm_records` et exploite la connexion DB configurée par CodeIgniter.
 */
class FarmRecordModel extends Model
{
    /**
     * Nom de la table SQL associée à ce modèle.
     */
    protected $table         = 'farm_records';

    /**
     * Clé primaire utilisée pour retrouver un enregistrement.
     */
    protected $primaryKey    = 'id';

    /**
     * Type de retour des résultats de requêtes.
     */
    protected $returnType    = 'array';

    /**
     * Champs autorisés lors des insertions et mises à jour.
     */
    protected $allowedFields = ['user_id', 'record_type', 'payload', 'created_at'];

    /**
     * Les timestamps ne sont pas gérés automatiquement ici.
     * La date de création est stockée directement dans `created_at`.
     */
    protected $useTimestamps = false;
}
