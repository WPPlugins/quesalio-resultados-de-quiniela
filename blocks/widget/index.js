// The block's editor (specs/QR-090), without a build step: WordPress's own packages through their globals. The
// preview is the live widget rendered by the server, so the editor shows what visitors get
( function ( blocks, element, components, blockEditor, ServerSideRender, i18n ) {
  const el = element.createElement;
  const __ = i18n.__;
  const BLOCK_NAME = 'quesalio/resultados-de-quiniela';
  const options = window.quesalioWidgetOptions || [];
  const choices = [ { value: '', label: __( 'Elegí una quiniela', 'quesalio-resultados-de-quiniela' ) } ].concat( options );

  function QuinielaSelect( props ) {
    return el( components.SelectControl, {
      label: __( 'Quiniela', 'quesalio-resultados-de-quiniela' ),
      value: props.attributes.quiniela,
      options: choices,
      onChange: value => props.setAttributes( { quiniela: value } ),
      __nextHasNoMarginBottom: true
    } );
  }

  function Settings( props ) {
    return el( blockEditor.InspectorControls, null,
      el( components.PanelBody, { title: __( 'Widget', 'quesalio-resultados-de-quiniela' ) },
        el( QuinielaSelect, props ),
        el( components.ToggleControl, {
          label: __( 'Mostrar "Datos: QueSalio.com.ar" debajo del widget', 'quesalio-resultados-de-quiniela' ),
          help: __( 'Nos ayuda a mantenerlo gratis.', 'quesalio-resultados-de-quiniela' ),
          checked: props.attributes.credit,
          onChange: value => props.setAttributes( { credit: value } ),
          __nextHasNoMarginBottom: true
        } )
      )
    );
  }

  // Clicks over the iframe would go into it, and the block could never be selected again
  function Preview( props ) {
    return el( 'div', { style: { pointerEvents: 'none' } },
      el( ServerSideRender, { block: BLOCK_NAME, attributes: props.attributes } )
    );
  }

  function Edit( props ) {
    const blockProps = blockEditor.useBlockProps();
    const body = props.attributes.quiniela
      ? el( Preview, props )
      : el( components.Placeholder, { label: __( 'QueSalio Resultados de Quiniela', 'quesalio-resultados-de-quiniela' ), icon: 'editor-table' }, el( QuinielaSelect, props ) );
    return el( 'div', blockProps, el( Settings, props ), body );
  }

  blocks.registerBlockType( BLOCK_NAME, { edit: Edit, save: () => null } );
} )( window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor, window.wp.serverSideRender, window.wp.i18n );
