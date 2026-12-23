<?php
/**
 * The classic widget: the quiniela and the credit, for sites with the Classic Widgets plugin or an old theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The results widget as a classic widget.
 */
class Quesalio_Widget_Classic extends WP_Widget {

	/**
	 * Its name and description in Apariencia › Widgets.
	 */
	public function __construct() {
		parent::__construct(
			'quesalio_widget',
			__( 'QueSalio Resultados de Quiniela', 'quesalio-resultados-de-quiniela' ),
			array( 'description' => __( 'Las cabezas de hoy de la quiniela de tu provincia y de la Nacional.', 'quesalio-resultados-de-quiniela' ) )
		);
	}

	/**
	 * The widget on the site.
	 *
	 * @param array $args     The sidebar's wrappers.
	 * @param array $instance The saved settings.
	 */
	public function widget( $args, $instance ) {
		$html = quesalio_widget_embed( isset( $instance['quiniela'] ) ? $instance['quiniela'] : '', ! empty( $instance['credit'] ) );
		if ( '' === $html ) {
			return;
		}
		echo $args['before_widget'] . $html . $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the theme's wrappers, and quesalio_widget_embed escapes every value.
	}

	/**
	 * The settings form.
	 *
	 * @param array $instance The saved settings.
	 * @return string
	 */
	public function form( $instance ) {
		$current = isset( $instance['quiniela'] ) ? $instance['quiniela'] : '';
		$credit  = ! empty( $instance['credit'] );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'quiniela' ) ); ?>"><?php esc_html_e( 'Quiniela:', 'quesalio-resultados-de-quiniela' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'quiniela' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'quiniela' ) ); ?>">
				<option value=""><?php esc_html_e( 'Elegí una quiniela', 'quesalio-resultados-de-quiniela' ); ?></option>
				<?php foreach ( quesalio_widget_options() as $option ) : ?>
					<option value="<?php echo esc_attr( $option['value'] ); ?>" <?php selected( $current, $option['value'] ); ?>><?php echo esc_html( $option['label'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<input class="checkbox" type="checkbox" id="<?php echo esc_attr( $this->get_field_id( 'credit' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'credit' ) ); ?>" value="1" <?php checked( $credit ); ?>>
			<label for="<?php echo esc_attr( $this->get_field_id( 'credit' ) ); ?>"><?php esc_html_e( 'Mostrar "Datos: QueSalio.com.ar" debajo del widget (nos ayuda a mantenerlo gratis)', 'quesalio-resultados-de-quiniela' ); ?></label>
		</p>
		<?php
		return '';
	}

	/**
	 * The settings as saved: a quiniela the catalog has, and the credit as a boolean.
	 *
	 * @param array $new_instance The submitted settings.
	 * @param array $old_instance The previous settings.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$slug = isset( $new_instance['quiniela'] ) ? sanitize_key( $new_instance['quiniela'] ) : '';
		return array(
			'quiniela' => array_key_exists( $slug, quesalio_widget_catalog() ) ? $slug : '',
			'credit'   => ! empty( $new_instance['credit'] ),
		);
	}
}
