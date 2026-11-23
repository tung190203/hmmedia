<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'provinces';
    public $timestamps = false;

    const STATE_ARRAY = [
        0 => 'Chưa duyệt',
        1 => 'Đã duyệt',
    ];

    public static function getProvinceName($province_id)
    {
        $province = self::where('id', $province_id)->select('name')->first();
        return data_get($province, 'name', '');
    }

    public static function getByProvinceCode($province_code)
    {
        return self::where('code', $province_code)->first();
    }

    public static function makeListProvince($province_code = "")
    {
        $provinces = Province::where('id', '>', 0)->orderBy('order_no')->orderBy('name')->get(['id', 'name', 'code']);

        if ($provinces->count() < 1) {
            return '';
        }

        $html = '';
        foreach ($provinces as $province) {
            $selected = ($province->code === $province_code) ? "selected" : "";
            $value = $province->code;
            $option = $province->name;
            $html .= "<option value=\"$value\" $selected>" . $option . "</option>";
        }
        return $html;
    }

    public static function makeOptionColumnButton()
    {
        return [
            'edit' => [
                'route' => 'admin_province_edit',
            ],
            'delete' => [
                'route' => 'admin_province_delete',
            ]
        ];
    }
}
