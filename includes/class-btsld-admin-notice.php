<?php
/**
 * Modern Standard Admin Notices for Bot Traffic Shield.
 *
 * Displays:
 * 1. A context-aware protection notice upon plugin activation (onboarding,
 *    live protection report, or configuration warning) with a 72-hour close cooldown.
 * 2. A Pro upgrade notice shown 24 hours after activation with a 7-day
 *    reminder cooldown that disappears automatically whenever Bot Traffic Shield Pro is activated.
 *
 * @package BotTrafficShield
 * @version 2.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BTSLD_Admin_Notice {

    /**
     * User meta key storing the timestamp until which the status notice is dismissed.
     */
    const DISMISS_META_KEY = 'btsld_notice_dismissed_until';

    /**
     * Cooldown duration in seconds after closing the status notice (72 hours).
     */
    const DISMISS_DURATION = 259200;

    /**
     * Option key storing the plugin activation timestamp.
     */
    const ACTIVATED_AT_OPTION = 'btsld_activated_at';

    /**
     * Initial delay in seconds before showing the Pro upgrade notice after activation (24 hours).
     */
    const PRO_INITIAL_DELAY = 86400;

    /**
     * User meta key storing the timestamp until which the Pro upgrade notice is dismissed.
     */
    const PRO_DISMISS_META_KEY = 'btsld_pro_notice_dismissed_until';

    /**
     * Cooldown duration in seconds after closing the Pro upgrade notice (7 days).
     */
    const PRO_DISMISS_DURATION = 604800;

    /**
     * AJAX action name for dismissing a notice.
     */
    const AJAX_ACTION = 'btsld_dismiss_notice';

    /**
     * Nonce action name for dismissing a notice.
     */
    const NONCE_ACTION = 'btsld_dismiss_notice_nonce';

    /**
     * Singleton instance.
     *
     * @var BTSLD_Admin_Notice|null
     */
    private static $_instance = null;

    /**
     * Main Instance.
     *
     * @return BTSLD_Admin_Notice
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor.
     */
    private function __construct() {
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'admin_notices', array( $this, 'render_notices' ) );
        add_action( 'wp_ajax_' . self::AJAX_ACTION, array( $this, 'ajax_dismiss_notice' ) );
    }

    /**
     * Record activation time and reset dismissal states across all users.
     */
    public static function reset_dismissal() {
        update_option( self::ACTIVATED_AT_OPTION, time(), false );
        delete_metadata( 'user', 0, self::DISMISS_META_KEY, '', true );
        delete_metadata( 'user', 0, self::PRO_DISMISS_META_KEY, '', true );
    }

    /**
     * Check whether Bot Traffic Shield Pro is currently active.
     *
     * @return bool
     */
    private function is_pro_active() {
        if ( class_exists( 'BTSLD_Premium' ) && method_exists( 'BTSLD_Premium', 'is_pro_active' ) ) {
            return (bool) BTSLD_Premium::is_pro_active();
        }

        return defined( 'BTSLD_PRO_VERSION' ) || class_exists( 'BTSLD_Pro' );
    }

    /**
     * Common eligibility check for displaying admin notices to the current user.
     *
     * @return bool
     */
    private function can_display_notices() {
        if ( ! is_admin() || wp_doing_ajax() || is_network_admin() ) {
            return false;
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            return false;
        }

        return get_current_user_id() > 0;
    }

    /**
     * Determine whether a specific notice should be shown to the current user.
     *
     * @param string $notice_type Notice identifier ('status' or 'pro_upgrade').
     * @return bool
     */
    public function should_display( $notice_type = 'status' ) {
        if ( ! $this->can_display_notices() ) {
            return false;
        }

        if ( 'pro_upgrade' === $notice_type ) {
            // Never show the upgrade notice when Pro is activated.
            if ( $this->is_pro_active() ) {
                return false;
            }

            // Wait 24 hours after activation before showing the Upgrade to Pro notice.
            $activated_at = (int) get_option( self::ACTIVATED_AT_OPTION, 0 );
            if ( $activated_at <= 0 ) {
                update_option( self::ACTIVATED_AT_OPTION, time(), false );
                return false;
            }

            if ( time() < ( $activated_at + self::PRO_INITIAL_DELAY ) ) {
                return false;
            }

            $meta_key = self::PRO_DISMISS_META_KEY;
        } else {
            $meta_key = self::DISMISS_META_KEY;
        }

        $dismissed_until = (int) get_user_meta( get_current_user_id(), $meta_key, true );
        if ( $dismissed_until > time() ) {
            return false;
        }

        return true;
    }

    /**
     * Check if at least one plugin admin notice should be rendered.
     *
     * @return bool
     */
    public function should_display_any() {
        return $this->should_display( 'status' ) || $this->should_display( 'pro_upgrade' );
    }

    /**
     * Enqueue lightweight notice CSS and JS only when at least one notice is visible.
     */
    public function enqueue_assets() {
        if ( ! $this->should_display_any() ) {
            return;
        }

        wp_enqueue_style(
            'btsld-notice-css',
            BTSLD_PLUGIN_URL . 'assets/css/btsld-notice.css',
            array(),
            BTSLD_VERSION
        );

        wp_enqueue_script(
            'btsld-notice-js',
            BTSLD_PLUGIN_URL . 'assets/js/btsld-notice.js',
            array( 'jquery' ),
            BTSLD_VERSION,
            true
        );

        wp_localize_script(
            'btsld-notice-js',
            'btsld_notice',
            array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'action'   => self::AJAX_ACTION,
                'nonce'    => wp_create_nonce( self::NONCE_ACTION ),
            )
        );
    }

    /**
     * Build context-aware payload for the primary protection status notice.
     *
     * @return array
     */
    private function get_status_notice_payload() {
        $settings   = get_option( 'btsld_settings', array() );
        $is_enabled = ! isset( $settings['enabled'] ) || '1' === (string) $settings['enabled'];

        $registered_bots = BTSLD_Core::get_registered_ai_bots();
        $ai_toggles      = isset( $settings['ai_toggles'] ) && is_array( $settings['ai_toggles'] ) ? $settings['ai_toggles'] : array();
        $active_ai_count = 0;

        foreach ( $registered_bots as $bot_key => $bot_info ) {
            if ( ! isset( $ai_toggles[ $bot_key ] ) || '1' === (string) $ai_toggles[ $bot_key ] ) {
                $active_ai_count++;
            }
        }

        $total_blocked = (int) get_option( 'btsld_blocked_count', 0 );
        $bw_saved      = BTSLD_Core::format_bandwidth( BTSLD_Core::get_bandwidth_saved_bytes( $total_blocked ) );
        $queries_saved = BTSLD_Core::format_compact_number( BTSLD_Core::get_queries_saved( $total_blocked ) );

        $dashboard_url = admin_url( 'admin.php?page=' . BTSLD_Admin::MENU_SLUG );
        $settings_url  = admin_url( 'admin.php?page=' . BTSLD_Admin::SETTINGS_SLUG );
        $policies_url  = class_exists( 'BTSLD_Premium' ) && method_exists( 'BTSLD_Premium', 'get_page_url' )
            ? BTSLD_Premium::get_page_url( 'ai-policies' )
            : $dashboard_url;

        // State 1: Master switch is turned off — actionable configuration warning.
        if ( ! $is_enabled ) {
            return array(
                'notice_key'    => 'status',
                'variant'       => 'warning',
                'wp_type'       => 'notice-warning',
                'icon'          => 'dashicons-warning',
                'badge'         => __( 'Shield Paused', 'bot-traffic-shield' ),
                'title'         => __( 'Bot Traffic Shield protection is currently paused', 'bot-traffic-shield' ),
                'description'   => __( 'AI crawlers and malicious scrapers are not being blocked while the Master Switch is turned off. Re-enable protection to guard your content and server bandwidth.', 'bot-traffic-shield' ),
                'stats'         => array(),
                'close_label'   => __( 'Remind in 72h', 'bot-traffic-shield' ),
                'close_title'   => __( 'Close for 72 hours', 'bot-traffic-shield' ),
                'primary_cta'   => array(
                    'label'    => __( 'Enable Protection', 'bot-traffic-shield' ),
                    'url'      => $settings_url,
                    'external' => false,
                ),
                'secondary_cta' => array(
                    'label'    => __( 'Open Dashboard', 'bot-traffic-shield' ),
                    'url'      => $dashboard_url,
                    'external' => false,
                ),
            );
        }

        // State 2: Active & freshly activated with 0 blocks recorded yet — onboarding notice.
        if ( $total_blocked <= 0 ) {
            return array(
                'notice_key'    => 'status',
                'variant'       => 'onboarding',
                'wp_type'       => 'notice-info',
                'icon'          => 'dashicons-shield-alt',
                'badge'         => __( 'Shield Active', 'bot-traffic-shield' ),
                'title'         => __( 'Bot Traffic Shield is now protecting your site', 'bot-traffic-shield' ),
                'description'   => sprintf(
                    /* translators: %d: number of active AI crawler blocking rules */
                    __( '%d AI crawler rules are active (GPTBot, ClaudeBot, Google-Extended, PerplexityBot & more) while Google, Bing, and Yahoo remain SEO-safe. Live analytics will populate as bots are intercepted.', 'bot-traffic-shield' ),
                    $active_ai_count
                ),
                'stats'         => array(
                    sprintf(
                        /* translators: %d: number of active AI rules */
                        __( '%d AI Rules Active', 'bot-traffic-shield' ),
                        $active_ai_count
                    ),
                    __( 'SEO-Safe Whitelist On', 'bot-traffic-shield' ),
                ),
                'close_label'   => __( 'Remind in 72h', 'bot-traffic-shield' ),
                'close_title'   => __( 'Close for 72 hours', 'bot-traffic-shield' ),
                'primary_cta'   => array(
                    'label'    => __( 'Open Dashboard', 'bot-traffic-shield' ),
                    'url'      => $dashboard_url,
                    'external' => false,
                ),
                'secondary_cta' => array(
                    'label'    => __( 'Customize AI Rules', 'bot-traffic-shield' ),
                    'url'      => $policies_url,
                    'external' => false,
                ),
            );
        }

        // State 3: Active with recorded blocks — live protection value report.
        return array(
            'notice_key'    => 'status',
            'variant'       => 'report',
            'wp_type'       => 'notice-success',
            'icon'          => 'dashicons-shield',
            'badge'         => __( 'Protection Summary', 'bot-traffic-shield' ),
            'title'         => sprintf(
                /* translators: %s: formatted count of blocked bot requests */
                __( 'Bot Traffic Shield has blocked %s crawler requests', 'bot-traffic-shield' ),
                number_format_i18n( $total_blocked )
            ),
            'description'   => __( 'Your site is actively shielded against AI scrapers while keeping core search engines accessible.', 'bot-traffic-shield' ),
            'stats'         => array(
                sprintf(
                    /* translators: %s: formatted bandwidth saved (e.g. 12.5 MB) */
                    __( '%s Bandwidth Saved', 'bot-traffic-shield' ),
                    $bw_saved
                ),
                sprintf(
                    /* translators: %s: compact number of database queries spared */
                    __( '%s DB Queries Spared', 'bot-traffic-shield' ),
                    $queries_saved
                ),
                sprintf(
                    /* translators: %d: number of active AI rules */
                    __( '%d AI Rules Active', 'bot-traffic-shield' ),
                    $active_ai_count
                ),
            ),
            'close_label'   => __( 'Remind in 72h', 'bot-traffic-shield' ),
            'close_title'   => __( 'Close for 72 hours', 'bot-traffic-shield' ),
            'primary_cta'   => array(
                'label'    => __( 'View Live Analytics', 'bot-traffic-shield' ),
                'url'      => $dashboard_url,
                'external' => false,
            ),
            'secondary_cta' => array(
                'label'    => __( 'Manage AI Rules', 'bot-traffic-shield' ),
                'url'      => $policies_url,
                'external' => false,
            ),
        );
    }

    /**
     * Build payload for the 7-day Pro Upgrade reminder notice.
     *
     * @return array
     */
    private function get_pro_notice_payload() {
        $upgrade_url  = class_exists( 'BTSLD_Premium' ) ? BTSLD_Premium::get_upgrade_page_url() : 'https://wpsatkhira.com/bot-traffic-shield.html#pricing';
        $features_url = class_exists( 'BTSLD_Premium' )
            ? admin_url( 'admin.php?page=' . BTSLD_Premium::UPGRADE_SLUG )
            : admin_url( 'admin.php?page=' . BTSLD_Admin::MENU_SLUG );

        return array(
            'notice_key'    => 'pro_upgrade',
            'variant'       => 'pro',
            'wp_type'       => 'notice-info',
            'icon'          => 'dashicons-star-filled',
            'badge'         => __( 'Pro Upgrade', 'bot-traffic-shield' ),
            'title'         => __( 'Upgrade to Bot Traffic Shield Pro for Full Crawler Control', 'bot-traffic-shield' ),
            'description'   => __( 'Unlock 15+ additional AI crawler policies (DeepSeek, Grok/xAI, Mistral AI, OAI-SearchBot), Rate Limiting, IP & Country Rules, Fake Bot Verification, and Real-Time Alerts.', 'bot-traffic-shield' ),
            'stats'         => array(
                __( '15+ Extra AI Policies', 'bot-traffic-shield' ),
                __( 'Rate Limiting & IP Rules', 'bot-traffic-shield' ),
                __( 'Fake Bot Detection', 'bot-traffic-shield' ),
                __( 'Slack & Email Alerts', 'bot-traffic-shield' ),
            ),
            'close_label'   => __( 'Remind in 7 days', 'bot-traffic-shield' ),
            'close_title'   => __( 'Close for 7 days', 'bot-traffic-shield' ),
            'primary_cta'   => array(
                'label'    => __( 'Upgrade to Pro', 'bot-traffic-shield' ),
                'url'      => $upgrade_url,
                'external' => ! class_exists( 'BTSLD_Premium' ),
            ),
            'secondary_cta' => array(
                'label'    => __( 'View Pro Features', 'bot-traffic-shield' ),
                'url'      => $features_url,
                'external' => false,
            ),
        );
    }

    /**
     * Render all eligible standard WordPress admin notices.
     */
    public function render_notices() {
        if ( $this->should_display( 'status' ) ) {
            $this->render_notice_box( $this->get_status_notice_payload() );
        }

        if ( $this->should_display( 'pro_upgrade' ) ) {
            $this->render_notice_box( $this->get_pro_notice_payload() );
        }
    }

    /**
     * Render a single standard WordPress admin notice box with modern styling.
     *
     * @param array $payload Notice configuration payload.
     */
    private function render_notice_box( $payload ) {
        $classes = sprintf(
            'notice %s is-dismissible btsld-admin-notice btsld-notice--%s',
            sanitize_html_class( $payload['wp_type'] ),
            sanitize_html_class( $payload['variant'] )
        );
        ?>
        <div class="<?php echo esc_attr( $classes ); ?>"
             data-btsld-notice="<?php echo esc_attr( $payload['notice_key'] ); ?>"
             role="region"
             aria-label="<?php echo esc_attr__( 'Bot Traffic Shield Notification', 'bot-traffic-shield' ); ?>">
            <div class="btsld-notice-inner">
                <div class="btsld-notice-icon" aria-hidden="true">
                    <span class="dashicons <?php echo esc_attr( $payload['icon'] ); ?>"></span>
                </div>

                <div class="btsld-notice-body">
                    <div class="btsld-notice-heading">
                        <span class="btsld-notice-brand"><?php esc_html_e( 'Bot Traffic Shield', 'bot-traffic-shield' ); ?></span>
                        <span class="btsld-notice-badge"><?php echo esc_html( $payload['badge'] ); ?></span>
                    </div>

                    <p class="btsld-notice-title"><?php echo esc_html( $payload['title'] ); ?></p>
                    <p class="btsld-notice-desc"><?php echo esc_html( $payload['description'] ); ?></p>

                    <?php if ( ! empty( $payload['stats'] ) ) : ?>
                        <div class="btsld-notice-pills">
                            <?php foreach ( $payload['stats'] as $stat_label ) : ?>
                                <span class="btsld-notice-pill"><?php echo esc_html( $stat_label ); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="btsld-notice-actions">
                    <?php if ( ! empty( $payload['primary_cta']['url'] ) ) :
                        $primary_external = ! empty( $payload['primary_cta']['external'] );
                        ?>
                        <a href="<?php echo esc_url( $payload['primary_cta']['url'] ); ?>"
                           class="btsld-notice-btn btsld-notice-btn--primary"
                           <?php echo $primary_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            <?php echo esc_html( $payload['primary_cta']['label'] ); ?>
                            <?php if ( $primary_external ) : ?>
                                <span class="dashicons dashicons-external" aria-hidden="true"></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>

                    <?php if ( ! empty( $payload['secondary_cta']['url'] ) ) :
                        $secondary_external = ! empty( $payload['secondary_cta']['external'] );
                        ?>
                        <a href="<?php echo esc_url( $payload['secondary_cta']['url'] ); ?>"
                           class="btsld-notice-btn btsld-notice-btn--secondary"
                           <?php echo $secondary_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                            <?php echo esc_html( $payload['secondary_cta']['label'] ); ?>
                            <?php if ( $secondary_external ) : ?>
                                <span class="dashicons dashicons-external" aria-hidden="true"></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>

                    <button type="button"
                            class="btsld-notice-close-link btsld-notice-close"
                            title="<?php echo esc_attr( $payload['close_title'] ); ?>">
                        <?php echo esc_html( $payload['close_label'] ); ?>
                    </button>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * AJAX handler to dismiss a notice for its configured cooldown duration.
     */
    public function ajax_dismiss_notice() {
        check_ajax_referer( self::NONCE_ACTION, 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error(
                array( 'message' => __( 'Permission denied.', 'bot-traffic-shield' ) ),
                403
            );
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified above via check_ajax_referer.
        $notice_type = isset( $_POST['notice_type'] ) ? sanitize_key( wp_unslash( $_POST['notice_type'] ) ) : 'status';

        if ( 'pro_upgrade' === $notice_type ) {
            $meta_key = self::PRO_DISMISS_META_KEY;
            $duration = self::PRO_DISMISS_DURATION;
        } else {
            $notice_type = 'status';
            $meta_key    = self::DISMISS_META_KEY;
            $duration    = self::DISMISS_DURATION;
        }

        $dismissed_until = time() + $duration;
        update_user_meta( get_current_user_id(), $meta_key, $dismissed_until );

        wp_send_json_success(
            array(
                'notice_type'     => $notice_type,
                'dismissed_until' => $dismissed_until,
            )
        );
    }
}
