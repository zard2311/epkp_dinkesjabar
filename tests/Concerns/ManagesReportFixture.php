<?php

namespace Tests\Concerns;

use App\Dinkes\Assessment;
use App\Dinkes\Management;
use App\Dinkes\Performance;
use App\Http\Controllers\Dinkes\Main\AssessmentController;
use ReflectionClass;

/**
 * Backup & restore kolom performances/managements.recomendation untuk fixture report Dusk.
 */
trait ManagesReportFixture
{
    /** @var array<int, string|null> */
    protected $reportFixtureBackup = [];

    /**
     * Assessment ID yang rekomendasinya di-backup sebelum tes mutasi.
     *
     * @return int[]
     */
    protected function assessmentIdsForReportRestore()
    {
        return array_values(array_filter([
            (int) config('dusk.assessment_with_report_id'),
            (int) config('dusk.assessment_tw2_proportional_id'),
        ]));
    }

    /** @var array<int, string|null> */
    protected $reportMgmtFixtureBackup = [];

    /**
     * @return void
     */
    protected function backupReportRecommendations()
    {
        $this->reportFixtureBackup = [];
        $this->reportMgmtFixtureBackup = [];

        foreach ($this->assessmentIdsForReportRestore() as $assessmentId) {
            if ($assessmentId <= 0) {
                continue;
            }

            foreach ($this->reportPerformanceIds($assessmentId) as $performanceId) {
                $performance = Performance::find($performanceId);
                if ($performance) {
                    $this->reportFixtureBackup[$performanceId] = $performance->recomendation;
                }
            }

            foreach ($this->reportManagementIds($assessmentId) as $managementId) {
                $management = Management::find($managementId);
                if ($management) {
                    $this->reportMgmtFixtureBackup[$managementId] = $management->recomendation ?? null;
                }
            }
        }
    }

    /**
     * @return void
     */
    protected function restoreReportRecommendations()
    {
        if (!empty($this->reportFixtureBackup)) {
            foreach ($this->reportFixtureBackup as $id => $value) {
                Performance::where('id', $id)->update(['recomendation' => $value]);
            }
            $this->reportFixtureBackup = [];
        }

        if (!empty($this->reportMgmtFixtureBackup)) {
            foreach ($this->reportMgmtFixtureBackup as $id => $value) {
                Management::where('id', $id)->update(['recomendation' => $value]);
            }
            $this->reportMgmtFixtureBackup = [];
        }
    }

    /**
     * ID management Klaster 1 yang muncul di tabel report.
     *
     * @param int $assessmentId
     * @return int[]
     */
    protected function reportManagementIds($assessmentId)
    {
        $data = Assessment::with([
            'subAssessment.management.indicator',
        ])->find($assessmentId);

        if (!$data) {
            return [];
        }

        $controller = app(AssessmentController::class);
        $reflection = new ReflectionClass($controller);
        $collectRows = $reflection->getMethod('collectReportRecommendationRowsCore');
        $collectRows->setAccessible(true);
        $rows = $collectRows->invoke($controller, $data);
        $ids = [];

        foreach ($rows as $row) {
            if ($row['type'] === 'management') {
                $ids[] = (int) $row['p']->id;
            }
        }

        return $ids;
    }

    /**
     * ID performance cluster 2–5 yang muncul di tabel report.     *
     * @param int $assessmentId
     * @return int[]
     */
    protected function reportPerformanceIds($assessmentId)
    {
        $data = Assessment::with([
            'subAssessment.performance.indicator.category',
            'subAssessment.performance.indicator.subCategory',
            'subAssessment.management.indicator',
        ])->find($assessmentId);

        if (!$data) {
            return [];
        }

        $controller = app(AssessmentController::class);
        $reflection = new ReflectionClass($controller);

        $collectRows = $reflection->getMethod('collectReportRecommendationRowsCore');
        $collectRows->setAccessible(true);

        $clusterId = $reflection->getMethod('performanceClusterId');
        $clusterId->setAccessible(true);

        $rows = $collectRows->invoke($controller, $data);
        $ids = [];

        foreach ($rows as $row) {
            if ($row['type'] !== 'performance') {
                continue;
            }

            $cluster = $clusterId->invoke($controller, $row['p']);
            if ($cluster !== '' && (int) $cluster >= 2) {
                $ids[] = (int) $row['p']->id;
            }
        }

        return $ids;
    }

    /**
     * @param int[] $performanceIds
     * @return array<int, string|null>
     */
    protected function backupRecommendations(array $performanceIds)
    {
        $backup = [];

        foreach ($performanceIds as $id) {
            $performance = Performance::find($id);
            if ($performance) {
                $backup[$id] = $performance->recomendation;
            }
        }

        return $backup;
    }

    /**
     * @param int[] $performanceIds
     * @return void
     */
    protected function clearRecommendations(array $performanceIds)
    {
        if (empty($performanceIds)) {
            return;
        }

        Performance::whereIn('id', $performanceIds)->update(['recomendation' => '']);
    }

    /**
     * @param array<int, string|null> $backup
     * @return void
     */
    protected function restoreRecommendations(array $backup)
    {
        foreach ($backup as $id => $value) {
            Performance::where('id', $id)->update(['recomendation' => $value]);
        }
    }

    /**
     * Isi semua rekomendasi performance klaster 2–5 di DB agar cetak PDF/Word tidak diblokir.
     *
     * @param int $assessmentId
     * @param string $filler
     * @return void
     */
    protected function fillPerformanceRecommendationsForPrint($assessmentId, $filler = 'DUSK filler rekomendasi wajib')
    {
        $ids = $this->reportPerformanceIds($assessmentId);
        if (empty($ids)) {
            return;
        }

        Performance::whereIn('id', $ids)->update(['recomendation' => $filler]);
    }
}
