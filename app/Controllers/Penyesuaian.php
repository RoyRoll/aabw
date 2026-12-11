<?php

namespace App\Controllers;

use App\Models\ModelAkun3;
use App\Models\ModelNilaiPenyesuaian;
use App\Models\ModelPenyesuaian;
use App\Models\ModelStatus;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\RESTful\ResourceController;

/**
 * @property IncomingRequest $request
 */
class Penyesuaian extends ResourceController
{
    protected $objPenyesuaian;
    protected $objNilaiPenyesuaian;
    protected $db;

    public function __construct()
    {
        $this->db                  = \Config\Database::connect();
        $this->objPenyesuaian      = new ModelPenyesuaian();
        $this->objNilaiPenyesuaian = new ModelNilaiPenyesuaian();
    }

    public function index()
    {
        $data['dtpenyesuaian'] = $this->objPenyesuaian->orderBy('tanggal', 'DESC')->findAll();
        return view('penyesuaian/index', $data);
    }

    public function show($id = null)
    {
        $penyesuaian = $this->objPenyesuaian->find($id);
        if (! is_object($penyesuaian)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['dtpenyesuaian'] = $penyesuaian;
        $data['dtnilai']       = $this->db->table('tbl_nilaipenyesuaian n')
            ->select('n.*, a.nama_akun3, s.status')
            ->join('akun3s a', 'a.kode_akun3 = n.kode_akun3', 'left')
            ->join('tbl_status s', 's.id_status = n.id_status', 'left')
            ->where('n.id_penyesuaian', $id)
            ->get()
            ->getResult();

        return view('penyesuaian/show', $data);
    }

    public function new()
    {
        return view('penyesuaian/new');
    }

    public function create()
    {
        $data1 = [
            'tanggal'   => $this->request->getVar('tanggal'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'ketjurnal' => $this->request->getVar('ketjurnal'),
        ];
        $this->db->table('tbl_penyesuaian')->insert($data1);
        $id_penyesuaian = $this->db->insertID();

        $kode_akun3 = $this->request->getVar('kode_akun3') ?? [];
        $debit      = $this->request->getVar('debit') ?? [];
        $kredit     = $this->request->getVar('kredit') ?? [];
        $id_status  = $this->request->getVar('id_status') ?? [];

        $data2 = [];
        for ($i = 0; $i < count($kode_akun3); $i++) {
            $data2[] = [
                'id_penyesuaian' => $id_penyesuaian,
                'kode_akun3'     => $kode_akun3[$i],
                'debit'          => (float) ($debit[$i] ?? 0),
                'kredit'         => (float) ($kredit[$i] ?? 0),
                'id_status'      => (int) ($id_status[$i] ?? 5),
            ];
        }

        if ($data2 !== []) {
            $this->objNilaiPenyesuaian->insertBatch($data2);
        }

        return redirect()->to(site_url('penyesuaian'))->with('success', 'Data Berhasil di Simpan');
    }

    public function edit($id = null)
    {
        $penyesuaian = $this->objPenyesuaian->find($id);
        if (! is_object($penyesuaian)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['dtpenyesuaian'] = $penyesuaian;
        $data['dtnilai']       = $this->objNilaiPenyesuaian->where('id_penyesuaian', $id)->findAll();
        $data['dtakun3']       = (new ModelAkun3())->findAll();
        $data['dtstatus']      = (new ModelStatus())->findAll();

        return view('penyesuaian/edit', $data);
    }

    public function update($id = null)
    {
        $data1 = [
            'tanggal'   => $this->request->getVar('tanggal'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'ketjurnal' => $this->request->getVar('ketjurnal'),
        ];
        $this->db->table('tbl_penyesuaian')->where(['id_penyesuaian' => $id])->update($data1);
        $this->objNilaiPenyesuaian->where('id_penyesuaian', $id)->delete();

        $kode_akun3 = $this->request->getVar('kode_akun3') ?? [];
        $debit      = $this->request->getVar('debit') ?? [];
        $kredit     = $this->request->getVar('kredit') ?? [];
        $id_status  = $this->request->getVar('id_status') ?? [];

        $data2 = [];
        for ($i = 0; $i < count($kode_akun3); $i++) {
            $data2[] = [
                'id_penyesuaian' => $id,
                'kode_akun3'     => $kode_akun3[$i],
                'debit'          => (float) ($debit[$i] ?? 0),
                'kredit'         => (float) ($kredit[$i] ?? 0),
                'id_status'      => (int) ($id_status[$i] ?? 5),
            ];
        }

        if ($data2 !== []) {
            $this->objNilaiPenyesuaian->insertBatch($data2);
        }

        return redirect()->to(site_url('penyesuaian'))->with('success', 'Data Berhasil di Update');
    }

    public function delete($id = null)
    {
        $this->objNilaiPenyesuaian->where(['id_penyesuaian' => $id])->delete();
        $this->objPenyesuaian->where(['id_penyesuaian' => $id])->delete();
        return redirect()->to(site_url('penyesuaian'))->with('success', 'Data Berhasil Di Hapus');
    }
}
