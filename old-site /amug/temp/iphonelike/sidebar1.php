<div class="static">
    <div id="search">
        <form action="<?php bloginfo('home'); ?>/" method="post" id="srch-frm">
            <input type="text" value="" name="s" id="s" />
        </form>
    </div>
    <!-- If you do not want the tabbed content then ... -->
	<!-- Place your start comment tag here -->
	<!--div class="sdtab_top"></div-->
	<div class="sdtab">
      <ul class="sdtabs">
      	<li id="poststab"><a href="#recentposts"><img src="<?php echo get_bloginfo('template_url'); ?>/images/favorite.png" /></a></li>
      	<li id="commentstab"><a href="#recentcomments"><img src="<?php echo get_bloginfo('template_url'); ?>/images/comments.png" /></a></li>
      	<li id="tagstab"><a href="#tags"><img src="<?php echo get_bloginfo('template_url'); ?>/images/tags.png" /></a></li>
      	<li id="rsstab"><a href="#rss"><img src="<?php echo get_bloginfo('template_url'); ?>/images/rss.png" /></a></li>
      </ul>
      <div>
      	<span><a name="recentposts" id="recentposts"><?php _e('Recent Posts'); ?></a></span>
      	<ul><?php wp_get_archives('type=postbypost&limit=5'); ?></ul>
      </div>
      <div>
      	<span><a name="recentcomments" id="recentcomments"><?php _e('Recent Comments'); ?></a></span>
      	<ul><?php include (TEMPLATEPATH . "/recentcomments.php"); ?></ul>
      </div>
      <div>
      	<span><a name="tags" id="tags"><?php _e('Tags'); ?></a></span>
      	<p><?php wp_tag_cloud('smallest=8&largest=15&orderby=name'); ?></p>
      </div>
      <div>
      	<span><a name="rss" id="rss"><?php _e('Feed'); ?></a></span>
        <ul>
            <li><a href="<?php bloginfo('rss2_url'); ?>"><img src="<?php bloginfo('stylesheet_directory'); ?>/images/rss-icon.png" />&nbsp;&nbsp;&nbsp;<?php _e('Posts Feed'); ?></a></li>
            <li><a href="<?php bloginfo('comments_rss2_url'); ?>"><img src="<?php bloginfo('stylesheet_directory'); ?>/images/rss-icon.png" />&nbsp;&nbsp;&nbsp;<?php _e('Comments Feed'); ?></a></li>
        </ul>
      </div>
    </div>
</div>