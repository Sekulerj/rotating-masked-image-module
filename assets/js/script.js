(function($) {
    'use strict';
    
    // Main initialization function
    function initRotatingMaskedImages() {
        $('.jbbi-rotating-masked-image').each(function() {
            var $container = $(this);
            
            // Skip if already initialized
            if ($container.data('initialized')) {
                return;
            }
            
            var $images = $container.find('.jbbi-rotating-image');
            var delay = parseInt($container.data('delay')) || 2500;
            var duration = parseInt($container.data('duration')) || 500;
            var onlyOnce = $container.data('only-once') === 'true';
            var currentIndex = 0;
            var rotationTimeout;
            
            // Mark as initialized
            $container.data('initialized', true);
            
            function rotateImages() {
                // Only proceed if we have more than one image and container is visible
                if ($images.length <= 1 || !$container.is(':visible')) {
                    return;
                }
                
                var nextIndex = (currentIndex + 1) % $images.length;
                
                // Fade out current image
                $images.eq(currentIndex).removeClass('active');
                
                // Fade in next image
                $images.eq(nextIndex).addClass('active');
                
                currentIndex = nextIndex;
                
                // If only playing once and we've reached the end, stop
                if (onlyOnce && nextIndex === $images.length - 1) {
                    return;
                }
                
                // Schedule next rotation
                clearTimeout(rotationTimeout);
                rotationTimeout = setTimeout(rotateImages, delay);
            }
            
            // Start rotation after initial delay if we have more than one image
            if ($images.length > 1) {
                rotationTimeout = setTimeout(rotateImages, delay);
            }
            
            // Handle cleanup when element is removed from DOM
            $container.on('remove', function() {
                clearTimeout(rotationTimeout);
            });
        });
    }
    
    // Initialize on document ready
    $(document).ready(function() {
        initRotatingMaskedImages();
    });
    
    // Initialize when Divi Builder events occur
    $(document).on('ET:load ET:PanelReady et_fb_section_content_change et_pb_overlay_content_changed et_pb_content_animation_completed ET:iFrameDone', function() {
        initRotatingMaskedImages();
    });
    
    // Add specific support for Visual Builder
    if (window.ET_Builder) {
        // Hook into Visual Builder's frame ready event
        $(window).on('et_fb_init_app_after', function() {
            // Short delay to ensure DOM is ready in the iframe
            setTimeout(initRotatingMaskedImages, 1000);
            
            // Additional check after Visual Builder operations
            $(document).on('et_fb_root_did_update', function() {
                setTimeout(initRotatingMaskedImages, 500);
            });
        });
    }
    
})(jQuery);