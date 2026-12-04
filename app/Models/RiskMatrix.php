<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskMatrix extends Model
{
    protected $fillable = [
        'version', 'name', 'likelihood_levels', 'severity_levels', 'matrix_rules', 'is_active', 'created_by',
    ];

    protected $casts = [
        'likelihood_levels' => 'array',
        'severity_levels' => 'array',
        'matrix_rules' => 'array',
        'is_active' => 'boolean',
    ];

    public function calculateRisk(int $likelihood, int $severity): array
    {
        $score = $likelihood * $severity;
        $level = 'Low';
        foreach ($this->matrix_rules as $rule) {
            if ($score >= ($rule['min'] ?? 0) && $score <= ($rule['max'] ?? 999)) {
                $level = $rule['level'];
                break;
            }
        }
        return ['score' => $score, 'level' => $level];
    }
}
