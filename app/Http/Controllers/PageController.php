<?php

namespace App\Http\Controllers;

use App\Libs\Util;
use App\Models\Post;
use App\Models\Widget;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Support\Facades\App;

class PageController extends Controller
{
    public function display($slug,Request $request)
    {
        $slugs_list = [
            'doi-ngu'       => 'hmg_member_profiles',
            'ho-so-nang-luc'    => 'hmg_capacity_profiles'
        ];
        if (array_key_exists($slug,$slugs_list)){
            $page =  $slugs_list[$slug];
            $data =  $this->$page();
            $data['page_url']      = '/page/'.$slug;
            return view('page.detail',
                compact(
                    'data'
                )
            );
        }else{
            return false;
        }
    }

    function hmg_member_profiles(){
        $profile_folder = url('/uploads/hmg-profile');
        $corporate_personnel_list = [];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/1.png',
            'text_1'    => 'Trương Quang Minh',
            'text_2'    => 'CEO',
        ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/2.png',
            'text_1'    => 'Trương Văn Thắng',
            'text_2'    => 'Co-Founder/<br>Strategy Director',
        ];

        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/18.png',
            'text_1'    => 'Long Nguyễn',
            'text_2'    => 'Co-Founder',
        ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/19.png',
            'text_1'    => 'Hương Nguyễn',
            'text_2'    => 'Business Director',
        ];

        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/3.png',
            'text_1'    => 'Nguyễn Ngọc Ánh',
            'text_2'    => 'Vice Director',
        ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/4.png',
            'text_1'    => 'Nguyễn Phan Huy',
            'text_2'    => 'CTO',
        ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/5.png',
            'text_1'    => 'Nguyễn Thị Thảo',
            'text_2'    => 'Account Director',
        ];
        // $corporate_personnel_list[1][] = [
        //     'img'       => $profile_folder.'/6.png',
        //     'text_1'    => 'Ngô Anh Kiên',
        //     'text_2'    => '3D Developer',
        // ];
        // $corporate_personnel_list[1][] = [
        //     'img'       => $profile_folder.'/8.png',
        //     'text_1'    => 'Trần Tùng Lâm',
        //     'text_2'    => '3D Developer',
        // ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/9.png',
            'text_1'    => 'Ngô Hồng Ánh',
            'text_2'    => 'Account Associate',
        ];
        // $corporate_personnel_list[1][] = [
        //     'img'       => $profile_folder.'/10.png',
        //     'text_1'    => 'Đoàn Thái Bình',
        //     'text_2'    => 'Account Associate',
        // ];
        // $corporate_personnel_list[1][] = [
        //     'img'       => $profile_folder.'/11.png',
        //     'text_1'    => 'Nguyễn Thuý Quỳnh',
        //     'text_2'    => 'Account Associate',
        // ];
        // $corporate_personnel_list[1][] = [
        //     'img'       => $profile_folder.'/12.png',
        //     'text_1'    => 'Lê Nguyệt Anh',
        //     'text_2'    => 'Account Associate',
        // ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/13.png',
            'text_1'    => 'Hoàng Tường Vi',
            'text_2'    => 'Account Associate',
        ];
        // $corporate_personnel_list[1][] = [
        //     'img'       => $profile_folder.'/14.png',
        //     'text_1'    => 'Vũ Đặng Thuỳ Linh',
        //     'text_2'    => 'Account Associate',
        // ];
        // $corporate_personnel_list[1][] = [
        //     'img'       => $profile_folder.'/15.png',
        //     'text_1'    => 'Trần Minh Thu',
        //     'text_2'    => 'Account Associate',
        // ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/16.png',
            'text_1'    => 'Phùng Thị Tuyết Trinh',
            'text_2'    => 'Account Associate',
        ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/20.png',
            'text_1'    => 'Nguyễn Việt Anh',
            'text_2'    => 'Account Associate',
        ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/21.jpg',
            'text_1'    => 'Nguyễn Ngọc Diệp',
            'text_2'    => 'Account Associate',
        ];
        $corporate_personnel_list[1][] = [
            'img'       => $profile_folder.'/22.jpg',
            'text_1'    => 'Nguyễn Thị Hương Giang',
            'text_2'    => 'Account Associate',
        ];

        $data = [
            'page_title'                => 'Đội ngũ',
            'page_style'                => 1,
            'page_content_twig'         => 'corporate_personnel',
            'corporate_personnel_list'  => $corporate_personnel_list
        ];
        return $data;
    }

    function hmg_capacity_profiles(){
        // $corporate_personnel_list = [];
        $data = [
            'page_title'                => 'Hồ sơ năng lực',
            'page_style'                => 2,
            'page_content_twig'         => 'capacity_profiles',

            'hm'                    => [
                'logo' => '/uploads/hmg-profile/ho-so-nang-luc/hm.png',
                'text_1' => 'Được thành lập từ năm 2015, là một trong những agency hàng đầu trong lĩnh vực Marketing. Chúng tôi cung cấp chiến lược và các giải pháp đổi mới đáp ứng tốt nhất nhu cầu, đem lại giá trị và hơn thế nữa cho từng doanh nghiệp.',
                // 'file'              => 'https://drive.google.com/file/d/1SGxYkZwYe1Ze-VLvnBpr98xNZvR__9Ar/view?usp=sharing'
                // 'file'              => 'https://drive.google.com/file/d/1jbW1sNGgmp-XB8qY1RoleiywFzm9gNKj/view'
                // 'file'              => 'https://drive.google.com/file/d/1LtykG7kAtlfiTZwIkvjUNw8vVdFhT64q/view?usp=sharing'
                // 'file'              => 'https://drive.google.com/file/d/1btp7qqTGoBNxlJp0kNX8-z9ZidO7rNI_/view?usp=share_link'
                // 'file'              => 'https://drive.google.com/file/d/1FaDoLPWvxrYIy-_1Bu9L749600tXgQgX/view'
                // 'file'              => 'https://drive.google.com/file/d/1mmrfWi_ROsfVpmnqEEge2SqCTcIzOfOO/view'
                // 'file'              => 'https://drive.google.com/file/d/1DAk6HwEpIwHP1ROcGoFhZLkSwn8kZeRf/view'
                // 'file'              => 'https://drive.google.com/file/d/1slBO4LClRcqHRnlQthLBxmXUY45HMKQX/view?usp=sharing'
                'file'              => 'https://drive.google.com/file/d/15VK0BfwDWe5_melri4FdLPJn3pN8o9Cr/view?usp=sharing'
            ],
            'vrplus'                    => [
                'logo' => '/uploads/hmg-profile/ho-so-nang-luc/vrplus.png',
                'text_1' => 'Được thành lập từ 2016, VR PLUS là một trong những Creative Agency tiên phong trong lĩnh vực nghiên cứu và cung cấp các giải pháp thực tế ảo, công nghệ 360 và thực tế ảo tăng cường (AR). Chúng tôi sản xuất các nội dung 3D & 360, đồng thời tư vấn tích hợp những công nghệ trải nghiệm này trên các nền tảng khác nhau, trong các giải pháp & chiến lược marketing tổng thể của mọi thương hiệu.',
                // 'file_1'              => 'https://drive.google.com/file/d/1GPPj1C2u_BhvUIcxa8HDsFFOo_qif5Gt/view?usp=sharing',
                // 'file_2'              => 'https://drive.google.com/file/d/1JAKaDWX3XpAs740zyXWwAQVI1tl-UVUc/view?usp=drive_link',
                'file_2'              => ' https://drive.google.com/file/d/1b6VQ1jwY0hTMhG_N4eTK3c9tbGmeDaHA/view?usp=sharing',
            ],           
            'arplus'                    => [
                'logo' => '/uploads/hmg-profile/ho-so-nang-luc/arplus.png',
                'text_1' => 'AR+ tự hào là một trong những Agency đầu tiên triển khai ứng dụng công nghệ AR tại Việt Nam. Với đội ngũ chuyên gia hàng đầu, chúng tôi luôn không ngừng sáng tạo, đổi mới và thích ứng để khai phá mọi tiềm năng của công nghệ, cung cấp các giải pháp AR phù hợp với các chiến lược marketing, branding, sales,... trong mọi lĩnh vực.',
                // 'file'              => 'https://drive.google.com/file/d/1SGxYkZwYe1Ze-VLvnBpr98xNZvR__9Ar/view?usp=sharing'
                // 'file'              => 'https://drive.google.com/file/d/1jbW1sNGgmp-XB8qY1RoleiywFzm9gNKj/view'
                // 'file_1'              => 'https://drive.google.com/file/d/1GPPj1C2u_BhvUIcxa8HDsFFOo_qif5Gt/view?usp=sharing',
                // 'file_1'              => 'https://drive.google.com/file/d/1aeyGzpS3EL7aQxY5yvQ6sNxfL_DXB_Ds/view',
                'file_1'              => 'https://drive.google.com/file/d/1UDHjN3ERbZhCqPBdqBPg6TJUbFrXUDtA/view?usp=sharing',
            ]
            // 'corporate_personnel_list'  => $corporate_personnel_list
        ];
        return $data;
    }
}
