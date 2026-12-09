<!doctype html><html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo("charset"); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php wp_head(); ?>
    </head>

    <body <?php body_class(); ?>>
        <?php wp_body_open(); ?>
        <a class="skip" href="#main">Skip to content</a>

        <header class="header">
            <div class="wrap">
                <a class="brand" href="<?php echo esc_url(home_url("/")); ?>">
                    SLIDR
                    <small><span>&horbar;</span> SANDWICH CO. <span>&horbar;</span></small>
                </a>

                <button class="menu-toggle" aria-expanded="false" aria-controls="primary-nav">Menu</button>

                <nav class="nav" id="primary-nav" aria-label="Primary">
                    <?php if (has_nav_menu("primary")) {
                        wp_nav_menu(["theme_location" => "primary", "container" => false]);
                    } /* else {
                        ?><ul><?php foreach (
                        [
                            "Menu" => "menu",
                            "Slider boxes" => "boxes",
                            "Our story" => "story",
                            "Frozen" => "frozen",
                        ]
                        as $label => $id
                    ) { ?>
                        <li><a href="<?php echo esc_url(home_url("/#" . $id)); ?>">
                        <?php echo esc_html($label); ?></a></li>
                    <?php } ?></ul><?php
                    } */ 
                ?> 
                </nav> 
            </div>
        </header>
