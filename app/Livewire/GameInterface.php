<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Ship;
use App\Models\Sector;
use App\Models\Port;
use App\Actions\Game\MoveShip;
use App\Actions\Economy\TradePort;
use Illuminate\Support\Facades\Auth;

class GameInterface extends Component
{
    public $ship;
    public $sector;
    public $links = [];
    public $port = null;
    public $log = [];
    public $tradeInputs = [];

    public function mount() {
        $this->ship = Ship::firstOrCreate(
            ['user_id' => Auth::id()],
            ['name' => 'USS ' . Auth::user()->name, 'sector_id' => 1] // Assumes sector 1 exists
        );
        $this->loadContext();
    }

    public function getListeners() {
        return ["echo:sector.{$this->ship->sector_id},.sector.activity" => 'addLog'];
    }

    public function addLog($payload) {
        array_unshift($this->log, $payload['message']);
        $this->log = array_slice($this->log, 0, 5);
    }

    public function loadContext() {
        $this->sector = Sector::find($this->ship->sector_id);
        if (!$this->sector) {
            // Fallback if sector 1 was deleted or invalid
            $this->ship->update(['sector_id' => Sector::first()->id]);
            $this->sector = Sector::first();
        }

        $this->links = Sector::whereIn('id', function($q) {
            $q->select('target_sector_id')->from('sector_links')
              ->where('source_sector_id', $this->ship->sector_id);
        })->get();
        $this->port = Port::where('sector_id', $this->ship->sector_id)->first();
    }

    public function move($targetId, MoveShip $mover) {
        try {
            $mover->execute($this->ship, $targetId);
            $this->loadContext();
        } catch (\Exception $e) {
            $this->addLog(['message' => "ERROR: " . $e->getMessage()]);
        }
    }

    public function trade($type, $action, TradePort $trader) {
        try {
            $amount = (int) ($this->tradeInputs[$type] ?? 0);
            $trader->execute($this->ship, $type, $amount, $action);
            $this->ship->refresh();
            $this->loadContext();
        } catch (\Exception $e) {
            $this->addLog(['message' => "ERROR: " . $e->getMessage()]);
        }
    }

    public function render() {
        return view('livewire.game-interface')->layout('layouts.app');
    }
}