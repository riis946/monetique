@extends('layouts.app')

@section('content')
<!-- Importation des ressources -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    .container, .modal { font-family: 'Nunito', sans-serif; }
    
    .form-control-login {
        background-color: #f8fafc !important;
        border: 1px solid #e2e8f0 !important; /* Ajout d'une bordure légère pour le focus */
        border-radius: 10px !important;
        padding: 12px 15px;
    }

    .btn-main {
        background-color: #4f46e5 !important;
        color: white !important;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        transition: all 0.2s;
    }
    .btn-main:hover {
        background-color: #4338ca !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .btn-action {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: 0.2s;
        border: 1px solid #e2e8f0;
        background: white;
        text-decoration: none;
    }
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Campagnes Actives</h4>
                    <p class="text-muted small mb-0">Gestion de vos projets blockchain</p>
                </div>

                
                <!-- BOUTON FIXÉ : data-bs-toggle et data-bs-target bien configurés -->
                <button type="button" class="btn btn-main shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#modalAddCampaign">
                    <i class="fas fa-plus-circle me-2"></i> Nouvelle Campagne
                </button>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="card shadow-sm border-0" style="border-radius: 15px; background: rgba(255,255,255,0.8); backdrop-filter: blur(10px);">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="text-muted small">
                                    <th class="ps-4 py-3 border-0 text-uppercase fw-bold">Titre</th>
                                    <th class="py-3 border-0 text-uppercase fw-bold">Description</th>
                                    <th class="py-3 border-0 text-uppercase fw-bold">Objectif</th>
                                    <th class="py-3 border-0 text-end pe-4 text-uppercase fw-bold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($campaigns as $campaign)
                                <tr>
                                    <td class="ps-4 py-3 fw-bold text-dark">{{ $campaign->title }}</td>
                                    <td class="text-muted small">{{ Str::limit($campaign->description, 60) }}</td>
                                    <td>
                                        <span class="badge rounded-pill bg-white text-primary border px-3 py-2">
                                            <i class="fa-brands fa-ethereum me-1"></i> {{ number_format($campaign->goal) }} wei
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ url('/') }}" class="btn-action text-info" title="Blockchain">
                                                <i class="fas fa-globe"></i>
                                            </a>
                                            <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST" onsubmit="return confirm('Supprimer cette campagne ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action text-danger border-0" title="Supprimer">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                        <p class="mb-0">Aucune campagne disponible</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL : Corrigée pour garantir l'affichage -->
<div class="modal fade" id="modalAddCampaign" tabindex="-1" aria-labelledby="modalAddCampaignLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="modalAddCampaignLabel">Lancer une Campagne</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('campaigns.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Titre du Projet</label>
                        <input type="text" name="title" class="form-control form-control-login" placeholder="Ex: Projet Solaire" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Description</label>
                        <textarea name="description" class="form-control form-control-login" rows="4" placeholder="Décrivez votre projet..." required></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted text-uppercase">Objectif (WEI)</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light" style="border-radius: 10px 0 0 10px;">
                                <i class="fa-brands fa-ethereum text-muted"></i>
                            </span>
                            <input type="number" name="goal" class="form-control form-control-login" style="border-radius: 0 10px 10px 0 !important;" placeholder="1000000" required>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-link text-muted text-decoration-none fw-bold" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-main px-4">Créer la campagne</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPT DE SÉCURITÉ : Force l'ouverture si Bootstrap bug -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var myModal = new bootstrap.Modal(document.getElementById('modalAddCampaign'));
        // Si besoin de débogage, décommente la ligne suivante :
        // console.log("Modal initialisée");
    });
</script>
@endsection