// Wisp 1.0.1 - theme script. Same behaviour as the SMF 2.1 default theme.js, minus the browser workarounds it no longer needs. Parts from SMF: BSD licence, see SMF-LICENSE.txt.
$(function() {
	$('ul.dropmenu, ul.quickbuttons').superfish({delay : 250, speed: 100, sensitivity : 8, interval : 50, timeout : 1});

	// Tooltips
	$('.preview').SMFtooltip();

	// Linked images inside a [url] don't need the link underline
	$('a.bbc_link img').parent().addClass('bbc_img_link');
});

// Toggles the element height and width styles of an image.
function smc_toggleImageDimensions()
{
	$('.postarea .bbc_img.resized').each(function(index, item)
	{
		$(item).click(function(e)
		{
			$(item).toggleClass('original_size');
		});
	});
}

addLoadEvent(smc_toggleImageDimensions);

function smf_addButton(stripId, image, options)
{
	$('#' + stripId).append(
		'<a href="' + options.sUrl + '" class="button last" ' + ('sCustom' in options ? options.sCustom : '') + ' ' + ('sId' in options ? ' id="' + options.sId + '_text"' : '') + '>'
			+ options.sText +
		'</a>'
	);
}
