(function(window, document, $){
    'use strict';

    // UMD React expects React and ReactDOM on window
    var React = window.React;
    var ReactDOM = window.ReactDOM;

    if (!React || !ReactDOM) {
        console.warn('React or ReactDOM not found for vb-react.js');
        return;
    }

    function VbApp(props) {
        var images = props.images || [];
        var delay = props.delay || 2500;
        var duration = props.duration || 500;

        var styleImage = {
            width: '100px',
            height: '100px',
            objectFit: 'cover',
            opacity: 0.6,
            margin: '6px',
            transition: 'opacity 200ms ease'
        };

        return React.createElement('div', {className: 'jbbi-vb-react-root'},
            React.createElement('div', {style: {marginBottom: '8px'}},
                React.createElement('strong', null, 'Rotating Masked Image — Visual Builder preview')
            ),
            React.createElement('div', {style: {display: 'flex', flexWrap: 'wrap', alignItems: 'center'}},
                images.map(function(src, i){
                    return React.createElement('img', {key: i, src: src, style: styleImage, alt: ''});
                })
            ),
            React.createElement('div', {style: {marginTop: '8px', fontSize: '12px', color: '#666'}},
                'Delay: ' + delay + 'ms • Duration: ' + duration + 'ms'
            )
        );
    }

    function mountAll() {
        try {
            $('.jbbi-rotating-masked-image.jbbi-vb-helper').each(function(){
                var container = this;
                var $container = $(container);

                // Avoid double mounting
                if ($container.data('vb-react-mounted')) return;

                var images = [];
                $container.find('.jbbi-rotating-image').each(function(){
                    images.push(this.src || $(this).attr('src'));
                });

                var delay = $container.data('delay') || 2500;
                var duration = $container.data('duration') || 500;

                var mountPoint = document.createElement('div');
                mountPoint.className = 'jbbi-vb-react-mount';
                $container.find('.jbbi-images-preview').first().replaceWith(mountPoint);

                ReactDOM.render(React.createElement(VbApp, {images: images, delay: delay, duration: duration}), mountPoint);

                $container.data('vb-react-mounted', true);
            });
        } catch (e) {
            console.error('vb-react mount error', e);
        }
    }

    // Wait for builder events similar to the old script
    $(document).on('et_fb_init_complete et_pb_content_changed et_builder_ready et_fb_init_app', function(){
        setTimeout(mountAll, 500);
    });

    $(document).on('et_pb_after_update_content et_fb_content_update et_pb_section_updated et_pb_section_content_change', function(){
        setTimeout(mountAll, 300);
    });

    // Periodic check while in VB
    if (window.ET_Builder) {
        var checkInterval = setInterval(function(){
            try {
                var found = false;
                $('.jbbi-rotating-masked-image.jbbi-vb-helper').each(function(){
                    if (!$(this).data('vb-react-mounted')) { found = true; return false; }
                });
                if (found) mountAll();
            } catch (e) {
                console.error('vb-react check error', e);
            }
        }, 2500);

        $(window).on('beforeunload', function(){ clearInterval(checkInterval); });
    }

})(window, document, jQuery);