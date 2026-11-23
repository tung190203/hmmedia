<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class Application extends Model
{

    const STATE_ARRAY = [
        0 => 'Chưa duyệt',
        1 => 'Đã duyệt',
        2 => 'Loại bỏ',
    ];

    public function getStateLabelAttribute(): string
    {
        switch ($this->state) {
            case 0:
                $class = 'bg-warning';
                break;
            case 1:
                $class = 'bg-success';
                break;
            default:
                $class = 'bg-danger';
                break;
        }
        if ($this->state == 0) {
            $class = 'bg-warning';
        }
        $text = self::STATE_ARRAY[$this->state] ?? 'Unknown';
        return "<span class=\"badge {$class} text-dark\">" . $text . "</span>";
    }

    public function profession()
    {
        return $this->belongsTo(Category::class, 'profession_id', 'id');
    }

    public static function makeOptionColumnButton()
    {
        return [
            'edit' => [
                'route' => 'admin_application_edit',
            ],
            'delete' => [
                'route' => 'admin_application_delete',
            ]
        ];
    }
}
