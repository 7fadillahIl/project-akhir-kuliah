<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Pengajuan;
use App\Models\TransWorkflow;
use Illuminate\Http\Request;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade as PDF;

class MasyarakatController extends Controller
{
    public function pengaduanMasyarakat()
    {

        $pengaduan = Pengaduan::all();
        return view('masyarakat.pengaduan_layanan_masyarakat', compact('pengaduan'));
    }

    public function pengajuanSurat()
    {

        $data = Pengajuan::with('user', 'user.nik', 'transworkflow', 'transworkflow.wf_reference')->get();
        return view('masyarakat/pengajuan_surat_masyarakat', compact('data'));
    }

    public function pengajuanSurattracing($id)
    {

        $data = TransWorkflow::where('pengajuan_id', $id)->get();
        return response()->json(array('data' => $data), 200);
    }

    public function pengaduan(Request $request)
    {

        $this->validate($request, [
            'judul_pengaduan' => 'required',
            'detail_pengaduan' => 'required',
            'lokasi_kejadian' => 'required',
            'waktu_kejadian' => 'required',
            'created_by' => 'required',

        ]);


        $pengaduan = new Pengaduan();
        $pengaduan->judul_pengaduan = $request->judul_pengaduan;
        $pengaduan->detail_pengaduan = $request->detail_pengaduan;
        $pengaduan->lokasi_kejadian = $request->lokasi_kejadian;
        $pengaduan->status = "open";
        $pengaduan->user_id = $request->created_by;
        $pengaduan->user_level_id = '4';
        $pengaduan->created_date = $request->waktu_kejadian;
        $pengaduan->save();

        $notif = Notifikasi::where('jenis', 'Pengaduan')->where('flag', 'Verifikator')->first();
        $jumlahnotif = $notif->jumlah + 1;
        $update = Notifikasi::where('jenis', 'Pengaduan')->where('flag', 'Verifikator')->update([
            'jumlah' => $jumlahnotif,
        ]);

        return redirect()->route('masyarakat.home')->with('success', 'pengaduan akan di proses');
    }

    public function pengajuan(Request $request)
    {
        // Validasi input
        $request->validate([
            'jenis_surat' => 'required',
            'kebutuhan' => 'required',
            'lampiran1' => 'nullable|mimes:jpeg,png|max:2048',
            'lampiran2' => 'nullable|mimes:jpeg,png|max:2048',
            'lampiran3' => 'nullable|mimes:jpeg,png|max:2048',
            'lampiran4' => 'nullable|mimes:jpeg,png|max:2048',
        ]);
    
        $id = $request->created_by;
    
        // Simpan file lampiran jika ada
        $extension1 = $extension2 = $extension3 =  $extension4 = null;
        if ($request->hasFile('lampiran1')) {
            $extension1 = $request->lampiran1->extension();
            $request->lampiran1->storeAs('/public/img', $id . "_lampiran1." . $extension1);
        }
        
        if ($request->hasFile('lampiran2')) {
            $extension2 = $request->lampiran2->extension();
            $request->lampiran2->storeAs('/public/img', $id . "_lampiran2." . $extension2);
        }
        
        if ($request->hasFile('lampiran3')) {
            $extension3 = $request->lampiran3->extension();
            $request->lampiran3->storeAs('/public/img', $id . "_lampiran3." . $extension3);
        }
        
        if ($request->hasFile('lampiran4')) {
            $extension4 = $request->lampiran4->extension();
            $request->lampiran4->storeAs('/public/img', $id . "_lampiran4." . $extension4);
        }
    
        // Catat riwayat pengajuan
        $date = date('d/m/Y  G:i:s');
        $history = json_encode(["Surat Diajukan", $date]);
    
        // Simpan ke tabel pengajuan
        $pengajuan = new Pengajuan();
        $pengajuan->jenis_surat = $request->jenis_surat;
        $pengajuan->kebutuhan = $request->kebutuhan;
        $pengajuan->user_id = $id;
        $pengajuan->created_date = now();
    
        if ($extension1) $pengajuan->Lampiran_1 = $id . "_lampiran1." . $extension1;
        if ($extension2) $pengajuan->Lampiran_2 = $id . "_lampiran2." . $extension2;
        if ($extension3) $pengajuan->Lampiran_3 = $id . "_lampiran3." . $extension3;
        if ($extension4) $pengajuan->Lampiran_4 = $id . "_lampiran4." . $extension4;
    
        $pengajuan->save();
    
        // Simpan ke transworkflow
        $transworkflow = new TransWorkflow();
        $transworkflow->history = $history;
        $pengajuan->transworkflow()->save($transworkflow);
    
        // Update notifikasi
        $notif = Notifikasi::where('jenis', 'Pengajuan')->where('flag', 'Verifikator')->first();
        if ($notif) {
            $notif->jumlah += 1;
            $notif->save();
        }
    
        return redirect()->route('masyarakat.home')->with('success', 'Pengajuan surat akan diproses.');
    }
    

    public function generatePDF($id)
    {
        $item = Pengajuan::where('id', $id)->with('user', 'user.nik')->get();
        foreach ($item as $data)

            if ($data->jenis_surat == 'surat_pembuatan_ektp') {
                return  $pdf = PDF::loadView('surat/surat_pembuatan_ektp/index', compact('data'))
                    ->stream('surat-pembuatan-ektp' . $data->user['nik']->id_ktp . '.pdf');

            } else if ($data->jenis_surat == 'surat_pembuatan_kartu_keluarga') {
                return  $pdf = PDF::loadView('surat/surat_pembuatan_kartu_keluarga/index', compact('data'))
                    ->stream('surat-pembuatan-kartu-keluarga' . $data->user['nik']->id_ktp . '.pdf');

            } else if ($data->jenis_surat == 'surat_pembuatan_skck') {
                return  $pdf = PDF::loadView('surat/surat_pembuatan_skck/index', compact('data'))
                    ->stream('surat-pembuatan-skck' . $data->user['nik']->id_ktp . '.pdf');

            } else if ($data->jenis_surat == 'surat_keterangan_tinggal_sementara') {
                return  $pdf = PDF::loadView('surat/surat_keterangan_tinggal_sementara/index', compact('data'))
                    ->stream('surat-keterangan-tinggal-sementara' . $data->user['nik']->id_ktp . '.pdf');

            } else if ($data->jenis_surat == 'surat_keterangan_masuk_penduduk') {
                return  $pdf = PDF::loadView('surat/surat_keterangan_masuk_penduduk/index', compact('data'))
                    ->stream('surat-keterangan-masuk-penduduk' . $data->user['nik']->id_ktp . '.pdf');

            } else if ($data->jenis_surat == 'surat_keterangan_pindah_penduduk') {
                return  $pdf = PDF::loadView('surat/surat_keterangan_pindah_penduduk/index', compact('data'))
                    ->stream('surat-keterangan-pindah-penduduk' . $data->user['nik']->id_ktp . '.pdf');

            } else if ($data->jenis_surat == 'surat_keterangan_kelahiran') {
                return  $pdf = PDF::loadView('surat/surat_keterangan_kelahiran/index', compact('data'))
                    ->stream('surat-keterangan-kelahiran' . $data->user['nik']->id_ktp . '.pdf');

            } else if ($data->jenis_surat == 'surat_keterangan_kematian') {
                return  $pdf = PDF::loadView('surat/surat_keterangan_kematian/index', compact('data'))
                    ->stream('surat-keterangan-kematian' . $data->user['nik']->id_ktp . '.pdf');

            } else if ($data->jenis_surat == 'surat_permohonan_akta_kelahiran') {
                return  $pdf = PDF::loadView('surat/surat_permohonan_akta_kelahiran/index', compact('data'))
                    ->stream('surat-permohonan-akta-kelahiran' . $data->user['nik']->id_ktp . '.pdf');

            } else if ($data->jenis_surat == 'surat_permohonan_akta_kematian') {
                return  $pdf = PDF::loadView('surat/surat_permohonan_akta_kematian/index', compact('data'))
                    ->stream('surat-permohonan-akta-kematian' . $data->user['nik']->id_ktp . '.pdf');
            }
    }
}
