@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-5">
                    {{-- Statut de connexion MetaMask --}}
                    <div class="text-end mb-4">
                        <span id="connectionStatus" class="badge bg-secondary">MetaMask Déconnecté</span>
                        <div id="userAddress" class="small text-muted mt-1"></div>
                    </div>

                    <h2 class="text-center fw-bold mb-4">Campagne de Financement</h2>
                    
                    {{-- Affichage des compteurs Blockchain --}}
                    <div class="alert alert-info text-center border-0 py-4">
                        <h4 class="mb-2">Objectif : <span class="fw-bold">100 wei</span></h4>
                        <hr>
                        <h5 class="mb-0 text-primary">
                            <strong>Récolté :</strong> <span id="raisedAmountDisplay">0</span> wei
                        </h5>
                    </div>

                    {{-- Formulaire de contribution --}}
                    <form id="contributionForm" class="mt-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Montant du don (en wei)</label>
                            <input type="number" id="amount" class="form-control form-control-lg" placeholder="Ex: 10" required min="1">
                        </div>
                        <button type="submit" id="btnContribute" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">
                            Contribuer via MetaMask
                        </button>
                    </form>

                    {{-- Section Remboursement --}}
                    <div class="mt-4 pt-4 border-top">
                        <p class="text-muted small text-center">L'objectif n'est pas atteint ? Demandez votre remboursement :</p>
                        <button id="btnRefund" class="btn btn-outline-danger btn-sm w-100">
                            Se faire rembourser
                        </button>
                    </div>

                    {{-- Messages de statut --}}
                    <div id="status" class="mt-4 text-center fw-bold"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/web3@1.5.2/dist/web3.min.js"></script>

<script>
    // 1. COLLER ICI L'ADRESSE COPIÉE DEPUIS REMIX
    const contractAddress = "0xf39Fd6e51aad88F6F4ce6aB8827279cffFb92266"; 

    // 2. ABI COMPLET (Correspondant à ton fichier Crowdfunding.sol)
    const abi = [
        { "inputs": [{ "internalType": "uint256", "name": "_goal", "type": "uint256" }], "stateMutability": "nonpayable", "type": "constructor" },
        { "anonymous": false, "inputs": [{ "indexed": false, "internalType": "address", "name": "contributor", "type": "address" }, { "indexed": false, "internalType": "uint256", "name": "amount", "type": "uint256" }], "name": "FundReceived", "type": "event" },
        { "anonymous": false, "inputs": [{ "indexed": false, "internalType": "uint256", "name": "totalAmount", "type": "uint256" }], "name": "GoalReached", "type": "event" },
        { "inputs": [], "name": "contribute", "outputs": [], "stateMutability": "payable", "type": "function" },
        { "inputs": [], "name": "getContractBalance", "outputs": [{ "internalType": "uint256", "name": "", "type": "uint256" }], "stateMutability": "view", "type": "function" },
        { "inputs": [], "name": "raisedAmount", "outputs": [{ "internalType": "uint256", "name": "", "type": "uint256" }], "stateMutability": "view", "type": "function" },
        { "inputs": [], "name": "refund", "outputs": [], "stateMutability": "nonpayable", "type": "function" }
    ];

    let web3;
    let contract;

    // Initialisation et vérification de la connexion
    async function init() {
        if (window.ethereum) {
            web3 = new Web3(window.ethereum);
            contract = new web3.eth.Contract(abi, contractAddress);
            
            const accounts = await web3.eth.getAccounts();
            if (accounts.length > 0) {
                updateUIConnected(accounts[0]);
                loadBlockchainData();
            }
        } else {
            console.log("MetaMask non détecté.");
        }
    }

    function updateUIConnected(address) {
        document.getElementById('connectionStatus').innerText = "Connecté";
        document.getElementById('connectionStatus').className = "badge bg-success";
        document.getElementById('userAddress').innerText = address;
    }

    // Lire les données du Smart Contract
    async function loadBlockchainData() {
        try {
            const balance = await contract.methods.getContractBalance().call();
            document.getElementById('raisedAmountDisplay').innerText = balance;
        } catch (err) {
            console.error("Erreur de lecture blockchain:", err);
        }
    }

    // Gérer l'envoi de fonds
    document.getElementById('contributionForm').onsubmit = async (e) => {
        e.preventDefault();
        const amount = document.getElementById('amount').value;
        const status = document.getElementById('status');

        try {
            const accounts = await window.ethereum.request({ method: 'eth_requestAccounts' });
            updateUIConnected(accounts[0]);

            status.className = "mt-4 text-center text-primary";
            status.innerText = "⏳ Transaction en cours...";

            await contract.methods.contribute().send({
                from: accounts[0],
                value: amount 
            });

            status.className = "mt-4 text-center text-success";
            status.innerText = "✅ Don effectué avec succès !";
            loadBlockchainData(); // Rafraîchir le montant
            
        } catch (error) {
            status.className = "mt-4 text-center text-danger";
            status.innerText = "❌ Erreur : " + error.message;
        }
    };

    // Gérer le remboursement
    document.getElementById('btnRefund').onclick = async () => {
        const status = document.getElementById('status');
        try {
            const accounts = await web3.eth.getAccounts();
            status.innerText = "⏳ Traitement du remboursement...";
            await contract.methods.refund().send({ from: accounts[0] });
            status.className = "mt-4 text-center text-success";
            status.innerText = "✅ Remboursement réussi !";
            loadBlockchainData();
        } catch (error) {
            status.className = "mt-4 text-center text-danger";
            status.innerText = "❌ Impossible : " + error.message;
        }
    };

    window.addEventListener('load', init);
</script>
@endsection