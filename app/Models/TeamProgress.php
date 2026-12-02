<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamProgress extends Model
{
    protected $table = 'team_progresses';

    protected $fillable = ['person', 'week_of', 'percent', 'standup'];

    protected $casts = ['week_of' => 'date'];
}
