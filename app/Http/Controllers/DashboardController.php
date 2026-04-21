<?php

namespace App\Http\Controllers;

use App\Models\DataQc;

class DashboardController extends Controller
{
    public function index()
    {
        $result = DataQc::all();
        
        $data = [];
        foreach ($result as $row) {
            $data[] = [
                'bln' => $row->bln,
                'thn' => $row->thn,
                'tanggal' => $row->tanggal,
                'status' => $row->status
            ];
        }

        $rekap = [];
        $total_ok = $total_not = $total_repair = $total_tindak = $total_belum_ada = 0;

        foreach ($data as $d) {
            $bulan_part = $d['bln'] ?? '';
            $tahun_part = $d['thn'] ?? '';

            if ((empty($bulan_part) || empty($tahun_part)) && !empty($d['tanggal'])) {
                $date = date_create($d['tanggal']);
                if ($date) {
                    if (empty($bulan_part)) {
                        $bulan_part = date_format($date, 'F');
                    }
                    if (empty($tahun_part)) {
                        $tahun_part = date_format($date, 'Y');
                    }
                }
            }

            $bulan = trim(($bulan_part ?: 'Unknown') . ($tahun_part ? ' ' . $tahun_part : ''));
            $rawStatus = strtoupper(trim($d['status'] ?? ''));
            $status = $rawStatus;

            if ($rawStatus === '' || $rawStatus === '-') {
                $status = 'BELUM ADA';
            }

            if ($rawStatus === 'TINDAK') {
                $status = 'TINDAK LANJUT';
            }

            if (!isset($rekap[$bulan])) {
                $rekap[$bulan] = ['OK' => 0, 'NOT' => 0, 'REPAIR' => 0, 'TINDAK LANJUT' => 0, 'total' => 0];
            }

            switch ($status) {
                case 'OK':
                    $rekap[$bulan]['OK']++;
                    $total_ok++;
                    break;
                case 'REPAIR':
                    $rekap[$bulan]['REPAIR']++;
                    $total_repair++;
                    break;
                case 'TINDAK LANJUT':
                    $rekap[$bulan]['TINDAK LANJUT']++;
                    $total_tindak++;
                    break;
                case 'BELUM ADA':
                    $total_belum_ada++;
                    break;
                default:
                    $rekap[$bulan]['NOT']++;
                    $total_not++;
            }

            $rekap[$bulan]['total']++;
        }
        
        $total_all = $total_ok + $total_not + $total_repair + $total_tindak + $total_belum_ada;

        // Get latest 10 QC data
        $latest_data_qc = DataQc::orderBy('id', 'desc')->limit(10)->get();

        return view('dashboard', compact('rekap', 'total_ok', 'total_not', 'total_repair', 'total_tindak', 'total_belum_ada', 'total_all', 'latest_data_qc'));
    }
}
