<?php get_header(); ?>
    <main id="main">
        <section class="hero hero-section">
            <img class="hero-photo" src="<?php echo esc_url(slidr_asset("hero"),); ?>" alt="Assorted slider sandwiches" fetchpriority="high">
            <div class="wrap">
                <div class="hero-copy">
                    <h1><?php echo esc_html(slidr_option("hero_title", "Small buns. High standards."),); ?></h1>
                    <p><?php echo esc_html(slidr_option(
                            "hero_copy",
                            "Bold, craveable sandwiches made with high quality ingredients and uncompromising flavor.",
                        ),); ?>
                    </p>
                    <div class="actions">
                        <a class="btn" href="<?php echo esc_url(slidr_option("delivery_url") ?: slidr_shop(),); ?>">Order delivery</a>
                        <a class="btn outline" href="<?php echo esc_url(slidr_option("pickup_url") ?: slidr_shop(),); ?>">Pickup</a>
                    </div>
                    <p><small>Serving <?php echo esc_html(slidr_option("service_area", "Old Bridge, NJ and nearby areas"),); ?></small></p>
                </div>
            </div>
        </section>

        <div class="wrappaper-texture features features-section torn-edge torn-edge-top section-cream">
            <?php foreach (
            [
                "Real ingredients" => ["Thoughtfully selected ingredients", "real-ingredients.gif",],
                "Bold flavors" => ["Classic favorites with a SLIDR twist", "bold-flavors.gif",],
                "Mix and match" => ["Build your own sandwich box", "build-your-own.gif",],
                "Nationwide shipping" => ["Frozen sliders coming soon", "frozen-sliders.gif",],
            ]
            as $title => [$copy, $icon]) { ?>
                <div class="custom-media-box">
                    <?php if ($icon) { ?><img class="feature-icon" src="<?php echo esc_url(slidr_asset($icon)); ?>" alt="<?php echo esc_html($title); ?>"><?php } ?>
    
                    <div class="custom-text-content">
                        <strong><?php echo esc_html($title,); ?></strong>
                        <p><?php echo esc_html($copy,); ?></p>
                    </div>
                </div>
            <?php } ?>
        </div>

        <section class="section center torn-edge torn-edge-top" id="menu">
            <div class="wrap">
                <div class="eyebrow">Explore the menu</div>
                <h2>Our signature sliders</h2>
                <div class="tiles">
                    <?php 
                    $args = array(
                        'featured' => true,
                        'limit'    => 4, // Use -1 for all featured products
                        'status'   => 'publish',
                    );

                    $featured_products = wc_get_products( $args );

                    // foreach (
                    //     [
                    //         "burgers" => "Burgers",
                    //         "parm" => "Chicken parm",
                    //         "pork" => "Pulled pork",
                    //         "sandwiches" => "Sandwiches",
                    //     ]
                    //     as $slug => $label
                    // ) 

                    foreach ( $featured_products as $product ) { ?>
                        <a class="tile" href="<?php echo get_permalink($product->get_id()); ?>">
                            <!-- <img loading="lazy" src="<?php echo esc_url(slidr_asset($product->get_image()),); ?>" alt="<?php echo esc_attr($product->get_name()); ?>"> -->
                             <?=$product->get_image();?>
                            <h3><?php echo esc_html($product->get_name()); ?> ›</h3>
                        </a>
                    <?php } ?>
                </div>
                <a class="btn" href="<?php echo esc_url(
                    slidr_shop(),
                ); ?>">View full menu</a>
            </div>
        </section>
        <section class="section center torn-edge torn-edge-bottom" id="boxes">
            <div class="wrap">
                <div class="eyebrow">Why pick one?</div>
                <h2>Build your box</h2>
                <div class="boxes">
                    <?php foreach (
    [
        ["Trio", "3 sliders", '$11.49'],
        ["Six Pack", "6 sliders", '$21.99'],
        ["Dirty Dozen", "12 sliders", '$41.99'],
    ]
    as $box
) { ?><article class="box-item"><h3><?php echo esc_html(
    $box[0],
); ?></h3><p><?php echo esc_html($box[1]); ?></p><strong><?php echo esc_html(
    $box[2],
); ?></strong><p><a class="btn" href="<?php echo esc_url(
    slidr_category("slider-boxes"),
); ?>">Explore boxes</a></p></article><?php } ?></div></div></section>

<?php
$homepage_reviews=slidr_homepage_reviews(6);
$google_reviews_url=slidr_option('google_reviews_url');
$yelp_reviews_url=slidr_option('yelp_reviews_url');
if($homepage_reviews || $google_reviews_url || $yelp_reviews_url){
 $rating_total=0;
 $rated_reviews=0;
 foreach($homepage_reviews as $review){
  $rating=(int)get_comment_meta($review->comment_ID,'rating',true);
  if($rating){$rating_total+=$rating;$rated_reviews++;}
 }
 $average=$rated_reviews ? $rating_total/$rated_reviews : 0;
 ?>
<section class="section reviews-section" id="reviews" aria-labelledby="reviews-title">
 <div class="wrap">
  <div class="reviews-heading">
   <div>
    <div class="eyebrow">Made for happy mouths</div>
    <h2 id="reviews-title">What people are saying</h2>
   </div>
   <?php if($rated_reviews){ ?>
   <div class="reviews-summary" aria-label="<?php echo esc_attr(sprintf('Average rating %.1f out of 5 from %d featured reviews',$average,$rated_reviews)); ?>">
    <span class="review-stars" aria-hidden="true">★★★★★</span>
    <strong><?php echo esc_html(number_format_i18n($average,1)); ?> out of 5</strong>
    <span>from recent product reviews</span>
   </div>
   <?php } ?>
  </div>
  <?php if($homepage_reviews){ ?>
  <div class="reviews-grid">
   <?php foreach($homepage_reviews as $review){
    $rating=max(1,min(5,(int)get_comment_meta($review->comment_ID,'rating',true)));
    $product=get_post($review->comment_post_ID);
    $reviewer=$review->comment_author ?: __('Verified guest','slidr');
    ?>
   <article class="review-card">
    <div class="review-stars" aria-label="<?php echo esc_attr(sprintf('%d out of 5 stars',$rating)); ?>"><span aria-hidden="true"><?php echo esc_html(str_repeat('★',$rating)); ?></span><span class="review-stars-empty" aria-hidden="true"><?php echo esc_html(str_repeat('★',5-$rating)); ?></span></div>
    <blockquote><?php echo esc_html(wp_trim_words(wp_strip_all_tags($review->comment_content),32,'…')); ?></blockquote>
    <footer>
     <strong><?php echo esc_html($reviewer); ?></strong>
     <?php if($product){ ?><a href="<?php echo esc_url(get_permalink($product)); ?>"><?php echo esc_html(get_the_title($product)); ?></a><?php } ?>
     <span>SLIDR product review</span>
    </footer>
   </article>
   <?php } ?>
  </div>
  <?php } ?>
  <?php if($google_reviews_url || $yelp_reviews_url){ ?>
  <div class="review-platforms" aria-label="More customer reviews">
   <span>Find more reviews on</span>
   <?php if($google_reviews_url){ ?><a class="review-platform" href="<?php echo esc_url($google_reviews_url); ?>" target="_blank" rel="noopener noreferrer">Google <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a><?php } ?>
   <?php if($yelp_reviews_url){ ?><a class="review-platform" href="<?php echo esc_url($yelp_reviews_url); ?>" target="_blank" rel="noopener noreferrer">Yelp <span aria-hidden="true">↗</span><span class="screen-reader-text"> (opens in a new tab)</span></a><?php } ?>
  </div>
  <?php } ?>
 </div>
</section>
<?php } ?>

<section class="section ingredients" id="story">
    <div class="wrap split">
        <div>
            <h2>Clean ingredients. Incredible sliders.</h2>
            <p>We keep it simple: real meats, quality cheese, fresh toppings and signature sauces made in-house. Great food starts with better ingredients.</p>
        </div>

        <div class="ingredients-text paper-texture">
            <ul>
                <li>No Artificial Flavors</li>
                <li>No Artificial Preservatives</li>
                <li>High Quality Meats</li>
                <li>Real Cheeses</li>
                <li>House-made Sauces</li>
            </ul>
        </div>
    </div>
</section>

<section class="section frozen" id="frozen">
    <div class="wrap split">
        <img loading="lazy" src="<?php echo esc_url(
    slidr_asset("frozen"),
); ?>" alt="Concept packaging for frozen SLIDR cheeseburgers">
        <div>
            <div class="eyebrow">Coming soon</div>
            <h2>SLIDRs nationwide</h2>
            <p>Our goal: your favorite sliders, delivered to your freezer. The same great flavor, ready whenever you are.</p>
            <a class="btn" href="<?php echo esc_url(
    slidr_option("waitlist_url") ?: home_url("/#waitlist"),
); ?>">Join the waitlist</a>
        </div>
    </div>
</section>
<section class="section waitlist" id="waitlist"><div class="wrap split"><div><div class="eyebrow">Be first in line</div><h2>Join the SLIDR waitlist</h2><p>Tell us what you want to hear about. We’ll let you know when ordering opens and when nationwide frozen shipping is available.</p></div><div><?php
$waitlist_status = isset($_GET["waitlist"])
    ? sanitize_key(wp_unslash($_GET["waitlist"]))
    : "";
$waitlist_messages = [
    "joined" => ["success", "You’re on the list! We’ll keep you posted."],
    "updated" => ["success", "Your waitlist preferences have been updated."],
    "email" => ["error", "Please enter a valid email address."],
    "preferences" => ["error", "Choose at least one update and accept the consent checkbox."],
    "invalid" => ["error", "Your form session expired. Please try again."],
    "error" => ["error", "We couldn’t save your signup. Please try again."],
];
if (isset($waitlist_messages[$waitlist_status])) {
    [$notice_type, $notice_text] = $waitlist_messages[$waitlist_status];
    ?><div class="waitlist-notice <?php echo esc_attr(
        $notice_type,
    ); ?>" role="<?php echo $notice_type === "error"
    ? "alert"
    : "status"; ?>"><?php echo esc_html($notice_text); ?></div><?php
}
?><form class="waitlist-form" action="<?php echo esc_url(
    admin_url("admin-post.php"),
); ?>" method="post">
<input type="hidden" name="action" value="slidr_waitlist_signup">
<?php wp_nonce_field("slidr_waitlist_signup", "slidr_waitlist_nonce"); ?>
<p class="waitlist-honeypot" aria-hidden="true"><label>Company<input type="text" name="company" tabindex="-1" autocomplete="off"></label></p>
<p><label for="waitlist-name">Name <span>(optional)</span></label><input id="waitlist-name" name="name" type="text" autocomplete="name"></p>
<p><label for="waitlist-email">Email address</label><input id="waitlist-email" name="email" type="email" autocomplete="email" required></p>
<fieldset><legend>Keep me updated about</legend>
<label><input type="checkbox" name="interests[]" value="orders" checked> Ordering and local pickup</label>
<label><input type="checkbox" name="interests[]" value="shipping" checked> Nationwide frozen shipping</label>
</fieldset>
<p><label class="waitlist-consent"><input type="checkbox" name="consent" value="1" required> I agree to receive the selected email updates from SLIDR.</label></p>
<button class="btn" type="submit">Join the waitlist</button>
</form></div></div></section><?php while (
    have_posts()
) {
    the_post();
    if (
        trim(get_the_content())
    ) { ?><div class="wrap content"><?php the_content(); ?></div><?php }
} ?></main><?php get_footer();
?>
