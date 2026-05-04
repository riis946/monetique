// C'est ici qu'on récupère l'adresse pour que JavaScript 
// sache à quel contrat envoyer l'argent via MetaMask
const contractAddress = import.meta.env.VITE_CONTRACT_ADDRESS;

console.log("Adresse du contrat chargée :", contractAddress);
