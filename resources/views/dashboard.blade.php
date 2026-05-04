@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête de bienvenue -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between p-4 rounded-4 shadow-sm"
                style="background: rgba(255, 255, 255, 0.25); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3);">
                <div>
                    <h2 class="fw-bold mb-1" style="color: #1e293b;">Bonjour, {{ Auth::user()->name }} !</h2>
                    <p class="text-muted mb-0">Ravi de vous revoir sur CrowdChain INPTIC.</p>
                </div>
                <div class="text-end d-none d-md-block">
                    <span class="badge rounded-pill bg-primary px-3 py-2">
                        <i class="fa-solid fa-clock me-2"></i>{{ date('H:i') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Barre de progression de l'objectif (Mécanisme de Sécurité Visuel) -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 rounded-4 shadow-sm" style="background: rgba(255, 255, 255, 0.4); backdrop-filter: blur(5px);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold text-uppercase small text-secondary">Progression de la campagne</span>
                        <span class="text-primary fw-bold" id="progressText">5%</span> <!-- Dynamique via Blockchain -->
                    </div>
                    <div class="progress mb-3" style="height: 15px; border-radius: 10px; background-color: rgba(0,0,0,0.05);">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                            id="progressBar" role="progressbar" style="width: 5%"></div>
                    </div>
                    <div class="d-flex align-items-center text-muted small">
                        <i class="fa-solid fa-shield-halved text-success me-2"></i>
                        <span>Contrat Intelligent : <strong>Séquestre actif</strong>. Remboursement automatique garanti si l'objectif n'est pas atteint.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grille de Statistiques -->
    <div class="row g-4 mb-5">
        <!-- Carte 1 : Campagnes -->
        <div class="col-md-3">
            <div class="card border-0 rounded-4 h-100 shadow-sm" style="background: rgba(255, 255, 255, 0.4); backdrop-filter: blur(5px);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase small fw-bold text-secondary mb-1">Campagnes</p>
                            <h3 class="fw-bold mb-0">08</h3>
                        </div>
                        <div class="rounded-3 p-2 bg-primary bg-opacity-10 text-primary">
                            <i class="fa-solid fa-hand-holding-heart fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte 2 : Total ETH (Solde bloqué) -->
        <div class="col-md-3">
            <div class="card border-0 rounded-4 h-100 shadow-sm border-start border-primary border-4" style="background: rgba(255, 255, 255, 0.4); backdrop-filter: blur(5px);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase small fw-bold text-secondary mb-1">Total ETH Récoltés</p>
                            <h3 class="fw-bold mb-0" id="ethBalance">5.0</h3> <!-- Corrigé selon tes tests Remix -->
                        </div>
                        <div class="rounded-3 p-2 bg-info bg-opacity-10 text-info">
                            <i class="fa-brands fa-ethereum fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte 3 : Donateurs -->
        <div class="col-md-3">
            <div class="card border-0 rounded-4 h-100 shadow-sm" style="background: rgba(255, 255, 255, 0.4); backdrop-filter: blur(5px);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase small fw-bold text-secondary mb-1">Donateurs</p>
                            <h3 class="fw-bold mb-0">152</h3>
                        </div>
                        <div class="rounded-3 p-2 bg-success bg-opacity-10 text-success">
                            <i class="fa-solid fa-users fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte 4 : Transactions Blockchain -->
        <div class="col-md-3">
            <div class="card border-0 rounded-4 h-100 shadow-sm" style="background: rgba(255, 255, 255, 0.4); backdrop-filter: blur(5px);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase small fw-bold text-secondary mb-1">Status Contrat</p>
                            <h3 class="fw-bold mb-0 small text-success">Vérifié</h3>
                        </div>
                        <div class="rounded-3 p-2 bg-warning bg-opacity-10 text-warning">
                            <i class="fa-solid fa-link fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Principale : Historique & Statut Réseau -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm h-100" style="background: rgba(255, 255, 255, 0.5);">
                <div class="card-header bg-transparent border-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Historique des Transactions Blockchain</h5>
                    <button class="btn btn-sm btn-outline-primary rounded-pill">Voir tout</button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th class="ps-4 py-3 border-0">Action</th>
                                    <th class="py-3 border-0">Montant</th>
                                    <th class="py-3 border-0">Date</th>
                                    <th class="py-3 border-0 text-end pe-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4 py-3">Contribution reçue</td>
                                    <td class="py-3 fw-bold">5.0 ETH</td>
                                    <td class="py-3 text-muted">Il y a 2h</td>
                                    <td class="text-end pe-4 py-3"><span class="badge bg-success-subtle text-success">Validé sur Remix VM</span></td>
                                </tr>
                                <tr>
                                    <td class="ps-4 py-3">Déploiement CrowdChain</td>
                                    <td class="py-3 fw-bold">-</td>
                                    <td class="py-3 text-muted">Hier</td>
                                    <td class="text-end pe-4 py-3"><span class="badge bg-info-subtle text-info">Contrat Actif</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm p-2" style="background: rgba(255, 255, 255, 0.4);">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Statut du Réseau Blockchain</h6>
                    <div class="d-flex align-items-center mb-2">
                        <div class="spinner-grow spinner-grow-sm text-success me-2" role="status"></div>
                        <span class="small fw-bold text-success">Connecté (Remix / MetaMask)</span>
                    </div>
                    <p class="small text-muted">Nœud : INPTIC-Dev-Net</p>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <hr>
                    <div class="text-center mt-3">
                        <button class="btn btn-primary w-100 rounded-pill mb-2">Nouvelle Campagne</button>
                        <button class="btn btn-outline-secondary w-100 rounded-pill">Audit de Sécurité</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/web3@1.8.1/dist/web3.min.js"></script>
<script>
    // 1. Configuration des informations du contrat (À copier depuis Remix)
    const contractABI = [ /* Ton ABI ici après compilation sur Remix */ ];
    const contractAddress = "0x..."; // L'adresse du contrat dans "Deployed Contracts"

    async function updateDashboard() {
        if (window.ethereum) {
            const web3 = new Web3(window.ethereum);
            const contract = new web3.eth.Contract(contractABI, contractAddress);

            try {
                // 2. Récupération des données du Smart Contract
                const raisedAmountWei = await contract.methods.raisedAmount().call();
                const goalWei = await contract.methods.goal().call();

                // 3. Conversion de Wei en Ether
                const raisedAmountEth = web3.utils.fromWei(raisedAmountWei, 'ether');
                const goalEth = web3.utils.fromWei(goalWei, 'ether');

                // 4. Calcul du pourcentage de progression
                const percentage = (parseFloat(raisedAmountEth) / parseFloat(goalEth)) * 100;

                // 5. Mise à jour visuelle du Dashboard Laravel
                document.getElementById('ethBalance').innerText = parseFloat(raisedAmountEth).toFixed(2);
                document.getElementById('progressText').innerText = Math.round(percentage) + "%";
                document.getElementById('progressBar').style.width = percentage + "%";

                console.log("Mise à jour réussie : " + raisedAmountEth + " ETH récoltés");

            } catch (error) {
                console.error("Erreur de connexion au contrat :", error);
            }
        }
    }

    // Lancer la mise à jour au chargement de la page
    window.addEventListener('load', updateDashboard);
</script>
@endsection