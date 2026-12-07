<?php
/**
 * Class Property_Map
 *
 * @package immonex\Kickstart
 */

namespace immonex\Kickstart;

/**
 * Property Map Rendering.
 */
class Property_Map {

	/**
	 * Default property map template file
	 */
	const DEFAULT_TEMPLATE = 'property-list/map';

	/**
	 * List map types
	 */
	const LIST_MAP_TYPES = [ 'osm', 'osm_german', 'osm_otm', 'gmap', 'gmap_terrain', 'gmap_hybrid' ];

	/**
	 * Overview/List map zoom (min, max, default)
	 */
	const LIST_MAP_ZOOM = [ 2, 19, 12 ];

	/**
	 * Overview/List map cluster distance (min, max, default)
	 */
	const LIST_MAP_CLUSTER_DISTANCE = [ 5, 250, 50 ];

	/**
	 * List map default marker fill color
	 */
	const LIST_MAP_MARKER_FILL_COLOR = '#E77906';

	/**
	 * List map default marker fill opacity
	 */
	const LIST_MAP_MARKER_FILL_OPACITY = .8;

	/**
	 * List map default marker stroke color
	 */
	const LIST_MAP_MARKER_STROKE_COLOR = '#404040';

	/**
	 * List map default marker stroke width
	 */
	const LIST_MAP_MARKER_STROKE_WIDTH = 3;

	/**
	 * List map default marker scale
	 */
	const LIST_MAP_MARKER_SCALE = .75;

	/**
	 * OPTIONAL list map marker icon file (relative to the SKIN folder)
	 */
	const LIST_MAP_MARKER_ICON = 'images/map-location-pin.png';

	/**
	 * Various component configuration data
	 *
	 * @var mixed[]
	 */
	private $config;

	/**
	 * Helper/Utility objects
	 *
	 * @var object[]
	 */
	private $utils;

	/**
	 * API object
	 *
	 * @var \immonex\Kickstart\API
	 */
	private $api;

	/**
	 * Constructor
	 *
	 * @since 1.2.0
	 *
	 * @param mixed[]  $config Various component configuration data.
	 * @param object[] $utils Helper/Utility objects.
	 */
	public function __construct( $config, $utils ) {
		$this->config = $config;
		$this->utils  = $utils;
		$this->api    = new API( $config, $utils );
	} // __construct

	/**
	 * Render a property map (PHP template).
	 *
	 * @since 1.2.0
	 *
	 * @param string  $template Template file name (without suffix).
	 * @param mixed[] $atts     Rendering attributes.
	 *
	 * @return string Rendered contents (HTML).
	 */
	public function render( $template = '', $atts = [] ) {
		$prefix = $this->config['public_prefix'];

		if ( empty( $template ) ) {
			$template = self::DEFAULT_TEMPLATE;
		}

		$atts          = apply_filters( 'inx_apply_auto_rendering_atts', $atts );
		$marker_set_id = ! empty( $atts['cid'] ) ? $atts['cid'] : 'inx-property-map';

		/**
		 * Except for preview/sample purposes, initial marker data are NOT directly
		 * delivered within the page source anymore (get_markers).
		 */
		$markers = [];

		$map_option_string = ! empty( $atts['options'] ) ? $atts['options'] : '';
		unset( $atts['options'] );

		$map_type = ! empty( $atts['type'] ) && in_array( $atts['type'], self::LIST_MAP_TYPES, true ) ?
			$atts['type'] : $this->config['property_list_map_type'];
		unset( $atts['type'] );

		if (
			false !== strpos( $map_type, 'gmap' )
			&& empty( $this->config['google_api_key'] )
		) {
			$map_type = self::LIST_MAP_TYPES[0];
		}

		wp_add_inline_script(
			"{$prefix}frontend",
			'inx_maps = { ...inx_maps, ...' . wp_json_encode( [ $marker_set_id => (object) $markers ] ) . ' };'
		);

		$atts = apply_filters(
			'inx_property_list_map_atts',
			array_merge(
				[
					'type'                 => $map_type,
					'options'              => $this->get_map_options( $map_type, $map_option_string ),
					'lat'                  => $this->config['property_list_map_lat'],
					'lng'                  => $this->config['property_list_map_lng'],
					'zoom'                 => $this->config['property_list_map_zoom'],
					'auto_fit'             => $this->config['property_list_map_auto_fit'],
					'enable_clustering'    => $this->config['property_list_map_enable_clustering'],
					'cluster_distance'     => $this->config['property_list_map_cluster_distance'],
					'cluster_min_distance' => $this->config['property_list_map_cluster_min_distance'],
					'require-consent'      => $this->config['maps_require_consent'],
					'marker_set_id'        => $marker_set_id,
					'marker_fill_color'    => self::LIST_MAP_MARKER_FILL_COLOR,
					'marker_fill_opacity'  => self::LIST_MAP_MARKER_FILL_OPACITY,
					'marker_stroke_color'  => self::LIST_MAP_MARKER_STROKE_COLOR,
					'marker_stroke_width'  => self::LIST_MAP_MARKER_STROKE_WIDTH,
					'marker_scale'         => self::LIST_MAP_MARKER_SCALE,
					'marker_icon_url'      => $this->utils['template']->get_template_file_url( self::LIST_MAP_MARKER_ICON ),
					'google_api_key'       => $this->config['google_api_key'],
				],
				$atts
			)
		);

		foreach ( [ 'auto_fit', 'enable_clustering', 'require-consent' ] as $bool_att ) {
			if ( is_bool( $atts[ $bool_att ] ) ) {
				continue;
			}

			$atts[ $bool_att ] = in_array( (string) $atts[ $bool_att ], [ 'true', '1' ], true );
		}

		if ( $atts['enable_clustering'] ) {
			$atts['cluster_distance']     = (int) $atts['cluster_distance'];
			$atts['cluster_min_distance'] = (int) $atts['cluster_min_distance'];

			if ( $atts['cluster_distance'] < self::LIST_MAP_CLUSTER_DISTANCE[0] ) {
				$atts['cluster_distance'] = self::LIST_MAP_CLUSTER_DISTANCE[0];
			} elseif ( $atts['cluster_distance'] > self::LIST_MAP_CLUSTER_DISTANCE[1] ) {
				$atts['cluster_distance'] = self::LIST_MAP_CLUSTER_DISTANCE[1];
			}

			if ( $atts['cluster_min_distance'] < 0 ) {
				$atts['cluster_min_distance'] = 0;
			} elseif ( $atts['cluster_min_distance'] > $atts['cluster_distance'] ) {
				$atts['cluster_min_distance'] = $atts['cluster_distance'];
			}
		}

		if ( ! empty( $atts['is_preview'] ) ) {
			$atts['preview_markers'] = $this->get_markers( $atts );
		}

		$template_data = array_merge(
			$this->config,
			$atts
		);

		return $this->utils['template']->render_php_template( $template, $template_data, $this->utils );
	} // render

	/**
	 * Return OpenLayers/provider source specific JS map options. Split an (optional)
	 * option string into an array and replace default values with the provided ones.
	 *
	 * @see https://openlayers.org/en/latest/apidoc/module-ol_source_OSM-OSM.html
	 * @see https://openlayers.org/en/latest/apidoc/module-ol_source_Google-Google.html
	 *
	 * @since 1.9.13-beta
	 *
	 * @param string $map_type      Map type (osm or google).
	 * @param string $option_string Optional comma-separated key/value list of map options
	 *                              (shortcode).
	 *
	 * @return mixed[] Map options.
	 */
	public function get_map_options( $map_type, $option_string = '' ) {
		$locale = substr( str_replace( '_', '-', determine_locale() ), 0, 5 );
		$region = substr( $locale, -2 );

		$defaults = apply_filters(
			'inx_property_list_map_options',
			[
				'osm'          => [
					'crossOrigin' => 'anonymous',
					'maxZoom'     => self::LIST_MAP_ZOOM[1],
					'opaque'      => true,
				],
				'osm_german'   => [
					'crossOrigin'  => 'null',
					'maxZoom'      => self::LIST_MAP_ZOOM[1],
					'opaque'       => true,
					'url'          => 'https://tile.openstreetmap.de/{z}/{x}/{y}.png',
					'attributions' => __( 'Data from <a href="https://www.openstreetmap.org/">OpenStreetMap</a> - Published under <a href="https://opendatacommons.org/licenses/odbl/">ODbL</a>', 'immonex-kickstart' ),
				],
				'osm_otm'      => [
					'crossOrigin'  => 'anonymous',
					'maxZoom'      => 15,
					'opaque'       => true,
					'url'          => 'https://{a-c}.tile.opentopomap.org/{z}/{x}/{y}.png',
					'attributions' => __( 'map data: © <a href="https://openstreetmap.org/copyright" target="_blank">OpenStreetMap</a> contributors, <a href="https://viewfinderpanoramas.org/" target="_blank">SRTM</a> | map style: © <a href="https://opentopomap.org" target="_blank">OpenTopoMap</a> (<a href="https://creativecommons.org/licenses/by-sa/3.0/"">CC-BY-SA</a>)', 'immonex-kickstart' ),
				],
				'gmap'         => [
					'mapType'  => 'roadmap',
					'language' => $locale,
					'region'   => $region,
				],
				'gmap_terrain' => [
					'mapType'    => 'terrain',
					'language'   => $locale,
					'region'     => $region,
					'layerTypes' => [ 'layerRoadmap' ],
				],
				'gmap_hybrid'  => [
					'mapType'    => 'satellite',
					'language'   => $locale,
					'region'     => $region,
					'layerTypes' => [ 'layerRoadmap' ],
				],
			]
		);

		$map_options = isset( $defaults[ $map_type ] ) ? $defaults[ $map_type ] : [];

		$filter_func = function ( $value ) {
			return ! in_array( $value, [ '', null ], true );
		};

		if ( ! trim( $option_string ) ) {
			return array_filter( $map_options, $filter_func );
		}

		$ext_options = $this->utils['string']->split_list_string( $option_string, 'key_value' );

		if ( ! empty( $ext_options ) && is_array( $ext_options ) ) {
			$map_options = array_merge( $map_options, $ext_options );
		}

		return array_filter( $map_options, $filter_func );
	} // get_map_options

	/**
	 * Generate a set of property marker data.
	 *
	 * @since 1.6.0
	 *
	 * @param mixed[] $atts Rendering attributes.
	 *
	 * @return mixed[] Marker set.
	 */
	public function get_markers( $atts ) {
		global $wp_query;

		if ( ! is_array( $atts ) ) {
			$atts = [];
		}

		$atts = array_merge(
			$atts,
			[ 'fields' => 'ids' ]
		);
		if ( empty( $atts['type'] ) ) {
			$atts['type'] = 'coords';
		}

		$property      = new Property( false, $this->config, $this->utils );
		$cache_enabled = ! $this->utils['data']->get_query_var_value( "{$this->config['public_prefix']}disable-cache" )
			&& empty( $atts[ "{$this->config['public_prefix']}disable-cache" ] )
			&& empty( $atts['disable_cache'] )
			&& apply_filters( 'inxkick_enable_map_marker_cache', $this->config['performance_enable_map_marker_cache'] );

		if ( $cache_enabled ) {
			$cache_key = $this->get_cache_key( $atts );
			$markers   = apply_filters( 'inx_cache_get_transient', '', $cache_key );

			if ( ! empty( $markers ) && 'full' === $atts['type'] ) {
				/**
				 * Perform a quick check regarding missing thumbnail images of
				 * cached markers (add if available).
				 */
				$cnt = 0;

				foreach ( $markers as $post_id => $marker ) {
					++$cnt;
					if ( 50 <= $cnt ) {
						break;
					}

					if ( isset( $marker['thumbnail_url'] ) && ! $marker['thumbnail_url'] ) {
						$thumbnail_url = get_the_post_thumbnail_url( $post_id );

						if ( $thumbnail_url ) {
							$markers[ $post_id ]['thumbnail_url'] = $thumbnail_url;
							update_post_meta( $post_id, '_inx_list_map_marker', $markers[ $post_id ] );
						}
					}
				}
			}

			if ( ! empty( $markers ) ) {
				$this->add_property_urls( $markers, $atts, $property );
				return $markers;
			}
		}

		$markers      = [];
		$property_ids = ! empty( $atts['id'] ) ?
			array_filter( explode( ',', $atts['id'] ) ) :
			apply_filters( 'inx_get_properties', [], $atts );

		if ( ! empty( $property_ids ) ) {
			foreach ( $property_ids as $i => $post_id ) {
				$marker = 'coords' === $atts['type'] ?
					get_post_meta( $post_id, '_inx_list_map_marker_coords', true ) :
					get_post_meta( $post_id, '_inx_list_map_marker', true );

				if ( ! empty( $marker ) ) {
					if ( isset( $marker['thumbnail_url'] ) && ! $marker['thumbnail_url'] ) {
						$thumbnail_url = get_the_post_thumbnail_url( $post_id );

						if ( $thumbnail_url ) {
							$marker['thumbnail_url'] = $thumbnail_url;
							update_post_meta( $post_id, '_inx_list_map_marker', $marker );
						}
					}

					$markers[ $post_id ] = $marker;
					continue;
				}

				if ( ! isset( $property_coords ) ) {
					$property_coords = $this->api->get_all_property_coords();
				}
				if ( ! isset( $property_coords[ $post_id ] ) ) {
					continue;
				}
				$lat = $property_coords[ $post_id ]['lat'];
				$lng = $property_coords[ $post_id ]['lng'];

				$property->set_post( $post_id );

				if ( ! isset( $all_property_type_terms ) ) {
					$all_property_type_terms = $this->utils['data']->get_all_terms_grouped_by_property( 'inx_property_type' );
				}
				$property_type = ! empty( $all_property_type_terms[ $post_id ] ) ?
					array_shift( $all_property_type_terms[ $post_id ] ) : '';

				if ( 'coords' === $atts['type'] ) {
					$marker_coords = [ $lat, $lng ];
					update_post_meta( $post_id, '_inx_list_map_marker_coords', $marker_coords );
					$markers[ $post_id ] = $marker_coords;
				} else {
					$marker = [
						'title'         => get_the_title( $post_id ),
						'type'          => $property_type,
						'lat'           => $lat,
						'lng'           => $lng,
						'thumbnail_url' => get_the_post_thumbnail_url( $post_id ),
						'is_available'  => get_post_meta( $post_id, '_immonex_is_available', true ),
						'is_reference'  => get_post_meta( $post_id, '_immonex_is_reference', true ),
					];
					update_post_meta( $post_id, '_inx_list_map_marker', $marker );
					$markers[ $post_id ] = $marker;
				}
			}
		}

		if ( $cache_enabled ) {
			do_action( 'inx_cache_set_transient', $cache_key, $markers );
		}

		$this->add_property_urls( $markers, $atts, $property );

		return $markers;
	} // get_markers

	/**
	 * Extend the marker data by current property detail view URLs.
	 *
	 * @since 1.17.14
	 *
	 * @param mixed[]                     $markers  Marker set.
	 * @param mixed[]                     $atts     Rendering attributes.
	 * @param \immonex\Kickstart\Property $property Property instance.
	 */
	private function add_property_urls( &$markers, $atts, $property ) {
		if ( 'full' !== $atts['type'] || ! is_array( $markers ) || empty( $markers ) ) {
			return;
		}

		$disable_links = ! empty( $atts['disable_links'] ) ? strtolower( $atts['disable_links'] ) : '';

		foreach ( $markers as $post_id => $marker ) {
			$property_url = '';
			$is_available = isset( $marker['is_available'] ) ?
				$marker['is_available'] :
				get_post_meta( $post_id, '_immonex_is_available', true );
			$is_reference = isset( $marker['is_reference'] ) ?
				$marker['is_reference'] :
				get_post_meta( $post_id, '_immonex_is_reference', true );

			if (
				'all' !== $disable_links
				&& ( 'unavailable' !== $disable_links || ! $is_available )
				&& ( 'references' !== $disable_links || ! $is_reference )
			) {
				$has_detail_view = ! empty( $this->config['disable_detail_view_states'] ) ?
					apply_filters( 'inx_has_detail_view', true, $post_id ) : true;
				$property_url    = $has_detail_view ?
					$property->extend_url( get_post_permalink( $post_id ), false, $atts ) : '';
			}

			$markers[ $post_id ]['url'] = $property_url;

			// Remove not longer necessary marker data (for performance reasons).
			if ( isset( $markers[ $post_id ]['is_available'] ) ) {
				unset( $markers[ $post_id ]['is_available'] );
			}
			if ( isset( $markers[ $post_id ]['is_reference'] ) ) {
				unset( $markers[ $post_id ]['is_reference'] );
			}
		}
	} // add_property_urls

	/**
	 * Generate a cache key (MD5 hash) for a given set of attributes and GET
	 * variables.
	 *
	 * @since 1.14.9-beta
	 *
	 * @param mixed[] $atts Rendering attributes.
	 *
	 * @return string Cache key.
	 */
	private function get_cache_key( $atts ) {
		$hash_str = '';

		// Internal filters.
		$include = apply_filters(
			'inxkick_cache_key_include_query_vars',
			[
				'id',
				'type',
				'disable_links',
				'fields',
			],
			'property_map',
			$atts
		);
		$exclude = apply_filters(
			'inxkick_cache_key_exclude_query_vars',
			[
				'inx-limit-page',
				'inx-r-cidata',
			],
			'property_map',
			$atts
		);

		foreach ( $include as $key ) {
			$value = ! empty( $atts[ $key ] ) ? $atts[ $key ] : '-';

			if ( ! is_string( $value ) ) {
				$value = wp_json_encode( $value, 0, 2 );
			}

			$hash_str .= $value ? "{$key}:{$value};" : "{$key}:-;";
		}

		if ( ! empty( $_GET ) ) {
			foreach ( $_GET as $key => $value ) {
				if (
					'inx-' !== substr( $key, 0, 4 )
					|| in_array( $key, $exclude, true )
				) {
					continue;
				}

				if ( ! is_string( $value ) ) {
					$value = wp_json_encode( $value, 0, 2 );
				}

				$key       = substr( $key, 11 );
				$hash_str .= "{$key}:{$value};";
			}
		}

		return 'inxkick_mm_cache_' . md5( $hash_str );
	} // get_cache_key

} // Property_Map
