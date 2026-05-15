<?php 

namespace App\Models\Asset;
use CodeIgniter\Model;

class BuildingModel extends Model {
    protected $table = 'asset_buildings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['land_id', 'code', 'name', 'floor_count', 'building_area', 'ownership_status', 'condition', 'construction_year'];
    protected $useTimestamps = true; protected $useSoftDeletes = true; protected $deletedField = 'deleted_at';
    
    public function getBuildings() {
        return $this->select('asset_buildings.*, asset_lands.name as land_name')
                    ->join('asset_lands', 'asset_lands.id = asset_buildings.land_id')
                    ->findAll();
    }
}