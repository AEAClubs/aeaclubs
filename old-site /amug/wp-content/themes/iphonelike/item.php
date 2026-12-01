<div class="post-header">
    <div class="post-date"><span class="day"><?php the_time(__('j', 'default')) ?></span><br /><span><?php the_time(__('M y', 'default')) ?></span></div>
    <div class="post-title">
		<?php if (is_page() || is_single()) { ?>
			<h2><?php the_title(); ?></h2>
		<?php } else { ?>
			<h2><a href="<?php the_permalink() ?>" title="<?php _e('Permanent Link to', 'default'); ?> <?php the_title_attribute(); ?>"><?php the_title(); ?></a></h2>
		<?php } ?>
	</div>
	<div class="clear"></div>
</div>
<div class="post-info">
    <div class="author"><img src="<?php echo get_bloginfo('template_url'); ?>/images/author-icon.png" />&nbsp;&nbsp;<?php _e('Posted by '); ?><?php the_author() ?></div>
    <div class="comments-num"><img src="<?php echo get_bloginfo('template_url'); ?>/images/comment-icon.png" />&nbsp;&nbsp;<a href="<?php comments_link(); ?>"><?php comments_number( __( '0 comments', 'default' ), __( '1 comment', 'default' ), __( '% comments', 'default' ),  __( 'comments', 'default' )); ?></a></div>
    <div class="clear"></div>
</div>
<div class="post-content">
    <?php the_content(__('Read the rest of this entry &raquo;', 'default')); ?>
    <?php if(trim(wp_link_pages(array('echo'=>0))) != "") { ?>
        <div class="post-pages">
	        <?php wp_link_pages(array('before'=>'','after'=>'','link_before'=>'<span>','link_after'=>'</span>')); ?>
        </div>
    <?php } ?>
</div>
<div class="post-meta">
    <?php if($options['iphoneLike_categories_enabled']) { ?>
    <div class="post-category"><img src="<?php bloginfo('stylesheet_directory'); ?>/images/post-category.png" />&nbsp;&nbsp;<?php the_category(', ') ?></div>
    <?php } ?>
    <?php if($options['iphoneLike_categories_enabled']) { ?>
    <div class="post-tag"><?php the_tags('<img src="'.get_bloginfo('stylesheet_directory').'/images/post-tag.png" />&nbsp;&nbsp;', ', ', ''); ?></div>
    <?php } ?>
    <div class="clear"></div>
</div>
<div class="post-bottom">&nbsp;</div>