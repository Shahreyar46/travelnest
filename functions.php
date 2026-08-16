<?php

/**
 * Define Appside Folder Path & Url Const
 * @since 1.0.0
 * */
define('TRAVELNEST_THEME_ROOT',get_template_directory());
define('TRAVELNEST_THEME_ROOT_URL',get_template_directory_uri());
define('TRAVELNEST_INC',TRAVELNEST_THEME_ROOT .'/includes');
define('TRAVELNEST_THEME_SETTINGS',TRAVELNEST_INC.'/theme-settings');
define('TRAVELNEST_THEME_SETTINGS_IMAGES',TRAVELNEST_THEME_ROOT_URL.'/includes/theme-settings/images');
define('TRAVELNEST_TGMA',TRAVELNEST_INC.'/plugins/tgma');
define('TRAVELNEST_DYNAMIC_STYLESHEETS',TRAVELNEST_INC.'/dynamic-stylesheets');
define('TRAVELNEST_CSS',TRAVELNEST_THEME_ROOT_URL.'/assets/css');
define('TRAVELNEST_JS',TRAVELNEST_THEME_ROOT_URL.'/assets/js');
define('TRAVELNEST_ASSETS',TRAVELNEST_THEME_ROOT_URL.'/assets');


/**
 * TGM plugin activation.
 */
require_once get_template_directory() . '/includes/tgm/tgm-init.php';

/**
 *  Theme option panel CSS.
 */
require get_template_directory() . '/includes/custom-css.php';

/**
 * Enqueue Style and Script.
 */
require get_template_directory() . '/includes/functions/enqueue.php';
/**
 * Theme setup and custom theme supports.
 */
require get_template_directory() . '/includes/functions/theme-setup.php';
/**
 * Theme Widgets.
 */
require get_template_directory() . '/includes/functions/widgets.php';

/**
 * Blog Comment Form
 */
require get_template_directory() . '/includes/functions/comment.php';

/**
 * Excerpt.
 */
require get_template_directory() . '/includes/functions/excerpt.php';

/**
 * Theme Breadcrumbs
 */
require get_template_directory() . '/includes/functions/breadcrumb.php';

/**
 *Blog Pagination 
 */
require get_template_directory() . '/includes/functions/pagination.php';

/**
 *Blog Rating 
 */
require get_template_directory() . '/includes/functions/comment-rating.php';

/**
 * TravelNest Package Query Search 
 */
require get_template_directory() . '/includes/functions/package-query.php';


/**
 *CSF  
 */
require get_template_directory() . '/includes/theme-settings/csf-options.php';
require get_template_directory() . '/includes/theme-settings/csf-metabox.php';