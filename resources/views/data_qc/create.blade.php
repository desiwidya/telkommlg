@extends('layouts.app')

@section('title', 'Tambah Data QC')

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 1.5rem; color: #111827;">Tambah Data QC Baru</h2>

        <form action="{{ route('data_qc.store') }}" method="POST">
            @csrf

            <div class="grid">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}">
                </div>

                <div class="form-group">
                    <label for="waspang">Waspang</label>
                    <select id="waspang" name="waspang">
                        <option value="" {{ old('waspang') ? '' : 'selected' }}>Pilih Nama Waspang</option>
                        <option value="Misa" {{ old('waspang') == 'Misa' ? 'selected' : '' }}>Misa</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nama_aswas">Nama Aswas</label>
                    <select id="nama_aswas" name="nama_aswas">
                        <option value="">Pilih Nama Aswas</option>
                        <option value="Lutfi" {{ old('nama_aswas') == 'Lutfi' ? 'selected' : '' }}>Lutfi</option>
                        <option value="Awan" {{ old('nama_aswas') == 'Awan' ? 'selected' : '' }}>Awan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sto">STO</label>
                    <input type="text" id="sto" name="sto" value="{{ old('sto') }}">
                </div>

                <div class="form-group">
                    <label for="sc">SC</label>
                    <input type="text" id="sc" name="sc" value="{{ old('sc') }}">
                </div>

                <div class="form-group">
                    <label for="inet">INET</label>
                    <input type="text" id="inet" name="inet" value="{{ old('inet') }}" inputmode="numeric" pattern="[0-9]*" title="Hanya angka">
                    <small style="color:#64748b;">Hanya boleh angka.</small>
                </div>

                <div class="form-group">
                    <label for="telpn">Telepon</label>
                    <input type="text" id="telpn" name="telpn" value="{{ old('telpn') }}" inputmode="numeric" pattern="08[0-9]*" title="Harus angka dan dimulai 08">
                    <small style="color:#64748b;">Hanya angka, wajib dimulai dengan 08.</small>
                </div>

                <div class="form-group">
                    <label for="nama_plgn">Nama Pelanggan</label>
                    <input type="text" id="nama_plgn" name="nama_plgn" value="{{ old('nama_plgn') }}">
                </div>

                <div class="form-group">
                    <label for="alamat_plgn">Alamat Pelanggan</label>
                    <textarea id="alamat_plgn" name="alamat_plgn">{{ old('alamat_plgn') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="odp_wo">ODP WO</label>
                    <input type="text" id="odp_wo" name="odp_wo" value="{{ old('odp_wo') }}">
                </div>

                <div class="form-group">
                    <label for="odp_real">ODP Real</label>
                    <input type="text" id="odp_real" name="odp_real" value="{{ old('odp_real') }}">
                </div>

                <div class="form-group">
                    <label for="port_odp">Port ODP</label>
                    <input type="text" id="port_odp" name="port_odp" value="{{ old('port_odp') }}" inputmode="numeric" pattern="[0-9]*" title="Hanya angka">
                    <small style="color:#64748b;">Hanya boleh angka.</small>
                </div>

                <div class="form-group">
                    <label for="dc">DC</label>
                    <input type="text" id="dc" name="dc" value="{{ old('dc') }}" inputmode="numeric" pattern="[0-9]*" title="Hanya angka">
                    <small style="color:#64748b;">Hanya boleh angka.</small>
                </div>

                <div class="form-group">
                    <label for="redaman">Redaman</label>
                    <input type="text" id="redaman" name="redaman" value="{{ old('redaman') }}">
                </div>

                <div class="form-group">
                    <label for="or_code">OR Code</label>
                    <input type="text" id="or_code" name="or_code" value="{{ old('or_code') }}">
                </div>

                <div class="form-group">
                    <label for="tag_plgn">Tag Pelanggan</label>
                    <input type="text" id="tag_plgn" name="tag_plgn" value="{{ old('tag_plgn') }}" inputmode="numeric" pattern="[0-9]*" title="Hanya angka">
                    <small style="color:#64748b;">Hanya boleh angka.</small>
                </div>

                <div class="form-group">
                    <label for="crew">Crew</label>
                    <input type="text" id="crew" name="crew" value="{{ old('crew') }}">
                </div>

                <div class="form-group">
                    <label for="mitra_teknisi">Mitra Teknisi</label>
                    <input type="text" id="mitra_teknisi" name="mitra_teknisi" value="{{ old('mitra_teknisi') }}">
                    <small style="color:#64748b;">Tidak boleh mengandung angka.</small>
                </div>

                <div class="form-group">
                    <label for="nama_teknisi">Nama Teknisi</label>
                    <input type="text" id="nama_teknisi" name="nama_teknisi" value="{{ old('nama_teknisi') }}">
                    <small style="color:#64748b;">Tidak boleh mengandung angka.</small>
                </div>

                <div class="form-group">
                    <label for="thn_kabel">Tahun Kabel</label>
                    <input type="text" id="thn_kabel" name="thn_kabel" value="{{ old('thn_kabel') }}" inputmode="numeric" pattern="[0-9]*" title="Hanya angka">
                    <small style="color:#64748b;">Hanya boleh angka.</small>
                </div>

                <div class="form-group">
                    <label for="panjang">Panjang</label>
                    <input type="text" id="panjang" name="panjang" value="{{ old('panjang') }}" inputmode="numeric" pattern="[0-9]*" title="Hanya angka">
                    <small style="color:#64748b;">Hanya boleh angka.</small>
                </div>

                <div class="form-group">
                    <label for="qr_code">QR Code</label>
                    <input type="text" id="qr_code" name="qr_code" value="{{ old('qr_code') }}">
                </div>

                <div class="form-group">
                    <label for="odp_cek">ODP Cek</label>
                    <input type="text" id="odp_cek" name="odp_cek" value="{{ old('odp_cek') }}">
                </div>

                <div class="form-group">
                    <label for="claim_odp">Claim ODP</label>
                    <input type="text" id="claim_odp" name="claim_odp" value="{{ old('claim_odp') }}">
                </div>

                <div class="form-group">
                    <label for="lamp_hook">Lamp Hook</label>
                    <input type="text" id="lamp_hook" name="lamp_hook" value="{{ old('lamp_hook') }}">
                </div>

                <div class="form-group">
                    <label for="claim_rm">Claim RM</label>
                    <input type="text" id="claim_rm" name="claim_rm" value="{{ old('claim_rm') }}">
                </div>

                <div class="form-group">
                    <label for="bentangan_rapi">Bentangan Rapi</label>
                    <input type="text" id="bentangan_rapi" name="bentangan_rapi" value="{{ old('bentangan_rapi') }}">
                </div>

                <div class="form-group">
                    <label for="ikr_rapi">IKR Rapi</label>
                    <input type="text" id="ikr_rapi" name="ikr_rapi" value="{{ old('ikr_rapi') }}">
                </div>

                <div class="form-group">
                    <label for="patchcore">Patchcore</label>
                    <input type="text" id="patchcore" name="patchcore" value="{{ old('patchcore') }}">
                </div>

                <div class="form-group">
                    <label for="roset">Roset</label>
                    <input type="text" id="roset" name="roset" value="{{ old('roset') }}">
                </div>

                <div class="form-group">
                    <label for="otp">OTP</label>
                    <input type="text" id="otp" name="otp" value="{{ old('otp') }}">
                </div>

                <div class="form-group">
                    <label for="door_kabel">Door Kabel</label>
                    <input type="text" id="door_kabel" name="door_kabel" value="{{ old('door_kabel') }}">
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="kesimpulan">Kesimpulan</label>
                    <textarea id="kesimpulan" name="kesimpulan">{{ old('kesimpulan') }}</textarea>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="/data-qc" class="btn btn-primary">Kembali</a>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fields = Array.from(document.querySelectorAll(
                'form[action="{{ route("data_qc.store") }}"] input:not([type="hidden"]):not([type="file"]):not([disabled]), form[action="{{ route("data_qc.store") }}"] select:not([disabled]), form[action="{{ route("data_qc.store") }}"] textarea:not([disabled])'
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
        });
    </script>
@endsection
