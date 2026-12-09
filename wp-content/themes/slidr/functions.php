<?php
if (!defined('ABSPATH')) exit;
add_action('after_setup_theme', function(){
 add_theme_support('title-tag'); 
 add_theme_support('post-thumbnails'); 
 add_theme_support('custom-logo'); 
 add_theme_support('woocommerce'); 
 add_theme_support('wc-product-gallery-zoom'); 
 add_theme_support('wc-product-gallery-lightbox'); 
 add_theme_support('wc-product-gallery-slider'); 
 add_theme_support('html5',array('search-form','gallery','caption','style','script')); 
 register_nav_menus(array('primary'=>'Primary navigation'));
 register_nav_menus(array('product-category-menu'=>'Product Category menu'));
});
add_action('wp_enqueue_scripts',function(){
 $version=wp_get_theme()->get('Version');
 wp_enqueue_style('slidr',get_stylesheet_uri(),array(),$version);
 wp_enqueue_script('slidr',get_template_directory_uri().'/assets/site.js',array(),$version,true);
});
add_action('wp_enqueue_scripts',function(){if(function_exists('WC')) wp_enqueue_script('wc-cart-fragments');},20);
function slidr_shop(){return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/#menu');}
function slidr_category($slug){if(taxonomy_exists('product_cat')){$term=get_term_by('slug',$slug,'product_cat');if($term){$url=get_term_link($term);if(!is_wp_error($url))return $url;}}return slidr_shop();}

// Header cart icon and count. WooCommerce refreshes this fragment after AJAX cart changes.
function slidr_cart_link(){
 $count=WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
 $label=$count ? sprintf(_n('Cart, %d item','Cart, %d items',$count,'slidr'),$count) : __('Cart','slidr');
 ?>
 <a class="header-icon-link slidr-cart-link" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="<?php echo esc_attr($label); ?>" title="<?php echo esc_attr($label); ?>">
  <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 3h2l2.4 11.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.6L21 7H6M10 21a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm9 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/></svg>
  <?php if($count){ ?><span class="slidr-cart-count" aria-hidden="true"><?php echo esc_html($count); ?></span><?php } ?>
  <span class="header-link-label"><?php esc_html_e('Cart','slidr'); ?></span>
 </a>
 <?php
}

function add_product_category_subnav() {
    $active_category_ids = array();

    if ( is_product_category() ) {
        $current_category = get_queried_object();
        if ( $current_category instanceof WP_Term ) {
            $active_category_ids[] = (int) $current_category->term_id;
            $active_category_ids   = array_merge(
                $active_category_ids,
                get_ancestors( $current_category->term_id, 'product_cat', 'taxonomy' )
            );
        }
    } elseif ( is_product() ) {
        $product_category_ids = wp_get_post_terms(
            get_queried_object_id(),
            'product_cat',
            array( 'fields' => 'ids' )
        );

        if ( ! is_wp_error( $product_category_ids ) ) {
            foreach ( $product_category_ids as $product_category_id ) {
                $active_category_ids[] = (int) $product_category_id;
                $active_category_ids   = array_merge(
                    $active_category_ids,
                    get_ancestors( $product_category_id, 'product_cat', 'taxonomy' )
                );
            }
        }
    }

    $active_category_ids = array_unique( array_map( 'intval', $active_category_ids ) );

    $categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'parent'     => 0, // Remove this line if you want subcategories included too
    ) );

    if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
        echo '<div _ngcontent-ng-c1932453128="" class="our-menu-header"><a class="menu-header" href="' . esc_url(slidr_shop()) . '">Our Menu</a></div>';
        echo '<nav class="product-cat-subnav" aria-label="Product Categories"><ul>';
        foreach ( $categories as $category ) {
            $term_link = get_term_link( $category );
            $is_active = in_array( (int) $category->term_id, $active_category_ids, true );
            $class     = $is_active ? ' class="active"' : '';
            $current   = $is_active ? ' aria-current="page"' : '';
            echo '<li><a' . $class . $current . ' href="' . esc_url( $term_link ) . '">' . esc_html( $category->name ) . '</a></li>';
        }
        echo '</ul></nav>';
    }
}

// Add the store actions to the primary menu so desktop and mobile use one menu.
add_filter('wp_nav_menu_items',function($items,$args){
 if(empty($args->theme_location) || $args->theme_location!=='primary') return $items;

 if(function_exists('wc_get_page_permalink')){
  $label=is_user_logged_in() ? __('My account','slidr') : __('Sign in or join','slidr');
  $items.='<li class="menu-item menu-item-account"><a class="header-icon-link" href="'.esc_url(wc_get_page_permalink('myaccount')).'" aria-label="'.esc_attr($label).'" title="'.esc_attr($label).'"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm9 10a9 9 0 0 0-18 0"/></svg><span class="header-link-label">'.esc_html($label).'</span></a></li>';
 }

 if(function_exists('wc_get_cart_url')){
  ob_start();
  slidr_cart_link();
  $items.='<li class="menu-item menu-item-cart">'.ob_get_clean().'</li>';
 }

 $items.='<li class="menu-item menu-item-order"><a class="btn" href="'.esc_url(slidr_shop()).'">'.esc_html__('Order now','slidr').'</a></li>';
 return $items;
},10,2);

add_filter('woocommerce_add_to_cart_fragments',function($fragments){
 ob_start();
 slidr_cart_link();
 $fragments['a.slidr-cart-link']=ob_get_clean();
 return $fragments;
});

// Give every product in the shop menu a clear link to its detail page.
add_action('woocommerce_after_shop_loop_item',function(){
 if(!is_shop()) return;
 global $product;
 if(!$product) return;
 echo '<a class="button slidr-read-more" href="'.esc_url($product->get_permalink()).'">'.esc_html__('Read more','slidr').'</a>';
},15);

function slidr_asset($name){return get_template_directory_uri().'/assets/'.$name;}
add_action('customize_register',function($c){$c->add_section('slidr_home',array('title'=>'SLIDR homepage'));foreach(array('hero_title'=>'Small buns. High standards.','hero_copy'=>'Bold, craveable sandwiches made with high quality ingredients and uncompromising flavor.','service_area'=>'Old Bridge, NJ and nearby areas','delivery_url'=>'','google_reviews_url'=>'','yelp_reviews_url'=>'') as $key=>$default){$url=substr($key,-4)==='_url';$c->add_setting('slidr_'.$key,array('default'=>$default,'sanitize_callback'=>$url?'esc_url_raw':'sanitize_text_field'));$c->add_control('slidr_'.$key,array('section'=>'slidr_home','label'=>ucwords(str_replace('_',' ',$key)),'type'=>$url?'url':'text'));}});
function slidr_option($key,$default=''){return get_theme_mod('slidr_'.$key,$default);}

// Approved WooCommerce reviews used by the homepage social-proof section.
function slidr_homepage_reviews($limit=6){
 $reviews=get_comments(array(
  'status'=>'approve',
  'post_type'=>'product',
  'type'=>'review',
  'number'=>absint($limit),
  'meta_key'=>'rating',
  'orderby'=>'comment_date_gmt',
  'order'=>'DESC',
  'post_status'=>'publish',
  'no_found_rows'=>true,
  'update_comment_meta_cache'=>true,
  'update_comment_post_cache'=>true,
  'meta_query'=>array(array('key'=>'rating','value'=>0,'compare'=>'>','type'=>'NUMERIC')),
 ));
 return apply_filters('slidr_homepage_reviews',$reviews,$limit);
}

// Keep the public homepage and its waitlist available while WooCommerce is in coming-soon mode.
add_filter('woocommerce_coming_soon_exclude',function($exclude){
 return $exclude || is_front_page() || (function_exists('is_account_page') && is_account_page());
});

// Store waitlist signups in WordPress so they can be managed from the dashboard.
add_action('init',function(){
 register_post_type('slidr_waitlist',array(
  'labels'=>array(
   'name'=>'Waitlist',
   'singular_name'=>'Waitlist signup',
   'menu_name'=>'Waitlist',
   'all_items'=>'All signups',
   'add_new_item'=>'Add waitlist signup',
   'edit_item'=>'Edit waitlist signup',
  ),
  'public'=>false,
  'show_ui'=>true,
  'show_in_menu'=>true,
  'menu_icon'=>'dashicons-email-alt',
  'menu_position'=>56,
  'supports'=>array('title'),
  'show_in_rest'=>false,
  'can_export'=>true,
 ));
});

function slidr_waitlist_redirect($status){
 $url=add_query_arg('waitlist',$status,home_url('/'));
 wp_safe_redirect($url.'#waitlist');
 exit;
}

function slidr_process_waitlist_signup(){
 $nonce=isset($_POST['slidr_waitlist_nonce']) ? sanitize_text_field(wp_unslash($_POST['slidr_waitlist_nonce'])) : '';
 if(!wp_verify_nonce($nonce,'slidr_waitlist_signup')) slidr_waitlist_redirect('invalid');
 if(!empty($_POST['company'])) slidr_waitlist_redirect('joined');

 $email=isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
 $name=isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
 $requested=isset($_POST['interests']) ? (array)wp_unslash($_POST['interests']) : array();
 $interests=array_values(array_intersect(array('orders','shipping'),array_map('sanitize_key',$requested)));

 if(!is_email($email)) slidr_waitlist_redirect('email');
 if(empty($interests) || empty($_POST['consent'])) slidr_waitlist_redirect('preferences');

 $existing=get_posts(array(
  'post_type'=>'slidr_waitlist',
  'post_status'=>'any',
  'numberposts'=>1,
  'fields'=>'ids',
  'meta_key'=>'_slidr_waitlist_email',
  'meta_value'=>$email,
 ));

 $post_id=$existing ? (int)$existing[0] : wp_insert_post(array(
  'post_type'=>'slidr_waitlist',
  'post_status'=>'publish',
  'post_title'=>$email,
 ),true);
 if(is_wp_error($post_id) || !$post_id) slidr_waitlist_redirect('error');

 $saved=(array)get_post_meta($post_id,'_slidr_waitlist_interests',true);
 update_post_meta($post_id,'_slidr_waitlist_email',$email);
 update_post_meta($post_id,'_slidr_waitlist_name',$name);
 update_post_meta($post_id,'_slidr_waitlist_interests',array_values(array_unique(array_merge($saved,$interests))));
 update_post_meta($post_id,'_slidr_waitlist_consent_at',current_time('mysql',true));
 slidr_waitlist_redirect($existing ? 'updated' : 'joined');
}
add_action('admin_post_nopriv_slidr_waitlist_signup','slidr_process_waitlist_signup');
add_action('admin_post_slidr_waitlist_signup','slidr_process_waitlist_signup');

add_filter('manage_slidr_waitlist_posts_columns',function($columns){
 return array(
  'cb'=>$columns['cb'],
  'title'=>'Email',
  'slidr_name'=>'Name',
  'slidr_interests'=>'Updates requested',
  'date'=>$columns['date'],
 );
});
add_action('manage_slidr_waitlist_posts_custom_column',function($column,$post_id){
 if($column==='slidr_name') echo esc_html(get_post_meta($post_id,'_slidr_waitlist_name',true) ?: '—');
 if($column==='slidr_interests'){
  $labels=array('orders'=>'Ordering','shipping'=>'Nationwide shipping');
  $values=(array)get_post_meta($post_id,'_slidr_waitlist_interests',true);
  echo esc_html(implode(', ',array_intersect_key($labels,array_flip($values))) ?: '—');
 }
},10,2);

// Rewards Club: customer accounts, points earning, and account-area activity.
add_filter('option_woocommerce_enable_myaccount_registration',function(){return 'yes';});
add_filter('option_woocommerce_enable_signup_and_login_from_checkout',function(){return 'yes';});
add_filter('option_woocommerce_enable_checkout_login_reminder',function(){return 'yes';});

add_action('init',function(){
 if(!function_exists('wc_get_page_id')) return;
 $page_id=wc_get_page_id('myaccount');
 if($page_id>0 && get_post_status($page_id)==='publish') return;
 $existing=get_page_by_path('my-account');
 $page_id=$existing ? $existing->ID : wp_insert_post(array(
  'post_title'=>'My account',
  'post_name'=>'my-account',
  'post_status'=>'publish',
  'post_type'=>'page',
  'post_content'=>'[woocommerce_my_account]',
 ));
 if($page_id && !is_wp_error($page_id)) update_option('woocommerce_myaccount_page_id',(int)$page_id);
},20);

function slidr_rewards_points_for_order($order){
 return max(0,(int)floor((float)$order->get_total()));
}

function slidr_award_order_points($order_id){
 $order=wc_get_order($order_id);
 if(!$order || $order->get_meta('_slidr_rewards_awarded',true)) return;
 $user_id=$order->get_customer_id();
 $points=slidr_rewards_points_for_order($order);
 if(!$user_id || !$points) return;

 $balance=(int)get_user_meta($user_id,'_slidr_rewards_balance',true);
 $activity=(array)get_user_meta($user_id,'_slidr_rewards_activity',true);
 $activity[]=array('type'=>'earned','points'=>$points,'order_id'=>$order->get_id(),'date'=>current_time('mysql',true));
 update_user_meta($user_id,'_slidr_rewards_balance',$balance+$points);
 update_user_meta($user_id,'_slidr_rewards_activity',array_slice($activity,-100));
 $order->update_meta_data('_slidr_rewards_awarded',$points);
 $order->save();
 $order->add_order_note(sprintf('Awarded %d SLIDR Rewards points.',$points));
}
add_action('woocommerce_payment_complete','slidr_award_order_points');
add_action('woocommerce_order_status_completed','slidr_award_order_points');

add_action('init',function(){add_rewrite_endpoint('rewards',EP_ROOT|EP_PAGES);});
add_action('after_switch_theme',function(){flush_rewrite_rules();});

add_filter('woocommerce_account_menu_items',function($items){
 $logout=isset($items['customer-logout'])?$items['customer-logout']:null;
 unset($items['customer-logout']);
 $items['rewards']='Rewards Club';
 if($logout!==null) $items['customer-logout']=$logout;
 return $items;
});

function slidr_rewards_output(){
 $balance=(int)get_user_meta(get_current_user_id(),'_slidr_rewards_balance',true);
 $activity=array_reverse((array)get_user_meta(get_current_user_id(),'_slidr_rewards_activity',true));
 ?>
 <div class="rewards-summary"><span>Your balance</span><strong><?php echo esc_html(number_format_i18n($balance)); ?></strong><span>points</span></div>
 <h3>How points work</h3>
 <p>Earn 1 point for every whole dollar spent on a paid order. Points are added automatically after payment is completed.</p>
 <h3>Points activity</h3>
 <?php if(!$activity){ ?>
  <p>You haven’t earned points yet. Your rewards activity will appear here after your first purchase.</p>
 <?php }else{ ?>
  <table class="shop_table shop_table_responsive rewards-activity"><thead><tr><th>Date</th><th>Activity</th><th>Points</th></tr></thead><tbody>
  <?php if(!empty($activity[0])){ ?>
    <?php foreach(array_slice($activity,0,25) as $entry){
    $order_id=isset($entry['order_id'])?absint($entry['order_id']):0;
    $date=isset($entry['date'])?get_date_from_gmt($entry['date'],get_option('date_format')):'';
    ?><tr>
            <td data-title="Date"><?php echo esc_html($date); ?></td>
            <td data-title="Activity"><?php echo $order_id?'Order <a href="'.esc_url(wc_get_endpoint_url('view-order',$order_id,wc_get_page_permalink('myaccount'))).'">#'.esc_html($order_id).'</a>':'Rewards adjustment'; ?></td>
            <td data-title="Points">+<?php echo esc_html((int)$entry['points']); ?></td>
        </tr><?php
    } 
  } ?>
  <?php if(empty($activity[0])){ ?>
    <tr>
        <td colspan="3">No activity found.</td>
    </tr>
  <?php } ?>
  </tbody></table>
 <?php }
}
add_action('woocommerce_account_rewards_endpoint','slidr_rewards_output');

add_action('woocommerce_account_dashboard',function(){
 $balance=(int)get_user_meta(get_current_user_id(),'_slidr_rewards_balance',true);
 ?><div class="rewards-dashboard-card">
    <div>
        <strong><?php echo esc_html(number_format_i18n($balance)); ?></strong> Rewards points
    </div>
    <a class="button" href="<?php echo esc_url(wc_get_endpoint_url('rewards','',wc_get_page_permalink('myaccount'))); ?>">View rewards</a>
</div><?php
});

// Product reviews: accept feedback from guests and customers, but publish it only
// after a moderator has approved it in Products > Reviews (or Comments).
add_filter('option_woocommerce_enable_reviews',function(){return 'yes';});
add_filter('option_woocommerce_enable_review_rating',function(){return 'yes';});
add_filter('option_woocommerce_review_rating_required',function(){return 'yes';});
add_filter('option_woocommerce_review_rating_verification_required',function(){return 'no';});

add_filter('comments_open',function($open,$post_id){
 return get_post_type($post_id)==='product' ? true : $open;
},10,2);

// WordPress normally applies its global "users must be registered" setting to
// reviews too. Override that setting only while viewing or posting to a product.
add_filter('option_comment_registration',function($registration_required){
 $post_id=isset($_POST['comment_post_ID']) ? absint($_POST['comment_post_ID']) : get_queried_object_id();
 return $post_id && get_post_type($post_id)==='product' ? false : $registration_required;
});

add_filter('pre_comment_approved',function($approved,$commentdata){
 $post_id=isset($commentdata['comment_post_ID']) ? absint($commentdata['comment_post_ID']) : 0;
 if(!$post_id || get_post_type($post_id)!=='product' || current_user_can('moderate_comments')) return $approved;

 // Preserve validation failures and spam decisions made earlier in the pipeline.
 if(is_wp_error($approved) || $approved==='spam' || $approved==='trash') return $approved;
 return 0;
},99,2);

add_filter('woocommerce_product_review_comment_form_args',function($args){
 $args['label_submit']=__('Submit review','slidr');
 $args['comment_notes_before']='<p class="slidr-review-note">'.esc_html__('Reviews from guests and signed-in customers are welcome. Your review will appear after it has been approved.','slidr').'</p>';
 return $args;
});
