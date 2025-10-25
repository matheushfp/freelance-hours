<?php

namespace App\Livewire\Proposals;

use App\Actions\ArrangePositions;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;
use App\Notifications\LostPosition;
use App\Notifications\NewProposal;
use Illuminate\Support\Facades\DB;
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

        DB::transaction(function () use ($user) {
            $proposal = $this->project->proposals()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'email' => $this->email,
                    'hours' => $this->hours,
                ]
            );

            $this->arrangePositions($proposal);
        });

        $this->project->creator->notify(new NewProposal($this->project));

        $this->dispatch('proposal::created');
        $this->modal = false;
    }

    public function arrangePositions(Proposal $proposal)
    {
        $query = DB::select("
          SELECT *, row_number() OVER (ORDER BY hours ASC) AS newPosition
          FROM proposals
          WHERE project_id = :project
        ", ['project' => $proposal->project_id]);

        $newProposal = collect($query)->where('id',$proposal->id)->first();
        $otherProposal = collect($query)->where('position', $newProposal->newposition)->first();

        if ($otherProposal) {
            $proposal->update(['position_status' => 'up']);

            $oProposal = Proposal::query()->find($otherProposal->id);
            $oProposal->update(['position_status' => 'down']);

            $oProposal->notify(new LostPosition($this->project));
        }

        ArrangePositions::run($proposal->project_id);
    }

    public function render()
    {
        return view('livewire.proposals.create');
    }
}
