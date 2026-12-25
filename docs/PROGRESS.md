# Progress

## صفحه‌ساز صفحات اختصاصی

- فیلد HTML source برای درج مستقیم HTML در فرم صفحه اضافه شد. اگر این فیلد پر باشد، نسخهٔ پاک‌سازی‌شدهٔ HTML نمایش داده می‌شود و با خالی کردن آن، محتوای ویرایشگر بصری برمی‌گردد. جهت راست‌به‌چپ، جدول و خط جداکننده پشتیبانی می‌شوند و قالب جدول از پوستهٔ سایت می‌آید. مهاجرت افزودنی روی MySQL محلی اجرا شد. هشت آزمون با ۱۸۲ بررسی و ساخت Vite موفق بودند.

- بخش Pages در `/admin/pages` برای ساخت و ویرایش صفحه با عنوان، زبان، آدرس دلخواه و متن قالب‌بندی‌شده اضافه شد. صفحات فارسی از ریشهٔ سایت و صفحات انگلیسی از `/en/` باز می‌شوند. آدرس می‌تواند چند بخش داشته باشد و مسیرهای رزروشدهٔ سایت و آدرس‌های تکراری در همان زبان رد می‌شوند. با تغییر آدرس، نشانی قبلی دیگر صفحه را باز نمی‌کند.
- صفحهٔ جدید پیش‌نویس است. با فعال کردن Published در قالب عمومی سایت نمایش داده می‌شود و به نقشهٔ سایت می‌رود. ویرایشگر از Filament استفاده می‌کند و محتوای آن پیش از نمایش عمومی پاک‌سازی می‌شود. در فهرست پنل می‌توان آدرس را کپی کرد یا صفحهٔ منتشرشده را باز کرد.
- مهاجرت افزودنی روی MySQL محلی اجرا شد. سه آزمون صفحه‌ساز با ۱۰۰ بررسی، ساخت Vite، کش مسیرها و Pint موفق بودند. در Chromium با SQLite ایزوله، ثبت و انتشار صفحه در هر دو زبان و نمایش فارسی در هر دو پوسته و عرض‌های ۳۲۰، ۳۹۰ و ۱۲۸۰ پیکسل بررسی شد. از ۸۱ آزمون مجموعهٔ کامل، ۶۷ آزمون گذشت و همان ۱۴ شکست خط مبنا تکرار شد.

## Completed

- صفحهٔ جزئیات سرویس ماژول‌های فعال همان سرویس را در کارت‌های واکنش‌گرا زیر پکیج‌ها نشان می‌دهد. نام، خلاصه و قیمت از داده‌های پنل و منطق مشترک برآورد می‌آیند. بخش در نبود ماژول قابل نمایش پنهان می‌شود. آزمون جدید دوزبانه، ساخت Vite و Pint موفق بودند. در مجموعهٔ خدمات، ۱۰ آزمون موفق و سه شکست ثبت‌شدهٔ قبلی مربوط به مسیر انتخاب پکیج، قیمت و توضیحات سرویس تکرار شدند.

- صفحهٔ جزئیات سرویس در هر دو زبان، نمونه‌کارهای منتشرشده و انتخاب‌شده برای همان سرویس را زیر پکیج‌ها نمایش می‌دهد. خانه و صفحهٔ سرویس از بخش مشترک کارت‌های پروژه و پیوند Live URL استفاده می‌کنند. بخش خالی پنهان می‌شود. آزمون متمرکز دوزبانه با ۴۶ بررسی، ساخت Vite و Pint موفق بودند. در مجموعهٔ خدمات، ۸ آزمون موفق و ۳ آزمون مربوط به مسیر انتخاب پکیج، قیمت و توضیحات سرویس ناموفق بودند.

- پیوند «تماس با من» به نوار پایین موبایل فارسی و انگلیسی برگشت و از خانه و صفحات داخلی به بخش تماس همان زبان می‌رود. در مرورگر محلی، نمایش پیوند و رسیدن به بخش تماس با کلیک و صفحه‌کلید بررسی شد. ساخت Vite و ۱۹ آزمون با ۳۳۳ بررسی موفق بودند. سه شکست قبلی مربوط به پیوندهای فوتر و محتوای خانه در اجرای گسترده‌تر تکرار شدند.

- صفحهٔ جزئیات سرویس در فارسی و انگلیسی فقط عنوان، توضیحات، مدت پیاده‌سازی و کارت‌های پکیج‌های فعال همان سرویس را در محتوای اصلی نشان می‌دهد. چیدمان کارت‌ها، نشان پیشنهادی، قیمت، دکمهٔ انتخاب و فهرست باز امکانات با پوسته و پالت صفحهٔ اصلی هماهنگ‌اند. انتخاب از روی کارت، همان پکیج را در صفحهٔ جداگانهٔ پیکربندی و برآورد اعمال می‌کند.
- سرویس «سایت پورتفولیو» در دادهٔ محلی پکیج فعال ندارد. چیدمان با چهار پکیج نمونه در SQLite موقت بررسی شد. Chromium هر چهار حالت زبان و پوسته را در پنج عرض از ۳۲۰ تا ۱۴۴۰ پیکسل، به‌همراه انتخاب با صفحه‌کلید، بازیابی تنظیمات و باز شدن پکیج بدون جاوااسکریپت، تأیید کرد. ساخت Vite، Pint و آزمون‌های متمرکز موفق بودند. اجرای کامل ۶۵ آزمون موفق و همان ۱۲ شکست نسخهٔ پیش از تغییر را داشت.

- گروه‌های ویژگی بدون آیتم در بخش امکانات پکیج صفحهٔ عمومی سرویس، در نسخه‌های فارسی و انگلیسی، فقط با عنوان نمایش داده می‌شوند. هر ۸ آزمون مرتبط با ۱۷۰ بررسی، ساخت Vite و Pint موفق بودند.

- در تب Feature list فرم پکیج خدمات، گروه ویژگی با عنوان فارسی و انگلیسی و بدون آیتم ذخیره می‌شود. گروه جدید بدون ردیف آیتم باز می‌شود و گروه خالی در صفحهٔ عمومی نمایش داده نمی‌شود. ثبت گروه خالی از مسیر فرم Filament تأیید شد. هر ۸ آزمون مرتبط با ۱۶۶ بررسی، ساخت Vite و Pint موفق بودند.

- سرویس طراحی و توسعهٔ فروشگاه اینترنتی با سه پکیج پایه، حرفه‌ای و پیشرفته در دیتابیس محلی ثبت شد. چهار سرویس محلی قبلی پس از تأیید مالک و بررسی نبود رکورد وابسته حذف شدند. پکیج حرفه‌ای پیشنهادی است. هر پکیج ارزش پیشنهادی و گروه‌های امکانات دوزبانه، کلید انتقال یکتا و قیمت توافقی دارد. فهرست امکانات به ماژول وابسته نیست و پکیج‌های بالاتر امکانات اضافه بر پکیج قبلی را نشان می‌دهند.
- صفحهٔ جزئیات محلی در هر دو زبان پاسخ ۲۰۰ داد و ترتیب و نمایش هر ۹۷ مورد بررسی شد. ورود اول و دوم فایل `ecommerce_service_packages.sql` روی MariaDB آزمایشی با شناسه‌های متفاوت موفق بود. توقف در برخورد با پکیج متعارض و حفظ قیمت دستی در ورود مجدد نیز تأیید شد. ورود مجدد در دیتابیس محلی هم همان یک سرویس و سه پکیج را حفظ کرد. ساخت Vite، بررسی Pint و ۷ آزمون مرتبط با ۱۶۰ بررسی موفق بودند. فایل روی هاست اجرا نشد.

- صفحهٔ جزئیات مقاله به چیدمان تک‌ستونه با حداکثر عرض ۴۶ رم بازطراحی شد. پیوند بازگشت، دسته و تاریخ، عنوان، خلاصه، تصویر شاخص و متن به‌ترتیب و با لبه‌های هم‌تراز نمایش داده می‌شوند. بنر تزئینی و کادر دور بدنه از صفحهٔ مقاله حذف شدند. ساخت Vite و ۱۱ آزمون با ۱۸۱ بررسی موفق بودند. در Chromium هم‌ترازی و سرریز در ۲۴ ترکیب زبان، پوسته، عرض و وجود تصویر بررسی شدند.

- صفحهٔ فهرست وبلاگ و جزئیات مقاله در هر دو زبان با پالت و پوستهٔ فعال خانه هماهنگ شدند. تیتر گرادیانی در پوستهٔ روشن، آیکن شناور، ورود کارت‌ها هنگام اسکرول و حرکت هاور از الگوهای خانه پیروی می‌کنند و تنظیم کاهش حرکت رعایت می‌شود. در Chromium، ۲۴ ترکیب صفحه، زبان، پوسته و عرض، به‌همراه فوکوس و باز کردن مقاله با صفحه‌کلید بررسی شدند. ساخت Vite و ۱۱ آزمون مقاله، آمادگی انتشار و پوسته با ۱۸۱ بررسی موفق بودند. در اجرای گسترده‌تر، سه انتظار مربوط به پیوندهای خانه و متن خالی مهارت‌ها شکست خوردند.

- سرریز افقی خانه در موبایل رفع شد. ستون کارت تماس به عرض کادر محدود شد تا تیتر در پوستهٔ روشن داخل کارت بماند. فاصلهٔ حروف بنر انگلیسی در نمایشگر باریک با عرض صفحه تغییر می‌کند. Playwright هر چهار ترکیب زبان و پوسته را با فرم باز و بسته، در Chromium و WebKit در عرض‌های ۳۲۰، ۳۶۰، ۳۹۰ و ۴۳۰ پیکسل و در Chromium تا ۹۹۱ پیکسل بررسی کرد. در همهٔ این بررسی‌ها عرض صفحه برابر عرض نمایشگر بود و صفحه در هیچ‌یک از دو جهت افقی جابه‌جا نشد. ساخت Vite موفق بود. از ۲۱ آزمون مرتبط، ۱۹ مورد گذشت و همان دو شکست `PublicPagesTest` پیش از اصلاح هم تکرار شدند.

- فهرست‌های مدیریت محتوای دوزبانه، از جمله دسته‌بندی‌های وابسته و قیمت و مدت خدمات، متن فارسی ذخیره‌شده را نمایش می‌دهند. ردیف‌های بدون ترجمه در فهرست می‌مانند و سلول‌های ترجمه‌نشده خالی‌اند. جست‌وجوی ستون‌های قابل جست‌وجو در هر دو زبان برقرار است. ساخت Vite، Pint و ۹ آزمون مرتبط با ۱۷۴ بررسی موفق بودند. از ۶۸ آزمون مجموعهٔ کامل، ۶۰ مورد گذشت و هشت مورد شکست خورد.

- هدر، فوتر و منوی موبایل صفحات داخلی فارسی و انگلیسی با قالب مشترک صفحهٔ اصلی یکسان شدند. پوسته و پالت ذخیره‌شده در همهٔ صفحات عمومی اعمال می‌شوند و پیوندهای منو به بخش‌های موجود در خانهٔ همان زبان می‌روند. Playwright ظاهر هدر، فوتر و منوی موبایل را در ۳۲ ترکیب صفحه، زبان، پوسته و عرض بررسی کرد و مسیر منوی «بیشتر» نیز تأیید شد. ساخت Vite و Pint موفق بودند. از ۶۷ آزمون، ۵۹ مورد گذشت و همان هشت شکست خط مبنا تکرار شد.

- تقویم ثبت و ویرایش تاریخ مقاله، پروژه، سوابق کاری و تحصیلات شمسی شد. فهرست‌ها و جزئیات پیام‌های تماس تاریخ را با ارقام فارسی و برای زمان‌دارها به وقت تهران نشان می‌دهند. دیتابیس همچنان تاریخ میلادی و زمان‌های UTC را نگه می‌دارد. Playwright ثبت و بازخوانی مقاله، تاریخ بدون ساعت تحصیلات و نمایش تاریخ پیام در فهرست و جزئیات را روی SQLite موقت بررسی کرد. ساخت Vite و Pint موفق بودند. در مجموعهٔ کامل، ۵۸ آزمون گذشت و همان هشت شکست خط مبنا تکرار شد.

- در مدال ثبت مقاله و پروژه، وضعیت پیش‌فرض «منتشرشده» و زمان انتشار لحظهٔ باز شدن مدال به وقت تهران است. گزینهٔ انتشار یا نمایش عمومی در فرم ثبت خدمات، پرسش‌های رایج، سوابق کاری، تحصیلات، مهارت‌ها، دسته‌های مهارت و پیوندهای اجتماعی فعال است. آزمون‌های ثبت مقاله و پروژه، Pint و ساخت Vite موفق بودند. در مجموعهٔ کامل، ۵۸ آزمون گذشت و هشت شکست خط مبنا تکرار شد.

- فرم تماس خانهٔ فارسی و انگلیسی با Livewire بدون بارگذاری مجدد ارسال می‌شود. در ارسال موفق، مدال بسته و فرم پاک می‌شود و اعلان بالای سمت چپ با پالت و پوستهٔ فعال نمایش داده می‌شود. خطای اعتبارسنجی یا محدودیت ارسال داخل مدال می‌ماند و اطلاعات فرم حفظ می‌شود. اعلان مشترک از رویداد `site-notify` در قالب عمومی قابل فراخوانی است. ساخت Vite، Pint و ۹ آزمون تماس و تنظیمات با ۱۲۱ بررسی موفق بودند. Playwright ارسال، حفظ ورودی‌ها، بازگشت فوکوس و بستن دستی و خودکار اعلان را روی SQLite موقت بررسی کرد. در مجموعهٔ کامل، ۵۷ آزمون گذشت و همان هشت شکست خط مبنا تکرار شد.

- مدت گذار هاورهای خانهٔ فارسی و انگلیسی با متغیر مشترک `--home-hover-duration` روی ۳۰۰ میلی‌ثانیه تنظیم شد. گذارهای رنگ و حاشیهٔ جاافتاده در عنوان خدمات، کارت پروژه، کنترل‌های گالری و کاروسل، پالت و فرم تماس اضافه شدند. بیلد Vite و ۱۲ آزمون مرتبط موفق بودند.

- گرادیان پنج‌ثانیه‌ای عنوان پرتره به هر ۹ تیتر بخش‌های خانهٔ فارسی و انگلیسی در پوستهٔ روشن اضافه شد. برای خوانایی تیترها طیف روشن کمی تیره‌تر است و عنوان کوچک گالری از رنگ پرکنتراست پالت استفاده می‌کند. در مرورگر، حرکت، تغییر پالت، عرض تیترها و حالت تاریک بررسی شدند. بیلد Vite و ۶ آزمون مرتبط با ۹۹ بررسی موفق بودند.

- نوشتهٔ پشت پرتره در پوستهٔ روشن خانهٔ فارسی با گرادیان مورب ۱۳۵ درجه و چرخهٔ خطی پنج‌ثانیه‌ای مطابق مرجع متحرک شد. هر دو طیف از پالت فعال می‌آیند و با تنظیم کاهش حرکت، گرادیان ثابت است. در مرورگر، حرکت گرادیان و تغییر رنگ با پالت پیش‌فرض، آبی و طیف دلخواه بررسی شد. پوستهٔ تاریک بدون انیمیشن عنوان بود. بیلد Vite و ۶ آزمون مسیرهای دوزبانه و پوسته با ۹۹ بررسی موفق بودند.

- عنوان پشت پرترهٔ خانهٔ فارسی به عبارت ثابت و دوسطرهٔ «سلام من افشار هستم» تغییر کرد. کشیدگی سطرها با محور `KASH` فونت Dana Pro تنظیم شد. هم‌پوشانی متن و عکس در مرورگر محلی بررسی شد و بیلد Vite موفق بود. در اجرای کامل، ۵۶ آزمون گذشت و پنج شکست شناخته‌شدهٔ مهارت‌ها و سوابق کاری تکرار شد.

- چهار فایل قبلی دانا در صفحات عمومی فارسی با یک فایل متغیر Dana Pro در قالب WOFF2 و بازهٔ وزن ۱۰ تا ۹۹۰ جایگزین شدند. قابلیت OpenType با شناسهٔ `ss02` شکل فارسی ارقام لاتین را نمایش می‌دهد و جایگزینی هر ده رقم در فایل نهایی با HarfBuzz بررسی شد. بیلد Vite موفق بود. ۵۶ آزمون گذشت و پنج شکست شناخته‌شدهٔ مهارت‌ها و سوابق کاری تکرار شد.

- پورتفولیوی دوزبانهٔ استودیو رادان به‌عنوان محتوای نمایشی واقع‌گرایانه در MySQL محلی تکمیل شد. هر بخش فهرستی چهار آیتم دارد و سوابق کاری و تحصیلی با احتساب رکورد قبلی هرکدام پنج آیتم دارند. چهار پروژه هرکدام چهار تصویر و چهار فناوری مرتبط دارند. پروفایل و تنظیمات تک‌رکوردی و دو PDF رزومه نیز آماده‌اند. ۴۱ مسیر عمومی پاسخ ۲۰۰ دادند. بیلد Vite موفق بود و مجموعهٔ آزمون‌ها ۵۵ مورد موفق و پنج شکست شناخته‌شده داشت.

- رکوردهای دارای نشان آزمایشی از MySQL محلی حذف و چهار مقالهٔ آموزشی دوزبانه، چهار دستهٔ مقاله، چهار سؤال رایج دوزبانه و چهار فناوری واقعی پروژه ثبت شدند. دو رکورد سابقه و تحصیلات که وضعیت آزمایشی‌شان مشخص نبود حفظ شدند. تکمیل محتوای شخصی به اطلاعات واقعی مالک نیاز دارد. بیلد Vite موفق بود و هشت مسیر عمومی فارسی و انگلیسی پاسخ ۲۰۰ دادند.

- برای همهٔ بخش‌های محتوایی پنل در MySQL محلی ۲۰ رکورد آزمایشی درج شد. نمونه‌ها شامل پروفایل، تنظیمات، دو رزومهٔ PDF، شبکهٔ اجتماعی، دسته‌بندی‌ها، مهارت، سابقهٔ کاری، تحصیلات، پروژه با فناوری و تصویر، مقاله با تصویر، سؤال رایج، خدمت و دو پیام خوانده‌شده و خوانده‌نشده‌اند. محتوای نمایشی با برچسب آزمایشی فارسی و انگلیسی ثبت شد و رکوردهای قبلی حفظ شدند. اجرای دوباره رکوردی تکرار نکرد. هر ۱۶ مسیر عمومی بررسی‌شده، شامل تصاویر و دانلود رزومه‌ها، پاسخ ۲۰۰ داد. ساخت Vite موفق بود. در آزمون‌های ایزوله ۵۵ مورد موفق بودند و پنج شکست قبلی مربوط به مهارت‌ها و سوابق کاری تکرار شد.

- باز و بسته شدن پاسخ FAQ خانه با تغییر پیوستهٔ ارتفاع در ۳۰۰ میلی‌ثانیه و منحنی نزدیک به مرجع روان شد. تغییر جهت وسط حرکت بدون پرش و تعویض سؤال با حرکت هم‌زمان دو پاسخ انجام می‌شود. Playwright حرکت را در مرجع و خانهٔ فارسی و انگلیسی، صفحه‌کلید و کاهش حرکت را بررسی کرد. بیلد Vite و ۳ تست FAQ با ۵۳ assertion موفق بودند. مجموعهٔ کامل Feature شامل ۵۵ تست موفق و همان پنج شکست خط مبنا در مهارت‌ها و سوابق کاری بود.

- تعامل FAQ خانه با مرجع بازبینی شد. شمارهٔ سؤال بسته در حالت عادی و هاور دیده می‌شود، هنگام باز شدن با جابه‌جایی متن و جمع شدن خط عمودی علامت مثبت محو می‌شود و با بسته شدن برمی‌گردد. باز و بسته شدن پاسخ، صفحه‌کلید و کاهش حرکت در فارسی و انگلیسی با Playwright بررسی شدند. بیلد Vite موفق بود. هر پنج شکست مجموعهٔ کامل در اجرای خط مبنا با کامپوننت قبلی نیز تکرار شدند.

- کادر معرفی زیر بنر از صفحهٔ اصلی فارسی و انگلیسی حذف شد. لینک دانلود رزومه به «دربارهٔ من» منتقل شد و عنوان اصلی برای صفحه‌خوان در بنر در دسترس است.

- حرکت حباب‌های فوتر به شناوری رو به بالا از خط جداکننده با بزرگ شدن و محو تدریجی تبدیل شد. مسیر، اندازه، شفافیت و زمان‌بندی هر هفت حباب در Playwright با مرجع در عرض‌های ۱۴۴۰ و ۳۹۰ پیکسل تطابق داشت. مکث خارج از دید، حالت کاهش حرکت، بیلد Vite و ۵۹ تست با ۸۴۲ assertion تأیید شدند.

- گالری زیر «دربارهٔ من» از تصاویر منتخب پروژه‌های منتشرشده می‌خواند. در فرم Projects، بخش Project gallery برای هر تصویر گزینهٔ Show in home gallery دارد. گزینه برای تصاویر قبلی خاموش است و گالری خالی پنهان می‌شود. مهاجرت افزودنی روی MySQL محلی اجرا شد. ۵۹ تست با ۸۴۲ assertion، بیلد Vite و Pint موفق بودند.

- فوتر خانه با کاشی‌های تماس و پروژه، برچسب متحرک دکمه‌های اجتماعی، ذرات شناور و جداکنندهٔ گرادیانی بازبینی شد. هاور کارت‌های بالای فوتر با حرکت قاب آیکن، سایه، دایرهٔ پس‌زمینه و فلش تنظیم شد. کاروسل شبکه‌های اجتماعی از موقعیت پیوستهٔ اسکرول برای بزرگ و واضح شدن کارت‌ها استفاده می‌کند. Playwright هر دو زبان و پوسته را در چهار عرض و حرکت کاروسل را با کشیدن لمسی و کنترل‌های دسکتاپ بررسی کرد. ۵۹ تست با ۸۳۳ assertion و build تولید موفق بودند.

- کارت‌های بالای خانه چهار مهارت عمومی اول را به ترتیب بخش مهارت‌ها در زبان جاری نمایش می‌دهند. پنل Skills فیلد اختیاری Percentage با اعتبارسنجی عدد صحیح ۰ تا ۱۰۰ دارد. برای رکوردهای قبلی درصدی تعیین نشد و حلقه فقط در صورت ثبت درصد نمایش داده می‌شود. مهاجرت افزودنی روی MySQL محلی اجرا شد. ۵۹ تست با ۸۳۳ assertion، بیلد Vite و Pint موفق بودند.

- ردیف خدمات به لینک یکپارچه با کپسول قیمت تبدیل شد. FAQ خانه شماره را فقط روی سؤال بسته نشان می‌دهد و پاسخ با تغییر ارتفاع باز و بسته می‌شود. در کارت مقاله، فلش در فرورفتگی مستقل از تصویر قرار گرفت. فرم شبکه‌های اجتماعی فیلد اختیاری `Carousel image` برای JPEG، PNG و WebP دارد. تصاویر در فضای خصوصی ذخیره می‌شوند و فقط برای لینک عمومی پاسخ داده می‌شوند. مهاجرت افزودنی روی MySQL محلی اجرا شد. ۵۸ تست با ۸۱۵ assertion و build تولید عبور کردند. Playwright هر دو زبان و پوسته را در چهار عرض بررسی کرد و هاور خدمات، باز و بسته شدن FAQ، بارگذاری تصویر و فرورفتگی مقاله را تأیید کرد.

- تعامل‌های خانه تکمیل شدند. گالری با اسکرول جابه‌جا می‌شود و رنگ متن معرفی به‌تدریج تغییر می‌کند. عبارت بنر خدمات تایپ و پاک می‌شود و ورود سوابق کاری با اسکرول هماهنگ است. Hover خدمات و مقالات، حرکت متن و شمارهٔ FAQ، منوی شیشه‌ای، فرم تماس و ردیف پیوندهای فوتر بازبینی شدند. کاروسل شبکه‌های اجتماعی از پیوندهای واقعی پروژه استفاده می‌کند.
- تنظیم `Show above the footer` به مدیریت شبکه‌های اجتماعی اضافه شد. مهاجرت افزودنی روی MySQL محلی اجرا شد و کارت تماس فقط پیوندهای عمومی و انتخاب‌شده را نمایش می‌دهد. وضعیت انتخاب در حالت پیش‌فرض خاموش است. ۵۶ تست با ۷۷۹ assertion و build تولید موفق بودند. Playwright هر دو زبان و پوسته را در چهار عرض بررسی کرد و حرکت‌ها، منو، FAQ، فرم و کاروسل با دادهٔ آزمایشی تأیید شدند.

- محتوای پنل در MySQL لوکال با نمونه‌های فارسی و انگلیسی جایگزین شد. پروفایل، تنظیمات، دسته‌بندی‌ها، ۶ پروژه، ۹ تصویر پروژه، ۶ مقاله، ۴ خدمت، ۶ سؤال رایج، ۹ مهارت، ۳ سابقهٔ کاری، ۲ رکورد تحصیلی، ۴ پیوند، ۴ پیام و ۲ PDF رزومه آماده‌اند. حساب ادمین و فایل‌های قبلی حفظ شدند. نسخهٔ پشتیبان رکوردها خارج از مخزن و در یک پوشهٔ موقت خصوصی ذخیره شد. هر ۳۳ مسیر بررسی‌شده پاسخ موفق دادند. بیلد Vite و ۵۶ تست با ۷۷۶ assertion موفق بودند. بازبینی بصری در مرورگر انجام نشد.

- بازطراحی خانهٔ فارسی و انگلیسی با الهام از Xtrim Modern انجام شد. گالری دوطرفه با Hover و کنترل صفحه‌کلید متوقف می‌شود. کارت‌های پروژه در صورت وجود فضای کافی چسبان‌اند. هدر با جهت اسکرول جابه‌جا می‌شود، منوی موبایل پنل کناری دارد و FAQ خانه در هر لحظه یک پاسخ باز دارد. نام Hero از پروفایل همان زبان گرفته می‌شود. سکشن‌های تحصیلات و مهارت‌های واقعی، تصاویر و هویت پروژه و جریان فرم تماس حفظ شدند.
- استایل اختصاصی خانه به Utilityهای Tailwind 4.3.3 منتقل شد. `home-sections.css` و قواعد اختصاصی منسوخ در ورودی مشترک حذف شدند. حرکت گالری و ورود بعضی بخش‌ها با Web Animations API انجام می‌شود. در خانه فایل یا قاعدهٔ CSS سفارشی جدید، تگ `style` و استایل درون‌خطی وجود ندارد. کنترل CSS مشترک و قابلیت‌های صفحات داخلی حفظ شد.
- اعتبارسنجی با ۵۶ تست Feature و ۷۷۶ assertion، build تولید، بررسی نحو JavaScript و `git diff --check` موفق بود. Playwright هر دو زبان و پوسته را در ۱۴۴۰، ۱۲۸۰، ۷۶۸ و ۳۹۰ پیکسل و دادهٔ خالی و بلند را تا عرض ۳۲۰ پیکسل بررسی کرد. ساختار و رفتار منو، هدر، گالری، کارت‌ها، FAQ، دانلود و ارسال فرم با SQLite ایزوله سنجیده شد. ۱۴ تصویر قبل و بعد صفحات داخلی و ورود Filament در حالت یکسان رسانه تطابق پیکسلی داشتند.

- Redesigned the homepage below the hero using the site's existing palette and type. Added a two-row gallery of labeled design samples and a statement banner. Rebuilt the about section, numbered service rows, experience timeline, social previews, image-led articles, FAQ, contact banner and homepage footer. Existing data, routes, projects, skills, education and contact functions remain available. Production build and 19 focused tests (232 assertions) pass. Compared renders with the visual reference in Chrome using isolated fixture data at 1440px and 390px. Verified both text directions, image loading, FAQ controls, contact dialog and theme selection. Adjusted the mobile gallery after inspecting its first render.

- Hero reference follow-up: replaced the laptop illustration with the supplied portrait, added the reference's decorative Persian lettering and circular badge, and placed four explicitly labeled sample skill cards beneath the portrait. Existing profile details and links remain available. Production build and 18 focused tests (184 assertions) pass; browser visual comparison was not performed.

- Homepage hero visual update: centered the existing identity and laptop illustration in a layered, responsive composition inspired by the supplied reference, with existing profile content, actions, resume and social links retained. Hero styles use the existing theme colors and remain scoped to the home hero. The Vite production build and 18 focused tests (184 assertions) pass. Browser visual comparison remains pending; no running site was available in the browser inventory.

- Theme switching follow-up: the public header now offers a localized, keyboard-accessible light/dark toggle at all viewport sizes. Dark is the default regardless of OS preference; an explicit choice persists in browser storage, applies before styles load, and synchronizes across tabs. Light colors cover shared surfaces, listings/details, cards, and the contact dialog while retaining the accent sections. Filament's native theme switcher remains enabled, with its default explicitly set to dark; public and admin preferences are stored separately. No database or dependency changes.
- Theme verification passes: all 50 feature tests (662 assertions), production Vite build, JavaScript syntax and mocked interaction checks (toggle, persistence, storage events, unavailable storage), scoped Pint, and whitespace checks. Existing locale assertions allow the new HTML theme attribute; article sanitization checks still reject the injected script payload. Tests used isolated config/route cache paths. Live browser visual verification remains pending.

- README refresh: replaced the outdated planned-feature overview with current bilingual features, verified dependency versions, setup and single-admin commands, content/social icon management, asset locations, tests, deployment, and documentation links. Documentation-only change; local links, referenced paths, and whitespace were checked without running application tests or rebuilding unchanged assets.

- Public bilingual conversion, Phase 1 (routing and locale) is complete: Persian is assigned to `/`, `/projects`, and `/blog` and their detail pages; matching English pages live under `/en`. The contact POST has both locale routes, links stay in the current locale, and a language switch preserves detail slugs. Public HTML now sets `lang` and `dir` from the route. Filament remains at `/admin` in English. Existing slugs and data were not changed.
- Phase 1 verification passes: 39 tests (460 assertions), Vite production build, scoped Pint check, route cache/clear, and `git diff --check`. The repository-wide Pint check still flags pre-existing formatting in unrelated files. Public UI strings and database content remain English until the separately requested later phases.
- Public bilingual conversion, Phase 2 (public interface) is complete: static text on the home, project, and article pages now uses Laravel translations, with Persian strings at the root and original English strings under `/en`. Contact feedback, validation attributes/messages, pagination labels, headings, empty states, and accessibility labels are localized. Dates use locale-specific Gregorian month names; Persian pages have RTL typography and LTR email inputs. No database fields or admin pages were changed.
- Phase 2 verification passes: 41 tests (491 assertions), Vite production build, Blade and route cache/clear, scoped Pint, and `git diff --check`. Existing database content is still single-language and awaits Phase 3. Persian calendar conversion is not part of this phase.
- Public bilingual conversion, Phase 3 (content) is implemented: one additive migration provides nullable Persian public-text fields for profile, site settings, social links, skills/categories, experience, education, project categories, technologies, projects/images, and blog categories/posts. English Filament forms expose these fields. English data, slugs, media, status, and relationships remain intact. Persian routes read Persian fields, omit records with missing primary Persian text, and return 404 for untranslated project/article details. Optional untranslated fields are omitted; image alt text uses the translated title when a Persian alt is absent. The current sitemap excludes inaccessible Persian details, and the English detail language switch goes to the Persian list if its translation is missing.
- Phase 3 automated checks pass: 43 tests (531 assertions), Vite production build, Blade and route cache/clear, scoped Pint for changed files, and `git diff --check`. Live MySQL migration and browser verification remain pending because the sandbox cannot connect to the configured server. Run `php artisan migrate` on the host before using the new Persian fields; no destructive database command is needed.
- Public bilingual conversion, Phase 4 (details, contact, files) is complete: project and article details were verified in both languages, including localized body text, image descriptions, and shared protected image routes. Each home page now links only the available PDF for its own language; resume downloads declare their content language. Contact validation, success feedback, redirects, and rate-limit feedback were verified for Persian and English. Persian article code blocks retain left-to-right direction.
- Phase 4 verification passes: 47 tests (600 assertions), Vite production build, Blade and route cache/clear, scoped Pint, and `git diff --check`. No new database migration or dependency was added in this phase. Live MySQL/browser verification of bilingual content remains pending until the additive Phase 3 migration is applied on the host.
- Public bilingual conversion, Phase 5 (SEO and sitemap) is complete: localized pages use locale-specific canonical URLs and paired pages emit reciprocal `hreflang` links (`fa-IR` and `en`). Untranslated English-only project/article details do not claim a Persian alternate. Paginated indexes retain page-specific canonical metadata and omit alternate-language metadata when page correspondence is uncertain. The sitemap now includes home and listing URLs in both languages, published English details, and Persian detail URLs only when the required translation fields are present; translated detail entries include both alternates. XML and robots sitemap reference were verified.
- Phase 5 verification passes: 47 tests (615 assertions), Vite production build, Blade and route cache/clear, scoped Pint, and `git diff --check`. No schema or package changes. Live host migration and browser checks remain pending as noted for Phase 3.

- Phase 0 planning documents remain in place.
- Phase 1 application scaffold is installed: Laravel 13.37.0, Livewire 4.4.7, Filament 5.10.2, Tailwind 4, and Vite 8.3.4. Composer and npm lockfiles exist.
- MySQL is the configured application connection; SQLite in memory is used only for automated tests. The local `.env` has an application key and user-provided database settings; it is ignored by Git.
- Filament admin panel is available at `/admin`, with login at `/admin/login`, no public registration, and explicit `is_admin` authorization. A `portfolio:create-admin` command creates the single administrator after migration.
- User/session migration is written. Filament assets are generated locally and regenerated by Composer's autoload script. Git is initialized on `main`.
- `composer validate` and PHP syntax checks pass. Three focused feature tests pass (17 assertions), including a real Filament login attempt for regular and admin users. `npm run build` passes.
- The owner ran `php artisan migrate` successfully against the configured database, created the administrator with `php artisan portfolio:create-admin`, and confirmed the panel works. Phase 1 acceptance criteria are met.
- Phase 2 public design is complete: responsive home, project index/detail, and article index/detail shells; reusable Blade layout, section headings and cards; dark Tailwind theme; accessible desktop/mobile navigation, skip link, focus states and reduced-motion styling. All temporary professional content is explicitly labeled as placeholder.
- Phase 2 adds no database tables or dependencies. Unknown project/article slugs return 404 until content management arrives in later phases. The automated suite passes (6 tests, 34 assertions), the Vite production build passes, and PHP syntax and route checks pass.
- Phase 3 code is implemented: profile singleton settings page, social link and skill category/skill Filament CRUD, four additive tables and Eloquent relationships. The home page and public branding use configured profile data; only visible links and skills in visible categories appear, ordered by `sort_order`. Empty states are shown when data is absent. Proficiency appears as text.
- Phase 3 automated checks pass: 12 tests (104 assertions), Vite production build, Blade compilation, route checks, PHP syntax checks and `git diff --check`. No new dependencies or seed claims were added.
- Phase 3 MySQL migration and live admin verification remain pending. The Codex sandbox still cannot connect to the configured MySQL server (`SQLSTATE[HY000] [2002] Operation not permitted`); the owner must run `php artisan migrate` in the host terminal and check the panel there before live acceptance is confirmed.
- Phase 4 code is implemented: seven additive tables for experience, education, project categories/projects, technologies, the project/technology pivot, and ordered images. Filament management covers all content, including image uploads through the project form. The home page shows ordered visible timelines and featured published projects; project listing/details render only published records whose publish time has arrived. Draft and future slugs and their images return 404. Optional links hide when absent, and project prose is escaped plain text.
- Phase 4 automated checks pass: 20 tests (210 assertions), Vite production build, Blade compilation, route checks, PHP syntax checks and `git diff --check`. Upload tests cover accepted images, unsupported types, invalid dimensions and oversized files. No new package or invented portfolio content was added.
- Phase 4 MySQL migration and live panel verification remain pending because the sandbox cannot connect to the configured server. Run `php artisan migrate` in the host terminal; this applies any pending Phase 3 and Phase 4 migrations without deleting existing data.
- Phase 5 code is implemented: additive blog category/post tables, Filament category and article management, rich article editor, category relationship, SEO fields, and validated featured image uploads with alt descriptions. The public home, article index and detail pages render only published posts whose publish time has arrived. Rich article HTML is sanitized; draft/future slugs and images return 404.
- Phase 5 automated checks pass: 25 tests (291 assertions), Vite production build, Blade compilation, route checks, PHP syntax checks and `git diff --check`. No new package or invented article content was added.
- Phase 5 MySQL migration and live panel verification cannot be performed from this sandbox (`SQLSTATE[HY000] [2002] Operation not permitted`). Run `php artisan migrate` in the host terminal to apply any pending migrations, then verify the article editor and featured image upload in the admin panel.
- Phase 6 code is implemented: an additive migration for contact messages, resume files and singleton site settings; server-validated contact POST with CSRF, honeypot, five-per-minute rate limit and redirect feedback; administrator-only message list/details and mark-read action; Filament pages for English/Persian PDF resumes and site settings. Resume links appear only for existing verified PDFs, with controlled downloads. Site name and default description use configured settings when present.
- Phase 6 automated checks pass: 32 tests (370 assertions), Vite production build, Blade compilation, route checks, PHP syntax checks and `git diff --check`. Upload tests cover invalid PDF content, file type/size and sharing image validation. No new package or invented contact information was added.
- Phase 6 MySQL migration and live panel verification could not run in this sandbox (`SQLSTATE[HY000] [2002] Operation not permitted`). Run `php artisan migrate` in the host terminal to apply any pending migrations, then verify contact, resume upload/download and settings in the browser.
- Phase 7 readiness code is implemented: page-specific SEO, Open Graph, Twitter and canonical metadata; a sitemap restricted to published content; robots.txt; and a controlled sharing-image route. Pagination has distinct titles/descriptions/canonical URLs. The review confirmed private media routes, admin access checks, eager-loaded card relations, escaped public fields, alt text, focus states and reduced-motion support. Image cards now declare dimensions and async decoding. Deployment steps are in `docs/DEPLOYMENT.md`; no dependency or database change was added.
- Phase 7 focused tests cover metadata, pagination, sitemap publication rules, robots.txt and sharing-image availability. The full suite passes (36 tests, 427 assertions); Vite production build, Blade compilation, route listing, PHP syntax checks, Pint and `git diff --check` pass. `php artisan optimize` also completes, including route caching; its generated caches were cleared afterward for the local development environment.
- Live production and MySQL checks remain pending because `php artisan migrate:status` cannot connect to the configured MySQL server from this sandbox (`SQLSTATE[HY000] [2002] Operation not permitted`). The owner must run pending migrations and verify the site on the target host. Phase 7 itself adds no migration.

## Environment note

- The Codex sandbox cannot open the local MySQL connection (`SQLSTATE[HY000] [2002] Operation not permitted`). The owner verified Phase 1 migration and panel access in the host terminal; later live database state cannot be verified from this sandbox.

## Publication note

- Real biographical, career, skill, project, and article content is still needed before publication. Original feature delivery phases are complete; the owner has separately approved the visual refresh phases recorded in `docs/ROADMAP.md`.

## Visual refresh

- Homepage hero refinement: added a mint/teal gradient with subtle dot texture, a translucent role badge, stronger title spacing, refined action buttons, and layered circular framing with decorative code symbols around the existing laptop image. Consolidated duplicate hero layout rules; logical positioning retains RTL/LTR support and phone layouts stack below 640px. Existing content, links, images, and database remain unchanged. Production build, 15 focused public/profile/locale/theme tests (158 assertions), and `git diff --check` pass. Test cache paths were isolated from host caches. Live browser visual verification was not performed.

- Social icons follow-up: the existing Social Links admin resource now offers network icon selection, with automatic URL detection when left empty. GitHub, LinkedIn, Instagram, Telegram, WhatsApp, X/Twitter, YouTube, and generic website icons are supported. Visible localized records appear next to the contact message button and in every public footer; ordering and translation visibility rules are preserved. No migration or dependency added. Production build, scoped Pint, `git diff --check`, and 10 profile/social/locale tests pass (119 assertions), including admin icon saving and footer visibility across locales.

- Contact banner/modal follow-up: the homepage contact section is a compact teal banner with the paper-plane illustration, pink message button, and icon links for configured social/email destinations. The existing protected POST form now opens in a native dialog with keyboard focus containment, Escape/close/backdrop dismissal, restored trigger focus, and background scroll locking. Validation/rate-limit errors reopen the dialog with existing input; success feedback stays in the banner. No dependency or database change. Build, JavaScript syntax check, and `git diff --check` pass; 14 contact/locale tests pass (187 assertions), including dialog visibility markers, retained invalid input, and success state. Test config and route cache paths were isolated to avoid existing host caches; browser interaction review remains pending.

- Visual Phase 1 (shared visual foundation) is complete: public design tokens now use the reference's charcoal base and teal, pink, and yellow accents with a subtle dotted background. The shared header has pill navigation, a contact action, locale switch, and responsive menu; the footer now has grouped navigation and a return-to-top link. RTL/LTR routes retain the same shared layout.
- Visual Phase 1 verification passes: full feature suite (47 tests, 615 assertions), Vite production build, and `git diff --check`. No routes, content records, migrations, or dependencies changed.
- Visual Phase 2 (home page) is complete: the home page follows the reference's section order and color blocks, with CSS-built code illustrations, grouped skill chips, project/article highlights, timeline, and contact form. The existing profile, published-content, résumé, social-link, and contact data are used; empty states and Persian/English text remain supported. Homepage-only card variants leave the index/detail card styling for the next phase.
- Visual Phase 2 verification passes: full feature suite (47 tests, 615 assertions), Vite production build, and `git diff --check`. No routes, content records, migrations, or dependencies changed.
- Visual Phase 3 (internal pages) is complete: project and article indexes now use illustrated headers, responsive card grids, localized pagination, and styled empty states. Detail pages use accent headers, metadata, technology tags, project image galleries, and readable content panels. Existing routes, localized text, SEO metadata, publication visibility, secure media routes, and sanitized article rendering remain in place.
- Visual Phase 3 verification passes: full feature suite (47 tests, 615 assertions), Vite production build, and `git diff --check`. No routes, content records, migrations, or dependencies changed.
- Visual Phase 4 (final review) is complete: responsive breakpoints, RTL/LTR grid placement, link destinations, keyboard focus, and reduced-motion rules were audited. Pink surfaces were darkened for white text (5.47:1 contrast); pink metadata on dark surfaces uses a separate light token (6.25:1). Focus rings use dark or light colors on the bright teal, yellow, and pink sections. All 47 feature tests (615 assertions), the production asset build, and `git diff --check` pass.
- A live browser screenshot could not be captured because the sandbox rejected binding the local Laravel preview server. The final layout review therefore used the responsive CSS, Blade output exercised by feature tests, and compiled production assets; a host browser preview remains available for visual confirmation.
- Typography follow-up: Dana Regular and Bold TrueType files are bundled through Vite and applied only to Persian pages; font metadata confirms Persian coverage. English pages keep the system font stack.
- Logo follow-up: the owner-provided transparent PNG is displayed in the shared public header and footer in both locales, with responsive sizing, preserved aspect ratio, and localized accessible text. Production build and public locale tests pass (3 tests, 33 assertions).
- Hero layout follow-up: the homepage laptop illustration and text now sit side by side from the small-screen breakpoint (640px); phone-width layouts remain stacked, with a more compact title at intermediate widths. The production build and public locale route tests pass.
- Homepage illustration refresh: replaced the CSS laptop, technology tiles, about terminal, and contact glyph with four coordinated 3D illustrations generated using the built-in image tool. Transparent WebP copies live in `public/images/illustrations/` (about 198 KiB combined); prompts and asset paths are recorded in `docs/ILLUSTRATIONS.md`. Intrinsic dimensions preserve aspect ratios; below-the-fold assets load lazily. Obsolete illustration CSS was removed. Production build, `git diff --check`, alpha checks, and six public page/locale tests (48 assertions) pass. Tests used an isolated `APP_CONFIG_CACHE` path because the existing application config cache otherwise forces MySQL; the host cache was preserved. The generated images were inspected directly; a live browser preview was not available in this session.

## Frequently asked questions follow-up

- Added Filament FAQ management at `/admin/faqs`: create, edit, delete, search, English/Persian question and plain-text answer fields, display ordering, and publication toggle (draft by default). Persian translation fields must be supplied together. Existing single-admin authorization applies.
- Public home pages show the first five published localized questions with accessible native disclosures and a link to all questions. `/faqs` and `/en/faqs` list all published questions, with instant browser search across questions and answers, Persian/Arabic letter normalization, and a no-results message. Search controls progressively enhance the complete server-rendered list; answers remain available without JavaScript. Header/mobile/footer links, localized SEO alternates, and sitemap entries are included.
- Added only the `faqs` table, with a publication/order/id index; no dependencies, seed content, or existing data changes. The additive migration ran successfully against local MySQL using approved host access. Database design is recorded in `docs/DATABASE.md`.
- Verification: full feature suite (53 tests, 715 assertions), including FAQ tests (3 tests, 53 assertions), production Vite build, JavaScript syntax, mocked instant-search interactions (Persian letters, question/answer matching, no results, clear), scoped Pint, and whitespace checks pass. Live browser visual verification was not performed.

## Display-only services — owner-requested extension

- Added Filament Services management at `/admin/services`: create, edit, delete, publish/unpublish and display ordering, with required name, plain-text description, implementation duration and price. Duration/price remain strings with a 255-character server validation limit. Optional Persian translations follow existing bilingual content rules; all four translations are needed for Persian display. No calculations, checkout, booking, uploads, new dependencies or invented service content.
- Added a reusable escaped service card, a homepage section showing the first three published localized services, and complete listings at `/services` and `/en/services`. Shared desktop/mobile/footer navigation, localized metadata/alternates and sitemap include the listings.
- The additive services migration ran successfully on local MySQL through approved host access. Existing tables and records were preserved.
- Verification: full feature suite passed (56 tests, 770 assertions) before the additional duration/price validation assertion; final focused service tests passed (3 tests, 60 assertions). Production Vite build, scoped Pint, isolated route cache/clear and whitespace checks passed. Live browser visual verification was not performed.

## وضعیت کاری در صفحهٔ اصلی

- در فرم Profile پنل Filament گزینهٔ وضعیت کاری اضافه شد. گزینه‌های آماده همکاری، مشغول به کار، آماده پذیرش پروژه فریلنس و فعلاً امکان همکاری ندارم با برچسب فارسی و انگلیسی در نشان کنار تصویر صفحهٔ اصلی نمایش داده می‌شوند. انتخاب خالی نشان را پنهان می‌کند.
- مهاجرت افزودنی ستون اختیاری `profiles.work_status` روی MySQL محلی اجرا شد. تنها مدیر از طریق فرم موجود پروفایل می‌تواند وضعیت را ثبت کند.
- آزمون اختصاصی نمایش دوزبانه، تغییر، رد مقدار نامعتبر و پنهان‌سازی با ۱۵ بررسی موفق بود. ساخت Vite، Pint و بررسی فاصله‌ها گذشت. در مجموعهٔ کامل ۵۵ آزمون گذشت و ۵ آزمون مربوط به نمایش مهارت‌ها و سوابق در چیدمان فعلی ناموفق بود. بررسی بصری در مرورگر انجام نشد.

- بازطراحی نشان وضعیت کاری به شکل دایره‌ای با حلقهٔ چرخان، پس‌زمینهٔ درخشان و نقطهٔ متحرک انجام شد. پس‌زمینهٔ نشان پشت تصویر و متن وضعیت در لایهٔ خوانا قرار می‌گیرد. انیمیشن‌ها تنظیم کاهش حرکت سیستم را رعایت می‌کنند. ساخت Vite، آزمون وضعیت کاری (۱۵ بررسی) و بررسی فاصله‌ها گذشت. بررسی بصری در مرورگر انجام نشد.

- نشان وضعیت کاری با الهام از نمونه‌های نشان وضعیت و حلقه‌های متحرک بازطراحی شد. حلقه‌های درخشان با سرعت‌های متفاوت می‌چرخند، نقطهٔ رنگی وضعیت حرکت دارد و متن خوانا روی تصویر قرار می‌گیرد. کاهش حرکت سیستم رعایت شده است. ساخت Vite و آزمون وضعیت کاری (۱۵ بررسی) موفق بود. مرورگر محلی وضعیت انتخاب‌شده‌ای نداشت، بنابراین ظاهر نشان در آن بررسی نشد.

- متن داخل نشان وضعیت کاری در هر دو زبان به عبارت کوتاه انگلیسی با تایپوگرافی ایتالیک Georgia تغییر کرد و بج بالای متن حذف شد. متن فارسی برای صفحه‌خوان حفظ شد. ساخت Vite، آزمون وضعیت کاری (۱۵ بررسی) و بررسی فاصله‌ها گذشت. نمایش بصری در مرورگر بررسی نشد.

## ارقام فارسی فونت دانا

- نسخه‌های معمولی و ضخیم Dana Persian Digits از پروژهٔ nistNet اضافه شدند و با محدودۀ یونیکد ارقام ۰ تا ۹ لاتین در صفحات فارسی اعمال می‌شوند. ساخت Vite موفق بود. از هشت آزمون صفحات عمومی، هفت مورد گذشت و شکست شناخته‌شدهٔ مربوط به متن حالت خالی مهارت‌ها تکرار شد.

## پالت رنگ صفحهٔ اصلی

- رنگ‌های بنفش صفحهٔ اصلی، دکمه‌ها، کارت پروژهٔ منتخب، گرادیان‌ها و حالت‌های تعاملی در `resources/css/app.css` متمرکز شدند. برای آزمایش یک طیف دیگر مقدار عددی `--home-accent-hue-shift` را تغییر دهید. پیش‌فرض ۰ است و رنگ پایهٔ پس‌زمینهٔ هر دو حالت مستقل از آن است.
- ساخت Vite، شش آزمون مسیرهای عمومی و دوزبانه با ۴۹ بررسی و بررسی فاصله‌ها موفق بودند. بررسی مرورگری تکمیل نشد.
- پس‌زمینهٔ صفحهٔ اصلی در حالت روشن و تاریک و لایهٔ پشت پنجرهٔ تماس از همان متغیر تغییر طیف پیروی می‌کنند. مقدار فعلی ۴۵- حفظ شد. ساخت Vite و شش آزمون مسیرهای عمومی با ۴۹ بررسی گذشتند.
- انتخابگر پایینِ چپ صفحهٔ اصلی در هر دو زبان اضافه شد. شش پالت آماده، اسلایدر طیف زنده و بازنشانی به مقدار CSS دارد. انتخاب در مرورگر کاربر ذخیره می‌شود. در Chrome با عرض ۳۲۰ و ۳۹۰ پیکسل، دو حالت روشن و تاریک، تغییر فوری پس‌زمینه، کلیدهای اسلایدر، بستن با Escape، ماندگاری بین مسیرهای زبانی و بازنشانی بررسی شدند. بیلد Vite، بررسی نحو JavaScript و شش آزمون مسیرهای عمومی با ۴۹ بررسی گذشتند.
- هر دو سر گرادیان کارت‌های عمومی تماس، از جمله گیت‌هاب، به پالت صفحهٔ اصلی متصل شدند. رنگ‌های اختصاصی اینستاگرام و تلگرام حفظ شدند. بیلد Vite و شش آزمون مسیرهای عمومی گذشتند.
- تغییر رنگ و بازنشانی پالت بین تب‌های باز همگام شدند. بازنشانی تنها انتخاب ذخیره‌شدهٔ پالت را حذف می‌کند و مقدار پیش‌فرض CSS را برمی‌گرداند. بررسی شبیه‌سازی‌شدهٔ ذخیره، حذف و همگام‌سازی، بیلد Vite و شش آزمون مسیرهای عمومی موفق بودند.

## منوی صفحهٔ اصلی

- منوی دسکتاپ و موبایل خانهٔ فارسی و انگلیسی از یک فهرست مشترک برای پیوند به بخش‌های همان صفحه استفاده می‌کنند. اسکرول نرم مطابق تنظیم کاهش حرکت سیستم است و منوی موبایل هنگام انتخاب پیوند بسته می‌شود. کلید تغییر زبان در سربرگ در دسترس است.
- ساخت Vite و ۹ آزمون مسیرهای دوزبانه، خدمات و پرسش‌های متداول با ۱۴۶ بررسی موفق بودند. اسکرول در مرورگر بررسی نشد.
- ظاهر منوی خانه با نوار کپسولی در دسکتاپ، ردیف‌های فلش‌دار در موبایل، دکمه‌های گرد و حالت‌های هاور و فوکوس هماهنگ با پالت به‌روز شد. ساخت Vite و ۵ آزمون زبان و پوسته با ۵۷ بررسی موفق بودند. ظاهر در مرورگر بررسی نشد.
- پس‌زمینهٔ رنگی سربرگ و نوار میانی خانه حذف شد و گرادیان زیر سربرگ به حاشیهٔ گرد دور گزینه‌های وسط منتقل شد. ساخت Vite و ۵ آزمون زبان و پوسته با ۵۷ بررسی موفق بودند. ظاهر در مرورگر بررسی نشد.
- گرادیان حاشیهٔ منوی دسکتاپ در هر دو انتها رنگ کامل دارد تا قوس چپ و راست محو نشوند. ساخت Vite و ۵ آزمون زبان و پوسته با ۵۷ بررسی موفق بودند. ظاهر در مرورگر بررسی نشد.
- در خانهٔ موبایل، منوی همبرگری با نوار شیشه‌ای و بیضی ثابت در پایین صفحه جایگزین شد. پنج پیوند خدمات، پروژه‌ها، خانه، سوالات متداول و تماس آیکن‌های خطی هم‌سبک دارند. خانه در مرکز است و انتخابگر پالت بالای نوار قرار می‌گیرد.
- ساخت Vite، بررسی نحو JavaScript، Pint و ۱۰ آزمون مرتبط با ۱۴۹ بررسی موفق بودند. پیش‌نمایش Chrome در عرض ۳۲۰ پیکسل فارسی و تاریک و ۳۹۰ پیکسل انگلیسی و روشن، تراز آیکن‌ها، ثابت‌ماندن نوار، هر پنج پیوند، دسترسی با کیبورد، فاصلهٔ انتخابگر پالت و پنهان‌شدن نوار در دسکتاپ را تأیید کرد.
- ترتیب نوار موبایل خانه به خدمات، پروژه‌ها، خانه، تماس و بیشتر تغییر کرد. پنل «بیشتر» چهار پیوند باقی‌ماندهٔ منوی دسکتاپ را از همان فهرست می‌گیرد. رفتار بازشدن از پایین و دستگیرهٔ کشیدن بر اساس منوی موبایل nistNet پیاده شد. پنل با ضربدر، لمس بیرون، Escape، انتخاب لینک یا کشیدن کافی به پایین بسته می‌شود.
- ساخت Vite، بررسی نحو JavaScript، Pint و ۱۰ آزمون مرتبط با ۱۶۳ بررسی موفق بودند. در شبیه‌سازی لمسی Chrome فارسی ۳۲۰ پیکسل و انگلیسی ۳۹۰ پیکسل، تارشدن پس‌زمینه، حرکت پنل، انیمیشن خروج، بازکردن دوباره بعد از کشیدن، لینک سوالات متداول، بازگشت فوکوس و بسته‌شدن هنگام تغییر عرض به دسکتاپ بررسی شدند.
- سربرگ دسکتاپ خانه با سطح نیمه‌شفاف، هاور خطی پیوندها، آیکن‌های SVG خورشید و ماه، گرادیان رفت‌وبرگشتی تمام‌عرض و حرکت ملایم لوگو به‌روز شد. منوی شناور پیام از پایین راست باز می‌شود و فرم موجود، بخش تماس و راه‌های پیام‌رسانی عمومی پیکربندی‌شده را در دسترس می‌گذارد.
- بیلد Vite، بررسی نحو JavaScript و ۱۷ آزمون مرتبط با ۲۵۳ بررسی موفق بودند. در پیش‌نمایش Chrome عرض‌های ۹۹۲، ۱۲۸۰ و ۳۲۰ پیکسل، تعویض پوسته، نمایش انیمیشن‌ها، تنظیم کاهش حرکت، بازشدن و بستن گزینه‌های تماس، برگشت فوکوس از فرم و فاصله از منوی موبایل بررسی شدند.
- افکت درخشش لوگوی سربرگ در خانه و صفحات داخلی فعال شد و تنظیم کاهش حرکت سیستم رعایت می‌شود. ساخت Vite و ۶ آزمون مسیرهای دوزبانه و پوسته با ۹۹ بررسی موفق بودند. نمایش بصری در مرورگر بررسی نشد.
- پیوندهای منوی دسکتاپ خانه کنار لوگو قرار گرفتند. فاصلهٔ ۲۷ پیکسلی پیوندها و نقطهٔ ۶ پیکسلی با فاصلهٔ ۹ پیکسل از متن از CSS مرجع Xtrim اندازه‌گیری شدند. در هاور فقط رنگ نقطه به رنگ هاور پوسته تغییر می‌کند. ساخت Vite و ۱۰ آزمون مرتبط با ۱۶۳ بررسی موفق بودند. نمایش بصری در مرورگر بررسی نشد.
- درخشش لوگوی سربرگ با حرکت رفت‌وبرگشتی و تغییر جهت تدریجی تنظیم شد تا در انتهای هر عبور پرش نداشته باشد. ساخت Vite و ۶ آزمون مسیرهای دوزبانه و پوسته با ۹۹ بررسی موفق بودند.
- درخشش لوگو یک‌طرفه شد. نوار درخشش در ابتدا و انتهای چرخه بیرون از محدودهٔ لوگو قرار می‌گیرد تا تکرار آن پرش قابل دید ایجاد نکند. ساخت Vite و ۶ آزمون مرتبط با ۹۹ بررسی موفق بودند.
- مدت هر دور درخشش لوگو از ۲ به ۴ ثانیه افزایش یافت. ساخت Vite و ۶ آزمون مرتبط با ۹۹ بررسی موفق بودند.
- بیرون‌زدگی دکمه‌های سربرگ خانه با جایگزینی حاشیهٔ بیرونی منوی تمام‌عرض با فاصلهٔ داخلی اصلاح شد. در مرورگر، خانهٔ فارسی در عرض‌های ۱۵۱۲ و ۳۹۰ پیکسل بدون اسکرول افقی بود و دکمه‌های قابل‌مشاهده داخل سربرگ قرار داشتند. ساخت Vite و ۱۳ آزمون مرتبط با ۱۷۹ بررسی موفق بودند.

## سایهٔ نشان قیمت خدمات

- نشان قیمت خدمات در صفحهٔ اصلی فارسی و انگلیسی با سایهٔ `0 6px 16px -6px` و ترکیب ۴۵ درصدی رنگ فعال پالت به‌روز شد. ساخت Vite و ۹ آزمون خدمات، پوسته و مسیرهای دوزبانه با ۱۵۹ بررسی موفق بودند. ظاهر در مرورگر بررسی نشد.
- خط عمودی ۴ پیکسلی در لبهٔ راست ردیف‌های خدمات خانه با هاور یا فوکوس از وسط باز می‌شود و هنگام خروج جمع می‌شود. مدت و منحنی حرکت و محوشدن مطابق CSS مرجع Xtrim و رنگ هماهنگ با پالت خانه است. رفتار فوکوس در مرورگر تأیید شد. ساخت Vite و ۹ آزمون مرتبط با ۱۵۹ بررسی موفق بودند.
- عکس اصلی صفحهٔ خانه با دامنهٔ ۱۵ پیکسل و چرخهٔ ۳ ثانیه‌ای مطابق CSS مرجع Xtrim شناور شد. تنظیم کاهش حرکت سیستم رعایت می‌شود. ساخت Vite و ۶ آزمون مرتبط با ۹۹ بررسی موفق بودند.
- اتصال انیمیشن به عکس اصلی با کلاس اختصاصی برقرار شد. در مرورگر محلی پس از بارگذاری مجدد، حرکت عمودی تا حدود ۱۵ پیکسل تأیید شد. ساخت Vite و ۶ آزمون مرتبط موفق بودند.

## رفع خطای ورود ادمین

- فایل‌های کامپایل‌شدهٔ Blade با مالکیت متفاوت در کش محلی باعث خطای دسترسی هنگام تنظیم زمان فایل می‌شدند. پس از اجرای `php artisan view:clear`، مسیر `/admin/login` پاسخ ۲۰۰ داد و فرم ورود نمایش داده شد. سه آزمون پایه با ۱۷ بررسی، با مسیر مستقل برای کش Blade، موفق بودند.

## رفع خطای آپلود رزومه

- دسترسی خواندن و نوشتن `www-data` روی پوشهٔ خصوصی رزومه و زیرپوشه‌های `en` و `fa` در محیط محلی فعال شد. ماسک ACL قبلی دسترسی PHP را مسدود کرده بود. ۷ آزمون مرتبط با ۹۰ بررسی و بیلد Vite موفق بودند. آپلود فایل کاربر در پنل انجام نشد. در زمان بررسی جدول رزومه خالی بود و مسیرهای دانلود پاسخ ۴۰۴ داشتند.

## حالت فعال خانه در منوی موبایل

- آیکن خانه با پس‌زمینهٔ گرادیانی ملایم و برچسب هماهنگ با پالت مشخص شد. وضعیت صفحهٔ فعلی با `aria-current` و فوکوس صفحه‌کلید با حاشیهٔ مستقل نشان داده می‌شود. ظاهر نسخهٔ فارسی در هر دو پوسته در مرورگر بررسی شد. بیلد Vite و ۱۰ آزمون مرتبط با ۱۶۳ بررسی موفق بودند.

- دکمهٔ مرکزی خانه در منوی موبایل طبق نمونه به دایرهٔ برآمده با آیکن سفید تبدیل شد. نام پیوند برای صفحه‌خوان حفظ شد. ظاهر و بازگشت به ابتدای خانه در مرورگر تأیید شد.

## دکمه‌های بخش دربارهٔ من

- دکمهٔ «سوابق کاری» با گرادیان پالت و فلش خطی، و دکمهٔ «دریافت رزومه» با حاشیه و آیکن دانلود به‌روز شدند. چیدمان در عرض کم به سطر بعد می‌رود و حرکت هاور با تنظیم کاهش حرکت غیرفعال می‌شود. در مرورگر محلی نمایش هر دو پیوند و اعمال استایل دکمهٔ اصلی بررسی شد. ساخت Vite و ۱۳ آزمون مرتبط با ۱۸۹ بررسی موفق بودند.
- در هاور، هر دو دکمه همراه آیکن ۳ پیکسل بالا می‌روند و هاله‌ای از رنگ فعال سایت زیرشان ظاهر می‌شود. در حالت کاهش حرکت، هاله بدون جابه‌جایی ظاهر می‌شود. ساخت Vite و ۶ آزمون مرتبط با ۹۹ بررسی موفق بودند.

## اندازهٔ دکمه‌های شناور

- اندازهٔ دکمهٔ پالت رنگ از عرض ۹۹۲ پیکسل به بالا با دکمهٔ راه‌های تماس برابر شد. هر دو در موبایل ۴۸ × ۴۸ و در دسکتاپ ۵۶ × ۵۶ پیکسل‌اند. ساخت Vite و ۶ آزمون مرتبط با ۹۹ بررسی موفق بودند.

## رنگ متن دربارهٔ من هنگام اسکرول

- در پوستهٔ تیره، رنگ پایهٔ متن `#ddd6fe` است و واژه‌ها با اسکرول به `#fff` می‌رسند. برای خوانایی در پوستهٔ روشن، رنگ‌ها از همان پالت روشن گرفته می‌شوند. ساخت Vite و ۶ آزمون مرتبط با ۹۹ بررسی موفق بودند.
- در پوستهٔ تیره، رنگ پایهٔ متن «دربارهٔ من» با شفافیت ۵۰٪ نمایش داده می‌شود و واژه‌های روشن‌شده با اسکرول سفید کامل‌اند. ساخت Vite و ۶ آزمون مرتبط با ۹۹ بررسی موفق بودند.
- شروع روشن‌شدن واژه‌ها از ۸۸٪ به ۷۸٪ ارتفاع پنجره جابه‌جا شد تا کاربر حدود یک‌دهم ارتفاع پنجره بیشتر اسکرول کند. نقطهٔ پایان همان ۳۰٪ است. بررسی نحو JavaScript، ساخت Vite و ۶ آزمون مرتبط با ۹۹ بررسی موفق بودند.


## ظاهر بخش سوابق کاری

- اندازه و وزن تیتر، تاریخ، عنوان شغلی، نام شرکت و توضیحات بر اساس بخش تجربه‌های Xtrim تنظیم شد. کارت‌ها از پالت فعال سایت استفاده می‌کنند و در هاور با تغییر رنگ و سایه بالا می‌آیند. چیدمان در موبایل تک‌ستونه است و در دسکتاپ کارت‌ها دو طرف خط زمان قرار می‌گیرند.
- ساخت Vite و Pint موفق بودند. در مرورگر، نمای ۵۶۶ و ۱۲۸۰ پیکسل، پوسته‌های روشن و تیره و حرکت هاور بررسی شدند. از ۱۴ آزمون مرتبط، ۱۲ مورد گذشت و انتظارهای مربوط به نمایش تحصیلات و گالری پروژه شکست خوردند.

## اسلایدر شبکه‌های اجتماعی

- قاب دور سکشن حذف شد. هر اسلاید فقط تصویر بارگذاری‌شده را نمایش می‌دهد و فلش‌های ناوبری کنار اسلایدر قرار دارند. دکمهٔ «دنبال کنید» از سبک اصلی سایت و علامت «+» استفاده می‌کند. آیکن قابل آپلود در Social Links هم‌زمان با اسلاید فعال تغییر می‌کند.
- مهاجرت افزایشی در دیتابیس محلی اجرا شد و دسترسی سرویس وب به پوشهٔ خصوصی تصاویر بازیابی شد. ساخت Vite، چهار آزمون متمرکز با ۸۹ بررسی و مرور اسلایدر در عرض معمول و ۳۹۰ پیکسل موفق بودند. اجرای کامل ProfileAndSkillsTest سه شکست در انتظارهای قدیمی متن معرفی و نمایش مهارت‌ها داشت.
- در اصلاح بعدی، قاب گرد و لایه‌دار، حاشیهٔ مورب، نسبت ۴ به ۵ و ظاهر محو کارت‌های کناری بازگشتند. داخل کارت فقط تصویر بارگذاری‌شده قرار دارد. ساخت Vite، چهار آزمون با ۹۰ بررسی و بازبینی چیدمان در مرورگر موفق بودند.

- نشان بالای فوتر از همان وضعیت کاری پروفایل در پنل مدیریت استفاده می‌کند. برچسب ترجمه‌شده و رنگ وضعیت هماهنگ‌اند و اگر وضعیت تنظیم نشده باشد، نشان پنهان می‌شود. ساخت Vite و آزمون مرتبط موفق بودند.

- در کارت پروژه‌های منتخب، دکمهٔ «مشاهدهٔ پروژه» در موبایل در ردیف سربرگ کارت و سمت مقابل عنوان قرار گرفت. ساخت Vite موفق بود.

## آیکن و رنگ شبکه‌های اجتماعی

- گزینه‌های بله و ایتا با SVGهای ارسالی به مدیریت پیوندهای اجتماعی اضافه شدند. آیکن و رنگ کارت‌های بالای فوتر از گزینهٔ انتخابی یا دامنهٔ پیوند تشخیص داده می‌شوند. هر شبکهٔ پشتیبانی‌شده گرادیان خودش را دارد و پیوندهای وب‌سایت عمومی از پالت سایت استفاده می‌کنند.
- ساخت Vite، Pint و چهار آزمون مرتبط با ۹۳ بررسی موفق بودند.

## لوگوی سربرگ و فوتر برای هر زبان و پوسته

- سربرگ و فوتر از چهار فایل WebP موجود در `public/images` استفاده می‌کنند. نسخهٔ سفید روی پوستهٔ تیره و نسخهٔ مشکی روی پوستهٔ روشن نمایش داده می‌شود. تعویض پوسته هر دو لوگو را بدون بارگذاری مجدد به‌روز می‌کند.
- بارگذاری و نمایش هر چهار ترکیب زبان و پوسته در مرورگر تأیید شد. ساخت Vite و هشت آزمون پوسته و مسیرهای دوزبانه با ۱۴۵ بررسی موفق بودند.

## دکمهٔ تماس تلفنی

- فیلد اختیاری شمارهٔ تماس عمومی به Site settings اضافه شد. شماره با ارقام انگلیسی وارد می‌شود و فاصله، پرانتز و خط تیره پیش از ذخیره حذف می‌شوند. دکمهٔ تماس در هر دو زبان کنار دکمهٔ گفت‌وگو ظاهر می‌شود و پیوند شماره‌گیر دارد. با خالی کردن فیلد، دکمه پنهان می‌شود.
- مهاجرت افزایشی روی دیتابیس محلی اجرا شد و صفحهٔ خانه پاسخ ۲۰۰ داد. ساخت Vite، بررسی Pint و ۱۰ آزمون تماس و تنظیمات با ۱۳۴ بررسی موفق بودند.

## رفع خطای ۵۰۰ پس از حذف تماس از منو

- سربرگ فقط وقتی پیوند «ارتباط با من» را نمایش می‌دهد که گزینهٔ تماس در منو تعریف شده باشد. مسیرهای محلی خانهٔ فارسی، خانهٔ انگلیسی و خدمات پاسخ ۲۰۰ دادند. بیلد Vite و ۱۳ آزمون با ۱۹۵ بررسی موفق بودند.

## جایگاه پیوند تماس

- پیوند تماس کنار تغییر زبان در سربرگ و در کارت فوتر نمایش داده می‌شود. در خانه و صفحات داخلی به بخش تماس نسخهٔ همان زبان می‌رود. نبود پیوند در منوهای دسکتاپ و موبایل در HTML محلی خانهٔ فارسی، خانهٔ انگلیسی و خدمات بررسی شد. بیلد Vite و ۱۳ آزمون با ۱۹۵ بررسی موفق بودند.
- متن قبلی «ارتباط با من» در دکمهٔ سربرگ بازگردانده شد و در خروجی محلی هر دو زبان بررسی شد. بیلد Vite و ۱۳ آزمون مرتبط موفق بودند.

## صفحهٔ جزئیات خدمات و پیکربندی پروژه

- خدمات منتشرشده از خانه و فهرست به صفحهٔ جزئیات فارسی و انگلیسی پیوند دارند. صفحه با توکن‌های Tailwind و اجزای فعلی سایت ساخته شده و معرفی، مزایا، امکانات پایه، خروجی‌ها، مراحل، شرایط، فناوری‌ها، پرسش‌های متداول، نمونه‌کارها و خدمات مرتبط را در صورت وجود محتوا نشان می‌دهد. مسیر مستقل هر سرویس در canonical، hreflang و نقشهٔ سایت به کار می‌رود.
- در Filament، فرم Services تب‌بندی شد و ماژول‌های قابل‌استفادهٔ مجدد، دسته‌بندی، قیمت اختصاصی، پیش‌نیازها، ناسازگاری‌ها و پکیج‌ها قابل تنظیم‌اند. هزینه‌ها به واحد کامل ارز انتخابی ذخیره می‌شوند. خلاصهٔ برآورد هزینهٔ توسعه و ماهانه را جدا نشان می‌دهد، واحدهای مشمول قیمت را یک بار حساب می‌کند و موارد توافقی را مشخص می‌کند. آخرین انتخاب معتبر در همان تب پس از تازه‌سازی بازمی‌گردد.
- درخواست همکاری با محاسبهٔ سرور، کنترل ضد هرزنامه و تصویر ثابت برآورد در Contact Messages ثبت می‌شود. وضعیت پیگیری و جزئیات برآورد در پنل در دسترس‌اند. مهاجرت افزودنی روی MySQL محلی اجرا شد و چهار سرویس و پنج پیام قبلی حفظ شدند. ماژول‌ها و پکیج‌های واقعی از پنل وارد می‌شوند.
- بیلد Vite، Pint، بررسی نحو JavaScript و ۲۸ آزمون مرتبط با ۴۸۷ بررسی موفق بودند. مجموعهٔ کامل ۶۳ آزمون موفق و همان ۱۲ شکست اجرای خط مبنا را داشت. Chrome با SQLite ایزوله هر دو زبان و پوسته را در چهار عرض بررسی کرد. اعمال پکیج، تغییر تعداد، پیش‌نیاز و ناسازگاری، بازیابی پس از تازه‌سازی، کار با صفحه‌کلید، ثبت درخواست و برآورد بدون JavaScript تأیید شدند.

## لینک‌های دموی سرویس

- تب Demo links در Services دو فیلد اختیاری برای لینک دموی سرویس و دموی پنل مدیریت دارد. هر لینک HTTP یا HTTPS به‌صورت دکمهٔ مستقل در صفحهٔ جزئیات سرویس منتشرشده، بالای فهرست پکیج‌ها نمایش داده می‌شود. دکمه‌ها برچسب فارسی و انگلیسی دارند و لینک را در زبانهٔ جدید باز می‌کنند.
- مهاجرت افزایشی روی دیتابیس محلی اجرا شد. بیلد Vite، Pint و آزمون‌های متمرکز با ۶۷ بررسی موفق بودند. مجموعهٔ آزمون‌های سرویس ۹ موفقیت و همان سه شکست نسخهٔ قبل از تغییر را داشت.
- دکمه‌های دمو از استایل دکمه‌های «سوابق کاری» و «دانلود رزومه» در صفحهٔ اصلی استفاده می‌کنند. دموی سرویس گرادیان پالت فعال و دموی پنل مدیریت پس‌زمینه و حاشیهٔ پوسته را می‌گیرد. هر دو آیکن پیوند خارجی دارند. بیلد Vite و دو آزمون جزئیات سرویس با ۵۷ بررسی موفق بودند. ظاهر در مرورگر بررسی نشد.
