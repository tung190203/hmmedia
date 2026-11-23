<?php

namespace App\Http\Controllers;

use App\Libs\Http;
use App\Libs\Util;
use App\Models\Application;
use App\Models\Recruitment;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;

class RecruitmentController extends Controller
{
    public function index(Request $request, $category)
    {
        $lang_code = App::getLocale();

        $paginate = 6;
        $recruitments = Recruitment::where('state', 1)
            ->where('lang_code', $lang_code)
            ->where('cat_id', $category->id)
            ->orderBy('order_no')
            ->orderBy('id', 'desc')
            ->paginate($paginate);

        $setting = Setting::getAllSetting();
        $setting['meta_title'] = ($category->meta_title) ?: $category->name;
        $setting['meta_keys'] = ($category->meta_keys) ?: $setting['meta_keys'];
        $setting['meta_des'] = ($category->meta_des) ?: $setting['meta_des'];

        return view('recruitment.index',
            compact(
                'category',
                'recruitments',
                'setting'
            )
        );
    }

    public function detail(Request $request, $slug = '', $id = 1)
    {
        $recruitment = Recruitment::where('state', 1)->where('id', $id)->firstOrFail();

        if ($slug != $recruitment->slug) {
            return redirect(Util::url_recruitment($recruitment));
        }

        $category = Category::where('id', data_get($recruitment, 'cat_id'))->first();
        $recruitment_others = $recruitment->getOtherRecruitment();
        $options['profession'] = Category::makeListCategory(0, Category::CATEGORY_TYPE_PROFESSION);
        //$recruitment->increment('view_num');

        //SEO MOZ
        $setting = Setting::getAllSetting();
        $setting['meta_title'] = ($recruitment->meta_title) ?: $recruitment->name;
        $setting['meta_keys'] = ($recruitment->meta_keys) ?: $setting['meta_keys'];
        $setting['meta_des'] = ($recruitment->meta_des) ?: $setting['meta_des'];
        $setting['og_image'] = ($recruitment->image) ?: $setting['og_image'];

        return view('recruitment.detail',
            compact(
                'setting',
                'recruitment',
                'recruitment_others',
                'options',
                'category',
            )
        );
    }

    public function application(Request $request)
    {
        $lang_code = App::getLocale();
        $name = trim($request->get('name'));
        $email = trim($request->get('email'));
        $phone = trim($request->get('phone'));
        $profession_id = trim($request->get('profession_id'));
        $content = trim($request->get('content'));
        $file_name = '';

        if (!$name) {
            return Http::responseError('Vui lòng nhập họ tên!');
        }

        if (!$email) {
            return Http::responseError('Vui lòng nhập địa chỉ email!');
        }

        if (!Util::isValidEmail($email)) {
            return Http::responseError('Vui lòng nhập chính xác địa chỉ email!');
        }

        if (!$phone) {
            return Http::responseError('Vui lòng nhập số điện thoại!');
        }

        if (!Util::validatePhoneNumber($phone)) {
            return Http::responseError('Vui lòng nhập chính xác số điện thoại!');
        }

        if ($request->hasFile('cv_file')) {
            $cv_file = $request->cv_file;
            $file_extension = $cv_file->getMimeType();
            if (!in_array($file_extension, ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])) {
                return Http::responseError('File CV không hợp lệ, Vui lòng tải file pdf, doc, docx');
            }
            if ($cv_file->getSize() > 3 * 1048 * 1000) {
                return Http::responseError('Vui lòng upload file CV có dung lượng < 3M');
            }

            $file_name = Str::slug($name) . '_cv_' . date('dmY') . '.' . $cv_file->getClientOriginalExtension();

            $cv_file->move('uploads/cv', $file_name);
        }

        $application = new Application();
        $application->name = $name;
        $application->email = $email;
        $application->phone = $phone;
        $application->profession_id = $profession_id;
        $application->content = $content;
        $application->cv = $file_name;
        $application->save();

        return Http::responseMessage(__('Ứng tuyển thành công. Chúng tôi sẽ liên lạc lại với bạn trong vòng 24h'));
    }
}
