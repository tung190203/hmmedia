<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table = 'districts';
    public $timestamps = false;

    public static function getDistrictName($district_id)
    {
        $district = self::where('id', $district_id)->select('name')->first();
        return data_get($district, 'name', '');
    }


    public static function makeListDistrict($province_code, $district_code = "")
    {
        $provinces = District::where('province_code', $province_code)
            ->orderBy('order_no')->orderBy('name')
            ->get(['id', 'name', 'code', 'province_code']);

        if ($provinces->count() < 1) {
            return '';
        }

        $html = '';

        foreach ($provinces as $province) {
            $selected = ($province->code === $district_code) ? 'selected' : '';
            $value = $province->code;
            $option = $province->name;
            $html .= "<option value=\"$value\" $selected>" . $option . "</option>";
        }

        return $html;

    }
}
