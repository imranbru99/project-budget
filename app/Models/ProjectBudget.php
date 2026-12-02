<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectBudget extends Model
{
    protected $table = 'project_budgets';

    protected $fillable = ['project', 'budget', 'spent', 'overrun'];

    protected $casts = ['budget' => 'decimal:2', 'spent' => 'decimal:2'];
}
