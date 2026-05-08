<?php get_header(); ?>
			
			<div id="content" class="clearfix row-fluid">
			
				<div id="main" class="span9 clearfix" role="main">

					<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
					
					<article id="post-<?php the_ID(); ?>" <?php post_class('clearfix'); ?> role="article" itemscope itemtype="http://schema.org/BlogPosting">
						
						<header>
						
							<div class="post-single-hdr-img"><?php the_post_thumbnail( 'wpbs-featured' ); ?></div><!--/post-single-hdr-img-->
							
							<div class="page-header"><h1 class="single-title" itemprop="headline"><?php the_title(); ?></h1></div>
							
							<p class="meta"><?php _e("", "bonestheme"); ?> <time datetime="<?php echo the_time('Y-m-j'); ?>" pubdate><?php the_date(); ?></time> <?php _e("by", "bonestheme"); ?> <?php the_author_posts_link(); ?> <?php _e(" | ", "bonestheme"); ?> <?php the_category(', '); ?><br><?php the_tags('<span class="tags"><span class="tags-title">' . __("Tagged","bonestheme") . ':</span> ', ' | ', '</span>'); ?></p>
						
						</header> <!-- end article header -->
					
						<section class="post_content clearfix" itemprop="articleBody">
							<div class="entry-attachment">
							       <?php $image_size = apply_filters( 'wporg_attachment_size', 'large' ); 
							             echo wp_get_attachment_image( get_the_ID(), $image_size ); ?>
							 
							           <?php if ( has_excerpt() ) : ?>
							       
							           <div class="entry-caption">
							                 <?php the_excerpt(); ?>
							           </div><!-- .entry-caption -->
							       <?php endif; ?>
							</div><!-- .entry-attachment -->
					
						</section> <!-- end article section -->
						
						<footer>
										
							<?php 
							// only show edit button if user has permission to edit posts
							if( $user_level > 0 ) { 
							?>
							<a href="<?php echo get_edit_post_link(); ?>" class="btn btn-success edit-post"><i class="icon-pencil icon-white"></i> <?php _e("Edit post","bonestheme"); ?></a>
							<?php } ?>

						</footer> <!-- end article footer -->
					

					</article> <!-- end article -->
					
					
					<?php endwhile; ?>

					<?php if (function_exists('page_navi')) { // if expirimental feature is active ?>
						
						<?php page_navi(); // use the page navi function ?>
						
					<?php } else { // if it is disabled, display regular wp prev & next links ?>
						<nav class="wp-prev-next">
							<ul class="clearfix">
								<li class="prev-link"><?php next_post_link(_e('&laquo; Previous Post', "bonestheme")) ?></li>
								<li class="next-link"><?php previous_post_link(_e('Next Post &raquo;', "bonestheme")) ?></li>
							</ul>
						</nav>
					<?php } ?>			
					
					<?php else : ?>
					
					<article id="post-not-found">
					    <header>
					    	<h1><?php _e("Not Found", "bonestheme"); ?></h1>
					    </header>
					    <section class="post_content">
					    	<p><?php _e("Sorry, but the requested resource was not found on this site.", "bonestheme"); ?></p>
					    </section>
					    <footer>
					    </footer>
					</article>
					
					<?php endif; ?>

				</div> <!-- end #main -->
    
			</div> <!-- end #content -->

<?php get_footer(); ?>