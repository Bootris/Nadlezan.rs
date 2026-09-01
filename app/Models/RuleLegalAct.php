<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class RuleLegalAct extends Pivot
{
    protected $table = 'jurisdiction_rule_legal_act';

    public $incrementing = true;

    protected $guarded = [];
}
