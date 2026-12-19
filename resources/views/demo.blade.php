@extends('marketing')

@section('title', 'کیوسک چطور کار می‌کند؟ | دموی تعاملی')

@section('content')
    @php
        $chapters = [
            'important' => ['نامه‌های مهم', 'نامه‌ای را باز کنید و «پاسخ بعداً» را بزنید تا آن را در فهرست پاسخ‌ها ببینید.', [
                ['سحر مرادی', 'نسخهٔ نهایی طرح‌ها آماده شد', '۱۰:۴۲', 'سلام آوا، رنگ‌ها را طبق صحبت دیروز تغییر دادم. به نظرت طرح آبی برای صفحهٔ اول مناسب است؟'],
                ['مهرداد فلاح', 'هماهنگی جلسهٔ دوشنبه', '۰۹:۱۸', 'دوشنبه ساعت ده برای مرور برنامهٔ ماه بعد وقت داری؟ اگر تأیید کنی، اتاق جلسه را رزرو می‌کنم.'],
                ['رویا نادری', 'عکس‌های سفر یزد', 'دیروز', 'عکس‌های باغ دولت‌آباد را چاپ کردم. آخر هفته خانه هستی که برایت بیاورم؟'],
            ]],
            'receipts' => ['رسیدها', 'برای پیدا کردن کد پیگیری، رسید رزرو قطار را باز کنید.', [
                ['راه‌آهن نمونه', 'تأیید رزرو قطار تهران به یزد', '۲۶ آبان', 'رزرو شما قطعی شد. حرکت ۲۸ آبان، ساعت ۲۰:۳۰ از ایستگاه تهران. واگن ۴، صندلی ۱۲. کد پیگیری ۸۲۱۰.'],
                ['کتاب‌فروشی سپید', 'رسید خرید کتاب', '۲۵ آبان', 'سفارش شمارهٔ ۲۴۸۱ ثبت شد. مبلغ پرداختی ۴۸۰ هزار تومان است. سفارش شما فردا به پست تحویل داده می‌شود.'],
            ]],
            'feed' => ['خواندنی‌ها', 'خبرنامه‌ها را اینجا ورق بزنید. برای خواندن هر شماره، عنوانش را انتخاب کنید.', [
                ['دفتر مطالعه', 'یک عادت کوچک برای بیشتر خواندن', 'شنبه', 'کتابی را که می‌خوانید کنار کتری بگذارید. تا چای دم بکشد، چند صفحه جلو رفته‌اید. گاهی همین چند دقیقه برای شروع کافی است.'],
                ['شهرگرد', 'یک صبح در بافت قدیم یزد', 'پنجشنبه', 'از میدان امیرچخماق شروع کنید و پیش از شلوغی بازار به سمت مسجد جامع قدم بزنید. برای دیدن بادگیرها کافی است گاهی سرتان را بالا بگیرید.'],
            ]],
            'later' => ['پاسخ بعداً', 'نامه‌هایی که برای پاسخ کنار گذاشته‌اید اینجا هستند. برای تمرین، یک پاسخ آزمایشی بنویسید.', [
                ['استودیو سپید', 'یادداشت‌های جلسهٔ طراحی', 'دیروز', 'سلام، قرار شد تا چهارشنبه نمونهٔ اولیه را بررسی کنیم. چه ساعتی برای تماس مناسب است؟'],
            ]],
        ];
    @endphp
    <section class="demo landing-hero">
        <h1>کیوسک چطور کار می‌کند؟</h1>
        <p>این صندوق آزمایشی است. نامه‌ای ارسال نمی‌شود و با بارگذاری دوباره، همه‌چیز به حالت اول برمی‌گردد.</p>
        <div class="demo-box" id="folders">
            <div class="preview-header">
                <strong>صندوق آوا</strong>
                <bdi dir="ltr">ava@kioosk.space</bdi>
            </div>
            <nav aria-label="بخش‌های صندوق آزمایشی">
                @foreach ($chapters as $id => [$title])
                    <a href="#{{ $id }}">{{ $title }}</a>
                @endforeach
            </nav>
            @foreach ($chapters as $id => [$title, $hint, $letters])
                <section id="{{ $id }}" data-chapter tabindex="-1">
                    <h2>{{ $title }}</h2>
                    <p>{{ $hint }}</p>
                    <div class="letters">
                        @foreach ($letters as [$sender, $subject, $date, $body])
                            <details>
                                <summary class="preview-row">
                                    <i aria-hidden="true">{{ mb_substr($sender, 0, 1) }}</i>
                                    <span><strong>{{ $subject }}</strong><small>{{ $sender }}</small></span>
                                    <time>{{ $date }}</time>
                                </summary>
                                <div class="letter">
                                    <p>{{ $body }}</p>
                                    @if ($id === 'important')
                                        <button class="secondary" data-defer>پاسخ بعداً</button>
                                    @endif
                                    @if (in_array($id, ['important', 'later']))
                                        <form {{ $id === 'important' ? 'hidden' : '' }}>
                                            <label>پاسخ به {{ $sender }}
                                                <textarea required maxlength="2000" rows="3"></textarea>
                                            </label>
                                            <button class="primary">ارسال آزمایشی</button>
                                        </form>
                                    @endif
                                </div>
                            </details>
                        @endforeach
                    </div>
                    <p class="empty">نامهٔ دیگری باقی نمانده است.</p>
                </section>
            @endforeach
            <div class="demo-controls">
                <button type="button" data-reset>شروع دوباره</button>
                <a class="primary" data-next href="#receipts">بخش بعدی ←</a>
            </div>
        </div>
    </section>
@endsection
