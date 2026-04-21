@extends('layouts.app')

@section('title', 'Dashboard QC')

@section('styles')
<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .dashboard-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        text-align: center;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
    }

    .dashboard-card h3 {
        font-size: 0.95rem;
        color: #4b5563;
        margin-bottom: 1rem;
    }

    .dashboard-card h1 {
        font-size: 2.5rem;
        margin: 0;
    }

    .dashboard-card.ok h1 { color: #16a34a; }
    .dashboard-card.nok h1 { color: #dc2626; }
    .dashboard-card.repair h1 { color: #f59e0b; }
    .dashboard-card.pending h1 { color: #6b7280; }

    .detail-table {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }

    .detail-table table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-table {
        overflow: hidden;
    }

    .detail-table th,
    .detail-table td {
        padding: 0.95rem 0.75rem;
        border-bottom: 1px solid #e5e7eb;
        text-align: center;
    }

    .detail-table th {
        background: #f3f4f6;
        color: #111827;
    }

    .detail-table a {
        color: inherit;
        text-decoration: none;
        display: block;
    }

    @media (max-width: 768px) {
        .dashboard-card h1 {
            font-size: 2rem;
        }

        .detail-table {
            overflow-x: auto;
        }
    }
</style>
@endsection

@section('content')
    <div class="card">
        <div style="margin-bottom: 1.5rem;">
            <h2 style="margin:0; color: #111827;">Dashboard QC</h2>
        </div>

        <div class="dashboard-grid">
            <a href="{{ route('detail_status', 'ok') }}" class="dashboard-card ok">
                <h3>Total OK</h3>
                <h1>{{ $total_ok }}</h1>
            </a>
            <a href="{{ route('detail_status', 'not') }}" class="dashboard-card nok">
                <h3>Total NOT</h3>
                <h1>{{ $total_not }}</h1>
            </a>
            <a href="{{ route('detail_status', 'repair') }}" class="dashboard-card repair">
                <h3>Total REPAIR</h3>
                <h1>{{ $total_repair }}</h1>
            </a>
            <a href="{{ route('detail_status', 'tindak_lanjut') }}" class="dashboard-card">
                <h3>TINDAK LANJUT</h3>
                <h1>{{ $total_tindak }}</h1>
            </a>
            <a href="{{ route('detail_status', 'belum_ada') }}" class="dashboard-card pending">
                <h3>BELUM ADA</h3>
                <h1>{{ $total_belum_ada }}</h1>
            </a>
            <div class="dashboard-card" style="grid-column: span 1;">
                <h3>Grand Total</h3>
                <h1>{{ $total_all }}</h1>
            </div>
        </div>

        <div class="detail-table">
            <h3 style="margin-bottom: 1rem;">Rekap Status per Bulan</h3>
            <table>
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>OK</th>
                        <th>NOT</th>
                        <th>REPAIR</th>
                        <th>TINDAK LANJUT</th>
                        <th>Grand Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekap as $periode => $detail)
                        <tr>
                            <td>
                                <a href="{{ route('detail_month', ['periode' => $periode]) }}">
                                    {{ $periode }}
                                </a>
                            </td>
                            <td class="ok">{{ $detail['OK'] }}</td>
                            <td class="nok">{{ $detail['NOT'] }}</td>
                            <td class="repair">{{ $detail['REPAIR'] }}</td>
                            <td>{{ $detail['TINDAK LANJUT'] }}</td>
                            <td><strong>{{ $detail['total'] }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 1rem; color: #6b7280;">Belum ada data QC yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection
