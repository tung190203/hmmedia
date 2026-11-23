<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Service extends Model
{

    const STATE_ARRAY = [
        0 => 'Chưa duyệt',
        1 => 'Đã duyệt'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getOtherService($limit)
    {
        return Service::with('category')
            ->select($this->getSimpleField())
            ->where('id', '<>', $this->id)
            ->where('cat_id', $this->cat_id)
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getListServiceHot($limit = 20)
    {
        $lang_code = App::getLocale();
        return Service::with('category')->select($this->getSimpleField())
            ->where('lang_code', $lang_code)
            ->where('state', 1)
            ->where('is_hot', 1)
            ->orderBy('order_no')
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getSimpleField()
    {
        return [
            'id',
            'name',
            'slug',
            'cat_id',
            'order_no',
            'sapo',
            'image',
            'view_num',
            'image_popup',
            'url',
            'video_id',
            'created_at'
        ];
    }

    public function getAllServiceByCatID($cat_id = 0, $limit = 5)
    {
        $lang_code = App::getLocale();
        $clsCategory = new Category();
        $clsCategory->getParentArray();
        $cat_ids = $clsCategory->getAllCatStr($cat_id);
        $cat_ids[] = (int)$cat_id;
        return Service::with('category')
            ->select($this->getSimpleField())
            ->where('state', 1)
            ->where('lang_code', $lang_code)
            ->whereIn('cat_id', $cat_ids)
            ->orderBy('order_no')
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    public static function makeOptionColumnButton()
    {
        return [
            'view' => [
                'route' => 'service_detail',
            ],
            'edit' => [
                'route' => 'admin_service_edit',
            ],
            'clone' => [
                'route' => 'admin_service_clone',
            ],
            'delete' => [
                'route' => 'admin_service_delete',
            ]
        ];
    }
}
