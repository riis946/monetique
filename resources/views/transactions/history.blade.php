@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    .page-title {
        font-family: 'Nunito', sans-serif;
    }

    .card-glass {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        border: 1px solid rgba(255,255,255,0.4);
    }

    .btn-main {
        background: #4f46e5;
        color: white;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-main:hover {
        background: #4338ca;
        transform: translateY(-1px);
    }

    .btn-soft {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: white;
    }

    .badge-soft {
        background: rgba(79, 70, 229, 0.1);
        color: #4f46e5;
        border: 1px solid rgba(79, 70, 229, 0.2);
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
    }

    .status-box {
        border-radius: 12px;
        font-size: 13px;
    }
</style>

<div class="container py-5">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-bold mb-1 page-title">
                <i class="fa-solid fa-link text-primary me-2"></i>
                Transactions Blockchain
            </h4>
            <p class="text-muted small mb-0">
                Historique des transactions MetaMask
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('campaigns.index') }}"
               class="btn btn-soft">
                ⬅ Retour
            </a>

            <button class="btn btn-main" onclick="window.location.reload()">
                🔄 Actualiser
            </button>

        </div>

    </div>

    {{-- CARD --}}
    <div class="card card-glass shadow-sm">

        <div class="card-body">

            {{-- STATUS --}}
            <div id="status" class="alert alert-info status-box">
                Initialisation de la connexion...
            </div>

            {{-- TABLE --}}
            <div class="table-responsive mt-3">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th>Montant</th>
                            <th>Hash</th>
                        </tr>
                    </thead>

                    <tbody id="transactionList"></tbody>

                </table>

            </div>

        </div>

    </div>

</div>

{{-- ETHERS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/ethers/5.7.2/ethers.umd.min.js"></script>

<script>
async function loadTransactions() {

    const list = document.getElementById('transactionList');
    const status = document.getElementById('status');

    if (!window.ethereum) {
        status.className = "alert alert-danger status-box";
        status.innerText = "MetaMask non installé.";
        return;
    }

    try {

        const provider = new ethers.providers.Web3Provider(window.ethereum);
        const accounts = await provider.send("eth_requestAccounts", []);
        const userAddress = accounts[0];

        const currentBlock = await provider.getBlockNumber();

        status.className = "alert alert-success status-box";
        status.innerText = "Connecté : " + userAddress;

        list.innerHTML = "";

        for (let i = currentBlock; i > currentBlock - 100 && i >= 0; i--) {

            const block = await provider.getBlockWithTransactions(i);

            block.transactions.forEach(tx => {

                if (tx.from && tx.from.toLowerCase() === userAddress.toLowerCase()) {

                    const row = `
                        <tr>
                            <td>${new Date(block.timestamp * 1000).toLocaleString()}</td>
                            <td><span class="badge bg-primary">Send</span></td>
                            <td><span class="badge bg-success">Confirmed</span></td>
                            <td class="fw-bold">${ethers.utils.formatEther(tx.value)} ETH</td>
                            <td>
                                <span class="text-muted small">
                                    ${tx.hash.substring(0, 16)}...
                                </span>
                            </td>
                        </tr>
                    `;

                    list.innerHTML += row;
                }

            });

        }

        if (list.innerHTML === "") {
            list.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Aucune transaction trouvée
                    </td>
                </tr>
            `;
        }

    } catch (error) {
        console.error(error);
        status.className = "alert alert-danger status-box";
        status.innerText = "Erreur lors du chargement.";
    }
}

window.addEventListener('load', loadTransactions);
</script>

@endsection