<?php 

namespace App\Models\Asset;
use CodeIgniter\Model;

class ItemModel extends Model {
    protected $table = 'asset_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['room_id', 'code', 'name', 'category', 'brand', 'purchase_date', 'price', 'condition', 'photo'];
    protected $useTimestamps = true; protected $useSoftDeletes = true; protected $deletedField = 'deleted_at';

    public function getItemsFiltered($search = null) {
        $builder = $this->select('asset_items.*, asset_rooms.name as room_name, asset_rooms.code as room_code')
                        ->join('asset_rooms', 'asset_rooms.id = asset_items.room_id', 'left');
        if($search) {
            $builder->groupStart()->like('asset_items.name', $search)->orLike('asset_items.code', $search)->groupEnd();
        }
        return $builder->orderBy('id', 'DESC');
    }
}