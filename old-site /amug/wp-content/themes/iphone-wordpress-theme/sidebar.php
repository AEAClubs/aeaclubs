

<!-- begin sidebar -->

<div id='menu-left'>



	<?php if ( !function_exists('dynamic_sidebar')

        || !dynamic_sidebar() ) : ?>





<div class='ad200'>

Insert Your Adsense Code here...
</div>



<ul>

	<?php wp_list_pages('title_li=<h2>Main Menu</h2>'); ?>



</ul>









<h2><?php _e('Categories'); ?></h2>

<ul>

 <li id="categories">

	<ul>

	<?php wp_list_cats(); ?>

	</ul>

 </li>









 <li id="archives"><h2><?php _e('Monthly Archives'); ?></h2>



 	<ul>

	 <?php wp_get_archives('type=monthly'); ?>

 	</ul>

 </li>



<div class='ad200'>

Insert Your Adsense Code here...

</div>





	<?php get_links_list(); ?>



</ul>



<ul>

 <li id="meta"><h2><?php _e('Meta'); ?></h2>



 	<ul>

		<?php wp_register(); ?>

		<li><?php wp_loginout(); ?></li>

		<li><a href="feed:<?php bloginfo('rss2_url'); ?>" title="<?php _e('Syndicate this site using RSS'); ?>"><?php _e('<abbr title="Really Simple Syndication">RSS</abbr>'); ?></a></li>

		<li><a href="feed:<?php bloginfo('comments_rss2_url'); ?>" title="<?php _e('The latest comments to all posts in RSS'); ?>"><?php _e('Comments <abbr title="Really Simple Syndication">RSS</abbr>'); ?></a></li>

		<li><a href="http://validator.w3.org/check/referer" title="<?php _e('This page validates as XHTML 1.0 Transitional'); ?>"><?php _e('Valid <abbr title="eXtensible HyperText Markup Language">XHTML</abbr>'); ?></a></li>

		<li><a href="http://gmpg.org/xfn/"><abbr title="XHTML Friends Network">XFN</abbr></a></li>

		<li><a href="http://wordpress.org/" title="<?php _e('Powered by WordPress, state-of-the-art semantic personal publishing platform.'); ?>"><abbr title="WordPress">wordpress</abbr></a></li>

		<?php wp_meta(); ?>

	</ul>

 </li>

</ul>



<?php endif; ?>

</div>



<!-- end sidebar -->

