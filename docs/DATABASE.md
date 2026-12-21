# Database design

All tables use an `id` primary key and timestamps unless noted. Add foreign keys and indexes for relationships, publication queries, and display ordering. Migration details are finalized in the implementing phase.

| Table | Important fields | Relationship / notes |
| --- | --- | --- |
| `users` | name, email (unique), password, is_admin | One authorized administrator; only accounts explicitly marked `is_admin` can access Filament. |
| `profiles` | full_name, title, specialization, introduction, background, expertise, interests, approach, contact_email | Singleton profile; long text for editable sections. |
| `social_links` | label, url, icon_key, sort_order, is_visible | Administrator-configured links, including GitHub and LinkedIn. |
| `skill_categories` | name, slug (unique), sort_order, is_visible | Has many skills. |
| `skills` | skill_category_id, name, icon_key, proficiency, percentage (nullable), sort_order, is_visible | Proficiency: familiar/intermediate/advanced. Homepage skill cards display percentage when set (0–100). |
| `work_experiences` | company, job_title, employment_type, location, start_date, end_date, is_current, description, responsibilities, achievements, sort_order, is_visible | Text fields can hold concise prose/bullets. |
| `educations` | institution, degree, field_of_study, start_date, end_date, description, sort_order, is_visible | Independent timeline entries. |
| `project_categories` | name, slug (unique) | Has many projects. |
| `projects` | project_category_id, title, slug (unique), summary, body, role, challenges, solutions, github_url, live_url, is_featured, status, published_at, sort_order, seo_title, seo_description | `status` draft/published; nullable external URLs. |
| `technologies` | name, slug (unique) | Shared vocabulary for projects. |
| `project_technology` | project_id, technology_id | Unique pair. |
| `project_images` | project_id, path, alt_text, sort_order | Has many ordered images. |
| `blog_categories` | name, slug (unique) | Has many posts. |
| `blog_posts` | blog_category_id, title, slug (unique), excerpt, content, featured_image_path, featured_image_alt, status, published_at, seo_title, seo_description | Public only when published and publication time has arrived. Image description supports useful alt text. |
| `contact_messages` | name, email, subject, message, read_at | Stored submissions; no public read access. |
| `resume_files` | language (unique: `en`/`fa`), path, original_name | At most one PDF per language. |
| `site_settings` | site_name, default_seo_description, og_image_path, contact_phone | Singleton; keep narrow and extend only when needed. |

Use normalized category and technology relations. Do not add seed data claiming real experience or skill proficiency. Store file paths, not binary files. Index `status` with `published_at`, category foreign keys, `sort_order` where queried, and contact `created_at`.

## Public bilingual content extension

The additive `2026_10_17_000005_add_persian_public_content.php` migration adds nullable `_fa` counterparts to public text fields in profile, site settings, social links, skill categories and skills, experience, education, project categories and technologies, projects and their image alt text, blog categories and posts. Existing columns remain the English source and existing data is preserved. Slugs, dates, URLs, status, relationships, and uploads are shared between languages.

On Persian routes, projects require `title_fa` and `summary_fa`; articles require `title_fa`, `excerpt_fa`, and `content_fa`. Untranslated records are omitted from Persian lists and details return 404. Other untranslated optional fields are omitted. English routes continue to use the original columns. Both languages still obey the existing publication and visibility rules.

## Frequently asked questions

`faqs` stores English `question`/`answer`, nullable Persian `question_fa`/`answer_fa`, `is_published` (false by default), and nonnegative `sort_order`. A composite publication/order/id index supports public queries. The additive migration preserves existing tables. Persian public pages require both translated fields; answers are escaped plain text. The homepage selects the first five published records; the FAQ index exposes all published localized records for instant browser search.

## Services and project inquiries

Existing service display strings remain the legacy price and duration fields. The localized title and description determine whether the Persian detail is available. An optional slug provides the public URL, which falls back to the stable service ID. The migration adds the configurator without changing existing service or contact records.

| Data | Storage |
| --- | --- |
| Service overview, media, SEO, starting price and currency | `services` |
| Ordered, bilingual content rows for benefits, base features, deliverables, process and terms | `services.detail_sections` |
| Reusable module definitions and groups | `service_modules`, `service_module_categories` |
| Per-service prices, included units, default choices, requirements and visibility | `service_module_assignments` |
| Prerequisites and mutual exclusions | `service_module_dependencies`, `service_module_conflicts` |
| Package amounts, bilingual feature groups, catalog keys and optional module defaults | `service_packages`, `service_package_modules` |
| Reused projects, technologies, FAQs and related services | Service relationship tables |
| Inquiry workflow, filterable status, searchable contact information and sortable totals | `contact_messages` |
| Historical quote line items, quantities, names and timeline | Immutable `contact_messages.configuration` snapshot |

```mermaid
erDiagram
    SERVICES ||--o{ SERVICE_MODULE_ASSIGNMENTS : offers
    SERVICE_MODULES ||--o{ SERVICE_MODULE_ASSIGNMENTS : assigned_through
    SERVICE_MODULE_CATEGORIES o|--o{ SERVICE_MODULES : groups
    SERVICE_MODULES ||--o{ SERVICE_MODULE_DEPENDENCIES : defines
    SERVICE_MODULES ||--o{ SERVICE_MODULE_CONFLICTS : defines
    SERVICES ||--o{ SERVICE_PACKAGES : offers
    SERVICE_PACKAGES ||--o{ SERVICE_PACKAGE_MODULES : includes
    SERVICE_MODULE_ASSIGNMENTS ||--o{ SERVICE_PACKAGE_MODULES : configures
    SERVICES o|--o{ CONTACT_MESSAGES : receives
```

Amounts are whole units of the selected currency. A module default amount applies when its currency matches the service currency. An assignment override uses the service currency. Monthly and development costs are calculated separately. Covered units overlap between the service and package, so the estimate uses the greater included quantity. A missing price or a custom-quote item flags the estimate for review. The configured service or package duration is shown as provisional.

A package can store a localized value proposition and grouped feature lists independently of modules. Its optional unique catalog key identifies the same package across databases. A blank package amount inherits the service amount when inheritance is enabled and leaves the base open for a custom quote otherwise.

Removing catalog entries leaves historical inquiry snapshots intact. The optional service reference is cleared if its service is deleted.
