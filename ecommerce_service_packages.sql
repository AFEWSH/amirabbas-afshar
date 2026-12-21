-- E-commerce service and package catalog. Select the destination database before importing.
-- Requires the Laravel migrations through 2026_12_21_000001 and InnoDB.
-- Existing exact identities are preserved, including any prices added by an administrator.
-- Read the final import_status result. A BLOCKED result means no catalog rows were written.
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TEMPORARY TABLE IF NOT EXISTS tmp_ecommerce_catalog_20261221 (
    catalog_key VARCHAR(160) NOT NULL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    name_fa VARCHAR(255) NOT NULL,
    summary VARCHAR(255) NOT NULL,
    summary_fa VARCHAR(255) NOT NULL,
    value_proposition VARCHAR(255) NOT NULL,
    value_proposition_fa VARCHAR(255) NOT NULL,
    audience VARCHAR(255) NOT NULL,
    audience_fa VARCHAR(255) NOT NULL,
    feature_groups JSON NOT NULL,
    is_recommended TINYINT NOT NULL,
    sort_order INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO tmp_ecommerce_catalog_20261221 VALUES
    ('ecommerce-essential', 'Essential', 'فروشگاه پایه', 'Launch an independent online store and manage day-to-day sales in one place.', 'یک فروشگاه اینترنتی مستقل راه‌اندازی کنید و فروش روزمره را از یک پنل مدیریت کنید.', 'Everything you need to run an online store, from publishing products to fulfilling orders.', 'امکانات لازم برای ادارهٔ فروشگاه اینترنتی، از عرضهٔ محصولات تا تکمیل سفارش‌ها.', 'Small stores, social media sellers, home businesses and first-time online retailers.', 'فروشگاه‌های کوچک، فروشندگان شبکه‌های اجتماعی، کسب‌وکارهای خانگی و افرادی که تازه فروش آنلاین را آغاز می‌کنند.', '[
  {
    "title": "Store management",
    "title_fa": "مدیریت فروشگاه",
    "items": [
      {
        "label": "Manage products and categories",
        "label_fa": "مدیریت محصولات و دسته‌بندی‌ها"
      },
      {
        "label": "Manage brands",
        "label_fa": "مدیریت برندها"
      },
      {
        "label": "Set up product variants such as color and size",
        "label_fa": "تعریف تنوع کالا مانند رنگ و سایز"
      },
      {
        "label": "Define product specifications",
        "label_fa": "تعریف مشخصات فنی محصولات"
      },
      {
        "label": "Search and filter products",
        "label_fa": "جست‌وجو و فیلتر محصولات"
      },
      {
        "label": "Product wishlists",
        "label_fa": "فهرست علاقه‌مندی‌ها"
      },
      {
        "label": "Product reviews and ratings",
        "label_fa": "ثبت دیدگاه و امتیاز محصولات"
      },
      {
        "label": "Manage prices and stock",
        "label_fa": "مدیریت قیمت و موجودی کالا"
      },
      {
        "label": "Show original and discounted prices",
        "label_fa": "نمایش قیمت قبل و بعد از تخفیف"
      }
    ]
  },
  {
    "title": "Shopping and orders",
    "title_fa": "خرید و سفارش",
    "items": [
      {
        "label": "SMS sign-up and sign-in",
        "label_fa": "ثبت‌نام و ورود پیامکی"
      },
      {
        "label": "Customer account dashboard",
        "label_fa": "پنل کاربری مشتریان"
      },
      {
        "label": "Customer address book",
        "label_fa": "دفترچه آدرس مشتریان"
      },
      {
        "label": "Shopping cart",
        "label_fa": "سبد خرید"
      },
      {
        "label": "Online payments",
        "label_fa": "پرداخت آنلاین"
      },
      {
        "label": "Card-to-card payments",
        "label_fa": "پرداخت کارت‌به‌کارت"
      },
      {
        "label": "Manage shipping methods",
        "label_fa": "مدیریت روش‌های ارسال"
      },
      {
        "label": "Manage and track orders",
        "label_fa": "مدیریت و پیگیری سفارش‌ها"
      },
      {
        "label": "Issue and download PDF invoices",
        "label_fa": "صدور و دانلود فاکتور PDF"
      },
      {
        "label": "Manage cancellations, returns and refunds",
        "label_fa": "مدیریت لغو، مرجوعی و بازپرداخت سفارش"
      },
      {
        "label": "Essential order updates by SMS",
        "label_fa": "اطلاع‌رسانی پیامکی ضروری سفارش"
      },
      {
        "label": "Discount codes",
        "label_fa": "کد تخفیف"
      }
    ]
  },
  {
    "title": "Website administration",
    "title_fa": "مدیریت سایت",
    "items": [
      {
        "label": "Store admin panel",
        "label_fa": "پنل مدیریت فروشگاه"
      },
      {
        "label": "Manage customers",
        "label_fa": "مدیریت مشتریان"
      },
      {
        "label": "Basic sales reporting",
        "label_fa": "گزارش پایهٔ فروش"
      },
      {
        "label": "Manage banners",
        "label_fa": "مدیریت بنرها"
      },
      {
        "label": "Manage menus",
        "label_fa": "مدیریت منوها"
      },
      {
        "label": "Manage static pages",
        "label_fa": "مدیریت صفحات ثابت"
      },
      {
        "label": "Manage frequently asked questions",
        "label_fa": "مدیریت پرسش‌های متداول"
      },
      {
        "label": "Blog and articles",
        "label_fa": "وبلاگ و مقالات"
      },
      {
        "label": "Contact form",
        "label_fa": "فرم تماس با ما"
      },
      {
        "label": "Basic SEO settings",
        "label_fa": "تنظیمات پایهٔ سئو"
      },
      {
        "label": "Sitemap",
        "label_fa": "نقشهٔ سایت"
      }
    ]
  }
]', 0, 1),
    ('ecommerce-professional', 'Professional', 'فروشگاه حرفه‌ای', 'Includes everything in Essential, plus the features below.', 'شامل همهٔ امکانات فروشگاه پایه به‌همراه امکانات زیر است.', 'Grow sales with tools to attract customers, run campaigns and manage customer relationships.', 'با ابزارهای جذب مشتری، اجرای کمپین و مدیریت ارتباط با مشتریان، فروش خود را توسعه دهید.', 'Growing stores and businesses looking to increase sales, reach new customers and manage operations more closely.', 'فروشگاه‌ها و کسب‌وکارهای در حال رشد که می‌خواهند فروش را افزایش دهند، مشتریان تازه جذب کنند و عملیات خود را بهتر مدیریت کنند.', '[
  {
    "title": "Advanced store features",
    "title_fa": "امکانات پیشرفتهٔ فروشگاهی",
    "items": [
      {
        "label": "Compare products",
        "label_fa": "مقایسهٔ محصولات"
      },
      {
        "label": "Manage product sets",
        "label_fa": "مدیریت ست‌های محصولات"
      },
      {
        "label": "Manage product serial numbers",
        "label_fa": "مدیریت شماره‌سریال کالا"
      },
      {
        "label": "Flash sales",
        "label_fa": "فروش شگفت‌انگیز"
      },
      {
        "label": "Storewide discounts",
        "label_fa": "تخفیف‌های عمومی"
      },
      {
        "label": "Manage exchange requests",
        "label_fa": "مدیریت درخواست‌های تعویض کالا"
      },
      {
        "label": "Advanced return and exchange settings",
        "label_fa": "تنظیمات پیشرفتهٔ مرجوعی و تعویض"
      },
      {
        "label": "Photo uploads by buyers",
        "label_fa": "ثبت تصاویر توسط خریداران"
      },
      {
        "label": "Product pros and cons in reviews",
        "label_fa": "ثبت نقاط قوت و ضعف محصولات"
      }
    ]
  },
  {
    "title": "Marketing and sales growth",
    "title_fa": "بازاریابی و افزایش فروش",
    "items": [
      {
        "label": "Customer analytics dashboard",
        "label_fa": "داشبورد تحلیل مشتریان"
      },
      {
        "label": "Traffic source reporting",
        "label_fa": "گزارش منابع ورود کاربران"
      },
      {
        "label": "Purchase funnel analysis",
        "label_fa": "تحلیل قیف تبدیل خرید"
      },
      {
        "label": "Product view reporting",
        "label_fa": "گزارش بازدید محصولات"
      },
      {
        "label": "Identify abandoned carts",
        "label_fa": "شناسایی سبدهای خرید رهاشده"
      },
      {
        "label": "Discount code performance reports",
        "label_fa": "گزارش اثربخشی کدهای تخفیف"
      },
      {
        "label": "SMS management center",
        "label_fa": "مرکز مدیریت پیامک"
      },
      {
        "label": "Manual and automated SMS sending",
        "label_fa": "ارسال دستی و خودکار پیامک"
      },
      {
        "label": "SMS delivery status reports",
        "label_fa": "گزارش وضعیت تحویل پیامک‌ها"
      },
      {
        "label": "SMS marketing campaigns",
        "label_fa": "کمپین‌های بازاریابی پیامکی"
      },
      {
        "label": "Create audience groups",
        "label_fa": "ایجاد گروه‌های مخاطبان"
      },
      {
        "label": "Scheduled email sending",
        "label_fa": "ارسال ایمیل زمان‌بندی‌شده"
      }
    ]
  },
  {
    "title": "Business administration",
    "title_fa": "مدیریت کسب‌وکار",
    "items": [
      {
        "label": "Customer wallets with withdrawals and advanced settlement reserved for Advanced",
        "label_fa": "کیف پول مشتریان، بدون قابلیت برداشت و تسویهٔ پیشرفته"
      },
      {
        "label": "Customer support tickets",
        "label_fa": "سیستم تیکت پشتیبانی مشتریان"
      },
      {
        "label": "Manage ticket categories and priorities",
        "label_fa": "مدیریت دسته‌بندی و اولویت تیکت‌ها"
      },
      {
        "label": "Manage multiple admin accounts",
        "label_fa": "مدیریت چند کاربر ادمین"
      },
      {
        "label": "Define roles and permissions",
        "label_fa": "تعریف نقش‌ها و سطوح دسترسی"
      },
      {
        "label": "Extended sales reports",
        "label_fa": "گزارش‌های تکمیلی فروش"
      },
      {
        "label": "Record and manage expenses",
        "label_fa": "ثبت و مدیریت هزینه‌ها"
      }
    ]
  },
  {
    "title": "SEO and content management",
    "title_fa": "سئو و مدیریت محتوا",
    "items": [
      {
        "label": "SEO audits",
        "label_fa": "ممیزی سئو"
      },
      {
        "label": "Automated SEO templates",
        "label_fa": "قالب‌های خودکار سئو"
      },
      {
        "label": "Manage redirects",
        "label_fa": "مدیریت ریدایرکت‌ها"
      },
      {
        "label": "404 page reporting",
        "label_fa": "گزارش صفحات ۴۰۴"
      },
      {
        "label": "Page builder",
        "label_fa": "صفحه‌ساز"
      }
    ]
  }
]', 1, 2),
    ('ecommerce-advanced', 'Advanced', 'فروشگاه پیشرفته', 'Includes everything in Professional, plus the features below.', 'شامل همهٔ امکانات فروشگاه حرفه‌ای به‌همراه امکانات زیر است.', 'Manage online sales, finance, marketing and your affiliate network in one system.', 'فروش آنلاین، امور مالی، بازاریابی و شبکهٔ همکاری در فروش را در یک سامانه مدیریت کنید.', 'Larger businesses that need coordinated sales, finance, marketing and affiliate operations.', 'کسب‌وکارهای بزرگ‌تر و مجموعه‌هایی که به مدیریت یکپارچهٔ فروش، امور مالی، بازاریابی و شبکهٔ همکاران فروش نیاز دارند.', '[
  {
    "title": "Affiliate sales",
    "title_fa": "سیستم همکاری در فروش",
    "items": [
      {
        "label": "Dedicated affiliate dashboard",
        "label_fa": "پنل اختصاصی همکاران فروش"
      },
      {
        "label": "Individual affiliate marketing links",
        "label_fa": "لینک اختصاصی بازاریابی"
      },
      {
        "label": "Dedicated affiliate storefronts",
        "label_fa": "فروشگاه اختصاصی همکاران"
      },
      {
        "label": "Manage affiliate sign-ups",
        "label_fa": "مدیریت ثبت‌نام همکاران"
      },
      {
        "label": "Affiliate tiers",
        "label_fa": "سطح‌بندی همکاران"
      },
      {
        "label": "Set commission rates",
        "label_fa": "تعیین درصد پورسانت"
      },
      {
        "label": "Calculate and manage sales commissions",
        "label_fa": "محاسبه و مدیریت پورسانت فروش"
      },
      {
        "label": "Affiliate performance reports",
        "label_fa": "گزارش عملکرد همکاران"
      }
    ]
  },
  {
    "title": "Consignment sales",
    "title_fa": "سیستم فروش امانی",
    "items": [
      {
        "label": "Manage consignment stock",
        "label_fa": "مدیریت کالاهای امانی"
      },
      {
        "label": "Manage advance payments",
        "label_fa": "مدیریت پیش‌پرداخت"
      },
      {
        "label": "Finalize purchase items",
        "label_fa": "قطعی‌کردن اقلام خرید"
      },
      {
        "label": "Manage affiliate consignment purchase settings",
        "label_fa": "مدیریت تنظیمات خرید امانی همکاران"
      }
    ]
  },
  {
    "title": "Advanced finance",
    "title_fa": "سیستم مالی پیشرفته",
    "items": [
      {
        "label": "Financial dashboard",
        "label_fa": "داشبورد مالی"
      },
      {
        "label": "Full wallet management",
        "label_fa": "مدیریت کامل کیف پول"
      },
      {
        "label": "Manage withdrawal requests",
        "label_fa": "مدیریت درخواست‌های برداشت"
      },
      {
        "label": "Manage settlements",
        "label_fa": "مدیریت تسویه‌حساب"
      },
      {
        "label": "General ledger",
        "label_fa": "دفتر کل مالی"
      },
      {
        "label": "Debt reporting",
        "label_fa": "گزارش بدهی‌ها"
      },
      {
        "label": "Reconcile transactions and payments",
        "label_fa": "تطبیق تراکنش‌ها و پرداخت‌ها"
      },
      {
        "label": "Profit and loss statement",
        "label_fa": "صورت سود و زیان"
      },
      {
        "label": "Cancellation and return reporting",
        "label_fa": "گزارش ابطال و مرجوعی"
      },
      {
        "label": "Financial reporting on exchanges",
        "label_fa": "گزارش مالی تعویض کالا"
      },
      {
        "label": "Inventory value and turnover reporting",
        "label_fa": "گزارش ارزش و گردش موجودی"
      },
      {
        "label": "Value-added tax reporting",
        "label_fa": "گزارش مالیات بر ارزش افزوده"
      },
      {
        "label": "Affiliate financial reports",
        "label_fa": "گزارش‌های مالی همکاران"
      }
    ]
  },
  {
    "title": "Advanced marketing analytics",
    "title_fa": "تحلیل پیشرفتهٔ بازاریابی",
    "items": [
      {
        "label": "RFM customer segmentation",
        "label_fa": "دسته‌بندی مشتریان به روش RFM"
      },
      {
        "label": "Customer retention analysis",
        "label_fa": "تحلیل نگهداشت مشتریان"
      },
      {
        "label": "Customer value analysis",
        "label_fa": "تحلیل ارزش مشتریان"
      },
      {
        "label": "Geographic sales analysis",
        "label_fa": "تحلیل جغرافیایی فروش"
      },
      {
        "label": "Frequently bought together analysis",
        "label_fa": "تحلیل کالاهایی که با هم خریداری می‌شوند"
      },
      {
        "label": "Marketer and affiliate performance analysis",
        "label_fa": "تحلیل عملکرد بازاریابان و همکاران"
      },
      {
        "label": "Discount effectiveness analysis",
        "label_fa": "تحلیل اثربخشی تخفیف‌ها"
      }
    ]
  }
]', 0, 3)
ON DUPLICATE KEY UPDATE catalog_key = VALUES(catalog_key);

SET @ecommerce_slug = 'ecommerce-store-development';
SET @ecommerce_name = 'E-commerce Website Design and Development';
SET @ecommerce_name_fa = 'طراحی و توسعهٔ فروشگاه اینترنتی';

START TRANSACTION;
SET @ecommerce_status = 'BLOCKED: incompatible catalog schema';
SET @ecommerce_service_id = NULL;
SET @ecommerce_schema_ok = 0;

SELECT
    (SELECT COUNT(*) FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('services', 'service_packages')
       AND ENGINE = 'InnoDB') = 2
    AND EXISTS (
        SELECT INDEX_NAME FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'services' AND NON_UNIQUE = 0
        GROUP BY INDEX_NAME HAVING COUNT(*) = 1 AND MAX(COLUMN_NAME) = 'slug'
           AND COUNT(SUB_PART) = 0
    )
    AND EXISTS (
        SELECT INDEX_NAME FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'service_packages' AND NON_UNIQUE = 0
        GROUP BY INDEX_NAME HAVING COUNT(*) = 1 AND MAX(COLUMN_NAME) = 'catalog_key'
           AND COUNT(SUB_PART) = 0
    )
    AND @@foreign_key_checks = 1
    AND EXISTS (
        SELECT 1 FROM information_schema.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'service_packages'
          AND COLUMN_NAME = 'service_id' AND REFERENCED_TABLE_SCHEMA = DATABASE()
          AND REFERENCED_TABLE_NAME = 'services' AND REFERENCED_COLUMN_NAME = 'id'
    )
    AND (SELECT COUNT(*) FROM tmp_ecommerce_catalog_20261221) = 3
INTO @ecommerce_schema_ok;

-- Resolve only the stable service slug. Never attach packages to a name match alone.
SELECT id INTO @ecommerce_service_id
FROM services WHERE slug = @ecommerce_slug AND @ecommerce_schema_ok FOR UPDATE;

SELECT CASE
    WHEN NOT @ecommerce_schema_ok THEN 'BLOCKED: incompatible catalog schema'
    WHEN EXISTS (
        SELECT 1 FROM services
        WHERE (id = @ecommerce_service_id AND
               (NOT (BINARY slug <=> BINARY @ecommerce_slug)
                OR NOT (BINARY name <=> BINARY @ecommerce_name)
                OR NOT (BINARY name_fa <=> BINARY @ecommerce_name_fa)))
           OR ((name = @ecommerce_name OR name_fa = @ecommerce_name_fa)
               AND NOT (id <=> @ecommerce_service_id))
    ) THEN 'BLOCKED: ambiguous e-commerce service'
    WHEN EXISTS (
        SELECT 1 FROM service_packages AS current_package
        JOIN tmp_ecommerce_catalog_20261221 AS incoming
          ON current_package.catalog_key = incoming.catalog_key
          OR (current_package.service_id = @ecommerce_service_id
              AND (current_package.name = incoming.name OR current_package.name_fa = incoming.name_fa))
        WHERE NOT (current_package.service_id <=> @ecommerce_service_id)
           OR NOT (BINARY current_package.catalog_key <=> BINARY incoming.catalog_key)
           OR NOT (BINARY current_package.name <=> BINARY incoming.name)
           OR NOT (BINARY current_package.name_fa <=> BINARY incoming.name_fa)
           OR EXISTS (
               SELECT 1 FROM service_package_modules
               WHERE service_package_id = current_package.id
           )
    ) THEN 'BLOCKED: conflicting package identity or module associations'
    ELSE 'READY'
END INTO @ecommerce_status;

INSERT INTO services (
    slug, name, name_fa, description, description_fa, value_proposition, value_proposition_fa,
    duration, price, price_fa, base_amount, online_pricing, is_published, sort_order, created_at, updated_at
)
SELECT
    @ecommerce_slug, @ecommerce_name, @ecommerce_name_fa,
    'Design and development of an independent online store for businesses launching online sales or expanding an existing operation. Choose from Essential, Professional and Advanced.',
    'طراحی و توسعهٔ فروشگاه اینترنتی مستقل برای کسب‌وکارهایی که می‌خواهند فروش آنلاین را آغاز کنند یا فروشگاه فعلی خود را توسعه دهند. این سرویس در سه پکیج پایه، حرفه‌ای و پیشرفته ارائه می‌شود.',
    'Choose the tools your business needs to launch, grow or manage online sales.',
    'امکانات مورد نیاز کسب‌وکارتان را برای راه‌اندازی، رشد یا مدیریت فروش آنلاین انتخاب کنید.',
    '', '', NULL, NULL, 0, 1, 0, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
WHERE @ecommerce_status = 'READY' AND @ecommerce_service_id IS NULL;

SET @ecommerce_service_id = COALESCE(@ecommerce_service_id, IF(ROW_COUNT() = 1, LAST_INSERT_ID(), NULL));

INSERT INTO service_packages (
    service_id, catalog_key, name, name_fa, summary, summary_fa, value_proposition, value_proposition_fa,
    audience, audience_fa, feature_groups, base_amount, inherit_service_price,
    is_recommended, is_active, sort_order, created_at, updated_at
)
SELECT
    @ecommerce_service_id, incoming.catalog_key, incoming.name, incoming.name_fa,
    incoming.summary, incoming.summary_fa, incoming.value_proposition, incoming.value_proposition_fa,
    incoming.audience, incoming.audience_fa, incoming.feature_groups, NULL, 0,
    incoming.is_recommended, 1, incoming.sort_order, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
FROM tmp_ecommerce_catalog_20261221 AS incoming
LEFT JOIN service_packages AS current_package ON current_package.catalog_key = incoming.catalog_key
WHERE @ecommerce_status = 'READY' AND @ecommerce_service_id IS NOT NULL AND current_package.id IS NULL
ORDER BY incoming.sort_order;

-- Commit only when all three keys resolve to the expected service and titles.
SELECT IF(@ecommerce_status = 'READY',
    IF(@ecommerce_service_id IS NOT NULL AND (
        SELECT COUNT(*) FROM service_packages AS current_package
        JOIN tmp_ecommerce_catalog_20261221 AS incoming ON current_package.catalog_key = incoming.catalog_key
        WHERE current_package.service_id = @ecommerce_service_id
          AND BINARY current_package.name = BINARY incoming.name
          AND BINARY current_package.name_fa = BINARY incoming.name_fa
    ) = 3, 'OK: e-commerce catalog available', 'BLOCKED: catalog import incomplete'),
    @ecommerce_status
) INTO @ecommerce_status;

SET @ecommerce_finish = IF(@ecommerce_status LIKE 'OK:%', 'COMMIT', 'ROLLBACK');
PREPARE ecommerce_finish FROM @ecommerce_finish;
EXECUTE ecommerce_finish;
DEALLOCATE PREPARE ecommerce_finish;
SELECT @ecommerce_status AS import_status;
