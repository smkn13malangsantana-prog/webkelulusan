<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Siswa extends BaseController
{
    public function index()
    {
        $model = new SiswaModel();

        $keyword = $this->request->getGet('q');

        if ($keyword) {
            $model->like('nama', $keyword)
                ->orLike('nisn', $keyword);
        }

        $data = [
            'siswa' => $model->findAll(),
            'keyword' => $keyword
        ];

        return view('admin/siswa/index', $data);
    }

    public function tambah()
    {
        return view('admin/siswa/tambah');
    }

    public function simpan()
    {
        $model = new SiswaModel();

        $model->save([
            'nisn' => $this->request->getPost('nisn'),
            'nama' => $this->request->getPost('nama'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'kelas' => $this->request->getPost('kelas'),
            'kompetensi_keahlian' => $this->request->getPost('kompetensi_keahlian'),
            'sekolah' => $this->request->getPost('sekolah'),
            'status' => $this->request->getPost('status'),
            'sudah_cek' => 0
        ]);

        return redirect()->to('/adm/siswa');
    }

    public function hapus($id)
    {
        $model = new SiswaModel();
        $model->delete($id);

        return redirect()->to('/adm/siswa');
    }


    public function edit($id)
    {
        $model = new SiswaModel();

        $data['siswa'] = $model->find($id);

        return view('admin/siswa/edit', $data);
    }

    public function update($id)
    {
        $model = new SiswaModel();

        $model->update($id, [
            'nisn' => $this->request->getPost('nisn'),
            'nama' => $this->request->getPost('nama'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'kelas' => $this->request->getPost('kelas'),
            'kompetensi_keahlian' => $this->request->getPost('kompetensi_keahlian'),
            'sekolah' => $this->request->getPost('sekolah'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/adm/siswa');
    }

    public function hapusMultiple()
    {
        if (!session()->get('admin')) {
         return redirect()->to('/adm');
        }
    
        $model = new SiswaModel();

        $ids = $this->request->getPost('ids');

        if ($ids) {
            $model->whereIn('id', $ids)->delete();
        }

        return redirect()->to('/adm/siswa');
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // header kolom
        $header = [
            'nisn',
            'nama',
            'tempat_lahir',
            'tanggal_lahir',
            'kelas',
            'kompetensi_keahlian',
            'sekolah',
            'status'
        ];

        $sheet->fromArray([$header], NULL, 'A1');

        $writer = new Xlsx($spreadsheet);

        $filename = 'template_siswa.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function importExcel()
    {
        $file = $this->request->getFile('file');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid');
        }

        $spreadsheet = IOFactory::load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet()->toArray();

        $model = new \App\Models\SiswaModel();

        foreach ($sheet as $i => $row) {

            if ($i == 0) continue; // skip header

            $model->save([
                'nisn' => $row[0],
                'nama' => $row[1],
                'tempat_lahir' => $row[2],
                'tanggal_lahir' => $row[3],
                'kelas' => $row[4],
                'kompetensi_keahlian' => $row[5],
                'sekolah' => $row[6],
                'status' => $row[7],
                'sudah_cek' => 0
            ]);
        }

        return redirect()->to('/adm/siswa');
    }
}