@extends('admin.layouts.app')

@section('title', 'Sécurité & Logs')

@section('content')
<div class="card stat-card">
    <div class="card-header bg-white border-0 pt-3 pb-0">
        <h5 class="fw-bold mb-0">Journal d'activité</h5>
        <p class="text-muted small">Surveillez le trafic et les actions sur votre site.</p>
    </div>
    <div class="card-body p-0 mt-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Action</th>
                        <th>Utilisateur</th>
                        <th>IP</th>
                        <th>Navigateur</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                                @if($log->action == 'Visite')
                                    <span class="badge bg-info text-dark"><i class="fas fa-eye me-1"></i> Visite</span>
                                @elseif($log->action == 'Connexion')
                                    <span class="badge bg-success"><i class="fas fa-sign-in-alt me-1"></i> Connexion</span>
                                @else
                                    <span class="badge bg-secondary">{{ $log->action }}</span>
                                @endif
                                <small class="text-muted ms-2">{{ $log->description }}</small>
                            </td>
                            <td>
                                @if($log->user)
                                    <span class="fw-bold">{{ $log->user->name }}</span>
                                @else
                                    <span class="text-muted">Visiteur anonyme</span>
                                @endif
                            </td>
                            <td class="fw-bold text-danger">{{ $log->ip_address }}</td>
                            <td class="text-muted small text-truncate" style="max-width: 200px;">{{ $log->user_agent }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Aucun log pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-4 d-flex justify-content-center">
    {{ $logs->links() }}
</div>
@endsection