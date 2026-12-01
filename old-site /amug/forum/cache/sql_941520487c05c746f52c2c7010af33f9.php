<?php exit; ?>
1284328174
SELECT m.*, u.user_colour, g.group_colour, g.group_type FROM (amug.phpbb_moderator_cache m) LEFT JOIN amug.phpbb_users u ON (m.user_id = u.user_id) LEFT JOIN amug.phpbb_groups g ON (m.group_id = g.group_id) WHERE m.display_on_index = 1
6
a:0:{}