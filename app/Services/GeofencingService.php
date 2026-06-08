<?php

namespace App\Services;

use App\Exceptions\GeofenceViolationException;
use App\Models\Market;

class GeofencingService
{
    /**
     * Check if a GPS point falls inside a market's GeoJSON boundary polygon.
     *
     * @throws GeofenceViolationException
     */
    public function assertPointInMarket(float $lat, float $lng, Market $market): void
    {
        if (! $this->isPointInMarket($lat, $lng, $market)) {
            throw new GeofenceViolationException(
                "GPS coordinates ({$lat}, {$lng}) are outside the boundary of market '{$market->name}'."
            );
        }
    }

    public function isPointInMarket(float $lat, float $lng, Market $market): bool
    {
        if (! $market->boundary_geojson) {
            return true; // No boundary set — allow all
        }

        $geojson = json_decode($market->boundary_geojson, true);

        if (! $geojson) {
            return true;
        }

        $coordinates = $this->extractPolygonCoordinates($geojson);

        if (empty($coordinates)) {
            return true;
        }

        // GeoJSON uses [lng, lat] order
        return $this->pointInPolygon($lng, $lat, $coordinates);
    }

    /**
     * Ray-casting point-in-polygon algorithm.
     * $polygon is array of [lng, lat] pairs.
     */
    private function pointInPolygon(float $x, float $y, array $polygon): bool
    {
        $inside = false;
        $n      = count($polygon);

        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $xi = $polygon[$i][0];
            $yi = $polygon[$i][1];
            $xj = $polygon[$j][0];
            $yj = $polygon[$j][1];

            $intersect = (($yi > $y) !== ($yj > $y))
                && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);

            if ($intersect) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }

    /**
     * Extract the outer ring coordinates from a GeoJSON Polygon or Feature.
     */
    private function extractPolygonCoordinates(array $geojson): array
    {
        $type = $geojson['type'] ?? null;

        if ($type === 'Feature') {
            return $this->extractPolygonCoordinates($geojson['geometry'] ?? []);
        }

        if ($type === 'Polygon') {
            return $geojson['coordinates'][0] ?? [];
        }

        if ($type === 'MultiPolygon') {
            return $geojson['coordinates'][0][0] ?? [];
        }

        return [];
    }

    /**
     * Validate that a GeoJSON string is a valid polygon with at least 4 points.
     */
    public function validateBoundary(string $geojson): bool
    {
        $decoded = json_decode($geojson, true);

        if (! $decoded) {
            return false;
        }

        $coords = $this->extractPolygonCoordinates($decoded);

        return count($coords) >= 4;
    }
}
