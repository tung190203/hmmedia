<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Page extends Model
{
    public function getUrlAttribute(): string
    {
        return route('page_content', [$this->slug], false);
    }

    public static function makeListPage($selected_id = 0)
    {
        $lang_code = App::getLocale();
        $pages = Page::where('lang_code', $lang_code)->get(['id', 'name']);
        $html = "";
        foreach ($pages as $k => $v) {
            $selected = ($v->id == $selected_id) ? "selected" : "";
            $html .= "<option value=\"$v->id\" $selected>" . $v->name . "</option>";
        }
        return $html;

    }

    public function getOtherPage()
    {
        return Page::where('id', '<>', $this->id)
            ->orderBy('order_no')
            ->latest()->get();
    }

    public static function makeArrayListPage()
    {
        $lang_code = App::getLocale();
        $pages = Page::where('state', 1)->where('lang_code', $lang_code)->get(['id', 'name']);
        $results = [];
        foreach ($pages as $k => $v) {
            $results[$v->id] = $v->name;
        }
        return $results;
    }

    public static function makeOptionColumnButton()
    {
        return [
            'edit' => [
                'route' => 'admin_page_edit',
            ],
            'clone' => [
                'route' => 'admin_page_clone',
            ],
            'delete' => [
                'route' => 'admin_page_delete',
            ]
        ];
    }
}
