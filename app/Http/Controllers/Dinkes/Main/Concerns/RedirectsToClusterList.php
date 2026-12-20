<?php

namespace App\Http\Controllers\Dinkes\Main\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

trait RedirectsToClusterList
{
    protected function clusterListFilters(Request $request): array
    {
        $search = $request->input('return_search');
        $statusFilter = $request->input('return_status_filter');

        if (($search === null || $search === '') && ($statusFilter === null || $statusFilter === '')) {
            $referer = $request->headers->get('referer');
            if ($referer) {
                $queryString = parse_url($referer, PHP_URL_QUERY);
                if ($queryString) {
                    parse_str($queryString, $params);
                    $search = $search ?: ($params['search'] ?? null);
                    $statusFilter = $statusFilter ?: ($params['status_filter'] ?? null);
                }
            }
        }

        if ($search === null || $search === '') {
            $search = $request->query('search');
        }
        if ($statusFilter === null || $statusFilter === '') {
            $statusFilter = $request->query('status_filter');
        }

        return array_filter([
            'search' => $search,
            'status_filter' => $statusFilter,
        ], static function ($value) {
            return $value !== null && $value !== '';
        });
    }

    protected function clusterListUrl(
        Request $request,
        string $routeName,
        $routeParam,
        ?string $tag = null
    ): string {
        $query = $this->clusterListFilters($request);

        $fragment = '';
        $tag = $tag ?? $request->input('tag', $request->query('tag'));
        if ($tag !== null && $tag !== '') {
            $fragment = (strpos($tag, '#') === 0) ? $tag : '#' . ltrim($tag, '#');
        }

        $url = route($routeName, $routeParam);
        if ($query !== []) {
            $url .= '?' . http_build_query($query);
        }

        return $url . $fragment;
    }

    protected function redirectToPerformanceCluster(Request $request, $partId = null, ?string $tag = null)
    {
        $partId = $partId ?? $request->input('part_id');

        return redirect()->to(
            $this->clusterListUrl(
                $request,
                'admin.main.performance.index',
                Crypt::encryptString((string) $partId),
                $tag
            )
        );
    }

    protected function redirectToManagementCluster(Request $request, $saId = null, ?string $tag = null)
    {
        if ($saId === null) {
            $saId = $request->input('return_sa_id', $request->input('sa_id'));
            try {
                $saId = Crypt::decryptString($saId);
            } catch (\Throwable $e) {
                // already plain numeric id
            }
        }

        return redirect()->to(
            $this->clusterListUrl(
                $request,
                'admin.main.management.index',
                Crypt::encryptString((string) $saId),
                $tag
            )
        );
    }
}
