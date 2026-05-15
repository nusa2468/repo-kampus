<?php 

namespace App\Models\Asset;
use CodeIgniter\Model;

class RoomModel extends Model {
    protected $table = 'asset_rooms';
    protected $primaryKey = 'id';
    protected $allowedFields = ['building_id', 'code', 'name', 'floor_number', 'capacity', 'type', 'facilities'];
    protected $useTimestamps = true; protected $useSoftDeletes = true; protected $deletedField = 'deleted_at';

    public function getRooms() {
        return $this->select('asset_rooms.*, asset_buildings.name as building_name')
                    ->join('asset_buildings', 'asset_buildings.id = asset_rooms.building_id')
                    ->findAll();
    }
}