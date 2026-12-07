<?php
/**
 * CMB2-based property edit form
 *
 * @package immonex\Kickstart
 */

namespace immonex\Kickstart;

/**
 * Property edit form (WP backend).
 */
class Property_Backend_Form {

	/**
	 * Array of bootstrap data
	 *
	 * @var mixed[]
	 */
	private $data;

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @param mixed[] $bootstrap_data Plugin bootstrap data.
	 */
	public function __construct( $bootstrap_data = [] ) {
		$this->data = $bootstrap_data;

		// Set an alternative URL for CMB2 includes (JS, CSS) in development environments.
		add_filter( 'cmb2_meta_box_url', [ $this, 'set_cmb2_dev_meta_box_url' ] );

		// Setup CMB2 meta boxes.
		add_action( 'cmb2_admin_init', [ $this, 'setup_meta_boxes' ] );

		// Extend attachment data if required.
		add_filter( 'cmb2_override__inx_gallery_images_meta_value', [ $this, 'maybe_extend_attachment_array' ], 10, 4 );
		add_filter( 'cmb2_override__inx_floor_plans_meta_value', [ $this, 'maybe_extend_attachment_array' ], 10, 4 );
		add_filter( 'cmb2_override__inx_epass_images_meta_value', [ $this, 'maybe_extend_attachment_array' ], 10, 4 );
		add_filter( 'cmb2_override__inx_file_attachments_meta_value', [ $this, 'maybe_extend_attachment_array' ], 10, 4 );
		add_filter( 'cmb2_override__inx_videos_meta_value', [ $this, 'move_nested_oembed_values_on_load' ], 10, 4 );
		add_filter( 'cmb2_override__inx_videos_meta_save', [ $this, 'move_nested_oembed_values_on_save' ], 10, 4 );
	} // __construct

	/**
	 * Set an alternative CMB2 JS/CSS url in development environments
	 * (filter callback).
	 *
	 * @since 1.0.0
	 *
	 * @param string $url Original URL.
	 *
	 * @return string Possibly alternative URL.
	 */
	public function set_cmb2_dev_meta_box_url( $url ) {
		if ( false === strpos( $url, 'plugins/' ) ) {
			return plugin_dir_url( $this->data['plugin_main_file'] ) . 'vendor/cmb2/cmb2';
		}

		return $url;
	} // set_cmb2_dev_meta_box_url

	/**
	 * Set up CMB2 meta boxes used in the backend form.
	 *
	 * @since 1.0.0
	 *
	 * @link https://github.com/CMB2/CMB2/wiki/Field-Types
	 */
	public function setup_meta_boxes() {
		$prefix = '_' . $this->data['plugin_prefix'];

		$extra_descriptions = new_cmb2_box(
			[
				'id'           => 'extra_descriptions',
				'title'        => __( 'Extra Descriptions', 'immonex-kickstart' ),
				'object_types' => [ $this->data['property_post_type_name'] ],
				'context'      => 'normal',
				'priority'     => 'core',
				'show_names'   => true,
			]
		);

		$extra_description_fields = [
			[
				'name'    => __( 'Location', 'immonex-kickstart' ),
				'desc'    => '',
				'id'      => $prefix . 'location_descr',
				'type'    => 'wysiwyg',
				'options' => [
					'textarea_rows' => 5,
					'teeny'         => true,
				],
			],
			[
				'name'    => __( 'Features', 'immonex-kickstart' ),
				'desc'    => '',
				'id'      => $prefix . 'features_descr',
				'type'    => 'wysiwyg',
				'options' => [
					'textarea_rows' => 5,
					'teeny'         => true,
				],
			],
			[
				'name'    => __( 'Miscellaneous', 'immonex-kickstart' ),
				'desc'    => '',
				'id'      => $prefix . 'misc_descr',
				'type'    => 'wysiwyg',
				'options' => [
					'textarea_rows' => 5,
					'teeny'         => true,
				],
			],
		];

		foreach ( $extra_description_fields as $field ) {
			$extra_descriptions->add_field( $field );
		}

		$core_data_boxes = [
			'core'           => __( 'Core Data', 'immonex-kickstart' ),
			'geo'            => __( 'Location/Geo', 'immonex-kickstart' ),
			'rooms'          => __( 'Rooms', 'immonex-kickstart' ),
			'areas'          => __( 'Areas', 'immonex-kickstart' ),
			'units_grouping' => __( 'Units/Grouping', 'immonex-kickstart' ),
		];

		foreach ( $core_data_boxes as $box_id => $box_title ) {
			$core_data[ $box_id ] = new_cmb2_box(
				[
					'id'           => $box_id,
					'title'        => $box_title,
					'object_types' => [ $this->data['property_post_type_name'] ],
					'context'      => 'normal',
					'priority'     => 'core',
					'show_names'   => true,
					'closed'       => true,
				]
			);
		}

		$core_data_fields = [
			[
				'box'  => 'core',
				'name' => __( 'Property ID', 'immonex-kickstart' ),
				'desc' => '',
				'id'   => $prefix . 'property_id',
				'type' => 'text_medium',
			],
			[
				'box'  => 'core',
				'name' => __( 'Translation ID', 'immonex-kickstart' ),
				'desc' => '',
				'id'   => '_immonex_translation_id',
				'type' => 'text_medium',
			],
			[
				'box'             => 'core',
				'name'            => __( 'For Sale', 'immonex-kickstart' ),
				'desc'            => '',
				'id'              => "{$prefix}is_sale",
				'type'            => 'checkbox',
				'sanitization_cb' => [ $this, 'convert_cb_value' ],
			],
			[
				'box'             => 'core',
				'name'            => __( 'Available', 'immonex-kickstart' ),
				'desc'            => '',
				'id'              => '_immonex_is_available',
				'type'            => 'checkbox',
				'sanitization_cb' => [ $this, 'convert_cb_value' ],
			],
			[
				'box'             => 'core',
				'name'            => __( 'Reserved', 'immonex-kickstart' ),
				'desc'            => '',
				'id'              => '_immonex_is_reserved',
				'type'            => 'checkbox',
				'sanitization_cb' => [ $this, 'convert_cb_value' ],
			],
			[
				'box'             => 'core',
				'name'            => __( 'Sold/Rented', 'immonex-kickstart' ),
				'desc'            => '',
				'id'              => '_immonex_is_sold',
				'type'            => 'checkbox',
				'sanitization_cb' => [ $this, 'convert_cb_value' ],
			],
			[
				'box'             => 'core',
				'name'            => __( 'Reference Property', 'immonex-kickstart' ),
				'desc'            => '',
				'id'              => '_immonex_is_reference',
				'type'            => 'checkbox',
				'sanitization_cb' => [ $this, 'convert_cb_value' ],
			],
			[
				'box'             => 'core',
				'name'            => __( 'Featured', 'immonex-kickstart' ),
				'desc'            => '',
				'id'              => '_immonex_is_featured',
				'type'            => 'checkbox',
				'sanitization_cb' => [ $this, 'convert_cb_value' ],
			],
			[
				'box'             => 'core',
				'name'            => __( 'Front Page Offer', 'immonex-kickstart' ),
				'desc'            => '',
				'id'              => '_immonex_is_front_page_offer',
				'type'            => 'checkbox',
				'sanitization_cb' => [ $this, 'convert_cb_value' ],
			],
			[
				'box'             => 'core',
				'name'            => __( 'Demo Property', 'immonex-kickstart' ),
				'desc'            => '',
				'id'              => '_immonex_is_demo',
				'type'            => 'checkbox',
				'sanitization_cb' => [ $this, 'convert_cb_value' ],
			],
			[
				'box'  => 'core',
				'name' => __( 'Import Folder', 'immonex-kickstart' ),
				'desc' => '',
				'id'   => '_immonex_import_folder',
				'type' => 'text',
			],
			[
				'box'        => 'core',
				'name'       => __( 'Build Year', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'build_year',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'core',
				'name'       => __( 'Price (primary)', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'primary_price',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'  => 'core',
				'name' => __( 'Price Time Unit', 'immonex-kickstart' ),
				'desc' => '',
				'id'   => $prefix . 'price_time_unit',
				'type' => 'text_medium',
			],
			[
				'box'             => 'core',
				'name'            => __( 'OpenImmo XML Source Code', 'immonex-kickstart' ),
				'desc'            => '',
				'id'              => '_immonex_property_xml_source',
				'type'            => 'textarea_code',
				'sanitization_cb' => false,
				'attributes'      => [
					'readonly'        => 'readonly',
					'data-codeeditor' => wp_json_encode(
						[
							'codemirror' => [
								'mode'        => 'xml',
								'autoRefresh' => true,
								'readOnly'    => 'nocursor',
							],
						]
					),
				],
			],
			[
				'box'  => 'units_grouping',
				'name' => __( 'Group ID', 'immonex-kickstart' ),
				'desc' => '',
				'id'   => '_immonex_group_id',
				'type' => 'text',
			],
			[
				'box'              => 'units_grouping',
				'name'             => __( 'Group Master Property', 'immonex-kickstart' ),
				'desc'             => '',
				'id'               => '_immonex_group_master',
				'type'             => 'select',
				'show_option_none' => __( 'no', 'immonex-kickstart' ),
				'options'          => [
					'visible'   => __( 'visible', 'immonex-kickstart' ),
					'invisible' => __( 'not visible', 'immonex-kickstart' ),
				],
			],
			[
				'box'        => 'units_grouping',
				'name'       => __( 'Group Number', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => '_immonex_group_number',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'units_grouping',
				'name'       => __( 'Units (primary)', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'primary_units',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'units_grouping',
				'name'       => __( 'Living Units', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'living_units',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'units_grouping',
				'name'       => __( 'Commercial Units', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'commercial_units',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'  => 'geo',
				'name' => __( 'Country Code', 'immonex-kickstart' ),
				'desc' => wp_sprintf(
					// translators: %s = Wikipedia URL.
					__( 'see <a href="%s" target="_blank">ISO-3166-1 ALPHA-3</a>', 'immonex-kickstart' ),
					'https://en.wikipedia.org/wiki/ISO_3166-1_alpha-3'
				),
				'id'   => '_immonex_iso_country',
				'type' => 'text_small',
			],
			[
				'box'  => 'geo',
				'name' => __( 'Latitude', 'immonex-kickstart' ),
				'desc' => '',
				'id'   => $prefix . 'lat',
				'type' => 'text_small',
			],
			[
				'box'  => 'geo',
				'name' => __( 'Longitude', 'immonex-kickstart' ),
				'desc' => '',
				'id'   => $prefix . 'lng',
				'type' => 'text_small',
			],
			[
				'box'        => 'geo',
				'name'       => __( 'Full Address', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'full_address',
				'type'       => 'text',
				'attributes' => [
					'class' => 'large-text',
				],
			],
			[
				'box'        => 'rooms',
				'name'       => __( 'Rooms (primary)', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'primary_rooms',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'rooms',
				'name'       => __( 'Bedrooms', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'bedrooms',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'rooms',
				'name'       => __( 'Living Rooms/Bedrooms', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'living_bedrooms',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'rooms',
				'name'       => __( 'Bathrooms', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'bathrooms',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'rooms',
				'name'       => __( 'Total Rooms', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'total_rooms',
				'type'       => 'text_small',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Area (primary)', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'primary_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Living Area', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'living_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Plot', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'plot_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Usable Area', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'usable_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Total Area', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'total_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Basement', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'basement_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Attic', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'attic_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Garden', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'garden_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Commercial Area', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'commercial_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Retail Area', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'retail_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Office Area', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'office_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
			[
				'box'        => 'areas',
				'name'       => __( 'Other Area', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'misc_area',
				'type'       => 'text_small',
				'after'      => '&nbsp;m²',
				'attributes' => [
					'type' => 'number',
				],
			],
		];

		foreach ( $core_data_fields as $field ) {
			$box_id = ! empty( $field['box'] ) ? $field['box'] : 'core';
			$core_data[ $box_id ]->add_field( $field );
		}

		$attachments = new_cmb2_box(
			[
				'id'           => 'attachments',
				'title'        => __( 'Media & Attachments', 'immonex-kickstart' ),
				'object_types' => [ $this->data['property_post_type_name'] ],
				'context'      => 'normal',
				'priority'     => 'core',
				'show_names'   => true,
				'closed'       => true,
			]
		);

		$attachment_fields = [
			[
				'name'       => __( 'Gallery Images', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'gallery_images',
				'type'       => 'file_list',
				'query_args' => [ 'type' => 'image' ],
			],
			[
				'name'       => __( 'Floor Plans', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'floor_plans',
				'type'       => 'file_list',
				'query_args' => [ 'type' => 'image' ],
			],
			[
				'name'       => __( 'Energy Pass Images', 'immonex-kickstart' ),
				'desc'       => '',
				'id'         => $prefix . 'epass_images',
				'type'       => 'file_list',
				'query_args' => [ 'type' => 'image' ],
			],
			[
				'name' => __( 'Document Attachments (PDF)', 'immonex-kickstart' ),
				'desc' => '',
				'id'   => $prefix . 'file_attachments',
				'type' => 'file_list',
			],
			[
				'name' => 'Videos',
				'id'   => $prefix . 'videos_title',
				'type' => 'title',
			],
		];

		foreach ( $attachment_fields as $field ) {
			$attachments->add_field( $field );
		}

		$video_group_id = $attachments->add_field(
			[
				'id'         => $prefix . 'videos',
				'type'       => 'group',
				'repeatable' => true,
				'options'    => [
					'group_title'   => 'Video {#}',
					'add_button'    => __( 'Add Video', 'immonex-kickstart' ),
					'remove_button' => __( 'Remove Video', 'immonex-kickstart' ),
					'closed'        => true,
					'sortable'      => true,
				],
			]
		);

		$video_group_fields = [
			[
				'name'    => __( 'Type/Provider', 'immonex-kickstart' ),
				'id'      => 'provider',
				'type'    => 'select',
				'options' => [
					'local'   => __( 'Local File', 'immonex-kickstart' ),
					'youtube' => 'YouTube',
					'vimeo'   => 'Vimeo',
				],
			],
			[
				'name' => 'ID',
				'id'   => 'id',
				'type' => 'text',
			],
			[
				'name' => 'URL',
				'id'   => 'url',
				'type' => 'text_url',
			],
			[
				'name' => __( 'Title', 'immonex-kickstart' ),
				'id'   => 'title',
				'type' => 'text',
			],
			[
				'name' => 'oEmbed',
				'id'   => 'video_oembed_section_title',
				'type' => 'title',
			],
			[
				'name' => '[oEmbed] ' . __( 'Title', 'immonex-kickstart' ),
				'id'   => 'oembed_title',
				'type' => 'text',
			],
			[
				'name' => '[oEmbed] ' . _x( 'Author Name', 'oEmbed Video Creator', 'immonex-kickstart' ),
				'id'   => 'oembed_author_name',
				'type' => 'text',
			],
			[
				'name' => '[oEmbed] ' . _x( 'Author URL', 'oEmbed Video Creator', 'immonex-kickstart' ),
				'id'   => 'oembed_author_url',
				'type' => 'text_url',
			],
			[
				'name' => '[oEmbed] ' . _x( 'Type', 'oEmbed', 'immonex-kickstart' ),
				'id'   => 'oembed_type',
				'type' => 'text',
			],
			[
				'name'       => '[oEmbed] ' . _x( 'Width', 'oEmbed', 'immonex-kickstart' ),
				'id'         => 'oembed_width',
				'type'       => 'text',
				'attributes' => [
					'type' => 'number',
					'min'  => 0,
				],
			],
			[
				'name'       => '[oEmbed] ' . _x( 'Height', 'oEmbed', 'immonex-kickstart' ),
				'id'         => 'oembed_height',
				'type'       => 'text',
				'attributes' => [
					'type' => 'number',
					'min'  => 0,
				],
			],
			[
				'name' => '[oEmbed] ' . _x( 'Version', 'oEmbed', 'immonex-kickstart' ),
				'id'   => 'oembed_version',
				'type' => 'text_small',
			],
			[
				'name' => '[oEmbed] ' . _x( 'Provider Name', 'oEmbed', 'immonex-kickstart' ),
				'id'   => 'oembed_provider_name',
				'type' => 'text',
			],
			[
				'name' => '[oEmbed] ' . _x( 'Provider URL', 'oEmbed', 'immonex-kickstart' ),
				'id'   => 'oembed_provider_url',
				'type' => 'text_url',
			],
			[
				'name'       => '[oEmbed] ' . _x( 'Thumbnail Width', 'oEmbed', 'immonex-kickstart' ),
				'id'         => 'oembed_thumbnail_width',
				'type'       => 'text',
				'attributes' => [
					'type' => 'number',
					'min'  => 0,
				],
			],
			[
				'name'       => '[oEmbed] ' . _x( 'Thumbnail Height', 'oEmbed', 'immonex-kickstart' ),
				'id'         => 'oembed_thumbnail_height',
				'type'       => 'text',
				'attributes' => [
					'type' => 'number',
					'min'  => 0,
				],
			],
			[
				'name' => '[oEmbed] ' . __( 'Thumbnail URL', 'immonex-kickstart' ),
				'id'   => 'oembed_thumbnail_url',
				'type' => 'text_url',
			],
			[
				'name'    => '[oEmbed] HTML',
				'id'      => 'oembed_html',
				'type'    => 'textarea_code',
				'options' => [
					'disable_codemirror' => true,
				],
			],
		];

		foreach ( $video_group_fields as $field ) {
			$attachments->add_group_field( $video_group_id, $field );
		}

		$attachments->add_field(
			[
				'name' => __( 'Virtual Tours', 'immonex-kickstart' ),
				'id'   => $prefix . 'virtual_tours_title',
				'type' => 'title',
			]
		);

		$virtual_tour_group_id = $attachments->add_field(
			[
				'id'         => $prefix . 'virtual_tours',
				'type'       => 'group',
				'repeatable' => true,
				'options'    => [
					'group_title'   => __( 'Virtual Tour', 'immonex-kickstart' ) . ' {#}',
					'add_button'    => __( 'Add Virtual Tour', 'immonex-kickstart' ),
					'remove_button' => __( 'Remove Virtual Tour', 'immonex-kickstart' ),
					'closed'        => true,
					'sortable'      => true,
				],
			]
		);

		$virtual_tour_group_fields = [
			[
				'name' => __( 'Title', 'immonex-kickstart' ),
				'id'   => 'title',
				'type' => 'text',
			],
			[
				'name' => 'URL',
				'id'   => 'url',
				'type' => 'text_url',
			],
			[
				'name'    => 'HTML',
				'id'      => 'embed_html',
				'type'    => 'textarea_code',
				'options' => [
					'disable_codemirror' => true,
				],
			],
		];

		foreach ( $virtual_tour_group_fields as $field ) {
			$attachments->add_group_field( $virtual_tour_group_id, $field );
		}

		$detail_repeater = new_cmb2_box(
			[
				'id'           => 'details',
				'title'        => __( 'Details', 'immonex-kickstart' ),
				'object_types' => [ $this->data['property_post_type_name'] ],
				'context'      => 'normal',
				'priority'     => 'core',
				'show_names'   => true,
				'closed'       => true,
			]
		);

		$detail_group_id = $detail_repeater->add_field(
			[
				'id'         => $prefix . 'details',
				'type'       => 'group',
				'repeatable' => true,
				'options'    => [
					'group_title'   => __( 'Detail {#}', 'immonex-kickstart' ),
					'add_button'    => __( 'Add Detail', 'immonex-kickstart' ),
					'remove_button' => __( 'Remove Detail', 'immonex-kickstart' ),
					'closed'        => true,
					'sortable'      => true,
				],
			]
		);

		$detail_group_fields = [
			[
				'name' => __( 'Group', 'immonex-kickstart' ),
				'id'   => 'group',
				'type' => 'text',
			],
			[
				'name' => __( 'Name', 'immonex-kickstart' ),
				'id'   => 'name',
				'type' => 'text',
			],
			[
				'name' => __( 'Title', 'immonex-kickstart' ),
				'id'   => 'title',
				'type' => 'text',
			],
			[
				'name' => __( 'Value', 'immonex-kickstart' ),
				'id'   => 'value',
				'type' => 'text',
			],
			[
				'name' => 'Meta JSON',
				'id'   => 'meta_json',
				'type' => 'text',
			],
		];

		foreach ( $detail_group_fields as $field ) {
			$detail_repeater->add_group_field( $detail_group_id, $field );
		}
	} // setup_meta_boxes

	/**
	 * Convert image/attachment arrays consisting of IDs only to the extended
	 * format including URLs (ID => URL).
	 *
	 * @since 1.1.0
	 *
	 * @param mixed      $org_data The original data or "cmb2_field_no_override_val"
	 *                             for retrieving the data normally.
	 * @param int        $object_id The current object ID.
	 * @param mixed[]    $args An array of arguments for retrieving the data.
	 * @param CMB2_Field $field The related field object.
	 *
	 * @return mixed Array with attachment IDs as key and URLs as value.
	 */
	public function maybe_extend_attachment_array( $org_data, $object_id, $args, $field ) {
		$data = get_post_meta( $args['id'], $args['field_id'], true );

		if ( ! is_array( $data ) || 0 === count( $data ) ) {
			return $org_data;
		}

		if ( ! is_numeric( $data[ key( $data ) ] ) ) {
			// Attachment list already contains URLs, no changes required.
			return $data;
		}

		$new_data = [];

		foreach ( $data as $att_id ) {
			$new_data[ $att_id ] = wp_get_attachment_url( $att_id );
		}

		return $new_data;
	} // maybe_extend_attachment_array

	/**
	 * Move nested oEmbed values to the top level of the related field array.
	 *
	 * @since 1.18.0
	 *
	 * @param mixed      $org_data The original data or "cmb2_field_no_override_val"
	 *                             for retrieving the data normally.
	 * @param int        $object_id The current object ID.
	 * @param mixed[]    $args An array of arguments for retrieving the data.
	 * @param CMB2_Field $field The related field object.
	 *
	 * @return mixed Array with duplicated oEmbed values (if any).
	 */
	public function move_nested_oembed_values_on_load( $org_data, $object_id, $args, $field ) {
		$data = get_post_meta( $args['id'], $args['field_id'], true );

		if ( empty( $data ) || ! is_array( $data ) ) {
			return $org_data;
		}

		foreach ( $data as $i => $field_data ) {
			if ( empty( $field_data['oembed'] ) || ! is_array( $field_data['oembed'] ) ) {
				continue;
			}

			foreach ( $field_data['oembed'] as $oembed_key => $oembed_value ) {
				$data[ $i ][ "oembed_{$oembed_key}" ] = $oembed_value;
			}

			unset( $data[ $i ]['oembed'] );
		}

		return $data;
	} // move_nested_oembed_values_on_load

	/**
	 * Move top-level oEmbed values to subarray.
	 *
	 * @since 1.18.0
	 *
	 * @param null       $override Null value by default.
	 * @param mixed[]    $a Current field data.
	 * @param mixed[]    $args An array of arguments for storing the data.
	 * @param CMB2_Field $field The related field object.
	 *
	 * @return bool Perform normal CMB2 save if true.
	 */
	public function move_nested_oembed_values_on_save( $override, $a, $args, $field ) {
		if ( empty( $a['value'] ) || ! is_array( $a['value'] ) ) {
			delete_post_meta( $a['id'], $a['field_id'] );
			return true;
		}

		foreach ( $a['value'] as $i => $field_data ) {
			if (
				! isset( $a['value'][ $i ]['oembed'] )
				|| ! is_array( ( $a['value'][ $i ]['oembed'] ) )
			) {
				$a['value'][ $i ]['oembed'] = [];
			}

			if ( empty( $field_data ) ) {
				continue;
			}

			foreach ( $field_data as $key => $value ) {
				if ( 0 === strpos( $key, 'oembed_' ) ) {
					$oembed_key = substr( $key, 7 );

					$a['value'][ $i ]['oembed'][ $oembed_key ] = $value;
					unset( $a['value'][ $i ][ $key ] );
				}
			}
		}

		update_post_meta( $a['id'], $a['field_id'], $a['value'] );

		return true;
	} // move_nested_oembed_values_on_save

	/**
	 * Convert checkbox states to 0/1.
	 *
	 * @since 1.4.17-beta
	 *
	 * @param string|null $value The original value.
	 * @param mixed[]     $args  Field arguments.
	 * @param CMB2_Field  $field The related field object.
	 *
	 * @return int 1 if checked, 0 if not.
	 */
	public function convert_cb_value( $value, $args, $field ) {
		return empty( $value ) ? 0 : 1;
	} // convert_cb_value

} // Property_Backend_Form
