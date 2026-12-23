<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

return [
    // ============================================
    // AUTHENTICATION & AUTHORIZATION
    // ============================================
    'auth_required'                => 'يلزم تسجيل الدخول',
    'auth_required_detail'         => 'يجب تسجيل الدخول للوصول إلى هذا المورد.',
    'admin_access_required'        => 'يلزم صلاحية المسؤول',
    'broker_or_admin_access_required' => 'يلزم صلاحية المنسّق أو المسؤول',
    'super_admin_required'         => 'يلزم صلاحية المسؤول العام',
    'insufficient_permissions'     => 'صلاحيات غير كافية',

    // ============================================
    // RATE LIMITING
    // ============================================
    'rate_limit_exceeded'          => 'تم تجاوز الحد المسموح من الطلبات. يرجى المحاولة لاحقًا.',

    // ============================================
    // AG44 — TENANT PROVISIONING
    // ============================================
    'provisioning_field_required'      => 'الحقل :field مطلوب.',
    'provisioning_invalid_email'       => 'يرجى إدخال بريد إلكتروني صالح.',
    'provisioning_invalid_category'    => 'يرجى اختيار نوع مجتمع صالح.',
    'provisioning_slug_unavailable'    => 'رابط المجتمع هذا غير متاح (:reason). يرجى اختيار رابط آخر.',
    'provisioning_subdomain_unavailable' => 'هذا النطاق الفرعي مطلوب بالفعل. يرجى اختيار نطاق آخر.',
    'provisioning_too_recent'          => 'لقد أرسلت طلبًا خلال آخر 24 ساعة. سنتواصل معك قريبًا.',
    'provisioning_request_not_found'   => 'طلب الإنشاء غير موجود.',
    'provisioning_form_disabled'       => 'طلبات المجتمعات الجديدة متوقفة مؤقتًا. يرجى العودة قريبًا.',
    'provisioning_service_unavailable' => 'خدمة الإنشاء غير متاحة مؤقتًا.',
    'provisioning_submit_failed'       => 'تعذّر إرسال طلبك الآن. يرجى المحاولة بعد قليل.',
    'provisioning_reject_reason_required' => 'سبب الرفض مطلوب.',
    'provisioning_captcha_failed'      => 'يرجى الإجابة عن سؤال الأمان بشكل صحيح.',

    // ============================================
    // VALIDATION — GENERIC
    // ============================================
    'validation_failed'            => 'فشل التحقق',
    'missing_required_field'       => 'حقل مطلوب مفقود: :field',
    'text_too_long'                => 'النص طويل جدًا.',
    'no_fields_to_update'          => 'لا توجد حقول للتحديث',
    'no_fields_provided'           => 'لم يتم تقديم حقول للتحديث',
    'request_body_empty'           => 'محتوى الطلب فارغ',
    'invalid_id'                   => 'معرّف :resource غير صالح',
    'invalid_integer_field'        => 'يجب أن يكون :field عددًا صحيحًا غير سالب',
    'slug_already_in_use'          => 'المعرّف النصي (slug) مستخدم بالفعل',

    // ============================================
    // RESOURCE — NOT FOUND
    // ============================================
    'not_found'                    => ':model غير موجود.',
    'user_not_found'               => 'المستخدم غير موجود',
    'comment_not_found'            => 'التعليق غير موجود',
    'post_not_found'               => 'المنشور غير موجود',
    'cannot_hide_official_post'    => 'لا يمكن إخفاء الإعلانات الرسمية',
    'event_not_found'              => 'الفعالية غير موجودة',
    'listing_not_found'            => 'الإعلان غير موجود',
    'group_not_found'              => 'المجموعة غير موجودة',
    'invalid_group_type'           => 'نوع مجموعة غير صالح',
    'job_not_found'                => 'الوظيفة غير موجودة',
    'blog_post_not_found'          => 'مقالة المدونة غير موجودة',
    'review_not_found'             => 'التقييم غير موجود',
    'article_not_found'            => 'المقالة غير موجودة',
    'category_not_found'           => 'الفئة غير موجودة',
    'attribute_not_found'          => 'الخاصية غير موجودة',
    'page_not_found'               => 'الصفحة غير موجودة',
    'menu_not_found'               => 'القائمة غير موجودة',
    'menu_item_not_found'          => 'عنصر القائمة غير موجود',
    'plan_not_found'               => 'الخطة غير موجودة',
    'tenant_and_plan_required'     => 'الحقلان tenant_id و pay_plan_id مطلوبان.',
    'report_not_found'             => 'البلاغ غير موجود',
    'poll_not_found'               => 'الاستطلاع غير موجود',
    'newsletter_not_found'         => 'النشرة البريدية غير موجودة',
    'partnership_not_found'        => 'الشراكة غير موجودة',
    'template_not_found'           => 'القالب غير موجود',
    'role_not_found'               => 'الدور غير موجود',
    'note_not_found'               => 'الملاحظة غير موجودة',
    'task_not_found'               => 'المهمة غير موجودة',
    'contact_not_found'            => 'جهة الاتصال غير موجودة',
    'badge_not_found'              => 'الشارة غير موجودة لهذا المستخدم',
    'exchange_not_found'           => 'طلب التبادل غير موجود',
    'log_not_found'                => 'السجل غير موجود',
    'challenge_not_found'          => 'التحدي غير موجود',
    'segment_not_found'            => 'الشريحة غير موجودة',
    'webhook_not_found'            => 'الـ Webhook غير موجود',
    'subscriber_not_found'         => 'المشترك غير موجود',
    'deliverable_not_found'        => 'المُخرَج غير موجود',
    'insurance_cert_not_found'     => 'شهادة التأمين غير موجودة',
    'version_not_found'            => 'الإصدار غير موجود',
    'member_not_found'             => 'العضو غير موجود',
    'campaign_not_found'           => 'الحملة غير موجودة',
    'cron_job_not_found'           => 'المهمة المجدولة غير موجودة',
    'tenant_not_found'             => 'المجتمع غير موجود',
    'tenant_context_error'         => 'تعذّر تحديد سياق المجتمع',
    'legal_doc_not_found'          => 'المستند القانوني غير موجود',
    'document_not_found'           => 'المستند غير موجود',
    'api_key_not_found'            => 'مفتاح API غير موجود',
    'credit_agreement_not_found'   => 'اتفاقية الرصيد غير موجودة',
    'pending_request_not_found'    => 'طلب العضوية المعلّق غير موجود',

    // ============================================
    // VALIDATION — USERS
    // ============================================
    'first_name_required'          => 'الاسم الأول مطلوب',
    'last_name_required'           => 'اسم العائلة مطلوب',
    'valid_email_required'         => 'يلزم بريد إلكتروني صالح',
    'invalid_email'                => 'بريد إلكتروني غير صالح',
    'email_already_exists'         => 'يوجد مستخدم بهذا البريد الإلكتروني بالفعل',
    'password_min_length'          => 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل',
    'password_uppercase'           => 'يجب أن تحتوي كلمة المرور على حرف كبير واحد على الأقل',
    'password_lowercase'           => 'يجب أن تحتوي كلمة المرور على حرف صغير واحد على الأقل',
    'password_number'              => 'يجب أن تحتوي كلمة المرور على رقم واحد على الأقل',
    'password_special_char'        => 'يجب أن تحتوي كلمة المرور على رمز خاص واحد على الأقل',
    'invalid_role'                 => 'قيمة الدور غير صالحة',
    'invalid_role_allowed'         => 'دور غير صالح. المسموح: :roles',

    // ============================================
    // VALIDATION — CONTENT
    // ============================================
    'title_required'               => 'العنوان مطلوب',
    'name_required'                => 'الاسم مطلوب',
    'label_required'               => 'التسمية مطلوبة',
    'location_required'            => 'الموقع مطلوب',
    'subject_required'             => 'الموضوع مطلوب',
    'status_required'              => 'الحالة مطلوبة',
    'reason_required'              => 'السبب مطلوب',
    'comment_text_required'        => 'نص التعليق مطلوب',
    'valid_email_address_required' => 'يلزم بريد إلكتروني صالح',
    'category_name_required'       => 'اسم الفئة مطلوب',
    'attribute_name_required'      => 'اسم الخاصية مطلوب',
    'badge_name_required'          => 'اسم الشارة مطلوب',
    'badge_slug_required'          => 'المعرّف النصي للشارة مطلوب',
    'badge_slug_invalid'           => 'المعرّف النصي للشارة غير موجود أو غير مفعّل لهذا المجتمع',
    'user_ids_required'            => 'مصفوفة معرّفات المستخدمين مطلوبة',
    'campaign_name_required'       => 'اسم الحملة مطلوب',
    'feature_name_required'        => 'اسم الميزة مطلوب',
    'module_name_required'         => 'اسم الوحدة مطلوب',
    'enabled_required'             => 'قيمة التفعيل مطلوبة',
    'field_required'               => 'هذا الحقل مطلوب.',
    'role_name_required'           => 'اسم الدور مطلوب',
    'breach_type_required'         => 'نوع الاختراق مطلوب',
    'policy_key_required'          => 'مفتاح السياسة مطلوب',

    // ============================================
    // VALIDATION — FORMATTING / VALUES
    // ============================================
    'status_must_be_draft_or_published'    => 'يجب أن تكون الحالة مسودة أو منشورة',
    'status_must_be_active_or_inactive'    => 'يجب أن تكون الحالة "active" أو "inactive"',
    'category_duplicate'                   => 'توجد فئة بهذا الاسم بالفعل',
    'slug_reserved'                        => 'المعرّف النصي ":slug" محجوز ولا يمكن استخدامه لصفحة.',
    'slug_reserved_short'                  => 'المعرّف النصي ":slug" محجوز.',
    'only_draft_can_be_edited'             => 'يمكن تعديل إصدارات المسودة فقط',
    'only_draft_can_be_deleted'            => 'يمكن حذف إصدارات المسودة فقط',
    'version_does_not_belong'              => 'الإصدار لا ينتمي إلى هذا المستند',
    'items_array_required'                 => 'مصفوفة العناصر مطلوبة',
    'parent_menu_item_not_found'           => 'عنصر القائمة الأب غير موجود في هذه القائمة',
    'page_not_found_validation'            => 'الصفحة غير موجودة',
    'match_type_must_be_all_or_any'        => 'يجب أن تكون قيمة match_type إما "all" أو "any"',

    // ============================================
    // ADMIN — USERS
    // ============================================
    'only_super_admins_assign_roles'       => 'يمكن للمسؤولين العامين فقط تعيين أدوار مرتفعة الصلاحيات',
    'use_super_admin_endpoints'            => 'استخدم نقاط النهاية المخصصة للمسؤول العام لإدارة صلاحياته',
    'cannot_suspend_own_account'           => 'لا يمكنك تعليق حسابك الخاص',
    'cannot_suspend_super_admin'           => 'لا يمكن تعليق مسؤول عام',
    'cannot_ban_own_account'               => 'لا يمكنك حظر حسابك الخاص',
    'cannot_ban_super_admin'               => 'لا يمكن حظر مسؤول عام',
    'cannot_delete_own_account'            => 'لا يمكنك حذف حسابك الخاص',
    'listing_reject_reason_required' => 'يجب ذكر سبب لرفض الإعلان.',
    'listing_not_pending_review' => 'هذا الإعلان ليس بانتظار المراجعة.',
    'poll_closed' => 'هذا الاستطلاع مغلق.',
    'poll_invalid_options' => 'بعض الخيارات المحددة لا تنتمي إلى هذا الاستطلاع.',
    'oauth_failed' => 'تعذّر تسجيل الدخول عبر هذا المزوّد. حاول مرة أخرى أو استخدم طريقة دخول أخرى.',
    'account_delete_failed' => 'تعذّر حذف حسابك. يرجى المحاولة لاحقًا.',
    'deleted_member_first_name'            => 'عضو',
    'deleted_member_last_name'             => 'محذوف',
    'cannot_delete_super_admin'            => 'لا يمكن حذف مسؤول عام',
    'cannot_impersonate_super_admin'       => 'لا يمكن انتحال صفة مسؤول عام',
    'cannot_impersonate_self'              => 'لا يمكنك انتحال صفة نفسك',
    'cannot_modify_own_super_admin'        => 'لا يمكنك تعديل حالة المسؤول العام الخاصة بك',
    'only_super_admins_manage_status'      => 'يمكن للمسؤولين العامين فقط إدارة حالة المسؤول العام',
    'only_god_manage_global_super_admin'   => 'يمكن للمستخدمين ذوي الصلاحية القصوى فقط إدارة حالة المسؤول العام الشامل',
    'user_created_failed'                  => 'تعذّر إنشاء المستخدم — قد يكون البريد الإلكتروني مستخدمًا بالفعل',
    'caring_paper_onboarding_file_required' => 'ارفع نموذج موافقة أو تسجيل ممسوحًا ضوئيًا.',
    'caring_paper_onboarding_invalid_file_type' => 'ارفع ملف PDF أو JPEG أو PNG أو WebP.',
    'caring_paper_onboarding_file_too_large' => 'يجب ألا يتجاوز حجم النموذج المرفوع 10 ميغابايت.',
    'caring_paper_onboarding_not_found' => 'طلب التسجيل الورقي غير موجود.',
    'caring_paper_onboarding_already_reviewed' => 'تمت مراجعة طلب التسجيل الورقي هذا بالفعل.',
    'caring_paper_onboarding_review_required' => 'راجع الاسم والبريد الإلكتروني قبل إنشاء حساب العضو.',
    'csv_no_file'                          => 'لم يتم رفع ملف CSV أو حدث خطأ في الرفع',
    'csv_invalid_type'                     => 'نوع ملف غير صالح. يرجى رفع ملف CSV.',
    'csv_empty'                            => 'ملف CSV فارغ',
    'csv_missing_columns'                  => 'أعمدة مطلوبة مفقودة: :columns',
    'csv_could_not_read'                   => 'تعذّرت قراءة الملف',

    // ============================================
    // ADMIN — JOBS
    // ============================================
    'job_approved'                         => 'تمت الموافقة على الوظيفة ونشرها بنجاح',
    'job_rejected'                         => 'تم رفض الوظيفة بنجاح',
    'job_flagged'                          => 'تم تمييز الوظيفة لمزيد من المراجعة',
    'reason_required_reject_job'           => 'السبب مطلوب عند رفض وظيفة',
    'reason_required_flag_job'             => 'السبب مطلوب عند تمييز وظيفة للمراجعة',

    // ============================================
    // ADMIN — COMMENTS / FEED
    // ============================================
    'comment_hidden'                       => 'تم إخفاء التعليق',
    'comment_deleted'                      => 'تم حذف التعليق',
    'item_hidden'                          => 'تم إخفاء العنصر',
    'item_deleted'                         => 'تم حذف العنصر',

    // ============================================
    // ADMIN — FEDERATION
    // ============================================
    'partnership_approved'                 => 'تمت الموافقة على الشراكة',
    'partnership_rejected'                 => 'تم رفض الشراكة',
    'partnership_terminated'               => 'تم إنهاء الشراكة',
    'only_pending_can_be_approved'         => 'يمكن الموافقة على الشراكات المعلّقة فقط (الحالية: :status)',
    'only_pending_can_be_rejected'         => 'يمكن رفض الشراكات المعلّقة فقط (الحالية: :status)',
    'only_active_can_be_terminated'        => 'يمكن إنهاء الشراكات النشطة أو المعلّقة مؤقتًا فقط (الحالية: :status)',
    'target_community_required'            => 'معرّف المجتمع المستهدف مطلوب',
    'cannot_partner_with_self'             => 'لا يمكن الشراكة مع مجتمعك نفسه',
    'level_must_be_1_to_4'                 => 'يجب أن يكون المستوى بين 1 و 4',

    // ============================================
    // ADMIN — BILLING
    // ============================================
    'invalid_plan_id'                      => 'قيمة plan_id غير صالحة',

    // ============================================
    // SERVER / OPERATIONAL
    // ============================================
    'server_error'                         => 'حدث خطأ داخلي',
    'failed_to_save_config'                => 'تعذّر حفظ الإعدادات',
    'failed_to_clear_cache'                => 'تعذّر مسح ذاكرة التخزين المؤقت',
    'service_unavailable'                  => 'الخدمة غير متاحة',
    'fadp_tables_unavailable'              => 'جداول الامتثال لقانون FADP غير متاحة بعد.',
    'fadp_invalid_consent_action'          => 'يجب أن يكون إجراء الموافقة منحًا أو سحبًا.',
    'fadp_invalid_data_residency'          => 'يجب أن يكون موقع تخزين البيانات سويسرا أو الاتحاد الأوروبي أو دوليًا.',
    'fadp_invalid_legal_basis'             => 'يجب أن يكون الأساس القانوني الموافقة أو العقد أو الالتزام القانوني أو المصلحة المشروعة.',
    'fadp_disclosure_pack_name'            => 'حزمة إفصاح الامتثال لقانون FADP / nDSG السويسري',
    'residency_badge_label'                => 'إقامة مُتحقَّق منها',
    'residency_invalid_status'             => 'يجب أن تكون حالة التحقق من الإقامة معلّقة أو مقبولة أو مرفوضة أو الكل.',
    'residency_invalid_decision'           => 'يجب أن يكون قرار التحقق من الإقامة قبولًا أو رفضًا.',
    'residency_verification_not_found'     => 'طلب التحقق من الإقامة غير موجود.',
    'residency_superseded'                 => 'تم استبداله بإقرار إقامة أحدث.',
    'daily_rewards_unavailable'            => 'المكافآت اليومية غير متاحة',
    'failed_to_calculate_score'            => 'تعذّر حساب النتيجة',
    'forbidden'                            => 'ممنوع',

    // ============================================
    // OPERATIONS — GENERIC FAILURE
    // ============================================
    'delete_failed'                        => 'تعذّر حذف :resource',
    'create_failed'                        => 'تعذّر إنشاء :resource',
    'update_failed'                        => 'تعذّر تحديث :resource',
    'fetch_failed'                         => 'تعذّر تحميل :resource',
    'approve_failed'                       => 'تعذّرت الموافقة على :resource',
    'reject_failed'                        => 'تعذّر رفض :resource',

    // ============================================
    // ADMIN — ANALYTICS / REPORTS
    // ============================================
    'hour_value_range'                     => 'يجب أن تكون قيمة الساعة بين 0 و 10,000',
    'social_multiplier_range'              => 'يجب أن يكون المضاعف الاجتماعي بين 0 و 100',
    'invalid_reporting_period'             => 'فترة تقرير غير صالحة',
    'social_value_config_updated'          => 'تم تحديث إعدادات القيمة الاجتماعية',
    'moderation_settings_updated'          => 'تم تحديث إعدادات الإشراف',
    'decision_required'                    => 'القرار مطلوب (approved أو rejected)',
    'invalid_decision'                     => 'قيمة قرار غير صالحة. المسموح: approved، rejected.',
    'failed_update_moderation'             => 'تعذّر تحديث إعدادات الإشراف',

    // ============================================
    // ADMIN — CONFIG
    // ============================================
    'unknown_feature'                      => 'ميزة غير معروفة: :feature',
    'unknown_module'                       => 'وحدة غير معروفة: :module',
    'cannot_run_disabled_job'              => 'لا يمكن تشغيل مهمة معطّلة. فعّلها أولًا.',
    'welcome_credits_range'                => 'يجب أن تكون قيمة welcome_credits بين 0 و 100',
    'max_upload_size_range'                => 'يجب أن تكون قيمة max_upload_size_mb بين 1 و 50',
    'items_per_page_range'                 => 'يجب أن تكون قيمة items_per_page بين 5 و 100',
    'maintenance_mode_boolean'             => 'يجب أن تكون قيمة maintenance_mode منطقية (boolean)',
    'registration_mode_invalid'            => 'يجب أن تكون قيمة registration_mode إحدى: open، closed، invite_only',
    'default_currency_invalid'             => 'يجب أن تكون قيمة default_currency رمز عملة ISO 4217 من 3 أحرف (مثل eur، usd، gbp)',
    'no_recognized_settings'               => 'لم يتم تقديم إعدادات معروفة. مفاتيح غير معروفة: :keys',
    'no_recognized_ai_settings'            => 'لم يتم تقديم إعدادات ذكاء اصطناعي معروفة',
    'invalid_ai_provider'                  => 'مزوّد ذكاء اصطناعي غير صالح. يجب أن يكون أحد: :providers',
    'weight_range'                         => 'يجب أن يكون الوزن :key بين 0 و 1',
    'no_recognized_feed_settings'          => 'لم يتم تقديم إعدادات معروفة لخوارزمية الموجز',
    'max_file_size_range'                  => 'يجب أن يكون الحد الأقصى لحجم الملف بين 1 و 50 ميغابايت',
    'webp_quality_range'                   => 'يجب أن تكون جودة WebP بين 50 و 100',
    'dimension_range'                      => 'يجب أن يكون البُعد :key بين 50 و 10000',
    'no_recognized_image_settings'         => 'لم يتم تقديم إعدادات صور معروفة',
    'no_recognized_seo_settings'           => 'لم يتم تقديم إعدادات SEO معروفة',
    'no_recognized_native_app_settings'    => 'لم يتم تقديم إعدادات معروفة للتطبيق الأصلي',
    'invalid_display_mode'                 => 'وضع عرض غير صالح. يجب أن يكون أحد: :modes',
    'invalid_orientation'                  => 'اتجاه غير صالح. يجب أن يكون أحد: :orientations',
    'invalid_native_app_store_mode'        => 'وضع متجر التطبيق الأصلي غير صالح. يجب أن يكون أحد: :modes',
    'invalid_native_app_build_profile'     => 'ملف بناء التطبيق الأصلي غير صالح. يجب أن يكون أحد: :profiles',
    'algorithm_area_invalid'               => 'يجب أن يكون القسم: feed أو listings أو members',
    'algorithm_value_range'                => 'يجب أن يكون :key بين 0 و 10',
    'no_recognized_algorithm_settings'     => 'لم يتم تقديم إعدادات خوارزمية معروفة',
    'invalid_default_language'             => 'اللغة الافتراضية غير صالحة',
    'supported_languages_must_be_array'    => 'يجب أن تكون supported_languages مصفوفة',
    'invalid_language'                     => 'لغة غير صالحة: :lang',

    // ============================================
    // ADMIN — REVIEWS / REPORTS
    // ============================================
    'review_flagged'                       => 'تم تمييز التقييم للمراجعة',
    'review_hidden'                        => 'تم إخفاء التقييم',
    'review_deleted'                       => 'تم حذف التقييم',
    'report_resolved'                      => 'تمت معالجة البلاغ',
    'report_dismissed'                     => 'تم تجاهل البلاغ',

    // ============================================
    // ADMIN — NEWSLETTER
    // ============================================
    'newsletter_not_configured'            => 'ميزة النشرة البريدية غير مهيأة بعد',
    'subscriber_not_configured'            => 'ميزة مشتركي النشرة البريدية غير مهيأة بعد',
    'segment_not_configured'               => 'ميزة الشرائح غير مهيأة بعد',
    'template_not_configured'              => 'ميزة القوالب غير مهيأة بعد',
    'newsletter_tables_not_available'      => 'جداول النشرة البريدية غير متاحة',
    'suppression_list_not_available'       => 'قائمة الحظر البريدي غير متاحة',
    'subscriber_already_exists'            => 'يوجد مشترك بهذا البريد الإلكتروني بالفعل',
    'rows_array_required'                  => 'يلزم تقديم مصفوفة من صفوف المشتركين',
    'newsletter_already_sent'              => 'تم إرسال النشرة البريدية بالفعل',
    'newsletter_currently_sending'         => 'جارٍ إرسال النشرة البريدية حاليًا',
    'newsletter_send_failed'               => 'تعذّر إرسال النشرة البريدية. يرجى المحاولة مجددًا أو مراجعة السجلات.',
    'newsletter_duplicated'                => 'تم نسخ النشرة البريدية بنجاح',
    'ab_winner_must_be_a_or_b'             => 'يجب أن يكون الفائز "a" أو "b"',
    'no_ab_testing'                        => 'اختبار A/B غير مفعّل لهذه النشرة البريدية',
    'invalid_target'                       => 'هدف غير صالح',
    'no_recipients_for_resend'             => 'لم يتم العثور على مستلمين لإعادة الإرسال',
    'admin_no_email'                       => 'لا يوجد بريد إلكتروني للمستخدم المسؤول',

    // ============================================
    // ADMIN — WEBHOOK
    // ============================================
    'valid_url_required'                   => 'يلزم رابط URL صالح',
    'url_must_use_https'                   => 'يجب أن يستخدم الرابط HTTPS',
    'url_no_private_ip'                    => 'يجب ألا يستهدف الرابط عناوين IP خاصة أو داخلية',
    'at_least_one_event_type'              => 'يلزم نوع حدث واحد على الأقل',
    'no_valid_fields_to_update'            => 'لا توجد حقول صالحة للتحديث',
    'webhook_private_ip'                   => 'رابط الـ Webhook يشير إلى عنوان IP خاص أو داخلي',
    'delivery_already_succeeded'           => 'نجح هذا الإرسال بالفعل',
    'parent_webhook_not_found'             => 'الـ Webhook الأصلي غير موجود',
    'api_key_already_revoked'              => 'مفتاح API ملغى بالفعل',

    // ============================================
    // ADMIN — ENTERPRISE
    // ============================================
    'role_not_found_or_unavailable'        => 'الدور غير موجود أو جدول الأدوار غير متاح',
    'no_configuration_data'                => 'لم يتم تقديم بيانات إعدادات',

    // ============================================
    // ADMIN — INSURANCE
    // ============================================
    'invalid_insurance_type'               => 'نوع تأمين غير صالح',
    'invalid_status'                       => 'حالة غير صالحة',
    'certificate_already_verified'         => 'تم التحقق من الشهادة بالفعل',
    'reason_required_reject_cert'          => 'السبب مطلوب لرفض شهادة التأمين',

    // ============================================
    // ADMIN — GROUPS
    // ============================================
    'group_no_location'                    => 'لا يوجد موقع للمجموعة لتحديد إحداثياته',
    'geocoding_failed'                     => 'تعذّر تحديد إحداثيات الموقع',
    'group_type_in_use'                    => 'لا يمكن حذف نوع المجموعة: :count مجموعة تستخدمه',

    // ============================================
    // ADMIN — BROKER
    // ============================================
    'exchange_not_pending'                 => 'التبادل ليس بانتظار موافقة المنسّق',
    'reason_required_reject_exchange'      => 'السبب مطلوب لرفض التبادل',
    'cannot_broker_own_exchange'           => 'لا يمكنك الموافقة على تبادل أنت طرف فيه أو رفضه.',
    'invalid_flag_severity'                => 'درجة خطورة غير صالحة. يجب أن تكون إحدى: info، warning، concern، urgent.',
    'risk_notes_max_length'                => 'يجب ألا تتجاوز ملاحظات المخاطر 2000 حرف.',
    'member_visible_notes_max_length'      => 'يجب ألا تتجاوز الملاحظات المرئية للعضو 500 حرف.',
    'broker_config_admin_only_keys'        => 'مفاتيح الإعدادات هذه لا يغيّرها إلا المسؤول: :keys',
    'invalid_risk_level'                   => 'مستوى خطورة غير صالح',
    'risk_category_required'               => 'فئة الخطر مطلوبة',
    'broker_message_not_found'             => 'نسخة رسالة المنسّق غير موجودة',
    'already_archived'                     => 'تمت أرشفة نسخة الرسالة هذه بالفعل',
    'reason_required_flag_message'         => 'السبب مطلوب للإبلاغ عن رسالة',
    'reason_required_monitoring'           => 'السبب مطلوب لتفعيل المراقبة',

    // ============================================
    // ADMIN — SAFEGUARDING
    // ============================================
    'ward_guardian_emails_required'        => 'يلزم بريد كلٍّ من المكفول والوصي',
    'no_active_member_found'               => 'لا يوجد عضو نشط بالبريد الإلكتروني: :email',
    'ward_not_found_in_tenant'             => 'المستخدم المكفول غير موجود في هذا المجتمع',

    // ============================================
    // ADMIN — LEGAL DOCS
    // ============================================
    'both_versions_required'               => 'المعاملان v1 و v2 مطلوبان',
    'versions_not_found'                   => 'أحد الإصدارين أو كلاهما غير موجود',
    'version_number_required'              => 'رقم الإصدار مطلوب',
    'content_required'                     => 'المحتوى مطلوب',
    'effective_date_required'              => 'تاريخ السريان مطلوب',

    // ============================================
    // ADMIN — CRM
    // ============================================
    'no_valid_fields'                      => 'لا توجد حقول صالحة للتحديث',
    'user_id_content_required'             => 'الحقلان user_id و content مطلوبان',
    'title_is_required'                    => 'الحقل title مطلوب',
    'user_id_tag_required'                 => 'الحقلان user_id و tag مطلوبان',
    'tag_max_length'                       => 'يجب ألا يتجاوز الوسم 50 حرفًا',
    'tag_already_assigned'                 => 'الوسم معيّن بالفعل',
    'tag_not_found'                        => 'الوسم غير موجود',
    'tag_param_required'                   => 'المعامل tag مطلوب',

    // ============================================
    // ADMIN — EMAIL
    // ============================================
    'invalid_email_provider'               => 'مزوّد بريد إلكتروني غير صالح',
    'no_valid_settings'                    => 'لم يتم تقديم إعدادات صالحة',
    'failed_send_test_email'               => 'تعذّر إرسال بريد الاختبار. راجع سجلات الخادم.',
    'failed_send_test_via'                 => 'تعذّر إرسال بريد الاختبار عبر :provider. راجع سجلات الخادم.',

    // ============================================
    // ADMIN — ONBOARDING
    // ============================================
    'preset_required'                      => 'الحقل preset مطلوب',
    'invalid_preset'                       => 'إعداد مسبق غير صالح: :preset',
    'onboarding_settings_updated'          => 'تم تحديث إعدادات الانضمام',

    // ============================================
    // ADMIN — DELIVERABILITY
    // ============================================
    'title_cannot_be_empty'                => 'لا يمكن ترك العنوان فارغًا',
    'invalid_status_value'                 => 'قيمة حالة غير صالحة',
    'invalid_priority_value'               => 'قيمة أولوية غير صالحة',

    // ============================================
    // ADMIN — FEDERATION CREDIT AGREEMENTS
    // ============================================
    'partner_tenant_required'              => 'معرّف المجتمع الشريك مطلوب',
    'cannot_agree_with_self'               => 'لا يمكن إنشاء اتفاقية مع مجتمعك نفسه',
    'exchange_rate_gt_zero'                => 'يجب أن يكون سعر التبادل أكبر من صفر',
    'monthly_limit_gt_zero'               => 'يجب أن يكون الحد الشهري أكبر من صفر',
    'invalid_action'                       => 'إجراء غير صالح. يجب أن يكون أحد: :actions',
    'federation_credit_unavailable'        => 'خدمة FederationCreditService غير متاحة',

    // ============================================
    // ADMIN — FEDERATION NEIGHBORHOODS
    // ============================================
    'neighborhood_not_found'               => 'الحي غير موجود',
    'tenant_not_in_neighborhood'           => 'المجتمع غير موجود في الحي',
    'tenant_id_required'                   => 'معرّف المجتمع مطلوب',
    'federation_neighborhood_unavailable'  => 'خدمة FederationNeighborhoodService غير متاحة',

    // ============================================
    // ADMIN — GAMIFICATION
    // ============================================
    'badge_recheck_failed'                 => 'فشلت إعادة فحص الشارات',
    'badge_keys_must_be_array'             => 'يجب أن تكون badge_keys مصفوفة',
    'max_5_badges'                         => 'الحد الأقصى 5 شارات',
    'item_id_required'                     => 'معرّف العنصر مطلوب',
    'user_id_required'                     => 'معرّف المستخدم مطلوب',
    'showcase_updated'                     => 'تم تحديث المعرض',
    'invalid_challenge_status'             => 'حالة غير صالحة. القيم الصالحة: open، closed، reviewing، archived',

    // ============================================
    // USER-FACING — AUTH
    // ============================================
    'two_factor_required'                  => 'يلزم التحقق بخطوتين',
    'logged_out'                           => 'تم تسجيل الخروج بنجاح',
    'session_refreshed'                    => 'تم تحديث الجلسة',
    'session_restored'                     => 'تمت استعادة الجلسة من الرمز',
    'session_sync_deprecated'              => 'نقطة النهاية هذه متوقفة. يجب أن تستخدم تطبيقات الجوال رموز Bearer مباشرة دون مزامنة الجلسة.',
    'all_tokens_revoked'                   => 'تم إلغاء جميع رموز التحديث. ستحتاج إلى تسجيل الدخول مجددًا على جميع الأجهزة.',
    'two_factor_disabled'                  => 'تم تعطيل التحقق بخطوتين',

    // ============================================
    // USER-FACING — PROFILE / SETTINGS
    // ============================================
    'theme_preference_updated'             => 'تم تحديث تفضيل المظهر',
    'theme_preferences_updated'            => 'تم تحديث تفضيلات المظهر',
    'language_preference_updated'          => 'تم تحديث تفضيل اللغة',
    'password_updated'                     => 'تم تحديث كلمة المرور بنجاح',
    'account_deleted'                      => 'تم حذف الحساب بنجاح',
    'notification_preferences_updated'     => 'تم تحديث تفضيلات الإشعارات',
    'data_request_submitted'               => 'تم إرسال طلبك وستتم معالجته خلال 30 يومًا.',

    // ============================================
    // USER-FACING — NOTIFICATIONS
    // ============================================
    'invalid_context_type'                 => 'نوع سياق غير صالح',
    'invalid_frequency'                    => 'تكرار غير صالح',
    'context_id_required'                  => 'معرّف السياق مطلوب',
    'invalid_group_id'                     => 'معرّف مجموعة غير صالح',
    'invalid_thread_id'                    => 'معرّف محادثة غير صالح',
    'failed_update_notification_settings'  => 'تعذّر تحديث إعدادات الإشعارات',
    'notification_deleted'                 => 'تم حذف الإشعار',

    // ============================================
    // USER-FACING — MESSAGES
    // ============================================
    'conversation_deleted'                 => 'تم حذف المحادثة',
    'conversation_restored'                => 'تمت استعادة المحادثة',
    'message_deleted'                      => 'تم حذف الرسالة',
    'failed_delete_conversation'           => 'تعذّر حذف المحادثة',
    'failed_fetch_reactions'               => 'تعذّر جلب التفاعلات',

    // ============================================
    // USER-FACING — EMAIL VERIFICATION
    // ============================================
    'email_already_verified'               => 'البريد الإلكتروني مُتحقَّق منه بالفعل',
    'email_verified'                       => 'تم التحقق من البريد الإلكتروني بنجاح',
    'verification_email_sent'              => 'تم إرسال رسالة التحقق',
    'verification_email_sent_if_exists'    => 'إذا كان هناك حساب غير مُتحقَّق منه بهذا البريد الإلكتروني، فقد أُرسلت رسالة تحقق جديدة.',

    // ============================================
    // USER-FACING — PASSWORD RESET
    // ============================================
    'reset_link_sent'                      => 'إذا كان هناك حساب بهذا البريد الإلكتروني، فقد أُرسل رابط لإعادة تعيين كلمة المرور.',
    'reset_token_required'                 => 'رمز إعادة التعيين مطلوب',
    'password_required'                    => 'كلمة المرور مطلوبة',
    'password_confirmation_required'       => 'تأكيد كلمة المرور مطلوب',
    'password_reset_success'               => 'تم تحديث كلمة المرور بنجاح. يرجى تسجيل الدخول بكلمة المرور الجديدة.',
    'password_min_length_generic'          => 'يجب ألا تقل كلمة المرور عن :length أحرف',

    // ============================================
    // USER-FACING — REGISTRATION
    // ============================================
    'email_verified_success'               => 'تم التحقق من البريد الإلكتروني بنجاح',
    'verification_sent_if_exists'          => 'تم إرسال رسالة التحقق إذا كان الحساب موجودًا',

    // ============================================
    // USER-FACING — WALLET / EXCHANGES
    // ============================================
    'amount_gt_zero'                       => 'يجب أن يكون المبلغ أكبر من 0',
    'recipient_required'                   => 'الحقل recipient_id مطلوب',
    'amount_required'                      => 'المبلغ مطلوب',
    'rating_required'                      => 'التقييم مطلوب (1-5)',
    'category_name_wallet_required'        => 'الاسم مطلوب',
    'failed_create_category'               => 'تعذّر إنشاء الفئة',
    'failed_update_category'               => 'تعذّر تحديث الفئة',
    'cannot_delete_system_category'        => 'لا يمكن حذف هذه الفئة (قد تكون فئة نظام)',
    'failed_update_starting_balance'       => 'تعذّر تحديث الرصيد الافتتاحي',
    'donation_successful'                  => 'تم التبرع بنجاح. شكرًا لك!',
    'category_deleted'                     => 'تم حذف الفئة',
    'starting_balance_updated'             => 'تم تحديث الرصيد الافتتاحي',
    'statement_exported'                   => 'تم تصدير كشف الحساب',
    'exchange_declined'                    => 'تم رفض طلب التبادل',
    'exchange_cancelled'                   => 'تم إلغاء التبادل',

    // ============================================
    // USER-FACING — EVENTS
    // ============================================
    'event_full_waitlisted'                => 'الفعالية ممتلئة. تمت إضافتك إلى قائمة الانتظار.',

    // ============================================
    // USER-FACING — FEDERATION
    // ============================================
    'already_opted_in'                     => 'أنت مشترك بالفعل في شبكة المجتمعات.',
    'federation_enabled'                   => 'تم تفعيل شبكة المجتمعات بنجاح.',
    'federation_disabled'                  => 'تم تعطيل شبكة المجتمعات بنجاح.',
    'settings_updated'                     => 'تم تحديث الإعدادات بنجاح.',

    // ============================================
    // USER-FACING — GDPR
    // ============================================
    'gdpr_request_submitted'               => 'تم تقديم طلبك وستتم معالجته خلال 30 يومًا.',
    'gdpr_deletion_submitted'              => 'تم تقديم طلب حذف حسابك. ستصلك رسالة تأكيد عبر البريد الإلكتروني.',

    // ============================================
    // USER-FACING — COOKIES
    // ============================================
    'consent_updated'                      => 'تم تحديث تفضيلات الموافقة بنجاح',
    'consent_withdrawn'                    => 'تم سحب الموافقة بنجاح',

    // ============================================
    // USER-FACING — LEGAL
    // ============================================
    'no_documents_require_acceptance'      => 'لا توجد مستندات تتطلب القبول',
    'all_documents_accepted'               => 'تم قبول جميع المستندات',
    'acceptance_recorded'                  => 'تم تسجيل القبول',
    'all_legal_documents_accepted'         => 'تم قبول جميع المستندات القانونية',

    // ============================================
    // USER-FACING — ONBOARDING
    // ============================================
    'onboarding_already_completed'         => 'تم إكمال الإعداد الأولي مسبقًا',
    'onboarding_complete'                  => 'اكتمل الإعداد الأولي!',
    'safeguarding_preferences_saved'       => 'تم حفظ تفضيلات الحماية',

    // ============================================
    // USER-FACING — SOCIAL / FEED
    // ============================================
    'post_unshared'                        => 'تم إلغاء مشاركة المنشور',
    'shared_successfully'                  => 'تمت المشاركة بنجاح',
    'reply_posted'                         => 'تم نشر الرد بنجاح',
    'comment_deleted_user'                 => 'تم حذف التعليق بنجاح',

    // ============================================
    // USER-FACING — HELP
    // ============================================
    'missing_article_slug'                 => 'article_slug مفقود',
    'help_article_not_found'               => 'المقال غير موجود',
    'feedback_recorded'                    => 'تم تسجيل الملاحظات',

    // ============================================
    // USER-FACING — GOALS
    // ============================================
    'buddy_added'                          => 'أصبحت الآن رفيقًا لهذا الهدف',

    // ============================================
    // USER-FACING — ENDORSEMENTS
    // ============================================
    'endorsement_added'                    => 'تمت إضافة التزكية',
    'endorsement_removed'                  => 'تمت إزالة التزكية',

    // ============================================
    // USER-FACING — JOBS
    // ============================================
    'job_saved'                            => 'تم حفظ الوظيفة بنجاح',
    'job_removed_from_saved'               => 'تمت إزالة الوظيفة من المحفوظات',
    'job_alert_created'                    => 'تم إنشاء تنبيه الوظائف بنجاح',
    'alert_unsubscribed'                   => 'تم إلغاء الاشتراك في التنبيه بنجاح',
    'alert_resubscribed'                   => 'تمت إعادة الاشتراك في التنبيه بنجاح',
    'application_updated'                  => 'تم تحديث الطلب بنجاح',
    'interview_accepted'                   => 'تم قبول المقابلة بنجاح',
    'interview_declined'                   => 'تم رفض المقابلة بنجاح',
    'offer_accepted'                       => 'تم قبول العرض بنجاح',
    'offer_rejected'                       => 'تم رفض العرض بنجاح',
    'application_data_anonymised'          => 'تمت إزالة بيانات هويتك من طلب الوظيفة.',
    'booking_cancelled'                    => 'تم إلغاء الحجز',

    // ============================================
    // USER-FACING — VOLUNTEER
    // ============================================
    'signed_up_for_shift'                  => 'تم التسجيل في المناوبة بنجاح',
    'hours_logged'                         => 'تم تسجيل الساعات بنجاح، بانتظار التحقق',
    'review_submitted'                     => 'تم إرسال التقييم بنجاح',
    'checked_out'                          => 'تم تسجيل الخروج بنجاح',
    'joined_waitlist'                      => 'تم الانضمام إلى قائمة الانتظار بنجاح',
    'claimed_shift_spot'                   => 'تم حجز مكان في المناوبة بنجاح',
    'swap_request_sent'                    => 'تم إرسال طلب التبديل',
    'swap_needs_admin_approval'            => 'تم قبول التبديل لكنه يتطلب موافقة المشرف',
    'member_added_to_group_reservation'    => 'تمت إضافة العضو إلى حجز المجموعة',
    'recurring_pattern_deactivated'        => 'تم إيقاف نمط التكرار',
    'guardian_consent_granted'             => 'تم منح موافقة ولي الأمر بنجاح.',
    'emergency_alert_sent'                 => 'تم إرسال تنبيه الطوارئ',
    'application_approved'                 => 'تمت الموافقة على الطلب',
    'application_declined'                 => 'تم رفض الطلب',

    // ============================================
    // USER-FACING — WEBAUTHN / PUSH
    // ============================================
    'passkey_registered'                   => 'تم تسجيل مفتاح المرور بنجاح',
    'auth_successful'                      => 'تمت المصادقة بنجاح',
    'credentials_removed'                  => 'تمت إزالة بيانات الاعتماد',
    'unsubscribed'                         => 'تم إلغاء الاشتراك بنجاح',
    'no_subscribers_found'                 => 'لم يتم العثور على مشتركين',
    'token_received'                       => 'تم استلام الرمز - سيتم ربطه عند تسجيل الدخول',
    'device_registered'                    => 'تم تسجيل الجهاز للإشعارات الفورية',

    // ============================================
    // USER-FACING — MISC
    // ============================================
    'log_recorded'                         => 'تم تسجيل السجل',
    'menu_cache_cleared'                   => 'تم مسح ذاكرة القائمة المؤقتة بنجاح',
    'resources_reordered'                  => 'تمت إعادة ترتيب الموارد بنجاح',
    'skill_removed'                        => 'تمت إزالة المهارة',
    'slot_deleted'                         => 'تم حذف الموعد',
    'relationship_revoked'                 => 'تم إلغاء العلاقة',
    'peer_endorsement_recorded'            => 'تم تسجيل تزكية الزميل',
    'feedback_submitted'                   => 'تم إرسال الملاحظات بنجاح',
    'already_unsubscribed'                 => 'أنت غير مشترك بالفعل.',
    'score_recalculation_initiated'        => 'بدأت إعادة حساب النقاط',
    'exchange_completed'                   => 'اكتمل التبادل بنجاح',
    'credits_granted'                      => 'تم منح الرصيد بنجاح',
    'configuration_updated'                => 'تم تحديث الإعدادات',
    'matching_config_updated'              => 'تم تحديث إعدادات المطابقة بنجاح',
    'match_cache_cleared'                  => 'تم مسح ذاكرة المطابقة المؤقتة بنجاح',
    'password_reset_email_sent'            => 'تم إرسال بريد إعادة تعيين كلمة المرور',
    'welcome_email_sent'                   => 'تم إرسال بريد الترحيب',

    // ============================================
    // ADMIN — ANALYTICS / REPORTS (additional)
    // ============================================
    'unknown_report_type'                  => 'نوع تقرير غير معروف: :type. الأنواع الصالحة: active, registrations, retention, engagement, top_contributors, least_active',
    'unknown_group_by'                     => 'قيمة group_by غير معروفة: :value. القيم الصالحة: category, member, period, summary',
    'supported_formats_csv_pdf'            => 'الصيغ المدعومة: csv, pdf',
    'unknown_export_type'                  => 'نوع تقرير غير معروف: :type. الأنواع الصالحة: :valid',
    'no_data_for_export'                   => 'لا توجد بيانات للتصدير',

    // ============================================
    // ADMIN — CATEGORIES (additional)
    // ============================================
    'invalid_category_type'                => 'نوع فئة غير صالح. المسموح: :types',

    // ============================================
    // ADMIN — VOLUNTEER (additional)
    // ============================================
    'cannot_approve_own_application' => 'لا يمكنك قبول طلبك بنفسك',
    'cannot_verify_own_hours' => 'لا يمكنك اعتماد ساعاتك بنفسك',
    'only_pending_can_be_verified'         => 'يمكن التحقق من الساعات المعلّقة فقط',

    // ============================================
    // ADMIN — SUPER ADMIN
    // ============================================
    'god_level_access_required'            => 'هذا الإجراء يتطلب صلاحية الوصول العليا',
    'super_panel_access_denied'            => 'تم رفض الوصول إلى اللوحة العليا: :reason',
    'unknown_reason'                       => 'سبب غير معروف',
    'parent_id_required'                   => 'parent_id مطلوب',
    'super_no_access_parent_tenant'        => 'ليس لديك صلاحية الوصول إلى المجتمع الأصل',
    'name_is_required'                     => 'name مطلوب',
    'slug_format_invalid'                  => 'يجب أن يحتوي المعرّف المختصر على أحرف صغيرة وأرقام وشرطات فقط',
    'domain_format_invalid'                => 'يجب أن يكون النطاق اسم نطاق صالحًا',
    'contact_email_invalid'                => 'يجب أن يكون contact_email عنوان بريد إلكتروني صالحًا',
    'contact_phone_invalid'                => 'يجب أن يكون contact_phone رقم هاتف دوليًا صالحًا',
    'latitude_range'                       => 'يجب أن يكون خط العرض بين -90 و90',
    'longitude_range'                      => 'يجب أن يكون خط الطول بين -180 و180',
    'super_no_access_tenant'               => 'ليس لديك صلاحية الوصول إلى هذا المجتمع',
    'super_no_access_destination'          => 'ليس لديك صلاحية الوصول إلى المجتمع الوجهة',
    'super_no_access_target'               => 'ليس لديك صلاحية الوصول إلى المجتمع المستهدف',
    'super_no_access_user_tenant'          => 'ليس لديك صلاحية الوصول إلى مجتمع هذا المستخدم',
    'super_no_access_user_source_tenant'   => 'ليس لديك صلاحية الوصول إلى المجتمع المصدر لهذا المستخدم',
    'tenant_id_is_required'                => 'tenant_id مطلوب',
    'super_user_create_required_fields'    => 'first_name وemail وpassword مطلوبة',
    'email_already_exists_system'          => 'البريد الإلكتروني موجود بالفعل في النظام',
    'super_user_edit_required_fields'      => 'first_name وemail مطلوبان',
    'super_grant_denied_not_hub'           => 'لا يمكن منح صلاحية المشرف الأعلى: المجتمع لا يسمح بمجتمعات فرعية',
    'super_grant_denied_not_hub_target'    => 'لا يمكن منح صلاحية المشرف الأعلى: المجتمع المستهدف ليس مركزًا',
    'super_revoke_denied_global'           => 'لا يمكن سحب الصلاحيات من مشرف أعلى عام',
    'super_cannot_revoke_self'             => 'لا يمكنك سحب صفة المشرف الأعلى العام من نفسك',
    'new_tenant_id_required'               => 'new_tenant_id مطلوب',
    'super_move_user_failed'               => 'فشل نقل المستخدم',
    'target_tenant_id_required'            => 'target_tenant_id مطلوب',
    'target_tenant_not_found'              => 'المجتمع المستهدف غير موجود',
    'target_must_be_hub'                   => 'يجب أن يكون المجتمع المستهدف مركزًا (يسمح بمجتمعات فرعية)',
    'user_ids_required'                    => 'مصفوفة معرّفات المستخدمين مطلوبة',
    'tenant_ids_array_required'            => 'مصفوفة tenant_ids مطلوبة',
    'super_bulk_invalid_action'            => 'يجب أن تكون action إحدى القيم: activate, deactivate, enable_hub, disable_hub',
    'new_parent_id_required'               => 'new_parent_id مطلوب',
    'invalid_partnership_id'               => 'معرّف الشراكة غير صالح',

    // ============================================
    // ADMIN — CONTENT (additional)
    // ============================================
    'invalid_page_id'                      => 'معرّف الصفحة غير صالح',
    'invalid_menu_id'                      => 'معرّف القائمة غير صالح',
    'invalid_menu_item_id'                 => 'معرّف عنصر القائمة غير صالح',
    'invalid_tenant_id'                    => 'معرّف المجتمع غير صالح',
    'plan_has_active_assignments'           => 'لا يمكن حذف خطة مرتبطة بمجتمعات نشطة (:count نشط)',

    // ============================================
    // ADMIN — VETTING
    // ============================================
    'vetting_record_not_found'             => 'سجل التحقق غير موجود',
    'invalid_vetting_type'                 => 'نوع التحقق غير صالح',
    'user_not_found_in_tenant'             => 'المستخدم غير موجود في هذا المجتمع',
    'invalid_issue_date_format'            => 'صيغة تاريخ الإصدار غير صالحة',
    'invalid_expiry_date_format'           => 'صيغة تاريخ الانتهاء غير صالحة',
    'expiry_after_issue_date'              => 'يجب أن يكون تاريخ الانتهاء بعد تاريخ الإصدار',
    'vetting_fetch_failed'                 => 'فشل جلب سجل التحقق',
    'vetting_create_failed'                => 'فشل إنشاء سجل التحقق',
    'vetting_update_failed'                => 'فشل تحديث سجل التحقق',
    'vetting_already_verified'             => 'تم التحقق من السجل بالفعل',
    'vetting_reference_required'           => 'يلزم رقم مرجعي قبل التحقق من سجل التحقق',
    'vetting_verify_failed'                => 'فشل التحقق من سجل التحقق',
    'vetting_reject_reason_required'       => 'يلزم ذكر سبب لرفض سجل التحقق',
    'vetting_reject_failed'                => 'فشل رفض سجل التحقق',
    'vetting_delete_failed'                => 'فشل حذف سجل التحقق',
    'ids_non_empty_array_required'         => 'يجب أن تكون ids مصفوفة غير فارغة',
    'bulk_max_100'                         => 'الحد الأقصى 100 سجل لكل إجراء جماعي',
    'bulk_ids_required'                    => 'يلزم وجود قائمة معرّفات غير فارغة للإجراءات الجماعية.',
    'bulk_too_many'                        => 'عدد كبير جدًا من المعرّفات. الحد الأقصى :max لكل إجراء جماعي.',
    'vetting_bulk_invalid_action'          => 'إجراء غير صالح. يجب أن يكون: verify أو reject أو delete',
    'vetting_bulk_reject_reason_required'  => 'يلزم ذكر سبب للرفض الجماعي',
    'file_upload_failed'                   => 'لم يتم رفع أي ملف أو فشل الرفع',
    'file_type_pdf_jpeg_png_webp'          => 'يُسمح فقط بملفات PDF وJPEG وPNG وWebP',
    'file_size_limit_10mb'                 => 'يجب أن يكون حجم الملف أقل من 10 ميجابايت',
    'document_upload_failed'               => 'فشل رفع المستند',

    // ============================================
    // ADMIN — WEBHOOKS (additional)
    // ============================================
    'invalid_event_types'                  => 'أنواع أحداث غير صالحة: :types',
    'webhooks_fetch_failed'                => 'فشل تحميل Webhooks',
    'webhook_create_failed'                => 'فشل إنشاء Webhook',
    'webhook_update_failed'                => 'فشل تحديث Webhook',
    'webhook_delete_failed'                => 'فشل حذف Webhook',
    'webhook_logs_fetch_failed'            => 'فشل تحميل سجلات Webhook',
    'webhook_test_failed'                  => 'فشل اختبار Webhook',

    // ============================================
    // ADMIN — ENTERPRISE (additional)
    // ============================================
    'role_create_failed'                   => 'فشل إنشاء الدور',
    'role_not_found_in_tenant'             => 'الدور غير موجود في هذا المجتمع',
    'role_update_failed'                   => 'فشل تحديث الدور',
    'role_delete_failed'                   => 'فشل حذف الدور',
    'gdpr_request_update_failed'           => 'فشل تحديث طلب GDPR',
    'breach_report_failed'                 => 'فشل الإبلاغ عن الاختراق',
    'config_update_failed'                 => 'فشل تحديث الإعدادات',
    'config_load_failed'                   => 'فشل تحميل الإعدادات',
    'legal_doc_create_failed'              => 'فشل إنشاء المستند القانوني',
    'legal_doc_update_failed'              => 'فشل تحديث المستند القانوني',
    'legal_doc_delete_failed'              => 'فشل حذف المستند القانوني',

    // ============================================
    // ADMIN — INSURANCE (additional)
    // ============================================
    'insurance_cert_fetch_failed'          => 'فشل جلب شهادة التأمين',
    'insurance_cert_create_failed'         => 'فشل إنشاء شهادة التأمين',
    'insurance_cert_update_failed'         => 'فشل تحديث شهادة التأمين',
    'insurance_cert_verify_failed'         => 'فشل التحقق من شهادة التأمين',
    'insurance_cert_reject_failed'         => 'فشل رفض شهادة التأمين',
    'insurance_cert_delete_failed'         => 'فشل حذف شهادة التأمين',

    // ============================================
    // ADMIN — SAFEGUARDING (additional)
    // ============================================
    'option_key_required'                  => 'option_key مطلوب',
    'label_is_required'                    => 'label مطلوب',
    'safeguarding_invalid_option_type'     => 'يجب أن يكون option_type إحدى القيم: checkbox, info, select',
    'safeguarding_triggers_json_required'  => 'يجب أن تكون triggers كائن JSON',
    'safeguarding_trigger_key_invalid'     => 'مفتاح مشغّل غير معروف \':key\'',
    'safeguarding_trigger_type_invalid'    => 'المشغّل \':key\' من نوع خاطئ — الحقول المنطقية يجب أن تكون true/false، وvetting_type_required يجب أن يكون نصًا أو null',
    'safeguarding_select_options_required' => 'يجب أن تكون select_options مصفوفة غير فارغة لنوع select',
    'safeguarding_select_option_invalid'   => 'يجب أن يحتوي select_options[:idx] على المفتاحين \'value\' و\'label\'',
    'safeguarding_max_50_options'          => 'الحد الأقصى 50 خيار حماية لكل مجتمع',
    'no_updateable_fields'                 => 'لم يتم تقديم أي حقول قابلة للتحديث',
    'safeguarding_option_not_found'        => 'الخيار غير موجود',
    'safeguarding_order_required'          => 'يجب أن يكون order كائنًا غير فارغ بالشكل {id: sort_order}',
    'safeguarding_invalid_option_ids'      => 'واحد أو أكثر من معرّفات الخيارات غير صالح',
    'safeguarding_duplicate_option_key'    => 'يوجد بالفعل خيار بالمفتاح \':key\'',
    'safeguarding_tables_not_created'      => 'لم يتم إنشاء جداول الحماية بعد.',
    'safeguarding_message_not_found_or_reviewed' => 'الرسالة غير موجودة أو تمت مراجعتها بالفعل.',
    'guardian_not_found_in_tenant'         => 'ولي الأمر غير موجود في هذا المجتمع',
    'ward_guardian_same_person'            => 'لا يمكن أن يكون القاصر وولي الأمر الشخص نفسه',
    'safeguarding_assignment_not_found_or_revoked' => 'التعيين غير موجود أو تم إلغاؤه بالفعل.',
    'no_active_member_found'               => 'لا يوجد عضو نشط بالبريد الإلكتروني: :email',

    // ============================================
    // ADMIN — FEDERATION (additional)
    // ============================================
    'credit_agreements_fetch_failed'       => 'فشل تحميل اتفاقيات الرصيد',
    'credit_agreement_create_failed'       => 'فشل إنشاء اتفاقية الرصيد',
    'credit_agreement_update_failed'       => 'فشل تحديث اتفاقية الرصيد',
    'transactions_fetch_failed'            => 'فشل تحميل المعاملات',
    'external_user_fallback'               => 'مستخدم خارجي',
    'external_partner_fallback'            => 'شريك خارجي',
    'invalid_external_partner_id'          => 'معرّف الشريك الخارجي غير صالح',
    'invalid_external_receiver_id'         => 'معرّف المستلم الخارجي غير صالح',
    'external_partner_not_found'           => 'الشريك الخارجي غير موجود أو غير نشط',
    'external_partner_messaging_disabled'  => 'هذا الشريك لا يسمح بالمراسلة',
    'external_partner_api_failed'          => 'تعذّر الوصول إلى الشريك الخارجي',
    'federation_no_subject'                => '(بدون موضوع)',
    'federation_new_message_notif'         => 'رسالة جديدة عبر شبكة المجتمعات من :sender (:community): :subject',
    'external_partners_fetch_failed'       => 'فشل تحميل الشركاء الخارجيين',
    'external_partner_create_failed'       => 'فشل إنشاء الشريك الخارجي',
    'external_partner_update_failed'       => 'فشل تحديث الشريك الخارجي',
    'external_partner_delete_failed'       => 'فشل حذف الشريك الخارجي',
    'partner_logs_fetch_failed'            => 'فشل تحميل سجلات الشريك',
    'health_check_failed'                  => 'فشل فحص الحالة',
    'neighborhoods_fetch_failed'           => 'فشل تحميل الأحياء',
    'neighborhood_create_failed'           => 'فشل إنشاء الحي',
    'neighborhood_delete_failed'           => 'فشل حذف الحي',
    'neighborhood_add_tenant_failed'       => 'فشل إضافة المجتمع إلى الحي',
    'neighborhood_remove_tenant_failed'    => 'فشل إزالة المجتمع من الحي',
    'available_tenants_fetch_failed'       => 'فشل تحميل المجتمعات المتاحة',
    'federation_lockdown_activate_failed'  => 'فشل تفعيل الإغلاق',
    'federation_lockdown_lift_failed'      => 'فشل رفع الإغلاق',
    'federation_whitelist_add_failed'      => 'فشل إضافة المجتمع إلى القائمة البيضاء',
    'federation_whitelist_remove_failed'   => 'فشل إزالة المجتمع من القائمة البيضاء',
    'feature_update_failed'                => 'فشل تحديث الميزة',

    // ============================================
    // ADMIN — SETTINGS (additional)
    // ============================================
    'no_settings_provided'                 => 'لم يتم تقديم أي إعدادات',
    'unknown_feature_with_valid'           => 'ميزة غير معروفة: :feature. الميزات الصالحة: :valid',

    // ============================================
    // ADMIN — TOOLS (additional)
    // ============================================
    'from_url_required'                    => 'from_url مطلوب',
    'to_url_required'                      => 'to_url مطلوب',
    'redirect_create_failed'               => 'فشل إنشاء إعادة التوجيه',
    'redirect_not_found'                   => 'إعادة التوجيه غير موجودة',
    'redirect_not_found_or_missing_table'  => 'إعادة التوجيه غير موجودة أو الجدول غير موجود',
    'error_404_not_found'                  => 'سجل خطأ 404 غير موجود',
    'error_404_not_found_or_missing_table' => 'سجل خطأ 404 غير موجود أو الجدول غير موجود',
    'seed_type_required'                   => 'يلزم نوع بيانات أولية واحد على الأقل',
    'invalid_seed_types'                   => 'أنواع بيانات أولية غير صالحة: :invalid. الأنواع الصالحة: :valid',
    'invalid_backup_id'                    => 'معرّف النسخة الاحتياطية غير صالح',

    // ============================================
    // ADMIN — TIMEBANKING (additional)
    // ============================================
    'status_must_be_one_of'                => 'يجب أن تكون الحالة إحدى القيم: :statuses',
    'alert_not_found'                      => 'التنبيه غير موجود',
    'alert_update_failed'                  => 'فشل تحديث حالة التنبيه',
    'amount_must_be_nonzero'               => 'يجب ألا تكون amount صفرًا',
    'balance_adjust_failed'                => 'فشل تعديل الرصيد',
    'balance_would_go_negative'            => 'سيؤدي التعديل إلى رصيد سالب',

    // ============================================
    // ADMIN — WALLET GRANT (additional)
    // ============================================
    'user_id_positive_integer_required'    => 'user_id مطلوب ويجب أن يكون عددًا صحيحًا موجبًا',
    'amount_gt_zero_required'              => 'amount مطلوب ويجب أن يكون أكبر من صفر',
    'grant_amount_max_10000'               => 'لا يمكن أن تتجاوز قيمة المنحة 10,000 ساعة',

    // ============================================
    // ADMIN — GOALS / IDEATION / POLLS (additional)
    // ============================================
    'goal_not_found'                       => 'الهدف غير موجود',
    'goal_delete_failed'                   => 'فشل حذف الهدف',
    'challenge_delete_failed'              => 'فشل حذف التحدي',
    'challenge_status_update_failed'       => 'فشل تحديث حالة التحدي',
    'poll_delete_failed'                   => 'فشل حذف الاستطلاع',

    // ============================================
    // ADMIN — REPORTS / REVIEWS (additional)
    // ============================================
    'report_already_status'                => 'البلاغ بالفعل في حالة :status',

    // ============================================
    // ADMIN — FEED (additional)
    // ============================================
    'feed_item_not_found'                  => 'عنصر الموجز غير موجود',

    // ============================================
    // USER-FACING — STORIES
    // ============================================
    'stories_fetch_failed'                 => 'فشل تحميل القصص',
    'user_stories_fetch_failed'            => 'فشل تحميل قصص المستخدم',
    'story_image_too_large'                => 'يجب أن يكون حجم الصورة أقل من 10 ميجابايت',
    'story_invalid_image_type'             => 'يُسمح فقط بصور JPEG وPNG وGIF وWebP',
    'story_upload_failed'                  => 'فشل رفع الصورة',
    'story_video_too_large'                => 'يجب أن يكون حجم الفيديو أقل من 50 ميجابايت',
    'story_invalid_video_type'             => 'يُسمح فقط بفيديوهات MP4 وWebM وOGG وMOV',
    'story_video_upload_failed'            => 'فشل رفع الفيديو',
    'story_media_required'                 => 'قصص :type تتطلب ملف وسائط',
    'story_text_required'                  => 'القصص النصية تتطلب محتوى',
    'story_create_failed'                  => 'فشل إنشاء القصة',
    'story_view_failed'                    => 'فشل تسجيل المشاهدة',
    'story_viewers_failed'                 => 'فشل تحميل المشاهدين',
    'story_reaction_required'              => 'نوع التفاعل مطلوب',
    'story_react_failed'                   => 'فشل إضافة التفاعل',
    'story_delete_failed'                  => 'فشل حذف القصة',
    'story_poll_option_required'           => 'رقم الخيار مطلوب',
    'story_vote_failed'                    => 'فشل إرسال التصويت',
    'story_highlights_fetch_failed'        => 'فشل تحميل القصص المميزة',
    'story_highlight_stories_failed'       => 'فشل تحميل قصص المجموعة المميزة',
    'story_highlight_title_required'       => 'عنوان المجموعة المميزة مطلوب',
    'story_highlight_create_failed'        => 'فشل إنشاء المجموعة المميزة',
    'story_id_required'                    => 'معرّف القصة مطلوب',
    'story_highlight_add_failed'           => 'فشل إضافة القصة إلى المجموعة المميزة',
    'story_reply_required'                 => 'نص الرد مطلوب',
    'story_reply_failed'                   => 'فشل إرسال الرد',
    'story_highlight_delete_failed'        => 'فشل حذف المجموعة المميزة',
    'story_archive_fetch_failed'           => 'فشل تحميل القصص المؤرشفة',
    'story_close_friends_failed'           => 'فشل تحميل قائمة الأصدقاء المقرّبين',
    'story_friend_id_required'             => 'معرّف الصديق مطلوب',
    'story_add_friend_failed'              => 'فشل إضافة صديق مقرّب',
    'story_remove_friend_failed'           => 'فشل إزالة صديق مقرّب',
    'story_event_type_required'            => 'نوع الحدث مطلوب',
    'story_analytics_failed'               => 'فشل تحميل التحليلات',
    'story_highlight_update_failed'        => 'فشل تحديث المجموعة المميزة',
    'story_highlight_remove_failed'        => 'فشل إزالة القصة من المجموعة المميزة',
    'story_stickers_must_be_array'         => 'يجب أن تكون الملصقات مصفوفة',
    'story_save_stickers_failed'           => 'فشل حفظ الملصقات',
    'story_order_required'                 => 'مصفوفة الترتيب مطلوبة',
    'story_reorder_failed'                 => 'فشل إعادة ترتيب المجموعات المميزة',

    // ============================================
    // USER-FACING — EXCHANGES
    // ============================================
    'exchange_feature_disabled'            => 'سير عمل التبادل غير مفعّل لهذا المجتمع',
    'exchange_create_failed'               => 'فشل إنشاء طلب التبادل',
    'exchange_provider_only_accept'        => 'يمكن لمقدّم الخدمة فقط قبول هذا الطلب',
    'exchange_accept_failed'               => 'تعذّر قبول طلب التبادل هذا',
    'exchange_provider_only_decline'       => 'يمكن لمقدّم الخدمة فقط رفض هذا الطلب',
    'exchange_decline_failed'              => 'تعذّر رفض طلب التبادل هذا',
    'exchange_start_failed'                => 'تعذّر بدء هذا التبادل',
    'exchange_complete_failed'             => 'تعذّر إكمال هذا التبادل',
    'exchange_hours_gt_zero'               => 'يجب أن تكون hours أكبر من 0',
    'exchange_confirm_failed'              => 'تعذّر تأكيد هذا التبادل',
    'exchange_requester_insufficient'      => 'رصيد العضو المستفيد من الخدمة لا يكفي لإتمام هذا التبادل',
    'exchange_completed_credits'           => 'اكتمل التبادل! تم تحويل الرصيد.',
    'exchange_disputed_broker'             => 'تم تسجيل الساعات. يوجد اختلاف - سيراجعه منسّق.',
    'exchange_hours_confirmed'             => 'تم تأكيد الساعات',
    'exchange_cancel_failed'               => 'تعذّر إلغاء هذا التبادل',

    // ============================================
    // USER-FACING — EVENTS (additional)
    // ============================================
    'event_lat_lon_required'               => 'خط العرض وخط الطول مطلوبان',
    'event_lat_range'                      => 'يجب أن يكون خط العرض بين -90 و90',
    'event_lon_range'                      => 'يجب أن يكون خط الطول بين -180 و180',
    'event_rsvp_status_required'           => 'حالة الرد على الدعوة مطلوبة',
    'event_full_waitlisted_msg'            => 'الفعالية ممتلئة. تمت إضافتك إلى قائمة الانتظار.',
    'event_too_early_checkin'              => 'تسجيل الحضور غير متاح إلا قبل 30 دقيقة من بدء الفعالية',
    'event_ended_checkin'                  => 'تسجيل الحضور لم يعد متاحًا — انتهت الفعالية منذ أكثر من 24 ساعة',
    'event_organizer_only_checkin'         => 'يمكن لمنظّم الفعالية فقط تسجيل حضور المشاركين',
    'event_not_rsvped'                     => 'هذا المستخدم لم يؤكد حضوره لهذه الفعالية',
    'event_already_checked_in'             => 'تم تسجيل حضور هذا المشارك بالفعل',
    'event_checkin_failed'                 => 'فشل تسجيل حضور المشارك',
    'event_waitlist_failed'                => 'فشل الانضمام إلى قائمة الانتظار',
    'event_reminders_must_be_array'        => 'يجب أن تكون reminders مصفوفة',
    'event_reminders_update_failed'        => 'فشل تحديث التذكيرات',
    'event_user_id_required'               => 'user_id مطلوب',
    'event_user_ids_array_required'        => 'يجب أن تكون user_ids مصفوفة غير فارغة',
    'event_series_title_required'          => 'عنوان السلسلة مطلوب',
    'event_series_not_found'               => 'السلسلة غير موجودة',
    'event_series_id_required'             => 'series_id مطلوب',
    'event_scope_must_be_single_or_all'    => 'يجب أن تكون scope "single" أو "all"',
    'event_no_image_uploaded'              => 'لم يتم رفع ملف صورة أو حدث خطأ في الرفع',
    'event_image_upload_failed'            => 'فشل رفع الصورة',

    // ============================================
    // USER-FACING — AI CHAT (additional)
    // ============================================
    'ai_streaming_not_available'           => 'الدردشة المتدفقة غير متاحة بعد. استخدم نقطة الدردشة العادية.',
    'ai_conversation_not_found'            => 'المحادثة غير موجودة',
    'ai_feature_disabled'                  => 'إنشاء المحتوى غير مفعّل',
    'ai_rate_limit'                        => 'تم بلوغ حد الاستخدام',
    'ai_original_message_required'         => 'الرسالة الأصلية مطلوبة',
    'ai_error_generic'                     => 'واجهت خدمة الذكاء الاصطناعي خطأ. يرجى المحاولة مرة أخرى.',

    // ============================================
    // USER-FACING — MESSAGES (additional)
    // ============================================
    'message_recipient_required'           => 'recipient_id مطلوب',
    'message_body_or_voice_required'       => 'نص الرسالة أو الرسالة الصوتية مطلوب',
    'message_too_long'                     => 'الرسالة طويلة جدًا (الحد الأقصى 10000 حرف)',
    'message_body_required'                => 'نص الرسالة مطلوب',
    'message_not_found'                    => 'الرسالة غير موجودة',
    'message_no_archived_found'            => 'لم يتم العثور على محادثة مؤرشفة',
    'message_emoji_required'               => 'الرمز التعبيري مطلوب',
    'message_invalid_emoji'                => 'رمز تعبيري غير صالح',
    'message_other_user_required'          => 'معرّف المستخدم الآخر مطلوب',
    'message_no_audio'                     => 'لم يتم تقديم بيانات صوتية',
    'message_voice_upload_failed'          => 'فشل رفع الملف الصوتي',
    'message_recipient_id_required'        => 'معرّف المستلم مطلوب',
    'message_voice_file_required'          => 'ملف الرسالة الصوتية مطلوب',
    'message_voice_send_failed'            => 'فشل إرسال الرسالة الصوتية',
    'message_target_language_required'     => 'اللغة المستهدفة مطلوبة',
    'message_no_transcript'                => 'لا يوجد نص مكتوب لهذه الرسالة لترجمته',
    'message_no_translatable_content'     => 'لا يوجد محتوى في هذه الرسالة لترجمته',
    'message_translation_failed'           => 'فشلت الترجمة. يرجى المحاولة مرة أخرى.',
    'conversation_not_found'               => 'المحادثة غير موجودة',

    // ============================================
    // USER-FACING — LISTINGS (additional)
    // ============================================
    'listing_edit_own_only'                => 'يمكنك تعديل إعلاناتك فقط',
    'listing_delete_own_only'              => 'يمكنك حذف إعلاناتك فقط',
    'listing_delete_failed'                => 'فشل حذف الإعلان',
    'listing_modify_forbidden'             => 'ليس لديك صلاحية تعديل هذا الإعلان',
    'listing_analytics_forbidden'          => 'ليس لديك صلاحية عرض التحليلات',
    'listing_tags_must_be_array'           => 'يجب أن تكون الوسوم مصفوفة من النصوص',
    'listing_no_image_uploaded'            => 'لم يتم رفع ملف صورة أو حدث خطأ في الرفع',
    'listing_image_upload_failed'          => 'فشل رفع الصورة',
    'listing_renewal_failed'               => 'فشل تجديد الإعلان',

    // ============================================
    // USER-FACING — GAMIFICATION (additional)
    // ============================================
    'gamification_challenges_failed'       => 'فشل تحميل التحديات',
    'gamification_challenge_not_started'   => 'لم تبدأ هذا التحدي',
    'gamification_challenge_already_claimed' => 'لقد حصلت على هذه المكافأة بالفعل',
    'gamification_challenge_not_completed' => 'لم تكمل هذا التحدي بعد',
    'gamification_claim_failed'            => 'فشل الحصول على مكافأة التحدي',
    'gamification_collections_failed'      => 'فشل تحميل المجموعات',
    'gamification_daily_unavailable'       => 'المكافآت اليومية غير متاحة',
    'gamification_daily_already_claimed'   => 'تم الحصول على المكافأة اليومية اليوم بالفعل',
    'gamification_daily_claim_failed'      => 'فشل الحصول على المكافأة اليومية',
    'gamification_shop_failed'             => 'فشل تحميل المتجر',
    'gamification_purchase_failed'         => 'فشلت عملية الشراء',
    'gamification_badge_keys_array'        => 'يجب أن تكون badge_keys مصفوفة',
    'gamification_max_5_showcase'          => 'يمكن عرض 5 شارات كحد أقصى',
    'gamification_badges_not_owned'        => 'أنت لا تملك بعض الشارات المحددة',
    'gamification_showcase_update_failed'  => 'فشل تحديث واجهة العرض',
    'gamification_seasons_failed'          => 'فشل تحميل المواسم',
    'gamification_season_current_failed'   => 'فشل تحميل الموسم الحالي',
    'gamification_nexus_score_failed'      => 'فشل تحميل NexusScore',
    'gamification_item_id_required'        => 'معرّف العنصر مطلوب',

    // ============================================
    // USER-FACING — SOCIAL / FEED (additional)
    // ============================================
    'social_target_required'               => 'target_type و target_id مطلوبان',
    'social_invalid_target_type'           => 'قيمة target_type غير صالحة',
    'social_post_content_required'         => 'محتوى المنشور أو صورة مطلوب',
    'social_group_membership_required'     => 'يجب أن تكون عضوًا في هذه المجموعة لتتمكن من النشر',
    'social_post_create_failed'            => 'تعذّر إنشاء المنشور',
    'social_post_delete_own_only'          => 'يمكنك حذف منشوراتك فقط',
    'social_invalid_target'                => 'هدف غير صالح',
    'social_like_failed'                   => 'تعذّرت معالجة الإعجاب',
    'social_likers_failed'                 => 'تعذّر جلب المعجبين',
    'social_invalid_action'                => 'إجراء غير صالح',
    'social_comments_failed'               => 'تعذّر جلب التعليقات',
    'social_comment_empty'                 => 'لا يمكن أن يكون التعليق فارغًا',
    'social_comment_post_failed'           => 'تعذّر نشر التعليق',
    'social_share_content_required'        => 'محتوى غير صالح للمشاركة',
    'social_share_failed'                  => 'تعذّرت المشاركة',
    'social_unsupported_delete_type'       => 'نوع الهدف غير مدعوم للحذف',
    'social_content_not_found'             => 'لم يتم العثور على :type',
    'social_delete_unauthorized'           => 'غير مصرّح لك بحذف هذا المحتوى',
    'social_delete_failed'                 => 'تعذّر الحذف',
    'social_invalid_reaction'              => 'بيانات التفاعل غير صالحة',
    'social_reaction_failed'               => 'تعذّر تبديل التفاعل',
    'social_invalid_reply'                 => 'بيانات الرد غير صالحة',
    'social_reply_failed'                  => 'تعذّر نشر الرد',
    'social_invalid_edit'                  => 'بيانات التعديل غير صالحة',
    'social_edit_unauthorized'             => 'غير مصرّح لك بتعديل هذا التعليق',
    'social_edit_failed'                   => 'تعذّر تعديل التعليق',
    'social_invalid_comment_id'            => 'معرّف التعليق غير صالح',
    'social_comment_delete_unauthorized'   => 'غير مصرّح لك بحذف هذا التعليق',
    'social_comment_delete_failed'         => 'تعذّر حذف التعليق',
    'social_search_failed'                 => 'فشل البحث',
    'social_feed_failed'                   => 'تعذّر تحميل الموجز',
    'social_question_required'             => 'السؤال مطلوب',
    'social_min_2_options'                 => 'مطلوب خياران على الأقل',
    'social_option_id_required'            => 'option_id مطلوب',

    // ============================================
    // USER-FACING — JOBS (additional)
    // ============================================
    'job_feature_disabled'                 => 'وحدة الوظائف الشاغرة غير مفعّلة لهذا المجتمع',
    'job_vacancy_not_found'                => 'لم يتم العثور على الوظيفة الشاغرة',
    'job_create_failed'                    => 'تعذّر إنشاء الوظيفة الشاغرة',
    'job_cv_invalid_type'                  => 'نوع الملف غير صالح. المسموح: PDF و DOC و DOCX',
    'job_cv_too_large'                     => 'الملف كبير جدًا. الحد الأقصى 5MB',
    'job_cv_type_not_allowed'              => 'نوع الملف هذا غير مسموح به',
    'job_already_applied'                  => 'لقد تقدّمت بالفعل لهذه الوظيفة',
    'job_application_not_found'            => 'لم يتم العثور على الطلب',
    'job_access_denied'                    => 'تم رفض الوصول',
    'job_no_cv_attached'                   => 'لا توجد سيرة ذاتية مرفقة بهذا الطلب',
    'job_cv_file_not_found'                => 'لم يتم العثور على ملف السيرة الذاتية',
    'job_status_required'                  => 'الحالة مطلوبة',
    'job_scheduled_at_required'            => 'scheduled_at مطلوب',
    'job_interview_propose_failed'         => 'تعذّر اقتراح المقابلة. تحقق من ملكية الطلب والبيانات.',
    'job_interview_accept_failed'          => 'تعذّر قبول المقابلة. ربما لا تكون موجودة أو تم التعامل معها بالفعل.',
    'job_interview_decline_failed'         => 'تعذّر رفض المقابلة. ربما لا تكون موجودة أو تم التعامل معها بالفعل.',
    'job_interview_cancel_failed'          => 'تعذّر إلغاء المقابلة. ربما لا تكون موجودة أو اكتملت بالفعل.',
    'job_vacancy_owner_only_interviews'    => 'صاحب الوظيفة فقط يمكنه عرض المقابلات',
    'job_offer_create_failed'              => 'تعذّر إنشاء العرض. تحقق من ملكية الطلب أو ربما يوجد عرض بالفعل.',
    'job_offer_accept_failed'              => 'تعذّر قبول العرض. ربما لا يكون موجودًا أو تم التعامل معه بالفعل.',
    'job_offer_reject_failed'              => 'تعذّر رفض العرض. ربما لا يكون موجودًا أو تم التعامل معه بالفعل.',
    'job_offer_withdraw_failed'            => 'تعذّر سحب العرض. ربما لا يكون موجودًا أو تم التعامل معه بالفعل.',
    'job_offer_not_found'                  => 'لم يتم العثور على العرض',
    'job_vacancy_owner_only_referrals'     => 'صاحب الوظيفة فقط يمكنه عرض إحصائيات الإحالة',
    'job_vacancy_owner_only_scoring'       => 'صاحب الوظيفة فقط يمكنه تقييم الطلبات',
    'job_scorecard_save_failed'            => 'تعذّر حفظ بطاقة التقييم',
    'job_team_add_failed'                  => 'تعذّرت إضافة عضو الفريق',
    'job_team_remove_failed'               => 'تعذّرت إزالة عضو الفريق',
    'job_vacancy_owner_only_team'          => 'صاحب الوظيفة فقط يمكنه عرض أعضاء الفريق',
    'job_profile_save_failed'              => 'تعذّر حفظ الملف الشخصي',
    'job_template_create_failed'           => 'تعذّر إنشاء القالب',
    'job_erasure_failed'                   => 'فشل المسح',
    'job_rule_create_failed'               => 'تعذّر إنشاء القاعدة',
    'job_bulk_ids_status_required'         => 'application_ids و status مطلوبان',
    'job_bulk_max_1000'                    => 'الحد الأقصى 1000 معرّف طلب لكل طلب',
    'job_ai_generate_failed'               => 'تعذّر إنشاء الوصف',
    'listing_ai_generate_failed'           => 'تعذّر إنشاء الوصف. يرجى المحاولة مرة أخرى.',
    'job_resume_visibility_failed'         => 'تعذّر تحديث ظهور السيرة الذاتية',
    'job_candidate_not_found'              => 'لم يتم العثور على ملف المرشّح أو أنه غير قابل للبحث',
    'job_referral_failed'                  => 'تعذّر إنشاء رمز الإحالة',
    'job_slots_required'                   => 'مطلوب موعد واحد على الأقل',
    'job_date_range_required'              => 'date_from و date_to مطلوبان',
    'job_day_config_required'              => 'day_config مطلوب',

    // ============================================
    // USER-FACING — VOLUNTEER COMMUNITY (additional)
    // ============================================
    'vol_feature_disabled'                 => 'وحدة التطوع غير مفعّلة لهذا المجتمع',
    'vol_waitlist_not_found'               => 'لم يتم العثور على إدخال قائمة الانتظار',
    'vol_waitlist_own_only'                => 'يمكنك المطالبة بمكانك في قائمة الانتظار فقط',
    'vol_action_accept_reject'             => 'يجب أن يكون الإجراء قبولًا أو رفضًا',
    'vol_action_approve_reject'            => 'يجب أن يكون الإجراء موافقة أو رفضًا',
    'vol_group_id_required'                => 'معرّف المجموعة مطلوب',
    'vol_user_id_required'                 => 'معرّف المستخدم مطلوب',
    'vol_field_label_required'             => 'field_label مطلوب',
    'vol_custom_field_create_failed'       => 'تعذّر إنشاء الحقل المخصص',
    'vol_custom_field_not_found'           => 'لم يتم العثور على الحقل المخصص',
    'vol_project_not_found'                => 'لم يتم العثور على المشروع',
    'vol_project_update_forbidden'         => 'لا يمكن تحديث هذا المشروع',
    'vol_giving_day_not_found'             => 'لم يتم العثور على يوم العطاء',
    'vol_invalid_reminder_type'            => 'قيمة reminder_type غير صالحة. يجب أن تكون إحدى: :types',
    'vol_consent_invalid_token'            => 'رمز الموافقة غير صالح أو منتهي الصلاحية',
    'vol_consent_not_found'                => 'لم يتم العثور على الموافقة',

    // ============================================
    // USER-FACING — FEDERATION (additional)
    // ============================================
    'fed_not_available'                    => 'شبكة المجتمعات غير مفعّلة لمجتمعك.',
    'fed_opt_in_failed'                    => 'تعذّر تفعيل شبكة المجتمعات. يرجى المحاولة مرة أخرى.',
    'fed_setup_failed'                     => 'تعذّر تفعيل شبكة المجتمعات. يرجى المحاولة مرة أخرى.',
    'fed_opt_out_failed'                   => 'تعذّر تعطيل شبكة المجتمعات. يرجى المحاولة مرة أخرى.',
    'fed_member_not_found'                 => 'لم يتم العثور على العضو في شبكة المجتمعات أو لا يمكن الوصول إليه.',
    'fed_member_profile_failed'            => 'تعذّر تحميل ملف العضو.',
    'fed_sender_not_opted_in'              => 'يجب الانضمام إلى شبكة المجتمعات قبل إرسال الرسائل.',
    'fed_sender_messaging_disabled'        => 'يجب تفعيل الرسائل عبر شبكة المجتمعات في إعداداتك قبل إرسال الرسائل.',
    'fed_recipient_not_found'              => 'لم يتم العثور على المستلم.',
    'fed_messaging_disabled'               => 'هذا العضو لا يقبل الرسائل عبر شبكة المجتمعات.',
    'fed_no_partnership'                   => 'لا توجد شراكة نشطة مع مجتمع المستلم.',
    'fed_messaging_not_allowed'            => 'الرسائل غير مفعّلة لهذه الشراكة.',
    'fed_send_failed'                      => 'تعذّر إرسال الرسالة. يرجى المحاولة مرة أخرى.',
    'fed_message_not_found'                => 'لم يتم العثور على الرسالة.',
    'fed_mark_read_failed'                 => 'تعذّر تعليم الرسالة كمقروءة.',
    'fed_settings_update_failed'           => 'تعذّر تحديث الإعدادات. يرجى المحاولة مرة أخرى.',
    'fed_receiver_ids_required'            => 'receiver_id و receiver_tenant_id مطلوبان.',
    'fed_must_opt_in_first'                => 'يجب الانضمام إلى شبكة المجتمعات أولًا.',
    'fed_transactions_not_enabled'         => 'لم تقم بتفعيل المعاملات عبر شبكة المجتمعات.',
    'fed_receiver_id_required'             => 'معرّف المستلم مطلوب.',
    'fed_receiver_tenant_required'         => 'معرّف مجتمع المستلم مطلوب.',
    'fed_amount_required'                  => 'المبلغ مطلوب.',
    'fed_description_required'             => 'الوصف مطلوب.',
    'fed_amount_range'                     => 'يجب أن يكون المبلغ بين 1 و 100 ساعة كاملة.',
    'fed_no_self_transaction'              => 'لا يمكن إرسال معاملة إلى نفسك.',
    'fed_recipient_transactions_disabled'  => 'المستلم لم يفعّل المعاملات عبر شبكة المجتمعات.',
    'fed_partnership_no_transactions'      => 'الشراكة لا تسمح بالمعاملات.',
    'fed_insufficient_balance'             => 'الرصيد غير كافٍ.',
    'fed_transaction_failed'               => 'فشلت المعاملة. يرجى المحاولة مرة أخرى.',
    'fed_partner_no_transactions'          => 'هذا الشريك لا يسمح بالمعاملات.',
    'fed_external_partner_rejected'        => 'رفض الشريك الخارجي المعاملة.',

    // ============================================
    // USER-FACING — USERS / PROFILE (additional)
    // ============================================
    'user_profile_incomplete'              => 'الملف الشخصي لهذا العضو غير مكتمل بعد',
    'user_theme_update_failed'             => 'تعذّر تحديث تفضيل المظهر',
    'user_theme_prefs_update_failed'       => 'تعذّر تحديث تفضيلات المظهر',
    'user_invalid_accent_color'            => 'لون التمييز غير صالح. استخدم لون hex صالحًا مثل #6366f1.',
    'user_invalid_font_size'               => 'حجم الخط غير صالح. اختر صغير أو متوسط أو كبير.',
    'user_invalid_density'                 => 'كثافة التخطيط غير صالحة. اختر مضغوط أو مريح أو واسع.',
    'user_invalid_boolean_preference'      => 'تفضيل إمكانية الوصول غير صالح. استخدم true أو false.',
    'user_lang_update_failed'              => 'تعذّر تحديث تفضيل اللغة',
    'user_current_password_required'       => 'كلمة المرور الحالية مطلوبة',
    'user_new_password_required'           => 'كلمة المرور الجديدة مطلوبة',
    'user_password_required'               => 'كلمة المرور مطلوبة',
    'user_invalid_password'                => 'كلمة مرور غير صالحة',
    'user_no_valid_prefs'                  => 'لم يتم تقديم تفضيلات صالحة',
    'user_prefs_update_failed'             => 'تعذّر تحديث التفضيلات',
    'user_consent_slug_required'           => 'معرّف الموافقة مفقود',
    'user_consent_update_failed'           => 'تعذّر تحديث تفضيلات الموافقة',
    'user_duplicate_request'               => 'يوجد طلب مشابه قيد الانتظار بالفعل',
    'user_request_failed'                  => 'تعذّر إرسال الطلب. يرجى المحاولة مرة أخرى.',
    'user_no_avatar_uploaded'              => 'لم يتم رفع ملف الصورة الرمزية أو حدث خطأ في الرفع',

    // ============================================
    // USER-FACING — WEBAUTHN (additional)
    // ============================================
    'webauthn_invalid_credential'          => 'بيانات الاعتماد غير صالحة',
    'webauthn_registration_failed'         => 'فشل تسجيل مفتاح المرور. يرجى المحاولة مرة أخرى.',
    'webauthn_invalid_assertion'           => 'بيانات التأكيد غير صالحة',
    'webauthn_credential_not_found'        => 'لم يتم العثور على بيانات الاعتماد',
    'webauthn_auth_failed'                 => 'فشلت المصادقة بمفتاح المرور. يرجى المحاولة مرة أخرى.',
    'webauthn_name_fields_required'        => 'credential_id و device_name مطلوبان',
    'webauthn_name_empty'                  => 'لا يمكن أن يكون device_name فارغًا',
    'webauthn_challenge_expired'           => 'التحدي منتهي الصلاحية أو غير صالح',
    'webauthn_challenge_user_mismatch'     => 'عدم تطابق مستخدم التحدي',
    'webauthn_challenge_invalid_type'      => 'نوع التحدي غير صالح',
    'webauthn_challenge_tenant_mismatch'   => 'عدم تطابق مجتمع التحدي',
    'webauthn_challenge_expired_simple'    => 'انتهت صلاحية التحدي',

    // ============================================
    // USER-FACING — LEGAL (additional)
    // ============================================
    'legal_doc_type_not_found'             => 'لم يتم العثور على نوع المستند',
    'legal_version_not_found'              => 'لم يتم العثور على الإصدار',
    'legal_versions_same_doc_required'     => 'يجب أن تنتمي الإصدارات إلى المستند نفسه',
    'legal_comparison_failed'              => 'فشلت المقارنة',
    'legal_missing_doc_or_version'         => 'document_id أو version_id مفقود',
    'legal_not_current_version'            => 'هذا ليس الإصدار الحالي',
    'legal_acceptance_failed'              => 'تعذّر تسجيل القبول',

    // ============================================
    // USER-FACING — GROUP EXCHANGES
    // ============================================
    'group_exchange_hours_gt_zero'         => 'يجب أن يكون إجمالي الساعات أكبر من 0',
    'group_exchange_create_failed'         => 'تعذّر إنشاء التبادل',
    'group_exchange_organizer_update_only' => 'المنظّم فقط يمكنه التحديث',
    'group_exchange_cannot_update_final'   => 'لا يمكن تحديث تبادل مكتمل أو ملغى',
    'group_exchange_organizer_cancel_only' => 'المنظّم فقط يمكنه الإلغاء',
    'group_exchange_user_role_required'    => 'user_id و role مطلوبان',
    'group_exchange_participant_failed'    => 'تعذّرت إضافة المشارك (ربما يكون موجودًا بالفعل)',
    'group_exchange_organizer_complete_only' => 'المنظّم فقط يمكنه الإكمال',

    // ============================================
    // USER-FACING — GOALS (additional)
    // ============================================
    'goal_private'                         => 'هذا الهدف خاص',
    'goal_not_found_or_not_owned'          => 'لم يتم العثور على الهدف أو أنه ليس ملكك',
    'goal_increment_required'              => 'قيمة الزيادة مطلوبة',
    'goal_buddy_conflict'                  => 'لا يمكنك أن تصبح رفيقًا لهذا الهدف',
    'goal_template_not_found'              => 'لم يتم العثور على القالب',

    // ============================================
    // USER-FACING — VOLUNTEER WELLBEING (additional)
    // ============================================
    'vol_mood_range'                       => 'يجب أن يكون المزاج بين 1 و 5',
    'vol_checkin_save_failed'              => 'تعذّر حفظ تسجيل الحضور',
    'vol_response_accept_decline'          => 'يجب أن يكون الرد مقبولًا أو مرفوضًا',
    'vol_incident_not_found'               => 'لم يتم العثور على الحادثة',
    'vol_incident_view_forbidden'          => 'ليس لديك إذن لعرض هذه الحادثة',
    'vol_dlp_user_required'                => 'dlp_user_id مطلوب ويجب أن يكون عددًا صحيحًا موجبًا',
    'vol_training_not_found'               => 'لم يتم العثور على سجل التدريب',
    'vol_training_reject_reason'           => 'السبب مطلوب لرفض سجل التدريب',

    // ============================================
    // USER-FACING — KNOWLEDGE BASE (additional)
    // ============================================
    'kb_article_not_found'                 => 'لم يتم العثور على المقال',
    'kb_search_query_required'             => 'عبارة البحث مطلوبة',
    'kb_cannot_delete_with_children'       => 'لا يمكن حذف مقال يحتوي على مقالات فرعية',
    'kb_is_helpful_required'               => 'الحقل is_helpful مطلوب',

    // ============================================
    // USER-FACING — REGISTRATION POLICY (additional)
    // ============================================
    'reg_session_id_required'              => 'معرّف الجلسة مطلوب',
    'reg_unknown_provider'                 => 'مزوّد غير معروف',
    'reg_credential_required'              => 'مطلوب حقل واحد على الأقل من بيانات الاعتماد',
    'reg_invalid_expires_at'               => 'تاريخ expires_at غير صالح',
    'reg_code_id_required'                 => 'معرّف الرمز مطلوب',
    'reg_invite_code_not_found'            => 'لم يتم العثور على رمز الدعوة',
    'reg_verification_unavailable'         => 'خدمة التحقق غير متاحة مؤقتًا',
    'reg_closed'                           => 'هذا المجتمع لا يستقبل أعضاء جددًا حاليًا.',
    'reg_invite_code_invalid'              => 'رمز الدعوة غير صالح أو سبق استخدامه.',
    'reg_invite_code_required'             => 'رمز الدعوة مطلوب',

    // ============================================
    // USER-FACING — POLLS (additional)
    // ============================================
    'poll_not_found_or_not_owned'          => 'لم يتم العثور على الاستطلاع أو أنه ليس ملكك',
    'poll_already_voted'                   => 'لقد صوّتّ بالفعل في هذا الاستطلاع',
    'poll_rankings_required'               => 'مصفوفة الترتيب مطلوبة',
    'poll_already_ranked'                  => 'لقد أرسلت الترتيب بالفعل',
    'poll_not_ranked_choice'               => 'هذا ليس استطلاعًا بالاختيار المرتّب',
    'poll_not_found_or_unauthorized'       => 'لم يتم العثور على الاستطلاع أو غير مصرّح لك',

    // ============================================
    // ADDITIONAL KEYS — i18n conversion (2026-03-30)
    // ============================================

    // Auth
    'email_and_password_required'          => 'البريد الإلكتروني وكلمة المرور مطلوبان',
    'too_many_login_attempts'              => 'محاولات تسجيل دخول كثيرة جدًا. يرجى المحاولة لاحقًا.',
    'too_many_attempts'                    => 'محاولات كثيرة جدًا. يرجى المحاولة لاحقًا.',
    'invalid_credentials'                  => 'بيانات الدخول غير صحيحة',
    'account_suspended'                    => 'الحساب موقوف',
    'not_authenticated'                    => 'لم تتم المصادقة',
    'unauthorized'                         => 'غير مصرّح',
    'bearer_token_required'               => 'رمز Bearer مطلوب',
    'invalid_or_expired_token'             => 'الرمز غير صالح أو منتهي الصلاحية',
    'invalid_or_expired_refresh_token'     => 'رمز التحديث غير صالح أو منتهي الصلاحية',
    'invalid_token_type'                   => 'نوع الرمز غير صالح',
    'invalid_token_payload'                => 'حمولة الرمز غير صالحة',
    'invalid_refresh_token_or_revoked'     => 'رمز التحديث غير صالح أو تم إلغاؤه بالفعل',
    'refresh_token_required'               => 'رمز التحديث مطلوب',
    'missing_token'                        => 'الرمز مفقود',
    'token_required'                       => 'الرمز مطلوب',
    'invalid_csrf_token'                   => 'رمز CSRF غير صالح',
    'no_pending_2fa_session'               => 'لا توجد جلسة تحقق بخطوتين قيد الانتظار',
    'session_expired'                      => 'انتهت صلاحية الجلسة',
    'code_required'                        => 'الرمز مطلوب',
    'auth_error'                           => 'خطأ في المصادقة',

    // Validation — generic
    'action_required'                      => 'الإجراء مطلوب',
    'role_required'                        => 'الدور مطلوب',
    'question_required'                    => 'السؤال مطلوب',
    'answer_required'                      => 'الإجابة مطلوبة',
    'skill_name_required'                  => 'skill_name مطلوب',
    'emoji_required'                       => 'الرمز التعبيري مطلوب',
    'increment_required'                   => 'قيمة الزيادة مطلوبة',
    'name_max_length'                      => 'يجب ألا يتجاوز الاسم 255 حرفًا',
    'title_and_body_required'              => 'العنوان والنص مطلوبان',
    'query_params_must_be_object'          => 'يجب أن يكون query_params كائنًا',
    'schedule_required_array'              => 'schedule مطلوب ويجب أن يكون مصفوفة',
    'day_range_0_6'                        => 'يجب أن يكون day بين 0 و 6',
    'preferences_array_required'           => 'يجب أن يكون preferences مصفوفة غير فارغة من {option_id, value}',
    'preference_option_id_required'        => 'preferences[:index].option_id مطلوب',
    'target_type_and_id_required'          => 'target_type و target_id مطلوبان',
    'item_type_and_id_required'            => 'item_type و item_id مطلوبان',
    'invalid_item_type'                    => 'قيمة item_type غير صالحة',
    'user_id_and_role_required'            => 'user_id و role مطلوبان',
    'consent_id_or_type_required'          => 'consent_id أو consent_type مطلوب',
    'alt_text_must_be_string'              => 'يجب أن يكون alt_text نصًا',
    'media_ids_required'                   => 'يجب أن يكون media_ids مصفوفة غير فارغة',
    'missing_socket_or_channel'            => 'socket_id أو channel_name مفقود',
    'invalid_channel_type'                 => 'نوع القناة غير صالح',
    'missing_id_or_action'                 => 'المعرّف أو الإجراء مفقود',
    'missing_signature_headers'            => 'ترويسات التوقيع مفقودة',
    'empty_payload'                        => 'الحمولة فارغة',
    'invalid_json_payload'                 => 'حمولة JSON غير صالحة',
    'recipient_id_required_for_user'       => 'recipient_id مطلوب عند التبرع لمستخدم',
    'at_least_one_policy_field_required'   => 'مطلوب حقل سياسة واحد على الأقل (مثل max_amount و requires_receipt و auto_approve_below و description و enabled)',

    // Passwords
    'passwords_do_not_match'               => 'كلمتا المرور غير متطابقتين',
    'invalid_password'                     => 'كلمة مرور غير صالحة',
    'invalid_reset_token'                  => 'رمز إعادة التعيين غير صالح أو منتهي الصلاحية. يرجى طلب إعادة تعيين جديدة لكلمة المرور.',
    'unable_to_reset_password'             => 'تعذّرت إعادة تعيين كلمة المرور. يرجى طلب إعادة تعيين جديدة لكلمة المرور.',

    // Verification
    'verification_token_required'          => 'رمز التحقق مطلوب',
    'invalid_verification_token'           => 'رمز التحقق غير صالح أو منتهي الصلاحية. يرجى طلب رسالة تحقق جديدة.',
    'verification_resend_cooldown'         => 'يرجى الانتظار دقيقة واحدة على الأقل قبل طلب رسالة تحقق أخرى',

    // Resources — not found
    'connection_not_found'                 => 'لم يتم العثور على الاتصال',
    'connection_not_pending'               => 'طلب الاتصال هذا ليس قيد الانتظار أو أنك لست المستلم',
    'connection_request_not_found'         => 'لم يتم العثور على طلب الاتصال',
    'consent_record_not_found'             => 'لم يتم العثور على سجل الموافقة',
    'notification_not_found'               => 'لم يتم العثور على الإشعار',
    'transaction_not_found'                => 'لم يتم العثور على المعاملة',
    'endorsement_not_found'                => 'لم يتم العثور على التزكية',
    'donation_not_found'                   => 'لم يتم العثور على التبرع',
    'resource_not_found'                   => 'لم يتم العثور على المورد',
    'file_not_found'                       => 'لم يتم العثور على الملف',
    'no_file_for_resource'                 => 'لا يوجد ملف مرتبط بهذا المورد',
    'share_not_found'                      => 'لم يتم العثور على المشاركة',
    'saved_search_not_found'               => 'لم يتم العثور على البحث المحفوظ',
    'opportunity_not_found'                => 'لم يتم العثور على الفرصة',
    'organization_not_found'               => 'لم يتم العثور على المنظمة',
    'expense_not_found'                    => 'لم يتم العثور على المصروف',
    'expense_not_found_or_invalid'         => 'لم يتم العثور على المصروف أو حالته غير صالحة',
    'certificate_not_found'                => 'لم يتم العثور على الشهادة',
    'credential_not_found'                 => 'لم يتم العثور على بيانات الاعتماد',
    'sub_account_request_not_found'        => 'لم يتم العثور على طلب الحساب الفرعي',
    'idea_not_found'                       => 'لم يتم العثور على الفكرة',
    'parent_category_not_found'            => 'لم يتم العثور على الفئة الأم',

    // Content operations — forbidden
    'cannot_edit_comment'                  => 'لا يمكن تعديل هذا التعليق',
    'cannot_delete_comment'                => 'لا يمكن حذف هذا التعليق',
    'cannot_endorse_member'                => 'لا يمكن تزكية هذا العضو',
    'cannot_endorse_yourself'              => 'لا يمكنك تزكية نفسك',
    'cannot_share_own_post'                => 'لا يمكنك مشاركة منشورك الخاص',
    'cannot_become_buddy'                  => 'لا يمكنك أن تصبح رفيقًا لهذا الهدف',
    'cannot_update_completed_exchange'     => 'لا يمكن تحديث تبادل مكتمل أو ملغى',
    'cannot_delete_category_with_children' => 'لا يمكن حذف فئة تحتوي على فئات فرعية',
    'private_group_members_only'           => 'يجب أن تكون عضوًا لعرض أعضاء مجموعة خاصة',
    'not_review_author'                    => 'لست كاتب هذه المراجعة',
    'no_permission_delete_resource'        => 'ليس لديك إذن لحذف هذا المورد',
    'no_permission_org_transfer'           => 'ليس لديك إذن للتحويل من هذه المنظمة',
    'no_permission_verify_checkin'         => 'ليس لديك إذن للتحقق من تسجيلات الحضور لهذه المناوبة',
    'no_permission_checkout'               => 'ليس لديك إذن لتسجيل خروج المتطوعين لهذه المناوبة',
    'no_permission_view_checkins'          => 'ليس لديك إذن لعرض تسجيلات الحضور لهذه المناوبة',
    'own_posts_media_only'                 => 'يمكنك إضافة وسائط إلى منشوراتك فقط',
    'own_media_only'                       => 'يمكنك إدارة وسائطك فقط',
    'organizer_only_update'                => 'المنظّم فقط يمكنه التحديث',
    'organizer_only_cancel'                => 'المنظّم فقط يمكنه الإلغاء',
    'organizer_only_complete'              => 'المنظّم فقط يمكنه الإكمال',

    // Feed / social
    'invalid_post_id'                      => 'معرّف المنشور غير صالح',
    'invalid_target_type'                  => 'نوع الهدف غير صالح',
    'invalid_user'                         => 'مستخدم غير صالح',
    'database_error'                       => 'خطأ في قاعدة البيانات',
    'already_reported'                     => 'تم الإبلاغ بالفعل',
    'already_shared_post'                  => 'لقد شاركت هذا المنشور بالفعل',
    'already_applied'                      => 'لقد تقدّمت بالفعل لهذه الفرصة',
    'daily_reward_already_claimed'         => 'تم استلام المكافأة اليومية بالفعل اليوم',
    'feedback_already_submitted'           => 'تم إرسال الملاحظات بالفعل',
    'reaction_toggle_failed'               => 'تعذّر تبديل التفاعل',
    'failed_get_reactors'                  => 'تعذّر جلب المتفاعلين',
    'invalid_reaction_type'                => 'نوع التفاعل غير صالح',
    'invalid_presence_status'              => 'حالة غير صالحة. يجب أن تكون إحدى: online, away, dnd, offline',

    // File uploads
    'file_required'                        => 'الملف مطلوب',
    'file_exceeds_limit'                   => 'الملف يتجاوز حد 10MB',
    'file_type_not_allowed'                => 'نوع الملف غير مسموح به',
    'file_type_blocked'                    => 'نوع الملف هذا غير مسموح به (HTML/SVG/PHP)',
    'upload_temp_file_not_found'           => 'فشل الرفع: لم يتم العثور على الملف المؤقت. يرجى المحاولة مرة أخرى.',
    'no_image_uploaded'                    => 'لم يتم رفع ملف صورة أو حدث خطأ في الرفع',
    'failed_upload_image'                  => 'تعذّر رفع الصورة',
    'no_valid_file_provided'               => 'لم يتم تقديم ملف صالح',
    'no_media_files_provided'              => 'لم يتم تقديم ملفات وسائط',
    'media_upload_failed'                  => 'لم يتم رفع أي ملفات بنجاح. الحد الأقصى 10 صور لكل منشور.',
    'no_audio_data_provided'               => 'لم يتم تقديم بيانات صوتية',
    'audio_upload_failed'                  => 'تعذّر رفع الملف الصوتي',
    'credential_file_required'             => 'ملف بيانات الاعتماد مطلوب',
    'credential_file_types'                => 'يُسمح فقط بملفات PDF و JPEG و PNG و WebP',
    'insurance_file_types'                 => 'تُقبل فقط ملفات PDF و JPG و PNG',
    'insurance_upload_failed'              => 'تعذّر رفع شهادة التأمين',

    // Onboarding
    'profile_photo_required'               => 'الصورة الشخصية مطلوبة لإكمال التهيئة',
    'bio_required'                         => 'النبذة مطلوبة لإكمال التهيئة',
    'safeguarding_step_required'           => 'يجب إكمال خطوة الحماية قبل إنهاء التهيئة',

    // Cookies / consent
    'failed_retrieve_cookie_inventory'     => 'تعذّر جلب قائمة ملفات تعريف الارتباط',
    'failed_update_consent'                => 'تعذّر تحديث تفضيلات الموافقة',
    'failed_withdraw_consent'              => 'تعذّر سحب الموافقة',

    // Contact / misc
    'no_contact_email_configured'          => 'لم يتم إعداد بريد إلكتروني للتواصل لهذا المجتمع.',

    // Payments / wallet
    'payment_processing_failed'            => 'فشلت معالجة الدفع. يرجى المحاولة مرة أخرى.',
    'refund_processing_failed'             => 'فشلت معالجة الاسترداد. يرجى المحاولة مرة أخرى.',
    'insufficient_balance'                 => 'الرصيد غير كافٍ للتحويل',
    'transfer_failed'                      => 'فشل التحويل',
    'purchase_failed'                      => 'فشل الشراء',

    // Search
    'search_query_min_length'              => 'يجب أن تتكون عبارة البحث من حرفين على الأقل',
    'search_query_too_long'                => 'عبارة البحث طويلة جدًا (الحد الأقصى 500 حرف).',
    'invalid_search_type'                  => 'نوع غير صالح. يجب أن يكون أحد: :types',

    // Federation
    'federation_not_available'             => 'شبكة المجتمعات غير مفعّلة لمجتمعك.',
    'federation_opt_in_failed'             => 'تعذّر تفعيل شبكة المجتمعات. يرجى المحاولة مرة أخرى.',
    'federation_opt_out_failed'            => 'تعذّر تعطيل شبكة المجتمعات. يرجى المحاولة مرة أخرى.',

    // GDPR
    'invalid_gdpr_request_type'            => 'نوع الطلب غير صالح. الأنواع الصالحة: data_export, data_portability, data_rectification, data_access',
    'gdpr_request_failed'                  => 'تعذّر إرسال طلب GDPR. يرجى المحاولة مرة أخرى.',
    'account_deletion_failed'              => 'تعذّر إرسال طلب حذف الحساب. يرجى المحاولة مرة أخرى.',

    // Goals
    'goal_is_private'                      => 'هذا الهدف خاص',

    // Explore / sidebar
    'failed_dismiss_item'                  => 'تعذّر تجاهل العنصر',
    'failed_load_community_stats'          => 'تعذّر تحميل إحصائيات المجتمع',
    'failed_load_suggestions'              => 'تعذّر تحميل الاقتراحات',
    'failed_save_match_preferences'        => 'تعذّر حفظ تفضيلات المطابقة',
    'failed_reorder_resources'             => 'تعذّرت إعادة ترتيب الموارد',
    'failed_add_participant'               => 'تعذّرت إضافة المشارك (ربما يكون موجودًا بالفعل)',

    // Webhooks / Stripe
    'webhook_signature_failed'             => 'فشل التحقق من توقيع Webhook.',
    'webhook_internal_error'               => 'خطأ داخلي أثناء معالجة Webhook.',
    'webhook_handler_error'                => 'خطأ في معالجة حدث Webhook.',
    'invalid_webhook_signature'            => 'توقيع Webhook غير صالح',
    'invalid_webhook_secret'               => 'سر Webhook غير صالح',
    'webhook_auth_not_configured'          => 'مصادقة Webhook غير مُعدّة',

    // Tenant
    'community_not_found_or_inactive'      => 'المجتمع المطلوب غير موجود أو غير نشط.',
    'tenant_inactive'                      => 'المجتمع غير نشط',

    // Feature gates
    'ideation_feature_disabled'            => 'وحدة تحديات الأفكار غير مفعّلة لهذا المجتمع',
    'job_vacancies_feature_disabled'       => 'وحدة الوظائف الشاغرة غير مفعّلة لهذا المجتمع',
    'volunteering_feature_disabled'        => 'وحدة التطوع غير مفعّلة لهذا المجتمع',

    // Volunteer check-in
    'no_checkin_available'                 => 'لا يتوفر تسجيل حضور لهذه المناوبة',
    'invalid_checkin_code'                 => 'رمز تسجيل الحضور غير صالح',
    'checkin_not_found_or_completed'       => 'لم يتم العثور على تسجيل الحضور أو اكتمل بالفعل',
    'action_must_be_approve_or_decline'    => 'يجب أن يكون الإجراء موافقة أو رفضًا',
    'type_must_be_org_or_user'             => 'يجب أن يكون النوع منظمة أو مستخدمًا',

    // OpenAPI
    'openapi_spec_not_found'               => 'لم يتم العثور على مواصفات OpenAPI',
    'openapi_parse_failed'                 => 'تعذّر تحليل مواصفات OpenAPI',
    'api_docs_disabled_production'         => 'توثيق API معطّل في بيئة الإنتاج',

    // Push / realtime
    'device_registration_failed'           => 'تعذّر تسجيل الجهاز',

    // Newsletter
    'unsubscribe_token_required'           => 'رمز إلغاء الاشتراك مطلوب.',
    'invalid_unsubscribe_link'             => 'رابط إلغاء الاشتراك هذا غير صالح أو تم استخدامه بالفعل.',
    'unable_to_process_request'            => 'تعذّرت معالجة طلبك. يُرجى المحاولة مرة أخرى.',

    // URL / Link preview
    'url_required'                         => 'الرابط مطلوب',
    'invalid_url'                          => 'رابط غير صالح',
    'url_http_https_only'                  => 'يتم دعم روابط http و https فقط',
    'link_preview_failed'                  => 'تعذّر جلب معاينة لهذا الرابط',

    // Group exchanges
    'total_hours_gt_zero'                  => 'يجب أن يكون إجمالي الساعات أكبر من 0',

    // Server errors (hardcoded-string audit — 2026-04-14)
    'unexpected_error'                     => 'حدث خطأ غير متوقع.',
    'access_denied'                        => 'تم رفض الوصول',

    // Comment errors (hardcoded-string audit — 2026-04-14)
    'comment_cannot_be_empty'              => 'لا يمكن أن يكون التعليق فارغًا',
    'parent_comment_not_found'             => 'التعليق الأصلي غير موجود',
    'comment_unauthorized'                 => 'غير مصرّح',

    // Community fund errors (hardcoded-string audit — 2026-04-14)
    'amount_must_be_greater_than_0'        => 'يجب أن يكون المبلغ أكبر من 0',
    'community_fund_not_found'             => 'صندوق المجتمع غير موجود',
    'insufficient_community_fund_balance'  => 'رصيد صندوق المجتمع غير كافٍ',
    'deposit_failed'                       => 'فشل الإيداع',
    'withdrawal_failed'                    => 'فشل السحب',
    'donation_failed'                      => 'فشل التبرع',

    // Maintenance mode (hardcoded-string audit — 2026-04-14)
    'maintenance_mode'                     => 'المنصة قيد الصيانة حاليًا. يُرجى العودة قريبًا.',

    // Auth rate limit with seconds (hardcoded-string audit — 2026-04-14)
    'too_many_login_attempts_seconds'      => 'محاولات تسجيل دخول كثيرة جدًا. حاول مرة أخرى بعد :seconds ثانية.',

    // Federation API errors (hardcoded-string audit — 2026-04-13)
    'federation' => [
        'partner_not_found'          => 'الشريك غير موجود',
        'feature_disabled'           => 'ميزة شبكة المجتمعات معطّلة لهذا المجتمع',
        'webhook_rate_limited'       => 'طلبات كثيرة جدًا',
        'webhook_empty_body'         => 'نص الطلب فارغ',
        'webhook_auth_failed'        => 'مفتاح API أو توقيع webhook غير صالح',
        'webhook_invalid_nonce'      => 'يجب أن يكون Nonce بين 8 و128 حرفًا',
        'webhook_invalid_json'       => 'JSON غير صالح',
        'webhook_missing_event'      => 'نوع الحدث مفقود',
        'webhook_partner_inactive'   => 'الشريك غير نشط',
    ],

    // Legal acceptance (hardcoded-string audit — 2026-04-14)
    'legal' => [
        'no_documents_require_acceptance' => 'لا توجد مستندات تتطلب الموافقة',
        'all_documents_accepted'          => 'تمت الموافقة على جميع المستندات',
    ],

    // Onboarding (hardcoded-string audit — 2026-04-14)
    'onboarding' => [
        'complete' => 'اكتمل الإعداد!',
    ],

    // Users (hardcoded-string audit — 2026-04-14)
    'users' => [
        'theme_updated'          => 'تم تحديث تفضيلات المظهر',
        'language_updated'       => 'تم تحديث تفضيل اللغة',
        'gdpr_request_submitted' => 'تم إرسال طلبك وستتم معالجته خلال 30 يومًا.',
    ],

    // Generic validation & error messages (hardcoded-string audit — 2026-04-20)
    'amount_invalid'           => 'مبلغ غير صالح',
    'amount_out_of_range'      => 'المبلغ خارج النطاق المسموح',
    'failed_to_read_file'      => 'تعذّرت قراءة الملف المرفوع',
    'feature_disabled'         => 'هذه الميزة غير مفعّلة لمجتمعك',
    'invalid_file_upload'      => 'رفع ملف غير صالح',
    'invalid_input'            => 'إدخال غير صالح',
    'invalid_json'             => 'JSON غير صالح',
    'invalid_menu_item_type'   => 'نوع عنصر القائمة غير صالح',
    'partnership_reactivated'  => 'تمت إعادة تفعيل الشراكة',
    'purge_failed'             => 'فشلت عملية الحذف النهائي',
    'value_out_of_range'       => 'يجب أن تكون القيمة بين :min و :max',

    // ============================================
    // SERVICE-LAYER i18n CONVERSION (2026-04-14)
    // EventService, GroupService, IdeationChallengeService
    // ============================================

    // EventService — authorization
    'event_edit_forbidden'              => 'ليس لديك صلاحية تعديل هذه الفعالية',
    'event_delete_forbidden'            => 'يمكن لمنظّم الفعالية فقط حذف هذه الفعالية',
    'event_modify_forbidden'            => 'ليس لديك صلاحية تعديل هذه الفعالية',
    'event_cancel_forbidden'            => 'ليس لديك صلاحية إلغاء هذه الفعالية',
    'event_attendance_forbidden'        => 'يمكن للمنظّم أو المشرف فقط تسجيل الحضور',

    // EventService — validation
    'event_title_max_255'               => 'يجب ألا يتجاوز العنوان 255 حرفًا',
    'event_invalid_start_time'          => 'تنسيق start_time غير صالح',
    'event_end_after_start'             => 'يجب أن يكون وقت الانتهاء بعد وقت البدء',
    'event_invalid_rsvp_status'         => 'حالة الرد على الدعوة غير صالحة',
    'event_already_cancelled'           => 'هذه الفعالية ملغاة بالفعل',
    'event_recurrence_frequency_required' => 'يلزم تحديد معدل تكرار صالح',

    // EventService — server errors
    'event_rsvp_update_failed'          => 'فشل تحديث الرد على الدعوة',
    'event_rsvp_remove_failed'          => 'فشلت إزالة الرد على الدعوة',
    'event_image_update_failed'         => 'فشل تحديث الصورة',
    'event_cancel_failed'               => 'فشل إلغاء الفعالية',
    'event_mark_attendance_failed'      => 'فشل تسجيل الحضور',
    'event_series_create_failed'        => 'فشل إنشاء السلسلة',
    'event_series_link_failed'          => 'فشل ربط الفعالية بالسلسلة',
    'event_recurring_create_failed'     => 'فشل إنشاء الفعالية المتكررة',

    // GroupService — authorization
    'group_edit_forbidden'              => 'ليس لديك صلاحية تعديل هذه المجموعة',
    'group_delete_forbidden'            => 'يمكن لمالك المجموعة فقط حذف هذه المجموعة',
    'group_manage_members_forbidden'    => 'ليس لديك صلاحية إدارة الأعضاء',
    'group_remove_members_forbidden'    => 'ليس لديك صلاحية إزالة الأعضاء',
    'group_cannot_change_owner_role'    => 'لا يمكن تغيير دور المالك',
    'group_cannot_remove_owner'         => 'لا يمكن إزالة مالك المجموعة',
    'group_view_join_requests_forbidden' => 'ليس لديك صلاحية عرض طلبات الانضمام',
    'group_handle_join_requests_forbidden' => 'ليس لديك صلاحية معالجة طلبات الانضمام',
    'group_member_required_view_discussions' => 'يجب أن تكون عضوًا لعرض النقاشات',
    'group_member_required_create_discussions' => 'يجب أن تكون عضوًا لإنشاء نقاشات',
    'group_member_required_post'        => 'يجب أن تكون عضوًا للنشر',
    'group_modify_forbidden'            => 'ليس لديك صلاحية تعديل هذه المجموعة',

    // GroupService — validation
    'group_name_required'               => 'اسم المجموعة مطلوب',
    'group_name_max_255'                => 'يجب ألا يتجاوز الاسم 255 حرفًا',
    'group_visibility_invalid'          => 'يجب أن تكون الرؤية عامة أو خاصة',
    'group_user_not_member'             => 'المستخدم ليس عضوًا في هذه المجموعة',
    'group_use_leave_endpoint'          => 'استخدم خيار المغادرة لإزالة نفسك',
    'group_action_accept_or_reject'     => 'يجب أن يكون الإجراء قبول أو رفض',
    'group_content_required'            => 'المحتوى مطلوب',
    'group_discussion_not_found'        => 'النقاش غير موجود',
    'group_banned'                      => 'تم حظرك من هذه المجموعة',
    'group_already_member'              => 'أنت عضو بالفعل أو لديك طلب قيد الانتظار',

    // IdeationChallengeService — authorization
    'challenge_admin_only_update'       => 'يمكن للمشرفين فقط تحديث التحديات',
    'challenge_admin_only_delete'       => 'يمكن للمشرفين فقط حذف التحديات',
    'challenge_admin_only_status'       => 'يمكن للمشرفين فقط تغيير حالة التحدي',
    'challenge_admin_only_duplicate'    => 'يمكن للمشرفين فقط نسخ التحديات',
    'idea_admin_only_status'            => 'يمكن للمشرفين فقط تغيير حالة الفكرة',
    'idea_edit_own_only'                => 'يمكنك تعديل أفكارك فقط',
    'idea_delete_own_only'              => 'يمكنك حذف أفكارك فقط',
    'comment_delete_own_only'           => 'يمكنك حذف تعليقاتك فقط',

    // IdeationChallengeService — validation / conflict
    'challenge_invalid_transition'      => 'لا يمكن الانتقال من \':from\' إلى \':to\'',
    'challenge_closed_for_edits'        => 'التحدي لم يعد مفتوحًا للتعديل',
    'challenge_voting_not_allowed'      => 'التصويت غير مسموح حاليًا لهذا التحدي',
    'idea_only_draft_editable'          => 'يمكن تعديل الأفكار المسودة فقط',
    'idea_vote_withdrawn_or_draft'      => 'لا يمكن التصويت على فكرة مسحوبة أو مسودة',
    'idea_cannot_vote_own'              => 'لا يمكنك التصويت على فكرتك',
    'idea_comment_withdrawn_or_draft'   => 'لا يمكن التعليق على فكرة مسحوبة أو مسودة',
    'description_cannot_be_empty'       => 'لا يمكن أن يكون الوصف فارغًا',
    'description_required'              => 'الوصف مطلوب',
    'comment_body_required'             => 'نص التعليق مطلوب',

    // IdeationChallengeService — server errors
    'idea_draft_update_failed'          => 'فشل تحديث المسودة',
    'idea_delete_failed'                => 'فشل حذف الفكرة',
    'idea_vote_toggle_failed'           => 'فشل تبديل التصويت',
    'comment_add_failed'                => 'فشلت إضافة التعليق',
    'comment_delete_failed'             => 'فشل حذف التعليق',
    'challenge_duplicate_failed'        => 'فشل نسخ التحدي',

    // Wallet / balance
    'balance_adjustment_negative'       => 'سيؤدي التعديل إلى رصيد سالب',
    'organizer_insufficient_balance'    => 'رصيد الوقت لدى المنظّم غير كافٍ لمنح الساعات المطلوبة',

    // Internal / tenant errors
    'tenant_mismatch_error'             => 'عدم تطابق المجتمع — تم تخطي العملية',
    'user_missing_tenant_id'            => 'المستخدم ليس لديه tenant_id — تعذّر تحديد المجتمع',
    'invalid_table_parameter'           => 'تم تقديم معامل جدول غير صالح',

    // GroupsController join responses
    'group_joined'                      => 'تم الانضمام إلى المجموعة بنجاح',
    'group_join_requested'              => 'تم إرسال طلب الانضمام',

    // BlockUserService
    'cannot_block_yourself'             => 'لا يمكنك حظر نفسك',

    // ConnectionService
    'cannot_connect_with_yourself'      => 'لا يمكنك التواصل مع نفسك',
    'cannot_send_request_to_user'       => 'لا يمكن إرسال طلب تواصل إلى هذا المستخدم',
    'connection_already_exists'         => 'يوجد تواصل مع هذا المستخدم بالفعل',
    'only_receiver_can_accept'          => 'يمكن للمستلم فقط قبول طلب التواصل',

    // BookmarkService
    'invalid_bookmarkable_type'         => 'نوع عنصر الحفظ غير صالح',

    // ShareService
    'invalid_shareable_type'            => 'نوع عنصر المشاركة غير صالح',

    // PollsController / CommentsController
    'too_many_poll_options'             => 'خيارات الاستطلاع كثيرة جدًا (الحد الأقصى 20).',
    'comment_too_long'                  => 'التعليق طويل جدًا (الحد الأقصى 10,000 حرف).',

    // ListingService — sdg_goals validation
    'sdg_goals_must_be_array'           => 'يجب أن يكون sdg_goals مصفوفة.',
    'sdg_goals_max'                     => 'يمكنك اختيار 17 هدفًا من أهداف التنمية المستدامة كحد أقصى.',
    'sdg_goals_invalid'                 => 'قيمة هدف تنمية مستدامة غير صالحة. يجب أن تكون الأهداف أعدادًا صحيحة بين 1 و17.',

    'invalid_reaction'                            => 'رمز تفاعل غير صالح.',

    'story_not_found'                            => 'القصة غير موجودة.',

    'story_expired'                            => 'انتهت صلاحية القصة.',

    // Billing delegates
    'invalid_delegate_scope'                     => 'نطاق تفويض غير صالح. المسموح: view_billing، edit_own_price، manage_children.',

    // Billing grace period
    'grace_period_days_invalid'                  => 'يجب أن تكون الأيام بين 1 و365.',

    // Caring Community workflow policy
    'caring_self_log_disabled'                   => 'التسجيل الذاتي للأعضاء معطّل في هذا المجتمع. يجب على المنسّق تسجيل هذه الساعات أو اعتمادها.',
    'municipal_report_template_name_required'    => 'اسم قالب التقرير مطلوب.',
    'municipal_report_template_exists'           => 'يوجد قالب تقرير بهذا الاسم بالفعل.',
    'municipal_report_template_not_found'        => 'قالب التقرير غير موجود.',
    'municipal_report_template_created'          => 'تم حفظ قالب التقرير.',
    'municipal_report_template_updated'          => 'تم تحديث قالب التقرير.',
    'municipal_report_template_deleted'          => 'تم حذف قالب التقرير.',
    'caring_review_assignment_failed'            => 'تعذّر تعيين المراجعة.',
    'caring_review_assigned'                     => 'تم تحديث تعيين المراجعة.',
    'caring_review_escalation_failed'            => 'تعذّر تصعيد المراجعة.',
    'caring_review_escalated'                    => 'تم تصعيد المراجعة.',
    'caring_review_decision_failed'              => 'تعذّر تطبيق قرار المراجعة.',
    'caring_review_approved'                     => 'تمت الموافقة على المراجعة.',
    'caring_review_declined'                     => 'تم رفض المراجعة.',
    'caring_review_payment_description'          => 'دفع تلقائي مقابل :hours ساعة من الدعم المعتمد',
    'caring_member_statement_unknown_partner'    => 'شريك غير معيّن',
    'caring_member_statement_csv_date'           => 'التاريخ',
    'caring_member_statement_csv_type'           => 'النوع',
    'caring_member_statement_csv_partner'        => 'الشريك',
    'caring_member_statement_csv_description'    => 'الوصف',
    'caring_member_statement_csv_hours'          => 'الساعات',
    'caring_member_statement_csv_status'         => 'الحالة',
    'caring_member_statement_csv_support_hours'  => 'ساعات الدعم',
    'caring_support_relationship_default_title'  => 'علاقة دعم متكررة',
    'caring_support_relationship_create_failed'  => 'تعذّر إنشاء علاقة الدعم.',
    'caring_support_relationship_not_found'      => 'علاقة الدعم غير موجودة.',
    'caring_support_relationship_inactive'       => 'علاقة الدعم غير نشطة.',
    'caring_support_relationship_log_duplicate'  => 'تم تسجيل ساعات لهذه العلاقة وهذا التاريخ بالفعل.',
    'caring_support_relationship_log_failed'     => 'تعذّر تسجيل ساعات علاقة الدعم.',
    'caring_support_relationship_payment_description' => 'دفع تلقائي مقابل :hours ساعة من الدعم المتكرر',
    'caring_regional_points_disabled'          => 'النقاط الإقليمية غير مفعّلة لهذا المجتمع.',
    'caring_regional_points_positive'          => 'يجب أن تكون النقاط أكبر من صفر.',
    'caring_regional_points_nonzero'           => 'يجب ألا يكون تعديل النقاط صفرًا.',
    'caring_regional_points_too_many'          => 'عدد النقاط يتجاوز الحد الأقصى المسموح.',
    'caring_regional_points_insufficient'      => 'النقاط الإقليمية غير كافية.',
    'caring_regional_points_hours_award'       => 'نقاط إقليمية مكتسبة مقابل :hours ساعة دعم معتمدة.',
    'caring_regional_points_transfers_disabled' => 'تحويل النقاط الإقليمية غير مفعّل لهذا المجتمع.',
    'caring_regional_points_transfer_self'     => 'لا يمكنك تحويل نقاط إقليمية إلى نفسك.',
    'caring_regional_points_member_transfer'   => 'تحويل نقاط إقليمية بين الأعضاء.',
    'caring_regional_points_marketplace_disabled' => 'استبدال النقاط الإقليمية في السوق غير مفعّل لهذا المجتمع.',
    'caring_regional_points_marketplace_unavailable' => 'استبدال النقاط الإقليمية في السوق غير متاح لهذا المجتمع.',
    'caring_regional_points_marketplace_self' => 'لا يمكنك استبدال نقاط إقليمية في إعلانك.',
    'caring_regional_points_order_total_positive' => 'يجب أن يكون إجمالي الطلب أكبر من صفر.',
    'caring_regional_points_redemption_too_many' => 'استبدال النقاط الإقليمية يتجاوز الحد الأقصى المسموح.',
    'caring_regional_points_listing_unavailable' => 'إعلان السوق غير متاح لهذا التاجر.',
    'caring_regional_points_merchant_disabled' => 'هذا التاجر لا يقبل النقاط الإقليمية.',
    'caring_regional_points_merchant_invalid' => 'إعدادات النقاط الإقليمية للتاجر غير صالحة.',
    'caring_regional_points_discount_too_large' => 'خصم النقاط الإقليمية يتجاوز الحد الأقصى المسموح لهذا الطلب.',
    'caring_regional_points_marketplace_redemption' => 'استبدال نقاط إقليمية في السوق.',
    'caring_regional_points_per_chf_invalid' => 'يجب أن تكون النقاط الإقليمية لكل CHF أكبر من صفر.',
    'caring_regional_points_discount_pct_invalid' => 'يجب أن يكون الحد الأقصى لخصم النقاط الإقليمية بين 1 و100 بالمئة.',
    'verein_not_found'                         => 'النادي غير موجود.',
    'verein_import_unavailable'                => 'استيراد أعضاء النادي غير متاح لهذا المجتمع.',
    'verein_import_parse_failed'               => 'تعذّرت قراءة ملف CSV لاستيراد الأعضاء.',
    'verein_import_missing_header'             => 'ملف CSV لاستيراد الأعضاء ينقصه العمود المطلوب :header.',
    'verein_import_too_many_rows'              => 'ملف CSV لاستيراد الأعضاء محدود بـ 500 صف.',
    'verein_import_duplicate_in_file'          => 'يظهر هذا البريد الإلكتروني أكثر من مرة في ملف الاستيراد.',
    'verein_import_already_member'             => 'هذا العضو ينتمي إلى النادي بالفعل.',
    'verein_import_has_errors'                 => 'يُرجى إصلاح أخطاء معاينة الاستيراد قبل استيراد الأعضاء.',
    'verein_admin_role_unavailable'            => 'دور مشرف النادي غير مثبّت.',
    'caring_nudge_notification'                => 'قد يكون :name شريكًا مناسبًا لك في مساعدة الجيران. ألقِ نظرة عندما يتسنى لك ذلك.',
    'caring_project_tables_unavailable'        => 'إعلانات المشاريع غير متاحة لهذا المجتمع.',
    'caring_project_not_found'                 => 'إعلان المشروع غير موجود.',
    'caring_project_update_not_found'          => 'تحديث المشروع غير موجود.',
    'caring_project_title_required'            => 'عنوان المشروع مطلوب.',
    'caring_project_invalid_status'            => 'حالة المشروع غير صالحة.',
    'caring_project_update_notification'       => 'يوجد تحديث جديد في :project: :update',
    'caring_cover_unavailable'                 => 'طلبات الرعاية البديلة غير متاحة لهذا المجتمع.',
    'caring_cover_link_required'               => 'تحتاج إلى رابط مقدّم رعاية نشط قبل طلب رعاية بديلة.',
    'caring_cover_dates_required'              => 'تاريخا بدء الرعاية البديلة وانتهائها مطلوبان.',
    'caring_cover_dates_invalid'               => 'يجب أن يكون تاريخ انتهاء الرعاية البديلة بعد تاريخ البدء.',
    'caring_cover_not_found'                   => 'طلب الرعاية البديلة غير موجود.',
    'caring_cover_candidate_invalid'           => 'هذا البديل غير متاح لطلب الرعاية البديلة المحدد.',
    'caring_caregiver_self_link'               => 'لا يمكن ربط مقدّم الرعاية بنفسه.',
    'caring_caregiver_duplicate_link'          => 'يوجد رابط رعاية نشط لهذا الثنائي بالفعل.',
    'caring_caregiver_link_not_found'          => 'رابط الرعاية غير موجود أو أنك لا تملكه.',
    'caring_caregiver_active_link_required'    => 'ليس لديك رابط رعاية نشط مع هذا الشخص.',
    'caring_caregiver_relationship_invalid'    => 'يجب أن يكون relationship_type أحد: :values.',
    'caring_caregiver_when_needed_default'     => 'في أقرب وقت ممكن',
    'caring_provider_directory_unavailable'    => 'دليل مقدّمي الرعاية غير متاح لهذا المجتمع.',
    'caring_research_unavailable'              => 'الشراكات البحثية غير متاحة لهذا المجتمع.',
    'caring_research_partner_required'         => 'اسم الشريك البحثي والمؤسسة مطلوبان.',
    'caring_research_partner_not_found'        => 'الشريك البحثي غير موجود.',
    'caring_research_partner_inactive'         => 'يجب أن يكون الشريك البحثي نشطًا قبل إنشاء تصدير لمجموعة البيانات.',
    'caring_research_consent_status_invalid'   => 'يجب أن تكون حالة الموافقة البحثية أحد: opted_in، opted_out، revoked.',
    'caring_research_export_not_found'         => 'تصدير مجموعة البيانات البحثية غير موجود.',
    'caring_hour_estates_unavailable'          => 'تخطيط تركة الساعات غير متاح لهذا المجتمع.',
    'caring_hour_estate_policy_invalid'        => 'يجب أن تكون سياسة تركة الساعات أحد: transfer_to_beneficiary، donate_to_solidarity، expire.',
    'caring_hour_estate_beneficiary_required'  => 'يلزم تحديد مستفيد عند تحويل ساعات التركة.',
    'caring_hour_estate_self_beneficiary'      => 'لا يمكنك ترشيح نفسك كمستفيد.',
    'caring_hour_estate_not_found'             => 'سجل تركة الساعات غير موجود.',
    'caring_hour_estate_not_reportable'        => 'لا يمكن الإبلاغ عن تركة الساعات هذه في حالتها الحالية.',
    'caring_hour_estate_not_settleable'        => 'يجب الإبلاغ عن تركة الساعات هذه قبل تسويتها.',
    'caring_kiss_treffen_unavailable'          => 'سجلات اجتماعات KISS Treffen غير متاحة لهذا المجتمع.',
    'caring_kiss_treffen_not_found'            => 'سجل اجتماع KISS Treffen غير موجود.',
    'caring_kiss_treffen_type_invalid'         => 'يجب أن يكون نوع KISS Treffen أحد: monthly_stamm، annual_general_assembly، governance_circle، cooperative_workshop، other.',
    'caring_kiss_treffen_minutes_required'     => 'رابط مستند المحضر مطلوب.',
    'caring_kiss_treffen_members_only_rsvp'    => 'يمكن للأعضاء النشطين المعتمدين فقط الرد على دعوة KISS Treffen هذا.',
    'caring_emergency_alerts_unavailable'      => 'تنبيهات الطوارئ غير متاحة.',
    'caring_emergency_alert_not_found_after_update' => 'تنبيه الطوارئ غير موجود بعد التحديث.',
    'pilot_inquiry_service_unavailable'        => 'استفسارات البرنامج التجريبي غير متاحة.',
    'pilot_inquiry_submit_failed'              => 'فشل إرسال الاستفسار.',
    'pilot_inquiry_not_found'                  => 'استفسار البرنامج التجريبي غير موجود.',
    'pilot_inquiry_field_required'             => 'الحقل :field مطلوب.',
    'pilot_inquiry_invalid_email'              => 'عنوان بريد إلكتروني غير صالح.',
    'pilot_inquiry_missing_required_field'     => 'حقل مطلوب مفقود: :field.',
    'pilot_inquiry_invalid_stage'              => 'مرحلة استفسار غير صالحة: :stage.',
    'municipal_pdf_title'                        => 'حزمة الأثر البلدية / KISS',
    'municipal_pdf_generated'                    => 'تاريخ الإنشاء: :date',
    'municipal_pdf_audience'                     => 'الجمهور: :audience',
    'municipal_pdf_template'                     => 'القالب: :template',
    'municipal_pdf_default_template'             => 'الإعدادات الافتراضية لسياسة سير العمل',
    'municipal_pdf_period'                       => 'فترة التقرير: :period',
    'municipal_pdf_sections'                     => 'الأقسام: :sections',
    'municipal_pdf_executive_summary'            => 'الملخص التنفيذي',
    'municipal_pdf_summary_line'                 => ':hours ساعة موثّقة، :members عضوًا مشاركًا، :organisations منظمة موثوقة، وقيمة إجمالية تقديرية قدرها :value.',
    'municipal_pdf_core_metrics'                 => 'المقاييس الأساسية',
    'municipal_pdf_metric_verified_hours'        => 'الساعات الموثّقة: :value',
    'municipal_pdf_metric_volunteer_hours'       => 'ساعات التطوع المعتمدة: :value',
    'municipal_pdf_metric_timebank_hours'        => 'ساعات بنك الوقت المكتملة: :value',
    'municipal_pdf_metric_pending_hours'         => 'الساعات قيد المراجعة: :value',
    'municipal_pdf_metric_active_members'        => 'الأعضاء النشطون المعتمدون: :value',
    'municipal_pdf_metric_new_members'           => 'الأعضاء الجدد المعتمدون: :value',
    'municipal_pdf_metric_support_requests'      => 'طلبات الدعم النشطة: :value',
    'municipal_pdf_metric_support_offers'        => 'عروض الدعم النشطة: :value',
    'municipal_pdf_metric_direct_value'          => 'تقدير القيمة المباشرة: :value',
    'municipal_pdf_metric_social_value'          => 'تقدير القيمة الاجتماعية: :value',
    'municipal_pdf_readiness'                    => 'مؤشرات الجاهزية للتعاقد',
    'municipal_pdf_readiness_line'               => ':label: :status (:value)',
    'municipal_pdf_status_ready'                 => 'جاهز',
    'municipal_pdf_status_needs_data'            => 'يحتاج إلى مزيد من البيانات الفعلية',
    'municipal_pdf_signal_municipal_value'       => 'أدلة القيمة البلدية',
    'municipal_pdf_signal_participation'         => 'أدلة المشاركة',
    'municipal_pdf_signal_partner_network'       => 'أدلة شبكة الشركاء',
    'municipal_pdf_signal_local_exchange'        => 'أدلة التبادل المحلي',
    'municipal_pdf_categories'                   => 'فئات الدعم',
    'municipal_pdf_category_line'                => ':name: :hours ساعة عبر :count نشاطًا',
    'municipal_pdf_trends'                       => 'الاتجاه الأخير',
    'municipal_pdf_trend_line'                   => ':period: :hours ساعة، :participants مشاركًا، :activities نشاطًا',
    'municipal_verification_unavailable'         => 'التحقق البلدي غير متاح لهذا المجتمع.',
    'municipal_verification_not_found'           => 'سجل التحقق البلدي غير موجود.',
    'municipal_verification_dns_started'         => 'تم بدء التحقق البلدي عبر DNS.',
    'municipal_verification_attested'            => 'تم اعتماد التحقق البلدي.',
    'municipal_verification_revoked'             => 'تم إلغاء التحقق البلدي.',
    'municipal_sroi_formula_verified_hours'      => 'ساعات التطوع المعتمدة بالإضافة إلى ساعات بنك الوقت المكتملة خلال فترة التقرير.',
    'municipal_sroi_formula_direct_value'        => 'الساعات الموثّقة مضروبة في :currency :hour_value لكل ساعة.',
    'municipal_sroi_formula_social_value'        => 'القيمة المباشرة مضروبة في المضاعِف الاجتماعي المُعدّ (:multiplier).',
    'municipal_sroi_formula_social_value_disabled' => 'تقدير القيمة الاجتماعية معطّل لهذا التقرير.',
    'municipal_sroi_formula_total_value'         => 'القيمة المباشرة بالإضافة إلى القيمة الاجتماعية عند تفعيل التقدير.',
    'municipal_sroi_input_approved_hours'        => 'ساعات التطوع المعتمدة',
    'municipal_sroi_input_timebank_hours'        => 'ساعات بنك الوقت المكتملة',
    'municipal_sroi_input_hour_value'            => 'قيمة الساعة المُعدّة',
    'municipal_sroi_input_multiplier'            => 'مضاعِف القيمة الاجتماعية المُعدّ',
    'municipal_sroi_assumption_verified_only'    => 'تُحتسب فقط سجلات التطوع المعتمدة ومعاملات بنك الوقت المكتملة.',
    'municipal_sroi_assumption_no_cash_transfer' => 'التقدير نموذج للتقارير، وليس دليلًا على تحويل نقدي أو توفير في الميزانية.',
    'municipal_sroi_assumption_multiplier_configurable' => 'المضاعِف قابل للضبط لكل مجتمع وينبغي مراجعته وفق المنهجية المحلية.',
    'municipal_sroi_caveat'                      => 'أرقام SROI استرشادية وينبغي عرضها مع المنهجية والمدخلات وفترة التقرير المختارة.',

    // Audience-specific narrative section labels
    'municipal_pdf_audience_section_canton'       => 'سرد على مستوى المقاطعة',
    'municipal_pdf_audience_section_municipality' => 'سرد البلدية',
    'municipal_pdf_audience_section_cooperative'  => 'سرد داخلي للتعاونية',
    'municipal_pdf_audience_section_foundation'   => 'سرد رقابة المؤسسة',

    // Two-column metric labels for the executive summary block
    'municipal_pdf_metric_verified_hours_label'         => 'الساعات الموثّقة',
    'municipal_pdf_metric_volunteer_hours_label'        => 'ساعات التطوع',
    'municipal_pdf_metric_timebank_hours_label'         => 'ساعات بنك الوقت',
    'municipal_pdf_metric_pending_hours_label'          => 'الساعات المعلّقة',
    'municipal_pdf_metric_active_members_label'         => 'الأعضاء النشطون',
    'municipal_pdf_metric_new_members_label'            => 'الأعضاء الجدد',
    'municipal_pdf_metric_participating_members_label'  => 'المشاركون',
    'municipal_pdf_metric_trusted_organisations_label'  => 'المنظمات الشريكة',
    'municipal_pdf_metric_direct_value_label'           => 'القيمة المباشرة',
    'municipal_pdf_metric_total_value_label'            => 'القيمة الإجمالية',

    // Canton variant lines
    'municipal_pdf_canton_municipalities'  => 'إجمالي البلديات المُبلِغة: :count',
    'municipal_pdf_canton_total_hours'     => 'إجمالي الساعات الموثّقة عبر المجتمعات: :value',
    'municipal_pdf_canton_cost_avoidance'  => 'تقدير تكلفة الرعاية المهنية التي تم تجنبها: :value',
    'municipal_pdf_canton_yoy'             => 'التغير السنوي: :value (الفترة السابقة :prior ساعة)',

    // Municipality variant lines
    'municipal_pdf_muni_partners'    => 'المنظمات الشريكة النشطة خلال الفترة: :count',
    'municipal_pdf_muni_recipients'  => 'عدد المستفيدين المختلفين الذين تم الوصول إليهم: :count',
    'municipal_pdf_muni_geographic'  => 'أبرز الفئات (حسب الموقع / النشاط):',

    // Cooperative variant lines
    'municipal_pdf_coop_retention'    => 'الاحتفاظ بالأعضاء مقارنة بالفترة السابقة: :rate (:count عضوًا)',
    'municipal_pdf_coop_reciprocity'  => 'التبادلية بين المساعِد والمستفيد: :rate (:count عضوًا قدّموا وتلقّوا)',
    'municipal_pdf_coop_tandems'      => 'علاقات الشراكة الثنائية النشطة: :count',
    'municipal_pdf_coop_load'         => 'عبء المنسّقين: :avg مراجعة معلّقة لكل منسّق (:pending معلّقة / :coordinators منسّقًا)',
    'municipal_pdf_coop_pool'         => 'مجمّع رصيد الرعاية المستقبلية: :value ساعة',

    // Misc
    'municipal_pdf_value_na'  => 'غير متاح',
    'municipal_pdf_footer'    => 'تم الإنشاء بواسطة Project NEXUS في :date - الأقسام: :sections',
    'field_too_long' => 'النص أطول من المسموح.',
    'invalid_file_type' => 'نوع الملف غير مدعوم.',
    'invalid_date' => 'يرجى إدخال تاريخ صحيح.',
    'data_export_rate_limit' => 'يمكنك طلب 5 نسخ من بياناتك يوميًا. حاول مرة أخرى غدًا.',
    'data_export_build_failed' => 'تعذّر تجهيز بياناتك. يرجى المحاولة مرة أخرى.',
    'generic_error' => 'حدث خطأ ما. يرجى المحاولة مرة أخرى.',
];
