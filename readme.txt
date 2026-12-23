=== Bot Traffic Shield - Block Bad Bots and Stop AI Bots Crawlers ===
Contributors: wpsatkhira, wpdelower, zakir021063008, jsrasheduzzaman, iqbal511138
Donate link: https://wpsatkhira.com/donate/
Tags: Bad Bots, block bots, Stop Bots, AI Spider, AI Crawler
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.4.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

**Stop AI crawlers, protect your content, and take control of server traffic with a lightweight, SEO-safe WordPress plugin.**

== Description ==

https://www.youtube.com/watch?v=UGUizjItQTg

> **Need more control?** Unlock behavioral bot detection, rate limiting, IP management, advanced analytics, and real-time alerts with **[Bot Traffic Shield Pro](https://wpsatkhira.com/bot-traffic-shield.html#pricing)**.


In the age of AI, your valuable website content is a prime target for data crawlers from large tech companies. **Bot Traffic Shield** is your first line of defense against content theft and unauthorized scraping.

This lightweight yet powerful plugin identifies and blocks a wide range of AI bots and data scrapers before they can access and harvest your content, protecting your intellectual property while reducing unnecessary server load.

### 🛡️ Why You Need Bot Traffic Shield

*   **Protect Your Content** - Stop AI companies from training their models on your hard work
*   **Reduce Server Load** - Block unwanted traffic that wastes your bandwidth and resources
*   **SEO-Safe by Default** - Google, Bing, and Yahoo are always protected; regional search engines and social crawlers are allowed by default
*   **Granular Control** - Enable or disable protection against each AI provider and optional regional search engines individually
*   **Real-Time Analytics** - Beautiful interactive charts showing blocked traffic trends and bot breakdowns
*   **Take Control** - Decide exactly who can and cannot access your valuable content

### ✨ Key Features (Free)

**Pro AI Policies Preview & Integration (NEW in v2.1.3)**
*   Showcase 15 advanced Pro AI crawler policies directly below Free AI Policies (DeepSeek, Grok & xAI, Mistral AI, OAI-SearchBot, Phind, iAsk.ai, Kagi AI, DuckAssist, DataForSEO, Tencent Hunyuan, Baidu ERNIE AI, Alibaba Tongyi, Imagesift, Webzio, Turnitin AI)
*   Dynamic "Upgrade to Pro" plugin action link that automatically hides when Bot Traffic Shield Pro is active and reappears when deactivated
*   Multisite network admin compatibility for dynamic plugin action links
*   Clean flex-aligned policy header with informative details on the left and dedicated "Upgrade to Pro" action button on the right
*   Seamless automatic policy unlock: All 30 AI policies unlock with full toggle controls when Bot Traffic Shield Pro is activated

**Search Engine Rules (NEW in v1.0.6)**
*   Split whitelist: Core search engines (Google, Bing, Yahoo) are always protected — no toggle, so SEO cannot be broken by accident
*   Regional and other crawlers (Baidu, Yandex, DuckDuckGo, social previews, SEO tools, monitors) are individually toggleable
*   Same card UI as AI Crawler Rules, with Allow All / Block All bulk actions
*   Confirmation warning when disabling a search engine crawler
*   Disabled regional crawlers are actively blocked (403) and receive `Disallow` rules in robots.txt
*   Developer filters: `btsld_core_search_engines` and `btsld_search_engine_whitelist`

**Interactive Analytics & Bandwidth Dashboard**
*   Executive-grade real-time Chart.js trend graphs and doughnut visualizations
*   Dual-metric view: Switch effortlessly between **Blocked Requests** and **Estimated Bandwidth Saved (MB/GB)**
*   Period summary ribbon displaying total requests, daily average, bandwidth spared, and peak traffic day
*   Switchable timeframes: 7-day, 14-day, and 30-day historical views
*   6 KPI summary cards: Total Blocks, Bandwidth Saved, DB Queries Spared, Blocked Today (24h), Active AI Rules, and Top Scraper Threat
*   Top Scrapers Leaderboard with visual percentage progress bars and provider badges
*   Live Intercepted Threats Feed directly on the Dashboard page displaying the latest 5 blocked bots in real-time
*   One-click AJAX Live Refresh button to update all metrics and charts without reloading the page
*   Bot traffic breakdown showing which AI crawlers hit your site the most

**Granular AI Crawler Toggles (NEW in v1.0.5)**
*   Individual on/off switches for each AI provider
*   Covers OpenAI (GPTBot, ChatGPT-User), Anthropic (ClaudeBot), Google (Gemini/Extended), Perplexity, Meta (FacebookBot), Apple (Applebot-Extended), ByteDance (Bytespider), Common Crawl, Cohere, Amazon, Diffbot, You.com, and more
*   Select All / Deselect All bulk actions for quick configuration
*   Each toggle shows provider name, description, and exact User-Agent strings

**SEO Safety & Search Engine Whitelist**
*   Core engines (Google, Bing, Yahoo) are always allowed and cannot be disabled
*   Regional search engines, social link previews, SEO tools, and monitors are allowed by default and can be blocked per crawler
*   Explicit `Allow: /` rules in robots.txt for allowed crawlers; `Disallow: /` for blocked ones
*   Developer-friendly filter hooks for custom additions
*   Standard Applebot (Siri/Spotlight) is controllable separately from Applebot-Extended (AI training)

**Real-Time Bot Blocking**
*   Actively blocks bots by their User-Agent on every page request
*   Immediate protection with zero configuration needed
*   Returns proper 403 Forbidden headers with no-cache directives

**Comprehensive Default Blocklist**
*   Pre-configured list of 15+ AI crawler groups covering 20+ User-Agent signatures
*   Includes GPTBot, ChatGPT-User, ClaudeBot, Google-Extended, PerplexityBot, Bytespider, FacebookBot, Meta-ExternalAgent, Applebot-Extended, CCBot, Amazonbot, and more
*   Regularly updated with new bot signatures in each plugin version

**Advanced Logging & Analytics**
*   Track every blocked bot attempt with detailed logs
*   View bot name, IP address, user agent, and timestamp
*   **Pagination system** - Browse through logs easily (20 entries per page)
*   Daily aggregated statistics powering the dashboard charts
*   Running statistics showing total and daily blocked requests

**CSV Export Capability**
*   Export your block logs to CSV format with UTF-8 BOM for Excel compatibility
*   Filter exports by date range (7 days, 14 days, 30 days, or all time)
*   Includes timestamp, date, bot name, IP address, and full User-Agent

**robots.txt Integration**
*   Automatically adds `Disallow` rules for blocked AI bots
*   Automatically adds `Allow` rules for whitelisted search engines
*   Provides dual-layer protection for both compliant and aggressive bots

**Admin Toolbar Widget**
*   Real-time "Blocked Today" counter in the WordPress admin bar
*   Quick-access dropdown links to Dashboard, AI Rules, Activity Log, and Settings
*   Lifetime blocked count display

**Fully Customizable**
*   Add your own custom User-Agent strings to block
*   Simple textarea interface - one bot per line
*   Enable/disable logging with a single toggle
*   Master on/off switch for all blocking features

**Modern, Intuitive Interface**
*   Separate Bot Shield menu pages: Dashboard (analytics only), Rules & Policies, General Settings, and Activity Log
*   Interactive Chart.js visualizations with smooth animations
*   Card-based KPI metrics grid
*   Modern toggle switches and responsive grid layouts
*   Mobile-responsive admin panel
*   No learning curve - start protecting immediately

**Lightweight & Performance-Optimized**
*   Minimal impact on site speed
*   Efficient code that runs before page load
*   O(1) daily stats lookup for admin bar (no log iteration)
*   No external API calls on frontend
*   60-day automatic stats pruning to keep database lean

### 🚀 Pro Features (Available with Bot Traffic Shield Pro)

Upgrade to **Bot Traffic Shield Pro** for advanced detection, traffic control and automation:

**[PRO] Smart Bot Detection** — [Get Pro ↗](https://wpsatkhira.com/bot-traffic-shield.html#pricing)
*   Every visitor gets a **Bot Score (0–100)** with classification and confidence level
*   Multi-signal analysis: headers, request rate, crawling patterns, session behaviour, missing browser headers, sequential URL crawling, 404 patterns and more
*   Start in **Monitor mode** (log only) → switch to **Enforce mode** (challenge or block)
*   “Why was this blocked?” reference codes so you can see exactly why a visitor was stopped

**[PRO] Rate Limiting** — [Get Pro ↗](https://wpsatkhira.com/bot-traffic-shield.html#pricing)
*   Per-IP and per-crawler limits (requests per minute / hour)
*   Burst limits and automatic cooldowns
*   Score-aware rules (e.g. high Bot Score + high request rate → temporary block)
*   Browser challenges for uncertain traffic instead of hard blocks

**[PRO] IP Management** — [Get Pro ↗](https://wpsatkhira.com/bot-traffic-shield.html#pricing)
*   Temporary or permanent IP blocking with expiration
*   Allow-list / block-list with notes and reason
*   Per-IP activity history and quick actions

**[PRO] Advanced Bot Analytics** — [Get Pro ↗](https://wpsatkhira.com/bot-traffic-shield.html#pricing)
*   AI crawler requests by outcome (allowed, blocked, rate-limited, challenged)
*   Daily trends, top crawlers, top IPs and top targeted URLs
*   Extended CSV export of detection and rate-limit data

**[PRO] Notifications & Alerts** — [Get Pro ↗](https://wpsatkhira.com/bot-traffic-shield.html#pricing)
*   Email, Webhook, Slack, Discord and Telegram notifications
*   Alerts for high bot volume, per-IP rate spikes, unknown bots and traffic anomalies
*   Spike / anomaly detection against a learned baseline

👉 **Ready to take control of your traffic?** [Get Bot Traffic Shield Pro & Pricing ↗](https://wpsatkhira.com/bot-traffic-shield.html#pricing)

### 🎯 Who Is This Plugin For?

*   **Content Creators** - Protect your articles, tutorials, and creative work
*   **Bloggers** - Keep your unique content from being scraped
*   **News Sites** - Prevent unauthorized content aggregation
*   **E-commerce** - Protect product descriptions and pricing data
*   **Publishers** - Safeguard premium content from AI training datasets
*   **Any WordPress Site** - That values their content and server resources

### 🚀 How It Works

1. Install and activate the plugin
2. Bot Traffic Shield immediately starts blocking known AI bots
3. Visit **Bot Shield > Dashboard** to monitor blocked traffic visually
4. Fine-tune protection under **Bot Shield > Rules & Policies** by toggling individual providers
5. Optionally control regional search engines in the **Search Engine Rules** tab under Rules & Policies
6. Check **Bot Shield > Activity Log** for detailed block records
7. Export logs for analysis or record-keeping

**No complicated setup. No API keys. No subscriptions for the free version.**

### 🔒 Privacy & Security

*   All data stays on your server
*   No external services or third-party dependencies on frontend
*   GDPR compliant - you control all logged data
*   Logs can be cleared at any time with a single click
*   Chart.js loaded locally for WordPress.org compliance

### 📊 Perfect For

✅ Reducing bandwidth costs
✅ Protecting original content from AI training
✅ Improving server performance
✅ Maintaining competitive advantage
✅ Monitoring AI scraper activity with visual charts
✅ Preventing unauthorized data harvesting

Stop letting AI companies profit from your hard work. Install Bot Traffic Shield and take back control of your content today!

== Installation ==

### Automatic Installation

1. Log in to your WordPress admin dashboard
2. Navigate to **Plugins > Add New**
3. Search for "Bot Traffic Shield"
4. Click **Install Now** and then **Activate**
5. Go to **Settings > Bot Traffic Shield** to view your dashboard

### Manual Installation

1. Download the plugin zip file
2. Upload the `bot-traffic-shield` folder to `/wp-content/plugins/`
3. Activate the plugin through the **Plugins** menu in WordPress
4. Navigate to **Settings > Bot Traffic Shield** to view your dashboard

### Post-Installation

*   Blocking is **enabled by default** upon activation
*   All AI crawler toggles are **enabled by default** for maximum protection
*   Logging is **enabled by default** to power the analytics dashboard
*   Visit the **AI Crawler Rules** tab to customize which AI providers to block
*   Visit the **Search Engine Rules** tab to allow or block regional search engines (core Google/Bing/Yahoo stay always on)
*   Check the **Dashboard** page to see real-time blocking analytics

== Frequently Asked Questions ==

= Will this affect my SEO or normal search engines? =

**Core search engines stay safe.** Google, Bing, and Yahoo are always protected and cannot be disabled in the admin UI, so your main SEO rankings cannot be broken by mistake. Regional search engines (Baidu, Yandex, DuckDuckGo, and others), social link preview bots, and SEO/monitoring crawlers are allowed by default. You can optionally block any of those from the **Search Engine Rules** tab if you do not need their traffic. Allowed crawlers are checked **first** before any blocking logic runs.

= Which bots does it block by default? =

The plugin includes a comprehensive blocklist organized by AI provider:

*   **OpenAI:** GPTBot, ChatGPT-User
*   **Anthropic:** ClaudeBot, anthropic-ai, Claude-Web
*   **Google:** Google-Extended (Gemini AI training)
*   **Perplexity AI:** PerplexityBot
*   **ByteDance:** Bytespider
*   **Meta:** FacebookBot, Meta-ExternalAgent
*   **Apple:** Applebot-Extended (AI training only — standard Applebot is whitelisted)
*   **Common Crawl:** CCBot
*   **Cohere:** cohere-ai
*   **Amazon:** Amazonbot
*   **Diffbot:** Diffbot
*   **Webhose:** Omgilibot
*   **You.com:** YouBot
*   **Timpi:** Timpibot

You can enable or disable each provider individually in the **AI Crawler Rules** tab.

= How do I enable or disable specific AI crawlers? =

1. Go to **Settings > Bot Traffic Shield**
2. Click on the **AI Crawler Rules** tab
3. You'll see a grid of AI provider cards with toggle switches
4. Turn off any AI crawler you want to allow
5. Use **Select All** or **Deselect All** for quick bulk changes
6. Click **Save AI Crawler Rules**

= How do I block or allow regional search engines? =

1. Go to **Settings > Bot Traffic Shield**
2. Click on the **Search Engine Rules** tab
3. Core engines (Google, Bing, Yahoo) are always on and cannot be turned off
4. Toggle any regional or other crawler off to block it (you will see a confirmation warning)
5. Use **Allow All** or **Block All** for bulk changes
6. Click **Save Search Engine Rules**

Disabling a crawler (for example Baidu) blocks that crawler from indexing your site and adds a robots.txt `Disallow` rule. Only do this if you do not need that traffic.

= How do I add a custom bot to the blocklist? =

1. Go to **Settings > Bot Traffic Shield**
2. Click on the **General Settings** tab
3. Scroll to **Custom User Agents to Block**
4. Enter the User-Agent string (one per line)
5. Click **Save General Settings**

Example: If you want to block "BadBot/1.0", simply add that line to the textarea.

= How do I read the analytics charts? =

The **Dashboard** page shows two interactive charts:

*   **Blocked Requests Trend** (line chart): Shows daily blocked bot counts over time. Use the 7/14/30-day buttons to change the timeframe.
*   **Bot Traffic Breakdown** (doughnut chart): Shows which AI crawlers are hitting your site most frequently.

The KPI cards at the top show your total blocks, today's blocks, number of active AI rules, and the most active scraper bot.

= How do I export my block logs? =

1. Go to **Settings > Bot Traffic Shield**
2. Click on the **Activity Log** tab
3. Scroll to the **Export Log to CSV** section
4. Choose your date range (7 days, 14 days, 30 days, or all time)
5. Click **Download CSV Export**

The CSV file will download automatically with all blocked bot details, including timestamps, bot names, IP addresses, and User-Agent strings.

= What is Bot Traffic Shield Pro? =

Bot Traffic Shield Pro is the official premium add-on that adds:

*   Smart behavioral bot detection with Bot Score (0–100)
*   Rate limiting (per-IP and per-crawler)
*   Temporary / permanent IP management
*   Advanced analytics and outcome tracking
*   Real-time alerts (Email, Slack, Discord, Telegram, Webhooks)
*   Spike / anomaly detection

The free version remains fully functional. Pro is optional and unlocks deeper control and automation. [Get Bot Traffic Shield Pro & View Pricing ↗](https://wpsatkhira.com/bot-traffic-shield.html#pricing)

= Does the free version require any subscription or external service? =

No. The free version works completely offline on your server. No API keys, no accounts, no subscriptions.

== Screenshots ==

1. Analytics Dashboard with interactive Chart.js graphs and KPI cards
2. AI Crawler Rules – granular toggle switches for each AI provider
3. Search Engine Rules – core engines always protected, regional crawlers toggleable
4. Activity Log with pagination and CSV export
5. General Settings and custom User-Agent blocklist
6. Admin toolbar widget showing blocked count

== Changelog ==

= 2.4.0 (2026-12-23) =
* **New:** The Upgrade to Pro page shows all plans and prices (monthly, annual, lifetime) with a 7-day free trial, and opens the Freemius checkout popup without leaving your dashboard.
* **Improved:** Upgrade buttons on the Bot Shield pages and in the upgrade notice now open the in-dashboard pricing page.
* **Improved:** Locked Pro screens offer the 7-day free trial directly.
* **Improved:** General Settings and Activity Log are now separate Bot Shield menu pages instead of tabs on the Dashboard. The Dashboard page shows analytics only.
* **Improved:** Old Dashboard tab bookmarks (#tab-settings, #tab-log) redirect to the new General Settings and Activity Log pages.

= 2.3.0 (2026-12-13) =
* **Improved:** Updated WordPress compatibility metadata for WordPress 7.2.
* **Improved:** Updated plugin release metadata to version 2.3.0.

= 2.2.2 (2026-12-09) =
* **Improved:** Updated plugin metadata and documentation for the 2.2.2 release.
* **Improved:** Added a demo video and a prominent Bot Traffic Shield Pro upgrade callout to the readme.

= 2.2 (2026-12-06) =
* **New:** Modern WordPress admin notification bar shown on plugin activation (onboarding, live protection summary, or paused-shield warning) with a 72-hour close cooldown.
* **New:** Dedicated Upgrade to Pro admin notice appearing 24 hours after activation with a 7-day reminder cooldown that automatically disappears when Bot Traffic Shield Pro is active.
* **Fix:** Blocked crawlers can now read robots.txt (GET/HEAD /robots.txt is always served), so they see the Disallow rules the plugin adds for them instead of a 403.

= 2.1.3 (2026-11-22) =
* **New:** 15 Pro AI crawler policy preview placeholders under Free AI Policies (DeepSeek, Grok & xAI, Mistral AI, OAI-SearchBot, Phind, iAsk.ai, Kagi AI, DuckAssist, DataForSEO, Tencent Hunyuan, Baidu ERNIE AI, Alibaba Tongyi, Imagesift, Webzio, Turnitin AI).
* **New:** Dynamic plugin action link — "Upgrade to Pro" automatically hides on the Plugins list when Pro is activated and reappears when deactivated.
* **New:** Multisite network admin support for dynamic plugin action links (`network_admin_plugin_action_links_`).
* **New:** Redesigned Pro AI policies header with descriptive details on the left and dedicated "Upgrade to Pro" action on the right.
* **New:** Automatic policy unlocking — all 30 AI policies seamlessly unlock with switches and bulk controls when Bot Traffic Shield Pro is active.
* **Improved:** Streamlined Frequently Asked Questions by removing legacy version-release FAQ items into the dedicated Changelog.
* **Improved:** Admin CSS cache busting and responsive mobile alignment for policy headers.

= 2.1.2 (2026-11-17) =
* **New:** Estimated Bandwidth Saved KPI metric and trend visualization (MB/GB)
* **New:** Dual-metric switcher on the analytics chart (Requests vs Bandwidth Saved)
* **New:** Real-time Intercepted Threats Feed widget directly on the Dashboard tab
* **New:** Top Scrapers Leaderboard with percentage progress bars and provider badges
* **New:** Server Database Queries Spared metric (~35 queries bypassed per blocked request)
* **New:** System Health & Protection Ribbon with instant AJAX dashboard refresh
* **New:** Chart period summary statistics (Period Total, Daily Average, Bandwidth Spared, Peak Day)
* **New:** Donut chart center metric summary and refined SaaS color palette
* **New:** Developer filter hooks `btsld_bandwidth_per_request` and `btsld_queries_per_request`
* **Improved:** Executive dashboard styling, KPI card typography, and responsive mobile/tablet layout

= 2.1.1 (2026-11-09) =
* **New:** Admin bar menu toggle in General Settings
* **New:** Independent activity log toggle and configurable maximum retained entries
* **Improved:** Free AI crawler and search engine rules moved into the Rules & Policies menu
* **Improved:** Rules & Policies is positioned immediately after Dashboard

= 2.0.1 (2026-10-11) =
* **New:** Premium menu placeholders (locked until Bot Traffic Shield Pro is active)
* **New:** Official integration point for Bot Traffic Shield Pro add-on
* **New:** Full Pro feature documentation added to this readme so free users can see what’s available
* **Improved:** Version alignment with the Pro release (2.0.1)
* **Improved:** Cleaner architecture for future Pro modules

= 1.0.6 (2026-09-27) =
* **New:** Search Engine Rules tab — split whitelist into Core (Google, Bing, Yahoo; always protected) and Regional/Other (individually toggleable)
* **New:** Confirmation warning when disabling a regional search engine crawler
* **New:** Disabled regional crawlers are actively blocked (403) and receive robots.txt Disallow rules
* **New:** Allow All / Block All bulk actions for regional search engines
* **New:** Developer filter `btsld_core_search_engines` for the always-protected list
* **Improved:** robots.txt Allow/Disallow rules follow enabled vs disabled search engine toggles
* **Improved:** Admin UI now has five tabs including Search Engine Rules

= 1.0.5 (2026-08-23) =
* **New:** Interactive analytics dashboard powered by Chart.js with trend line and doughnut charts
* **New:** Switchable chart timeframes (7-day, 14-day, 30-day views)
* **New:** KPI summary cards (Total Blocked, Blocked Today, Active AI Rules, Top Scraper)
* **New:** Granular AI crawler toggle system — enable/disable each AI provider individually
* **New:** 15 AI provider groups covering 20+ User-Agent signatures (OpenAI, Anthropic, Google, Meta, Apple, ByteDance, Perplexity, Common Crawl, Cohere, Amazon, Diffbot, You.com, and more)
* **New:** Select All / Deselect All bulk actions for AI crawler rules
* **New:** SEO Safety Whitelist protecting 35+ legitimate search engines and social media indexers from accidental blocking
* **New:** Explicit `Allow: /` robots.txt rules for all whitelisted search engines
* **New:** `btsld_search_engine_whitelist` developer filter hook
* **New:** Admin toolbar widget with real-time "Blocked Today" counter and quick navigation
* **New:** Daily aggregated statistics engine with 60-day auto-pruning
* **Improved:** Complete admin UI redesign with 4-tab layout (Dashboard, AI Rules, Settings, Log)
* **Improved:** Modern card-based design with responsive grid layouts
* **Improved:** O(1) performance for admin bar stats lookup
* **Improved:** Enhanced CSV export with 14-day option and UTF-8 BOM for Excel
* **Improved:** WordPress 6.8 compatibility verified
* **Fixed:** Singleton pattern hardened against cloning and unserialization
* **Fixed:** Proper handling of empty chart states when no bots have been blocked

= 1.0.4 (2025-11-26) =
* **New:** Clear Log button with AJAX handler
* **Improved:** Modern, redesigned admin interface

= 1.0.3 (2025-11-05) =
* **New:** Pagination system for block logs (20 entries per page)
* **New:** CSV export with date range filtering (7 days, 30 days, all time)
* **Improved:** Modern, redesigned admin interface
* **Improved:** Better mobile responsiveness
* **Enhanced:** Code optimization and performance improvements
* **Fixed:** WordPress coding standards compliance
* **Fixed:** Proper escaping and sanitization throughout

= 1.0.2 (2025-10-25) =
* New: Modern admin interface design
* New: Enhanced logging capabilities
* Improved: Overall performance optimizations
* Fixed: Various bug fixes

= 1.0.1 (2025-10-23) =
* Fixed: Bug fixes
* Improved: Performance updates

= 1.0.0 (2025-10-15) =
* Initial release
* Real-time bot blocking
* robots.txt integration
* Default blocklist of 20+ bots
* Logging and statistics
* Custom User-Agent blocking

== Upgrade Notice ==

= 2.4.0 =
See Pro plans and start a 7-day free trial without leaving your dashboard. General Settings and Activity Log now have their own menu pages.

= 2.3.0 =
Updates plugin release metadata and declares compatibility with WordPress 7.2. Recommended update for all users.

= 2.2.2 =
Documentation and release metadata update. Recommended update for all users.

= 2.2 =
Adds modern context-aware admin notices with 72-hour and 7-day reminder cooldowns (auto-hidden for Pro users), button styling refinements, and improved robots.txt accessibility for crawlers. Recommended update for all users.

= 2.1.3 =
Adds 15 Pro AI crawler preview policies, dynamic "Upgrade to Pro" action link visibility based on Pro activation, streamlined FAQ, and improved admin UI styling. Recommended update for all users.

= 2.1.2 =
Adds estimated bandwidth saved tracking, dual-metric charts, live threats feed on dashboard, top scrapers leaderboard, and one-click AJAX refresh. Highly recommended update for all users.

= 2.1.1 =
Adds controls for the admin bar menu and activity log retention, and groups the free crawler rules under Rules & Policies. Recommended update for all users.

= 2.0.1 =
Prepares the free plugin for the official Bot Traffic Shield Pro add-on. Premium menus are now visible (locked until Pro is installed). Recommended update for all users who want to unlock advanced bot detection, rate limiting, IP management and alerts later.

= 1.0.6 =
New Search Engine Rules tab: core search engines (Google, Bing, Yahoo) stay always protected; regional and other crawlers can be toggled with a confirmation warning. Recommended for all users.

= 1.0.5 =
Major feature update! New interactive analytics dashboard with Chart.js charts, granular AI crawler toggles for each provider, SEO-safe search engine whitelisting (35+ bots protected), and admin toolbar widget. Highly recommended for all users.

= 1.0.4 =
Major update! Clear log button added. Recommended for all users.

= 1.0.3 =
Major update! New pagination system for easier log browsing and CSV export feature for data analysis. Enhanced admin interface and improved performance. Recommended for all users.

= 1.0.2 =
Improved interface and performance. Recommended update for all users.

= 1.0.0 =
Initial release of Bot Traffic Shield.

== External services ==

Bot Traffic Shield can open the Freemius Checkout popup so you can buy Bot Traffic Shield Pro without leaving your dashboard. Freemius is the payment and licensing provider for the Pro version.

Nothing is loaded from Freemius until you click a buy button on a Bot Shield Pro screen. Clicking it loads the checkout script from checkout.freemius.com and opens the checkout, which sends Freemius your browser's usual request data (such as IP address and User-Agent), the selected plan, and whatever you enter in the checkout form.

[Freemius terms of service](https://freemius.com/terms/) | [Freemius privacy policy](https://freemius.com/privacy/)

== Privacy Policy ==

Bot Traffic Shield logs the following information when a bot is blocked (if logging is enabled):
*   User-Agent string
*   IP address
*   Request timestamp
*   Bot identifier

All log data is stored locally in your WordPress database and is not sent to external servers. The optional Pro checkout is described under External services. You can disable logging or clear logs at any time from the plugin settings. Daily statistics are automatically pruned after 60 days to minimize database usage.

== Support ==

For support, feature requests, or bug reports:
*   Visit our website: [https://wpsatkhira.com/](https://wpsatkhira.com/)
*   Email: info@wpsatkhira.com

== Credits ==

Developed by [WordPress Satkhira](https://wpsatkhira.com/)
