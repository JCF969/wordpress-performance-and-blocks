(function (blocks, element, blockEditor, components) {
    const el = element.createElement;
    const { registerBlockType } = blocks;
    const { InspectorControls, RichText } = blockEditor;
    const { PanelBody, TextControl } = components;

    registerBlockType('jcf/performance-cta', {
        title: 'Performance CTA',
        icon: 'performance',
        category: 'widgets',
        attributes: {
            heading: { type: 'string', default: 'Fast, Reliable Storefront Experience' },
            buttonText: { type: 'string', default: 'Explore Catalog' },
            buttonUrl: { type: 'string', default: '/shop' },
        },
        edit: function (props) {
            const { attributes, setAttributes } = props;
            return [
                el(InspectorControls, { key: 'inspector' },
                    el(PanelBody, { title: 'CTA Button Settings', initialOpen: true },
                        el(TextControl, {
                            label: 'Button Label',
                            value: attributes.buttonText,
                            onChange: (val) => setAttributes({ buttonText: val }),
                        }),
                        el(TextControl, {
                            label: 'Destination URL',
                            value: attributes.buttonUrl,
                            onChange: (val) => setAttributes({ buttonUrl: val }),
                        })
                    )
                ),
                el('section', { key: 'preview', className: 'jcf-perf-cta' },
                    el(RichText, {
                        tagName: 'h2',
                        value: attributes.heading,
                        onChange: (val) => setAttributes({ heading: val }),
                        placeholder: 'Enter CTA heading...',
                    }),
                    el('span', { className: 'jcf-perf-cta__btn' }, attributes.buttonText || 'Explore Catalog')
                ),
            ];
        },
        save: function () { return null; },
    });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components);
