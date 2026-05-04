@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">CrowdChain INPTIC - Interface</h5>
                    <!-- Bouton Retour ajouté ici -->
                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-light shadow-sm">
                        ⬅️ Retour
                    </a>
                </div>
                <div class="card-body text-center">
                    <p class="text-muted small mb-1">Contrat intelligent déployé à :</p>
                    <code class="h6 d-block p-2 bg-light border rounded mb-4">{{ $address }}</code>

                    <div class="d-grid gap-2 col-10 mx-auto">
                        <!-- Bouton de connexion -->
                        <button type="button" id="connectWallet" class="btn btn-warning shadow-sm mb-2 fw-bold">
                            🦊 Se connecter au Wallet
                        </button>
                        <div id="walletAddress" class="mb-3 small font-monospace text-secondary"></div>

                        <hr class="my-4">

                        <!-- Section de contribution -->
                        <div class="p-4 border rounded bg-light">
                            <label for="amount" class="form-label fw-bold">Soutenir le projet</label>
                            <div class="input-group mb-3">
                                <input type="number" id="amount" class="form-control form-control-lg" placeholder="0.1" step="0.01">
                                <span class="input-group-text">ETH</span>
                            </div>
                            <button type="button" id="sendDonation" class="btn btn-primary btn-lg w-100 shadow fw-bold" disabled>
                                💰 Envoyer la contribution
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-muted small text-center">
                    Interface de test - TP Monétique & Blockchain
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bibliothèque Ethers.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/ethers/5.7.2/ethers.umd.min.js" type="application/javascript"></script>

<script>
    // 1. Définition de l'ABI
    const contractABI = [{
        "inputs": [],
        "name": "contribute",
        "outputs": [],
        "stateMutability": "payable",
        "type": "function"
    }];

    const contractAddress = "{{ $address }}";
    let signer;

    window.addEventListener('load', () => {
        const btnConnect = document.getElementById('connectWallet');
        const btnSend = document.getElementById('sendDonation');

        // --- CONNEXION WALLET ---
        btnConnect.addEventListener('click', async () => {
            if (typeof window.ethers !== 'undefined' && window.ethereum) {
                try {
                    const accounts = await window.ethereum.request({ method: 'eth_requestAccounts' });
                    const provider = new ethers.providers.Web3Provider(window.ethereum);
                    signer = provider.getSigner();

                    // Mise à jour interface
                    btnConnect.innerText = "✅ Wallet Connecté";
                    btnConnect.classList.replace('btn-warning', 'btn-success');
                    btnConnect.disabled = true;
                    document.getElementById('walletAddress').innerText = "Compte : " + accounts[0];
                    
                    // Activer le bouton de don
                    btnSend.disabled = false;
                    
                    console.log("Ethers.js chargé et Wallet lié.");
                } catch (error) {
                    console.error("Erreur connexion :", error);
                    alert("Erreur de connexion MetaMask.");
                }
            } else {
                alert("Erreur : Ethers.js n'est pas chargé ou MetaMask est absent.");
            }
        });

        // --- ENVOI DU DON ---
        btnSend.addEventListener('click', async () => {
            const amount = document.getElementById('amount').value;
            
            if (!amount || amount <= 0) {
                alert("Veuillez saisir un montant supérieur à 0.");
                return;
            }

            try {
                const contract = new ethers.Contract(contractAddress, contractABI, signer);
                
                // Préparation de la transaction
                const tx = await contract.contribute({
                    value: ethers.utils.parseEther(amount)
                });

                btnSend.disabled = true;
                btnSend.innerText = "⌛ Validation en cours...";

                await tx.wait(); 

                alert("🎉 Succès ! " + amount + " ETH ont été ajoutés au projet.");
                btnSend.disabled = false;
                btnSend.innerText = "💰 Envoyer la contribution";
                document.getElementById('amount').value = ""; // Reset du champ

            } catch (error) {
                console.error("Erreur transaction :", error);
                alert("Échec de la transaction. Vérifie ton solde.");
                btnSend.disabled = false;
                btnSend.innerText = "💰 Envoyer la contribution";
            }
        });
    });
</script>
@endsection