<?php

Route::middleware(['auth'])->prefix('backend')->group(function () {

    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('home_admin');

    Route::prefix('user')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin_user');
        Route::post('save/{user?}', [App\Http\Controllers\Admin\UserController::class, 'save'])->name('admin_user_save');
        Route::get('create', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin_user_create');
        Route::get('edit/{user}', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin_user_edit');
        Route::get('delete/{user}', [App\Http\Controllers\Admin\UserController::class, 'delete'])->name('admin_user_delete');
    });

    Route::prefix('category')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('admin_category');
        Route::post('/', [App\Http\Controllers\Admin\CategoryController::class, 'saveDataIndex'])->name('admin_category_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('admin_category_create');
        Route::get('edit/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('admin_category_edit');
        Route::post('save/{category?}', [App\Http\Controllers\Admin\CategoryController::class, 'save'])->name('admin_category_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'delete'])->name('admin_category_delete');
        Route::post('delete-check-box', [App\Http\Controllers\Admin\CategoryController::class, 'deleteCheckBox'])->name('admin_category_delete_checkbox');
        Route::post('find', [App\Http\Controllers\Admin\CategoryController::class, 'find'])->name('admin_category_find');
    });

    Route::prefix('post')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\PostController::class, 'index'])->name('admin_post');
        Route::post('/', [App\Http\Controllers\Admin\PostController::class, 'saveDataIndex'])->name('admin_post_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\PostController::class, 'edit'])->name('admin_post_create');
        Route::get('edit/{post}', [App\Http\Controllers\Admin\PostController::class, 'edit'])->name('admin_post_edit');
        Route::post('save/{post?}', [App\Http\Controllers\Admin\PostController::class, 'save'])->name('admin_post_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\PostController::class, 'delete'])->name('admin_post_delete');
        Route::get('clone/{post}', [App\Http\Controllers\Admin\PostController::class, 'clone'])->name('admin_post_clone');
        Route::post('delete-check-box', [App\Http\Controllers\Admin\PostController::class, 'deleteCheckBox'])->name('admin_post_delete_checkbox');
        Route::get('restore/{id}', [App\Http\Controllers\Admin\PostController::class, 'restore'])->name('admin_post_restore');
        Route::get('force-delete/{id}', [App\Http\Controllers\Admin\PostController::class, 'forceDelete'])->name('admin_post_force_delete');
    });

    Route::prefix('recruitment')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\RecruitmentController::class, 'index'])->name('admin_recruitment');
        Route::post('/', [App\Http\Controllers\Admin\RecruitmentController::class, 'saveDataIndex'])->name('admin_recruitment_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\RecruitmentController::class, 'edit'])->name('admin_recruitment_create');
        Route::get('edit/{recruitment}', [App\Http\Controllers\Admin\RecruitmentController::class, 'edit'])->name('admin_recruitment_edit');
        Route::post('save/{recruitment?}', [App\Http\Controllers\Admin\RecruitmentController::class, 'save'])->name('admin_recruitment_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\RecruitmentController::class, 'delete'])->name('admin_recruitment_delete');
        Route::get('clone/{recruitment}', [App\Http\Controllers\Admin\RecruitmentController::class, 'clone'])->name('admin_recruitment_clone');
        Route::post('delete-check-box', [App\Http\Controllers\Admin\RecruitmentController::class, 'deleteCheckBox'])->name('admin_recruitment_delete_checkbox');
    });

    Route::prefix('application')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ApplicationController::class, 'index'])->name('admin_application');
        Route::post('/', [App\Http\Controllers\Admin\ApplicationController::class, 'saveDataIndex'])->name('admin_application_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\ApplicationController::class, 'edit'])->name('admin_application_create');
        Route::get('edit/{application}', [App\Http\Controllers\Admin\ApplicationController::class, 'edit'])->name('admin_application_edit');
        Route::post('save/{application?}', [App\Http\Controllers\Admin\ApplicationController::class, 'save'])->name('admin_application_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\ApplicationController::class, 'delete'])->name('admin_application_delete');
    });

    Route::prefix('service')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ServiceController::class, 'index'])->name('admin_service');
        Route::post('/', [App\Http\Controllers\Admin\ServiceController::class, 'saveDataIndex'])->name('admin_service_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\ServiceController::class, 'edit'])->name('admin_service_create');
        Route::get('edit/{service}', [App\Http\Controllers\Admin\ServiceController::class, 'edit'])->name('admin_service_edit');
        Route::post('save/{service?}', [App\Http\Controllers\Admin\ServiceController::class, 'save'])->name('admin_service_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\ServiceController::class, 'delete'])->name('admin_service_delete');
        Route::get('clone/{service}', [App\Http\Controllers\Admin\ServiceController::class, 'clone'])->name('admin_service_clone');
        Route::post('delete-check-box', [App\Http\Controllers\Admin\ServiceController::class, 'deleteCheckBox'])->name('admin_service_delete_checkbox');
    });

//    Route::prefix('page')->group(function () {
//        Route::get('/', [App\Http\Controllers\Admin\PageController::class, 'index'])->name('admin_page');
//        Route::post('/', [App\Http\Controllers\Admin\PageController::class, 'saveDataIndex'])->name('admin_page_save_data_index');
//        Route::get('create', [App\Http\Controllers\Admin\PageController::class, 'edit'])->name('admin_page_create');
//        Route::get('edit/{page}', [App\Http\Controllers\Admin\PageController::class, 'edit'])->name('admin_page_edit');
//        Route::post('save/{page?}', [App\Http\Controllers\Admin\PageController::class, 'save'])->name('admin_page_save');
//        Route::get('delete/{id}', [App\Http\Controllers\Admin\PageController::class, 'delete'])->name('admin_page_delete');
//        Route::get('clone/{page}', [App\Http\Controllers\Admin\PageController::class, 'clone'])->name('admin_page_clone');
//        Route::post('delete-check-box', [App\Http\Controllers\Admin\PageController::class, 'deleteCheckBox'])->name('admin_page_delete_checkbox');
//    });

    Route::prefix('feedback')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\FeedbackController::class, 'index'])->name('admin_feedback');
        Route::post('/', [App\Http\Controllers\Admin\FeedbackController::class, 'saveDataIndex'])->name('admin_feedback_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\FeedbackController::class, 'edit'])->name('admin_feedback_create');
        Route::get('edit/{feedback}', [App\Http\Controllers\Admin\FeedbackController::class, 'edit'])->name('admin_feedback_edit');
        Route::post('save/{feedback?}', [App\Http\Controllers\Admin\FeedbackController::class, 'save'])->name('admin_feedback_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\FeedbackController::class, 'delete'])->name('admin_feedback_delete');
        Route::post('delete-check-box', [App\Http\Controllers\Admin\FeedbackController::class, 'deleteCheckBox'])->name('admin_feedback_delete_checkbox');
    });

    Route::prefix('widget')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\WidgetController::class, 'index'])->name('admin_widget');
        Route::post('/', [App\Http\Controllers\Admin\WidgetController::class, 'saveDataIndex'])->name('admin_widget_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\WidgetController::class, 'edit'])->name('admin_widget_create');
        Route::get('edit/{widget}', [App\Http\Controllers\Admin\WidgetController::class, 'edit'])->name('admin_widget_edit');
        Route::post('save/{widget?}', [App\Http\Controllers\Admin\WidgetController::class, 'save'])->name('admin_widget_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\WidgetController::class, 'delete'])->name('admin_widget_delete');
        Route::get('clone/{widget}', [App\Http\Controllers\Admin\WidgetController::class, 'clone'])->name('admin_widget_clone');
        Route::post('delete-check-box', [App\Http\Controllers\Admin\WidgetController::class, 'deleteCheckBox'])->name('admin_widget_delete_checkbox');
    });

    Route::prefix('menu')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\MenuController::class, 'index'])->name('admin_menu');
        Route::post('/', [App\Http\Controllers\Admin\MenuController::class, 'saveDataIndex'])->name('admin_menu_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\MenuController::class, 'edit'])->name('admin_menu_create');
        Route::get('edit/{menu}', [App\Http\Controllers\Admin\MenuController::class, 'edit'])->name('admin_menu_edit');
        Route::post('save/{menu?}', [App\Http\Controllers\Admin\MenuController::class, 'save'])->name('admin_menu_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\MenuController::class, 'delete'])->name('admin_menu_delete');
        Route::post('delete-check-box', [App\Http\Controllers\Admin\MenuController::class, 'deleteCheckBox'])->name('admin_menu_delete_checkbox');
    });

    Route::prefix('setting')->group(function () {
        Route::get('/general', [App\Http\Controllers\Admin\SettingController::class, 'general'])->name('admin_setting_general');
        Route::get('/product', [App\Http\Controllers\Admin\SettingController::class, 'product'])->name('admin_setting_product');
        Route::get('/payment', [App\Http\Controllers\Admin\SettingController::class, 'payment'])->name('admin_setting_payment');
        Route::get('/social', [App\Http\Controllers\Admin\SettingController::class, 'social'])->name('admin_setting_social');
        Route::get('/seo', [App\Http\Controllers\Admin\SettingController::class, 'seo'])->name('admin_setting_seo');
        Route::post('/save', [App\Http\Controllers\Admin\SettingController::class, 'save'])->name('admin_setting_save');
    });

    Route::prefix('lading-page')->group(function () {
        Route::get('/home', [App\Http\Controllers\Admin\LandingPageController::class, 'home'])->name('admin_landing_page_home');
        Route::post('/save/{key}', [App\Http\Controllers\Admin\LandingPageController::class, 'save'])->name('admin_landing_page_save');
    });

    Route::prefix('province')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ProvinceController::class, 'index'])->name('admin_province');
        Route::post('/', [App\Http\Controllers\Admin\ProvinceController::class, 'saveDataIndex'])->name('admin_province_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\ProvinceController::class, 'edit'])->name('admin_province_create');
        Route::get('edit/{province}', [App\Http\Controllers\Admin\ProvinceController::class, 'edit'])->name('admin_province_edit');
        Route::post('save/{province?}', [App\Http\Controllers\Admin\ProvinceController::class, 'save'])->name('admin_province_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\ProvinceController::class, 'delete'])->name('admin_province_delete');
        Route::post('delete-check-box', [App\Http\Controllers\Admin\ProvinceController::class, 'deleteCheckBox'])->name('admin_province_delete_checkbox');
    });

    Route::prefix('member')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\MemberController::class, 'index'])->name('admin_member');
        Route::post('/', [App\Http\Controllers\Admin\MemberController::class, 'saveDataIndex'])->name('admin_member_save_data_index');
        Route::get('create', [App\Http\Controllers\Admin\MemberController::class, 'edit'])->name('admin_member_create');
        Route::get('edit/{member}', [App\Http\Controllers\Admin\MemberController::class, 'edit'])->name('admin_member_edit');
        Route::post('save/{member?}', [App\Http\Controllers\Admin\MemberController::class, 'save'])->name('admin_member_save');
        Route::get('delete/{id}', [App\Http\Controllers\Admin\MemberController::class, 'delete'])->name('admin_member_delete');
        Route::post('delete-check-box', [App\Http\Controllers\Admin\MemberController::class, 'deleteCheckBox'])->name('admin_member_delete_checkbox');
    });

    Route::get('filemanager', [App\Http\Controllers\Admin\FileManagerController::class, 'index'])->name('admin_file_manager');

    Route::get('/clear-cache', function () {
        Artisan::call('cache:clear');
        return redirect()->back()->with('success', 'Xóa cache thành công');
    })->name('admin_clear_cache');

});
