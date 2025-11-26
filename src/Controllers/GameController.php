<?php

declare(strict_types=1);

namespace BlackNova\Controllers;

use BlackNova\Core\Request;
use BlackNova\Core\Response;
use BlackNova\Services\AuthService;
use BlackNova\Services\MovementService;
use BlackNova\Services\TradingService;
use BlackNova\Services\CombatService;
use BlackNova\Services\GameService;
use BlackNova\Models\Ship;
use BlackNova\Models\Sector;
use BlackNova\Models\Port;

class GameController extends Controller
{
    public function index(Request $request): Response
    {
        $authService = new AuthService($this->db);
        $user = $authService->requireAuth($request);

        $shipModel = new Ship($this->db);
        $ship = $shipModel->findByUserId($user['id']);

        if (!$ship) {
            return $this->view('error', ['message' => 'No ship found']);
        }

        $sectorModel = new Sector($this->db);
        $movementService = new MovementService($this->db, $shipModel, $sectorModel);

        $sectorInfo = $movementService->getSectorInfo($ship['sector_id']);

        return $this->view('game/main', [
            'user' => $user,
            'ship' => $ship,
            'sectorInfo' => $sectorInfo
        ]);
    }

    public function move(Request $request): Response
    {
        $authService = new AuthService($this->db);
        $user = $authService->requireAuth($request);

        $targetSectorId = (int)$request->post('sector_id');

        $shipModel = new Ship($this->db);
        $ship = $shipModel->findByUserId($user['id']);

        $sectorModel = new Sector($this->db);
        $movementService = new MovementService($this->db, $shipModel, $sectorModel);

        $result = $movementService->moveShip($ship['id'], $targetSectorId);

        return $this->json($result);
    }

    public function trade(Request $request): Response
    {
        $authService = new AuthService($this->db);
        $user = $authService->requireAuth($request);

        $portId = (int)$request->post('port_id');
        $commodity = $request->post('commodity', '');
        $amount = (int)$request->post('amount');
        $action = $request->post('action', ''); // 'buy' or 'sell'

        $shipModel = new Ship($this->db);
        $ship = $shipModel->findByUserId($user['id']);

        $portModel = new Port($this->db);
        $tradingService = new TradingService($this->db, $shipModel, $portModel);

        if ($action === 'buy') {
            $result = $tradingService->buyFromPort($ship['id'], $portId, $commodity, $amount);
        } else {
            $result = $tradingService->sellToPort($ship['id'], $portId, $commodity, $amount);
        }

        return $this->json($result);
    }

    public function attack(Request $request): Response
    {
        $authService = new AuthService($this->db);
        $user = $authService->requireAuth($request);

        $targetShipId = (int)$request->post('target_ship_id');

        $shipModel = new Ship($this->db);
        $ship = $shipModel->findByUserId($user['id']);

        $combatService = new CombatService($this->db, $shipModel);
        $result = $combatService->attackShip($ship['id'], $targetShipId);

        return $this->json($result);
    }

    public function upgrade(Request $request): Response
    {
        $authService = new AuthService($this->db);
        $user = $authService->requireAuth($request);

        $component = $request->post('component', '');

        $shipModel = new Ship($this->db);
        $ship = $shipModel->findByUserId($user['id']);

        $gameService = new GameService($this->db, $shipModel);
        $result = $gameService->upgradeShip($ship['id'], $component);

        return $this->json($result);
    }

    public function rankings(Request $request): Response
    {
        $authService = new AuthService($this->db);
        $user = $authService->requireAuth($request);

        $shipModel = new Ship($this->db);
        $gameService = new GameService($this->db, $shipModel);

        $topPlayers = $gameService->getTopPlayers(20);

        return $this->view('game/rankings', [
            'user' => $user,
            'topPlayers' => $topPlayers
        ]);
    }

    public function stats(Request $request): Response
    {
        $authService = new AuthService($this->db);
        $user = $authService->requireAuth($request);

        $shipModel = new Ship($this->db);
        $gameService = new GameService($this->db, $shipModel);

        $stats = $gameService->getGameStats();

        return $this->json($stats);
    }
}
