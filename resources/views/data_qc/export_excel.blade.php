<html>
<head>
    <meta charset="UTF-8">
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background: #f3f4f6;
            font-weight: bold;
        }
        .group-keterangan { background: #dbeafe; text-align: center; }
        .group-order { background: #dcfce7; text-align: center; }
        .group-fakta { background: #fef3c7; text-align: center; }
        .sub-keterangan { background: #eff6ff; }
        .sub-order { background: #f0fdf4; }
        .sub-fakta { background: #fffbeb; }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th class="group-keterangan" colspan="6">KETERANGAN</th>
                <th class="group-order" colspan="14">DATA ORDER</th>
                <th class="group-fakta" colspan="17">FAKTA LAPANGAN</th>
            </tr>
            <tr>
                <th class="sub-keterangan">No</th>
                <th class="sub-keterangan">Tanggal</th>
                <th class="sub-keterangan">Bulan</th>
                <th class="sub-keterangan">Tahun</th>
                <th class="sub-keterangan">Waspang</th>
                <th class="sub-keterangan">Nama Aswas</th>
                <th class="sub-order">Nama Pelanggan</th>
                <th class="sub-order">Alamat</th>
                <th class="sub-order">STO</th>
                <th class="sub-order">SC</th>
                <th class="sub-order">INET</th>
                <th class="sub-order">Telepon</th>
                <th class="sub-order">ODP WO</th>
                <th class="sub-order">ODP Real</th>
                <th class="sub-order">Port ODP</th>
                <th class="sub-order">DC</th>
                <th class="sub-order">Redaman</th>
                <th class="sub-order">OR Code</th>
                <th class="sub-order">Tag Pelanggan</th>
                <th class="sub-order">Crew</th>
                <th class="sub-fakta">Mitra Teknisi</th>
                <th class="sub-fakta">Nama Teknisi</th>
                <th class="sub-fakta">Tahun Kabel</th>
                <th class="sub-fakta">Panjang</th>
                <th class="sub-fakta">QR Code</th>
                <th class="sub-fakta">ODP Cek</th>
                <th class="sub-fakta">Claim ODP</th>
                <th class="sub-fakta">Lamp Hook</th>
                <th class="sub-fakta">Claim RM</th>
                <th class="sub-fakta">Bentangan Rapi</th>
                <th class="sub-fakta">IKR Rapi</th>
                <th class="sub-fakta">Patchcore</th>
                <th class="sub-fakta">Roset</th>
                <th class="sub-fakta">OTP</th>
                <th class="sub-fakta">Door Kabel</th>
                <th class="sub-fakta">Kesimpulan</th>
                <th class="sub-fakta">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal ?? '-' }}</td>
                    <td>{{ !empty($item->tanggal) ? \Illuminate\Support\Carbon::parse($item->tanggal)->translatedFormat('F') : '-' }}</td>
                    <td>{{ !empty($item->tanggal) ? \Illuminate\Support\Carbon::parse($item->tanggal)->format('Y') : '-' }}</td>
                    <td>{{ $item->waspang ?? '-' }}</td>
                    <td>{{ $item->nama_aswas ?? '-' }}</td>
                    <td>{{ $item->nama_plgn ?? '-' }}</td>
                    <td>{{ $item->alamat_plgn ?? '-' }}</td>
                    <td>{{ $item->sto ?? '-' }}</td>
                    <td>{{ $item->sc ?? '-' }}</td>
                    <td>{{ $item->inet ?? '-' }}</td>
                    <td>{{ $item->telpn ?? '-' }}</td>
                    <td>{{ $item->odp_wo ?? '-' }}</td>
                    <td>{{ $item->odp_real ?? '-' }}</td>
                    <td>{{ $item->port_odp ?? '-' }}</td>
                    <td>{{ $item->dc ?? '-' }}</td>
                    <td>{{ $item->redaman ?? '-' }}</td>
                    <td>{{ $item->or_code ?? '-' }}</td>
                    <td>{{ $item->tag_plgn ?? '-' }}</td>
                    <td>{{ $item->crew ?? '-' }}</td>
                    <td>{{ $item->mitra_teknisi ?? '-' }}</td>
                    <td>{{ $item->nama_teknisi ?? '-' }}</td>
                    <td>{{ $item->thn_kabel ?? '-' }}</td>
                    <td>{{ $item->panjang ?? '-' }}</td>
                    <td>{{ $item->qr_code ?? '-' }}</td>
                    <td>{{ $item->odp_cek ?? '-' }}</td>
                    <td>{{ $item->claim_odp ?? '-' }}</td>
                    <td>{{ $item->lamp_hook ?? '-' }}</td>
                    <td>{{ $item->claim_rm ?? '-' }}</td>
                    <td>{{ $item->bentangan_rapi ?? '-' }}</td>
                    <td>{{ $item->ikr_rapi ?? '-' }}</td>
                    <td>{{ $item->patchcore ?? '-' }}</td>
                    <td>{{ $item->roset ?? '-' }}</td>
                    <td>{{ $item->otp ?? '-' }}</td>
                    <td>{{ $item->door_kabel ?? '-' }}</td>
                    <td>{{ $item->kesimpulan ?? '-' }}</td>
                    <td>
                        @php
                            $status = trim((string) ($item->status ?? ''));
                        @endphp
                        {{ $status === '' || $status === '-' ? 'BELUM ADA' : strtoupper($status) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="37">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
