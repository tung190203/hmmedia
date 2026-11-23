<?php

namespace App\Http\Controllers;

use App\Libs\Util;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Support\Facades\App;

class ServiceController extends Controller
{
    public function index(Request $request, Category $category)
    {
        $lang_code = App::getLocale();
        $clsCategory = new Category();
        $clsService = new Service();
        $clsCategory->getParentArray();

        $category_children = $category->getSubCategoryService(Category::CATEGORY_TYPE_SERVICE);
        $root_category = $category->getRootCategory();

        $cat_ids = $clsCategory->getAllCatStr($category->id);
        $cat_ids[] = (int)$category->id;
        $limit = 9;

        $all_services = Service::with('category')
            ->where('state', 1)
            ->where('lang_code', $lang_code)
            ->whereIn('cat_id', $cat_ids)
            ->orderBy('order_no')
            ->orderBy('id', 'desc')
            ->paginate($limit);

        $service_grouped = [];
        foreach ($category_children as $category_child) {
            $service_grouped[$category_child->id]['services'] = $clsService->getAllServiceByCatID($category_child->id, $limit);
            $service_grouped[$category_child->id]['category']['id'] = $category_child->id;
            $service_grouped[$category_child->id]['category']['name'] = $category_child->name;
        }

        $setting = Setting::getAllSetting();
        $setting['meta_title'] = ($category->meta_title) ?: $category->name;
        $setting['meta_keys'] = ($category->meta_keys) ?: $setting['meta_keys'];
        $setting['meta_des'] = ($category->meta_des) ?: $setting['meta_des'];

        return view('service.index',
            compact(
                'category',
                'root_category',
                'category_children',
                'all_services',
                'service_grouped',
                'setting'
            )
        );
    }

    public function detail(Request $request, $slug, $id)
    {
        $clsPost = new Post();
        $service = Service::where('state', 1)->where('id', $id)->firstOrFail();

        if ($slug != $service->slug) {
            return redirect(Util::url_service($service));
        }

        $category = Category::where('id', data_get($service, 'cat_id'))->first();

        $list_latest_post = $clsPost->getListLatestPost(5);

        $category_others = Category::where('state', 1)
            ->where('type', Category::CATEGORY_TYPE_SERVICE)
            ->where('parent_id', 0)
            ->orderBy('order_no')
            ->orderBy('name')
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();

        //SEO MOZ
        $setting = Setting::getAllSetting();
        $setting['meta_title'] = ($service->meta_title) ?: $service->name;
        $setting['meta_keys'] = ($service->meta_keys) ?: $setting['meta_keys'];
        $setting['meta_des'] = ($service->meta_des) ?: $setting['meta_des'];
        $setting['og_image'] = ($service->image) ?: $setting['og_image'];

        return view('service.detail',
            compact(
                'setting',
                'service',
                'list_latest_post',
                'category_others',
                'category',
            )
        );
    }

    public function categoryDetail(Request $request, $slug)
    {
        $clsPost = new Post();

        $category = Category::where('state', 1)->where('slug', $slug)->firstOrFail();
        $list_latest_post = $clsPost->getListLatestPost(5);

        $category_others = Category::where('state', 1)
            ->where('type', Category::CATEGORY_TYPE_SERVICE)
            ->where('parent_id', 0)
            ->orderBy('order_no')
            ->orderBy('name')
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();

        //SEO MOZ
        $setting = Setting::getAllSetting();
        $setting['meta_title'] = ($category->meta_title) ?: $category->name;
        $setting['meta_keys'] = ($category->meta_keys) ?: $setting['meta_keys'];
        $setting['meta_des'] = ($category->meta_des) ?: $setting['meta_des'];
        $setting['og_image'] = ($category->image) ?: $setting['og_image'];

        return view('service.category_detail',
            compact(
                'setting',
                'category_others',
                'list_latest_post',
                'category'
            )
        );
    }
}
