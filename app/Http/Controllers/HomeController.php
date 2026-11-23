<?php

namespace App\Http\Controllers;

use App\Libs\Http;
use App\Libs\Util;
use App\Models\Post;
use App\Models\Recruitment;
use App\Models\Service;
use App\Models\Widget;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\Page;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $clsCategory = new Category();

        $home_widgets = Widget::getAllWidgetHome();
        $list_service = $clsCategory->getAllService();
        $home_data = Setting::getSettingByKey('home_data');
        $home_data = unserialize($home_data);

        $setting = Setting::getAllSetting();

        return view('home.index',
            compact(
                'setting',
                'list_service',
                'home_data',
                'home_widgets'
            )
        );
    }

    public function page(Request $request, $slug)
    {
        $ref = $request->get('ref');
        $page = Page::where('slug', $slug)->firstOrFail();

        //SEO MOZ Cấu hình SEO
        $setting = Setting::getAllSetting();
        $setting['meta_title'] = ($page->meta_title != '') ? $page->meta_title : $page->name;
        $setting['meta_des'] = ($page->meta_des != '') ? $page->meta_des : $setting['meta_des'];
        if (!empty($page->image)) {
            $setting['og_image'] = $page->image;
        }

        return view('home.page', compact('page', 'ref', 'setting'));

    }

    public function contact(Request $request, Feedback $feedback)
    {
        $setting = Setting::getAllSetting();
        if ($request->isMethod('post')) {
            $feedback->name = $request->get('name');
            $feedback->subject = $request->get('subject');
            $feedback->email = $request->get('email');
            $feedback->content = $request->get('content');
            $feedback->type = Feedback::TYPE_FEEDBACK;
            $feedback->save();
            return redirect()->route('contact')->with('success', 'Gửi thông tin thành công!');
        }

        //SEO MOZ Cấu hình SEO
        $setting['meta_title'] = 'Liên hệ';

        return view('home.contact', compact('setting'));

    }

    public function autocomplete(Request $request)
    {
        $search = $request->get('term');

        $result = Post::where('name', 'LIKE', '%' . $search . '%')->select('name', 'price', 'image', 'id')->get();

        return response()->json($result);

    }

    public function search(Request $request)
    {
        $lang_code = App::getLocale();
        $key = $request->get('key');
        $posts = Post::where('state', 1)
            ->where('lang_code', $lang_code)
            ->where(function ($q) use ($key) {
                $q->where('slug', 'like', '%' . Str::slug($key) . '%')
                    ->orWhere('name', 'like', '%' . $key . '%')
                    ->orWhere('content', 'like', '%' . $key . '%');
            })->paginate(9)->appends(['key' => $key]);

        //SEO MOZ Cấu hình SEO
        $setting = Setting::getAllSetting();
        $setting['meta_title'] = "Tìm kiếm";

        return view('home.search', compact('setting', 'posts', 'key'));

    }

    public function siteMap(Request $request)
    {
        $lang_code = App::getLocale();
        $data = [];
        $time_cache = 1 * 24 * 60 * 60;

        //Category
        $key_categories = 'site_map_categories_' . $lang_code;
        $categories = Cache::remember($key_categories, $time_cache, function () use ($lang_code) {
            return Category::where('state', 1)
                ->whereIn('type', [Category::CATEGORY_TYPE_POST, Category::CATEGORY_TYPE_RECRUITMENT, Category::CATEGORY_TYPE_SERVICE])
                ->where('lang_code', $lang_code)
                ->select(['id', 'name', 'slug', 'updated_at'])->get();
        });
        foreach ($categories as $key_c => $category) {
            $data['category' . $key_c]['loc'] = Util::url_category($category);
            $data['category' . $key_c]['lastmod'] = $category->updated_at;
        }

        //Post
        $key_posts = 'site_map_posts_' . $lang_code;
        $posts = Cache::remember($key_posts, $time_cache, function () use ($lang_code) {
            return Post::where('state', 1)
                ->where('lang_code', $lang_code)
                ->select(['id', 'name', 'slug', 'updated_at'])->get();
        });
        foreach ($posts as $key_po => $post) {
            $data['post' . $key_po]['loc'] = Util::url_post($post);
            $data['post' . $key_po]['lastmod'] = $post->updated_at;
        }

        //Service
        $key_services = 'site_map_services_' . $lang_code;
        $services = Cache::remember($key_services, $time_cache, function () use ($lang_code) {
            return Service::where('state', 1)
                ->where('lang_code', $lang_code)
                ->select(['id', 'name', 'slug', 'updated_at'])->get();
        });
        foreach ($services as $key_po => $service) {
            $data['service' . $key_po]['loc'] = Util::url_service($service);
            $data['service' . $key_po]['lastmod'] = $service->updated_at;
        }


        //Recruitment
        $key_recruitments = 'site_map_recruitments_' . $lang_code;
        $recruitments = Cache::remember($key_recruitments, $time_cache, function () use ($lang_code) {
            return Recruitment::where('state', 1)
                ->where('lang_code', $lang_code)
                ->select(['id', 'name', 'slug', 'updated_at'])->get();
        });
        foreach ($recruitments as $key_po => $recruitment) {
            $data['recruitment' . $key_po]['loc'] = Util::url_recruitment($recruitment);
            $data['recruitment' . $key_po]['lastmod'] = $recruitment->updated_at;
        }


        $last_mod = data_get($data, 'category0.lastmod', Carbon::now());

        return response()->view('home/sitemap', compact('data', 'last_mod'))->header('Content-Type', 'text/xml');
    }

    public function requestForQuote(Request $request)
    {
        $name = trim($request->get('name'));
        $subject = trim($request->get('subject'));
        $email = trim($request->get('email'));
        $content = trim($request->get('content'));

        if (!$name) {
            return Http::responseError('Vui lòng nhập họ tên!');
        }

        if (!$email) {
            return Http::responseError('Vui lòng nhập địa chỉ email!');
        }

        if (!Util::isValidEmail($email)) {
            return Http::responseError('Vui lòng nhập địa chỉ email hợp lệ!');
        }

        if (!$subject) {
            return Http::responseError('Vui lòng nhập họ tên công ty và tên dịch vụ yêu cầu');
        }


        $feedback = new Feedback();
        $feedback->name = $name ?: 'Feedback';
        $feedback->email = $email;
        $feedback->subject = $subject;
        $feedback->content = $content;
        $feedback->type = Feedback::TYPE_REQUEST_FOR_QUOT;
        $feedback->save();

        return Http::responseMessage('Đăng ký nhận báo giá thành công!');
    }

    public function testSendMail()
    {
        $template = 'email.test';
        $data = ['name' => 'Nguyễn Đức'];
        Util::sendEmail($template, $data, 'Nguyễn Đức Test', 'huuductin1k12@gmail.com');
    }

}