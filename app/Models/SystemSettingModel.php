<?php

namespace App\Models;

use CodeIgniter\Model;

class SystemSettingModel extends Model
{
    protected $table = 'system_settings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'meta_key',
        'meta_value', 
        'label',
        'field_type',
        'options',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'meta_key' => 'required|max_length[255]|is_unique[system_settings.meta_key,id,{id}]',
        'label'    => 'required|max_length[255]',
        'field_type' => 'permit_empty|max_length[255]',
        'status'   => 'permit_empty|in_list[0,1]'
    ];

    protected $validationMessages = [
        'meta_key' => [
            'required'    => 'Meta key is required.',
            'max_length'  => 'Meta key cannot exceed 255 characters.',
            'is_unique'   => 'Meta key must be unique.'
        ],
        'label' => [
            'required'    => 'Label is required.',
            'max_length'  => 'Label cannot exceed 255 characters.'
        ],
        'field_type' => [
            'max_length' => 'Field type cannot exceed 255 characters.'
        ],
        'status' => [
            'in_list' => 'Status must be 0 or 1.'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];
}