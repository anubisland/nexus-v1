<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

return [
    'errors' => [
        'invalid_fee_amount'     => 'يجب أن يكون مبلغ الرسوم أكبر من صفر.',
        'invalid_billing_cycle'  => 'يجب أن تكون دورة الفوترة واحدة من: annual، biennial، monthly.',
        'fee_not_configured'     => 'لا توجد رسوم عضوية نشطة مُعدّة لهذا النادي.',
        'organization_not_found' => 'النادي غير موجود.',
        'organization_not_club'  => 'هذه المنظمة ليست ناديًا.',
        'organization_required'  => 'organization_id مطلوب.',
        'dues_not_found'         => 'لم يتم العثور على سجل رسوم العضوية.',
        'cannot_waive_paid'      => 'لا يمكن الإعفاء من رسوم تم دفعها بالفعل.',
        'cannot_remind_status'   => 'لا يمكن إرسال التذكيرات إلا للرسوم المعلّقة أو المتأخرة.',
        'cannot_pay_status'      => 'هذه الرسوم ليست في حالة قابلة للدفع.',
        'payment_intent_failed'  => 'تعذر بدء عملية الدفع. يرجى المحاولة لاحقًا.',
        'waive_reason_required'  => 'سبب الإعفاء مطلوب.',
    ],
];
