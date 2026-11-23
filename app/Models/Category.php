<?php

namespace App\Models;

use App\Libs\Util;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;

class Category extends Model
{
    protected $table = "categories";
    public $parents = [];

    const CATEGORY_TYPE_POST = 0;
    const CATEGORY_TYPE_RECRUITMENT = 1;
    const CATEGORY_TYPE_SERVICE = 2;
    const CATEGORY_TYPE_PROFESSION = 3;

    protected $fillable = ['slug', 'name', 'type'];

    const OPTIONS_CATEGORY = [
        self::CATEGORY_TYPE_POST => 'Danh mục bài viết',
        self::CATEGORY_TYPE_RECRUITMENT => 'Danh mục tuyển dụng',
        self::CATEGORY_TYPE_SERVICE => 'Danh mục dịch vụ',
        self::CATEGORY_TYPE_PROFESSION => 'Danh mục ngành nghề',
    ];

    public function getSimpleField()
    {
        return [
            'id',
            'name',
            'slug',
            'type',
            'order_no',
            'parent_id',
            'image',
            'icon',
        ];
    }

    public function getAll($type = -1)
    {
        $lang_code = App::getLocale();
        $query = Category::select($this->getSimpleField())
            ->where('state', 1)
            ->where('lang_code', $lang_code);
        if ($type > -1) {
            $query->where('type', $type);
        }
        return $query->orderBy('type')
            ->orderBy('order_no')
            ->orderBy('name')
            ->get();
    }

    public function showCategories($categories, $parent_id = 0, $char = '')
    {
        foreach ($categories as $key => $category) {
            if ($category->parent_id == $parent_id) {
                $categories1 = $categories->firstWhere('parent_id', $parent_id);
                if ($categories1) {
                    $categories1->name = $char . $categories1->name;
                    $categories[] = $categories1;
                }

                unset($categories[$key]);
                $this->showCategories($categories, data_get($category, 'id'), '&brvbar;--- ' . $char);
            }
        }
        return $categories->values();
    }

    public static function makeListCategory($parent_id = 0, $type = -1, $selected_id = "")
    {
        $lang_code = App::getLocale();
        $query = Category::where('lang_code', $lang_code);
        if ($type > -1) {
            $query = $query->where('type', $type);
        }
        $categories = $query->orderBy('order_no')->orderBy('name')->get(['id', 'parent_id', 'name']);
        $html = "";

        $list_categories = (new self())->showCategories($categories, $parent_id);
        foreach ($list_categories as $k => $v) {
            if (is_array($selected_id)) {
                $selected = in_array($v->id, $selected_id) ? "selected" : "";
            } else {
                $selected = ($v->id == $selected_id) ? "selected" : "";
            }
            $html .= "<option value=\"$v->id\" $selected>" . $v->name . "</option>";
        }
        return $html;

    }

    public static function makeArrayListCategory($parent_id = 0, $type = -1)
    {
        $lang_code = App::getLocale();
        $query = Category::where('lang_code', $lang_code);
        if ($type > -1) {
            $query = $query->where('type', $type);
        }
        $categories = $query->orderBy('order_no')->orderBy('name')->get(['id', 'parent_id', 'name']);
        $list_categories = (new self())->showCategories($categories, $parent_id, '');
        $results = [];
        if ($list_categories) {
            foreach ($list_categories as $k => $v) {
                $results[$v->id] = $v->name;
            }
        }
        return $results;
    }

    public static function getAllMenuLink($parent_id = 0, $type = -1)
    {
        static $cached = [];
        $cache_key = __FUNCTION__ . 'categories';
        if (isset($cached[$cache_key])) {
            $categories = $cached[$cache_key];
        } else {
            $categories = (new self)->getAll(-1);;
            $cached[$cache_key] = $categories;
        }
        $result = [];
        foreach ($categories as $key => $category) {
            if ($type > -1) {
                if ($category->type != $type) {
                    continue;
                }
            }
            $v1 = [];
            if ($category->parent_id == $parent_id) {
                $v1['id'] = $category->id;
                $v1['parent_id'] = $category->parent_id;
                $v1['name'] = strip_tags($category->name);
                $v1['image'] = $category->image;
                $v1['href'] = Util::url_category($category);
                $v1['ttype'] = 'category';
                $v1['subcat'] = self::getAllMenuLink($category->id, $category->type);
                //$categories->forget($key);
                $result[$key] = $v1;
            }
        }
        return $result;
    }

    /**
     * @param int $cat_id
     * @return array breadcrumb
     */
    public function getAllParentCatArr($cat_id = 0)
    {
        $list = [];
        $i = $cat_id;
        while ($this->parents[$i] > 0) {
            $arrCat = $this->getOneLink($this->parents[$i]);
            $list[] = $arrCat;
            $i = $this->parents[$i];
        }
        return array_reverse($list);
    }

    public function getOneLink($cat_id)
    {
        $category = $this->find($cat_id);
        $result = [];
        $result['name'] = $category->name;
        $result['href'] = Util::url_category($category);
        return $result;
    }

    public function getRootCategory()
    {
        if ($this->parent_id > 0) {
            $parent_category = Category::where('state', 1)
                ->where('type', $this->type)
                ->where('id', $this->parent_id)
                ->where('state', 1)->first();
            return $parent_category->getRootCategory();
        }
        return $this;

    }

    public function getParentArray()
    {
        $list_categories = self::where('state', 1)->orderBy('order_no')->select('id', 'name', 'parent_id')->get();
        $this->parents = [];
        if ($list_categories) {
            foreach ($list_categories as $k => $v) {
                $this->parents[$v->id] = $v->parent_id;
            }
        }
        return $this->parents;
    }

    public function getAllCatStr($cat_id = 0)
    {
        $arr_cat = [];
        foreach ($this->parents as $k => $v) {
            if ($v == $cat_id) {
                $arr_cat[] = $k;
                $arr_cat[] = $this->getAllCatStr($k);
            }
        }
        return Arr::flatten($arr_cat);
    }

    public static function makeOptionColumnButton()
    {
        return [
            'edit' => [
                'route' => 'admin_category_edit',
            ],
            'delete' => [
                'route' => 'admin_category_delete',
            ]
        ];
    }

    //code dự án
    public function getSubCategory($type = Category::CATEGORY_TYPE_POST)
    {
        $lang_code = App::getLocale();
        $sub_categories = Category::where('state', 1)
            ->where('parent_id', $this->id)
            ->where('lang_code', $lang_code)
            ->where('type', $type)
            ->orderBy('order_no')
            ->orderBy('name')
            ->get();
        if (!$sub_categories->count()) {
            $sub_categories = Category::where('state', 1)
                ->where('parent_id', data_get($this, 'parent_id', 0))
                ->where('lang_code', $lang_code)
                ->where('type', $type)
                ->orderBy('order_no')
                ->orderBy('name')
                ->get();
        }
        return $sub_categories;
    }

    public function getSubCategoryService($type = Category::CATEGORY_TYPE_POST)
    {
        $lang_code = App::getLocale();
        $sub_categories = Category::where('state', 1)
            ->where('parent_id', $this->id)
            ->where('lang_code', $lang_code)
            ->where('type', $type)
            ->orderBy('order_no')
            ->orderBy('name')
            ->get();
        if (!$sub_categories->count() && data_get($this, 'parent_id')) {
            $sub_categories = Category::where('state', 1)
                ->where('parent_id', data_get($this, 'parent_id', 0))
                ->where('lang_code', $lang_code)
                ->where('type', $type)
                ->orderBy('order_no')
                ->orderBy('name')
                ->get();
        }
        return $sub_categories;
    }

    public function getCategoryPostHome($limit = 1, $limit_post = 3)
    {
        $lang_code = App::getLocale();
        $clsPost = new Post();
        $query = Category::where('at_home', 1)
            ->where('state', 1)->where('lang_code', $lang_code)
            ->where('type', Category::CATEGORY_TYPE_POST)
            ->orderBy('order_no')->orderBy('name');
        if ($limit == 1) {
            $categories = $query->first();
            if ($categories) {
                $categories->posts = $clsPost->getAllPostByCatID($categories->id, $limit_post);
            }
        } else {
            $categories = $query->limit($limit)->get();
            if ($categories) {
                foreach ($categories as $category) {
                    $category->posts = $clsPost->getAllPostByCatID($category->id, $limit_post);
                }
            }
        }
        return $categories;
    }

    public function getAllService()
    {
        $lang_code = App::getLocale();
        return Category::where('lang_code', $lang_code)
            ->where('state', 1)
            ->where('type', Category::CATEGORY_TYPE_SERVICE)
            ->where('parent_id', 0)
            ->orderBy('order_no')
            ->orderBy('name')
            ->get();
    }

}
