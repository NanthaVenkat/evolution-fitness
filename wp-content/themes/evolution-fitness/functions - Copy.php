<?php

/**
 * Evolutions Fitness Club functions and definitions
 *
 * @package Evolution_Fitness
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Setup Theme Support
 */
function evolution_fitness_setup()
{
  // Add default posts and comments RSS feed links to head.
  add_theme_support('automatic-feed-links');

  // Let WordPress manage the document title.
  add_theme_support('title-tag');

  // Enable support for Post Thumbnails on posts and pages.
  add_theme_support('post-thumbnails');
  add_image_size('evolution-fitness-single', 1200, 675, true);

  // Register Navigation Menus.
  register_nav_menus(array(
    'primary-menu' => esc_html__('Primary Menu', 'evolution-fitness'),
  ));

  // Switch default core markup for search form, comment form, and comments to output valid HTML5.
  add_theme_support('html5', array(
    'search-form',
    'comment-form',
    'comment-list',
    'gallery',
    'caption',
    'style',
    'script',
  ));
}
add_action('after_setup_theme', 'evolution_fitness_setup');

/**
 * Register a custom post type to store submitted form leads.
 */
function evolution_fitness_register_submission_post_type()
{
  register_post_type('fitness_submission', array(
    'labels' => array(
      'name' => __('Fitness Submissions', 'evolution-fitness'),
      'singular_name' => __('Fitness Submission', 'evolution-fitness'),
      'menu_name' => __('Fitness Leads', 'evolution-fitness'),
      'all_items' => __('All Leads', 'evolution-fitness'),
      'add_new_item' => __('Add New Lead', 'evolution-fitness'),
      'edit_item' => __('Edit Lead', 'evolution-fitness'),
    ),
    'public' => false,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 25,
    'menu_icon' => 'dashicons-groups',
    'supports' => array('title', 'custom-fields'),
    'capability_type' => 'post',
    'show_in_rest' => false,
  ));
}
add_action('init', 'evolution_fitness_register_submission_post_type');

/**
 * Store form data as a WordPress post for listing in the admin area.
 */
function evolution_fitness_store_submission($form_type, $data)
{
  $name = isset($data['name']) ? sanitize_text_field(wp_unslash($data['name'])) : '';
  $email = isset($data['email']) ? sanitize_email(wp_unslash($data['email'])) : '';
  $phone = isset($data['phone']) ? sanitize_text_field(wp_unslash($data['phone'])) : '';
  $goal = isset($data['goal']) ? sanitize_text_field(wp_unslash($data['goal'])) : '';
  $gender = isset($data['gender']) ? sanitize_text_field(wp_unslash($data['gender'])) : '';
  $age = isset($data['age']) ? intval($data['age']) : 0;
  $height = isset($data['height']) ? floatval($data['height']) : 0;
  $weight = isset($data['weight']) ? floatval($data['weight']) : 0;
  $bmi = isset($data['bmi']) ? floatval($data['bmi']) : 0;
  $category = isset($data['category']) ? sanitize_text_field(wp_unslash($data['category'])) : '';
  $workout_plan = isset($data['workout_plan']) ? sanitize_textarea_field(wp_unslash($data['workout_plan'])) : '';
  $membership_plan = isset($data['membership_plan']) ? sanitize_textarea_field(wp_unslash($data['membership_plan'])) : '';

  $title = !empty($name) ? $name : __('New submission', 'evolution-fitness');

  $post_id = wp_insert_post(array(
    'post_type' => 'fitness_submission',
    'post_status' => 'publish',
    'post_title' => $title,
    'post_content' => sprintf(
      '%s | %s | %s',
      ucfirst(sanitize_key($form_type)),
      !empty($email) ? $email : __('No email', 'evolution-fitness'),
      !empty($phone) ? $phone : __('No phone', 'evolution-fitness')
    ),
  ));

  if (is_wp_error($post_id)) {
    return false;
  }

  update_post_meta($post_id, '_evolution_submission_type', sanitize_key($form_type));
  update_post_meta($post_id, '_evolution_submission_name', $name);
  update_post_meta($post_id, '_evolution_submission_email', $email);
  update_post_meta($post_id, '_evolution_submission_phone', $phone);
  update_post_meta($post_id, '_evolution_submission_goal', $goal);
  update_post_meta($post_id, '_evolution_submission_gender', $gender);
  update_post_meta($post_id, '_evolution_submission_age', $age);
  update_post_meta($post_id, '_evolution_submission_height', $height);
  update_post_meta($post_id, '_evolution_submission_weight', $weight);
  update_post_meta($post_id, '_evolution_submission_bmi', $bmi);
  update_post_meta($post_id, '_evolution_submission_category', $category);
  update_post_meta($post_id, '_evolution_submission_workout_plan', $workout_plan);
  update_post_meta($post_id, '_evolution_submission_membership_plan', $membership_plan);

  return $post_id;
}

/**
 * Add custom admin columns for list view.
 */
function evolution_fitness_submission_columns($columns)
{
  $columns = array(
    'cb' => '<input type="checkbox" />',
    'title' => __('Name', 'evolution-fitness'),
    'submission_type' => __('Type', 'evolution-fitness'),
    'email' => __('Email', 'evolution-fitness'),
    'phone' => __('Phone', 'evolution-fitness'),
    'goal' => __('Goal', 'evolution-fitness'),
    'date' => __('Date', 'evolution-fitness'),
  );

  return $columns;
}
add_filter('manage_fitness_submission_posts_columns', 'evolution_fitness_submission_columns');

function evolution_fitness_submission_column_contents($column, $post_id)
{
  switch ($column) {
    case 'submission_type':
      echo esc_html(get_post_meta($post_id, '_evolution_submission_type', true));
      break;
    case 'email':
      echo esc_html(get_post_meta($post_id, '_evolution_submission_email', true));
      break;
    case 'phone':
      echo esc_html(get_post_meta($post_id, '_evolution_submission_phone', true));
      break;
    case 'goal':
      echo esc_html(get_post_meta($post_id, '_evolution_submission_goal', true));
      break;
  }
}
add_action('manage_fitness_submission_posts_custom_column', 'evolution_fitness_submission_column_contents', 10, 2);

/**
 * Enqueue scripts and styles
 */
function evolution_fitness_scripts()
{
  // Helper closure to get file modification time for dynamic versioning
  $get_ver = function ($relative_path) {
    // $relative_path should start with '/' and be relative to the theme root
    $full_path = get_template_directory() . $relative_path;
    return file_exists($full_path) ? filemtime($full_path) : '1.0.0';
  };

  // 1. External CSS Libraries
  wp_enqueue_style(
    'evolution-fitness-fonts',
    'http://fonts.googleapis.com/css2?family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap',
    array(),
    null // Google Fonts version not needed
  );

  wp_enqueue_style(
    'swiper-css',
    'http://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
    array(),
    '11.0.0'
  );

  // 2. Theme CSS Files (with dynamic versioning & explicit dependencies)
  wp_enqueue_style(
    'evolution-fitness-base-style',
    get_stylesheet_uri(),
    array(),
    $get_ver('/style.css')
  );

  wp_enqueue_style(
    'evolution-fitness-custom-style',
    get_template_directory_uri() . '/assets/css/theme-style.css',
    array('evolution-fitness-base-style'),
    $get_ver('/assets/css/theme-style.css')
  );

  wp_enqueue_style(
    'evolution-fitness-custom-css',
    get_template_directory_uri() . '/assets/css/style.css',
    array('swiper-css', 'evolution-fitness-custom-style'),
    $get_ver('/assets/css/style.css')
  );

  // 3. Inline Styles attached to dynamic variables
  wp_add_inline_style(
    'evolution-fitness-custom-style',
    '
        :root {
            --color-primary: var(--primary);
            --color-primary-foreground: var(--primary-foreground);
            --color-background: var(--background);
            --color-foreground: var(--foreground);
            --color-secondary: var(--secondary);
            --color-secondary-foreground: var(--secondary-foreground);
            --color-accent: var(--accent);
            --color-accent-foreground: var(--accent-foreground);
            --color-muted: var(--muted);
            --color-muted-foreground: var(--muted-foreground);
            --color-card: var(--card);
            --color-card-foreground: var(--card-foreground);
            --color-border: var(--border);
            --color-input: var(--input);
            --color-ring: var(--ring);
        }
        '
  );

  // 4. External JS Libraries
  wp_enqueue_script(
    'evolution-fitness-tailwind',
    'http://cdn.jsdelivr.net/npm/@tailwindcss/browser@4',
    array(),
    null,
    false
  );

  wp_enqueue_script(
    'gsap-core',
    'http://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
    array(),
    '3.12.5',
    true
  );

  wp_enqueue_script(
    'gsap-scrolltrigger',
    'http://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
    array('gsap-core'),
    '3.12.5',
    true
  );

  wp_enqueue_script(
    'swiper-js',
    'http://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
    array(),
    '11.0.0',
    true
  );

  // 5. Theme JS Files (with dynamic versioning & correct dependencies)
  wp_enqueue_script(
    'evolution-fitness-main',
    get_template_directory_uri() . '/assets/js/theme-main.js',
    array('swiper-js'),
    $get_ver('/assets/js/theme-main.js'),
    true
  );

  wp_enqueue_script(
    'evolution-fitness-sliders',
    get_template_directory_uri() . '/assets/js/theme-sliders.js',
    array('swiper-js', 'evolution-fitness-main'),
    $get_ver('/assets/js/theme-sliders.js'),
    true
  );

  wp_enqueue_script(
    'evolution-fitness-form',
    get_template_directory_uri() . '/assets/js/theme-form.js',
    array(),
    $get_ver('/assets/js/theme-form.js'),
    true
  );

  wp_localize_script(
    'evolution-fitness-form',
    'evolution_fitness_ajax',
    array(
      'ajax_url' => admin_url('admin-ajax.php'),
      'nonce'    => wp_create_nonce('evolution_fitness_nonce'),
    )
  );

  wp_enqueue_script(
    'evolution-fitness-animations',
    get_template_directory_uri() . '/assets/js/theme-animations.js',
    array('gsap-core', 'gsap-scrolltrigger'),
    $get_ver('/assets/js/theme-animations.js'),
    true
  );
}
add_action('wp_enqueue_scripts', 'evolution_fitness_scripts');

/**
 * AJAX Handler: Book Consultation Form
 */
function evolution_fitness_ajax_book_consultation()
{
  check_ajax_referer('evolution_fitness_nonce', 'nonce');

  $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
  $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
  $goal = isset($_POST['goal']) ? sanitize_text_field(wp_unslash($_POST['goal'])) : '';
  $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';

  if (empty($name) || empty($phone) || empty($goal)) {
    wp_send_json_error(array('message' => esc_html__('Please fill out all required fields.', 'evolution-fitness')));
  }

  $saved = evolution_fitness_store_submission('consultation', array(
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'goal' => $goal,
  ));

  // Staging environment / Lead capture hook goes here
  // e.g. wp_mail( get_option('admin_email'), 'New Lead Gen', "Name: $name\nPhone: $phone\nGoal: $goal" );

  if (!$saved) {
    wp_send_json_error(array('message' => esc_html__('Could not save your lead. Please try again.', 'evolution-fitness')));
  }

  wp_send_json_success(array(
    'name' => $name,
    'phone' => $phone,
    'goal' => $goal,
    'submission_id' => $saved,
    'message' => esc_html__('Booked! 🎉', 'evolution-fitness')
  ));
}
add_action('wp_ajax_book_consultation', 'evolution_fitness_ajax_book_consultation');
add_action('wp_ajax_nopriv_book_consultation', 'evolution_fitness_ajax_book_consultation');

/**
 * AJAX Handler: AI Assessment Calculator
 */
function evolution_fitness_ajax_ai_assessment()
{
  check_ajax_referer('evolution_fitness_nonce', 'nonce');

  $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
  $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
  $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
  $gender = isset($_POST['gender']) ? sanitize_text_field(wp_unslash($_POST['gender'])) : '';
  $age = isset($_POST['age']) ? intval($_POST['age']) : 0;
  $height = isset($_POST['height']) ? floatval($_POST['height']) : 0;
  $weight = isset($_POST['weight']) ? floatval($_POST['weight']) : 0;
  $goal = isset($_POST['goal']) ? sanitize_text_field(wp_unslash($_POST['goal'])) : 'general';

  if (empty($name) || empty($email) || empty($phone) || empty($height) || empty($weight) || empty($goal)) {
    wp_send_json_error(array('message' => esc_html__('Please fill out all required fields.', 'evolution-fitness')));
  }

  // Calculate BMI
  $h_m = $height / 100;
  $bmi = $weight / ($h_m * $h_m);
  $bmi_round = round($bmi, 1);

  // Categories
  $category = '';
  $color_class = '';
  if ($bmi < 18.5) {
    $category = esc_html__('Underweight', 'evolution-fitness');
    $color_class = 'text-blue-400';
  } elseif ($bmi < 25) {
    $category = esc_html__('Healthy Weight', 'evolution-fitness');
    $color_class = 'text-primary';
  } elseif ($bmi < 30) {
    $category = esc_html__('Overweight', 'evolution-fitness');
    $color_class = 'text-yellow-400';
  } else {
    $category = esc_html__('Obese', 'evolution-fitness');
    $color_class = 'text-red-400';
  }

  $bmi_percent = min(max((($bmi_round - 10) / 30) * 100, 0), 100);

  // Custom workouts & memberships mappings
  $plans = array(
    'weight-loss' => array(
      'workout' => esc_html__('HIIT Cardio + Metabolic Conditioning (5 days/week)', 'evolution-fitness'),
      'membership' => esc_html__('Premium Plan — includes group classes + nutrition guidance', 'evolution-fitness'),
      'schedule' => array('Mon: HIIT Cardio 45min', 'Tue: Strength Circuit', 'Wed: Zumba + Core', 'Thu: Treadmill Intervals', 'Fri: Full Body HIIT', 'Sat: Yoga Recovery', 'Sun: Rest'),
    ),
    'muscle-gain' => array(
      'workout' => esc_html__('Progressive Overload Strength Training (5 days/week)', 'evolution-fitness'),
      'membership' => esc_html__('Elite Plan — includes personal training sessions', 'evolution-fitness'),
      'schedule' => array('Mon: Chest + Triceps', 'Tue: Back + Biceps', 'Wed: Legs + Glutes', 'Thu: Shoulders + Arms', 'Fri: Full Body Compound', 'Sat: Active Recovery', 'Sun: Rest'),
    ),
    'strength' => array(
      'workout' => esc_html__('Powerlifting-style Strength Program (4 days/week)', 'evolution-fitness'),
      'membership' => esc_html__('Premium Plan — includes equipment access + coaching', 'evolution-fitness'),
      'schedule' => array('Mon: Squat Focus', 'Wed: Bench Press Focus', 'Fri: Deadlift Focus', 'Sat: Accessory Work', 'Rest days: Tue, Thu, Sun'),
    ),
    'yoga' => array(
      'workout' => esc_html__('Yoga Flow + Flexibility Training (6 days/week)', 'evolution-fitness'),
      'membership' => esc_html__('Starter Plan — yoga classes included', 'evolution-fitness'),
      'schedule' => array('Mon: Hatha Yoga', 'Tue: Vinyasa Flow', 'Wed: Yin Yoga', 'Thu: Power Yoga', 'Fri: Meditation + Pranayama', 'Sat: Full Flow', 'Sun: Rest'),
    ),
    'zumba' => array(
      'workout' => esc_html__('Zumba + Dance Fitness (5 days/week)', 'evolution-fitness'),
      'membership' => esc_html__('Starter Plan — group classes included', 'evolution-fitness'),
      'schedule' => array('Mon: Zumba 60min', 'Tue: Zumba Toning', 'Wed: Rest', 'Thu: Zumba + Core', 'Fri: Zumba Party', 'Sat: Dance Fitness', 'Sun: Rest'),
    ),
    'general' => array(
      'workout' => esc_html__('Full Body Functional Fitness (4 days/week)', 'evolution-fitness'),
      'membership' => esc_html__('Starter Plan — gym access + 2 group classes/week', 'evolution-fitness'),
      'schedule' => array('Mon: Full Body Strength', 'Tue: Cardio + Core', 'Thu: Functional Training', 'Fri: Group Class + Stretch', 'Rest days: Wed, Sat, Sun'),
    ),
  );

  $p = isset($plans[$goal]) ? $plans[$goal] : $plans['general'];

  $saved = evolution_fitness_store_submission('ai_assessment', array(
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'gender' => $gender,
    'age' => $age,
    'height' => $height,
    'weight' => $weight,
    'goal' => $goal,
    'bmi' => $bmi_round,
    'category' => $category,
    'workout_plan' => $p['workout'],
    'membership_plan' => $p['membership'],
  ));

  if (!$saved) {
    wp_send_json_error(array('message' => esc_html__('Your assessment could not be saved. Please try again.', 'evolution-fitness')));
  }

  wp_send_json_success(array(
    'name' => $name,
    'email' => $email,
    'bmi' => $bmi_round,
    'bmi_percent' => $bmi_percent,
    'category' => $category,
    'category_color' => $color_class,
    'workout_plan' => $p['workout'],
    'membership_plan' => $p['membership'],
    'schedule' => $p['schedule'],
    'submission_id' => $saved,
  ));
}
add_action('wp_ajax_ai_assessment', 'evolution_fitness_ajax_ai_assessment');
add_action('wp_ajax_nopriv_ai_assessment', 'evolution_fitness_ajax_ai_assessment');

/**
 * Provide a safe posts page link and ensure /blog URL serves the posts archive.
 */
function evolution_fitness_get_posts_page_link()
{
  $posts_page_id = get_option('page_for_posts');
  if ($posts_page_id) {
    $post = get_post($posts_page_id);
    if ($post && 'page' === get_post_type($post)) {
      return get_permalink($posts_page_id);
    }
  }

  // Fallback to a canonical /blog URL
  return home_url('/blog/');
}

// Add rewrite rule so /blog serves the posts archive even if no "posts page" is set
function evolution_fitness_add_blog_rewrite()
{
  add_rewrite_rule('^blog/?$', 'index.php?evolution_blog=1', 'top');
}
add_action('init', 'evolution_fitness_add_blog_rewrite');

// Register custom query var
function evolution_fitness_query_vars($vars)
{
  $vars[] = 'evolution_blog';
  return $vars;
}
add_filter('query_vars', 'evolution_fitness_query_vars');

// Convert the custom query var into a posts archive main query
function evolution_fitness_pre_get_posts($query)
{
  if (is_admin()) {
    return;
  }

  if ($query->is_main_query() && intval(get_query_var('evolution_blog')) === 1) {
    // Make it behave like the blog posts index
    $query->set('post_type', 'post');
    $query->set('posts_per_page', get_option('posts_per_page'));
    // Flags used by template loader
    $query->is_home = true;
    $query->is_singular = false;
    $query->is_archive = false;
  }
}
add_action('pre_get_posts', 'evolution_fitness_pre_get_posts');

// Flush rewrite rules on theme activation so the /blog rule becomes active
function evolution_fitness_flush_rewrite_on_activation()
{
  evolution_fitness_add_blog_rewrite();
  flush_rewrite_rules();
}
add_action('after_switch_theme', 'evolution_fitness_flush_rewrite_on_activation');

/**
 * Custom WordPress Login Logo
 */
function evolution_fitness_login_logo()
{
  // Replace the URL inside url() with your actual uploaded logo path
  // $logo_url = get_template_directory_uri() . '/uploads/2026/07/evolution-fitness-3.png'; 
  // 
?>
  <style type="text/css">
    #login h1 a,
    .login h1 a {
      background-image: url('http://staging.one2onetaxi.com/wp-content/uploads/2026/07/evolution-fitness-3.png');
      height: 80px;
      /* Adjust height to fit your logo aspect ratio */
      width: 320px;
      /* Adjust width to match your logo aspect ratio */
      background-size: contain;
      background-repeat: no-repeat;
      padding-bottom: 20px;
    }
  </style>
<?php
}
add_action('login_enqueue_scripts', 'evolution_fitness_login_logo');

/**
 * Change Login Logo Link URL to Homepage
 */
function evolution_fitness_login_logo_url()
{
  return home_url();
}
add_action('login_headerurl', 'evolution_fitness_login_logo_url');

/**
 * Declare WooCommerce Support
 */
// function evolution_fitness_woocommerce_support() {
//     add_theme_support( 'woocommerce' );
    
    // Optional: Enable product gallery features like zoom, lightbox, and slider
//     add_theme_support( 'wc-product-gallery-zoom' );
//     add_theme_support( 'wc-product-gallery-lightbox' );
//     add_theme_support( 'wc-product-gallery-slider' );
// }
// add_action( 'after_setup_theme', 'evolution_fitness_woocommerce_support' );

/**
 * Unhook default WooCommerce structural elements
 */
// remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
// remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

add_theme_support('woocommerce');
add_filter('woocommerce_enqueue_styles', '__return_empty_array');
/**
 * Remove product meta (Category, SKU, Tags)
 */
// remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);

/**
 * Remove product tabs (Description, Reviews, etc.)
 */
// remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);

/**
 * Remove product rating above title
 */
// remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);

/**
 * Remove related products
 */
// remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);

add_action('wp', function () {

  // Rating
  remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);

  // Meta (Category, SKU, Tags)
  remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);

  // Product tabs
  remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);

  // Related Products
  remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);

  // Upsells
  remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);
});
