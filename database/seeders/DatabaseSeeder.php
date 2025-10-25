<?php

namespace Database\Seeders;

use App\Actions\ArrangePositions;
use App\Models\Project;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         User::factory(200)->create();
         Project::factory(10)
             ->create()
             ->each(function ($project) {
                 $proposalCount = rand(4, 20);
                 $usedUserIds = collect();

                 for ($i = 1; $i <= $proposalCount; $i++) {
                     $user = User::query()->whereNotIn('id', $usedUserIds)->inRandomOrder()->first();

                     if (!$user) {
                         break;
                     }

                     Proposal::factory()->create([
                         'project_id' => $project->id,
                         'user_id' => $user->id,
                         'email' => $user->email,
                     ]);

                     $usedUserIds->push($user->id);
                 }

                 ArrangePositions::run($project->id);
             });
    }
}
