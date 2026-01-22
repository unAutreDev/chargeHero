
# ChargeHero
![Capture d'écran](frontend/public/screen.png)

## Prerequis

Le projet utilise React pour le front et symfony pour le back.
Le symfony cli doit être installé: https://symfony.com/download
Docker doit être dispo pour la partie mercure

## Installer le projet

### frontend
    cd frontend 
    npm install

### backend
    cd backend
    composer install
    symfony console d:m:m 

## Lancer le projet

 cd frontend && npm run dev
 cd backend  && symfony server:start --no-tls -d
 cd backend && docker compose up -d // Pour mercure!

## Urls

### Front
    http://localhost:5173/ // Attention !! Il faut que ce soit ce port sinon PBS de CORS

### Back SF
    http://127.0.0.1:8000
    http://127.0.0.1:8000/_profiler/
    http://127.0.0.1:8000/api/test-mercure // Controller de test pour mercure

#### Mercure

 http://localhost:3000/.well-known/mercure/ui/


## commande a lancer pour randomizer les states broken et charging (Relancer plusieurs fois a la main)
    symfony console app:stationRandomizer


## TODO

 - Randomizer avec boucle infinie sur la commande
 - Début de persistence faite via Sqlite: il faudrait ajouter le call en front pour récupérer les stations
 - Travail sur le sass: découper scss par modules
 - Controllers Symfony avec trop de logique: passer au moins par des services
 - Stats: Un SSE dédié? ou bien push des infos dans les events existants + composant Front pour récup les majs
 - Toast messages pour les updates
 - Animation pour repair

