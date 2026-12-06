/**
 * Bot Traffic Shield - Admin Notice Dismissal Handler
 * Handles 72-hour status notice cooldown and 7-day Pro upgrade cooldown.
 * Version: 2.2
 */
(function ($) {
    'use strict';

    function persistDismissal(noticeType) {
        if (typeof btsld_notice === 'undefined') {
            return;
        }

        $.post(btsld_notice.ajax_url, {
            action: btsld_notice.action,
            nonce: btsld_notice.nonce,
            notice_type: noticeType || 'status'
        });
    }

    $(function () {
        // Persist notice-specific cooldown when clicking either the WP standard (x) button or the Remind link.
        $(document).on('click', '.btsld-admin-notice .notice-dismiss, .btsld-admin-notice .btsld-notice-close', function (e) {
            var $trigger = $(this);
            var $notice = $trigger.closest('.btsld-admin-notice');
            var noticeType = $notice.data('btsld-notice') || 'status';

            if ($trigger.hasClass('btsld-notice-close')) {
                e.preventDefault();
                $notice.fadeTo(150, 0, function () {
                    $notice.slideUp(150, function () {
                        $notice.remove();
                    });
                });
            }

            persistDismissal(noticeType);
        });
    });
})(jQuery);
