<?php 

namespace App\Models\Asset;
use CodeIgniter\Model;

class LandModel extends Model {
    protected $table = 'asset_lands';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'location', 'surface_area', 'ownership_status', 'certificate_no', 'acquisition_date'];
    protected $useTimestamps = true; protected $useSoftDeletes = true; protected $deletedField = 'deleted_at';
}