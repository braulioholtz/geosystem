<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Support\Facades\DB;

class GeoJsonCast implements CastsAttributes
{
    protected int $srid;

    public function __construct(int $srid = 4326)
    {
        $this->srid = $srid;
    }

    /**
     * Convert from database to Eloquent (JSON as string).
     *
     * @param $model
     * @param string $key
     * @param $value
     * @param array $attributes
     * @return null|string
     */
    public function get($model, string $key, $value, array $attributes)
    {
        if (!isset($attributes[$key])) {
            return null;
        }

        $row = DB::table($model->getTable())
            ->selectRaw("ST_AsGeoJSON({$key}) as geojson")
            ->where('id', $model->id)
            ->first();

        return $row?->geojson;
    }

    /**
     * Converts from Eloquent to the database (GeoJSON to geometry).
     * Accepts a JSON string or an array and ensures proper SRID.
     * @param $model
     * @param string $key
     * @param $value
     * @param array $attributes
     * @return array|null[]
     */
    public function set($model, string $key, $value, array $attributes)
    {
        if ($value === null) {
            return [$key => null];
        }

        // Accept arrays and safely escape single quotes for raw SQL context
        if (is_array($value)) {
            $value = json_encode($value);
        }
        if (!is_string($value)) {
            $value = (string) $value;
        }
        // escape single quotes by doubling them to avoid breaking the SQL literal
        $value = str_replace("'", "''", $value);

        return [
            $key => DB::raw("ST_SetSRID(ST_GeomFromGeoJSON('{$value}'), {$this->srid})")
        ];
    }
}
