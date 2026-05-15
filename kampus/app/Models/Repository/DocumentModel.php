<?php

namespace App\Models\Repository;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table            = 'repo_documents';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true; 
    
    // UPDATE: Menambahkan 'abstract' agar bisa disimpan
    protected $allowedFields    = [
        'category_id', 'title', 'author', 'year', 
        'abstract', 'description', // Pastikan 'abstract' ada di sini
        'publisher', 'file_path', 'document_link',
        'keywords', 'cover_image', 'uploaded_by', 'is_public', 'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
}