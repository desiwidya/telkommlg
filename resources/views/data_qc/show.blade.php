@extends('layouts.app')

@section('title', 'Detail Data QC')

@section('content')
    <style>
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(92px, 1fr));
            gap: 0.55rem;
        }

        .photo-card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #dbeafe;
            border-radius: 10px;
            padding: 0.35rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .photo-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(30, 64, 175, 0.18);
            border-color: #93c5fd;
        }

        .photo-thumb {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 8px;
            cursor: zoom-in;
            display: block;
        }

        .photo-meta {
            margin-top: 0.35rem;
            font-size: 0.64rem;
            line-height: 1.2;
            color: #0f172a;
        }

        .photo-type {
            font-weight: 700;
            color: #1e3a8a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .photo-note {
            color: #475569;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .photo-download {
            margin-top: 0.35rem;
            text-align: center;
        }

        .photo-download .btn {
            padding: 0.16rem 0.38rem;
            font-size: 0.62rem;
            border-radius: 6px;
            background: #2563eb;
            border-color: #2563eb;
        }

        @media (max-width: 640px) {
            .photo-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 0.45rem;
            }
        }
    </style>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="color: #111827;">Detail Data QC</h2>
            <div>
                <a href="{{ route('data_qc.index') }}" class="btn btn-primary">Kembali</a>
                <a href="{{ route('data_qc.edit', $data_qc->id) }}" class="btn btn-success">Edit</a>
            </div>
        </div>

        {{-- Tabel Data yang Dimasukkan --}}
        <div style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem; color: #111827;">Data yang Dimasukkan</h3>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb;">
                <tbody>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600; width: 200px;">No</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->no ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Tahun</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->thn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Bulan</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->bln ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Tanggal</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->tanggal ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Waspang</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->waspang ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Nama Aswas</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->nama_aswas ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">STO</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->sto ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">SC</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->sc ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">INET</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->inet ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Telepon</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->telpn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Nama Pelanggan</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->nama_plgn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Alamat Pelanggan</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->alamat_plgn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">ODP WO</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->odp_wo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">ODP Real</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->odp_real ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Port ODP</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->port_odp ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">DC</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->dc ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Redaman</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->redaman ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Tag Pelanggan</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->tag_plgn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Crew</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->crew ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Tabel Hasil Isi Data --}}
        <div style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem; color: #111827;">Hasil Isi Data</h3>
            <table style="width: 100%; border-collapse: collapse; border: 1px solid #e5e7eb;">
                <tbody>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600; width: 200px;">Mitra Teknisi</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->mitra_teknisi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Nama Teknisi</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->nama_teknisi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Panjang Kabel</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->panjang ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Tahun Kabel</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->thn_kabel ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">QR Code</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->qr_code ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">ODP Cek</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->odp_cek ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">SClamp ODP</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->claim_odp ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Clamp Hook</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->lamp_hook ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">SClamp RMH</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->claim_rm ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Bentangan Rapi</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->bentangan_rapi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">IKR Rapi</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->ikr_rapi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Pathcord</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->patchcore ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Roset</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->roset ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">OTP</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->otp ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Indoor Kabel</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->door_kabel ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Kesimpulan</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">{{ $data_qc->kesimpulan ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: 600;">Status</td>
                        <td style="padding: 0.75rem; border: 1px solid #e5e7eb;">
                            @if(Auth::user()->isWaspang())
                                <select class="status-dropdown" data-id="{{ $data_qc->id }}" style="
                                    padding: 0.25rem 0.5rem;
                                    border: 1px solid #d1d5db;
                                    border-radius: 4px;
                                    font-size: 0.75rem;
                                    background: white;
                                    min-width: 100px;
                                ">
                                    <option value="" {{ !$data_qc->status || $data_qc->status === '-' ? 'selected' : '' }}>BELUM ADA</option>
                                    <option value="ok" {{ strtolower($data_qc->status) === 'ok' ? 'selected' : '' }}>OK</option>
                                    <option value="not" {{ strtolower($data_qc->status) === 'not' ? 'selected' : '' }}>NOT</option>
                                    <option value="repair" {{ strtolower($data_qc->status) === 'repair' ? 'selected' : '' }}>REPAIR</option>
                                    <option value="tindak_lanjut" {{ in_array(strtolower($data_qc->status), ['tindak', 'tindak_lanjut']) ? 'selected' : '' }}>TINDAK LANJUT</option>
                                </select>
                            @else
                                <span style="
                                    padding: 0.25rem 0.75rem;
                                    border-radius: 4px;
                                    font-size: 0.75rem;
                                    font-weight: 500;
                                    @if(strtolower($data_qc->status) === 'ok')
                                        background: #d1fae5; color: #065f46;
                                    @elseif(strtolower($data_qc->status) === 'not')
                                        background: #fecaca; color: #dc2626;
                                    @elseif(strtolower($data_qc->status) === 'repair')
                                        background: #fed7aa; color: #92400e;
                                    @elseif(in_array(strtolower($data_qc->status), ['tindak', 'tindak_lanjut']))
                                        background: #c7d2fe; color: #312e81;
                                    @else
                                        background: #f3f4f6; color: #6b7280; border: 1px solid #d1d5db;
                                    @endif
                                ">
                                    @if(!$data_qc->status || $data_qc->status === '-')
                                        BELUM ADA
                                    @else
                                        {{ strtoupper($data_qc->status) }}
                                    @endif
                                </span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top: 1rem;">
                <h4 style="margin-bottom: 0.75rem; color: #111827;">Hasil Foto</h4>
                @if($data_qc->fotos->count())
                    <div class="photo-grid">
                        @foreach($data_qc->fotos as $foto)
                            <div class="photo-card">
                                <img src="{{ route('data_qc.foto.view', ['filename' => $foto->nama_file]) }}"
                                     alt="{{ $foto->jenis_foto }}"
                                     class="detail-photo-preview photo-thumb"
                                     data-image="{{ route('data_qc.foto.view', ['filename' => $foto->nama_file]) }}"
                                     title="Klik untuk zoom">
                                <div class="photo-meta">
                                    <div class="photo-type">{{ $foto->jenis_foto }}</div>
                                    <div class="photo-note">{{ $foto->ket_foto ?: '-' }}</div>
                                </div>
                                <div class="photo-download">
                                    <a href="{{ route('data_qc.foto.download', ['filename' => $foto->nama_file]) }}"
                                       class="btn btn-sm btn-primary"
                                       >Download</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="color:#6b7280;">Belum ada foto pada hasil data ini.</p>
                @endif
            </div>
        </div>

        {{-- Modal untuk melihat foto --}}
        <div id="photoModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.9);">
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); max-width: 90%; max-height: 90%;">
                <img id="modalImage" src="" alt="Foto QC" style="width: 100%; height: auto; max-width: 800px;">
                <div style="text-align: center; margin-top: 1rem;">
                    <button onclick="closeModal()" class="btn btn-secondary" style="margin-right: 0.5rem;">Tutup</button>
                    <a id="downloadBtn" href="" download class="btn btn-primary">Download</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('downloadBtn').href = imageSrc;
            document.getElementById('photoModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('photoModal').style.display = 'none';
        }

        // Close modal when clicking outside the image
        document.getElementById('photoModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        document.querySelectorAll('.detail-photo-preview').forEach((photo) => {
            photo.addEventListener('click', function () {
                openModal(this.dataset.image);
            });
        });

        @if(Auth::user()->isWaspang())
        // Status dropdown functionality
        const statusDropdown = document.querySelector('.status-dropdown');
        if (statusDropdown) {
            statusDropdown.addEventListener('change', function() {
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
            statusDropdown.setAttribute('data-original-value', statusDropdown.value);
        }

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
        @endif
    </script>
@endsection
