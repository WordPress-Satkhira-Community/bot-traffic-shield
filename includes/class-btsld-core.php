<?php
/**
 * Core protection and data engine for Bot Traffic Shield.
 *
 * @package BotTrafficShield
 * @version 2.2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BTSLD_Core {

    /**
     * Singleton instance.
     *
     * @var BTSLD_Core|null
     */
    private static $_instance = null;

    /**
     * Main Instance.
     *
     * @return BTSLD_Core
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
        add_action( 'init', array( $this, 'block_ai_crawlers' ), 1 );
        add_filter( 'robots_txt', array( $this, 'add_rules_to_robots_txt' ), 99, 2 );
    }

    /**
     * Registered AI bot catalog with metadata for granular toggle control.
     * When Pro is active, returns both Free and Pro bots. When Free alone, returns Free bots.
     *
     * @return array
     */
    public static function get_registered_ai_bots() {
        $bots = self::get_free_ai_bots();

        $is_pro = false;
        if ( class_exists( 'BTSLD_Premium' ) && method_exists( 'BTSLD_Premium', 'is_pro_active' ) ) {
            $is_pro = BTSLD_Premium::is_pro_active();
        } elseif ( defined( 'BTSLD_PRO_VERSION' ) ) {
            $is_pro = true;
        }

        if ( $is_pro ) {
            $pro_bots = self::get_pro_ai_bots();
            $bots     = array_merge( $bots, $pro_bots );
        }

        return apply_filters( 'btsld_registered_ai_bots', $bots );
    }

    /**
     * Free AI bot catalog (15 core bots available in free version).
     *
     * @return array
     */
    public static function get_free_ai_bots() {
        return array(
            'gptbot' => array(
                'label'       => 'GPTBot (OpenAI)',
                'provider'    => 'OpenAI',
                'description' => 'Crawler used to train OpenAI ChatGPT models and AI products.',
                'agents'      => array( 'GPTBot' ),
                'default'     => 1,
            ),
            'chatgpt_user' => array(
                'label'       => 'ChatGPT-User (OpenAI)',
                'provider'    => 'OpenAI',
                'description' => 'Used by ChatGPT web browsing when users ask questions in real-time.',
                'agents'      => array( 'ChatGPT-User' ),
                'default'     => 1,
            ),
            'claudebot' => array(
                'label'       => 'ClaudeBot & Anthropic AI',
                'provider'    => 'Anthropic',
                'description' => 'Crawlers used by Anthropic Claude LLM and data pipelines.',
                'agents'      => array( 'ClaudeBot', 'anthropic-ai', 'Claude-Web' ),
                'default'     => 1,
            ),
            'google_extended' => array(
                'label'       => 'Google-Extended (Gemini & Vertex AI)',
                'provider'    => 'Google',
                'description' => 'Allows Google to scrape content for training Gemini and AI models.',
                'agents'      => array( 'Google-Extended' ),
                'default'     => 1,
            ),
            'perplexity' => array(
                'label'       => 'PerplexityBot',
                'provider'    => 'Perplexity AI',
                'description' => 'Real-time scraper for Perplexity conversational search engine.',
                'agents'      => array( 'PerplexityBot' ),
                'default'     => 1,
            ),
            'bytespider' => array(
                'label'       => 'Bytespider (ByteDance / TikTok)',
                'provider'    => 'ByteDance',
                'description' => 'Aggressive crawler used for ByteDance AI and search models.',
                'agents'      => array( 'Bytespider' ),
                'default'     => 1,
            ),
            'meta_ai' => array(
                'label'       => 'Meta AI (FacebookBot & Meta-ExternalAgent)',
                'provider'    => 'Meta',
                'description' => 'Used by Meta to train Llama models and index AI features.',
                'agents'      => array( 'FacebookBot', 'Meta-ExternalAgent' ),
                'default'     => 1,
            ),
            'applebot_extended' => array(
                'label'       => 'Applebot-Extended (Apple Intelligence)',
                'provider'    => 'Apple',
                'description' => 'Used by Apple to train foundation models for Apple Intelligence.',
                'agents'      => array( 'Applebot-Extended' ),
                'default'     => 1,
            ),
            'ccbot' => array(
                'label'       => 'CCBot (Common Crawl)',
                'provider'    => 'Common Crawl',
                'description' => 'Open-source web crawl dataset heavily used to train almost all LLMs.',
                'agents'      => array( 'CCBot' ),
                'default'     => 1,
            ),
            'cohere' => array(
                'label'       => 'Cohere AI',
                'provider'    => 'Cohere',
                'description' => 'Web crawler used for Cohere enterprise language models.',
                'agents'      => array( 'cohere-ai' ),
                'default'     => 1,
            ),
            'amazonbot' => array(
                'label'       => 'Amazonbot',
                'provider'    => 'Amazon',
                'description' => 'Scraper used for Alexa services and Amazon LLM training.',
                'agents'      => array( 'Amazonbot' ),
                'default'     => 1,
            ),
            'diffbot' => array(
                'label'       => 'Diffbot',
                'provider'    => 'Diffbot',
                'description' => 'Automated data scraper used for machine learning knowledge graphs.',
                'agents'      => array( 'Diffbot' ),
                'default'     => 1,
            ),
            'omgilibot' => array(
                'label'       => 'Omgilibot (Webhose.io)',
                'provider'    => 'Webhose',
                'description' => 'Commercial web scraper providing raw website data for AI feeds.',
                'agents'      => array( 'Omgilibot' ),
                'default'     => 1,
            ),
            'youbot' => array(
                'label'       => 'YouBot (You.com)',
                'provider'    => 'You.com',
                'description' => 'Crawler for You.com generative search engine.',
                'agents'      => array( 'YouBot' ),
                'default'     => 1,
            ),
            'timpibot' => array(
                'label'       => 'Timpibot',
                'provider'    => 'Timpi',
                'description' => 'Decentralized AI web scraper and indexer.',
                'agents'      => array( 'Timpibot' ),
                'default'     => 1,
            ),
        );
    }

    /**
     * Pro AI bot catalog (Premium policies unlocked with Pro).
     *
     * @return array
     */
    public static function get_pro_ai_bots() {
        $pro_bots = array(
            'deepseek' => array(
                'label'       => 'DeepSeek (DeepSeek-R1 & V3)',
                'provider'    => 'DeepSeek',
                'description' => 'High-throughput web crawler collecting training corpora and reasoning context.',
                'agents'      => array( 'DeepSeek-Bot', 'DeepSeekBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'grok' => array(
                'label'       => 'Grok & xAI Crawler',
                'provider'    => 'xAI',
                'description' => 'Crawler deployed by xAI to train Grok models and ingest live web intelligence.',
                'agents'      => array( 'xAI-Bot', 'GrokBot', 'xai-crawler' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'mistral' => array(
                'label'       => 'Mistral AI Crawler',
                'provider'    => 'Mistral AI',
                'description' => 'Web crawler used by Mistral AI for training frontier LLMs and Le Chat services.',
                'agents'      => array( 'MistralBot', 'mistral-ai' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'oai_searchbot' => array(
                'label'       => 'OAI-SearchBot (ChatGPT Search)',
                'provider'    => 'OpenAI',
                'description' => 'Autonomous indexer powering OpenAI Search, real-time browsing, and citations.',
                'agents'      => array( 'OAI-SearchBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'phind' => array(
                'label'       => 'Phind Search & Code AI',
                'provider'    => 'Phind',
                'description' => 'Developer search engine crawler indexing code repositories and technical docs.',
                'agents'      => array( 'PhindBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'iask_ai' => array(
                'label'       => 'iAsk.ai Conversational Search',
                'provider'    => 'iAsk',
                'description' => 'Crawler for iAsk conversational answer engine querying and summarizing live sites.',
                'agents'      => array( 'iAskBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'kagi_ai' => array(
                'label'       => 'Kagi AI Assistant & Summarizer',
                'provider'    => 'Kagi',
                'description' => 'Indexes sites for Kagi search enrichment and AI quick answer synthesis.',
                'agents'      => array( 'KagiBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'duckassist' => array(
                'label'       => 'DuckAssist AI',
                'provider'    => 'DuckDuckGo',
                'description' => 'Crawls and parses articles to generate generative AI answers in DuckDuckGo search.',
                'agents'      => array( 'DuckAssistBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'dataforseo' => array(
                'label'       => 'DataForSEO AI Data Harvester',
                'provider'    => 'DataForSEO',
                'description' => 'Commercial-scale crawler harvesting data for third-party AI pipelines and training.',
                'agents'      => array( 'DataForSeoBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'tencent_ai' => array(
                'label'       => 'Tencent Hunyuan AI',
                'provider'    => 'Tencent',
                'description' => 'Crawler indexing web content for Tencent Hunyuan foundation LLMs and multimodal AI.',
                'agents'      => array( 'Tencent-Hunyuan', 'TencentBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'baidu_ai' => array(
                'label'       => 'Baidu ERNIE AI Bot',
                'provider'    => 'Baidu',
                'description' => 'Scrapes global web resources to train Baidu ERNIE foundation models.',
                'agents'      => array( 'Baiduspider-AI', 'Baidu-AI' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'alibaba_ai' => array(
                'label'       => 'Alibaba Tongyi (Qwen)',
                'provider'    => 'Alibaba',
                'description' => 'Automated crawler collecting training datasets for Alibaba Cloud Qwen models.',
                'agents'      => array( 'Alibaba-Bot', 'TongyiBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'imagesift' => array(
                'label'       => 'Imagesift Visual AI Scraper',
                'provider'    => 'Imagesift',
                'description' => 'Specialized scraper targeting media, imagery, and diagrams for vision AI models.',
                'agents'      => array( 'ImagesiftBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'webzio' => array(
                'label'       => 'Webzio AI Data Miner',
                'provider'    => 'Webzio',
                'description' => 'Automated extraction crawler scraping full-page contents for syndicated AI feeds.',
                'agents'      => array( 'Webzio-Extended', 'Webzio' ),
                'default'     => 1,
                'pro'         => true,
            ),
            'turnitin_ai' => array(
                'label'       => 'Turnitin AI Scraper',
                'provider'    => 'Turnitin',
                'description' => 'Crawls academic and online articles to feed AI content classification systems.',
                'agents'      => array( 'TurnitinBot' ),
                'default'     => 1,
                'pro'         => true,
            ),
        );

        return apply_filters( 'btsld_pro_ai_bots', $pro_bots );
    }

    /**
     * All known AI bots catalog (Free + Pro combined).
     *
     * @return array
     */
    public static function get_all_known_ai_bots() {
        return array_merge( self::get_free_ai_bots(), self::get_pro_ai_bots() );
    }

    /**
     * Core search engines — always protected, no admin toggle.
     * Prevents accidental SEO damage from disabling Google/Bing.
     *
     * @return array Associative array of token => label.
     */
    public static function get_core_search_engines() {
        $core = array(
            // Google
            'Googlebot'             => 'Google Search',
            'Googlebot-Image'       => 'Google Images',
            'Googlebot-Video'       => 'Google Video',
            'Googlebot-News'        => 'Google News',
            'Storebot-Google'       => 'Google Store',
            'Google-InspectionTool' => 'Google Search Console',
            'GoogleOther'           => 'Google Other Services',

            // Microsoft / Bing
            'bingbot'               => 'Bing Search',
            'msnbot'                => 'MSN Search',
            'BingPreview'           => 'Bing Preview',
            'adidxbot'              => 'Bing Ads',

            // Yahoo
            'Slurp'                 => 'Yahoo Search',
        );

        /**
         * Filter the core (always-protected) search engine list.
         *
         * @param array $core Associative array of user-agent token => label.
         */
        return apply_filters( 'btsld_core_search_engines', $core );
    }

    /**
     * Regional / other search engines & social indexers — individually toggleable.
     * Same structure as get_registered_ai_bots() for consistent UI/logic.
     *
     * Toggle ON  = allowed (whitelisted)
     * Toggle OFF = blocked (added to block tokens + Disallow in robots.txt)
     *
     * @return array
     */
    public static function get_regional_search_engines() {
        return array(
            'duckduckgo' => array(
                'label'       => 'DuckDuckGo',
                'provider'    => 'DuckDuckGo',
                'description' => 'Privacy-focused search engine crawler and favicon bot.',
                'agents'      => array( 'DuckDuckBot', 'DuckDuckGo-Favicons-Bot' ),
                'default'     => 1,
            ),
            'baidu' => array(
                'label'       => 'Baidu (Baiduspider)',
                'provider'    => 'Baidu',
                'description' => 'Primary search engine in China. Disable only if you do not need Chinese traffic.',
                'agents'      => array( 'Baiduspider', 'Baiduspider-image' ),
                'default'     => 1,
            ),
            'yandex' => array(
                'label'       => 'Yandex',
                'provider'    => 'Yandex',
                'description' => 'Major search engine in Russia and CIS regions.',
                'agents'      => array( 'YandexBot', 'YandexImages', 'YandexMobileBot' ),
                'default'     => 1,
            ),
            'sogou' => array(
                'label'       => 'Sogou',
                'provider'    => 'Sogou',
                'description' => 'Chinese search engine crawler.',
                'agents'      => array( 'Sogou' ),
                'default'     => 1,
            ),
            'exabot' => array(
                'label'       => 'Exalead (Exabot)',
                'provider'    => 'Exalead',
                'description' => 'Exalead search engine crawler.',
                'agents'      => array( 'Exabot' ),
                'default'     => 1,
            ),
            'internet_archive' => array(
                'label'       => 'Internet Archive (ia_archiver)',
                'provider'    => 'Internet Archive',
                'description' => 'Wayback Machine and archive.org crawler.',
                'agents'      => array( 'ia_archiver' ),
                'default'     => 1,
            ),
            'applebot' => array(
                'label'       => 'Applebot (Siri & Spotlight)',
                'provider'    => 'Apple',
                'description' => 'Standard Apple search indexing (not Applebot-Extended AI training).',
                'agents'      => array( 'Applebot' ),
                'default'     => 1,
            ),
            'twitter' => array(
                'label'       => 'Twitter / X Card Crawler',
                'provider'    => 'X (Twitter)',
                'description' => 'Fetches link previews for posts on X/Twitter.',
                'agents'      => array( 'Twitterbot' ),
                'default'     => 1,
            ),
            'linkedin' => array(
                'label'       => 'LinkedIn Preview',
                'provider'    => 'LinkedIn',
                'description' => 'Fetches link previews for LinkedIn posts.',
                'agents'      => array( 'LinkedInBot' ),
                'default'     => 1,
            ),
            'pinterest' => array(
                'label'       => 'Pinterest Crawler',
                'provider'    => 'Pinterest',
                'description' => 'Indexes content for Pinterest pins and previews.',
                'agents'      => array( 'Pinterestbot' ),
                'default'     => 1,
            ),
            'facebook_preview' => array(
                'label'       => 'Facebook Link Preview',
                'provider'    => 'Meta',
                'description' => 'Fetches Open Graph previews when links are shared on Facebook (not Meta AI training bots).',
                'agents'      => array( 'facebookexternalhit' ),
                'default'     => 1,
            ),
            'whatsapp' => array(
                'label'       => 'WhatsApp Link Preview',
                'provider'    => 'Meta',
                'description' => 'Fetches link previews in WhatsApp chats.',
                'agents'      => array( 'WhatsApp' ),
                'default'     => 1,
            ),
            'slack' => array(
                'label'       => 'Slack Link Preview',
                'provider'    => 'Slack',
                'description' => 'Fetches link unfurls in Slack messages.',
                'agents'      => array( 'Slackbot' ),
                'default'     => 1,
            ),
            'discord' => array(
                'label'       => 'Discord Link Preview',
                'provider'    => 'Discord',
                'description' => 'Fetches link embeds in Discord messages.',
                'agents'      => array( 'Discordbot' ),
                'default'     => 1,
            ),
            'telegram' => array(
                'label'       => 'Telegram Link Preview',
                'provider'    => 'Telegram',
                'description' => 'Fetches link previews in Telegram messages.',
                'agents'      => array( 'TelegramBot' ),
                'default'     => 1,
            ),
            'ahrefs' => array(
                'label'       => 'Ahrefs SEO Crawler',
                'provider'    => 'Ahrefs',
                'description' => 'SEO tool crawler used for backlink and site audits.',
                'agents'      => array( 'AhrefsBot' ),
                'default'     => 1,
            ),
            'semrush' => array(
                'label'       => 'Semrush SEO Crawler',
                'provider'    => 'Semrush',
                'description' => 'SEO tool crawler used for site audits and rankings.',
                'agents'      => array( 'SemrushBot' ),
                'default'     => 1,
            ),
            'majestic' => array(
                'label'       => 'Majestic SEO Crawler',
                'provider'    => 'Majestic',
                'description' => 'SEO tool crawler (MJ12bot).',
                'agents'      => array( 'MJ12bot' ),
                'default'     => 1,
            ),
            'moz' => array(
                'label'       => 'Moz SEO Crawler',
                'provider'    => 'Moz',
                'description' => 'Moz DotBot and Rogerbot crawlers.',
                'agents'      => array( 'DotBot', 'rogerbot' ),
                'default'     => 1,
            ),
            'screaming_frog' => array(
                'label'       => 'Screaming Frog SEO Spider',
                'provider'    => 'Screaming Frog',
                'description' => 'Popular desktop SEO crawler used by site owners.',
                'agents'      => array( 'Screaming Frog' ),
                'default'     => 1,
            ),
            'monitoring' => array(
                'label'       => 'Uptime & Performance Monitors',
                'provider'    => 'Monitoring',
                'description' => 'GTmetrix, Pingdom, and UptimeRobot monitoring bots.',
                'agents'      => array( 'GTmetrix', 'Pingdom', 'UptimeRobot' ),
                'default'     => 1,
            ),
        );
    }

    /**
     * Effective search engine whitelist (core + enabled regional).
     *
     * Developers can still modify the final list via 'btsld_search_engine_whitelist'.
     *
     * @return array Associative array of token => label.
     */
    public static function get_search_engine_whitelist() {
        $whitelist = self::get_core_search_engines();

        $settings       = get_option( 'btsld_settings', array() );
        $se_toggles     = isset( $settings['search_engine_toggles'] ) && is_array( $settings['search_engine_toggles'] )
            ? $settings['search_engine_toggles']
            : array();
        $regional       = self::get_regional_search_engines();

        foreach ( $regional as $key => $info ) {
            $is_allowed = isset( $se_toggles[ $key ] )
                ? ( '1' === (string) $se_toggles[ $key ] )
                : ( ! empty( $info['default'] ) );

            if ( $is_allowed && ! empty( $info['agents'] ) ) {
                foreach ( $info['agents'] as $agent ) {
                    $whitelist[ $agent ] = $info['label'];
                }
            }
        }

        /**
         * Filter the effective search engine whitelist.
         *
         * @param array $whitelist Associative array of user-agent token => label.
         */
        return apply_filters( 'btsld_search_engine_whitelist', $whitelist );
    }

    /**
     * User-agent tokens for regional search engines that the admin has disabled
     * (i.e. should be actively blocked).
     *
     * @return array List of user-agent string tokens.
     */
    public function get_disabled_search_engine_tokens() {
        $settings   = get_option( 'btsld_settings', array() );
        $se_toggles = isset( $settings['search_engine_toggles'] ) && is_array( $settings['search_engine_toggles'] )
            ? $settings['search_engine_toggles']
            : array();
        $regional   = self::get_regional_search_engines();
        $tokens     = array();

        foreach ( $regional as $key => $info ) {
            $is_allowed = isset( $se_toggles[ $key ] )
                ? ( '1' === (string) $se_toggles[ $key ] )
                : ( ! empty( $info['default'] ) );

            if ( ! $is_allowed && ! empty( $info['agents'] ) ) {
                foreach ( $info['agents'] as $agent ) {
                    $tokens[] = $agent;
                }
            }
        }

        return array_unique( array_values( array_filter( $tokens ) ) );
    }

    /**
     * Check if the current request is from a whitelisted search engine.
     *
     * @param string $user_agent The incoming User-Agent string.
     * @return string|false The matched whitelist label if whitelisted, false otherwise.
     */
    private function is_whitelisted_search_engine( $user_agent ) {
        if ( empty( $user_agent ) ) {
            return false;
        }

        $whitelist = self::get_search_engine_whitelist();

        foreach ( $whitelist as $token => $label ) {
            if ( stripos( $user_agent, $token ) !== false ) {
                return $label;
            }
        }

        return false;
    }

    /**
     * Activation hook to set default options and run migrations.
     */
    public static function on_activate() {
        $settings = get_option( 'btsld_settings', array() );

        $defaults = array(
            'enabled'               => '1',
            'custom_user_agents'    => '',
            'log_blocked_bots'      => '1',
            'activity_log_enabled'  => '1',
            'log_max_entries'       => 150,
            'admin_bar_enabled'     => '1',
            'ai_toggles'            => array(),
            'search_engine_toggles' => array(),
        );

        foreach ( self::get_registered_ai_bots() as $bot_key => $bot_info ) {
            $defaults['ai_toggles'][ $bot_key ] = '1';
        }

        foreach ( self::get_regional_search_engines() as $se_key => $se_info ) {
            $defaults['search_engine_toggles'][ $se_key ] = ! empty( $se_info['default'] ) ? '1' : '0';
        }

        if ( ! empty( $settings ) && is_array( $settings ) ) {
            if ( ! isset( $settings['ai_toggles'] ) ) {
                $settings['ai_toggles'] = $defaults['ai_toggles'];
            } else {
                $settings['ai_toggles'] = wp_parse_args( $settings['ai_toggles'], $defaults['ai_toggles'] );
            }
            if ( ! isset( $settings['search_engine_toggles'] ) ) {
                $settings['search_engine_toggles'] = $defaults['search_engine_toggles'];
            } else {
                $settings['search_engine_toggles'] = wp_parse_args( $settings['search_engine_toggles'], $defaults['search_engine_toggles'] );
            }
            $final_settings = wp_parse_args( $settings, $defaults );
        } else {
            $final_settings = $defaults;
        }

        update_option( 'btsld_settings', $final_settings );

        if ( false === get_option( 'btsld_blocked_log' ) ) {
            update_option( 'btsld_blocked_log', array() );
        }
        if ( false === get_option( 'btsld_blocked_count' ) ) {
            update_option( 'btsld_blocked_count', 0 );
        }
        if ( false === get_option( 'btsld_stats_daily' ) ) {
            update_option( 'btsld_stats_daily', array() );
        }

        // Ensure the admin notification bar is shown immediately upon plugin activation.
        if ( class_exists( 'BTSLD_Admin_Notice' ) ) {
            BTSLD_Admin_Notice::reset_dismissal();
        }
    }

    /**
     * Get list of User Agents currently active for blocking based on user settings.
     *
     * @return array List of user agent string tokens.
     */
    public function get_active_bot_tokens() {
        $settings       = get_option( 'btsld_settings', array() );
        $all_bots       = self::get_registered_ai_bots();
        $active_toggles = isset( $settings['ai_toggles'] ) && is_array( $settings['ai_toggles'] )
            ? $settings['ai_toggles']
            : array();

        $active_tokens = array();

        foreach ( $all_bots as $bot_key => $bot_data ) {
            $is_enabled = isset( $active_toggles[ $bot_key ] ) ? ( '1' === (string) $active_toggles[ $bot_key ] ) : true;
            if ( $is_enabled && ! empty( $bot_data['agents'] ) ) {
                foreach ( $bot_data['agents'] as $agent ) {
                    $active_tokens[] = $agent;
                }
            }
        }

        $custom_bots_raw = isset( $settings['custom_user_agents'] ) ? $settings['custom_user_agents'] : '';
        if ( ! empty( $custom_bots_raw ) ) {
            $custom_bots = array_filter( array_map( 'trim', explode( "\n", $custom_bots_raw ) ) );
            $active_tokens = array_merge( $active_tokens, $custom_bots );
        }

        // Regional search engines the admin has disabled are actively blocked.
        $disabled_se = $this->get_disabled_search_engine_tokens();
        if ( ! empty( $disabled_se ) ) {
            $active_tokens = array_merge( $active_tokens, $disabled_se );
        }

        return array_unique( array_values( array_filter( $active_tokens ) ) );
    }

    /**
     * Whether this is a GET or HEAD request for exactly /robots.txt.
     *
     * Blocked crawlers must still be able to read robots.txt: it holds the
     * Disallow rules this plugin adds for them, and under RFC 9309 a 4xx
     * response for robots.txt lets a crawler assume there are no restrictions.
     *
     * @return bool
     */
    public static function is_robots_txt_request() {
        $method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_key( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : '';
        if ( 'GET' !== $method && 'HEAD' !== $method ) {
            return false;
        }

        // Only the path is compared, so no further sanitizing is needed.
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        $uri  = isset( $_SERVER['REQUEST_URI'] ) && is_string( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
        $path = substr( $uri, 0, strcspn( $uri, '?#' ) );

        return '/robots.txt' === $path;
    }

    /**
     * Intercept request and block matching bots.
     *
     * SEO SAFETY: Whitelisted search engines are checked FIRST and always
     * allowed through, even if a custom pattern would otherwise match them.
     * robots.txt is always served, so blocked crawlers can read their rules.
     */
    public function block_ai_crawlers() {
        $settings = get_option( 'btsld_settings', array() );

        // Master switch check.
        if ( ! isset( $settings['enabled'] ) || '1' !== (string) $settings['enabled'] ) {
            return;
        }

        if ( self::is_robots_txt_request() ) {
            do_action( 'btsld_request_outcome', 'allowed', 'robots_txt' );
            return;
        }

        if ( apply_filters( 'btsld_pro_ip_allowed', false, $this->get_client_ip() ) ) {
            do_action( 'btsld_request_outcome', 'allowed', 'ip_rule' );
            return;
        }

        // User agent check.
        $user_agent = isset( $_SERVER['HTTP_USER_AGENT'] )
            ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) )
            : '';

        if ( empty( $user_agent ) ) {
            return;
        }

        // Whitelisted search engines pass before blocking rules.
        $whitelisted_as = $this->is_whitelisted_search_engine( $user_agent );

        if ( false !== $whitelisted_as ) {
            do_action( 'btsld_request_outcome', 'allowed', 'search_engine_whitelist' );
            return;
        }

        $bots_to_block = $this->get_active_bot_tokens();

        foreach ( $bots_to_block as $bot_identifier ) {
            if ( stripos( $user_agent, $bot_identifier ) !== false ) {
                $analytics_enabled    = ! isset( $settings['log_blocked_bots'] ) || '1' === (string) $settings['log_blocked_bots'];
                $activity_log_enabled = ! isset( $settings['activity_log_enabled'] ) || '1' === (string) $settings['activity_log_enabled'];
                if ( $analytics_enabled || $activity_log_enabled ) {
                    $this->log_blocked_request( $bot_identifier, $user_agent );
                }

                do_action( 'btsld_request_outcome', 'blocked', 'ai_rule' );
                status_header( 403 );
                nocache_headers();

                wp_die(
                    '<h1>403 Forbidden</h1>' .
                    '<p>' . esc_html__( 'Access denied by Bot Traffic Shield. AI crawlers and unauthorized automated scrapers are prohibited from indexing this website.', 'bot-traffic-shield' ) . '</p>',
                    esc_html__( 'Access Denied', 'bot-traffic-shield' ),
                    array( 'response' => 403 )
                );
            }
        }

        do_action( 'btsld_request_outcome', 'allowed', 'ai_rule' );
    }

    /**
     * Get validated client IP address.
     *
     * @return string
     */
    private function get_client_ip() {
        $ip = filter_input( INPUT_SERVER, 'REMOTE_ADDR', FILTER_VALIDATE_IP );
        if ( $ip ) {
            return $ip;
        }

        $xff_sanitized = filter_input( INPUT_SERVER, 'HTTP_X_FORWARDED_FOR', FILTER_SANITIZE_FULL_SPECIAL_CHARS );
        if ( $xff_sanitized ) {
            $parts = array_map( 'trim', explode( ',', $xff_sanitized ) );
            foreach ( $parts as $candidate ) {
                if ( filter_var( $candidate, FILTER_VALIDATE_IP ) ) {
                    return $candidate;
                }
            }
        }

        return '0.0.0.0';
    }

    /**
     * Log the blocked request and update aggregate time-series data for chart rendering.
     *
     * @param string $bot_identifier Matched bot rule.
     * @param string $full_user_agent Full User-Agent string.
     */
    private function log_blocked_request( $bot_identifier, $full_user_agent ) {
        $timestamp = time();
        $today     = gmdate( 'Y-m-d', $timestamp );
        $settings  = get_option( 'btsld_settings', array() );
        $bot_clean = sanitize_text_field( $bot_identifier );

        // Update counters and chart statistics only when analytics are enabled.
        if ( ! isset( $settings['log_blocked_bots'] ) || '1' === (string) $settings['log_blocked_bots'] ) {
            $count = (int) get_option( 'btsld_blocked_count', 0 );
            update_option( 'btsld_blocked_count', $count + 1 );

            $daily_stats = get_option( 'btsld_stats_daily', array() );
            if ( ! is_array( $daily_stats ) ) {
                $daily_stats = array();
            }

            if ( ! isset( $daily_stats[ $today ] ) ) {
                $daily_stats[ $today ] = array(
                    'total'  => 0,
                    'by_bot' => array(),
                );
            }

            $daily_stats[ $today ]['total']++;

            if ( ! isset( $daily_stats[ $today ]['by_bot'][ $bot_clean ] ) ) {
                $daily_stats[ $today ]['by_bot'][ $bot_clean ] = 0;
            }
            $daily_stats[ $today ]['by_bot'][ $bot_clean ]++;

            if ( count( $daily_stats ) > 60 ) {
                ksort( $daily_stats );
                $daily_stats = array_slice( $daily_stats, -60, null, true );
            }

            update_option( 'btsld_stats_daily', $daily_stats, false );
        }

        // 3. Update detailed recent event log.
        if ( isset( $settings['activity_log_enabled'] ) && '0' === (string) $settings['activity_log_enabled'] ) {
            return;
        }

        $log = get_option( 'btsld_blocked_log', array() );
        if ( ! is_array( $log ) ) {
            $log = array();
        }

        $log_entry = array(
            'time'       => $timestamp,
            'bot'        => $bot_clean,
            'user_agent' => sanitize_text_field( $full_user_agent ),
            'ip'         => $this->get_client_ip(),
        );

        array_unshift( $log, $log_entry );

        $max_entries = isset( $settings['log_max_entries'] ) ? absint( $settings['log_max_entries'] ) : 150;
        $max_entries = min( 10000, max( 1, $max_entries ) );

        if ( count( $log ) > $max_entries ) {
            $log = array_slice( $log, 0, $max_entries );
        }

        update_option( 'btsld_blocked_log', $log, false );
    }

    /**
     * Estimated average bandwidth saved per blocked crawler request in bytes.
     * Based on median web page payload (HTML, JS, CSS, images) according to HTTP Archive (~2 MB).
     */
    const ESTIMATED_BYTES_PER_REQUEST = 2097152;

    /**
     * Estimated average database queries spared per blocked request.
     * WordPress typically performs 25-50 queries to render a standard front-end page.
     */
    const ESTIMATED_QUERIES_PER_REQUEST = 35;

    /**
     * Format a byte integer into a human-readable string (KB, MB, GB, TB).
     *
     * @param int|float $bytes Number of bytes.
     * @param int       $precision Decimal places.
     * @return string Formatted byte string.
     */
    public static function format_bandwidth( $bytes, $precision = 2 ) {
        $bytes = max( 0, (float) $bytes );
        if ( $bytes <= 0 ) {
            return '0 MB';
        }

        $units = array( 'B', 'KB', 'MB', 'GB', 'TB', 'PB' );
        $pow   = floor( log( $bytes ) / log( 1024 ) );
        $pow   = min( (int) $pow, count( $units ) - 1 );
        $val   = $bytes / pow( 1024, $pow );

        return round( $val, $precision ) . ' ' . $units[ $pow ];
    }

    /**
     * Calculate total bandwidth saved in bytes.
     *
     * @param int|null $request_count Number of requests (default null for total blocked count).
     * @return int Total bytes saved.
     */
    public static function get_bandwidth_saved_bytes( $request_count = null ) {
        if ( is_null( $request_count ) ) {
            $request_count = (int) get_option( 'btsld_blocked_count', 0 );
        }
        $bytes_per_request = (int) apply_filters( 'btsld_bandwidth_per_request', self::ESTIMATED_BYTES_PER_REQUEST );
        return max( 0, (int) $request_count * $bytes_per_request );
    }

    /**
     * Calculate estimated database queries spared.
     *
     * @param int|null $request_count Number of requests (default null for total blocked count).
     * @return int Total DB queries spared.
     */
    public static function get_queries_saved( $request_count = null ) {
        if ( is_null( $request_count ) ) {
            $request_count = (int) get_option( 'btsld_blocked_count', 0 );
        }
        $queries_per_request = (int) apply_filters( 'btsld_queries_per_request', self::ESTIMATED_QUERIES_PER_REQUEST );
        return max( 0, (int) $request_count * $queries_per_request );
    }

    /**
     * Format large numbers into clean compact strings (e.g., 1.2K, 3.4M).
     *
     * @param int|float $number
     * @return string
     */
    public static function format_compact_number( $number ) {
        $number = (float) $number;
        if ( $number < 1000 ) {
            return number_format_i18n( (int) $number );
        }
        if ( $number < 1000000 ) {
            return round( $number / 1000, 1 ) . 'K';
        }
        return round( $number / 1000000, 2 ) . 'M';
    }

    /**
     * Get the vendor / provider for a given bot token or identifier.
     *
     * @param string $bot_token
     * @return string Provider name.
     */
    public static function get_bot_provider( $bot_token ) {
        $bot_clean = strtolower( trim( $bot_token ) );

        $ai_bots = self::get_all_known_ai_bots();
        foreach ( $ai_bots as $key => $info ) {
            if ( $key === $bot_clean || stripos( $bot_token, $key ) !== false ) {
                return $info['provider'];
            }
            if ( ! empty( $info['agents'] ) ) {
                foreach ( $info['agents'] as $agent ) {
                    if ( stripos( $bot_token, $agent ) !== false ) {
                        return $info['provider'];
                    }
                }
            }
        }

        $regional = self::get_regional_search_engines();
        foreach ( $regional as $key => $info ) {
            if ( $key === $bot_clean || stripos( $bot_token, $key ) !== false ) {
                return $info['provider'];
            }
            if ( ! empty( $info['agents'] ) ) {
                foreach ( $info['agents'] as $agent ) {
                    if ( stripos( $bot_token, $agent ) !== false ) {
                        return $info['provider'];
                    }
                }
            }
        }

        return __( 'Crawler / Scraper', 'bot-traffic-shield' );
    }

    /**
     * Get chart data formatted for frontend charting libraries.
     *
     * @param int $days Number of days to retrieve (default 7).
     * @return array Formatted chart dataset.
     */
    public static function get_chart_data( $days = 7 ) {
        $daily_stats = get_option( 'btsld_stats_daily', array() );
        if ( ! is_array( $daily_stats ) ) {
            $daily_stats = array();
        }

        $labels           = array();
        $series_data      = array();
        $bandwidth_series = array();
        $bot_totals       = array();

        $bytes_per_req = (int) apply_filters( 'btsld_bandwidth_per_request', self::ESTIMATED_BYTES_PER_REQUEST );

        for ( $i = $days - 1; $i >= 0; $i-- ) {
            $date_key = gmdate( 'Y-m-d', strtotime( "-{$i} days" ) );
            $labels[] = gmdate( 'M j', strtotime( $date_key ) );

            $day_count = 0;
            if ( isset( $daily_stats[ $date_key ] ) ) {
                $day_count = (int) $daily_stats[ $date_key ]['total'];

                if ( ! empty( $daily_stats[ $date_key ]['by_bot'] ) ) {
                    foreach ( $daily_stats[ $date_key ]['by_bot'] as $b_name => $b_count ) {
                        if ( ! isset( $bot_totals[ $b_name ] ) ) {
                            $bot_totals[ $b_name ] = 0;
                        }
                        $bot_totals[ $b_name ] += $b_count;
                    }
                }
            }
            $series_data[]      = $day_count;
            $bandwidth_series[] = round( ( $day_count * $bytes_per_req ) / ( 1024 * 1024 ), 2 );
        }

        arsort( $bot_totals );

        $total_period_requests = array_sum( $series_data );
        $total_period_bytes    = $total_period_requests * $bytes_per_req;
        $daily_avg_requests    = $days > 0 ? round( $total_period_requests / $days, 1 ) : 0;
        $daily_avg_bandwidth   = $days > 0 ? self::format_bandwidth( $total_period_bytes / $days, 1 ) : '0 MB';

        $peak_day_count = ! empty( $series_data ) ? max( $series_data ) : 0;
        $peak_day_label = '';
        if ( $peak_day_count > 0 ) {
            $peak_idx       = array_search( $peak_day_count, $series_data, true );
            $peak_day_label = isset( $labels[ $peak_idx ] ) ? $labels[ $peak_idx ] : '';
        }

        // Calculate bot breakdown with percentages and providers
        $bot_breakdown = array();
        $all_bot_hits  = array_sum( $bot_totals );
        $top_bots      = array_slice( $bot_totals, 0, 8, true );

        foreach ( $top_bots as $b_name => $b_count ) {
            $percent = $all_bot_hits > 0 ? round( ( $b_count / $all_bot_hits ) * 100, 1 ) : 0;
            $bot_breakdown[] = array(
                'name'     => $b_name,
                'count'    => $b_count,
                'percent'  => $percent,
                'provider' => self::get_bot_provider( $b_name ),
            );
        }

        return array(
            'labels'                 => $labels,
            'series'                 => $series_data,
            'bandwidth_series'       => $bandwidth_series,
            'bot_totals'             => $top_bots,
            'bot_breakdown'          => $bot_breakdown,
            'total_period_requests'  => $total_period_requests,
            'total_period_bandwidth' => self::format_bandwidth( $total_period_bytes, 2 ),
            'daily_avg_requests'     => $daily_avg_requests,
            'daily_avg_bandwidth'    => $daily_avg_bandwidth,
            'peak_day_count'         => $peak_day_count,
            'peak_day_label'         => $peak_day_label,
        );
    }

    /**
     * Add robots.txt rules for blocked bots AND explicit Allow rules for
     * whitelisted search engines to guarantee SEO safety.
     *
     * @param string $output Existing robots.txt contents.
     * @param bool   $public Whether site is public.
     * @return string
     */
    public function add_rules_to_robots_txt( $output, $public ) {
        if ( ! $public ) {
            return $output;
        }

        $settings = get_option( 'btsld_settings', array() );
        if ( ! isset( $settings['enabled'] ) || '1' !== (string) $settings['enabled'] ) {
            return $output;
        }

        $rules = "\n# --- Start Bot Traffic Shield v" . BTSLD_VERSION . " Rules ---\n";

        // 1. Explicitly ALLOW all whitelisted search engines first.
        //    This ensures they are never accidentally blocked by broad Disallow rules.
        $whitelist = self::get_search_engine_whitelist();
        if ( ! empty( $whitelist ) ) {
            $rules .= "\n# Whitelisted Search Engines (Always Allowed)\n";
            $added_tokens = array();
            foreach ( $whitelist as $token => $label ) {
                // Avoid duplicate entries for similar tokens (e.g., Googlebot variants)
                $base_token = strtok( $token, '-' );
                if ( in_array( $base_token, $added_tokens, true ) && 'Googlebot' !== $token ) {
                    continue;
                }
                $rules .= "User-agent: " . esc_attr( $token ) . "\n";
                $rules .= "Allow: /\n";
                $added_tokens[] = $base_token;
            }
        }

        // 2. Disallow AI crawlers and scrapers.
        $bots_to_block = $this->get_active_bot_tokens();
        if ( ! empty( $bots_to_block ) ) {
            $rules .= "\n# Blocked AI Crawlers & Scrapers\n";
            foreach ( $bots_to_block as $bot ) {
                $rules .= "User-agent: " . esc_attr( $bot ) . "\n";
                $rules .= "Disallow: /\n";
            }
        }

        $rules .= "\n# --- End Bot Traffic Shield Rules ---\n";

        return $output . $rules;
    }
}