<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recruitment extends Model
{

    const STATE_ARRAY = [
        0 => 'Chưa duyệt',
        1 => 'Đã duyệt',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getOtherRecruitment()
    {
        return Recruitment::where('state', 1)
            ->where('id', '<>', $this->id)
            ->limit(7)
            ->orderBy('order_no')
            ->orderBy('id', 'desc')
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
            'quantity',
            'view_num',
            'created_at'
        ];
    }

    public static function makeOptionColumnButton()
    {
        return [
            'view' => [
                'route' => 'recruitment_detail',
            ],
            'edit' => [
                'route' => 'admin_recruitment_edit',
            ],
            'clone' => [
                'route' => 'admin_recruitment_clone',
            ],
            'delete' => [
                'route' => 'admin_recruitment_delete',
            ]
        ];
    }
}
