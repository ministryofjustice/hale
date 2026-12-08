<?php
/**
 * The licensing message for our theme
 * This is the template that displays the default navigation in the footer region
 *
 * @link      https://developer.wordpress.org/themes/basics/template-files/#template-partials
 * ©Crown Copyright 
 * @version   1.0 24th February 2021
 */

$include_licence = get_theme_mod('include_licence', 'yes');

if ('yes' == $include_licence) { //check to see whether the licence has been turned off
?>
  <div class="govuk-footer__ogl-licence-logo" style="--footer-ogl-licence-url:url('<?php echo esc_url(hale_mix_asset('/images/ogl-logo.svg'));?>');"></div> 
	<img class="govuk-footer__ogl-licence-logo govuk-footer__ogl-licence-logo--print" src="<?php echo esc_url(hale_mix_asset('/images/ogl-logo.svg'))?>"/>
  <span class="govuk-footer__licence-description">
    <?php
      printf(
          __(
          'All content is available under the <a class="govuk-footer__link" href="%s" rel="license">Open Government Licence v3.0</a>, except where otherwise stated',
          'hale'
        ),
        esc_url('https://www.nationalarchives.gov.uk/doc/open-government-licence/version/3/')
      );
    ?>.
  </span>

<?php
} // end check to see if licence has been switched off
