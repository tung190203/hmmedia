<?php

namespace App\Http\Controllers;

use App\Libs\Util;
use App\Models\Post;
use App\Models\Widget;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Support\Facades\App;

class PostController extends Controller
{
    public function index(Request $request, Category $category)
    {
        $lang_code = App::getLocale();
        $clsCategory = new Category();
        $clsPost = new Post();
        $clsCategory->getParentArray();
        $limit = 12;

        $all_posts = Post::with('category')
            ->where('state', 1)
            ->where('lang_code', $lang_code)
            ->orderBy('order_no')
            ->orderBy('id', 'desc')
            ->paginate($limit);

        $category_children = $category->getSubCategory();
        $post_grouped = [];
        foreach ($category_children as $category_child) {
            $post_grouped[$category_child->id]['posts'] = $clsPost->getAllPostByCatID($category_child->id, $limit);
            $post_grouped[$category_child->id]['category']['id'] = $category_child->id;
            $post_grouped[$category_child->id]['category']['name'] = $category_child->name;

        }

        $setting = Setting::getAllSetting();
        $setting['meta_title'] = ($category->meta_title) ?: $category->name;
        $setting['meta_keys'] = ($category->meta_keys) ?: $setting['meta_keys'];
        $setting['meta_des'] = ($category->meta_des) ?: $setting['meta_des'];

        return view('post.index',
            compact(
                'category',
                'all_posts',
                'post_grouped',
                'setting'
            )
        );
    }

    public function detail(Request $request, $slug, $id)
    {
        $clsPost = new Post();
        $post = Post::where('state', 1)->where('id', $id)->firstOrFail();

        if ($slug != $post->slug) {
            return redirect(Util::url_post($post));
        }

        $category = Category::where('id', data_get($post, 'cat_id'))->first();
        $other_posts = $post->getOtherPost(3);
        $list_latest_post = $clsPost->getListLatestPost(5);

        $post->increment('view_num');

        //SEO MOZ
        $setting = Setting::getAllSetting();
        $setting['meta_title'] = ($post->meta_title) ?: $post->name;
        $setting['meta_keys'] = ($post->meta_keys) ?: $setting['meta_keys'];
        $setting['meta_des'] = ($post->meta_des) ?: $setting['meta_des'];
        $setting['og_image'] = ($post->image) ?: $setting['og_image'];

        return view('post.detail',
            compact(
                'setting',
                'post',
                'category',
                'list_latest_post',
                'other_posts'
            )
        );
    }
}
