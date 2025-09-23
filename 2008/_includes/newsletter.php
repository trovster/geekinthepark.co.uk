<?php

if(!empty($_POST['page_type']) && (strtolower($_POST['page_type'])=='complete' || strtolower($_POST['page_type'])=='launch')) {
	$page_type = strtolower($_POST['page_type']);
}
elseif(!empty($page_type) && (strtolower($page_type)=='complete' || strtolower($page_type)=='launch')) {
	$page_type = strtolower($page_type);
}
else $page_type = 'complete';

if(!empty($output_type) && (strtolower($output_type)=='xml' || strtolower($output_type)=='html')) $output_type = strtolower($output_type);
else $output_type = 'html';

$completed = false; $error = true;
$message_output = ''; $type = 'error';
$message_array = array(
	'label' => array(
		'complete' => 'If you\'d like to be reminded of the event closer to the day, simply put in a <em>valid email address</em> and we\'ll send you a note a week (or so) before the&nbsp;event.',
		'launch' => 'If you\'d like to be informed when the speakers are announced and reminded of the event closer to the day, simply put in a <em>valid email address</em> and we\'ll send you a note a week (or so) before the&nbsp;event.'
	),
	'success' => array(
		'complete' => '<p><em>Awesome</em>. Thank you for your interest in Geek in the Park 2008. I will send you a quick reminder closer to the date, just so you don\'t&nbsp;forget!</p>',
		'launch' => '<p><em>Awesome</em>. Thank you for your interest in Geek in the Park 2008. I will send out an email when the speakers are announced and another closer to the date, just so you don\'t&nbsp;forget!</p>'
	),
	'error' => array(
		'invalid' => '<strong class="error-message invalid">Sorry, the email address you have provided seems to be incorrect. Please try&nbsp;again.</strong>',
		'problem' => '<strong class="error-message problem">Oops, looks like the web developer messed up on this one. Sorry. Please try again. If the problem persists please <a href="mailto:trovster@gmail.com">contact me</a> and I\'ll add you&nbsp;manually! Thanks.</strong>',
		'missing' => '<strong class="error-message missing">Remember – fill in your email address first!</strong>'
	),
	'email' => '',
	'upcoming' => 'You can add yourself to the event pages on ',
);
$message_array['upcoming'] .= '<a href="http://upcoming.yahoo.com/event/665107/" rel="external" class="url">Upcoming</a>';
$message_array['upcoming'] .= ', <a href="http://www.facebook.com/event.php?eid=18849565907" rel="external" class="url">Facebook</a>';
$message_array['upcoming'] .= ' and keep an eye on the <a href="http://www.multipack.co.uk/events/" rel="external">Multipack events&nbsp;page</a>';
$message_array['upcoming'] .= '.';

if(!empty($_POST) &&
   !empty($_POST['type']) && strtolower($_POST['type'])=='newsletter' &&
   !empty($_POST['method']) && strtolower($_POST['method'])=='add') {
	
	if(!empty($_POST['gitp-2008-email-address'])) {
		if(!preg_match('#^\s*[-\w\d.]+@(?:[-a-z\d]+\.)+[a-z]{2,6}\s*$#',$_POST['gitp-2008-email-address'])) {
			// invalid email address
			// continue to show the form
			// add an error message
			$type = 'invalid';
			$message_output .= $message_array['error'][$type];
		}
		else {
			require_once($_SERVER['DOCUMENT_ROOT'].'/_includes/database.inc.php');
			
			$sql = "INSERT INTO 2008_newsletter (Created,IP,UA,Email,Type) VALUES (
						NOW(),
						'".mysql_real_escape_string($_SERVER['REMOTE_ADDR'])."',
						'".mysql_real_escape_string($_SERVER['HTTP_USER_AGENT'])."',
						'".mysql_real_escape_string(preg_replace('/ /','',$_POST['gitp-2008-email-address']))."',
						'".$page_type."'
					)";
			
			if(mysql_query($sql)) {
				// the insert was successful, set the confirmation message
				$type = 'success';
				$message_output = $message_array['success'][$page_type];
				$completed = true;
				$error = false;
			}
			else {
				// there was a problem with the SQL input
				$type = 'problem';
				$message_output .= $message_array['error'][$type];
			}
		}
		
		// populate the form with the email address they provied
		$message_array['email'] = $_POST['gitp-2008-email-address'];
	}
	else {
		$type = 'missing';
		$message_output .= $message_array['error'][$type];
	}
}
if($output_type=='html') {
?>
<div id="newsletter" class="section">
	<h2>Newsletter</h2>
	<h3>Keep informed…</h3>
	<div class="introduction">
		<p><?php echo $message_array['upcoming']; ?></p>
	</div>
	<?php
	if($completed===true && $type=='success') {
		echo $message_output;
	}
	else {
	?>
	<form action="/#newsletter" method="post">
		<fieldset>
			<legend>Sign up to the Geek in the Park 2008 newsletter</legend>
			<div<?php if(!empty($error) && $error===true && !empty($message_output)) echo ' class="error"'; ?>>
				<p><label for="gitp-2008-email-address"><?php echo $message_array['label'][$page_type]; ?></label>
				<?php if(!empty($error) && $error===true && !empty($message_output)) echo $message_output; ?></p>
				<input type="text" name="gitp-2008-email-address" id="gitp-2008-email-address" value="<?php echo $message_array['email'] ?>" class="email">
			</div>
			<input type="hidden" name="type" value="newsletter">
			<input type="hidden" name="method" value="add">
			<input type="hidden" name="page_type" value="<?php echo $page_type; ?>">
			<input type="submit" name="newsletter-submit" value="Sign up!" class="submit">
		</fieldset>
	</form>
	<p class="note">We won't spam you!</p>
	<?php } ?>
<!-- end of div id #sign-up -->
</div>
<?php } ?>