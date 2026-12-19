<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Institution details (edit in .env)
    |--------------------------------------------------------------------------
    */
    'name_bn' => env('COLLEGE_NAME_BN', 'ইমামা কলেজ'),
    'name_en' => env('COLLEGE_NAME_EN', 'Emama College'),
    'domain' => env('COLLEGE_DOMAIN', 'emama.edu.bd'),
    'address' => env('COLLEGE_ADDRESS', ''),
    'phone' => env('COLLEGE_PHONE', ''),
    'email' => env('COLLEGE_EMAIL', 'info@emama.edu.bd'),

    /*
    |--------------------------------------------------------------------------
    | AI assistant
    |--------------------------------------------------------------------------
    | provider : anthropic | openai | gemini  (the API key goes in .env, see
    |            ANTHROPIC_API_KEY / OPENAI_API_KEY / GEMINI_API_KEY)
    | model    : leave empty to use the SDK's default model for that provider
    */
    'ai' => [
        'enabled' => env('COLLEGE_AI_ENABLED', true),
        'provider' => env('COLLEGE_AI_PROVIDER', 'gemini'),
        'model' => env('COLLEGE_AI_MODEL'),
        'history_limit' => 20,
        'retention_days' => (int) env('COLLEGE_CHAT_RETENTION_DAYS', 30),
    ],

    'admin_bootstrap' => [
        'name' => env('COLLEGE_ADMIN_NAME', 'College Administrator'),
        'email' => env('COLLEGE_ADMIN_EMAIL'),
        'password' => env('COLLEGE_ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Public menu: groups of information pages (pages.menu column)
    |--------------------------------------------------------------------------
    */
    'menus' => [
        'about' => 'পরিচিতি',
        'institution' => 'প্রতিষ্ঠান-সংক্রান্ত',
        'admission' => 'ভর্তি ও অন্যান্য তথ্য',
        'facilities' => 'সুযোগ-সুবিধা',
    ],

    'members' => [
        'committee' => 'পরিচালনা কমিটি',
        'teacher' => 'শিক্ষক-শিক্ষিকা',
        'staff' => 'কর্মকর্তা-কর্মচারী',
    ],

    // College classes (HSC): value stored in DB => label
    'classes' => [
        11 => 'একাদশ শ্রেণি',
        12 => 'দ্বাদশ শ্রেণি',
    ],

    'groups' => [
        'science' => 'বিজ্ঞান',
        'humanities' => 'মানবিক',
        'business' => 'ব্যবসায় শিক্ষা',
    ],

    'genders' => [
        'male' => 'ছেলে',
        'female' => 'মেয়ে',
        'other' => 'অন্যান্য',
    ],

    'religions' => ['ইসলাম', 'হিন্দু', 'বৌদ্ধ', 'খ্রিস্টান', 'অন্যান্য'],

    'terms' => [
        1 => 'প্রথম সাময়িক পরীক্ষা',
        2 => 'দ্বিতীয় সাময়িক পরীক্ষা',
        3 => 'নির্বাচনী পরীক্ষা',
        4 => 'চূড়ান্ত পরীক্ষা',
    ],
];
