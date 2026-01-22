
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


### commande a lancer pour randomizer les states en "broken" et "charging" (Relancer plusieurs fois a la main)
    symfony console app:stationRandomizer


### Réponses aux questions
 - Choix techniques et pourquoi (state management, structure dossiers, implémentation WebSocket, stratégie responsive, choix graphiques…)
    
     - Pour les front: je suis parti sur une structure simple et efficace avec les composants rangés par features: chargingGrid est la feature principale et les composants du grids y sont contenus: 
        Grid > Cell > ChargingStation
     Dans le dossier hooks: useMercureEvents initialise la connection a Mercure et le state stationEvent est mis à jour lorsqu'il y a un nouvel event Mercure reçu.
     Dans le hook useGridState utilisé dans Grid.tsx on a un useEffect sur le changement du stationEvent (qui est en fait le dernier evenement reçu) et au changement on va ajouter la ChargingStation sur le grid a la bonne position ou l'update ou la supprimer.
     - Pour le back: Le point d'entrée des apis est le StationChargingController, la fonctionnalité principale est isolée dans le dossier Application/ChargingStation/ChargingStationHandler ou l'on a les méthodes pour ajouter, supprimer et réparer une station: le repository  ChargingStationRepositoryInterface a été efficace et m'a permis de switcher du stockage InMemory a Sqlite car j'ai eu besoin de persistence pour pouvoir implémenter la commande StationRandomizerCommand pour simuler les stations en broken et charging.

 - Explication de tes partis pris visuels et SASS (variables, mixins utilisés, organisation des styles, combinaison avec Tailwind si applicable)

    j'ai moins privilégié cette partie, j'ai limité la grille  très grande a 800px en largeur et 650 en hauteur pour la visibilité. Il y a une petite gestion incomplète du responsive quand on passe sous les 600 px car les cases vont réduire  en taille mais c'est incomplet par manque de temps (il faudrait aussi réduire les Station par exemple). Pour les animations sympa sur les Bornes je me suis aidé de l'IA.

 - Trade-offs assumés (ce que tu aurais fait avec + de temps)

    - Randomizer avec boucle infinie sur la commande SF avec un timer de 5 sec
    - Début de persistence faite via Sqlite: il faudrait ajouter le call en front pour récupérer les stations lors du refresh de la page
    - Travail sur le sass: découper scss par modules
    - Améliorer le scss + responsive
    - Stats: Un SSE dédié? ou bien push des infos dans les events existants + composant Front pour récup les majs
    - Toast messages pour les updates
    - Animation pour repair
    - Déplacer la partie appels a l'api de dans un chargingStationApi

 - Idées d’améliorations futures

