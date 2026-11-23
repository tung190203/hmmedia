<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Widget extends Model
{
    protected $table = 'widgets';

    protected function getFlagVideoAttribute()
    {
        return strpos($this->image, 'mp4') > 0;
    }

    public static function getAll()
    {
        $lang_code = App::getLocale();
        return Widget::where('lang_code', $lang_code)
            ->where('state', 1)
            ->orderBy('position')
            ->orderBy('order_no')
            ->orderBy('id', 'desc')
            ->get();
    }

    public static function getAllWidgetHome()
    {
        $widgets = self::getAll();
        $home_widgets = [];
        foreach ($widgets as $widget) {
            if ($widget->position == 'PARTNER') {
                $home_widgets['partners'][] = $widget;
            }
            if ($widget->position == 'TESTIMONIAL') {
                $home_widgets['testimonials'][] = $widget;
            }
        }
        return $home_widgets;
    }

    public static function getByPosition($position = '', $cat_id = 0)
    {
        $lang_code = App::getLocale();
        if ($position == '') {
            $widget = [];
        } else {
            $query = Widget::where('position', $position)
                ->where('lang_code', $lang_code);
            if ($cat_id > 0) {
                $query->where('cat_id', $cat_id);
            }
            return $query->orderBy('order_no')
                ->orderBy('id', 'desc')
                ->limit(30)->get();
        }
        return $widget;
    }

    public static function getOneByPosition($position = '')
    {
        $lang_code = App::getLocale();
        return Widget::where('position', $position)->where('lang_code', $lang_code)->first();
    }

    public static function makeOptionColumnButton()
    {
        return [
            'edit' => [
                'route' => 'admin_widget_edit',
            ],
            'clone' => [
                'route' => 'admin_widget_clone',
            ],
            'delete' => [
                'route' => 'admin_widget_delete',
            ]
        ];
    }
}
