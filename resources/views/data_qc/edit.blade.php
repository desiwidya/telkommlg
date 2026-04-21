@extends('layouts.app')

@section('title', 'Edit Data QC')

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 1.5rem; color: #111827;">Edit Data QC</h2>

        <form action="{{ route('data_qc.update', $data_qc->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $data_qc->tanggal) }}">
                </div>

                <div class="form-group">
                    <label for="waspang">Waspang</label>
                    <select id="waspang" name="waspang">
                        <option value="" {{ old('waspang', $data_qc->waspang) ? '' : 'selected' }}>Pilih Nama Waspang</option>
                        <option value="Misa" {{ old('waspang', $data_qc->waspang) == 'Misa' ? 'selected' : '' }}>Misa</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nama_aswas">Nama Aswas</label>
                    <select id="nama_aswas" name="nama_aswas">
                        <option value="">Pilih Nama Aswas</option>
                        <option value="Lutfi" {{ old('nama_aswas', $data_qc->nama_aswas) == 'Lutfi' ? 'selected' : '' }}>Lutfi</option>
                        <option value="Awan" {{ old('nama_aswas', $data_qc->nama_aswas) == 'Awan' ? 'selected' : '' }}>Awan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sto">STO</label>
                    <input type="text" id="sto" name="sto" value="{{ old('sto', $data_qc->sto) }}">
                </div>

                <div class="form-group">
                    <label for="sc">SC</label>
                    <input type="text" id="sc" name="sc" value="{{ old('sc', $data_qc->sc) }}">
                </div>

                <div class="form-group">
                    <label for="inet">INET</label>
                    <input type="text" id="inet" name="inet" value="{{ old('inet', $data_qc->inet) }}">
                </div>

                <div class="form-group">
                    <label for="telpn">Telepon</label>
                    <input type="text" id="telpn" name="telpn" value="{{ old('telpn', $data_qc->telpn) }}">
                </div>

                <div class="form-group">
                    <label for="nama_plgn">Nama Pelanggan</label>
                    <input type="text" id="nama_plgn" name="nama_plgn" value="{{ old('nama_plgn', $data_qc->nama_plgn) }}">
                </div>

                <div class="form-group">
                    <label for="alamat_plgn">Alamat Pelanggan</label>
                    <textarea id="alamat_plgn" name="alamat_plgn">{{ old('alamat_plgn', $data_qc->alamat_plgn) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="odp_wo">ODP WO</label>
                    <input type="text" id="odp_wo" name="odp_wo" value="{{ old('odp_wo', $data_qc->odp_wo) }}">
                </div>

                <div class="form-group">
                    <label for="odp_real">ODP Real</label>
                    <input type="text" id="odp_real" name="odp_real" value="{{ old('odp_real', $data_qc->odp_real) }}">
                </div>

                <div class="form-group">
                    <label for="port_odp">Port ODP</label>
                    <input type="text" id="port_odp" name="port_odp" value="{{ old('port_odp', $data_qc->port_odp) }}">
                </div>

                <div class="form-group">
                    <label for="dc">DC</label>
                    <input type="text" id="dc" name="dc" value="{{ old('dc', $data_qc->dc) }}">
                </div>

                <div class="form-group">
                    <label for="redaman">Redaman</label>
                    <input type="text" id="redaman" name="redaman" value="{{ old('redaman', $data_qc->redaman) }}">
                </div>

                <div class="form-group">
                    <label for="or_code">OR Code</label>
                    <input type="text" id="or_code" name="or_code" value="{{ old('or_code', $data_qc->or_code) }}">
                </div>

                <div class="form-group">
                    <label for="tag_plgn">Tag Pelanggan</label>
                    <input type="text" id="tag_plgn" name="tag_plgn" value="{{ old('tag_plgn', $data_qc->tag_plgn) }}">
                </div>

                <div class="form-group">
                    <label for="crew">Crew</label>
                    <input type="text" id="crew" name="crew" value="{{ old('crew', $data_qc->crew) }}">
                </div>

                <div class="form-group">
                    <label for="mitra_teknisi">Mitra Teknisi</label>
                    <input type="text" id="mitra_teknisi" name="mitra_teknisi" value="{{ old('mitra_teknisi', $data_qc->mitra_teknisi) }}">
                </div>

                <div class="form-group">
                    <label for="nama_teknisi">Nama Teknisi</label>
                    <input type="text" id="nama_teknisi" name="nama_teknisi" value="{{ old('nama_teknisi', $data_qc->nama_teknisi) }}">
                </div>

                <div class="form-group">
                    <label for="thn_kabel">Tahun Kabel</label>
                    <input type="text" id="thn_kabel" name="thn_kabel" value="{{ old('thn_kabel', $data_qc->thn_kabel) }}">
                </div>

                <div class="form-group">
                    <label for="panjang">Panjang</label>
                    <input type="text" id="panjang" name="panjang" value="{{ old('panjang', $data_qc->panjang) }}">
                </div>

                <div class="form-group">
                    <label for="qr_code">QR Code</label>
                    <input type="text" id="qr_code" name="qr_code" value="{{ old('qr_code', $data_qc->qr_code) }}">
                </div>

                <div class="form-group">
                    <label for="odp_cek">ODP Cek</label>
                    <input type="text" id="odp_cek" name="odp_cek" value="{{ old('odp_cek', $data_qc->odp_cek) }}">
                </div>

                <div class="form-group">
                    <label for="claim_odp">Claim ODP</label>
                    <input type="text" id="claim_odp" name="claim_odp" value="{{ old('claim_odp', $data_qc->claim_odp) }}">
                </div>

                <div class="form-group">
                    <label for="lamp_hook">Lamp Hook</label>
                    <input type="text" id="lamp_hook" name="lamp_hook" value="{{ old('lamp_hook', $data_qc->lamp_hook) }}">
                </div>

                <div class="form-group">
                    <label for="claim_rm">Claim RM</label>
                    <input type="text" id="claim_rm" name="claim_rm" value="{{ old('claim_rm', $data_qc->claim_rm) }}">
                </div>

                <div class="form-group">
                    <label for="bentangan_rapi">Bentangan Rapi</label>
                    <input type="text" id="bentangan_rapi" name="bentangan_rapi" value="{{ old('bentangan_rapi', $data_qc->bentangan_rapi) }}">
                </div>

                <div class="form-group">
                    <label for="ikr_rapi">IKR Rapi</label>
                    <input type="text" id="ikr_rapi" name="ikr_rapi" value="{{ old('ikr_rapi', $data_qc->ikr_rapi) }}">
                </div>

                <div class="form-group">
                    <label for="patchcore">Patchcore</label>
                    <input type="text" id="patchcore" name="patchcore" value="{{ old('patchcore', $data_qc->patchcore) }}">
                </div>

                <div class="form-group">
                    <label for="roset">Roset</label>
                    <input type="text" id="roset" name="roset" value="{{ old('roset', $data_qc->roset) }}">
                </div>

                <div class="form-group">
                    <label for="otp">OTP</label>
                    <input type="text" id="otp" name="otp" value="{{ old('otp', $data_qc->otp) }}">
                </div>

                <div class="form-group">
                    <label for="door_kabel">Door Kabel</label>
                    <input type="text" id="door_kabel" name="door_kabel" value="{{ old('door_kabel', $data_qc->door_kabel) }}">
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="kesimpulan">Kesimpulan</label>
                    <textarea id="kesimpulan" name="kesimpulan">{{ old('kesimpulan', $data_qc->kesimpulan) }}</textarea>
                </div>

                @if(auth()->check() && strtolower(trim(auth()->user()->name)) === strtolower(trim($data_qc->waspang)))
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">Pilih Status</option>
                            <option value="ok" {{ old('status', $data_qc->status) == 'ok' ? 'selected' : '' }}>OK</option>
                            <option value="not" {{ old('status', $data_qc->status) == 'not' ? 'selected' : '' }}>NOT</option>
                            <option value="repair" {{ old('status', $data_qc->status) == 'repair' ? 'selected' : '' }}>REPAIR</option>
                            <option value="tindak_lanjut" {{ in_array(old('status', $data_qc->status), ['tindak', 'tindak_lanjut']) ? 'selected' : '' }}>TINDAK LANJUT</option>
                        </select>
                    </div>
                @else
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Status Saat Ini</label>
                        <div style="padding: 0.75rem; background: #f3f4f6; border: 1px solid #d1d5db; border-radius: 4px;">
                            @if(!$data_qc->status || $data_qc->status === '-')
                                BELUM ADA
                            @else
                                {{ strtoupper($data_qc->status) }}
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="{{ route('data_qc.index') }}" class="btn btn-primary">Kembali</a>
            </div>
        </form>

        <div class="card" style="margin-top: 2rem;">
            <h3 style="margin-bottom: 1rem; color: #111827;">Foto QC</h3>

            @if($data_qc->fotos->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                    @foreach($data_qc->fotos as $foto)
                        <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem;">
                            <img src="{{ route('data_qc.foto.view', ['filename' => $foto->nama_file]) }}" alt="{{ $foto->jenis_foto }}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 4px; margin-bottom: 0.5rem;">
                            <p style="font-size: 0.875rem; color: #374151;"><strong>{{ $foto->jenis_foto }}</strong></p>
                            <p style="font-size: 0.75rem; color: #6b7280;">{{ $foto->ket_foto }}</p>
                            <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem; align-items: center;">
                                <a href="{{ route('data_qc.foto.download', ['filename' => $foto->nama_file]) }}" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Download</a>
                                <form action="/data-qc/{{ $data_qc->id }}/foto/{{ $foto->id }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus foto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: #6b7280; margin-bottom: 1.5rem;">Belum ada foto</p>
            @endif

            <form action="/data-qc/{{ $data_qc->id }}/upload-foto" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="foto">Pilih Foto</label>
                    <input type="file" id="foto" name="foto" accept="image/*" required>
                    <img id="foto-preview-edit" src="" alt="Preview Foto" style="display:none; margin-top:0.5rem; width:100%; max-width:320px; max-height:220px; object-fit:cover; border-radius:6px; border:1px solid #e5e7eb;">
                </div>

                <div class="form-group">
                    <label for="jenis_foto">Jenis Foto</label>
                    <select id="jenis_foto" name="jenis_foto" required>
                        <option value="">Pilih jenis foto</option>
                        <option value="barcode">Barcode</option>
                        <option value="aclamp">Aclamp di ODP sampai pelanggan</option>
                        <option value="tiang">Tiang pertama dari ODP</option>
                        <option value="otp">OTP</option>
                        <option value="bentangan_dc">Bentangan DC dari ODP ke pelanggan</option>
                        <option value="jarak_tarikan">Jarak tarikan DC dari ODP sampai pelanggan</option>
                        <option value="depan_rumah">Foto depan rumah pelanggan</option>
                        <option value="eviden_odp">Foto eviden di ODP</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="ket_foto">Keterangan Foto</label>
                    <textarea id="ket_foto" name="ket_foto"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Upload Foto</button>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fields = Array.from(document.querySelectorAll(
                'form[action="{{ route("data_qc.update", $data_qc->id) }}"] input:not([type="hidden"]):not([type="file"]):not([disabled]), form[action="{{ route("data_qc.update", $data_qc->id) }}"] select:not([disabled]), form[action="{{ route("data_qc.update", $data_qc->id) }}"] textarea:not([disabled])'
            )).filter((el) => el.offsetParent !== null);

            fields.forEach((field, index) => {
                field.addEventListener('keydown', function (event) {
                    const key = event.key;
                    if (!['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'Enter'].includes(key)) {
                        return;
                    }

                    if (this.tagName === 'SELECT' && ['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].includes(key)) {
                        return;
                    }

                    if (this.tagName === 'TEXTAREA' && key === 'Enter') {
                        return;
                    }

                    event.preventDefault();

                    let targetIndex = index;
                    if (key === 'ArrowUp' || key === 'ArrowLeft') {
                        targetIndex = Math.max(0, index - 1);
                    } else if (key === 'ArrowDown' || key === 'ArrowRight' || key === 'Enter') {
                        targetIndex = Math.min(fields.length - 1, index + 1);
                    }

                    fields[targetIndex].focus();
                });
            });

            const fotoInput = document.getElementById('foto');
            const fotoPreview = document.getElementById('foto-preview-edit');
            if (fotoInput && fotoPreview) {
                fotoInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) {
                        fotoPreview.style.display = 'none';
                        fotoPreview.src = '';
                        return;
                    }

                    fotoPreview.src = URL.createObjectURL(file);
                    fotoPreview.style.display = 'block';
                });
            }
        });
    </script>
@endsection
