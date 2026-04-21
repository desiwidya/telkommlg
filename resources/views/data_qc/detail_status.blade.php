@extends('layouts.app')

@section('title', 'Detail Status Data QC')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <h2 style="color: #111827;">Detail Status: {{ strtoupper($statusLabel) }}</h2>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                <a href="{{ route('data_qc.index') }}" class="btn btn-success">Daftar Data QC</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Pelanggan</th>
                    <th>Alamat</th>
                    <th>STO</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data_qc as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->tanggal ?? '-' }}</td>
                        <td>{{ $item->nama_plgn ?? '-' }}</td>
                        <td>{{ $item->alamat_plgn ?? '-' }}</td>
                        <td>{{ $item->sto ?? '-' }}</td>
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px; color:#999;">📭 Tidak ada data dengan status {{ strtoupper($statusLabel) }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 1.5rem;">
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
