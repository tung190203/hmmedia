<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class SlugController extends Controller
{
    public function index(Request $request, $slug)
    {
        $category = Category::where('state', 1)->where('slug', $slug)->firstOrFail();

        $type = $category->type;

        switch ($type) {
            case Category::CATEGORY_TYPE_POST:
                $controller = new PostController();
                return $controller->index($request, $category);
            case Category::CATEGORY_TYPE_RECRUITMENT:
                $controller = new RecruitmentController();
                return $controller->index($request, $category);
            case Category::CATEGORY_TYPE_SERVICE:
                $controller = new ServiceController();
                return $controller->index($request, $category);
            default :
                return view('errors.404');
        }
    }

    public function detail(Request $request, $slug_cat, $slug)
    {
        $category = Category::where('state', 1)->where('slug', $slug_cat)->firstOrFail();

        $type = $category->type;

        switch ($type) {
            case Category::CATEGORY_TYPE_POST:
                $controller = new PostController();
                return $controller->detail($request, $slug);
                break;
            case Category::CATEGORY_TYPE_RECRUITMENT:
                $controller = new ProductController();
                return $controller->detail($request, $slug);
                break;
            default :
                return view('errors.404');
        }
    }
}
