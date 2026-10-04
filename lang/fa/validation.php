<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | پیام‌های پیش‌فرض خطاهای اعتبارسنجی.
    |
    */

    'accepted' => 'پذیرش :attribute الزامی است.',
    'accepted_if' => 'پذیرش :attribute زمانی الزامی است که :other برابر با :value باشد.',
    'active_url' => ':attribute باید یک آدرس اینترنتی معتبر باشد.',
    'after' => ':attribute باید تاریخی بعد از :date باشد.',
    'after_or_equal' => ':attribute باید تاریخی بعد یا برابر با :date باشد.',
    'alpha' => ':attribute فقط باید شامل حروف باشد.',
    'alpha_dash' => ':attribute فقط باید شامل حروف، اعداد، خط تیره و زیرخط باشد.',
    'alpha_num' => ':attribute فقط باید شامل حروف و اعداد باشد.',
    'any_of' => 'مقدار :attribute نامعتبر است.',
    'array' => ':attribute باید به صورت آرایه باشد.',
    'array_keys' => ':attribute فقط باید شامل کلیدهای زیر باشد: :values.',
    'ascii' => ':attribute فقط باید شامل حروف، اعداد و نمادهای تک‌بایتی باشد.',
    'base64' => ':attribute باید یک رشته Base64 معتبر باشد.',
    'before' => ':attribute باید تاریخی قبل از :date باشد.',
    'before_or_equal' => ':attribute باید تاریخی قبل یا برابر با :date باشد.',

    'between' => [
        'array' => ':attribute باید بین :min تا :max مورد داشته باشد.',
        'file' => 'حجم :attribute باید بین :min تا :max کیلوبایت باشد.',
        'numeric' => 'مقدار :attribute باید بین :min تا :max باشد.',
        'string' => 'طول :attribute باید بین :min تا :max کاراکتر باشد.',
    ],

    'boolean' => ':attribute باید صحیح یا غلط باشد.',
    'can' => 'مقدار واردشده برای :attribute مجاز نیست.',
    'confirmed' => 'تأیید :attribute با مقدار واردشده مطابقت ندارد.',
    'contains' => 'مقدار موردنیاز در :attribute وجود ندارد.',
    'current_password' => 'رمز عبور صحیح نیست.',
    'date' => ':attribute باید یک تاریخ معتبر باشد.',
    'date_equals' => ':attribute باید برابر با تاریخ :date باشد.',
    'date_format' => ':attribute باید با قالب :format مطابقت داشته باشد.',
    'decimal' => ':attribute باید دارای :decimal رقم اعشار باشد.',
    'declined' => 'رد کردن :attribute الزامی است.',
    'declined_if' => 'رد کردن :attribute زمانی الزامی است که :other برابر با :value باشد.',
    'different' => ':attribute و :other باید متفاوت باشند.',
    'digits' => ':attribute باید شامل :digits رقم باشد.',
    'digits_between' => ':attribute باید بین :min تا :max رقم داشته باشد.',
    'dimensions' => 'ابعاد تصویر :attribute معتبر نیست.',
    'distinct' => ':attribute دارای مقدار تکراری است.',
    'doesnt_contain' => ':attribute نباید شامل هیچ‌کدام از موارد زیر باشد: :values.',
    'doesnt_end_with' => ':attribute نباید با یکی از موارد زیر تمام شود: :values.',
    'doesnt_start_with' => ':attribute نباید با یکی از موارد زیر شروع شود: :values.',
    'email' => ':attribute باید یک آدرس ایمیل معتبر باشد.',
    'encoding' => ':attribute باید با کدگذاری :encoding باشد.',
    'ends_with' => ':attribute باید با یکی از موارد زیر تمام شود: :values.',
    'enum' => 'مقدار انتخاب‌شده برای :attribute معتبر نیست.',
    'exists' => 'مقدار انتخاب‌شده برای :attribute معتبر نیست.',
    'extensions' => 'پسوند :attribute باید یکی از موارد زیر باشد: :values.',
    'file' => ':attribute باید یک فایل باشد.',
    'filled' => 'وارد کردن مقدار :attribute الزامی است.',

    'gt' => [
        'array' => ':attribute باید بیشتر از :value مورد داشته باشد.',
        'file' => 'حجم :attribute باید بیشتر از :value کیلوبایت باشد.',
        'numeric' => 'مقدار :attribute باید بیشتر از :value باشد.',
        'string' => 'طول :attribute باید بیشتر از :value کاراکتر باشد.',
    ],

    'gte' => [
        'array' => ':attribute باید حداقل :value مورد داشته باشد.',
        'file' => 'حجم :attribute باید حداقل :value کیلوبایت باشد.',
        'numeric' => 'مقدار :attribute باید بزرگ‌تر یا مساوی :value باشد.',
        'string' => 'طول :attribute باید حداقل :value کاراکتر باشد.',
    ],

    'hex_color' => ':attribute باید یک کد رنگ هگزادسیمال معتبر باشد.',
    'image' => ':attribute باید یک تصویر باشد.',
    'in' => 'مقدار انتخاب‌شده برای :attribute معتبر نیست.',
    'in_array' => ':attribute باید در :other وجود داشته باشد.',
    'in_array_keys' => ':attribute باید حداقل یکی از کلیدهای زیر را داشته باشد: :values.',
    'integer' => ':attribute باید یک عدد صحیح باشد.',
    'ip' => ':attribute باید یک آدرس IP معتبر باشد.',
    'ipv4' => ':attribute باید یک آدرس IPv4 معتبر باشد.',
    'ipv6' => ':attribute باید یک آدرس IPv6 معتبر باشد.',
    'json' => ':attribute باید یک رشته JSON معتبر باشد.',
    'list' => ':attribute باید یک لیست باشد.',
    'lowercase' => ':attribute باید با حروف کوچک باشد.',

    'lt' => [
        'array' => ':attribute باید کمتر از :value مورد داشته باشد.',
        'file' => 'حجم :attribute باید کمتر از :value کیلوبایت باشد.',
        'numeric' => 'مقدار :attribute باید کمتر از :value باشد.',
        'string' => 'طول :attribute باید کمتر از :value کاراکتر باشد.',
    ],

    'lte' => [
        'array' => ':attribute نباید بیشتر از :value مورد داشته باشد.',
        'file' => 'حجم :attribute نباید بیشتر از :value کیلوبایت باشد.',
        'numeric' => 'مقدار :attribute باید کمتر یا مساوی :value باشد.',
        'string' => 'طول :attribute باید کمتر یا مساوی :value کاراکتر باشد.',
    ],

    'mac_address' => ':attribute باید یک آدرس MAC معتبر باشد.',

    'max' => [
        'array' => ':attribute نباید بیشتر از :max مورد داشته باشد.',
        'file' => 'حجم :attribute نباید بیشتر از :max کیلوبایت باشد.',
        'numeric' => 'مقدار :attribute نباید بیشتر از :max باشد.',
        'string' => 'طول :attribute نباید بیشتر از :max کاراکتر باشد.',
    ],

    'max_digits' => ':attribute نباید بیشتر از :max رقم داشته باشد.',
    'mimes' => ':attribute باید فایلی با یکی از انواع زیر باشد: :values.',
    'mimetypes' => ':attribute باید فایلی با یکی از انواع زیر باشد: :values.',

    'min' => [
        'array' => ':attribute باید حداقل :min مورد داشته باشد.',
        'file' => 'حجم :attribute باید حداقل :min کیلوبایت باشد.',
        'numeric' => 'مقدار :attribute باید حداقل :min باشد.',
        'string' => 'طول :attribute باید حداقل :min کاراکتر باشد.',
    ],

    'min_digits' => ':attribute باید حداقل :min رقم داشته باشد.',
    'missing' => ':attribute نباید وجود داشته باشد.',
    'missing_if' => ':attribute نباید زمانی وجود داشته باشد که :other برابر با :value باشد.',
    'missing_unless' => ':attribute نباید وجود داشته باشد، مگر اینکه :other برابر با :value باشد.',
    'missing_with' => ':attribute نباید زمانی وجود داشته باشد که :values وجود داشته باشد.',
    'missing_with_all' => ':attribute نباید زمانی وجود داشته باشد که :values وجود داشته باشند.',
    'multiple_of' => ':attribute باید مضربی از :value باشد.',
    'not_in' => 'مقدار انتخاب‌شده برای :attribute مجاز نیست.',
    'not_regex' => 'قالب :attribute معتبر نیست.',
    'numeric' => ':attribute باید یک عدد باشد.',

    'password' => [
        'letters' => ':attribute باید حداقل شامل یک حرف باشد.',
        'mixed' => ':attribute باید حداقل شامل یک حرف بزرگ و یک حرف کوچک باشد.',
        'numbers' => ':attribute باید حداقل شامل یک عدد باشد.',
        'symbols' => ':attribute باید حداقل شامل یک نماد باشد.',
        'uncompromised' => ':attribute در یک نشت اطلاعاتی شناسایی شده است. لطفاً :attribute دیگری انتخاب کنید.',
    ],

    'present' => ':attribute باید وجود داشته باشد.',
    'present_if' => ':attribute زمانی باید وجود داشته باشد که :other برابر با :value باشد.',
    'present_unless' => ':attribute باید وجود داشته باشد، مگر اینکه :other برابر با :value باشد.',
    'present_with' => ':attribute زمانی باید وجود داشته باشد که :values وجود داشته باشد.',
    'present_with_all' => ':attribute زمانی باید وجود داشته باشد که :values وجود داشته باشند.',
    'prohibited' => 'وارد کردن :attribute مجاز نیست.',
    'prohibited_if' => 'وارد کردن :attribute زمانی مجاز نیست که :other برابر با :value باشد.',
    'prohibited_if_accepted' => 'وارد کردن :attribute زمانی مجاز نیست که :other پذیرفته شده باشد.',
    'prohibited_if_declined' => 'وارد کردن :attribute زمانی مجاز نیست که :other رد شده باشد.',
    'prohibited_unless' => 'وارد کردن :attribute مجاز نیست، مگر اینکه :other یکی از موارد :values باشد.',
    'prohibits' => 'وجود :attribute مانع وجود :other می‌شود.',
    'regex' => 'قالب :attribute معتبر نیست.',
    'required' => 'وارد کردن :attribute الزامی است.',
    'required_array_keys' => ':attribute باید شامل موارد زیر باشد: :values.',
    'required_if' => 'وارد کردن :attribute زمانی الزامی است که :other برابر با :value باشد.',
    'required_if_accepted' => 'وارد کردن :attribute زمانی الزامی است که :other پذیرفته شده باشد.',
    'required_if_declined' => 'وارد کردن :attribute زمانی الزامی است که :other رد شده باشد.',
    'required_unless' => 'وارد کردن :attribute الزامی است، مگر اینکه :other یکی از موارد :values باشد.',
    'required_with' => 'وارد کردن :attribute زمانی الزامی است که :values وجود داشته باشد.',
    'required_with_all' => 'وارد کردن :attribute زمانی الزامی است که :values وجود داشته باشند.',
    'required_without' => 'وارد کردن :attribute زمانی الزامی است که :values وجود نداشته باشد.',
    'required_without_all' => 'وارد کردن :attribute زمانی الزامی است که هیچ‌کدام از :values وجود نداشته باشند.',
    'same' => ':attribute باید با :other یکسان باشد.',

    'size' => [
        'array' => ':attribute باید شامل :size مورد باشد.',
        'file' => 'حجم :attribute باید :size کیلوبایت باشد.',
        'numeric' => 'مقدار :attribute باید :size باشد.',
        'string' => 'طول :attribute باید :size کاراکتر باشد.',
    ],

    'starts_with' => ':attribute باید با یکی از موارد زیر شروع شود: :values.',
    'string' => ':attribute باید به صورت متن باشد.',
    'timezone' => ':attribute باید یک منطقه زمانی معتبر باشد.',
    'unique' => ':attribute قبلاً ثبت شده است.',
    'uploaded' => 'آپلود :attribute با خطا مواجه شد.',
    'uppercase' => ':attribute باید با حروف بزرگ باشد.',
    'url' => ':attribute باید یک آدرس اینترنتی معتبر باشد.',
    'ulid' => ':attribute باید یک ULID معتبر باشد.',
    'uuid' => ':attribute باید یک UUID معتبر باشد.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | پیام‌های سفارشی اعتبارسنجی.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'پیام سفارشی',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | نام فارسی فیلدها برای نمایش در پیام‌های خطا.
    |
    */

    'attributes' => [
        'name' => 'نام',
        'mobile' => 'شماره موبایل',
        'password' => 'رمز عبور',
        'is_active' => 'وضعیت کاربر',
    ],

];
