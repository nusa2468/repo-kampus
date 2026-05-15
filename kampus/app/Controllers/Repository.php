<?php

namespace App\Controllers;

use App\Models\RepositoryModel;

class Repository extends BaseController
{
    protected $repoModel;
    protected $db;

    public function __construct() {
        $this->repoModel = new RepositoryModel();
        $this->db = \Config\Database::connect();
        helper(['form', 'url']);
    }

    public function index()
    {
        $search = $this->request->getVar('search');
        $cat = $this->request->getVar('category');
        
        $data = [
            'title' => 'Repository POLMET SUMATRA', // Diubah menjadi POLMET SUMATRA
            'documents' => $this->repoModel->getDocumentsWithCategory($search, $cat)->paginate(10, 'repo'),
            'pager' => $this->repoModel->pager,
            'categories' => $this->db->table('repo_categories')->get()->getResultArray(),
            'search' => $search,
            'selected_cat' => $cat
        ];
        return view('repository/index', $data);
    }

    public function detail($id)
    {
        $doc = $this->repoModel->select('repo_documents.*, repo_categories.name as category_name')
                               ->join('repo_categories', 'repo_categories.id = repo_documents.category_id')
                               ->find($id);

        if (!$doc) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        return view('repository/detail', ['title' => $doc['title'], 'doc' => $doc]);
    }

    public function new()
    {
        $data = [
            'title'      => 'Tambah Dokumen Baru | Repository POLMET SUMATRA', // Diubah menjadi POLMET SUMATRA
            'categories' => $this->db->table('repo_categories')->get()->getResultArray(),
            'validation' => \Config\Services::validation(),
            'doc'        => []
        ];
        return view('repository/form', $data);
    }
    
    public function edit($id)
    {
        $doc = $this->repoModel->find($id);
        if (!$doc) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'title'      => 'Edit Dokumen | Repository POLMET SUMATRA', // Diubah menjadi POLMET SUMATRA
            'categories' => $this->db->table('repo_categories')->get()->getResultArray(),
            'doc'        => $doc,
            'validation' => \Config\Services::validation()
        ];
        return view('repository/form', $data);
    }

    // PERBAIKAN: Method Create menerima input tanggal
    public function create()
    {
        // ... (Validasi file/link tetap sama) ...
        $file = $this->request->getFile('file_repo');
        $link = $this->request->getPost('document_link');

        $rules = [
            'title'       => 'required|min_length[10]',
            'category_id' => 'required',
            'author'      => 'required',
            'abstract'    => 'required',
            'year'        => 'required|numeric',
            'file_repo'   => 'max_size[file_repo,5120]|ext_in[file_repo,pdf]',
            'document_link' => 'valid_url|permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        if ((!$file->isValid()) && empty($link)) {
             return redirect()->back()->withInput()->with('error', 'Wajib melampirkan File PDF atau Link Dokumen.');
        }

        $fileName = null;
        if ($file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/repository', $fileName);
        }

        // Ambil input tanggal, ganti 'T' dengan spasi agar sesuai MySQL
        $pubDate = $this->request->getPost('published_at');
        $pubDate = str_replace('T', ' ', $pubDate) . ':00'; // Format: YYYY-MM-DD HH:MM:SS

        $this->repoModel->save([
            'title'         => $this->request->getPost('title'),
            'category_id'   => $this->request->getPost('category_id'),
            'author'        => $this->request->getPost('author'),
            'abstract'      => $this->request->getPost('abstract'),
            'year'          => $this->request->getPost('year'),
            'keywords'      => $this->request->getPost('keywords'),
            'status'        => $this->request->getPost('status'), // Simpan status
            'file_path'     => $fileName,
            'document_link' => $this->request->getPost('document_link'),
            'published_at'  => $pubDate // Pakai input user
        ]);

        return redirect()->to('/repository')->with('success', 'Dokumen berhasil dipublikasikan.');
    }

    // PERBAIKAN: Method Update menerima input tanggal
    public function update($id)
    {
        $doc = $this->repoModel->find($id);
        
        $rules = [
            'title'       => 'required|min_length[10]',
            'category_id' => 'required',
            'author'      => 'required',
            'abstract'    => 'required',
            'year'        => 'required|numeric',
            'file_repo'   => 'max_size[file_repo,5120]|ext_in[file_repo,pdf]',
            'document_link' => 'valid_url|permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $fileName = $doc['file_path'];
        $file = $this->request->getFile('file_repo');

        if ($file->isValid() && !$file->hasMoved()) {
            if ($fileName && file_exists('uploads/repository/' . $fileName)) {
                unlink('uploads/repository/' . $fileName);
            }
            $fileName = $file->getRandomName();
            $file->move('uploads/repository', $fileName);
        }

        // Format tanggal
        $pubDate = $this->request->getPost('published_at');
        $pubDate = str_replace('T', ' ', $pubDate) . ':00';

        $this->repoModel->update($id, [
            'title'         => $this->request->getPost('title'),
            'category_id'   => $this->request->getPost('category_id'),
            'author'        => $this->request->getPost('author'),
            'abstract'      => $this->request->getPost('abstract'),
            'year'          => $this->request->getPost('year'),
            'keywords'      => $this->request->getPost('keywords'),
            'status'        => $this->request->getPost('status'),
            'published_at'  => $pubDate, // Pakai input user
            'document_link' => $this->request->getPost('document_link'),
            'file_path'     => $fileName
        ]);

        return redirect()->to('/repository')->with('success', 'Dokumen berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->repoModel->delete($id); 
        return redirect()->to('/repository')->with('success', 'Dokumen dipindahkan ke sampah.');
    }
}