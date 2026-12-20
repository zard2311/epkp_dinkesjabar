<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Severity Level Thresholds
    |--------------------------------------------------------------------------
    |
    | Used by SeverityCalculator to classify gap_ratio into severity levels.
    | gap_ratio >= critical_threshold → CRITICAL
    | gap_ratio >= warning_threshold  → WARNING
    | gap_ratio <  warning_threshold  → GOOD
    |
    */
    'severity' => [
        'critical_threshold' => 0.50,
        'warning_threshold'  => 0.20,
    ],

    /*
    |--------------------------------------------------------------------------
    | Governance Settings
    |--------------------------------------------------------------------------
    |
    | allow_empty_save: if true, verifikator can save an empty recommendation.
    |
    */
    'governance' => [
        'min_quality_score' => 2,
        'allow_empty_save'  => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Target Type Constants
    |--------------------------------------------------------------------------
    |
    | higher_is_better (1): actual >= target means success.
    | lower_is_better (2): actual <= target means success.
    |
    */
    'target_type' => [
        'higher_is_better' => 1,
        'lower_is_better'  => 2,
    ],

];
