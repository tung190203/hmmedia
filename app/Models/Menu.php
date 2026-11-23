<?php

namespace App\Models;

use App\Libs\Util;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Menu extends Model
{
    protected $table = 'menus';

    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id', 'id');
    }

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function showMenus($menus, $parent_id = 0, $char = '')
    {
        foreach ($menus as $key => $menu) {
            if ($menu->parent_id == $parent_id) {
                $menu1 = $menus->firstWhere('parent_id', $parent_id);
                if ($menu1) {
                    $menu1->name = $char . $menu1->name;
                    $menus[] = $menu1;
                }
                unset($menus[$key]);
                $this->showMenus($menus, $menu->id, '&brvbar;--- ' . $char);
            }
        }
        return $menus->values();
    }

    public static function makeListMenu($parent_id = 0, $type = 'main', $selected_id = "")
    {
        $lang_code = App::getLocale();
        $query = Menu::where('lang_code', $lang_code)->where('type', $type);
        $list_menu = $query->get(['id', 'parent_id', 'name']);
        $menus = (new self())->showMenus($list_menu, $parent_id);
        $html = "";

        foreach ($menus as $key => $value) {
            $selected = ($value->id == $selected_id) ? "selected" : "";
            $html .= "<option value=\"$value->id\" $selected>" . $value->name . "</option>";
        }
        return $html;
    }

    public static function getAllMenuLink($type = 'main', $parent_id = 0)
    {
        static $cached = [];
        $cache_key = __FUNCTION__ . 'menu';
        if (isset($cached[$cache_key])) {
            $menus = $cached[$cache_key];
        } else {
            $lang_code = App::getLocale();
            $menus = Menu::with(['category', 'page'])
                ->where('lang_code', $lang_code)
                ->where('state', 1)
                ->orderBy('order_no')
                ->get();
            $cached[$cache_key] = $menus;
        }

        $results = [];
        foreach ($menus as $key => $menu) {
            if ($menu->type != $type) {
                continue;
            }
            $v1 = [];
            if ($menu->parent_id == $parent_id) {
                $v1['name'] = $menu->name;
                $v1['menu_id'] = $menu->id;
                $v1['is_mega'] = $menu->is_mega;
                $v1['open_in_new_tab'] = $menu->open_in_new_tab;
                if ($menu->page_id > 0) {
                    $page = $menu->page;
                    $v1['href'] = Util::url_page($page);
                    $v1['ttype'] = 'page';
                    $sub_menu = self::getAllMenuLink($type, $menu->id);
                    $v1['subcat'] = $sub_menu;
                } else {
                    if ($menu->cat_id > 0) {
                        $category = $menu->category;
                        $v1['href'] = Util::url_category($category);
                        $v1['ttype'] = 'category';
                        $sub1 = (new Category())->getAllMenuLink($menu->cat_id, -1);
                        $sub2 = self::getAllMenuLink($type, $menu->id);
                        $v1['subcat'] = array_merge($sub1, $sub2);
                    } else {
                        $v1['href'] = ($menu->custom_link != "") ? $menu->custom_link : route('home_page');
                        $v1['ttype'] = 'custom_link';
                        if ((strpos($v1['href'], 'http://') === false && strpos($v1['href'], 'https://') === false) && $v1['href'] != '#!') {
                            $v1['href'] = route('home_page') . '/' . $v1['href'];
                        }
                        $v1['subcat'] = self::getAllMenuLink($type, $menu->id);
                    }
                }
                $results[$key] = $v1;
            }
        }
        return $results;
    }
}
