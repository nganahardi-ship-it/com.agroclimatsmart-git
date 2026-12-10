<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modèle de gestion des parcelles de l'exploitation.
 * Il gère le stockage des dimensions et les dates de création/modification/suppression.
 */
class ParcelleModel extends Model
{
    /**
     * Nom de la table des parcelles en base de données.
     */
    protected $table      = 'parcelle';

    /**
     * Clé primaire de la parcelle.
     */
    protected $primaryKey = 'id';

    /**
     * L'ID est auto-incrémenté par la base.
     */
    protected $useAutoIncrement = true;

    /**
     * Les résultats sont retournés sous forme de tableau PHP classique.
     */
    protected $returnType     = 'array';

    /**
     * Les suppressions sont traitées comme des suppressions logiques.
     */
    protected $useSoftDeletes = true;

    /**
     * Seuls les champs nécessaires à une parcelle sont modifiables.
     */
    protected $allowedFields = ['dimension'];

    /**
     * Empêche les inserts vides et n'enregistre que les champs réellement modifiés.
     */
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    /**
     * Active les timestamps et précise les colonnes de dates utilisées.
     */
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'date_creation';
    protected $updatedField  = 'date_modification';
    protected $deletedField  = 'date_suppression';

    /**
     * Règles et callbacks de validation / lifecycle du modèle.
     */
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}

if (! class_exists('App\\Models\\parcelleModel', false)) {
    class_alias(ParcelleModel::class, 'App\\Models\\parcelleModel');
}