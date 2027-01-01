(({ blocks, element, blockEditor, serverSideRender }) => {
    blocks.registerBlockType('open-today/status', {
        edit: () => element.createElement(
            'div',
            blockEditor.useBlockProps(),
            element.createElement(serverSideRender, { block: 'open-today/status' }),
        ),
        save: () => null, // PHP makes the HTML for visitors
    });
})(window.wp);
