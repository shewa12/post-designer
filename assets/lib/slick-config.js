jQuery(function ($) {
	var toBool = function (value) {
		return value === "1" || value === "true";
	};

	var toInt = function (value, fallback) {
		var number = parseInt(value, 10);
		return isNaN(number) ? fallback : number;
	};

	// Each carousel on the page has its own settings.
	$(".pd-slick-slider").each(function () {
		var elem = $(this);
		var slidesToShow = Math.max(1, toInt(elem.attr("data-slides-to-show"), 3));
		var slidesToScroll = Math.max(1, toInt(elem.attr("data-slides-to-scroll"), 1));

		// Never show more slides than the user asked for on smaller screens.
		var responsive = [
			{ breakpoint: 1024, show: 3 },
			{ breakpoint: 600, show: 2 },
			{ breakpoint: 480, show: 1 },
		]
			.filter(function (point) {
				return point.show < slidesToShow;
			})
			.map(function (point) {
				return {
					breakpoint: point.breakpoint,
					settings: {
						slidesToShow: point.show,
						slidesToScroll: Math.min(slidesToScroll, point.show),
					},
				};
			});

		elem.slick({
			slidesToShow: slidesToShow,
			slidesToScroll: slidesToScroll,
			initialSlide: Math.max(0, toInt(elem.attr("data-initial-slide"), 0)),
			speed: Math.max(0, toInt(elem.attr("data-speed"), 500)),
			dots: toBool(elem.attr("data-dots")),
			infinite: toBool(elem.attr("data-infinite")),
			autoplay: toBool(elem.attr("data-autoplay")),
			arrows: toBool(elem.attr("data-arrows")),
			centerMode: toBool(elem.attr("data-center-mode")),
			focusOnSelect: toBool(elem.attr("data-focus-on-select")),
			rtl: toBool(elem.attr("data-rtl")),
			responsive: responsive,
		});
	});
});
