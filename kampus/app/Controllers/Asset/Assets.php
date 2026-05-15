<?php namespace App\Controllers\Asset;

use App\Controllers\BaseController;
use App\Models\Asset\LandModel;
use App\Models\Asset\BuildingModel;
use App\Models\Asset\RoomModel;
use App\Models\Asset\ItemModel;

class Assets extends BaseController
{
    protected $landModel, $buildModel, $roomModel, $itemModel;

    public function __construct() {
        $this->landModel = new LandModel();
        $this->buildModel = new BuildingModel();
        $this->roomModel = new RoomModel();
        $this->itemModel = new ItemModel();
        helper(['form', 'url', 'number']);
    }

    public function index() {
        // ... (Method index sama seperti sebelumnya) ...
        $tab = $this->request->getGet('tab') ?? 'overview';
        
        $data = [
            'title' => 'Manajemen Sarana & Prasarana',
            'tab'   => $tab,
            'stats' => [
                'lands' => $this->landModel->countAllResults(),
                'buildings' => $this->buildModel->countAllResults(),
                'rooms' => $this->roomModel->countAllResults(),
                'items' => $this->itemModel->countAllResults(),
                'items_bad' => $this->itemModel->where('condition !=', 'Baik')->countAllResults()
            ]
        ];

        if ($tab == 'land') $data['lands'] = $this->landModel->findAll();
        elseif ($tab == 'building') $data['buildings'] = $this->buildModel->getBuildings();
        elseif ($tab == 'room') $data['rooms'] = $this->roomModel->getRooms();
        elseif ($tab == 'item') {
            $search = $this->request->getGet('search');
            $data['items'] = $this->itemModel->getItemsFiltered($search)->paginate(10, 'items');
            $data['pager'] = $this->itemModel->pager;
            $data['search'] = $search;
        }

        return view('asset/index', $data);
    }

    // --- FORM EDIT (GENERIC) ---
    public function edit($type, $id) {
        $data = ['title' => 'Edit Data ' . ucfirst($type), 'type' => $type];

        if ($type == 'land') {
            $data['land'] = $this->landModel->find($id);
            if (!$data['land']) return redirect()->to('/asset/assets?tab=land')->with('error', 'Data tidak ditemukan.');
        } 
        elseif ($type == 'building') {
            $data['lands'] = $this->landModel->findAll();
            $data['building'] = $this->buildModel->find($id);
            if (!$data['building']) return redirect()->to('/asset/assets?tab=building')->with('error', 'Data tidak ditemukan.');
        } 
        elseif ($type == 'room') {
            $data['buildings'] = $this->buildModel->findAll();
            $data['room'] = $this->roomModel->find($id);
            if (!$data['room']) return redirect()->to('/asset/assets?tab=room')->with('error', 'Data tidak ditemukan.');
        } 
        elseif ($type == 'item') {
            $data['rooms'] = $this->roomModel->findAll();
            $data['item'] = $this->itemModel->find($id);
            if (!$data['item']) return redirect()->to('/asset/assets?tab=item')->with('error', 'Data tidak ditemukan.');
        }

        // Gunakan view yang sama dengan create (form_*)
        // Pastikan view form mendukung pengisian value (old value atau data dari DB)
        return view('asset/form_' . $type, $data);
    }

    public function new($type) {
        // ... (Method new sama seperti sebelumnya) ...
        $data = ['title' => 'Tambah Data ' . ucfirst($type), 'type' => $type];
        
        if($type == 'building') $data['lands'] = $this->landModel->findAll();
        if($type == 'room') $data['buildings'] = $this->buildModel->findAll();
        if($type == 'item') $data['rooms'] = $this->roomModel->findAll();

        return view('asset/form_' . $type, $data);
    }

    // --- UPDATE ACTIONS ---

    public function create_land() {
        $this->landModel->save($this->request->getPost());
        return redirect()->to('/asset/assets?tab=land')->with('success', 'Data Tanah berhasil disimpan.');
    }
    
    public function update_land($id) {
        $data = $this->request->getPost();
        $data['id'] = $id; // Force ID untuk update
        $this->landModel->save($data);
        return redirect()->to('/asset/assets?tab=land')->with('success', 'Data Tanah diperbarui.');
    }

    public function delete_land($id) {
        $this->landModel->delete($id);
        return redirect()->to('/asset/assets?tab=land')->with('success', 'Data Tanah dihapus.');
    }

    public function create_building() {
        $this->buildModel->save($this->request->getPost());
        return redirect()->to('/asset/assets?tab=building')->with('success', 'Data Gedung berhasil disimpan.');
    }

    public function update_building($id) {
        $data = $this->request->getPost();
        $data['id'] = $id;
        $this->buildModel->save($data);
        return redirect()->to('/asset/assets?tab=building')->with('success', 'Data Gedung diperbarui.');
    }

    public function delete_building($id) {
        $this->buildModel->delete($id);
        return redirect()->to('/asset/assets?tab=building')->with('success', 'Data Gedung dihapus.');
    }

    public function create_room() {
        $this->roomModel->save($this->request->getPost());
        return redirect()->to('/asset/assets?tab=room')->with('success', 'Data Ruangan berhasil disimpan.');
    }

    public function update_room($id) {
        $data = $this->request->getPost();
        $data['id'] = $id;
        $this->roomModel->save($data);
        return redirect()->to('/asset/assets?tab=room')->with('success', 'Data Ruangan diperbarui.');
    }

    public function delete_room($id) {
        $this->roomModel->delete($id);
        return redirect()->to('/asset/assets?tab=room')->with('success', 'Data Ruangan dihapus.');
    }

    public function create_item() {
        $this->itemModel->save($this->request->getPost());
        return redirect()->to('/asset/assets?tab=item')->with('success', 'Inventaris berhasil ditambahkan.');
    }

    public function update_item($id) {
        $data = $this->request->getPost();
        $data['id'] = $id;
        $this->itemModel->save($data);
        return redirect()->to('/asset/assets?tab=item')->with('success', 'Inventaris diperbarui.');
    }
    
    public function delete_item($id) {
        $this->itemModel->delete($id);
        return redirect()->to('/asset/assets?tab=item')->with('success', 'Inventaris dihapus.');
    }
}