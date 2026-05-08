<div class="container-fluid footer-container"> <img src="<?php bloginfo('template_directory');?>/images/footer-top.png" alt="footer curve" id="footer-top" />
  <footer role="contentinfo">
    <div id="inner-footer" class="clearfix">
      <div id="widget-footer" class="clearfix row-fluid">
        <div class="span4 footer-box footer-box-logo">
          <a href="<?php echo home_url(); ?>/contact/"><img src="<?php bloginfo('template_directory'); ?>/images/indigo-ink-logo-dot.png" width="80" height="78" alt="Indigo Ink - Contact Us" class="logo-dot fade" /></a>
            <div class="footer-info">
              <p>9221 Rumsey Road Suite S-6<br />
        Columbia, MD 21045<br />
        <strong>Hours:</strong> M-F 9am-5pm EST<br />
        <strong>P</strong> <a href="tel:4107159071">410.715.9071</a>
        <a href="mailto:order@indigoinkprint.com" class="mobile-block">order@indigoinkprint.com</a>
        <a href="mailto:quote@indigoinkprint.com" class="mobile-block">quote@indigoinkprint.com</a></p>
                <a href="https://www.google.com/maps/preview#!data=!1m4!1m3!1d3135!2d-76.824463!3d39.235028!4m32!3m16!1m0!1m5!1s9221+Rumsey+Rd+%236%2C+Columbia%2C+MD+21045!2s0x89c81fff37f6c3cd%3A0xa051592912012e9c!3m2!3d39.235028!4d-76.824463!3m8!1m3!1d98821!2d-76.6204859!3d39.2847064!3m2!1i1024!2i768!4f13.1!5m12!1m11!1s9221+Rumsey+Rd+%236%2C+Columbia%2C+MD+21045!4m8!1m3!1d98821!2d-76.6204859!3d39.2847064!3m2!1i1024!2i768!4f13.1!17b1!7m1!3b1&fid=0"><img src="<?php bloginfo('template_directory'); ?>/images/map-point.png" width="26" height="37" alt="Directions to Indigo Ink" class="map-point fade" target="_blank" /></a>
            </div><!-- /footer-info -->
        </div><!-- /span4 -->
        
        <div class="span4 footer-box footer-box-links">
          <nav><?php bones_footer_links(); // Adjust using Menus in Wordpress Admin ?></nav>
            <div class="footer-icons clearfix" style="float:none;margin:0 auto;text-align:center;clear:both;">
            <p style="color:#fff;width:100%;display:block;" class="clearfix">Copyright &copy; <?php echo date("Y"); ?> <a title="<?php echo get_bloginfo('description'); ?>" href="<?php echo home_url(); ?>">Indigo Ink</a>. All rights reserved. <a href="privacy" title="Privacy Policy">Privacy Policy</a></p>
            <p><a href="http://www.digitalprintingmaryland.com"><strong>Digital Printing in Maryland</strong></a></p>
            <p class="footer-logos-others"><a href="<?php echo home_url(); ?>/company-info/eco-conscious-printing/"><img src="/wp-content/uploads/2022/05/FSC-logo-forest-stewardship-council-eco-conscious-printing.png" width="50" height="60" alt="FSC Certification" class="fade" /></a> <a href="<?php echo home_url(); ?>/company-info/eco-conscious-printing/"><img src="https://indigoinkprint.com/wp-content/uploads/2013/10/MD_Green_Registry.png" width="65" height="65" alt="Maryland Green Registry Member" class="fade" /> <a href="<?php echo home_url(); ?>/company-info/eco-conscious-printing/"><img src="<?php bloginfo('template_directory'); ?>/images/gp-mark.gif" width="100" height="47" alt="EPA Green Power Partner" class="fade" /></a> <a href="https://www.printreleaf.com/IndigoInkDigitalPrinting"><img src="https://www.indigoinkprint.com/wp-content/uploads/2018/12/PrintReleaf-Authorized-Channel-Partner-Logo.png" width="110" height="46" alt="EPA Green Power Partner" class="fade" /></a></p></div>
        </div><!-- /span4 -->
        
        <div class="span4 footer-box footer-box-icons pull-right">
          <div class="footer-icons"><a href="<?php echo home_url(); ?>/email-newsletter/"><img src="<?php bloginfo('template_directory'); ?>/images/icon-mail.png" width="32" height="24" alt="Signup to receive our Emails" class="fade" /></a><a href="https://twitter.com/IndigoInk_Print"><img src="<?php bloginfo('template_directory'); ?>/images/icon-twitter.png" width="32" height="32" alt="Indigo Ink on Twitter" class="fade" /></a><a href="https://www.facebook.com/pages/Indigo-Ink/142225620457"><img src="<?php bloginfo('template_directory'); ?>/images/icon-facebook.png" width="32" height="32" alt="Indigo Ink on Facebook" clas
          s="fade" /></a><a href="https://www.instagram.com/indigoinkprint/"><img src="<?php bloginfo('template_directory'); ?>/images/icon-instagram.png" width="32" height="32" alt="Indigo Ink on Instagram" class="fade" /></a><a href="https://www.youtube.com/@indigoinkprint"><img src="<?php bloginfo('template_directory'); ?>/images/icon-youtube-footer.png" width="32" height="32" alt="Subscribe to Indigo Ink Printing on Youtube" class="fade" /></a></div>
          <div class="fb-like" data-href="https://www.facebook.com/pages/Indigo-Ink/142225620457" data-layout="button_count" data-action="like" data-show-faces="true" data-share="true"></div>
        </div><!-- /span4 -->
      </div>
    </div>
    <!-- end #inner-footer --> 
    
  </footer>
  <!-- end footer --> 
  
</div>
<!-- end #container -->

</div>
<!-- /container-fluid -->

<?php wp_footer(); ?>
<script>
  window.addEventListener('load', function() {
    if (document.location.pathname == '/quote-request-thank-you/') {
      gtag('set', 'user_data', {
        "email": new URLSearchParams(window.location.search).get('email')
      });
      gtag('event', 'conversion', {
        'send_to': 'AW-1033541398/M8fECM3-340BEJau6uwD'
      });
    }
  });

</script>
</body></html>