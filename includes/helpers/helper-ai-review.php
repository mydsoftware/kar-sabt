<?php
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

class Avia_AI_Review_Helper {

    private static $api_key = ''; // User should provide this or I should add a setting

    public static function init() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            return;
        }

        add_action('wp_ajax_generate_ai_summary', [__CLASS__, 'ajax_generate_ai_summary']);
        add_action('wp_ajax_nopriv_generate_ai_summary', [__CLASS__, 'ajax_generate_ai_summary']);
        add_action('wp_ajax_ai_summary_feedback', [__CLASS__, 'ajax_ai_summary_feedback']);
        add_action('wp_ajax_nopriv_ai_summary_feedback', [__CLASS__, 'ajax_ai_summary_feedback']);
        
        // Hook into comments template to display the summary
        add_filter('woocommerce_product_tabs', [__CLASS__, 'add_ai_summary_to_reviews_tab'], 99);
        add_action('wp_head', [__CLASS__, 'add_ai_summary_styles']);
        add_action('wp_footer', [__CLASS__, 'add_ai_summary_scripts']);
    }

    public static function add_ai_summary_scripts() {
        if ( ! function_exists( 'is_product' ) || ! is_product() ) {
            return;
        }
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            var $container = $('.avia-ai-review-summary-container.is-loading');
            if ($container.length) {
                var productId = $container.data('product-id');
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    type: 'POST',
                    data: {
                        action: 'generate_ai_summary',
                        product_id: productId
                    },
                    success: function(response) {
                        if (response.success && response.data) {
                            $container.replaceWith(response.data);
                            checkVoted(productId);
                        } else {
                            $container.remove();
                        }
                    },
                    error: function() {
                        $container.remove();
                    }
                });
            }

            function checkVoted(productId) {
                var voted = localStorage.getItem('avia_ai_voted_' + productId);
                if (voted) {
                    var $container = $('.avia-ai-review-summary-container[data-product-id="' + productId + '"]');
                    if (!$container.length) {
                        $container = $('.avia-ai-feedback-btn[data-product-id="' + productId + '"]').closest('.avia-ai-review-summary-container');
                    }
                    $container.find('.avia-ai-feedback-btn[data-type="' + voted + '"]').addClass('active');
                    $container.find('.avia-ai-feedback-btn').attr('disabled', true).css('cursor', 'default');
                }
            }
            
            // Initial check for non-ajax loaded content
            $('.avia-ai-review-summary-container:not(.is-loading)').each(function() {
                checkVoted($(this).find('.avia-ai-feedback-btn').first().data('product-id'));
            });

            $(document).on('click', '.avia-ai-feedback-btn', function() {
                var $btn = $(this);
                var $wrap = $btn.closest('.avia-ai-feedback-wrap');
                var type = $btn.data('type');
                var productId = $btn.data('product-id');

                if ($btn.attr('disabled')) return;

                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    type: 'POST',
                    data: {
                        action: 'ai_summary_feedback',
                        product_id: productId,
                        type: type
                    },
                    success: function(response) {
                        if (response.success) {
                            $wrap.find('.avia-ai-feedback-btn').removeClass('active').attr('disabled', true);
                            $btn.addClass('active');
                            
                            // Update count display
                            var $countSpan = $btn.siblings('.avia-ai-vote-count');
                            var currentCount = parseInt($countSpan.text()) || 0;
                            $countSpan.text(currentCount + 1);
                            
                            localStorage.setItem('avia_ai_voted_' + productId, type);
                        }
                    }
                });
            });
        });
        </script>
        <?php
    }

    public static function ajax_ai_summary_feedback() {
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $type = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : '';

        if (!$product_id || !in_array($type, ['up', 'down'])) wp_send_json_error();

        $summary_post = self::get_summary_post($product_id);
        if ($summary_post) {
            $meta_key = ($type === 'up') ? '_feedback_up' : '_feedback_down';
            $count = (int) get_post_meta($summary_post->ID, $meta_key, true);
            update_post_meta($summary_post->ID, $meta_key, $count + 1);
            wp_send_json_success();
        }
        wp_send_json_error();
    }

        public static function ajax_generate_ai_summary() {
            $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
            if (!$product_id) wp_send_json_error();

            // Always try to generate or update
            $summary_post = self::maybe_generate_summary($product_id);

            if ($summary_post) {
                wp_send_json_success(self::render_ai_summary_html($summary_post));
            } else {
                wp_send_json_error();
            }
        }

    public static function add_ai_summary_styles() {
        $bg_color = get_option('avia_ai_color_bg', '#f9f9ff');
        $border_color = get_option('avia_ai_color_border', '#e1e1e1');
        $title_color = get_option('avia_ai_color_title', '#333333');
        $text_color = get_option('avia_ai_color_text', '#444444');
        $accent_color = get_option('avia_ai_color_accent', '#7d5fff');
        $show_counts = get_option('avia_ai_show_counts', '1');

        ?>
        <style>
            .avia-ai-review-summary-container {
                border: 1px solid <?php echo $border_color; ?>;
                border-radius: 12px;
                padding: 25px;
                margin-bottom: 30px;
                background-color: <?php echo $bg_color; ?>;
                direction: rtl;
                text-align: right;
                font-family: inherit;
            }
            .avia-ai-review-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
            }
            .avia-ai-review-title {
                margin: 0;
                font-size: 20px;
                color: <?php echo $title_color; ?>;
                font-weight: bold;
            }
            .avia-ai-review-subtitle {
                font-size: 13px;
                color: #888;
                display: block;
                margin-top: 4px;
            }
            .avia-ai-review-content {
                line-height: 1.8;
                font-size: 15px;
                color: <?php echo $text_color; ?>;
                margin-bottom: 25px;
            }
            .avia-ai-review-badges {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 15px;
            }
            .avia-ai-badge {
                display: inline-flex;
                align-items: center;
                padding: 6px 15px;
                border-radius: 30px;
                font-size: 13px;
                background-color: #fff;
                border: 1px solid #e1e1e1;
            }
            .avia-ai-badge-pro {
                color: #27ae60;
                border-color: #27ae60;
            }
            .avia-ai-badge-con {
                color: #e74c3c;
                border-color: #e74c3c;
            }
            .avia-ai-badge-icon {
                margin-left: 8px;
                font-weight: bold;
            }
            .avia-ai-review-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 12px;
                color: #aaa;
                margin-top: 25px;
                padding-top: 15px;
                border-top: 1px solid #f0f0f0;
            }
            .avia-ai-feedback-wrap {
                display: flex;
                align-items: center;
                gap: 15px;
                color: #666;
            }
            .avia-ai-feedback-btns {
                display: flex;
                gap: 15px;
            }
            .avia-ai-feedback-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
            }
            .avia-ai-vote-count {
                font-size: 11px;
                font-weight: bold;
                color: #999;
                display: <?php echo ($show_counts === '1') ? 'block' : 'none'; ?>;
            }
            .avia-ai-feedback-btn {
                background: #f5f5f5;
                border: 1px solid #e1e1e1;
                border-radius: 50%;
                width: 32px;
                height: 32px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.2s;
                color: #888;
                padding: 0;
            }
            .avia-ai-feedback-btn:hover {
                background: #fff;
                border-color: <?php echo $accent_color; ?>;
                color: <?php echo $accent_color; ?>;
            }
            .avia-ai-feedback-btn.active.btn-up {
                background: <?php echo $accent_color; ?>;
                color: #fff;
                border-color: <?php echo $accent_color; ?>;
            }
            .avia-ai-feedback-btn.active.btn-down {
                background: #e74c3c;
                color: #fff;
                border-color: #e74c3c;
            }
            .avia-ai-feedback-btn svg {
                width: 16px;
                height: 16px;
                fill: currentColor;
                pointer-events: none; /* Ensure click hits the button */
            }
            .avia-ai-review-icon {
                width: 42px;
                height: 42px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: <?php echo $accent_color; ?>;
                color: #fff;
                position: relative;
                box-shadow: 0 4px 15px <?php echo $accent_color; ?>66;
                animation: avia-ai-blob 7s ease-in-out infinite;
                flex-shrink: 0;
            }
            .avia-ai-review-icon svg {
                width: 24px;
                height: 24px;
            }
            .avia-ai-review-icon svg path {
                fill: #fff;
            }
            @keyframes avia-ai-blob {
                0%, 100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; transform: translate(0, 0) rotate(0deg); }
                33% { border-radius: 40% 60% 50% 50% / 40% 40% 60% 60%; transform: translate(2px, -2px) rotate(2deg); }
                66% { border-radius: 50% 40% 70% 30% / 50% 70% 30% 50%; transform: translate(-2px, 1px) rotate(-1deg); }
            }
            .avia-ai-review-footer-text {
                color: #aaa;
            }
            .avia-ai-review-summary-container.is-loading {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 15px;
                color: <?php echo $accent_color; ?>;
                font-weight: 600;
            }
            .avia-ai-loader {
                border: 3px solid #f3f3f3;
                border-top: 3px solid <?php echo $accent_color; ?>;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                animation: avia-ai-spin 1s linear infinite;
            }
            @keyframes avia-ai-spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        </style>
        <?php
    }

    public static function set_api_key($key) {
        self::$api_key = $key;
    }

    public static function get_api_key() {
        if (!empty(self::$api_key)) return self::$api_key;
        return get_option('avia_ai_api_key');
    }

    public static function get_model() {
        return get_option('avia_ai_model', 'gpt-4o');
    }

    public static function get_min_reviews() {
        return get_option('avia_ai_min_reviews', 3);
    }

        public static function add_ai_summary_to_reviews_tab($tabs) {
            if (get_option('avia_ai_enabled', '1') !== '1') return $tabs;

            if (isset($tabs['reviews'])) {
            $original_callback = $tabs['reviews']['callback'];
            $tabs['reviews']['callback'] = function() use ($original_callback) {
                echo self::render_ai_summary(get_the_ID());
                if (is_callable($original_callback)) {
                    call_user_func($original_callback);
                }
            };
        }
        return $tabs;
    }

    public static function render_ai_summary($product_id) {
        $summary_post = self::get_summary_post($product_id);
        
        // Count approved reviews
        $comments = get_comments(array(
            'post_id' => $product_id,
            'status' => 'approve',
            'type' => 'review'
        ));
        $comment_count = count($comments);

        if (!$summary_post) {
            if ($comment_count >= self::get_min_reviews()) {
                return '<div class="avia-ai-review-summary-container is-loading" data-product-id="' . $product_id . '"><div class="avia-ai-loader"></div>در حال تولید خلاصه هوشمند...</div>';
            }
            return '';
        }

        // Check if we need an update (new reviews added)
        $last_comment_count = (int) get_post_meta($summary_post->ID, '_comment_count', true);
        if ($comment_count > $last_comment_count) {
            return '<div class="avia-ai-review-summary-container is-loading" data-product-id="' . $product_id . '"><div class="avia-ai-loader"></div>در حال به‌روزرسانی خلاصه هوشمند...</div>';
        }

        return self::render_ai_summary_html($summary_post);
    }

    public static function render_ai_summary_html($summary_post) {
        $product_id = get_post_meta($summary_post->ID, '_product_id', true);
        $summary_text = $summary_post->post_content;
        $pros = get_post_meta($summary_post->ID, '_pros', true);
        $cons = get_post_meta($summary_post->ID, '_cons', true);
        
        $likes = (int) get_post_meta($summary_post->ID, '_feedback_up', true);
        $dislikes = (int) get_post_meta($summary_post->ID, '_feedback_down', true);

        ob_start();
        ?>
        <div class="avia-ai-review-summary-container main_color" data-product-id="<?php echo $product_id; ?>">
            <div class="avia-ai-review-header">
                <div class="avia-ai-review-title-wrap">
                    <h3 class="avia-ai-review-title">خلاصه دیدگاه‌های خریدارها</h3>
                    <span class="avia-ai-review-subtitle">تولید شده با هوش مصنوعی</span>
                </div>
                <div class="avia-ai-review-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L13.5 8.5L20 10L13.5 11.5L12 18L10.5 11.5L4 10L10.5 8.5L12 2Z" fill="white"/>
                        <path d="M18 14L18.8 17.2L22 18L18.8 18.8L18 22L17.2 18.8L14 18L17.2 17.2L18 14Z" fill="white" opacity="0.7"/>
                        <path d="M6 4L6.6 6.4L9 7L6.6 7.6L6 10L5.4 7.6L3 7L5.4 6.4L6 4Z" fill="white" opacity="0.5"/>
                    </svg>
                </div>
            </div>
            
            <div class="avia-ai-review-content">
                <p><?php echo wp_kses_post($summary_text); ?></p>
            </div>

            <div class="avia-ai-review-badges">
                <?php if (is_array($pros)): foreach ($pros as $pro): ?>
                    <span class="avia-ai-badge avia-ai-badge-pro">
                        <span class="avia-ai-badge-icon">✓</span>
                        <?php echo esc_html($pro); ?>
                    </span>
                <?php endforeach; endif; ?>
                
                <?php if (is_array($cons)): foreach ($cons as $con): ?>
                    <span class="avia-ai-badge avia-ai-badge-con">
                        <span class="avia-ai-badge-icon">✕</span>
                        <?php echo esc_html($con); ?>
                    </span>
                <?php endforeach; endif; ?>
            </div>
            
            <div class="avia-ai-review-footer">
                <span>این خلاصه ممکن است دقیق نباشد</span>
                <div class="avia-ai-feedback-wrap">
                    <span>آیا این خلاصه برایتان مفید بود؟</span>
                    <div class="avia-ai-feedback-btns">
                        <div class="avia-ai-feedback-item">
                            <span class="avia-ai-vote-count up-count"><?php echo $likes; ?></span>
                            <button class="avia-ai-feedback-btn btn-up" data-type="up" data-product-id="<?php echo $product_id; ?>" title="مفید بود">
                                <svg viewBox="0 0 24 24"><path d="M1 21h4V9H1v12zm22-11c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.59 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-2z"/></svg>
                            </button>
                        </div>
                        <div class="avia-ai-feedback-item">
                            <span class="avia-ai-vote-count down-count"><?php echo $dislikes; ?></span>
                            <button class="avia-ai-feedback-btn btn-down" data-type="down" data-product-id="<?php echo $product_id; ?>" title="مفید نبود">
                                <svg viewBox="0 0 24 24"><path d="M15 3H6c-.83 0-1.54.5-1.84 1.22l-3.02 7.05c-.09.23-.14.47-.14.73v2c0 1.1.9 2 2 2h6.31l-.95 4.57-.03.32c0 .41.17.79.44 1.06L8.83 23l6.59-6.59c.37-.36.58-.86.58-1.41V5c0-1.1-.9-2-2-2zm4 0v12h4V3h-4z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public static function get_summary_post($product_id) {
        $args = array(
            'post_type' => 'ai_review',
            'meta_key' => '_product_id',
            'meta_value' => $product_id,
            'posts_per_page' => 1,
            'post_status' => 'publish'
        );
        $posts = get_posts($args);
        return !empty($posts) ? $posts[0] : null;
    }

    public static function maybe_generate_summary($product_id) {
        $comments = get_comments(array(
            'post_id' => $product_id,
            'status' => 'approve',
            'type' => 'review'
        ));

        if (count($comments) < self::get_min_reviews()) return null; // Use setting for min reviews

        $all_reviews = '';
        foreach ($comments as $comment) {
            $all_reviews .= $comment->comment_content . "\n---\n";
        }

        $api_key = self::get_api_key();
        if (empty($api_key)) return null;

        $prompt = "You are an expert review analyzer. Analyze the following customer reviews for a product and provide a concise summary in Persian (Farsi). Also identify the main pros and cons.
        Output format should be JSON:
        {
            \"summary\": \"A short paragraph summarizing the overall sentiment and main points.\",
            \"pros\": [\"pro 1\", \"pro 2\"],
            \"cons\": [\"con 1\", \"con 2\"]
        }
        
        Reviews:
        " . $all_reviews;

        $response = wp_remote_post('https://api.heroai.ir/ai/chat/completions', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode(array(
                'model' => self::get_model(), // Use setting for model
                'messages' => array(
                    array('role' => 'system', 'content' => 'You are a helpful assistant that summarizes product reviews into JSON format.'),
                    array('role' => 'user', 'content' => $prompt)
                ),
                'response_format' => array('type' => 'json_object')
            )),
            'timeout' => 30
        ));

        if (is_wp_error($response)) return null;

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (isset($data['choices'][0]['message']['content'])) {
            $ai_data = json_decode($data['choices'][0]['message']['content'], true);
            
            if ($ai_data) {
                $summary_post = self::get_summary_post($product_id);
                
                if ($summary_post) {
                    // Update existing post
                    wp_update_post(array(
                        'ID'           => $summary_post->ID,
                        'post_content' => $ai_data['summary'],
                    ));
                    $post_id = $summary_post->ID;
                } else {
                    // Create new post
                    $post_id = wp_insert_post(array(
                        'post_title' => 'Summary for Product ' . $product_id,
                        'post_content' => $ai_data['summary'],
                        'post_status' => 'publish',
                        'post_type' => 'ai_review'
                    ));
                }

                update_post_meta($post_id, '_product_id', $product_id);
                update_post_meta($post_id, '_pros', $ai_data['pros']);
                update_post_meta($post_id, '_cons', $ai_data['cons']);
                update_post_meta($post_id, '_comment_count', count($comments)); // Store current comment count

                return get_post($post_id);
            }
        }

        return null;
    }
}

Avia_AI_Review_Helper::init();
