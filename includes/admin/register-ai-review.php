<?php
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

if( ! function_exists( 'avia_ai_review_register' ) )
{
	function avia_ai_review_register()
	{
		$labels = array(
					'name'				=> _x( 'دیدگاه‌های هوش مصنوعی', 'post type general name', 'avia_framework' ),
					'singular_name'		=> _x( 'دیدگاه هوش مصنوعی', 'post type singular name', 'avia_framework' ),
					'all_items'			=> __( 'همه دیدگاه‌ها', 'avia_framework' ),
					'add_new'			=> _x( 'افزودن جدید', 'ai_review', 'avia_framework' ),
					'add_new_item'		=> __( 'افزودن دیدگاه هوش مصنوعی جدید', 'avia_framework' ),
					'edit_item'			=> __( 'ویرایش دیدگاه هوش مصنوعی', 'avia_framework' ),
					'new_item'			=> __( 'دیدگاه هوش مصنوعی جدید', 'avia_framework' ),
					'view_item'			=> __( 'مشاهده دیدگاه هوش مصنوعی', 'avia_framework' ),
					'search_items'		=> __( 'جستجوی دیدگاه‌های هوش مصنوعی', 'avia_framework' ),
					'not_found'			=>  __( 'هیچ دیدگاهی پیدا نشد', 'avia_framework' ),
					'not_found_in_trash' => __( 'هیچ دیدگاهی در زباله‌دان پیدا نشد', 'avia_framework' ),
				);

		$args = array(
					'labels'			=> $labels,
					'public'			=> false, // We don't need a single page for this
					'show_ui'			=> true,
					'capability_type'	=> 'post',
					'hierarchical'		=> false,
					'query_var'			=> true,
					'show_in_nav_menus'	=> false,
					'show_in_admin_bar' => true,
					'show_in_rest'		=> true,
					'show_in_menu'		=> false, // Hide the default CPT menu
					'supports'			=> array( 'title', 'editor', 'custom-fields' ),
					'menu_icon'			=> 'dashicons-testimonial'
				);

		register_post_type( 'ai_review' , $args );
	}

	add_action( 'init', 'avia_ai_review_register' );

	/**
	 * Add Settings page for AI Review as the main menu
	 */
	function avia_ai_review_settings_menu() {
		add_menu_page(
			'دیدگاه هوش مصنوعی',
			'دیدگاه هوش مصنوعی',
			'manage_options',
			'ai-review-settings',
			'avia_ai_review_settings_page',
			'dashicons-testimonial',
			25 // Position below Comments
		);
	}
	add_action('admin_menu', 'avia_ai_review_settings_menu');

	function avia_ai_review_settings_init() {
		register_setting('ai_review_settings_group', 'avia_ai_api_key');
		register_setting('ai_review_settings_group', 'avia_ai_model');
		register_setting('ai_review_settings_group', 'avia_ai_min_reviews');
		
		// Style Settings
		register_setting('ai_review_settings_group', 'avia_ai_color_bg');
		register_setting('ai_review_settings_group', 'avia_ai_color_border');
		register_setting('ai_review_settings_group', 'avia_ai_color_title');
		register_setting('ai_review_settings_group', 'avia_ai_color_text');
		register_setting('ai_review_settings_group', 'avia_ai_color_accent');
		register_setting('ai_review_settings_group', 'avia_ai_show_counts');
		register_setting('ai_review_settings_group', 'avia_ai_enabled');
	}
	add_action('admin_init', 'avia_ai_review_settings_init');

	function avia_ai_review_settings_page() {
		?>
		<div class="wrap avia-ai-settings-wrap">
			<style>
				.avia-ai-settings-wrap {
					direction: rtl;
					max-width: 800px;
					margin-top: 20px;
				}
				.avia-ai-card {
					background: #fff;
					border-radius: 12px;
					box-shadow: 0 4px 15px rgba(0,0,0,0.05);
					padding: 30px;
					margin-bottom: 20px;
					border: 1px solid #e1e1e1;
				}
				.avia-ai-header {
					display: flex;
					align-items: center;
					margin-bottom: 30px;
					border-bottom: 2px solid #f0f0f1;
					padding-bottom: 20px;
				}
				.avia-ai-header-icon {
					background: #7d5fff;
					color: #fff;
					width: 50px;
					height: 50px;
					border-radius: 10px;
					display: flex;
					align-items: center;
					justify-content: center;
					margin-left: 20px;
					font-size: 24px;
				}
				.avia-ai-header-title h1 {
					margin: 0;
					padding: 0;
					font-size: 22px;
					color: #1d2327;
				}
				.avia-ai-row {
					margin-bottom: 25px;
				}
				.avia-ai-label {
					display: block;
					font-weight: 600;
					margin-bottom: 8px;
					color: #3c434a;
					font-size: 14px;
				}
				.avia-ai-input-wrap input[type="text"], 
				.avia-ai-input-wrap input[type="number"], 
				.avia-ai-input-wrap select {
					width: 100%;
					padding: 10px 15px;
					border-radius: 8px;
					border: 1px solid #c3c4c7;
					font-size: 14px;
					transition: border-color 0.2s;
				}
				.avia-ai-input-wrap input:focus {
					border-color: #7d5fff;
					box-shadow: 0 0 0 1px #7d5fff;
				}
				.avia-ai-help-text {
					margin-top: 8px;
					font-size: 12px;
					color: #646970;
				}
				.avia-ai-help-text a {
					color: #7d5fff;
					text-decoration: none;
					font-weight: 600;
				}
				.avia-ai-help-text a:hover {
					text-decoration: underline;
				}
				.avia-ai-submit-wrap {
					margin-top: 30px;
				}
				.avia-ai-submit-wrap .button-primary {
					background: #7d5fff !important;
					border-color: #7d5fff !important;
					padding: 6px 30px !important;
					font-size: 14px !important;
					height: auto !important;
					border-radius: 8px !important;
				}
                /* Hide WordPress global notices inside this wrap to keep UI clean */
                .avia-ai-settings-wrap .notice, 
                .avia-ai-settings-wrap .updated, 
                .avia-ai-settings-wrap .error, 
                .avia-ai-settings-wrap .is-dismissible {
                    display: none !important;
                }
                .avia-ai-save-notice {
                    padding: 15px 20px;
                    border-radius: 10px;
                    margin-bottom: 25px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    font-weight: 600;
                    font-size: 14px;
                    animation: avia-ai-fade-in 0.4s ease-out;
                }
                .avia-ai-save-notice.success {
                    background: #e6f7ee;
                    color: #27ae60;
                    border: 1px solid #27ae60;
                }
                .avia-ai-save-notice .dashicons {
                    font-size: 20px;
                    width: 20px;
                    height: 20px;
                }
                @keyframes avia-ai-fade-in {
                    from { opacity: 0; transform: translateY(-10px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                .api-input-group {
                    display: flex;
                    gap: 10px;
                }
                .avia-ai-delete-api {
                    background: #fff5f5;
                    color: #e74c3c;
                    border: 1px solid #ffcccc;
                    border-radius: 8px;
                    padding: 0 15px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    gap: 5px;
                    font-weight: 600;
                    transition: all 0.2s;
                    font-family: inherit;
                }
                .avia-ai-delete-api:hover {
                    background: #e74c3c;
                    color: #fff;
                    border-color: #e74c3c;
                }
                .avia-ai-delete-api .dashicons {
                    font-size: 18px;
                    width: 18px;
                    height: 18px;
                }

				.avia-ai-feedback-btns {
    display: flex;
    gap: 10px;
}
			</style>

    			<div class="avia-ai-card">
    				<?php if (isset($_GET['settings-updated']) && $_GET['settings-updated'] == 'true'): ?>
    					<div class="avia-ai-save-notice success">
    						<span class="dashicons dashicons-yes-alt"></span>
    						تنظیمات هوش مصنوعی با موفقیت ذخیره شد.
    					</div>
    				<?php endif; ?>

    				<div class="avia-ai-header">
					<div class="avia-ai-header-icon">
						<span class="dashicons dashicons-rest-api"></span>
					</div>
					<div class="avia-ai-header-title">
						<h1>تنظیمات هوش مصنوعی</h1>
					</div>
				</div>

				<form method="post" action="options.php">
					<?php settings_fields('ai_review_settings_group'); ?>
					
					<div class="avia-ai-row">
						<label class="avia-ai-label">کلید API (HeroAI)</label>
						<div class="avia-ai-input-wrap api-input-group">
							<input type="text" id="avia_ai_api_key" name="avia_ai_api_key" value="<?php echo esc_attr(get_option('avia_ai_api_key')); ?>" placeholder="مثال: sk-..." />
                            <button type="button" class="avia-ai-delete-api" onclick="document.getElementById('avia_ai_api_key').value=''; this.form.submit();" title="حذف کلید API">
                                <span class="dashicons dashicons-trash"></span>
                                حذف
                            </button>
						</div>
                        <div class="avia-ai-help-text">
                            برای دریافت کلید API خود، به <a href="https://heroai.ir/my-account/" target="_blank">پنل کاربری HeroAI</a> مراجعه کنید.
                        </div>
					</div>

					<div class="avia-ai-row">
						<label class="avia-ai-label">مدل زبانی مورد استفاده</label>
						<div class="avia-ai-input-wrap">
							<select name="avia_ai_model">
								<?php 
								$models = [
									'gpt-4o' => 'GPT-4o (پیشنهادی - هوشمندترین)',
									'gpt-4-turbo' => 'GPT-4 Turbo',
									'gpt-3.5-turbo' => 'GPT-3.5 Turbo (سریع و ارزان)',
									'gemini-2.5-pro' => 'Gemini 2.5 Pro (گوگل)',
									'deepseek-chat' => 'DeepSeek Chat (دقت بالا)'
								];
								$current_model = get_option('avia_ai_model', 'gpt-4o');
								foreach($models as $value => $label): ?>
									<option value="<?php echo $value; ?>" <?php selected($current_model, $value); ?>><?php echo $label; ?></option>
								<?php endforeach; ?>
							</select>
							<div class="avia-ai-help-text">مدل زبانی تعیین‌کننده دقت و کیفیت خلاصه دیدگاه‌ها می‌باشد.</div>
						</div>
					</div>

					<div class="avia-ai-row">
						<label class="avia-ai-label">حداقل تعداد دیدگاه‌ها</label>
						<div class="avia-ai-input-wrap">
							<input type="number" name="avia_ai_min_reviews" value="<?php echo esc_attr(get_option('avia_ai_min_reviews', 3)); ?>" min="1" />
							<div class="avia-ai-help-text">خلاصه هوشمند زمانی تولید می‌شود که تعداد نظرات تایید شده به این عدد برسد.</div>
						</div>
					</div>

					<div class="avia-ai-header" style="margin-top: 40px;">
						<div class="avia-ai-header-icon" style="background: #27ae60;">
							<span class="dashicons dashicons-art"></span>
						</div>
						<div class="avia-ai-header-title">
							<h1>تنظیمات ظاهری و داینامیک</h1>
						</div>
					</div>

					<div class="avia-ai-color-grid">
						<div class="avia-ai-row">
							<label class="avia-ai-label">رنگ پس‌زمینه باکس</label>
							<input type="color" name="avia_ai_color_bg" value="<?php echo esc_attr(get_option('avia_ai_color_bg', '#f9f9ff')); ?>" />
						</div>
						<div class="avia-ai-row">
							<label class="avia-ai-label">رنگ حاشیه (Border)</label>
							<input type="color" name="avia_ai_color_border" value="<?php echo esc_attr(get_option('avia_ai_color_border', '#e1e1e1')); ?>" />
						</div>
						<div class="avia-ai-row">
							<label class="avia-ai-label">رنگ عنوان اصلی</label>
							<input type="color" name="avia_ai_color_title" value="<?php echo esc_attr(get_option('avia_ai_color_title', '#333333')); ?>" />
						</div>
						<div class="avia-ai-row">
							<label class="avia-ai-label">رنگ متن خلاصه</label>
							<input type="color" name="avia_ai_color_text" value="<?php echo esc_attr(get_option('avia_ai_color_text', '#444444')); ?>" />
						</div>
						<div class="avia-ai-row">
							<label class="avia-ai-label">رنگ شاخص (بنفش آیکون‌ها)</label>
							<input type="color" name="avia_ai_color_accent" value="<?php echo esc_attr(get_option('avia_ai_color_accent', '#7d5fff')); ?>" />
						</div>
					</div>

					<div class="avia-ai-row checkbox-row" style="background: #fff4f4; border: 1px solid #ffcccc;">
						<label class="avia-ai-label checkbox-label" style="color: #d32f2f;">
							<input type="checkbox" name="avia_ai_enabled" value="1" <?php checked(get_option('avia_ai_enabled', '1'), '1'); ?> />
							فعال‌سازی نمایش خلاصه هوشمند در سایت
						</label>
					</div>

					<div class="avia-ai-row checkbox-row">
						<label class="avia-ai-label checkbox-label">
							<input type="checkbox" name="avia_ai_show_counts" value="1" <?php checked(get_option('avia_ai_show_counts', '1'), '1'); ?> />
							نمایش تعداد لایک و دیسلایک (اعداد)
						</label>
					</div>

					<style>
						.avia-ai-color-grid {
							display: grid;
							grid-template-columns: 1fr 1fr;
							gap: 20px;
							background: #fcfcfc;
							padding: 20px;
							border-radius: 10px;
							border: 1px solid #f0f0f1;
						}
						.avia-ai-color-grid .avia-ai-row { margin-bottom: 0; }
						.avia-ai-color-grid input[type="color"] {
							width: 60px;
							height: 40px;
							padding: 2px;
							border-radius: 5px;
							border: 1px solid #ddd;
							cursor: pointer;
						}
						.checkbox-row {
							margin-top: 20px;
							background: #f0f0f1;
							padding: 15px;
							border-radius: 8px;
						}
						.checkbox-label {
							display: flex !important;
							align-items: center;
							gap: 10px;
							cursor: pointer;
							margin-bottom: 0 !important;
						}
					</style>

					<div class="avia-ai-submit-wrap">
						<?php submit_button('ذخیره تنظیمات هوشمند', 'primary', 'submit', false); ?>
					</div>
				</form>
			</div>
		</div>
		<?php
	}
}
