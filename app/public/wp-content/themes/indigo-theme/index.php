<?php get_header(); ?>

			

			<?php

				$blog_hero = of_get_option('blog_hero');

				if ($blog_hero){

			?>

			<div class="clearfix row-fluid">

				<div class="hero-unit">

				

					<h1>The Indigo Blog</h1>

					

					<p>Print Shop News, Resources, and Fun Stuff</p>

				

				</div>

			</div>

			<?php

				}

			?>

			

			<div id="content" class="clearfix row-fluid">

			

				<div id="main" class="span9 clearfix" role="main">



					<?php echo do_shortcode("[pt_view id=49e33cb8u9]"); ?>

			

				</div> <!-- end #main -->

    

				<?php get_sidebar(); // sidebar 1 ?>

    

			</div> <!-- end #content -->



<?php get_footer(); ?>