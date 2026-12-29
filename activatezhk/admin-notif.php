<?php
defined('ABSPATH') || exit ("no access");
if( empty($this->d4f62acb27a7a9d62e6d0764cb9a04f) ): ?>
    <div class="notice notice-error">
        <?php if (version_compare(PHP_VERSION, '7.0.0') >= 0):?>
        <p>
            <?php printf(esc_html__( 'To activating %s, please insert your license key', 'guard-gn-a783f2249251b22f94dde7ee48ad' ), esc_html__($this->ee764fff5776efb17042d37839e, 'guard-gn-a783f2249251b22f94dde7ee48ad')); ?>
            <a href="<?php echo admin_url( 'admin.php?page='.$this->f3a4928cf9c48301039ac17988e ); ?>" class="button button-primary"><?php _e('Active License', 'guard-gn-a783f2249251b22f94dde7ee48ad'); ?></a>
        </p>
        <?php else:?>
            <p>
                <?php printf(esc_html__( 'The PHP version of the website is lower than 7.0. Ask your host administrator to upgrade PHP version to activate %s. ', 'guard-gn-a783f2249251b22f94dde7ee48ad' ), esc_html__($this->ee764fff5776efb17042d37839e, 'guard-gn-a783f2249251b22f94dde7ee48ad')); ?>
            </p>
    <?php endif; ?>
    </div>
<?php elseif( $this->ee78e4235c94c84b66f61d818ad9da===true ): ?>
    <div class="notice notice-error">
        <p>
            <?php printf(esc_html__( 'Something is wrong with your %s license. Please check it.', 'guard-gn-a783f2249251b22f94dde7ee48ad' ), esc_html__($this->ee764fff5776efb17042d37839e, 'guard-gn-a783f2249251b22f94dde7ee48ad')); ?>
            <a href="<?php echo admin_url( 'admin.php?page='.$this->f3a4928cf9c48301039ac17988e ); ?>" class="button button-primary"><?php _e('Check Now', 'guard-gn-a783f2249251b22f94dde7ee48ad'); ?></a>
        </p>
    </div>
<?php endif; ?>