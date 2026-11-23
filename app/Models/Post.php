<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class Post extends Model
{
    use SoftDeletes;

    const STATE_ARRAY = [
        0 => 'Chưa duyệt',
        1 => 'Đã duyệt',
        2 => 'Đã xóa',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getOtherPost($limit)
    {
        return Post::with('category')
            ->select($this->getSimpleField())
            ->where('id', '<>', $this->id)
            ->where('cat_id', $this->cat_id)
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getListPostHot($limit)
    {
        $lang_code = App::getLocale();
        return Post::with('category')->select($this->getSimpleField())
            ->where('lang_code', $lang_code)
            ->where('state', 1)
            ->where('is_hot', 1)
            ->limit($limit)
            ->get();
    }

    public function getListLatestPost($limit)
    {
        $lang_code = App::getLocale();
        return Post::with('category')
            ->select($this->getSimpleField())
            ->where('lang_code', $lang_code)
            ->where('state', 1)
            ->limit($limit)
            ->orderBy('id', 'desc')
            ->get();
    }

    public function getListRandomPost($limit)
    {
        $lang_code = App::getLocale();
        return Post::with('category')
            ->select($this->getSimpleField())
            ->where('lang_code', $lang_code)
            ->where('state', 1)
            ->inRandomOrder()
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
            'created_at'
        ];
    }

    public function getAllPostByCatID($cat_id = 0, $limit = 5)
    {
        $lang_code = App::getLocale();
        $clsCategory = new Category();
        $clsCategory->getParentArray();
        $cat_ids = $clsCategory->getAllCatStr($cat_id);
        $cat_ids[] = (int)$cat_id;
        return Post::with('category')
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
                'route' => 'post_detail',
            ],
            'edit' => [
                'route' => 'admin_post_edit',
            ],
            'clone' => [
                'route' => 'admin_post_clone',
            ],
            'delete' => [
                'route' => 'admin_post_delete',
            ]
        ];
    }
}
