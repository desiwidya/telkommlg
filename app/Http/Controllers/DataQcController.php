<?php

namespace App\Http\Controllers;

use App\Models\DataQc;
use App\Models\QcFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataQcController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = DataQc::with('fotos');
        $this->applyListFilters($query, $request);

        $data_qc = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('data_qc.index', compact('data_qc'));
    }

    public function export(Request $request)
    {
        $rows = DataQc::orderBy('id', 'asc')->get();

        $filename = 'data-qc-' . now()->format('Ymd-His') . '.xls';
        $html = view('data_qc.export_excel', compact('rows'))->render();

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function create()
    {
        if (Auth::user()->isWaspang()) {
            abort(403, 'Unauthorized');
        }
        return view('data_qc.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->isWaspang()) {
            abort(403, 'Unauthorized');
        }
        $validated = $request->validate([
            'tanggal' => 'nullable|date',
            'waspang' => 'nullable',
            'nama_aswas' => 'nullable',
            'sto' => 'nullable',
            'sc' => 'nullable',
            'inet' => 'nullable|regex:/^\d+$/',
            'telpn' => 'nullable|regex:/^08\d+$/',
            'nama_plgn' => 'nullable',
            'alamat_plgn' => 'nullable',
            'odp_wo' => 'nullable',
            'odp_real' => 'nullable',
            'port_odp' => 'nullable|regex:/^\d+$/',
            'dc' => 'nullable|regex:/^\d+$/',
            'redaman' => 'nullable',
            'or_code' => 'nullable',
            'tag_plgn' => 'nullable|regex:/^\d+$/',
            'crew' => 'nullable',
            'mitra_teknisi' => 'nullable|string|not_regex:/\d/',
            'nama_teknisi' => 'nullable|string|not_regex:/\d/',
            'thn_kabel' => 'nullable|regex:/^\d+$/',
            'panjang' => 'nullable|regex:/^\d+$/',
            'qr_code' => 'nullable',
            'odp_cek' => 'nullable',
            'claim_odp' => 'nullable',
            'lamp_hook' => 'nullable',
            'claim_rm' => 'nullable',
            'bentangan_rapi' => 'nullable',
            'ikr_rapi' => 'nullable',
            'patchcore' => 'nullable',
            'roset' => 'nullable',
            'otp' => 'nullable',
            'door_kabel' => 'nullable',
            'kesimpulan' => 'nullable',
            'status' => 'nullable',
            'photos' => 'nullable|array',
            'photos.*.jenis_foto' => 'required_with:photos.*.foto|string',
            'photos.*.ket_foto' => 'nullable|string',
            'photos.*.foto' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ], [
            'inet.regex' => 'INET hanya boleh angka.',
            'telpn.regex' => 'Telepon hanya boleh angka dan harus dimulai dengan 08.',
            'port_odp.regex' => 'Port ODP hanya boleh angka.',
            'dc.regex' => 'DC hanya boleh angka.',
            'tag_plgn.regex' => 'Tag Pelanggan hanya boleh angka.',
            'mitra_teknisi.not_regex' => 'Mitra Teknisi tidak boleh mengandung angka.',
            'nama_teknisi.not_regex' => 'Nama Teknisi tidak boleh mengandung angka.',
            'panjang.regex' => 'Panjang Kabel hanya boleh angka.',
            'thn_kabel.regex' => 'Tahun Kabel hanya boleh angka.',
            'photos.*.jenis_foto.required_with' => 'Jenis foto wajib dipilih jika upload foto diisi.',
        ]);

        if (!isset($validated['status']) || empty($validated['status'])) {
            $validated['status'] = '-';
        }

        $validated['no'] = (string) (DataQc::count() + 1);

        if (!empty($validated['tanggal'])) {
            $tanggal = Carbon::parse($validated['tanggal']);
            $validated['thn'] = (string) $tanggal->year;
            $validated['bln'] = $tanggal->translatedFormat('F');
        } else {
            $validated['thn'] = null;
            $validated['bln'] = null;
        }

        $dataQc = DataQc::create($validated);

        if ($request->has('photos') && is_array($request->photos)) {
            foreach ($request->photos as $index => $photoData) {
                if ($request->hasFile("photos.$index.foto")) {
                    $file = $request->file("photos.$index.foto");
                    $filename = time() . '_' . $index . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('uploads_qc', $filename, 'public');

                    QcFoto::create([
                        'data_qc_id' => $dataQc->id,
                        'jenis_foto' => $photoData['jenis_foto'] ?? null,
                        'ket_foto' => $photoData['ket_foto'] ?? null,
                        'nama_file' => $filename,
                    ]);
                }
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data QC berhasil ditambahkan'
            ]);
        }

        return redirect('/data-qc')->with('success', 'Data QC berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (Auth::user()->isWaspang()) {
            abort(403, 'Unauthorized');
        }
        $data_qc = DataQc::with('fotos')->findOrFail($id);
        return view('data_qc.edit', compact('data_qc'));
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->isWaspang()) {
            abort(403, 'Unauthorized');
        }
        $data_qc = DataQc::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'nullable|date',
            'waspang' => 'nullable',
            'nama_aswas' => 'nullable',
            'sto' => 'nullable',
            'sc' => 'nullable',
            'inet' => 'nullable|regex:/^\d+$/',
            'telpn' => 'nullable|regex:/^08\d+$/',
            'nama_plgn' => 'nullable',
            'alamat_plgn' => 'nullable',
            'odp_wo' => 'nullable',
            'odp_real' => 'nullable',
            'port_odp' => 'nullable|regex:/^\d+$/',
            'dc' => 'nullable|regex:/^\d+$/',
            'redaman' => 'nullable',
            'or_code' => 'nullable',
            'tag_plgn' => 'nullable|regex:/^\d+$/',
            'crew' => 'nullable',
            'mitra_teknisi' => 'nullable|string|not_regex:/\d/',
            'nama_teknisi' => 'nullable|string|not_regex:/\d/',
            'thn_kabel' => 'nullable|regex:/^\d+$/',
            'panjang' => 'nullable|regex:/^\d+$/',
            'qr_code' => 'nullable',
            'odp_cek' => 'nullable',
            'claim_odp' => 'nullable',
            'lamp_hook' => 'nullable',
            'claim_rm' => 'nullable',
            'bentangan_rapi' => 'nullable',
            'ikr_rapi' => 'nullable',
            'patchcore' => 'nullable',
            'roset' => 'nullable',
            'otp' => 'nullable',
            'door_kabel' => 'nullable',
            'kesimpulan' => 'nullable',
            'status' => 'nullable'
        ], [
            'inet.regex' => 'INET hanya boleh angka.',
            'telpn.regex' => 'Telepon hanya boleh angka dan harus dimulai dengan 08.',
            'port_odp.regex' => 'Port ODP hanya boleh angka.',
            'dc.regex' => 'DC hanya boleh angka.',
            'tag_plgn.regex' => 'Tag Pelanggan hanya boleh angka.',
            'mitra_teknisi.not_regex' => 'Mitra Teknisi tidak boleh mengandung angka.',
            'nama_teknisi.not_regex' => 'Nama Teknisi tidak boleh mengandung angka.',
            'panjang.regex' => 'Panjang Kabel hanya boleh angka.',
            'thn_kabel.regex' => 'Tahun Kabel hanya boleh angka.',
        ]);

        $validated['no'] = $data_qc->no;

        if (!empty($validated['tanggal'])) {
            $tanggal = Carbon::parse($validated['tanggal']);
            $validated['thn'] = (string) $tanggal->year;
            $validated['bln'] = $tanggal->translatedFormat('F');
        } else {
            $validated['thn'] = null;
            $validated['bln'] = null;
        }

        if (!Auth::check() || (!Auth::user()->isWaspang() && strtolower(trim(Auth::user()->name)) !== strtolower(trim($data_qc->waspang)))) {
            unset($validated['status']);
        } elseif (!isset($validated['status']) || empty($validated['status'])) {
            $validated['status'] = '-';
        }

        $data_qc->update($validated);

        return redirect('/data-qc')->with('success', 'Data QC berhasil diperbarui');
    }

    public function destroy($id)
    {
        if (Auth::user()->isWaspang()) {
            abort(403, 'Unauthorized');
        }
        $data_qc = DataQc::with('fotos')->findOrFail($id);
        
        // Hapus foto-foto terkait
        foreach ($data_qc->fotos as $foto) {
            Storage::disk('public')->delete('uploads_qc/' . $foto->nama_file);
            $foto->delete();
        }
        
        $data_qc->delete();

        return redirect('/data-qc')->with('success', 'Data QC berhasil dihapus');
    }

    public function uploadFoto(Request $request, $id)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif',
            'jenis_foto' => 'required',
            'ket_foto' => 'nullable'
        ]);

        $file = $request->file('foto');
        $filename = time() . '_' . 0 . '.' . $file->getClientOriginalExtension();
        $file->storeAs('uploads_qc', $filename, 'public');

        QcFoto::create([
            'data_qc_id' => $id,
            'jenis_foto' => $request->jenis_foto,
            'ket_foto' => $request->ket_foto,
            'nama_file' => $filename
        ]);

        return back()->with('success', 'Foto berhasil diupload');
    }

    public function deleteFoto($id, $foto_id)
    {
        $foto = QcFoto::findOrFail($foto_id);
        
        Storage::disk('public')->delete('uploads_qc/' . $foto->nama_file);
        
        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus');
    }

    public function show($id)
    {
        $data_qc = DataQc::with('fotos')->findOrFail($id);

        return view('data_qc.show', compact('data_qc'));
    }

    public function viewFoto(string $filename): StreamedResponse
    {
        $path = 'uploads_qc/' . $filename;
        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }

    public function downloadFoto(string $filename): StreamedResponse
    {
        $path = 'uploads_qc/' . $filename;
        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->download($path, $filename);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'nullable|string|in:,-,ok,not,repair,tindak_lanjut'
        ]);

        $data_qc = DataQc::findOrFail($id);

        // Only allow waspang to update status
        if (!Auth::user()->isWaspang()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $status = $request->status === '-' || $request->status === '' ? '-' : $request->status;
        $data_qc->update(['status' => $status]);

        return response()->json(['success' => true, 'message' => 'Status berhasil diperbarui']);
    }

    public function detailStatus($status)
    {
        $statusMap = [
            'ok' => 'OK',
            'not' => 'NOT',
            'repair' => 'REPAIR',
            'tindak' => 'TINDAK LANJUT',
            'tindak_lanjut' => 'TINDAK LANJUT',
            'belum_ada' => 'BELUM ADA'
        ];

        $statusLabel = $statusMap[$status] ?? null;
        
        if (!$statusLabel) {
            return redirect('/dashboard')->with('error', 'Status tidak valid');
        }

        // Query dengan status yang benar, ignore case and whitespace
        if ($statusLabel === 'BELUM ADA') {
            $data_qc = DataQc::where(function ($query) {
                $query->whereNull('status')
                    ->orWhereRaw('TRIM(status) = ?', [''])
                    ->orWhereRaw('TRIM(status) = ?', ['-']);
            })->paginate(10);
        } else {
            $acceptedStatuses = [$statusLabel];

            if ($statusLabel === 'TINDAK LANJUT') {
                $acceptedStatuses = ['TINDAK', 'TINDAK LANJUT'];
            }

            $data_qc = DataQc::where(function ($query) use ($acceptedStatuses) {
                foreach ($acceptedStatuses as $index => $value) {
                    $comparison = 'UPPER(TRIM(status)) = ?';
                    if ($index === 0) {
                        $query->whereRaw($comparison, [strtoupper($value)]);
                    } else {
                        $query->orWhereRaw($comparison, [strtoupper($value)]);
                    }
                }
            })->paginate(10);
        }
        
        return view('data_qc.detail_status', compact('data_qc', 'status', 'statusLabel'));
    }

    public function detailBulan(Request $request)
    {
        $periode = trim($request->query('periode', ''));

        if (empty($periode)) {
            return redirect('/dashboard')->with('error', 'Periode tidak valid');
        }

        $parts = preg_split('/\s+/', $periode, 2);
        $bln = $parts[0] ?? '';
        $thn = $parts[1] ?? '';

        $query = DataQc::query();

        // If we have a valid month name and year, try to filter by date range
        if (!empty($thn) && $bln !== 'Unknown') {
            // Map English month names to month numbers
            $monthMap = [
                'January' => '01', 'February' => '02', 'March' => '03', 'April' => '04',
                'May' => '05', 'June' => '06', 'July' => '07', 'August' => '08',
                'September' => '09', 'October' => '10', 'November' => '11', 'December' => '12'
            ];

            $monthNum = $monthMap[$bln] ?? null;

            if ($monthNum) {
                // Filter by date range for the specific month and year
                $startDate = $thn . '-' . $monthNum . '-01';
                $endDate = date('Y-m-t', strtotime($startDate)); // Last day of month

                $query->whereBetween('tanggal', [$startDate, $endDate]);
            } else {
                // Fallback to bln/thn fields if month name not recognized
                $query->where('bln', $bln)->where('thn', $thn);
            }
        } elseif (!empty($thn)) {
            // If Unknown month, filter by year only
            $query->whereYear('tanggal', $thn);
        } elseif (strtoupper($bln) === 'UNKNOWN') {
            // Handle Unknown month case
            $query->where(function($q) {
                $q->whereNull('bln')->orWhere('bln', '');
            });
        } else {
            // Fallback to original logic
            if (!empty($bln)) {
                $query->where('bln', $bln);
            }
            if (!empty($thn)) {
                $query->where('thn', $thn);
            }
        }

        $data_qc = $query->paginate(10);
        $statusLabel = 'Periode: ' . $periode;

        return view('data_qc.detail_status', compact('data_qc', 'statusLabel'));
    }

    private function applyListFilters($query, Request $request): void
    {
        if ($request->filled('sto')) {
            $query->where('sto', 'like', '%' . trim($request->sto) . '%');
        }

        if ($request->filled('bulan')) {
            $query->whereRaw('DATE_FORMAT(tanggal, "%Y-%m") = ?', [$request->bulan]);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        if ($request->filled('status')) {
            $status = trim(strtolower($request->status));

            if (in_array($status, ['tindak', 'tindak_lanjut'])) {
                $query->where(function ($sub) {
                    $sub->whereRaw('UPPER(TRIM(status)) = ?', ['TINDAK'])
                        ->orWhereRaw('UPPER(TRIM(status)) = ?', ['TINDAK LANJUT']);
                });
            } elseif ($status === 'belum_ada') {
                $query->where(function ($sub) {
                    $sub->whereNull('status')
                        ->orWhereRaw('TRIM(status) = ?', [''])
                        ->orWhereRaw('TRIM(status) = ?', ['-']);
                });
            } else {
                $query->whereRaw('UPPER(TRIM(status)) = ?', [strtoupper($status)]);
            }
        }
    }
}
