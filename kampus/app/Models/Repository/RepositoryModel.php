<?php

namespace App\Models\Repository;

use CodeIgniter\Model;

class RepositoryModel extends Model
{
    protected $table = 'repo_documents';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title', 'category_id', 'author', 'abstract', 'year', 
        'file_path', 'document_link', 'keywords', 'status', 'published_at'
    ];
    
    protected $useTimestamps = true;
    protected $useSoftDeletes = true; 
    protected $deletedField   = 'deleted_at';

    public function getDocumentsWithCategory($search = null, $cat = null)
    {
        $builder = $this->select('repo_documents.*, repo_categories.name as category_name')
                        ->join('repo_categories', 'repo_categories.id = repo_documents.category_id')
                        ->where('repo_documents.status', 'active');
        
        // PERBAIKAN: Pencarian mencakup Judul, Penulis, dan Keyword
        if ($search) {
            $builder->groupStart()
                    ->like('repo_documents.title', $search)
                    ->orLike('repo_documents.author', $search)
                    ->orLike('repo_documents.keywords', $search)
                    ->groupEnd();
        }

        if ($cat) {
            $builder->where('repo_categories.slug', $cat);
        }
        
        return $builder->orderBy('repo_documents.published_at', 'DESC');
    }
}