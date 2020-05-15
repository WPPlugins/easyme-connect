<?php

if(!$_page['isPro']) {
    echo '<p>' . $_page['i18n']['PRO_DESCRIPTION'] . '</p>';
}

?>

<div <?php echo (!$_page['isPro'] ? 'style="color:#bbb" class="disabled"' : ''); ?>>

<style type="text/css">
  input[disabled], div.disabled label { cursor: not-allowed }
</style>

<p style="margin-top: 10px; font-weight: bold"><?php _e('Require one of these subscriptions', 'easyme'); ?>:</p>
<input type="hidden" name="easyme-auth-metabox-nonce" value="<?php echo $_page['nonce']; ?>">
<?php

              if(sizeof($_page['subs']) > 0) {
                  foreach($_page['subs'] as $sub) {
                      echo '<label><input ' . (!$_page['isPro'] ? 'disabled' : '') . ' type="checkbox" name="subscriptions[' . $sub['id'] . ']" ' . (in_array($sub['id'], $_page['subs_checked']) ? 'checked' : '') . '>' . $sub['title'] . '</label><br>';
                  }
              } else {
                  echo '<p>' . __('There are no subscriptions in your EasyMe account.', 'easyme') . '</p>';
              }

?>

<p style="margin-top: 20px; font-weight: bold"><?php _e('Require one of these online courses', 'easyme'); ?>:</p>

<?php

              if(sizeof($_page['courses']) > 0) {
                  foreach($_page['courses'] as $c) {
                      echo '<label><input ' . (!$_page['isPro'] ? 'disabled' : '') . ' type="checkbox" name="online_products[' . $c['id'] . ']" ' . (in_array($c['id'], $_page['courses_checked']) ? 'checked' : '') . '>' . $c['title'] . '</label><br>';
                  }
              } else {
                  echo '<p>' . __('There are no online courses in your EasyMe account.', 'easyme') . '</p>';
              }

?>

</div>
