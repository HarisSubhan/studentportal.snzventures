<?php

namespace Webkul\StudentPortal\Helpers;

use Illuminate\Support\Facades\DB;

class PipelineHelper
{
    /**
     * Get pipeline stage labels from database
     * Returns array of [code => name] for the default pipeline (ID = 1)
     */
    public static function getStageLabels(): array
    {
        try {
            $stages = DB::table('lead_pipeline_stages')
                ->where('lead_pipeline_id', 1)
                ->orderBy('sort_order')
                ->pluck('name', 'code')
                ->toArray();

            if (!empty($stages)) {
                return $stages;
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to fetch pipeline stages: ' . $e->getMessage());
        }

        // Fallback to hardcoded stages if database fails
        return [
            'new'         => 'New',
            'follow-up'   => 'Under Review',
            'prospect'    => 'Application Sent',
            'negotiation' => 'University Accepted',
            'won'         => 'Visa Processing',
            'lost'        => 'Enrolled',
            'reject'      => 'Reject',
        ];
    }

    /**
     * Get pipeline stage colors
     * Returns array of [code => color_classes]
     */
    public static function getStageColors(): array
    {
        try {
            $stages = DB::table('lead_pipeline_stages')
                ->where('lead_pipeline_id', 1)
                ->orderBy('sort_order')
                ->get(['code', 'name']);

            $colors = [];
            foreach ($stages as $stage) {
                $colors[$stage->code] = self::getColorForStage($stage->code);
            }

            if (!empty($colors)) {
                return $colors;
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to fetch pipeline stage colors: ' . $e->getMessage());
        }

        // Fallback colors
        return [
            'new'         => 'bg-slate-100 text-slate-700',
            'follow-up'   => 'bg-amber-100 text-amber-700',
            'prospect'    => 'bg-blue-100 text-blue-700',
            'negotiation' => 'bg-purple-100 text-purple-700',
            'won'         => 'bg-brand-green/10 text-brand-greenDark',
            'lost'        => 'bg-emerald-100 text-emerald-700',
            'reject'      => 'bg-red-100 text-red-700',
        ];
    }

    /**
     * Get color classes for a specific stage code
     */
    private static function getColorForStage(string $code): string
    {
        $colorMap = [
            'new'         => 'bg-slate-100 text-slate-700',
            'follow-up'   => 'bg-amber-100 text-amber-700',
            'prospect'    => 'bg-blue-100 text-blue-700',
            'negotiation' => 'bg-purple-100 text-purple-700',
            'won'         => 'bg-brand-green/10 text-brand-greenDark',
            'lost'        => 'bg-emerald-100 text-emerald-700',
            'reject'      => 'bg-red-100 text-red-700',
        ];

        return $colorMap[$code] ?? 'bg-slate-100 text-slate-700';
    }

    /**
     * Map portal status to pipeline stage code
     */
    public static function getStageCodeFromStatus(string $status): ?string
    {
        $map = [
            'new'        => 'new',
            'follow_up'  => 'follow-up',
            'prospect'   => 'prospect',
            'negotiation'=> 'negotiation',
            'won'        => 'won',
            'lost'       => 'lost',
            'rejected'   => 'reject',
        ];

        return $map[$status] ?? null;
    }
}