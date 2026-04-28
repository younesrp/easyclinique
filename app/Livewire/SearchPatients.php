<?php

namespace App\Livewire;

use App\Models\Patient;
use Livewire\Component;
use Livewire\WithPagination;

class SearchPatients extends Component
{
    use WithPagination;

    public string $search = '';
    public string $sortBy = 'created_at';
    public string $sortDir = 'desc';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDir = 'asc';
        }
    }

    public function render()
    {
        $patients = Patient::active()
            ->when($this->search, function ($query) {
                $s = $this->search;
                $query->where(function ($q) use ($s) {
                    $q->where('nom', 'like', "%{$s}%")
                      ->orWhere('prenom', 'like', "%{$s}%")
                      ->orWhere('cin', 'like', "%{$s}%")
                      ->orWhere('telephone', 'like', "%{$s}%");
                });
            })
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate(15);

        return view('livewire.search-patients', compact('patients'));
    }
}
