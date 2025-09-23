<?php include('_includes/_initialise.php'); ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
	<!-- site created by... -->
	<meta name="author" lang="en" content="Trevor Morris (trovster)">

	<!-- details about the site... -->
	<meta name="copyright" content="Trevor Morris (trovster)">
	<meta name="description" content="A yearly all-day family event for web developers and designers, including a relaxing picnic and an evening of illuminating talks by web industry leaders.">
	<meta name="keywords" content="geek in the park, picnic, simon collison, remy sharp, jon hicks, drew mclellan, html5, multipack, design, print, branding,
	web development, internet, leamington spa, warwickshire">

	<meta name="robots" content="index,follow">
	<meta name="revisit-after" content="7 days">
	<meta name="language" content="en">
	<meta name="country" content="gb">
	<meta http-equiv="content-type" content="text/html; charset=utf-8">
	<meta http-equiv="imagetoolbar" content="no">

	<!-- geo-based meta data - get Greasemap (a greasemonkey script for Firefox) -->
	<meta name="geo.placename" content="Royal Leamington Spa">
	<meta name="geo.region" content="gb-war">
	<meta name="geo.country" content="gb">
	<meta name="geo.position" content="52.288362,-1.527009">
	<meta name="ICBM" content="52.288362,-1.527009">

	<!-- title... -->
	<title>Geek in the Park</title>

	<!-- stylesheets… -->
	<link rel="stylesheet" type="text/css" media="projection,screen" href="/css/screen.css">

	<!-- favourite icon… -->
	<link rel="icon" href="/favicon.ico" type="image/x-icon">
	<link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
	<link rel="apple-touch-icon" href="/apple-touch-icon.png">

	<script type="text/javascript" src="/dom/jquery-1.2.6.js"></script>
	<script type="text/javascript" src="/dom/jquery.scrollto.js"></script>
	<script type="text/javascript" src="/dom/audio-player/audio-player.js"></script>
	<script type="text/javascript" src="/dom/site.js"></script>

	<?php
	//$flickr_more_2010_tag = 'upcoming:event=2921781';
	$flickr_more_2009_tag = 'upcoming:event=2921781';
	$flickr_more_2008_tag = 'upcoming:event=665107';
	$flickr_more_2006_tag = 'upcoming:event=93672';
	?>

</head>

<body id="www-geekinthepark-co-uk" class="hello vcalendar home">

	<div id="container">

		<div id="branding">
			<h1><a href="/" class="fn org url" tabindex="10">Geek in the Park</a></h1>
		<!-- end of div id #branding -->
		</div>

		<div id="content">
			<div id="about">
				<p class="lede description">Geek in the Park is an all-day family event for web developers and designers,
				including a relaxing picnic and an evening of illuminating talks by web industry leaders.</p>
			<!-- end of div id #about -->
			</div>

			<div id="year-2011" class="section vevent">
				<h2 class="summary"><strong>Geek in the Park:</strong> 2011</h2>
				<p class="lede description">Geek in the Park will return for the fourth
				time in 2011. The event will be held on <strong>Saturday 13th August</strong>
				in the beautiful Royal Leamington Spa. The Discussion features presentations
				from Andrew Disley, Paul Lloyd, Relly Annett-Baker and James Willock.</p>

				<p>Visit the <a href="http://2011.geekinthepark.co.uk">official 2011 event page</a> for more details.
				You can also add yourself to the <a href="http://lanyrd.com/2011/geekinthepark/">Lanyrd event page</a>
				and follow <a href="http://twitter.com/geekinthepark">@geekinthepark</a> on twitter.</p>


				<div class="discussions">
					<h3>The Discussions</h3>
					<p>The evening will be full of presentations and discussions.
					This year you will find <em>four top-notch speakers</em>. Space is limited
					so you need to <a href="http://geekinthepark2011.eventbrite.com">buy a ticket</a> to ensure your place.</p>

					<div id="andrew-disley" class="vcard">
						<span class="photo"><img src="/img/andrew-disley.jpg" alt="Andrew Disley" title="" height="65" width="65" class="photo"></span>
						<h3>Don’t Forget the Doughnuts</h3>
						<h4 class="fn">Andrew Disley</h4>
						<p class="note">Andrew is a Freelance Front-end Developer from the North with decade of
						industry experience. He has worked on many high-profile projects and began freelancing
						in 2008. He recently founded <a href="http://needhq.com">Need</a> a service that connects
						companies and&nbsp;freelancers.</p>
					<!-- end of div id #andrew-disley -->
					</div>

					<div id="relly-annett-baker" class="vcard">
						<span class="photo"><img src="/img/relly-annett-baker.jpg" alt="Relly Annett-Baker" title="" height="65" width="65" class="photo"></span>
						<h3>Content is a Murderous Robot</h3>
						<h4 class="fn">Relly Annett-Baker</h4>
						<p class="note">Relly lives in the Home Counties with her husband, Paul Annett, and
						their two small sons. Her principle employment is a content strategist and writer,
						runs dedicated workshops in-house with companies big and small and continues to
						procrastinate over the draft of her Five Simple Steps book ‘Content Creation for
						the Web’ due out in 2011.</p>
					<!-- end of div id #relly-annett-baker -->
					</div>

					<div id="paul-lloyd" class="vcard">
						<span class="photo"><img src="/img/paul-lloyd.jpg" alt="Paul Lloyd" title="" height="65" width="65" class="photo"></span>
						<h3>The Web Native Designer</h3>
						<h4 class="fn">Paul Lloyd</h4>
						<p class="note">Paul is a Graphic Designer specialising in interaction design and front-end
						web development. Having worked for small design agencies in England and burgeoning start-ups
						in California, he quickly realised which he preferred, and now works for the user experience
						agency Clearleft in Brighton, England.</p>
					<!-- end of div id #paul-lloyd -->
					</div>

					<div id="james-willock" class="vcard">
						<span class="photo"><img src="/img/james-willock.jpg" alt="James Willock" title="" height="65" width="65" class="photo"></span>
						<h3>Brain Science not Rocket Surgery</h3>
						<h4 class="fn">James Willock</h4>
						<p class="note">James is a designer and hat wearer at Erskine Design. One day plans to unite
						the Internet under one TLD.</p>
					<!-- end of div id #james-willock -->
					</div>
				</div>
			<!-- end of div id #year-2011 -->
			</div>

			<div id="year-2009" class="section vevent new">
				<h2 class="summary"><strong>Geek in the Park:</strong> 2009</h2>
				<p class="lede description">Friends and families enjoyed a very <em>sunny</em> afternoon picnic in
				<del>Jephson Gardens</del> <ins>the Royal Pump Room gardens</ins> on <abbr title="2009-08-15" class="dtstart dtend">Saturday 15th August 2009</abbr>. Followed
				by very interesting talks by <a href="http://www.colly.com">Simon Collison</a> on managing your own projects
				and <a href="http://remysharp.com">Remy Sharp</a> on the new and upcoming hot topic HMTL5.
				Attendance was great and feedback has been positive making the third annual event in Royal Leamington Spa
				a success.</p>

				<p>Visit the <a href="http://2009.geekinthepark.co.uk">official 2009 event page</a> for more details…</p>

				<?php
				$flickr_more_2009 = '<p class="more"><a href="http://www.flickr.com/photos/tags/'.$flickr_more_2009_tag.'">View more photos<strong> from Geek in the Park 2009</strong> on Flickr</a>.</p>';
				echo div(ul(flickr_photos(array(
					'limit' => 15,
					'event' => $flickr_more_2009_tag,
					'group_id' => false
				))).$flickr_more_2009, array('class' => array('photos')));
				?>

				<div class="discussions">
					<h3>The Discussions</h3>
					<p><a href="http://www.colly.com">Simon Collison</a> kicked off the evening event talking about
					how to make your own projects successful with some of his own experiences and practical suggestions for
					“Nailing Your Own Projects”?. <a href="http://remysharp.com">Remy Sharp</a> introduced this years hot topic, HTML5,
					with practical examples of what you can use today in your own projects and how you should contribute to the future of&nbsp;HTML.</p>

					<div id="simon-collison" class="vcard f">
						<span class="photo"><img src="/img/simon-collison.jpg" alt="Simon Collison" title="" height="65" width="65" class="photo"></span>
						<h3>Nailing Your Own Projects</h3>
						<h4 class="fn">Simon Collison</h4>
						<p class="note">Despite not owning a computer until 2000, <a href="http://www.colly.com">Colly</a> took to the web like a duck to water, and soon
						began building sites for illustrators, record labels, bands and everything else. In 2006 he co-founded
						<a href="http://www.erskinedesign.com">Erskine Design</a> with a desire to do exceptional things. As part
						of the talented Erskine team, he’s now working with established clients ranging from established magazines to
						polar explorers. Colly’s written bestselling books about web standards, and likes nothing more than
						presenting his ideas to geeks in&nbsp;pubs.</p>
					<!-- end of div id #jon-hicks -->
					</div>

					<div id="remy-sharp" class="vcard l">
						<span class="photo"><img src="/img/remy-sharp.jpg" alt="Remy Sharp" title="" height="65" width="65" class="photo"></span>
						<h3>HTML5 &#38; Friends</h3>
						<h4 class="fn">Remy Sharp</h4>
						<p class="note">Remy is the founder of <a href="http://jqueryfordesigners.com">jQuery for Designers</a> and
						the <a href="http://full-frontal.org">Full Frontal JavaScript conference</a>, whilst by day he’s running
						his own company <a href="http://leftlogic.com/">Left Logic</a>, in Brighton where he’s a developer and blogger.
						Regarding code: he’s about as crazy about JavaScript, HTML &#38; CSS as a squirrel is about his nuts during the&nbsp;winter.</p>
					<!-- end of div id #remy-sharp -->
					</div>
				</div>
			<!-- end of div id #year-2009 -->
			</div>

			<div id="year-2008" class="section vevent">
				<h2 class="summary"><strong>Geek in the Park:</strong> 2008</h2>
				<p class="lede description">The geeks gathered in Leamington Spa, but the clouds got there first.
				On <abbr title="2008-08-09" class="dtstart dtend">9th August 2008</abbr> it rained, as it had for
				much of the summer in the UK. But although t-shirts where rain-spotted and damp, spirits were not and
				Geek in the Park turned out to be the success it promised to be.</p>

				<p>Visit the <a href="http://2008.geekinthepark.co.uk">official 2008 event page</a> for more details…</p>

				<?php
				$flickr_more_2008 = '<p class="more"><a href="http://www.flickr.com/photos/tags/'.$flickr_more_2008_tag.'">View more photos<strong> from Geek in the Park 2008</strong> on Flickr</a>.</p>';
				echo div(ul(flickr_photos(array(
					'limit' => 10,
					'event' => $flickr_more_2008_tag,
					'group_id' => false
				))).$flickr_more_2008, array('class' => array('photos')));
				?>

				<div class="discussions">
					<h3>The Discussions</h3>
					<p><a href="http://www.hicksdesign.co.uk/journal/" rel="external" class="fn url">Jon Hicks</a> talked about icon design,
					and outlined some principles and techniques for creating compelling and successful icons, drawing on his experience of designing for
					Firefox and Silverback. <a href="http://allinthehead.com" rel="external" class="fn url">Drew McLellan</a> took the older geeks on a trip
					back to their childhood with the help of Brian Cant. Cleverly camoflaged by photos of Humpty and
					Jemima from Play School was a serious look at the benefits of&nbsp;microformats.</p>

					<div id="jon-hicks" class="vcard f">
						<span class="photo"><img src="/img/jon-hicks.jpg" alt="Jon Hicks" title="" height="65" width="65" class="photo"></span>
						<h3>Pixel Pushing: An Introduction to Icon&nbsp;Design</h3>
						<h4 class="fn">Jon Hicks</h4>
						<p class="audio" id="pixel-pushing-2008-mp3"><a href="/audio/2008/jon-hicks.mp3" type="audio/mp3" title="Pixel Pushing: An Introduction to Icon Design">Listen to the Talk</a></p>
						<p class="note">One half of the creative partnership at <a href="http://www.hicksdesign.co.uk" class="org url" rel="external">Hicksdesign</a>,
						based in <em class="adr"><span class="region">Oxfordshire</span>, <abbr title="United Kingdom" class="country-name">UK</abbr></em>
						and most widely known for the Firefox, Thunderbird and Miro icons, Jon likes to design for both	print and 'new-fangled media' as he calls it.
						He <a href="http://www.hicksdesign.co.uk/journal/" class="url" rel="external">blogs</a>	about <span class="category">web standards</span>,
						<abbr class="category" title="Cascading Style Sheets">CSS</abbr>, <span class="category">browsers</span> and <span class="category">design</span>,
						and dreams about cheese a&nbsp;lot.</p>
					<!-- end of div id #jon-hicks -->
					</div>

					<div id="drew-mclellan" class="vcard l">
						<span class="photo"><img src="/img/drew-mclellan.jpg" alt="Drew McLellan" title="" height="65" width="65" class="photo"></span>
						<h3>What Brian Cant Never Taught You About&nbsp;Metadata</h3>
						<h4 class="fn">Drew McLellan</h4>
						<p class="audio" id="brian-cant-2008-mp3"><a href="/audio/2008/drew-mclellen.mp3" type="audio/mp3" title="What Brian Cant Never Taught You About Metadata">Listen to the Talk</a></p>
						<p class="note">Drew is a proponent of the lower-case semantic web, a strong advocate of best practises, and is currently
						a <span class="role">Group Lead</span> for the <a href="http://webstandards.org" rel="external">Web Standards Project</a>.
						He is currently expending energies in the direction of the <a href="http://microformats.org" rel="external">microformats</a> movement.
						He blogs at <a href="http://allinthehead.com" class="url" rel="external">all in the head</a> and, with a little help from his friends, at
						<a href="http://24ways.org">24ways</a>. Drew has been hacking on the web since around 1996 and since then he's spread himself between both
						front- and back-end development projects, and now works as a <span class="role">Web Developer</span> for
						<a href="http://edgeofmyseat.com" class="url org" rel="external">edgeofmyseat.com</a> in
						<em class="adr"><span class="locality">Maidenhead</span>,&nbsp;<abbr title="United Kingdom" class="country-name">UK</abbr></em>.</p>
					<!-- end of div id #drew-mclellan -->
					</div>
				</div>

				<div class="transcripts">
					<h3>Read the Transcripts and view the Slides</h3>
					<p><a href="http://www.opera.com">Opera</a> kindly sponsored the transcription of the 2008 talks. You can read both
					<a href="/transcripts/2008/pixel-pushing.html" title="Transcript for “Pixel Pushing: An Introduction to Icon Design�?">Jon's</a> and
					<a href="/transcripts/2008/brian-cant.html" title="Transcript for “What Brian Cant Never Taught You About Metadata�?">Drew's</a> talks.</p>
				</div>
			<!-- end of div id #year-2008 -->
			</div>

			<div id="year-2006" class="section vevent">
				<h2 class="summary"><strong>Geek in the Park:</strong> 2006</h2>
				<p class="lede description">The very first event was in 2006. A successful picnic and impromptu football
				match during the day. Then in the even Patrick H. Lauke &#38; Bruce Lawson both talked on the topic
				“Where the Rubber Meets the Road: Web Accessibility and&nbsp;Pragmatism”?.</p>

				<p>Visit the <a href="http://2006.geekinthepark.co.uk">official 2006 event page</a> for more details…</p>

				<?php
				$flickr_more_2006 = '<p class="more"><a href="http://www.flickr.com/photos/tags/'.$flickr_more_2006_tag.'">View more photos<strong> from Geek in the Park 2006</strong> on Flickr</a>.</p>';
				echo div(ul(flickr_photos(array(
					'limit' => 5,
					'event' => $flickr_more_2006_tag,
					'group_id' => false
				))).$flickr_more_2006, array('class' => array('photos')));
				?>

				<div class="discussions">
					<h3>The Discussion</h3>

					<div id="bruce-patrick" class="vcard f">
						<span class="photo"><img src="/img/bruce-patrick.jpg" alt="Patrick H. Lauke &#38; Bruce Lawson" title="" height="65" width="65" class="photo"></span>
						<h3>Where the Rubber Meets the&nbsp;Road: Web Accessibility and&nbsp;Pragmatism</h3>
						<h4>Patrick H. Lauke &#38; Bruce Lawson</h4>
						<p class="audio" id="rubber-road-2006-mp3"><a href="/audio/2006/rubber-meets-road.mp3" type="audio/mp3">Listen to the Talk</a></p>

						<p class="vcard speaker"><em class="n"><span class="given-name">Patrick</span>
						<span class="additional-name">H.</span> <span class="family-name">Lauke</span></em> is the
						<span class="role">web editor for the <span class="organization-name">University of Salford</span></span>
						and a member of the	Web Standards Project Accessibility Task Force. Patrick also writes on
						<a href="http://www.splintered.co.uk" class="url">splintered</a>, his freelance creativity and design site.</p>

						<p class="vcard speaker"><em class="fn">Bruce Lawson</em> is also a member of the Web Standards
						Project Accessibility Task Force, who is an evangalist for Opera.
						Bruce also writes on <a href="http://www.brucelawson.co.uk" class="url">his personal site</a>.</p>
					</div>
				</div>

				<!--
				<div class="transcripts">
					<h3>Read the Transcript</h3>
					<p>Bruce and Patrick very kindly provided a
					<a href="#" title="Transcript">transcript for “Where the Rubber Meets the Road: Web Accessibility and&nbsp;Pragmatism�?</a>.</p>
				</div>
				-->
			<!-- end of div id #year-2006 -->
			</div>

		<!-- end of div id #content -->
		</div>

		<div id="navigation" class="navigation">
			<h2>Navigation</h2>
			<ul>
				<li class="home f odd"><a rel="home" tabindex="1" href="/">Home</a></li>
				<li><a tabindex="2" href="/#year-2006">2006</a></li>
				<li class="odd"><a tabindex="3" href="/#year-2008">2008</a></li>
				<li><a tabindex="4" href="/#year-2009">2009</a></li>
				<li class="odd l"><a tabindex="5" href="/#year-2011">2011</a></li>
			</ul>
		<!-- end of div id #navigation -->
		</div>

		<div id="footer">
			<p class="copyright">© 2006–<?php echo date('Y'); ?> <a href="http://www.multipack.co.uk">The Multipack</a>.
				Designed by <strong class="vcard"><a href="http://www.paulrobertlloyd.com" class="url fn">Paul Lloyd</a></strong>,
				developed by <strong class="vcard"><a href="http://www.trovster.com" class="fn url" rel="external">Trevor Morris</a></strong>.
				Hosting kindly provided by <a href="http://www.phurix.co.uk">Phurix</a> and transcripts provided by <a href="http://www.opera.com">Opera</a>.</p>
		<!-- end of div id #footer -->
		</div>

	<!-- end of div id #container -->
	</div>
	<script type="text/javascript">
		var _gaq = _gaq || [];
		_gaq.push(['_setAccount', 'UA-21224754-1']);
		_gaq.push(['_trackPageview']);

		(function() {
			var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
			ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
			var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
		})();
	</script>
</body>
</html>
