(function($) {
    'use strict';
    
    // Don't run if there's an existing error on the page
    if (window.et_pb_custom && window.et_pb_custom.is_builder_error) {
        return;
    }
    
    // Keep everything in try-catch blocks to avoid breaking the Visual Builder
    try {
        // Function to reinitialize modules when VB updates
        function reinitializeInVisualBuilder() {
            try {
                // Short delay to allow Visual Builder to fully render the content
                setTimeout(function() {
                    $('.jbbi-rotating-masked-image').each(function() {
                        var $container = $(this);
                        
                        // Force re-initialization
                        $container.removeData('initialized');
                        
                        // Make sure all images are loaded first
                        var $images = $container.find('.jbbi-rotating-image');
                        // Force display of first image
                        $images.css('transition', 'none');
                        $images.css('opacity', '0.4');
                        $images.first().css('opacity', '1');
                        
                        $images.each(function() {
                            // Force image loading
                            if (this.complete) {
                                $(this).trigger('load');
                            } else {
                                $(this).on('load', function() {
                                    $(this).trigger('load');
                                });
                            }
                        });
                        
                        // Mark as initialized to avoid duplicating work
                        $container.data('initialized', true);
                    });
                    
                    // Trigger initialization
                    $(document).trigger('ET:load');
                }, 1500);
            } catch(e) {
                console.log('Masked Image VB reinit error:', e);
            }
        }
        
        // Wait for the builder to be fully loaded
        $(document).on('et_fb_init_complete et_pb_content_changed et_builder_ready et_fb_init_app', function() {
            reinitializeInVisualBuilder();
        });
        
        // Hook into VB specific events
        $(document).on('et_pb_after_update_content et_fb_content_update et_pb_section_updated et_pb_section_content_change', function() {
            reinitializeInVisualBuilder();
        });
        
        // Also check periodically while in VB
        if (window.ET_Builder) {
            var checkInterval = setInterval(function() {
                try {
                    // Look for unintialized modules
                    $('.jbbi-rotating-masked-image').each(function() {
                        if (!$(this).data('initialized')) {
                            reinitializeInVisualBuilder();
                            return false; // Exit after finding one
                        }
                    });
                } catch(e) {
                    console.log('Masked Image VB check interval error:', e);
                }
            }, 3000);
            
            // Clean up interval when page unloads
            $(window).on('beforeunload', function() {
                clearInterval(checkInterval);
            });
        }
    } catch (e) {
        console.log('Masked Image VB script error:', e);
    }
})(jQuery);