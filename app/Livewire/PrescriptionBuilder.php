<?php

namespace App\Livewire;

use Livewire\Component;

class PrescriptionBuilder extends Component
{
    public array $lignes = [];

    public function mount(): void
    {
        $this->lignes = [
            ['medicament' => '', 'posologie' => '', 'duree' => ''],
        ];
    }

    public function addLigne(): void
    {
        $this->lignes[] = ['medicament' => '', 'posologie' => '', 'duree' => ''];
    }

    public function removeLigne(int $index): void
    {
        if (count($this->lignes) > 1) {
            array_splice($this->lignes, $index, 1);
            $this->lignes = array_values($this->lignes);
        }
    }

    public function render()
    {
        return view('livewire.prescription-builder');
    }
}
