<?php

namespace App\Controllers;

use App\Models\TaskModel;

class Todo extends BaseController
{
    protected $taskModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
    }

    
    public function index()
    {
        $data = [
            'tasks' => $this->taskModel->orderBy('id', 'DESC')->findAll()
        ];

        return view('todo_view', $data);
    }

    
    public function store()
    {
        $this->taskModel->save([
            'judul'     => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'status'    => 'belum'
        ]);

        return redirect()->to('/')->with('pesan', 'Tugas berhasil ditambahkan!');
    }

    
    public function done($id)
    {
        $this->taskModel->update($id, ['status' => 'selesai']);
        return redirect()->to('/')->with('pesan', 'Tugas ditandai selesai!');
    }

    
    public function delete($id)
    {
        $this->taskModel->delete($id);
        return redirect()->to('/')->with('pesan', 'Tugas berhasil dihapus!');
    }
}
