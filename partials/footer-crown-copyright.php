<?php
$copyright_style = "padding-top:0; background-image:none;";
?>
<div class="govuk-footer__meta-item">
	<a
		class="govuk-footer__link govuk-footer__copyright-logo"
		href="https://www.nationalarchives.gov.uk/information-management/re-using-public-sector-information/uk-government-licensing-framework/crown-copyright/"
		style="<?php echo $copyright_style; ?>"
	>
		<div class="govuk-footer__gov-crest" style="--footer-crest-url:url('<?php echo esc_url(hale_mix_asset('/images/govuk-crest-2x.webp'));?>');"></div> 
		<img class="govuk-footer__gov-crest govuk-footer__gov-crest--print" src="<?php echo esc_url(hale_mix_asset('/images/govuk-crest.svg'))?>"/>
		<?php
			echo esc_html__('&copy; Crown copyright', 'hale');
		?>
	</a>
</div>
