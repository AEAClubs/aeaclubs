<div id="menu">
    <ul>
        <li><a href="<?php bloginfo('url'); ?>">&nbsp;&nbsp;<img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.png" />&nbsp;&nbsp;</a></li>
        <?php echo remove_title_attribute(wp_list_pages('depth=1&echo=0&title_li=')); ?>
    </ul>
</div>