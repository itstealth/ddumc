

// Slider js
var tpj = jQuery;
var revapi202;
var $ = jQuery.noConflict();

tpj(document).ready(function() {
    if (tpj("#rev_slider_579_1").revolution == undefined) {
        revslider_showDoubleJqueryError("#rev_slider_579_1");
    } else {
        revapi202 = tpj("#rev_slider_579_1").show().revolution({
            sliderType: "standard",
            jsFileLocation: "include/rs-plugin/js/",
            sliderLayout: "fullscreen",
            dottedOverlay: "none",
            delay: 1000,
            responsiveLevels: [1140, 1024, 778, 480],
            visibilityLevels: [1140, 1024, 778, 480],
            gridwidth: [1140, 1024, 778, 480],
            gridheight: [728, 768, 960, 720],
            lazyType: "none",
            shadow: 0,
            spinner: "off",
            stopLoop: "on",
            stopAfterLoops: 0,
            stopAtSlide: 1,
            shuffle: "off",
            autoHeight: "off",
            fullScreenAutoWidth: "off",
            fullScreenAlignForce: "off",
            fullScreenOffsetContainer: "",
            fullScreenOffset: "",
            disableProgressBar: "on",
            hideThumbsOnMobile: "off",
            hideSliderAtLimit: 0,
            hideCaptionAtLimit: 0,
            hideAllCaptionAtLilmit: 0,
            debugMode: false,
            fallbacks: {
                simplifyAll: "off",
                disableFocusListener: false,
            },
            parallax: {
                type: "mouse",
                origo: "slidercenter",
                speed: 300,
                levels: [2, 4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 49, 50, 51, 55],
            },
            navigation: {
                keyboardNavigation: "on",
                keyboard_direction: "horizontal",
                mouseScrollNavigation: "off",
                onHoverStop: "on",
                touch: {
                    touchenabled: "on",
                    swipe_threshold: 75,
                    swipe_min_touches: 1,
                    swipe_direction: "horizontal",
                    drag_block_vertical: false
                },
                arrows: {
                    style: "hades",
                    enable: true,
                    hide_onmobile: false,
                    hide_onleave: false,
                    tmp: '<div class="tp-arr-allwrapper">	<div class="tp-arr-imgholder"></div></div>',
                    left: {
                        h_align: "left",
                        v_align: "center",
                        h_offset: 10,
                        v_offset: 10
                    },
                    right: {
                        h_align: "right",
                        v_align: "center",
                        h_offset: 10,
                        v_offset: 10
                    }
                },
                thumbnails: {
                    style: "hades",
                    enable: true,
                    width: 50,
                    height: 50,
                    min_width: 100,
                    wrapper_padding: 5,
                    wrapper_color: "transparent",
                    wrapper_opacity: "1",
                    tmp: '<span class="tp-thumb-img-wrap">  <span class="tp-thumb-image"></span></span>',
                    visibleAmount: 50,
                    hide_onmobile: false,
                    hide_onleave: false,
                    direction: "horizontal",
                    span: false,
                    position: "inner",
                    space: 5,
                    h_align: "center",
                    v_align: "bottom",
                    h_offset: 10,
                    v_offset: 20
                }
            },

            soloArrowLeftHalign: "left",
            soloArrowLeftValign: "center",
            soloArrowLeftHOffset: 20,
            soloArrowLeftVOffset: 10,

            soloArrowRightHalign: "right",
            soloArrowRightValign: "center",
            soloArrowRightHOffset: 20,
            soloArrowRightVOffset: 10,

            shadow: 10,
            fullWidth: "off",
            fullScreen: "on",

            spinner: "spinner0",

            stopLoop: "off",
            stopAfterLoops: -1,
            stopAtSlide: -1,

            shuffle: "off",


            forceFullWidth: "off",
            fullScreenAlignForce: "off",

            hideThumbsOnMobile: "off",
            hideNavDelayOnMobile: 1500,
            hideBulletsOnMobile: "off",
            hideArrowsOnMobile: "off",
            hideThumbsUnderResolution: 0,

            hideSliderAtLimit: 0,
            hideCaptionAtLimit: 0,
            hideAllCaptionAtLilmit: 0,
            startWithSlide: 0,
        });
        revapi202.on("revolution.slide.onloaded", function(e) {
            setTimeout(function() {
                SEMICOLON.slider.sliderDimensions();
            }, 200);
        });

        revapi202.on("revolution.slide.onchange", function(e, data) {
            SEMICOLON.slider.revolutionSliderMenu();
        });
    }
}); /*ready*/