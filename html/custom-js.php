<script type="text/javascript">
    jQuery(document).ready(function($){
	$(window).on('em:ready', function(e) {
	    window.easymeConnect.app.setConfig({
		colors: {
		    primary: <?php echo json_encode($_page['colors']['primary']); ?>
		}
	    });
	})
    });
</script>
