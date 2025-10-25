<?php

namespace App\Actions;

use Illuminate\Support\Facades\DB;

class ArrangePositions
{
    public static function run($projectId)
    {
        DB::update("
                   WITH RankedProposals AS (
                     SELECT id, row_number() OVER (ORDER BY hours ASC) AS p
                     FROM proposals
                     WHERE project_id = :project_id
                   )

                   UPDATE proposals
                   SET position = (SELECT p FROM RankedProposals WHERE proposals.id = RankedProposals.id)
                   WHERE project_id = :project_id
                 ", ['project_id' => $projectId]);
    }
}
