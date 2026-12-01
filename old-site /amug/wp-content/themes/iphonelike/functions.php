<?php
error_reporting (E_ALL ^ E_NOTICE);

/* White Gold Options */
class iphoneLikeOptions {
	function getOptions() {
		$options = get_option('iphoneLike_options');
		if (!is_array($options)) {
					$options['iphoneLike_categories_enabled'] = true;
					$options['iphoneLike_tags_enabled'] = true;
					$options['iphoneLike_author_enabled'] = true;
					$options['iphoneLike_comments_num_enabled'] = true;
					update_option('iphoneLike_options', $options);
		}
		return $options;
	}
	function add() {
		if(isset($_POST['iphoneLike_save'])) {
			$options = iphoneLikeOptions::getOptions();

			if($_POST['iphoneLike_categories_enabled']) {
				$options['iphoneLike_categories_enabled'] = (bool)true;
			} else {
				$options['iphoneLike_categories_enabled'] = (bool)false;
			}

			if($_POST['iphoneLike_tags_enabled']) {
				$options['iphoneLike_tags_enabled'] = (bool)true;
			} else {
				$options['iphoneLike_tags_enabled'] = (bool)false;
			}

			if($_POST['iphoneLike_author_enabled']) {
				$options['iphoneLike_author_enabled'] = (bool)true;
			} else {
				$options['iphoneLike_author_enabled'] = (bool)false;
			}

			if($_POST['iphoneLike_comments_num_enabled']) {
				$options['iphoneLike_comments_num_enabled'] = (bool)true;
			} else {
				$options['iphoneLike_comments_num_enabled'] = (bool)false;
			}

			update_option('iphoneLike_options', $options);
		} else {
			iphoneLikeOptions::getOptions();
		}
		add_theme_page(__('iPhoneLike Options', 'iPhoneLike'), __('iPhoneLike Options', 'iPhoneLike'), 'edit_themes', basename(__FILE__), array('iphoneLikeOptions', 'display'));
	}

	function display() {
		$options = iphoneLikeOptions::getOptions();
?>
	<form action="#" method="post" enctype="multipart/form-data" name="iphoneLike_form" id="iphoneLike_form">
	<div class="wrap">
		<h2><?php _e('iPhoneLike Options', 'iPhoneLike'); ?></h2>
		<?php if(isset($_POST['iphoneLike_save'])) { ?>
			<div style="background: #FFF299; padding: 5px; border: 1px #FFDE99 solid;"><?php _e('Settings Saved'); ?></div>
		<?php } ?>
		<hr>
		<h3><?php _e('Categories and Tags options', 'iPhoneLike'); ?></h3>
		<table cellspacing="10" style="background: #CEE3F6;">
		<tr>
			<td><?php _e('Display Categories under each post ?', 'iPhoneLike'); ?></td>
			<td><input name="iphoneLike_categories_enabled" type="checkbox" value="checkbox" <?php if($options['iphoneLike_categories_enabled']) echo "checked='checked'"; ?> /></td>
		</tr>
		<tr>
			<td><?php _e('Display Tags under each post ?', 'iPhoneLike'); ?></td>
			<td><input name="iphoneLike_tags_enabled" type="checkbox" value="checkbox" <?php if($options['iphoneLike_tags_enabled']) echo "checked='checked'"; ?> /></td>
		</tr>
		</table>
		<hr>
		<h3><?php _e('Comments and Author options for individual pages (not posts)', 'iPhoneLike'); ?></h3>
		<table cellspacing="10" style="background: #F5D0A9;">
		<tr>
			<td><?php _e('Display author name in the pages ?', 'iPhoneLike'); ?></td>
			<td><input name="iphoneLike_author_enabled" type="checkbox" value="checkbox" <?php if($options['iphoneLike_author_enabled']) echo "checked='checked'"; ?> /></td>
		</tr>
		<tr>
			<td><?php _e('Display number of comments in the pages ?', 'iPhoneLike'); ?></td>
			<td><input name="iphoneLike_comments_num_enabled" type="checkbox" value="checkbox" <?php if($options['iphoneLike_comments_num_enabled']) echo "checked='checked'"; ?> /></td>
		</tr>
		</table>
		<p class="submit">
			<input class="button-primary" type="submit" name="iphoneLike_save" value="<?php _e('Save Changes', 'iPhoneLike'); ?>" />
		</p>
	</div>
<?php
	}
}
// Adding theme option
add_action('admin_menu', array('iphoneLikeOptions', 'add'));

/* Sidebar Function */
if ( function_exists('register_sidebars') )
    register_sidebars(1,array('before_widget' => '<li>','after_widget' => '</li>','before_title' => '<h2>','after_title' => '</h2>'));
?>
<?php
function remove_title_attribute($subject) {
$result = preg_replace('/title=\"(.*?)\"/','',$subject);
return $result;
}

function shorten_string($string, $wordsreturned)
/*  Returns the first $wordsreturned out of $string.  If string
    contains less words than $wordsreturned, the entire string
    is returned.
    */
{
$retval = $string;  //    Just in case of a problem
$array = explode(" ", $string);
if (count($array)<=$wordsreturned)
/*  Already short enough, return the whole thing
  */
  {
  $retval = $string;
  }
else
/*  Need to chop of some words
  */
  {
  array_splice($array, $wordsreturned);
  $retval = implode(" ", $array)."...";
  }
return $retval;
}

?>
<?php
function mytheme_comment($comment, $args, $depth) {
   $GLOBALS['comment'] = $comment; ?>
		<li <?php comment_class(); ?> id="li-comment-<?php comment_ID() ?>">
            <div class="com-wrapper <?php if (1 == $comment->user_id) echo "admin"; ?>">
	        	<div id="comment-<?php comment_ID(); ?>" class="com-header">
					<span class="avtar"><?php if(function_exists('get_avatar')) { echo get_avatar($comment, '40'); } ?></span>
	            </div>
                <div class="com-metadata">
                    <p class="commentauthor"><?php comment_author_link() ?></p>
                    <p class="commentmetadata">
                        <a href="#comment-<?php comment_ID() ?>" title=""><?php printf( __('%1$s at %2$s', 'default'), get_comment_time(__('F jS, Y', 'default')), get_comment_time(__('H:i', 'default')) ); ?></a>
                   	    <?php edit_comment_link(__('Edit', 'default'),'&nbsp;&nbsp;',''); ?>
                    </p>
                    <?php if ($comment->comment_approved == '0') { ?>
    	                <p><?php _e('Your comment is awaiting moderation', 'default'); ?></p>
    	            <?php } ?>
                </div>
                <div class="clear"></div>
                <div class="com-text">
    				<?php comment_text() ?>
                    <div class="reply">
    			    	<p><?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?> | <a href="#wrapper"><?php _e('Back to top'); ?></a></p>
    			    </div>
                </div>
            </div>
<?php
        }

function mytheme_ping($comment, $args, $depth) {
   $GLOBALS['comment'] = $comment; ?>

        <li <?php comment_class(); ?> id="li-comment-<?php comment_ID() ?>">
            <div class="com-wrapper <?php if (1 == $comment->user_id) echo "admin"; ?>">
	        	<div id="comment-<?php comment_ID(); ?>" class="com-header">
					<span class="avtar"><?php if(function_exists('get_avatar')) { echo get_avatar($comment, '40'); } ?></span>
	            </div>
                <div class="com-metadata">
                    <p class="commentauthor"><?php comment_author_link() ?></p>
                    <p class="commentmetadata">
                        <a href="#comment-<?php comment_ID() ?>" title=""><?php printf( __('%1$s at %2$s', 'default'), get_comment_time(__('F jS, Y', 'default')), get_comment_time(__('H:i', 'default')) ); ?></a>
                   	    <?php edit_comment_link(__('Edit', 'default'),'&nbsp;&nbsp;',''); ?>
                    </p>
                    <?php if ($comment->comment_approved == '0') { ?>
    	                <p><?php _e('Your comment is awaiting moderation', 'default'); ?></p>
    	            <?php } ?>
                </div>
                <div class="clear"></div>
                <div class="com-text">
    				<?php comment_text() ?>
                    <div class="reply">
    			    	<p><?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?> | <a href="#wrapper"><?php _e('Back to top'); ?></a></p>
    			    </div>
                </div>
            </div>
<?php
        }

?>