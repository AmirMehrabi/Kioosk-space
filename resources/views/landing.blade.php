@extends('marketing')

@section('content')
    <section class="landing-hero landing-wrap" aria-labelledby="landing-title">
        <div class="landing-hero-grid">
            <div class="landing-intro">
                <div class="review-strip" aria-label="نمونهٔ دیدگاه‌ها">
                    @foreach (['«بالاخره یک صندوق فارسی!»', '«رسیدهایم را فوری پیدا می‌کنم.»', '«دیگر جوابی از قلم نمی‌افتد.»'] as $quote)
                        <div><span aria-hidden="true">★★★★★</span>{{ $quote }}</div>
                    @endforeach
                </div>
                <a class="review-note" href="#reviews">نمونهٔ دیدگاه‌ها</a>
                <h1 id="landing-title">ایمیل به فارسی،<br>با کیوسک</h1>
                <p>نامه‌های مهم را اول ببینید. رسیدها و خبرنامه‌ها هر کدام جای خودشان را دارند.</p>
                <div class="hero-actions">
                    @auth
                        <a class="primary landing-button" href="{{ route('imbox', absolute: false) }}">باز کردن صندوق</a>
                    @else
                        <a class="primary landing-button" href="{{ route('register', absolute: false) }}">ساخت حساب کیوسک</a>
                    @endauth
                </div>
                @guest
                    <small>نشانی شما در کیوسک <bdi dir="ltr">name@kioosk.space</bdi></small>
                @endguest
            </div>
            <div class="hero-stage">
                <a href="{{ route('demo', absolute: false) }}">
                    <span aria-hidden="true">▶</span> کیوسک چطور کار می‌کند؟
                </a>
                <div class="landing-preview" aria-hidden="true">
                    <div class="preview-header">
                        <span>صندوق نامه‌ها</span>
                        <img class="preview-wordmark"
                            src="{{ asset('kioosk-logos/kioosk-wordmark-english-192.webp') }}"
                            srcset="{{ asset('kioosk-logos/kioosk-wordmark-english-192.webp') }} 192w, {{ asset('kioosk-logos/kioosk-wordmark-english-384.webp') }} 384w"
                            sizes="96px" width="192" height="64" alt="">
                        <span class="preview-user">آ</span>
                    </div>
                    <div class="preview-body">
                        <div class="preview-title">نامه‌های مهم <span>۳ تازه</span></div>
                        <div class="preview-row"><i>س</i><div><strong>نسخهٔ نهایی طرح‌ها آماده شد</strong><small>سحر مرادی</small></div><time>۱۰:۴۲</time></div>
                        <div class="preview-row"><i>م</i><div><strong>هماهنگی جلسهٔ دوشنبه</strong><small>مهرداد فلاح</small></div><time>۰۹:۱۸</time></div>
                        <div class="preview-row"><i>ر</i><div><strong>عکس‌های سفر یزد</strong><small>رویا نادری</small></div><time>دیروز</time></div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <section id="reviews" class="reviews landing-wrap" aria-labelledby="reviews-title">
        <h2 id="reviews-title">کیوسک از نگاه کاربران</h2>
        <p>این دیدگاه‌ها نمونه‌اند و برای نمایش طرح نوشته شده‌اند.</p>
        <div class="review-list">
            @foreach ([
                ['س', 'سارا', 'هر روز صبح اول نامه‌های تازه را می‌بینم. دیگر لازم نیست برای پیدا کردن پیام همکارم از بین ده تا خبرنامه رد شوم.'],
                ['ا', 'امید', 'جلوی باجهٔ قطار فقط چند ثانیه وقت داشتم. بخش رسیدها را باز کردم و کد رزرو همان‌جا بود.'],
                ['م', 'مریم', 'از نوشتن نامهٔ فارسی توی کیوسک لذت می‌برم. همه چیز از همان سمتی شروع می‌شود که انتظار دارم.'],
                ['ن', 'نیما', 'وسط جلسه نامه را خواندم و گذاشتمش برای «پاسخ بعداً». عصر که برگشتم دقیقاً می‌دانستم کدام نامه منتظر جواب است.'],
                ['ل', 'لیلا', 'صبح جمعه با یک فنجان چای، خواندنی‌ها را باز می‌کنم. انگار مجلهٔ خودم را دارم.'],
                ['ر', 'رامین', 'برای حساب‌وکتاب آخر ماه، رسید خریدها را یک‌جا دارم. قبلاً باید اسم تک‌تک فروشگاه‌ها را جست‌وجو می‌کردم.'],
                ['آ', 'آوا', 'همین که نامه‌های تازه از دیده‌شده‌ها جداست، کارم را راحت کرده.'],
                ['پ', 'پویان', 'وقتی با گوشی نامه می‌خوانم، جواب‌های طولانی را برای وقتی می‌گذارم که پشت لپ‌تاپم هستم.'],
                ['ه', 'هستی', 'خبرنامه‌های مورد علاقه‌ام را نگه داشتم و صندوقم هم خلوت ماند.'],
            ] as [$initial, $name, $message])
                <figure>
                    <figcaption><span aria-hidden="true">{{ $initial }}</span>{{ $name }}</figcaption>
                    <blockquote>{{ $message }}</blockquote>
                </figure>
            @endforeach
        </div>
    </section>

    <section class="folder-guide" id="folders" aria-labelledby="folders-heading">
        <h2 id="folders-heading">هر نامه‌ای جای خودش را دارد</h2>
        <div>
            @foreach ([
                ['important', 'نامه‌های مهم', 'نامه‌های تازه را بالای صندوق ببینید.'],
                ['receipts', 'رسیدها', 'تأیید خرید و رزروها را یک‌جا پیدا کنید.'],
                ['feed', 'خواندنی‌ها', 'خبرنامه‌ها را سر فرصت بخوانید.'],
                ['later', 'پاسخ بعداً', 'نامه‌هایی را که منتظر جواب‌اند کنار بگذارید.'],
            ] as [$folder, $label, $description])
                <article id="{{ $folder }}">
                    <h3>{{ $label }}</h3>
                    <p>{{ $description }}</p>
                    <a href="{{ route('demo', absolute: false) }}#{{ $folder }}">دیدن نمونهٔ {{ $label }}</a>
                    <a href="{{ route('imbox', absolute: false) }}{{ $folder === 'important' ? '' : '#'.$folder }}">باز کردن در صندوق من</a>
                </article>
            @endforeach
        </div>
        <a class="primary landing-button" href="{{ route('demo', absolute: false) }}">شروع دموی کیوسک</a>
    </section>
@endsection
