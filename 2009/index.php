<!DOCTYPE html>
<html lang="en">
<head>	
	<meta name="author" lang="en" content="Trevor Morris (trovster)">
	<meta name="copyright" content="Trevor Morris (trovster)">
	<meta name="description" content="Geek in the Park 2009">
	<meta name="keywords" content="geek in the park, picnic, simon collison, remy sharp, remy, colly, erskine, html5, javascript,
	multipack, design, print, branding,	web development, internet, leamington spa, warwickshire">
	
	<meta name="robots" content="index,follow">
	<meta name="revisit-after" content="7 days">
	<meta name="language" content="en">
	<meta name="country" content="gb">
	<meta http-equiv="content-type" content="text/html; charset=utf-8">
	<meta http-equiv="imagetoolbar" content="no">
	<meta name="geo.placename" content="Royal Leamington Spa">
	<meta name="geo.region" content="gb-war">
	<meta name="geo.country" content="gb">
	
	<!-- title… -->
	<title>Geek in the Park 2009</title>
	
	<!-- stylesheets… -->
	<![if !(IE 6)]>
		<link rel="stylesheet" type="text/css" media="projection,screen" href="/css/common.css">
		<link rel="stylesheet" type="text/css" media="projection,screen" href="/css/screen.css">
	<![endif]>
	<!--[if lte IE 6]>
		<link rel="stylesheet" type="text/css" media="projection,screen" href="/css/ie6.css">
	<![endif]-->
</head>

<?php $state  = (date('H') > 6 && date('H') < 20) ? 'day' : 'night'; ?>
<?php $state .= ' '; ?>

<body id="www-geekinthepark-co-uk" class="hello vcalendar <?php echo $state; ?>">

	<ul id="clouds">
		<li id="cloud1"></li>
		<li id="cloud2"></li>
		<li id="cloud3"></li>
	</ul>
	
	<div id="rain">
		<div></div>
	</div>

 	<div id="container">
	
		<div id="heavenly-body"></div>
	
		<div id="header">
			<p class="presents">The Multipack Presents</p>
			<h1><a href="/" class="fn org url" tabindex="10">Geek in the Park 2009</a></h1>
			<p class="tagline">When the Geeks come out to play</p>
		<!-- end of div id #branding -->
		</div>
		
		<div id="content">
			<div id="about" class="vevent">
				<p class="introduction description">Join us on <strong>Saturday 15th August 2009</strong> for an all-day family event including a relaxing picnic
				and an evening of illuminating talks by web industry leaders <strong>Simon Collison</strong> and <strong>Remy&nbsp;Sharp</strong>.</p>
				
				<p>The big day is taking place in <em class="location adr"><span class="locality">Royal Leamington Spa</span>,
				<span class="region">Warwickshire</span></em>. Split in to two main events, <strong class="summary">Geek in the Park</strong>
				starts with The Picnic during the day, followed by The Discussion in the evening. The event starts on
				<abbr class="dtstart" title="2009-08-15T12:00:00+01:00">Saturday at noon</abbr> and everything should wrap up by
				<abbr class="dtend" title="2009-08-15T23:00:00+01:00">around&nbsp;11pm</abbr>.</p>
				
				<p>Please sign up on the <a href="http://upcoming.yahoo.com/event/2921781/">Upcoming event page</a> so we can gauge numbers and
				follow <a href="http://twitter.com/geekinthepark">@geekinthepark on twitter</a> to get the latest news about the event
				– will be very useful on the day to give up to date weather&nbsp;reports!</p>

				<div id="pond">
					<div id="kite"></div>
					<div id="buoy"></div>
				</div>
			<!-- end of div id #about -->
			</div>
			
			<div id="the-picnic" class="section vevent adr map">
				<h2 class="summary"><strong>Geek in the Park:</strong> The Picnic</h2>

				<p class="time"><abbr class="dtstart" title="2009-08-15T12:00:00+01:00">12pm</abbr> – <abbr class="dtend" title="2009-08-15T17:30:00+01:00">5.30pm</abbr></p>
				<p class="introduction description">The day begins around noon in the beautiful
				<em><strong class="venue">Jephson Gardens</strong> in <span class="locality">Royal Leamington Spa</span></em>.
				So join us, sit back and soak up the sun and chat about everything web.
				The geeks, their families, and friends will enjoy lunch, games, and indulge in general fun.
				The event is conveniently situated near plenty of cafés, restaurants, play areas and toilets,
				so all you have to care about is having fun in the&nbsp;sun.</p>
				
				<p>Be sure to bring along food, drinks, footballs, frisbees™, cricket sets, blankets, sun cream, your kids and a
				willingness to have a good time! However, we all know how unpredictable the English weather can be! In the event of rain, 
				The Picnic will be called off, but <strong>the evening event will go ahead</strong>. Everyone wish for&nbsp;sun!</p>
				
				<div class="geo">
					<span class="latitude">52.28827</span>, 
 					<span class="longitude">-1.527722</span>
				</div>
			<!-- end of div id #the-picnic -->
			</div>
			
			<div id="the-discussion" class="section vevent">
				<h2 class="summary"><strong>Geek in the Park:</strong> The Discussion</h2>
				<p class="time"><abbr class="dtstart" title="2009-08-15T19:00:00+01:00">7pm</abbr> – <abbr class="dtstart" title="2009-08-15T23:00:00+01:00">11pm</abbr></p>

				<p class="introduction description adr map">At 7pm we’ll head indoors to <strong class="venue">The Conservatory</strong>, which
				is situated directly opposite <em class="extended-address">Jephson Gardens</em> in the Royal Pump Rooms,
				<span class="locality">Royal Leamington Spa</span>.
				Here you will listen to some informative and entertaining talks by the following industry-leading British&nbsp;speakers…</p>

				
				<div id="simon-collison" class="vcard">
					<span class="photo"><img src="/img/simon-collison.jpg" alt="Simon Collison" height="120" width="120" class="photo"></span>
					<h3 class="fn">Simon Collison</h3>
					<p class="website"><a href="http://www.erskinedesign.com" class="url">erskinedesign.com</a></p>
					<p class="note">Despite not owning a computer until 2000, Colly took to the web like a duck to water,
					and soon began building sites for illustrators, record labels, bands and everything else.
					In 2006 he co-founded <em class="org">Erskine Design</em> with a desire to do exceptional things.
					As part of the talented Erskine team, he’s now working with established clients ranging from established
					magazines to polar explorers. <span class="nickname">Colly</span>’s written bestselling books about web
					standards, and likes nothing more than presenting his ideas to geeks in&nbsp;pubs.</p>
					
					<div class="talk">
						<h4 class="topic">Nailing Your Own Projects</h4>
						<p>Its not easy to make the right decisions when you’re working on your own projects. You’ll
						often need to produce engaging content, stunning design and rewarding experiences without
						all the usual in-depth client research and process. This calls for smart thinking and bold
						leaps of faith. In this design and content-focused talk, Simon will share his own experiences -
						both successes and failures - with a specific focus on the agency/portfolio website
						and it’s&nbsp;variants.</p>
					</div>
				<!-- end of div id #simon-collison -->
				</div>
				
				<div id="remy-sharp" class="vcard">
					<span class="photo"><img src="/img/remy-sharp.jpg" alt="Remy Sharp" height="120" width="120" class="photo"></span>
					<h3 class="fn">Remy Sharp</h3>
					<p class="website"><a href="http://remysharp.com" class="url">remysharp.com</a></p>
					<p class="note">Remy is the founder of <a href="http://jqueryfordesigners.com">jQuery for Designers</a> and
					the <a href="http://full-frontal.org">Full Frontal JavaScript conference</a>, whilst by day he’s running
					his own company <a href="http://leftlogic.com/">Left Logic</a>, in Brighton where he’s a developer and blogger.
					Regarding code: he’s about as crazy about JavaScript, HTML &#38; CSS as a squirrel is about his nuts during the&nbsp;winter.</p>
					
					<div class="talk">
						<h4 class="topic">HTML5 &#38; Friends</h4>
						<p>A summary of HTML5, covering the new semantics, getting IE to play ball, an overview of the APIs and
						some of the cool stuff that’s going&nbsp;on.</p>
					</div>
				<!-- end of div id #jamie-pittock -->
				</div>
				
				<div id="riverbed"></div>
			<!-- end of div id #the-discussion -->
			</div>
			
		<!-- end of div id #content -->
		</div>
		
		<div id="footer" class="vcard">
			
			<p id="copyright">Web developers and designers attend a
			<a href="http://www.multipack.co.uk/presents/">Multipack Presents</a> production in association with
			<a href="http://www.campaignmonitor.com">Campaign Monitor</a>, <a href="http://friendbinder.com">Friend Binder</a>
			and <a href="http://www.phurix.co.uk">Phurix</a>. Starring <a href="http://www.colly.com">Simon Collison</a>
			and <a href="http://remysharp.com/">Remy Sharp</a>. Art Direction 
			<a href="http://www.thedesignfrontier.co.uk">The Design Frontier</a>. Hosting Phurix.
			Concept and development <a href="http://www.trovster.com" class="fn url" rel="external">Trevor Morris</a></p>
			
			<p id="rating">This event advertised has been rated PG-13. Some material may be inappropriate for non-geeks.
			Coding, sexual humour, techy language and brief drug references.</p>
			
			<ul id="sponsors">
				<li id="sponsor-m" class="vcard"><a href="http://www.multipack.co.uk" class="fn org">Multipack</a></li>
				<li id="sponsor-cm" class="vcard"><a href="http://www.campaignmonitor.com" class="fn org">Campaign Monitor</a></li>
				<li id="sponsor-fb" class="vcard"><a href="http://friendbinder.com" class="fn org">Friend Binder</a></li>
				<li id="sponsor-tdf" class="vcard"><a href="http://www.thedesignfrontier.co.uk" class="fn org">The Design Frontier</a></li>
				<li id="sponsor-p" class="vcard"><a href="http://www.phurix.co.uk" class="fn org">Phurix</a></li>
			</ul>
			
			<p id="soundtrack">Soundtrack coming soon</p>
		<!-- end of div id #footer -->
		</div>
		
	<!-- end of div id #wrapper -->
	</div>
	
	<script type="text/javascript" src="/js/jquery/v1.3.js"></script>
	<script type="text/javascript" src="/js/jquery/jparallax.js"></script>
	<script type="text/javascript" src="/js/site.js"></script> 
</body>
</html>