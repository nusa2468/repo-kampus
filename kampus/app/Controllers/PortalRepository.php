<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Repository\DocumentModel;
use App\Models\Repository\CategoryModel;

class PortalRepository extends BaseController
{
    protected $docModel, $catModel;

    public function __construct()
    {
        // Inisialisasi model yang benar sesuai namespace App\Models\Repository
        $this->docModel = new DocumentModel();
        $this->catModel = new CategoryModel();
        helper(['form', 'url', 'text']);
    }

    public function index()
    {
        $keyword = $this->request->getGet('search');
        $catId   = $this->request->getGet('category');

        $builder = $this->docModel->select('repo_documents.*, c.name as category_name, u.fullname as uploader')
                                  ->join('repo_categories c', 'c.id = repo_documents.category_id')
                                  ->join('users u', 'u.id = repo_documents.uploaded_by', 'left') // Gunakan Left Join agar dokumen tetap tampil meski uploader null
                                  ->where('repo_documents.is_public', 1);

        if ($keyword) {
            $builder->groupStart()
                    ->like('repo_documents.title', $keyword)
                    ->orLike('repo_documents.author', $keyword)
                    ->groupEnd();
        }
        
        if ($catId) {
            $builder->where('repo_documents.category_id', $catId);
        }

        $documents = $builder->orderBy('repo_documents.created_at', 'DESC')->paginate(12, 'documents');

        $data = [
            'title'      => 'Perpustakaan Digital | POLMET SUMATRA', // Diubah menjadi POLMET SUMATRA
            'documents'  => $documents,
            'pager'      => $this->docModel->pager,
            'categories' => $this->catModel->findAll(), // Dikirim sebagai $categories
            'f_search'   => $keyword,
            'f_cat'      => $catId
        ];

        return view('portal/repository/index', $data);
    }

    public function detail($id)
    {
        $doc = $this->docModel->select('repo_documents.*, c.name as category_name, u.fullname as uploader')
                              ->join('repo_categories c', 'c.id = repo_documents.category_id')
                              ->join('users u', 'u.id = repo_documents.uploaded_by', 'left') // Gunakan Left Join
                              ->where('repo_documents.id', $id)
                              ->where('repo_documents.is_public', 1)
                              ->first();

        if (!$doc) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Dokumen tidak ditemukan.");
        }

        // Ambil kategori untuk dropdown di header (agar tidak error undefined variable di view detail)
        $categories = $this->catModel->findAll();

        $data = [
            'title'      => $doc['title'] . ' | Repository POLMET SUMATRA', // Diubah menjadi POLMET SUMATRA
            'doc'        => $doc,
            'categories' => $categories, // PENTING: Variabel ini dibutuhkan oleh view layout/navbar di detail
            'f_cat'      => null,
            'f_search'   => null
        ];

        return view('portal/repository/detail', $data);
    }
}