<?php

namespace App\Livewire\Proposals;

use App\Models\Project;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    public Project $project;
    public bool $modal = false;

    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|numeric|min:1')]
    public int $hours = 0;

    public bool $agree = false;

    public function save()
    {
        $this->validate();

        if (!$this->agree) {
            $this->addError('agree', 'Você precisa concordar com os termos de uso');
            return;
        }

        // Check if the user exists, if not create
        $user = User::query()->firstOrCreate(
            ['email' => $this->email],
            ['name' => User::nameFromEmail($this->email)]
        );

        $this->project->proposals()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'email' => $this->email,
                'hours' => $this->hours,
            ]
        );

        $this->dispatch('proposal::created');
        $this->modal = false;
    }

    public function render()
    {
        return view('livewire.proposals.create');
    }
}
