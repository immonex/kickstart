<?php
/**
 * Class WP_Bootstrap
 *
 * @package immonex\Kickstart
 */

namespace immonex\Kickstart;

/**
 * Register plugin-specific menus, custom post types and taxonomies.
 */
class WP_Bootstrap {

	const ENABLE_LOCATION_TERM_EXTRA_FIELDS = false;

	/**
	 * Array of bootstrap data
	 *
	 * @var mixed[]
	 */
	private $data;

	/**
	 * Prefix for custom post type and taxonomy names
	 *
	 * @var string
	 */
	private $prefix;

	/**
	 * Main plugin object
	 *
	 * @var \immonex\Kickstart\Kickstart
	 */
	private $plugin;

	/**
	 * Location term extra field definitions
	 *
	 * @var mixed[]
	 */
	private $location_term_extra_fields;

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @param mixed[]                      $bootstrap_data Plugin bootstrap data.
	 * @param \immonex\Kickstart\Kickstart $plugin Main plugin object.
	 */
	public function __construct( $bootstrap_data, $plugin ) {
		$this->data   = is_array( $bootstrap_data ) ? $bootstrap_data : [];
		$this->prefix = $bootstrap_data['plugin_prefix'];
		$this->plugin = $plugin;

		add_action( 'admin_menu', [ $this, 'add_menu_items' ] );
		add_action( 'init', [ $this, 'register_taxonomies' ], 10 );
		add_action( 'init', [ $this, 'register_custom_post_types' ], 10 );
		add_action( 'init', [ $this, 'register_image_sizes' ] );
		add_action( 'widgets_init', [ $this, 'register_sidebars' ] );
		add_action(
			'manage_' . $bootstrap_data['property_post_type_name'] . '_posts_custom_column',
			[ $this, 'add_posts_custom_columns' ]
		);

		// The following location term extra fields MAY be used in future releases.
		add_action( $this->prefix . 'location_add_form_fields', [ $this, 'add_location_term_extra_fields' ] );
		add_action( $this->prefix . 'location_edit_form_fields', [ $this, 'add_location_term_extra_fields' ], 10, 2 );
		add_action( 'created_' . $this->prefix . 'location', [ $this, 'save_location_term_extra_fields' ] );
		add_action( 'edited_' . $this->prefix . 'location', [ $this, 'save_location_term_extra_fields' ] );

		add_filter(
			'manage_edit-' . $bootstrap_data['property_post_type_name'] . '_columns',
			[ $this, 'add_posts_custom_columns_header_footer' ]
		);
		add_filter(
			'manage_edit-' . $bootstrap_data['property_post_type_name'] . '_sortable_columns',
			[ $this, 'add_posts_custom_sortable_columns' ]
		);
		add_filter( 'request', [ $this, 'custom_columns_orderby' ] );
		add_filter( 'parent_file', [ $this, 'set_current_menu' ] );
		add_filter( 'body_class', [ $this, 'check_body_classes' ], 90 );

		add_filter( 'inx_get_post_types', [ $this, 'get_post_types' ], 10, 2 );
		add_filter( 'inx_get_taxonomies', [ $this, 'get_taxonomies' ] );

		add_filter( 'custom_menu_order', '__return_true' );
		add_filter( 'custom_menu_order', [ $this, 'adjust_submenu_order' ] );
	} // __construct

	/**
	 * Return an array with all Kickstart post types [inx_*] (filter callback).
	 *
	 * @since 1.0.0
	 *
	 * @param mixed[] $post_types Empty array.
	 * @param string  $output     Optional output format (default 'names'
	 *                            or 'objects').
	 *
	 * @return mixed[] Kickstart post types.
	 */
	public function get_post_types( $post_types, $output = 'names' ) {
		$arguments = [
			'public'   => true,
			'_builtin' => false,
		];

		$all_post_types = get_post_types( $arguments, 'objects' );
		$post_types     = [];

		foreach ( $all_post_types as $post_type ) {
			if ( strpos( $post_type->name, $this->prefix ) === 0 ) {
				if ( 'names' === $output ) {
					$post_types[ $post_type->name ] = $post_type->labels->name;
				} else {
					$post_types[] = $post_type;
				}
			}
		}

		return $post_types;
	} // get_post_types

	/**
	 * Define taxonomies for categorizing immonex properties.
	 *
	 * @since 1.0.0
	 *
	 * @return mixed[] Associative array of taxonomy definitions.
	 */
	public function get_taxonomies() {
		$enable_archive = apply_filters( 'inxkick_property_has_archive', true );

		$taxonomies = [
			$this->prefix . 'location'       => [
				'description'        => '',
				'labels'             => [
					'name'              => _x( 'Locations', 'taxonomy general name', 'immonex-kickstart' ),
					'singular_name'     => _x( 'Location', 'taxonomy singular name', 'immonex-kickstart' ),
					'all_items'         => __( 'All Locations', 'immonex-kickstart' ),
					'edit_item'         => __( 'Edit Location', 'immonex-kickstart' ),
					'view_item'         => __( 'View Location', 'immonex-kickstart' ),
					'update_item'       => __( 'Update Location', 'immonex-kickstart' ),
					'add_new_item'      => __( 'Add New Location', 'immonex-kickstart' ),
					'new_item_name'     => __( 'New Location Name', 'immonex-kickstart' ),
					'parent_item'       => __( 'Parent Location', 'immonex-kickstart' ),
					'parent_item_colon' => __( 'Parent Location:', 'immonex-kickstart' ),
					'search_items'      => __( 'Search Locations', 'immonex-kickstart' ),
					'popular_items'     => __( 'Popular Locations', 'immonex-kickstart' ),
					'not_found'         => __( 'No Locations found.', 'immonex-kickstart' ),
				],
				'public'             => true,
				'publicly_queryable' => $enable_archive,
				'show_admin_column'  => true,
				'hierarchical'       => true,
				'show_in_rest'       => true,
				'rewrite'            => [
					'slug'       => $this->plugin->tax_location_slug_rewrite,
					'with_front' => true,
				],
			],
			$this->prefix . 'type_of_use'    => [
				'description'        => '',
				'labels'             => [
					'name'              => _x( 'Types Of Use', 'taxonomy general name', 'immonex-kickstart' ),
					'singular_name'     => _x( 'Type Of Use', 'taxonomy singular name', 'immonex-kickstart' ),
					'all_items'         => __( 'All Types Of Use', 'immonex-kickstart' ),
					'edit_item'         => __( 'Edit Type Of Use', 'immonex-kickstart' ),
					'view_item'         => __( 'View Type Of Use', 'immonex-kickstart' ),
					'update_item'       => __( 'Update Type Of Use', 'immonex-kickstart' ),
					'add_new_item'      => __( 'Add New Type Of Use', 'immonex-kickstart' ),
					'new_item_name'     => __( 'New Type Of Use Name', 'immonex-kickstart' ),
					'parent_item'       => __( 'Parent Type Of Use', 'immonex-kickstart' ),
					'parent_item_colon' => __( 'Parent Type Of Use:', 'immonex-kickstart' ),
					'search_items'      => __( 'Search Types Of Use', 'immonex-kickstart' ),
					'popular_items'     => __( 'Popular Types Of Use', 'immonex-kickstart' ),
					'not_found'         => __( 'No Types Of Use found.', 'immonex-kickstart' ),
				],
				'public'             => true,
				'publicly_queryable' => $enable_archive,
				'show_admin_column'  => false,
				'hierarchical'       => false,
				'show_in_rest'       => true,
				'rewrite'            => [
					'slug'       => $this->plugin->tax_type_of_use_slug_rewrite,
					'with_front' => false,
				],
			],
			$this->prefix . 'property_type'  => [
				'description'        => '',
				'labels'             => [
					'name'              => _x( 'Property Types', 'taxonomy general name', 'immonex-kickstart' ),
					'singular_name'     => _x( 'Property Type', 'taxonomy singular name', 'immonex-kickstart' ),
					'all_items'         => __( 'All Property Types', 'immonex-kickstart' ),
					'edit_item'         => __( 'Edit Property Type', 'immonex-kickstart' ),
					'view_item'         => __( 'View Property Type', 'immonex-kickstart' ),
					'update_item'       => __( 'Update Property Type', 'immonex-kickstart' ),
					'add_new_item'      => __( 'Add New Property Type', 'immonex-kickstart' ),
					'new_item_name'     => __( 'New Property Type Name', 'immonex-kickstart' ),
					'parent_item'       => __( 'Parent Property Type', 'immonex-kickstart' ),
					'parent_item_colon' => __( 'Parent Property Type:', 'immonex-kickstart' ),
					'search_items'      => __( 'Search Property Types', 'immonex-kickstart' ),
					'popular_items'     => __( 'Popular Property Types', 'immonex-kickstart' ),
					'not_found'         => __( 'No Property Types found.', 'immonex-kickstart' ),
				],
				'public'             => true,
				'publicly_queryable' => $enable_archive,
				'show_admin_column'  => true,
				'hierarchical'       => true,
				'show_in_rest'       => true,
				'rewrite'            => [
					'slug'       => $this->plugin->tax_property_type_slug_rewrite,
					'with_front' => false,
				],
			],
			$this->prefix . 'marketing_type' => [
				'description'        => '',
				'labels'             => [
					'name'              => _x( 'Marketing Types', 'taxonomy general name', 'immonex-kickstart' ),
					'singular_name'     => _x( 'Marketing Type', 'taxonomy singular name', 'immonex-kickstart' ),
					'all_items'         => __( 'All Marketing Types', 'immonex-kickstart' ),
					'edit_item'         => __( 'Edit Marketing Type', 'immonex-kickstart' ),
					'view_item'         => __( 'View Marketing Type', 'immonex-kickstart' ),
					'update_item'       => __( 'Update Marketing Type', 'immonex-kickstart' ),
					'add_new_item'      => __( 'Add New Marketing Type', 'immonex-kickstart' ),
					'new_item_name'     => __( 'New Marketing Type Name', 'immonex-kickstart' ),
					'parent_item'       => __( 'Parent Marketing Type', 'immonex-kickstart' ),
					'parent_item_colon' => __( 'Parent Marketing Type:', 'immonex-kickstart' ),
					'search_items'      => __( 'Search Marketing Types', 'immonex-kickstart' ),
					'popular_items'     => __( 'Popular Marketing Types', 'immonex-kickstart' ),
					'not_found'         => __( 'No Marketing Types found.', 'immonex-kickstart' ),
				],
				'public'             => true,
				'publicly_queryable' => $enable_archive,
				'show_admin_column'  => true,
				'hierarchical'       => false,
				'show_in_rest'       => true,
				'rewrite'            => [
					'slug'       => $this->plugin->tax_marketing_type_slug_rewrite,
					'with_front' => false,
				],
			],
			$this->prefix . 'project'        => [
				'description'        => '',
				'labels'             => [
					'name'              => _x( 'Projects', 'taxonomy general name', 'immonex-kickstart' ),
					'singular_name'     => _x( 'Project', 'taxonomy singular name', 'immonex-kickstart' ),
					'all_items'         => __( 'All Projects', 'immonex-kickstart' ),
					'edit_item'         => __( 'Edit Project', 'immonex-kickstart' ),
					'view_item'         => __( 'View Project', 'immonex-kickstart' ),
					'update_item'       => __( 'Update Project', 'immonex-kickstart' ),
					'add_new_item'      => __( 'Add New Project', 'immonex-kickstart' ),
					'new_item_name'     => __( 'New Project', 'immonex-kickstart' ),
					'parent_item'       => __( 'Parent Project', 'immonex-kickstart' ),
					'parent_item_colon' => __( 'Parent Project:', 'immonex-kickstart' ),
					'search_items'      => __( 'Search Project', 'immonex-kickstart' ),
					'popular_items'     => __( 'Popular Projects', 'immonex-kickstart' ),
					'not_found'         => __( 'No Projects found.', 'immonex-kickstart' ),
				],
				'public'             => true,
				'publicly_queryable' => $enable_archive,
				'show_admin_column'  => false,
				'hierarchical'       => false,
				'show_in_rest'       => true,
				'rewrite'            => [
					'slug'       => $this->plugin->tax_project_slug_rewrite,
					'with_front' => false,
				],
			],
			$this->prefix . 'feature'        => [
				'description'        => '',
				'labels'             => [
					'name'              => _x( 'Features', 'taxonomy general name', 'immonex-kickstart' ),
					'singular_name'     => _x( 'Feature', 'taxonomy singular name', 'immonex-kickstart' ),
					'all_items'         => __( 'All Features', 'immonex-kickstart' ),
					'edit_item'         => __( 'Edit Feature', 'immonex-kickstart' ),
					'view_item'         => __( 'View Feature', 'immonex-kickstart' ),
					'update_item'       => __( 'Update Feature', 'immonex-kickstart' ),
					'add_new_item'      => __( 'Add New Feature', 'immonex-kickstart' ),
					'new_item_name'     => __( 'New Feature Name', 'immonex-kickstart' ),
					'parent_item'       => __( 'Parent Feature', 'immonex-kickstart' ),
					'parent_item_colon' => __( 'Parent Feature:', 'immonex-kickstart' ),
					'search_items'      => __( 'Search Features', 'immonex-kickstart' ),
					'popular_items'     => __( 'Popular Features', 'immonex-kickstart' ),
					'not_found'         => __( 'No Features found.', 'immonex-kickstart' ),
				],
				'public'             => true,
				'publicly_queryable' => $enable_archive,
				'show_admin_column'  => false,
				'hierarchical'       => false,
				'show_in_rest'       => true,
				'rewrite'            => [
					'slug'       => $this->plugin->tax_feature_slug_rewrite,
					'with_front' => false,
				],
			],
			$this->prefix . 'label'          => [
				'description'        => '',
				'labels'             => [
					'name'              => _x( 'Labels', 'taxonomy general name', 'immonex-kickstart' ),
					'singular_name'     => _x( 'Label', 'taxonomy singular name', 'immonex-kickstart' ),
					'all_items'         => __( 'All Labels', 'immonex-kickstart' ),
					'edit_item'         => __( 'Edit Label', 'immonex-kickstart' ),
					'view_item'         => __( 'View Label', 'immonex-kickstart' ),
					'update_item'       => __( 'Update Label', 'immonex-kickstart' ),
					'add_new_item'      => __( 'Add New Label', 'immonex-kickstart' ),
					'new_item_name'     => __( 'New Label Name', 'immonex-kickstart' ),
					'parent_item'       => __( 'Parent Label', 'immonex-kickstart' ),
					'parent_item_colon' => __( 'Parent Label:', 'immonex-kickstart' ),
					'search_items'      => __( 'Search Labels', 'immonex-kickstart' ),
					'popular_items'     => __( 'Popular Labels', 'immonex-kickstart' ),
					'not_found'         => __( 'No Labels found.', 'immonex-kickstart' ),
				],
				'public'             => true,
				'publicly_queryable' => $enable_archive,
				'show_admin_column'  => false,
				'hierarchical'       => false,
				'show_in_rest'       => true,
				'rewrite'            => [
					'slug'       => $this->plugin->tax_label_slug_rewrite,
					'with_front' => false,
				],
			],
		];

		return apply_filters( 'inx_taxonomies', $taxonomies );
	} // get_taxonomies

	/**
	 * Create a custom backend menu for all immonex related items.
	 *
	 * @since 1.0.0
	 */
	public function add_menu_items() {
		add_menu_page(
			$this->data['plugin_name'],
			'immonex',
			'edit_posts',
			$this->prefix . 'menu',
			'post-new.php?post_type=' . $this->data['property_post_type_name'],
			'dashicons-admin-multisite',
			5
		);

		$submenu_items = [];
		$taxonomies    = $this->get_taxonomies();
		$menu_pos_cnt  = 100;

		$submenu_items[] = [
			$this->prefix . 'menu',
			'',
			'',
			'read',
			'#inx-submenu-separator',
			'',
			$menu_pos_cnt - 1,
		];

		if ( $taxonomies && count( $taxonomies ) > 0 ) {
			foreach ( $taxonomies as $taxonomy => $args ) {
				$args = [
					$this->prefix . 'menu',
					$args['labels']['add_new_item'],
					$args['labels']['name'],
					'manage_categories',
					wp_sprintf(
						'edit-tags.php?taxonomy=%s&post_type=%s',
						$taxonomy,
						$this->data['property_post_type_name']
					),
					'',
					$menu_pos_cnt,
				];

				$submenu_items[] = $args;

				$menu_pos_cnt += 10;
			}
		}

		$submenu_items[] = [
			$this->prefix . 'menu',
			'',
			'',
			'read',
			'#inx-submenu-separator',
			'',
			899,
		];

		$submenu_items = apply_filters( 'inx_submenu_items', $submenu_items );

		if ( is_array( $submenu_items ) && count( $submenu_items ) > 0 ) {
			usort(
				$submenu_items,
				function ( $a, $b ) {
					if ( $a[6] === $b[6] ) {
						return 0;
					}
					return $a[6] < $b[6] ? -1 : 1;
				}
			);

			foreach ( $submenu_items as $item ) {
				call_user_func_array( 'add_submenu_page', $item );
			}
		}
	} // add_menu_items

	/**
	 * Set the current menu item and open the custom backend main menu defined
	 * above (filter callback).
	 *
	 * @see Bootstrap::add_menu_items()
	 *
	 * @since 1.0.0
	 *
	 * @param string $parent_file Parent file submitted via WP filter.
	 *
	 * @return string Alternative parent file term.
	 */
	public function set_current_menu( $parent_file ) {
		global $submenu_file, $current_screen, $pagenow;

		if ( $current_screen->post_type === $this->data['property_post_type_name'] ) {
			if ( 'post.php' === $pagenow ) {
				// phpcs:ignore
				$submenu_file = 'edit.php?post_type=' . $current_screen->post_type;
			}

			if ( 'edit-tags.php' === $pagenow ) {
				// phpcs:ignore
				$submenu_file = wp_sprintf( 'edit-tags.php?taxonomy=%s&post_type=%s', $current_screen->taxonomy, $current_screen->post_type );
			}

			$parent_file = $this->prefix . 'menu';
		}

		return $parent_file;
	} // set_current_menu

	/**
	 * Adjust the order of the Kickstart submenu items, whereby the positions of
	 * the main menu items are not touched here (filter callback).
	 *
	 * @since 1.17.0
	 *
	 * @param string[] $menu_order Main menu order.
	 *
	 * @return string[] Unchanged main menu order.
	 */
	public function adjust_submenu_order( $menu_order ) {
		global $submenu;

		if ( empty( $submenu[ $this->prefix . 'menu' ] ) ) {
			return $menu_order;
		}

		$move_cpts = [ $this->prefix . 'withdrawal' ];

		$new_order      = [];
		$move_to_bottom = [];

		foreach ( $submenu[ $this->prefix . 'menu' ] as $item ) {
			if ( preg_match( '/edit.php\?post_type=(' . implode( '|', $move_cpts ) . ')/', $item[2] ) ) {
				$move_to_bottom[] = $item;
			} elseif ( '#inx-submenu-separator' === $item[2] && ! empty( $move_to_bottom ) ) {
				foreach ( $move_to_bottom as $move_item ) {
					$new_order[] = $move_item;
				}

				$move_to_bottom = [];
				$new_order[]    = $item;
			} else {
				$new_order[] = $item;
			}
		}

		$submenu[ $this->prefix . 'menu' ] = $new_order; // phpcs:ignore

		return $menu_order;
	} // adjust_submenu_order

	/**
	 * Register a custom post type for immonex properties.
	 *
	 * @since 1.0.0
	 */
	public function register_custom_post_types() {
		$post_type_args = [
			'property' => [
				'labels'       => [
					'name'               => __( 'Properties', 'immonex-kickstart' ),
					'singular_name'      => __( 'Property', 'immonex-kickstart' ),
					'add_new_item'       => __( 'Add New Property', 'immonex-kickstart' ),
					'edit_item'          => __( 'Edit Property', 'immonex-kickstart' ),
					'new_item'           => __( 'New Property', 'immonex-kickstart' ),
					'view_item'          => __( 'View Property', 'immonex-kickstart' ),
					'search_items'       => __( 'Search Properties', 'immonex-kickstart' ),
					'not_found'          => __( 'No properties found', 'immonex-kickstart' ),
					'not_found_in_trash' => __( 'No properties found in Trash', 'immonex-kickstart' ),
				],
				'public'       => true,
				'has_archive'  => apply_filters( 'inxkick_property_has_archive', true ),
				'show_ui'      => true,
				'show_in_menu' => $this->prefix . 'menu',
				'show_in_rest' => true,
				'supports'     => [ 'title', 'editor', 'author', 'thumbnail', 'excerpt' ],
				'map_meta_cap' => true,
				'rewrite'      => [
					'slug'       => $this->plugin->property_post_type_slug_rewrite,
					'with_front' => true,
				],
			],
		];

		if ( $this->plugin->enable_withdrawal_processing ) {
			$post_type_args['withdrawal'] = [
				'labels'        => [
					'name'               => __( 'Withdrawals', 'immonex-kickstart' ),
					'singular_name'      => __( 'Withdrawal', 'immonex-kickstart' ),
					'add_new_item'       => __( 'Add New Withdrawal', 'immonex-kickstart' ),
					'edit_item'          => __( 'Edit Withdrawal', 'immonex-kickstart' ),
					'new_item'           => __( 'New Withdrawal', 'immonex-kickstart' ),
					'view_item'          => __( 'View Withdrawal', 'immonex-kickstart' ),
					'search_items'       => __( 'Search Withdrawals', 'immonex-kickstart' ),
					'not_found'          => __( 'No withdrawal found', 'immonex-kickstart' ),
					'not_found_in_trash' => __( 'No withdrawal found in Trash', 'immonex-kickstart' ),
				],
				'public'        => false,
				'has_archive'   => false,
				'show_ui'       => true,
				'show_in_menu'  => $this->prefix . 'menu',
				'menu_position' => 800,
				'show_in_rest'  => false,
				'supports'      => [ 'title', 'editor' ],
				'map_meta_cap'  => true,
			];
		}

		foreach ( $post_type_args as $cpt_base_name => $cpt_args ) {
			$cpt_name = $this->prefix . $cpt_base_name;
			$cpt_args = apply_filters( "{$cpt_name}_post_type_args", $cpt_args ); // phpcs:ignore -- Dynamic hook name includes the prefix.

			register_post_type( $cpt_name, $cpt_args );
		}
	} // register_custom_post_types

	/**
	 * Register property-related taxonomies.
	 *
	 * @see Bootstrap::get_taxonomies()
	 *
	 * @since 1.0.0
	 */
	public function register_taxonomies() {
		$taxonomies = $this->get_taxonomies();

		foreach ( $taxonomies as $taxonomy => $args ) {
			register_taxonomy( $taxonomy, [ $this->data['property_post_type_name'] ], $args );
		}
	} // register_taxonomies

	/**
	 * Render location term extra form fields (action callback).
	 *
	 * @since 1.8.7-beta
	 * @internal May be used in future releases.
	 *
	 * @param \WP_Term|string $term_or_taxonomy WP_Term instance or taxonomy name.
	 * @param string          $taxonomy         Taxonomy name (optional).
	 */
	public function add_location_term_extra_fields( $term_or_taxonomy, $taxonomy = '' ) {
		if ( ! apply_filters( 'inx_enable_location_term_extra_fields', self::ENABLE_LOCATION_TERM_EXTRA_FIELDS ) ) {
			return;
		}

		$extra_fields = $this->get_location_term_extra_fields();

		if ( is_a( $term_or_taxonomy, '\WP_Term' ) ) {
			$term = $term_or_taxonomy;

			foreach ( $extra_fields as $field_id => $field ) {
				$extra_fields[ $field_id ]['value'] = get_term_meta( $term->term_id, $field_id, true );
			}
		}

		foreach ( $extra_fields as $field_id => $field ) :
			?>
		<tr class="form-field">
			<th><label for="<?php echo $field_id; ?>"><?php echo $field['label']; ?></label></th>
			<td>
				<input name="<?php echo $field_id; ?>" id="<?php echo $field_id; ?>" type="text" value="<?php echo esc_attr( $field['value'] ); ?>">
				<p class="description"><?php echo $field['description']; ?></p>
			</td>
		</tr>
			<?php
		endforeach;
	} // add_location_term_extra_fields

	/**
	 * Save location term extra field values (action callback).
	 *
	 * @since 1.8.7-beta
	 * @internal May be used in future releases.
	 *
	 * @param int $term_id Term ID.
	 */
	public function save_location_term_extra_fields( $term_id ) {
		if ( ! apply_filters( 'inx_enable_location_term_extra_fields', self::ENABLE_LOCATION_TERM_EXTRA_FIELDS ) ) {
			return;
		}

		$extra_fields = $this->get_location_term_extra_fields();

		foreach ( $extra_fields as $field_id => $field ) {
			// phpcs:disable
			$value = isset( $_POST[ $field_id ] ) ?
				sanitize_text_field( wp_unslash( $_POST[ $field_id ] ) ) :
				false;
			// phpcs:enable

			if ( false !== $value ) {
				update_term_meta( $term_id, $field_id, $value );
			}
		}
	} // save_location_term_extra_fields

	/**
	 * Register plugin-specific sidebars.
	 *
	 * @since 1.0.0
	 */
	public function register_sidebars() {
		// Sidebar for property list (archive) pages.
		register_sidebar(
			[
				'name'          => __( 'Property Archive Page', 'immonex-kickstart' ),
				'id'            => $this->data['public_prefix'] . 'property-archive',
				'description'   => __( 'Widgets in this area will be shown on property archive pages.', 'immonex-kickstart' ),
				'before_widget' => '<li id="%1$s" class="widget %2$s">',
				'after_widget'  => '</li>',
				'before_title'  => '<h2 class="widgettitle">',
				'after_title'   => '</h2>',
			]
		);

		// Sidebar for property detail page.
		register_sidebar(
			[
				'name'          => __( 'Property Detail Page', 'immonex-kickstart' ),
				'id'            => $this->data['public_prefix'] . 'property-details',
				'description'   => __( 'Widgets in this area will be shown on property detail pages.', 'immonex-kickstart' ),
				'before_widget' => '<li id="%1$s" class="widget %2$s">',
				'after_widget'  => '</li>',
				'before_title'  => '<h2 class="widgettitle">',
				'after_title'   => '</h2>',
			]
		);
	} // register_sidebars

	/**
	 * Register custom image sizes.
	 *
	 * @since 1.0.0
	 */
	public function register_image_sizes() {
		$image_sizes = apply_filters(
			'inx_image_sizes',
			[
				'inx-thumbnail' => [
					'width'  => 120,
					'height' => 68,
					'crop'   => true,
				],
			]
		);

		if ( is_array( $image_sizes ) && count( $image_sizes ) > 0 ) {
			foreach ( $image_sizes as $key => $params ) {
				if (
					empty( $params['width'] ) ||
					empty( $params['height'] )
				) {
					continue;
				}

				$crop = isset( $params['crop'] ) ? $params['crop'] : true;

				add_image_size( $key, (int) $params['width'], (int) $params['height'], $crop );
			}
		}
	} // register_image_sizes

	/**
	 * Add contents for custom columns in backend property lists.
	 *
	 * @since 1.0.0
	 *
	 * @param string $column Current column.
	 */
	public function add_posts_custom_columns( $column ) {
		global $post;

		switch ( $column ) {
			case 'object_number':
				echo esc_html( get_post_meta( $post->ID, '_inx_property_id', true ) );
				break;
			case 'reference':
				$is_reference = get_post_meta( $post->ID, '_immonex_is_reference', true );
				echo wp_sprintf(
					'<input type="checkbox" data-property-id="%s" onchange="inx_state.beToggleReference(event)"%s>',
					esc_attr( $post->ID ),
					$is_reference ? ' checked' : ''
				);
				break;
		}
	} // add_posts_custom_columns

	/**
	 * Add headers/footers for custom columns in backend property lists.
	 *
	 * @since 1.0.0
	 *
	 * @param string[] $columns Associative array of current columns.
	 *
	 * @return string[] Extended columns array.
	 */
	public function add_posts_custom_columns_header_footer( $columns ) {
		$modified_columns = [];

		foreach ( $columns as $key => $title ) {
			if ( 'author' === $key ) {
				$modified_columns['object_number'] = __( 'Object Number', 'immonex-kickstart' );
				$modified_columns['reference']     = __( 'Reference Property', 'immonex-kickstart' );
				$author_title                      = $title;
			} else {
				if (
					'date' === $key
					&& ! empty( $author_title )
				) {
					$modified_columns['author'] = $author_title;
				}

				$modified_columns[ $key ] = $title;
			}
		}

		return $modified_columns;
	} // add_posts_custom_columns_header_footer

	/**
	 * Make custom columns in backend property lists sortable.
	 *
	 * @since 1.0.0
	 *
	 * @param string[] $columns Associative array of current columns.
	 *
	 * @return string[] Extended columns array.
	 */
	public function add_posts_custom_sortable_columns( $columns ) {
		$columns['object_number'] = 'object_number';
		$columns['reference']     = 'reference';

		return $columns;
	} // add_posts_custom_sortable_columns

	/**
	 * Make backend property lists sortable by custom column values/states.
	 *
	 * @since 1.6.15-beta
	 *
	 * @param mixed[] $query_vars Query vars.
	 *
	 * @return mixed[] Possibly extended query vars.
	 */
	public function custom_columns_orderby( $query_vars ) {
		if (
			! is_admin()
			|| empty( $query_vars['orderby'] )
		) {
			return $query_vars;
		}

		$custom_cols = [
			'object_number' => '_inx_property_id',
			'reference'     => '_immonex_is_reference',
		];

		foreach ( $custom_cols as $col => $meta_key ) {
			if ( $col === $query_vars['orderby'] ) {
				$query_vars = array_merge(
					$query_vars,
					[
						'meta_key' => $meta_key, // phpcs:ignore
						'orderby'  => 'reference' === $col ? 'meta_value_num' : 'meta_value',
					]
				);
			}
		}

		return $query_vars;
	} // custom_columns_orderby

	/**
	 * Filter out irregular body classes (e.g. has-sidebar in property pages).
	 *
	 * @since 1.0.0
	 *
	 * @param string[] $classes Current class array.
	 *
	 * @return string[] Maybe modified array.
	 */
	public function check_body_classes( $classes ) {
		$post_id = apply_filters( 'inx_current_property_post_id', false );

		if (
			$post_id &&
			get_post_type( $post_id ) === $this->data['property_post_type_name'] &&
			count( $classes ) > 0
		) {
			$irregular_has_sidebar = array_search( 'has-sidebar', $classes, true );
			if ( false !== $irregular_has_sidebar ) {
				unset( $classes[ $irregular_has_sidebar ] );
			}
		}

		return $classes;
	} // check_body_classes

	/**
	 * Define and return the location term extra fields.
	 *
	 * @since 1.8.7-beta
	 * @internal May be used in future releases.
	 *
	 * @return mixed[] Extra field definitions.
	 */
	private function get_location_term_extra_fields() {
		if ( ! apply_filters( 'inx_enable_location_term_extra_fields', self::ENABLE_LOCATION_TERM_EXTRA_FIELDS ) ) {
			return;
		}

		if ( empty( $this->location_term_extra_fields ) ) {
			$this->location_term_extra_fields = apply_filters(
				'inx_location_term_extra_fields',
				[
					"_{$this->prefix}iso_country"  => [
						'label'       => __( 'Country Code (ISO3)', 'immonex-kickstart' ),
						'description' => wp_sprintf(
							// translators: %s = Wikipedia URL.
							__( 'see <a href="%s" target="_blank">ISO-3166-1 ALPHA-3</a>', 'immonex-kickstart' ),
							'https://en.wikipedia.org/wiki/ISO_3166-1_alpha-3'
						),
						'value'       => '',
					],
					"_{$this->prefix}state_region" => [
						'label'       => __( 'State/Region', 'immonex-kickstart' ),
						'description' => __( 'State or region in which this city or village is located.', 'immonex-kickstart' ),
						'value'       => '',
					],
				]
			);
		}

		return $this->location_term_extra_fields;
	} // get_location_term_extra_fields

} // class WP_Bootstrap
