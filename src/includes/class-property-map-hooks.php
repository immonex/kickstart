<?php
/**
 * Class Property_Map_Hooks
 *
 * @package immonex\Kickstart
 */

namespace immonex\Kickstart;

/**
 * Property map related actions, filters and shortcodes.
 */
class Property_Map_Hooks extends Property_Component_Hooks {

	/**
	 * Base name for frontend component instance IDs
	 */
	const FE_COMPONENT_ID_BASENAME = 'inx-property-map';

	/**
	 * Related property map object
	 *
	 * @var \immonex\Kickstart\Property_Map
	 */
	private $property_map;

	/**
	 * Constructor
	 *
	 * @since 1.2.0
	 *
	 * @param mixed[]  $config Various component configuration data.
	 * @param object[] $utils Helper/Utility objects.
	 */
	public function __construct( $config, $utils ) {
		parent::__construct( $config, $utils );

		$this->property_map = new Property_Map( $config, $utils );

		/**
		 * Plugin-specific actions and filters
		 */

		add_action( 'inx_render_property_map', [ $this, 'render_property_map' ] );

		// Internal Hook.
		add_filter( 'inx_get_property_map_markers', [ $this, 'get_property_map_markers' ], 10, 2 );

		/**
		 * Shortcodes
		 */

		add_shortcode( 'inx-property-map', [ $this, 'shortcode_property_map' ] );
	} // __construct

	/**
	 * Display the rendered property map (action based).
	 *
	 * @since 1.2.0
	 *
	 * @param mixed[] $atts Rendering attributes.
	 */
	public function render_property_map( $atts = [] ) {
		if ( ! is_array( $atts ) ) {
			$atts = [];
		}
		$template = ! empty( $atts['template'] ) ? $atts['template'] : Property_Map::DEFAULT_TEMPLATE;

		$atts = array_merge(
			$atts,
			$this->add_rendered_instance( $template, $atts )
		);

		echo $this->property_map->render( $template, $atts );
	} // render_property_map

	/**
	 * Return a set of property map markers (filter callback).
	 *
	 * @since 1.6.0
	 *
	 * @param mixed[] $markers Empty array.
	 * @param mixed[] $atts    Rendering attributes.
	 */
	public function get_property_map_markers( $markers = [], $atts = [] ) {
		return $this->property_map->get_markers( $atts );
	} // get_property_map_markers

	/**
	 * Return a rendered property map (based on the shortcode
	 * [inx-property-map]).
	 *
	 * @since 1.2.0
	 *
	 * @param mixed[] $atts Rendering Attributes.
	 *
	 * @return string Rendered shortcode contents.
	 */
	public function shortcode_property_map( $atts ) {
		$prefix                     = $this->config['public_prefix'];
		$query_and_search_var_names = apply_filters( 'inx_special_query_vars', [], $prefix );
		if ( empty( $query_and_search_var_names ) || ! is_array( $query_and_search_var_names ) ) {
			$query_and_search_var_names = [];
		}

		$property_search      = new Property_Search( $this->config, $this->utils );
		$search_form_elements = $property_search->get_search_form_elements();

		if ( count( $search_form_elements ) > 0 ) {
			foreach ( $search_form_elements as $key => $element ) {
				if ( ! empty( $element['enabled'] ) ) {
					$query_and_search_var_names[] = "{$prefix}search-{$key}";
				}
			}
		}

		/**
		 * Create an array of supported shortcode attributes.
		 */
		$supported_atts = [
			'cid'                  => '',
			'template'             => Property_Map::DEFAULT_TEMPLATE,
			'type'                 => $this->config['property_list_map_type'],
			'options'              => '',
			'lat'                  => $this->config['property_list_map_lat'],
			'lng'                  => $this->config['property_list_map_lng'],
			'zoom'                 => $this->config['property_list_map_zoom'],
			'auto_fit'             => $this->config['property_list_map_auto_fit'],
			'enable_clustering'    => $this->config['property_list_map_enable_clustering'],
			'cluster_distance'     => $this->config['property_list_map_cluster_distance'],
			'cluster_min_distance' => $this->config['property_list_map_cluster_min_distance'],
			'require-consent'      => $this->config['maps_require_consent'],
			'marker_fill_color'    => Property_Map::LIST_MAP_MARKER_FILL_COLOR,
			'marker_fill_opacity'  => Property_Map::LIST_MAP_MARKER_FILL_OPACITY,
			'marker_stroke_color'  => Property_Map::LIST_MAP_MARKER_STROKE_COLOR,
			'marker_stroke_width'  => Property_Map::LIST_MAP_MARKER_STROKE_WIDTH,
			'marker_scale'         => Property_Map::LIST_MAP_MARKER_SCALE,
			'marker_icon_url'      => '',
			'google_api_key'       => $this->config['google_api_key'],
			'disable_links'        => '',
			'is_preview'           => false,
		];
		foreach ( $query_and_search_var_names as $var_name ) {
			$supported_atts[ $var_name ] = '';
		}

		// Add prefixes to user shortcode attributes (except specific tags above).
		$prefixed_atts = [];
		if ( is_array( $atts ) && count( $atts ) > 0 ) {
			foreach ( $atts as $key => $value ) {
				if ( isset( $supported_atts[ $key ] ) ) {
					$prefixed_atts[ $key ] = $value;
				} elseif ( in_array( "{$prefix}search-{$key}", $query_and_search_var_names, true ) ) {
					$prefixed_atts[ "{$prefix}search-{$key}" ] = $value;
				} else {
					$prefixed_atts[ "{$prefix}{$key}" ] = $value;
				}
			}
		}
		$shortcode_atts = $this->utils['string']->decode_special_chars(
			shortcode_atts( $supported_atts, $prefixed_atts, "{$prefix}property-map" )
		);
		$template       = ! empty( $shortcode_atts['template'] ) ?
			$shortcode_atts['template'] :
			Property_Map::DEFAULT_TEMPLATE;

		$shortcode_atts = array_map(
			function ( $value ) {
				return esc_attr( $value );
			},
			$shortcode_atts
		);

		$shortcode_atts = array_merge(
			$shortcode_atts,
			$this->add_rendered_instance( $template, array_filter( $shortcode_atts ) )
		);

		return $this->property_map->render( $template, $shortcode_atts );
	} // shortcode_property_map

} // Property_Map_Hooks
