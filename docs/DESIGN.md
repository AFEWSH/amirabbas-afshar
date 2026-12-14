# Design direction

Dark developer portfolio based on `homepage-reference.png`: deep charcoal with a subtle dotted texture, bright teal, pink, and yellow accents, rounded color-block sections, strong headings, and readable body text. Keep color contrast and clear focus states. Use a text brand with a small code mark; no portrait is required.

## Layout

- Sticky responsive header with a pill-style navigation, accessible mobile menu, contact action, locale switch, and section anchors.
- Hero with name, title, specialization, short introduction, social links, projects CTA, and available resume links.
- Home sections follow the reference order: hero, selected projects, categorized skills, about, experience and education, latest articles, contact.
- Project and article indexes use spacious cards, illustrated headings, and accessible pagination; detail pages use clear metadata, image galleries, and readable long-form content.
- Footer repeats identity, social links, and current year.

## Components and behavior

Use a consistent content width, generous spacing, rounded surfaces, restrained hover transitions, semantic headings, keyboard focus, reduced-motion support, and responsive layouts. Reuse the reference's accent colors while keeping each section readable. Hero skill cards use optional admin-configured percentage rings. Grouped skills use textual proficiency labels. Avoid generic admin styling and empty link buttons. Images use useful alt text, responsive sizing, and lazy loading outside the first viewport.

Use Tailwind tokens for color/type/spacing. Keep English on the system font stack and use the locally bundled Dana Pro variable font for Persian, with no runtime external dependency. Keep markup easy to adapt to `dir="rtl"` later.

## Theme selection

Public pages default to dark and offer a light/dark button in the shared header, with localized labels and a browser-local preference applied before rendering. Light mode uses pale backgrounds, white surfaces, and dark text while preserving the teal, pink, and yellow accent blocks. Filament uses its native theme selector in the user menu with a dark default. Public and admin choices are independent.

## بازطراحی صفحهٔ اصلی بر اساس Xtrim Modern

این راهنما برای خانهٔ فارسی `/` و انگلیسی `/en` است. جهت و تایپوگرافی بخش‌های عمومی دیگر از قواعد پیشین همین سند پیروی می‌کنند. رنگ، عرض، فاصله و حالت‌های تعاملی با استایل محاسبه‌شدهٔ مرجع در ۱۴۴۰، ۱۲۸۰، ۷۶۸ و ۳۹۰ پیکسل سنجیده شدند. [مرجع طراحی](https://xtrim.codip.ir/modern/)

| موضوع | تصمیم اجرایی |
|---|---|
| رنگ تیره | بوم `#0f051d`، سطح `#1e1135`، مرز `#3b0764`، متن `#f3e8ff` و متن ثانویه `#c4b5d8`. |
| رنگ روشن | بوم `#f9f5ff`، سطح `#ffffff`، مرز `#e9d5ff`، متن `#1a0636` و متن ثانویه `#55446c`. |
| رنگ تأکید | بنفش اصلی `#7c3aed`، تأکید روشن `#a78bfa` و سطح کارت تایم‌لاین `#8750f7`. متن روی CTA روشن تیره است. Focus از بنفش روشن در پوستهٔ تیره و بنفش عمیق در پوستهٔ روشن استفاده می‌کند. |
| تایپوگرافی | Dana Pro متغیر و محلی برای فارسی و فونت سیستمی برای انگلیسی. تیتر سکشن ۳۲ تا ۵۰ پیکسل، نوشتهٔ نمایشی Hero تا ۱۳۵ پیکسل و متن اصلی ۱۶ پیکسل. نام بزرگ Hero از پروفایل در زبان مسیر و سپس از مقدار جایگزین همان زبان خوانده می‌شود. در موبایل نام خوانا همراه با اطلاعات و اقدامات پروفایل دیده می‌شود. |
| کانتینر و فاصله | حاشیهٔ پایه ۱۲ پیکسل. از ۵۷۶، ۷۶۸، ۹۹۲، ۱۲۰۰ و ۱۴۰۰ پیکسل، سقف بیرونی ۵۱۶، ۶۹۶، ۹۳۶، ۱۱۱۶ و ۱۲۹۶ پیکسل است. بخش‌های باکس‌شده سقف ۱۱۴۰ پیکسل دارند و در عرض کم ۱۰ پیکسل دیگر از هر لبه فاصله می‌گیرند. فاصله‌های پرتکرار ۸، ۱۲، ۱۶، ۲۰، ۲۴، ۲۸ و ۳۲ پیکسل‌اند. |
| Grid و Flex | نمونه‌های مهارت تا ۷۶۷ یک ستون و سپس دو ستون‌اند. نوشته‌ها در ۷۶۸ و ۱۰۲۵ از یک به دو و سپس سه ستون می‌رسند. پیش‌نمایش اجتماعی زیر ۱۰۲۵ یک ستون است. هدر ۷۲ پیکسل و نقطهٔ تغییر ناوبری ۹۹۲ پیکسل است. |
| سطح و سایه | گوشهٔ کارت مهارت ۱۰، اجتماعی ۱۲، خدمات ۱۴، FAQ و تایم‌لاین ۲۰ و تماس ۲۴ پیکسل است. گوشهٔ کارت پروژه تا ۴۰ پیکسل افزایش می‌یابد. تایم‌لاین از سایهٔ `0 10px 30px rgb(0 0 0 / 5%)` و پیش‌نمایش اجتماعی از `0 15px 40px rgb(0 0 0 / 35%)` استفاده می‌کند. ابعاد ذاتی تصاویر و نسبت قاب از قبل تعیین می‌شود. |
| تعامل | در خانه ابتدا سؤال اول FAQ باز است و با باز شدن سؤال دیگر بسته می‌شود. در عرض کمتر از ۹۹۲ پیکسل، منوی ثابت و شیشه‌ای پایین صفحه شامل خدمات، پروژه‌ها، خانه، تماس و بیشتر است. «بیشتر» گزینه‌های باقی‌ماندهٔ دسکتاپ را در پنل پایین صفحه با پس‌زمینهٔ تار نشان می‌دهد. پنل با ضربدر، لمس بیرون، Escape یا کشیدن دستگیره به پایین بسته می‌شود. هدر هنگام اسکرول پایین جمع می‌شود و هنگام اسکرول بالا یا فوکوس در دسترس است. کارت‌های پروژه در نمایی که برای همهٔ کارت‌ها فضای کافی دارد چسبان‌اند و کارت متمرکز در بالای پشته دیده می‌شود. |
| حرکت | موقعیت دو ردیف گالری با اسکرول صفحه در جهت مخالف تغییر می‌کند و با توقف اسکرول ثابت می‌ماند. دکمهٔ گالری حرکت آن را قفل می‌کند. متن معرفی کلمه‌به‌کلمه با اسکرول روشن می‌شود. عبارت وسط بنر تایپ و پاک می‌شود و کارت‌های تایم‌لاین با ورود به نما بالا می‌آیند. Hover، حالت شیشه‌ای منو و نوسان شماره و عرض عنوان FAQ با Variantهای Tailwind کنترل می‌شوند. کاهش حرکت سیستم محترم است. |

توکن‌های خانه و استایل تمام بخش‌های آن با Utilityها، Arbitrary Value و Arbitrary Variant در Blade تعریف می‌شوند. لوگو، تصاویر و متن پروژه از منابع موجود آن می‌آیند. نمونه‌های بصری برچسب نمایشی دارند و درصدهای آن‌ها به مهارت‌های واقعی تعمیم داده نمی‌شوند. ترتیب سکشن‌های مشترک از مرجع پیروی می‌کند. اطلاعات پروفایل، تحصیلات و مهارت‌های مدیریت‌شده به‌عنوان بخش‌های اختصاصی پروژه حفظ می‌شوند.

کاروسل شبکه‌های اجتماعی از الگوی کارت متمرکز و پیش‌نمایش‌های اطراف در کارفولیو الهام می‌گیرد و از لینک‌های عمومی پروژه استفاده می‌کند. کارت‌های کنار تماس فقط لینک‌هایی را نشان می‌دهند که گزینهٔ `Show above the footer` برای آن‌ها فعال است. این گزینه در نمایش لینک در خود فوتر یا کاروسل دخالت ندارد. [مرجع کارفولیو](https://rtlr.ir/311349)

تصویر هر کارت کاروسل از فیلد اختیاری `Carousel image` در همان رکورد شبکه می‌آید و در قاب ۴:۵ با حفظ نسبت تصویر جا می‌گیرد. لوگوی شبکه جایگزین تصویر تنظیم‌نشده است. کل ردیف خدمت به همان خدمت در فهرست خدمات پیوند دارد و هاور ردیف، شماره و کپسول قیمت را هم تغییر می‌دهد. شمارهٔ سؤال بسته در حالت عادی و هاور دیده می‌شود. هنگام باز شدن، عرض و فاصلهٔ شماره جمع می‌شود، متن سؤال به ابتدای ردیف می‌آید و خط عمودی علامت مثبت محو می‌شود. فلش مقاله در فرورفتگی گوشهٔ پایینِ راست و بیرون از لایهٔ تصویر قرار دارد.

پاسخ FAQ خانه با Web Animations API از ارتفاع فعلی تا ارتفاع محتوا یا صفر حرکت می‌کند. یک حرکت کامل ۳۰۰ میلی‌ثانیه طول می‌کشد و سرعت نزدیک ابتدا و انتها کمتر است. هنگام تعویض سؤال، حرکت دو پاسخ هم‌زمان آغاز می‌شود. تغییر جهت از ارتفاع همان لحظه ادامه پیدا می‌کند و مدت آن متناسب با مسیر باقی‌مانده کوتاه می‌شود. با فعال بودن کاهش حرکت، وضعیت بلافاصله اعمال می‌شود. بدون جاوااسکریپت، گروه‌بندی بومی `details` در دسترس است.

فوتر خانه شامل معرفی، کاشی‌های تماس و پروژه، ردیف دکمه‌های اجتماعی، ذرات متحرک، جداکنندهٔ گرادیانی و ردیف حقوق و بازگشت به بالاست. اولین لینک مطابق ترتیب مدیریت، حالت فعال اولیه را دارد. هاور و فوکوس برچسب همان دکمه را در عرض ۷۶۸ پیکسل به بالا باز می‌کنند و در موبایل دکمه‌ها به‌شکل آیکن باقی می‌مانند. کارت‌های بالای فوتر سایه، حرکت قاب آیکن، انبساط دایره‌ و حرکت مورب فلش دارند. در کاروسل، اندازه و وضوح هر کارت بر اساس فاصله‌اش از مرکز در همان فریم اسکرول تغییر می‌کند.

هفت حباب فوتر از خط جداکننده تا ۶۰ پیکسل بالا می‌روند، به‌تدریج بزرگ می‌شوند و پیش از شروع دور بعد محو می‌شوند. مدت و تأخیر شروع برای هر حباب جداگانه است. حرکت خارج از محدودهٔ دید مکث می‌کند و حالت کاهش حرکت را رعایت می‌کند.
