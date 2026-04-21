@extends('layouts.app')

@section('title', 'Data QC')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <h2 style="color: #111827;">Data QC</h2>
            <a href="{{ route('data_qc.export', request()->query()) }}" class="btn btn-success">
                Download Excel
            </a>
        </div>

        {{-- Form untuk menambah data QC --}}
        @if(!Auth::user()->isWaspang())
        <div style="margin-bottom: 2rem; padding: 1.5rem; background: #f9fafb; border-radius: 8px; border: 1px solid #e5e7eb;">
            <h3 style="margin-bottom: 1rem; color: #111827;">Tambah Data QC Baru</h3>

            <form action="{{ route('data_qc.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div style="display: grid; gap: 1.5rem;">
                    <div style="background: #fff; padding: 1rem; border-radius: 8px; border: 1px solid #e5e7eb;">
                        <h4 style="margin-bottom: 1rem; color: #111827;">Keterangan</h4>
                        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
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
                        </div>
                    </div>

                    <div style="background: #fff; padding: 1rem; border-radius: 8px; border: 1px solid #e5e7eb;">
                        <h4 style="margin-bottom: 1rem; color: #111827;">Data Order</h4>
                        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                            <div class="form-group">
                                <label for="sto">STO</label>
                                <select id="sto" name="sto">
                                    <option value="">Pilih STO</option>
                                    <option value="Blimbing" {{ old('sto') == 'Blimbing' ? 'selected' : '' }}>Blimbing</option>
                                    <option value="Kepanjen" {{ old('sto') == 'Kepanjen' ? 'selected' : '' }}>Kepanjen</option>
                                    <option value="Sawo Jajar" {{ old('sto') == 'Sawo Jajar' ? 'selected' : '' }}>Sawo Jajar</option>
                                    <option value="Malang Kota" {{ old('sto') == 'Malang Kota' ? 'selected' : '' }}>Malang Kota</option>
                                    <option value="Dinoyo" {{ old('sto') == 'Dinoyo' ? 'selected' : '' }}>Dinoyo</option>
                                    <option value="Batu" {{ old('sto') == 'Batu' ? 'selected' : '' }}>Batu</option>
                                </select>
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
                            <div class="form-group" style="grid-column: 1 / -1;">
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
                                <label for="tag_plgn">Tag Pelanggan</label>
                                <input type="text" id="tag_plgn" name="tag_plgn" value="{{ old('tag_plgn') }}" inputmode="numeric" pattern="[0-9]*" title="Hanya angka">
                                <small style="color:#64748b;">Hanya boleh angka.</small>
                            </div>
                            <div class="form-group">
                                <label for="crew">Crew</label>
                                <input type="text" id="crew" name="crew" value="{{ old('crew') }}">
                            </div>
                        </div>
                    </div>

                    <div style="background: #fff; padding: 1rem; border-radius: 8px; border: 1px solid #e5e7eb;">
                        <h4 style="margin-bottom: 1rem; color: #111827;">Fakta Lapangan</h4>
                        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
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
                                <label for="panjang">Panjang Kabel</label>
                                <input type="text" id="panjang" name="panjang" value="{{ old('panjang') }}" inputmode="numeric" pattern="[0-9]*" title="Hanya angka">
                                <small style="color:#64748b;">Hanya boleh angka.</small>
                            </div>
                            <div class="form-group">
                                <label for="thn_kabel">Tahun Kabel</label>
                                <input type="text" id="thn_kabel" name="thn_kabel" value="{{ old('thn_kabel') }}" inputmode="numeric" pattern="[0-9]*" title="Hanya angka">
                                <small style="color:#64748b;">Hanya boleh angka.</small>
                            </div>
                            <div class="form-group">
                                <label for="qr_code">QR Code</label>
                                <select id="qr_code" name="qr_code">
                                    <option value="">Pilih QR Code</option>
                                    <option value="Sesuai" {{ old('qr_code') == 'Sesuai' ? 'selected' : '' }}>Sesuai</option>
                                    <option value="Tidak Sesuai" {{ old('qr_code') == 'Tidak Sesuai' ? 'selected' : '' }}>Tidak Sesuai</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="odp_cek">ODP Cek</label>
                                <select id="odp_cek" name="odp_cek">
                                    <option value="">Pilih ODP Cek</option>
                                    <option value="Sesuai" {{ old('odp_cek') == 'Sesuai' ? 'selected' : '' }}>Sesuai</option>
                                    <option value="Tidak Sesuai" {{ old('odp_cek') == 'Tidak Sesuai' ? 'selected' : '' }}>Tidak Sesuai</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="claim_odp">SClamp ODP</label>
                                <select id="claim_odp" name="claim_odp">
                                    <option value="">Pilih SClamp ODP</option>
                                    <option value="Ada" {{ old('claim_odp') == 'Ada' ? 'selected' : '' }}>Ada</option>
                                    <option value="Tidak Ada" {{ old('claim_odp') == 'Tidak Ada' ? 'selected' : '' }}>Tidak Ada</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="lamp_hook">Clamp Hook</label>
                                <select id="lamp_hook" name="lamp_hook">
                                    <option value="">Pilih Clamp Hook</option>
                                    <option value="Ada" {{ old('lamp_hook') == 'Ada' ? 'selected' : '' }}>Ada</option>
                                    <option value="Tidak Ada" {{ old('lamp_hook') == 'Tidak Ada' ? 'selected' : '' }}>Tidak Ada</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="claim_rm">SClamp RMH</label>
                                <select id="claim_rm" name="claim_rm">
                                    <option value="">Pilih SClamp RMH</option>
                                    <option value="Ada" {{ old('claim_rm') == 'Ada' ? 'selected' : '' }}>Ada</option>
                                    <option value="Tidak Ada" {{ old('claim_rm') == 'Tidak Ada' ? 'selected' : '' }}>Tidak Ada</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="bentangan_rapi">Bentangan Rapi</label>
                                <select id="bentangan_rapi" name="bentangan_rapi">
                                    <option value="">Pilih Bentangan Rapi</option>
                                    <option value="OK" {{ old('bentangan_rapi') == 'OK' ? 'selected' : '' }}>OK</option>
                                    <option value="NOT" {{ old('bentangan_rapi') == 'NOT' ? 'selected' : '' }}>NOT</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="ikr_rapi">IKR Rapi</label>
                                <select id="ikr_rapi" name="ikr_rapi">
                                    <option value="">Pilih IKR Rapi</option>
                                    <option value="OK" {{ old('ikr_rapi') == 'OK' ? 'selected' : '' }}>OK</option>
                                    <option value="NOT" {{ old('ikr_rapi') == 'NOT' ? 'selected' : '' }}>NOT</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="patchcore">Pathcord</label>
                                <select id="patchcore" name="patchcore">
                                    <option value="">Pilih Pathcord</option>
                                    <option value="Ada" {{ old('patchcore') == 'Ada' ? 'selected' : '' }}>Ada</option>
                                    <option value="Tidak Ada" {{ old('patchcore') == 'Tidak Ada' ? 'selected' : '' }}>Tidak Ada</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="roset">Roset</label>
                                <select id="roset" name="roset">
                                    <option value="">Pilih Roset</option>
                                    <option value="Ada" {{ old('roset') == 'Ada' ? 'selected' : '' }}>Ada</option>
                                    <option value="Tidak Ada" {{ old('roset') == 'Tidak Ada' ? 'selected' : '' }}>Tidak Ada</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="otp">OTP</label>
                                <select id="otp" name="otp">
                                    <option value="">Pilih OTP</option>
                                    <option value="Tidak Ada" {{ old('otp') == 'Tidak Ada' ? 'selected' : '' }}>Tidak Ada</option>
                                    <option value="Ada" {{ old('otp') == 'Ada' ? 'selected' : '' }}>Ada</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="door_kabel">Indoor Kabel</label>
                                <select id="door_kabel" name="door_kabel">
                                    <option value="">Pilih Indoor Kabel</option>
                                    <option value="Tidak Ada" {{ old('door_kabel') == 'Tidak Ada' ? 'selected' : '' }}>Tidak Ada</option>
                                    <option value="Ada" {{ old('door_kabel') == 'Ada' ? 'selected' : '' }}>Ada</option>
                                </select>
                            </div>
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label for="kesimpulan">Kesimpulan</label>
                                <select id="kesimpulan" name="kesimpulan">
                                    <option value="">Pilih Kesimpulan</option>
                                    <option value="NOK" {{ old('kesimpulan') == 'NOK' ? 'selected' : '' }}>NOK</option>
                                    <option value="OK" {{ old('kesimpulan') == 'OK' ? 'selected' : '' }}>OK</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div style="background: #fff; padding: 1rem; border-radius: 8px; border: 1px solid #e5e7eb;">
                        <h4 style="margin-bottom: 1rem; color: #111827;">Upload Foto</h4>
                        <div id="photo-upload-area" style="display: grid; gap: 1rem;">
                            <div class="photo-upload-row" style="display:grid; grid-template-columns: 1.2fr 1fr 1fr auto; gap: 1rem; align-items:end;">
                                <div class="form-group">
                                    <label>Jenis Foto</label>
                                    <select name="photos[0][jenis_foto]" required>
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
                                    <label>Upload Foto</label>
                                    <input type="file" name="photos[0][foto]" accept="image/*">
                                    <img src="" alt="Preview Foto" style="display:none; margin-top:0.5rem; width:100%; max-height:140px; object-fit:cover; border-radius:6px; border:1px solid #e5e7eb;">
                                </div>
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <input type="text" name="photos[0][ket_foto]" placeholder="Keterangan foto">
                                </div>
                                <button type="button" id="add-photo-row" class="btn btn-secondary" style="padding: 0.75rem;">Tambah</button>
                            </div>
                        </div>
                        <p style="margin-top: 0.75rem; color: #6b7280; font-size: 0.9rem;">Anda dapat menambahkan lebih dari satu foto dengan klik tombol Tambah.</p>
                    </div>

                    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                        <button type="submit" class="btn btn-success">Simpan Data QC</button>
                    </div>
                </div>
            </form>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    let photoIndex = 1;
                    const uploadArea = document.getElementById('photo-upload-area');
                    const addPhotoButton = document.getElementById('add-photo-row');

                    const wireArrowNavigation = () => {
                        const storeFormSelector = 'form[action="{{ route("data_qc.store") }}"]';
                        const fields = Array.from(document.querySelectorAll(
                            `${storeFormSelector} input:not([type="hidden"]):not([type="file"]):not([disabled]), ${storeFormSelector} select:not([disabled]), ${storeFormSelector} textarea:not([disabled])`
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
                    };

                    wireArrowNavigation();

                    const wirePhotoPreview = () => {
                        const photoInputs = uploadArea.querySelectorAll('input[type="file"][name*="[foto]"]');
                        photoInputs.forEach((input) => {
                            if (input.dataset.previewWired === '1') return;
                            input.dataset.previewWired = '1';

                            input.addEventListener('change', function () {
                                const preview = this.parentElement.querySelector('img');
                                const file = this.files && this.files[0];
                                if (!preview) return;

                                if (!file) {
                                    preview.style.display = 'none';
                                    preview.src = '';
                                    return;
                                }

                                preview.src = URL.createObjectURL(file);
                                preview.style.display = 'block';
                            });
                        });
                    };

                    wirePhotoPreview();

                    addPhotoButton.addEventListener('click', function () {
                        const row = document.createElement('div');
                        row.className = 'photo-upload-row';
                        row.style.cssText = 'display:grid; grid-template-columns: 1.2fr 1fr 1fr auto; gap: 1rem; align-items:end;';
                        row.innerHTML = `
                            <div class="form-group">
                                <label>Jenis Foto</label>
                                <select name="photos[${photoIndex}][jenis_foto]" required>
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
                                <label>Upload Foto</label>
                                <input type="file" name="photos[${photoIndex}][foto]" accept="image/*">
                                <img src="" alt="Preview Foto" style="display:none; margin-top:0.5rem; width:100%; max-height:140px; object-fit:cover; border-radius:6px; border:1px solid #e5e7eb;">
                            </div>
                            <div class="form-group">
                                <label>Keterangan</label>
                                <input type="text" name="photos[${photoIndex}][ket_foto]" placeholder="Keterangan foto">
                            </div>
                            <button type="button" class="btn btn-danger remove-photo-row" style="padding: 0.75rem;">Hapus</button>
                        `;

                        uploadArea.appendChild(row);
                        photoIndex++;
                        wireArrowNavigation();
                        wirePhotoPreview();
                    });

                    uploadArea.addEventListener('click', function (event) {
                        if (event.target.classList.contains('remove-photo-row')) {
                            event.target.closest('.photo-upload-row').remove();
                        }
                    });

                });
            </script>
        </div>

        {{-- Filter dan Daftar Data QC --}}
        <div style="margin-bottom: 1.5rem;">
            <h3 style="margin-bottom: 1rem; color: #111827;">Daftar Data QC</h3>

            <form method="GET" action="{{ route('data_qc.index') }}" style="margin-bottom: 1.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label for="sto">Filter STO</label>
                    <input type="text" name="sto" id="sto" value="{{ request('sto') }}" placeholder="Masukkan STO" />
                </div>
                <div class="form-group">
                    <label for="bulan">Filter Bulan</label>
                    <input type="month" name="bulan" id="bulan" value="{{ request('bulan') }}" />
                </div>
                <div class="form-group">
                    <label for="tahun">Filter Tahun</label>
                    <input type="number" name="tahun" id="tahun" value="{{ request('tahun') }}" min="2000" max="2100" placeholder="2026" />
                </div>
                <div class="form-group">
                    <label for="status">Filter Status</label>
                    <select name="status" id="status">
                        <option value="">Semua Status</option>
                        <option value="ok" {{ request('status') == 'ok' ? 'selected' : '' }}>OK</option>
                        <option value="not" {{ request('status') == 'not' ? 'selected' : '' }}>NOT</option>
                        <option value="repair" {{ request('status') == 'repair' ? 'selected' : '' }}>REPAIR</option>
                        <option value="tindak" {{ request('status') == 'tindak' ? 'selected' : '' }}>TINDAK LANJUT</option>
                        <option value="belum_ada" {{ request('status') == 'belum_ada' ? 'selected' : '' }}>BELUM ADA</option>
                    </select>
                </div>
                <div class="form-group" style="align-self: end; margin-top: 0.5rem;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Terapkan Filter</button>
                </div>
            </form>
        </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Pelanggan</th>
                    <th>STO</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data_qc as $item)
                    <tr>
                        <td>{{ $item->tanggal }}</td>
                        <td>{{ $item->nama_plgn }}</td>
                        <td>{{ $item->sto }}</td>
                        <td>
                            @if(Auth::user()->isWaspang())
                                <select class="status-dropdown" data-id="{{ $item->id }}" style="
                                    padding: 0.25rem 0.5rem;
                                    border: 1px solid #d1d5db;
                                    border-radius: 4px;
                                    font-size: 0.75rem;
                                    background: white;
                                    min-width: 100px;
                                ">
                                    <option value="" {{ !$item->status || $item->status === '-' ? 'selected' : '' }}>BELUM ADA</option>
                                    <option value="ok" {{ strtolower($item->status) === 'ok' ? 'selected' : '' }}>OK</option>
                                    <option value="not" {{ strtolower($item->status) === 'not' ? 'selected' : '' }}>NOT</option>
                                    <option value="repair" {{ strtolower($item->status) === 'repair' ? 'selected' : '' }}>REPAIR</option>
                                    <option value="tindak_lanjut" {{ in_array(strtolower($item->status), ['tindak', 'tindak_lanjut']) ? 'selected' : '' }}>TINDAK LANJUT</option>
                                </select>
                            @else
                                <span style="
                                    padding: 0.25rem 0.75rem;
                                    border-radius: 4px;
                                    font-size: 0.75rem;
                                    font-weight: 500;
                                    @if(strtolower($item->status) === 'ok')
                                        background: #d1fae5; color: #065f46;
                                    @elseif(strtolower($item->status) === 'not')
                                        background: #fecaca; color: #dc2626;
                                    @elseif(strtolower($item->status) === 'repair')
                                        background: #fed7aa; color: #92400e;
                                    @elseif(in_array(strtolower($item->status), ['tindak', 'tindak_lanjut']))
                                        background: #c7d2fe; color: #312e81;
                                    @else
                                        background: #f3f4f6; color: #6b7280; border: 1px solid #d1d5db;
                                    @endif
                                ">
                                    @if(!$item->status || $item->status === '-')
                                        BELUM ADA
                                    @else
                                        {{ strtoupper($item->status) }}
                                    @endif
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('data_qc.show', $item->id) }}" class="btn btn-success" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Lihat</a>
                            @if(!Auth::user()->isWaspang())
                                <a href="{{ route('data_qc.edit', $item->id) }}" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Edit</a>
                                <form action="{{ route('data_qc.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #6b7280;">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 2rem;">
            {{ $data_qc->links() }}
        </div>
    </div>

    @if(Auth::user()->isWaspang())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusDropdowns = document.querySelectorAll('.status-dropdown');

            statusDropdowns.forEach(dropdown => {
                dropdown.addEventListener('change', function() {
                    const id = this.getAttribute('data-id');
                    const status = this.value;

                    // Disable dropdown during update
                    this.disabled = true;

                    fetch(`/data-qc/${id}/status`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ status: status || '-' })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            showMessage('Status berhasil diperbarui', 'success');
                        } else {
                            // Show error message
                            showMessage('Gagal memperbarui status', 'error');
                            // Revert selection
                            this.value = this.getAttribute('data-original-value');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showMessage('Terjadi kesalahan', 'error');
                        // Revert selection
                        this.value = this.getAttribute('data-original-value');
                    })
                    .finally(() => {
                        this.disabled = false;
                    });
                });

                // Store original value
                dropdown.setAttribute('data-original-value', dropdown.value);
            });
        });

        function showMessage(message, type) {
            // Remove existing messages
            const existingMessages = document.querySelectorAll('.status-message');
            existingMessages.forEach(msg => msg.remove());

            // Create new message
            const messageDiv = document.createElement('div');
            messageDiv.className = `status-message ${type}`;
            messageDiv.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 1rem;
                border-radius: 8px;
                color: white;
                font-weight: 500;
                z-index: 1000;
                ${type === 'success' ? 'background: #10b981;' : 'background: #ef4444;'}
            `;
            messageDiv.textContent = message;

            document.body.appendChild(messageDiv);

            // Remove message after 3 seconds
            setTimeout(() => {
                messageDiv.remove();
            }, 3000);
        }
    </script>
    @endif

@endsection
