<?php 

namespace App\Models\Academic;

use CodeIgniter\Model;

class YearModel extends Model {
    protected $table            = 'acad_years';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['name', 'semester', 'is_active', 'status'];
    protected $returnType       = 'array'; // Penting agar konsisten dengan model lain
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    
    /**
     * Mendapatkan Tahun Akademik yang sedang Aktif
     * @return array|null
     */
    public function getActive() { 
        return $this->where('is_active', 1)->first(); 
    }

    /**
     * Helper cepat untuk mendapatkan ID Tahun Aktif
     * Berguna untuk input data default tanpa perlu cek null manual berulang kali
     * @return int|null
     */
    public function getActiveId() {
        $active = $this->getActive();
        return $active ? $active['id'] : null;
    }

    /**
     * Alias untuk sinkronisasi controller lama
     */
    public function getActiveYear() {
        return $this->getActive();
    }
}