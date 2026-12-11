<?php

namespace App\Controllers;

use App\Models\ModelAkun3;
use App\Models\ModelNilai;
use App\Models\ModelStatus;
use App\Models\ModelTransaksi;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\RESTful\ResourceController;

/**
 * @property IncomingRequest $request
 */
class Transaksi extends ResourceController
{
    protected $objTransaksi;
    protected $objNilai;
    protected $db;

    public function __construct()
    {
        $this->db           = \Config\Database::connect();
        $this->objTransaksi = new ModelTransaksi();
        $this->objNilai     = new ModelNilai();
    }

    public function index()
    {
        $data['dttransaksi'] = $this->objTransaksi->orderBy('tanggal', 'DESC')->findAll();
        return view('transaksi/index', $data);
    }

    public function show($id = null)
    {
        $transaksi = $this->objTransaksi->find($id);
        if (! is_object($transaksi)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['dttransaksi'] = $transaksi;
        $data['dtnilai']     = $this->db->table('tbl_nilai n')
            ->select('n.*, a.nama_akun3, s.status')
            ->join('akun3s a', 'a.kode_akun3 = n.kode_akun3', 'left')
            ->join('tbl_status s', 's.id_status = n.id_status', 'left')
            ->where('n.id_transaksi', $id)
            ->get()
            ->getResult();

        return view('transaksi/show', $data);
    }

    public function new()
    {
        return view('transaksi/new');
    }

    public function create()
    {
        $data1 = [
            'kwitansi'  => $this->request->getVar('kwitansi'),
            'tanggal'   => $this->request->getVar('tanggal'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'ketjurnal' => $this->request->getVar('ketjurnal'),
        ];
        $this->db->table('tbl_transaksi')->insert($data1);
        $id_transaksi = $this->db->insertID();

        $kode_akun3 = $this->request->getVar('kode_akun3') ?? [];
        $debit      = $this->request->getVar('debit') ?? [];
        $kredit     = $this->request->getVar('kredit') ?? [];
        $id_status  = $this->request->getVar('id_status') ?? [];

        $data2 = [];
        for ($i = 0; $i < count($kode_akun3); $i++) {
            $data2[] = [
                'id_transaksi' => $id_transaksi,
                'kode_akun3'   => $kode_akun3[$i],
                'debit'        => (float) ($debit[$i] ?? 0),
                'kredit'       => (float) ($kredit[$i] ?? 0),
                'id_status'    => (int) ($id_status[$i] ?? 5),
            ];
        }

        if ($data2 !== []) {
            $this->objNilai->insertBatch($data2);
        }

        return redirect()->to(site_url('transaksi'))->with('success', 'Data Berhasil di Simpan');
    }

    public function edit($id = null)
    {
        $transaksi = $this->objTransaksi->find($id);
        if (! is_object($transaksi)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data['dttransaksi'] = $transaksi;
        $data['dtnilai']     = $this->objNilai->where('id_transaksi', $id)->findAll();
        $data['dtakun3']     = (new ModelAkun3())->findAll();
        $data['dtstatus']    = (new ModelStatus())->findAll();

        return view('transaksi/edit', $data);
    }

    public function update($id = null)
    {
        $data1 = [
            'kwitansi'  => $this->request->getVar('kwitansi'),
            'tanggal'   => $this->request->getVar('tanggal'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'ketjurnal' => $this->request->getVar('ketjurnal'),
        ];
        $this->db->table('tbl_transaksi')->where(['id_transaksi' => $id])->update($data1);
        $this->objNilai->where('id_transaksi', $id)->delete();

        $kode_akun3 = $this->request->getVar('kode_akun3') ?? [];
        $debit      = $this->request->getVar('debit') ?? [];
        $kredit     = $this->request->getVar('kredit') ?? [];
        $id_status  = $this->request->getVar('id_status') ?? [];

        $data2 = [];
        for ($i = 0; $i < count($kode_akun3); $i++) {
            $data2[] = [
                'id_transaksi' => $id,
                'kode_akun3'   => $kode_akun3[$i],
                'debit'        => (float) ($debit[$i] ?? 0),
                'kredit'       => (float) ($kredit[$i] ?? 0),
                'id_status'    => (int) ($id_status[$i] ?? 5),
            ];
        }

        if ($data2 !== []) {
            $this->objNilai->insertBatch($data2);
        }

        return redirect()->to(site_url('transaksi'))->with('success', 'Data Berhasil di Update');
    }

    public function delete($id = null)
    {
        $this->objNilai->where(['id_transaksi' => $id])->delete();
        $this->objTransaksi->where(['id_transaksi' => $id])->delete();
        return redirect()->to(site_url('transaksi'))->with('success', 'Data Berhasil Di Hapus');
    }

    public function akun3()
    {
        $akun3  = model(ModelAkun3::class);
        $result = $akun3->findAll();
        return $this->response->setJSON($result);
    }

    public function status()
    {
        $status = model(ModelStatus::class);
        $result = $status->findAll();
        return $this->response->setJSON($result);
    }
}
