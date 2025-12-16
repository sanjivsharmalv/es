<?php

add_action( 'wp_enqueue_scripts', function () {
    // 1. Parent theme stylesheet
    wp_enqueue_style(
        'blocksy-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // 2. Child theme stylesheet (this one is your custom CSS)
    wp_enqueue_style(
        'blocksy-child-style',
        get_stylesheet_uri(),
        ['blocksy-parent-style'],
        wp_get_theme()->get('Version')
    );
});

function tickgdpr_forms_scripts() {
    wp_enqueue_script(
        'tickgdpr-forms',
        get_stylesheet_directory_uri() . '/js/forms.js',
        array('jquery'),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'tickgdpr_forms_scripts');

// Shortcode for Polylang Language Switcher (Blocksy compatible)
function blocksy_polylang_shortcode() {
    if ( function_exists('pll_the_languages') ) {
        return pll_the_languages([
            'dropdown'           => 0,
            'show_names'         => 1,
            'show_flags'         => 1,
            'hide_if_no_translation' => 0,
            'echo'               => 0
        ]);
    }
}
add_shortcode('polylang-switcher', 'blocksy_polylang_shortcode');

function tickgdpr_blog_category_dropdown() {
    $categories = get_categories(['hide_empty' => true]);
    $selected = isset($_GET['blog_cat']) ? sanitize_text_field($_GET['blog_cat']) : '';

    ob_start(); ?>
    <form method="get" style="margin-bottom: 1.5rem;">
        <select name="blog_cat" onchange="this.form.submit()" style="padding:6px 10px; border-radius:4px; border:1px solid #ccc; min-width:220px;">
            <option value="">Todas las categorías</option>
            <?php foreach ($categories as $cat) : ?>
                <option value="<?php echo esc_attr($cat->slug); ?>" <?php selected($selected, $cat->slug); ?>>
                    <?php echo esc_html($cat->name); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('tickgdpr_blog_filter', 'tickgdpr_blog_category_dropdown');

/**
 * Posts grid for the Spanish blog.
 * Shortcode: [tickgdpr_blog]
 */
function tickgdpr_blog_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'posts_per_page' => 12,
        ),
        $atts,
        'tickgdpr_blog'
    );

    // Simple version: ignore pagination for the moment, always page 1
    $query_args = array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => (int) $atts['posts_per_page'],
        'ignore_sticky_posts' => true,
    );

    // Filter by category if ?blog_cat=slug is present.
    if ( ! empty( $_GET['blog_cat'] ) ) {
        $cat_slug = sanitize_text_field( wp_unslash( $_GET['blog_cat'] ) );
        $query_args['tax_query'] = array(
            array(
                'taxonomy' => 'category',
                'field'    => 'slug',
                'terms'    => $cat_slug,
            ),
        );
    }

    $q = new WP_Query( $query_args );

    if ( ! $q->have_posts() ) {
        return '<p>' . esc_html__( 'No hay entradas en esta categoría todavía.', 'tickgdpr' ) . '</p>';
    }

    ob_start();
    ?>
    <div class="tickgdpr-blog-grid">
        <?php while ( $q->have_posts() ) : $q->the_post(); ?>
            <article class="tickgdpr-blog-card">
                <?php if ( has_post_thumbnail() ) : ?>
                    <a href="<?php the_permalink(); ?>" class="tickgdpr-blog-card__thumb">
                        <?php the_post_thumbnail(
                            'medium_large',
                            array( 'class' => 'tickgdpr-blog-card__img' )
                        ); ?>
                    </a>
                <?php endif; ?>

                <h3 class="tickgdpr-blog-card__title">
                    <a href="<?php the_permalink(); ?>">
                        <?php echo esc_html( get_the_title() ); ?>
                    </a>
                </h3>

                <div class="tickgdpr-blog-card__meta">
                    <span class="tickgdpr-blog-card__date">
                        <?php echo esc_html( get_the_date() ); ?>
                    </span>
                    
                </div>

                <a class="tickgdpr-blog-card__readmore" href="<?php the_permalink(); ?>">
                    <?php esc_html_e( 'Leer más', 'tickgdpr' ); ?>
                </a>
            </article>
        <?php endwhile; ?>
    </div>
    <?php

    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode( 'tickgdpr_blog', 'tickgdpr_blog_shortcode' );
function tickgdpr_related_posts_simple() {
    global $post;

    // Get categories of current post
    $categories = wp_get_post_categories($post->ID);

    if (empty($categories)) {
        return '';
    }

    // Query related posts from same category
    $args = array(
        'category__in'   => $categories,
        'post__not_in'   => array($post->ID),
        'posts_per_page' => 5,
        'orderby'        => 'date',
        'order'          => 'DESC'
    );

    $related = get_posts($args);
    if (empty($related)) return '';

    // Output
    $output = '<div class="tickgdpr-related-list">';
    foreach ($related as $p) {
        $output .= '<a class="tickgdpr-related-item" href="' . get_permalink($p->ID) . '">
                        <span class="tickgdpr-related-icon" aria-hidden="true"></span>
                        <span class="tickgdpr-related-text">' . esc_html(get_the_title($p->ID)) . '</span>
                    </a>';
    }
    $output .= '</div>';

    return $output;
}
add_shortcode('related_simple', 'tickgdpr_related_posts_simple');


function tickgdpr_post_title_shortcode() {
    return '<h1 class="tickgdpr-title centered-title">' . get_the_title() . '</h1>';
}
add_shortcode('post_title', 'tickgdpr_post_title_shortcode');


function tickgdpr_author_inline_shortcode($atts) {
    $atts = shortcode_atts(array(
        'size' => 40, // avatar size
    ), $atts, 'author_inline');

    $author_id = get_the_author_meta('ID');
    $avatar = get_avatar($author_id, $atts['size'], '', '', array('class' => 'author-inline-avatar'));
    $first  = get_the_author_meta('first_name');
    $last   = get_the_author_meta('last_name');

    // Build full name dynamically
    $name_parts = array_filter([$first, $last]);
    return '<div class="author-inline">
                '. $avatar .'
                <span class="author-inline-name">'. esc_html(implode(' ', $name_parts)) .'</span>
            </div>';
}
add_shortcode('author_inline', 'tickgdpr_author_inline_shortcode');

// Global to store TOC headings for current post
$GLOBALS['tickgdpr_toc_h2'] = [];

/**
 * Scan post content, collect H2 headings, and ensure they have IDs.
 */
function tickgdpr_collect_h2_for_toc($content) {
    if (is_admin()) {
        return $content; // don't run in admin editor
    }

    $GLOBALS['tickgdpr_toc_h2'] = [];

    $content = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/i', function ($matches) {
        $attrs = $matches[1];
        $inner = $matches[2];

        // Extract plain text for the TOC label
        $text = wp_strip_all_tags($inner);

        // Check if H2 already has an id
        if (preg_match('/id\s*=\s*["\']([^"\']+)["\']/i', $attrs, $id_match)) {
            $id = $id_match[1];
        } else {
            // Generate a slug from the heading text
            $id = sanitize_title($text);
            $attrs .= ' id="' . esc_attr($id) . '"';
        }

        // Store info for TOC
        $GLOBALS['tickgdpr_toc_h2'][] = [
            'id'    => $id,
            'title' => $text,
        ];

        // Return the H2 with ensured id
        return '<h2' . $attrs . '>' . $inner . '</h2>';
    }, $content);

    return $content;
}
add_filter('the_content', 'tickgdpr_collect_h2_for_toc', 5);


/**
 * Shortcode to output a simple TOC based on collected H2 headings.
 * Usage: [tick_toc]
 */
function tickgdpr_simple_toc_shortcode($atts) {
    $headings = $GLOBALS['tickgdpr_toc_h2'] ?? [];

    if (empty($headings)) {
        return ''; // no H2 headings → no TOC
    }

    // Optional: shortcode attributes for wrapper class
    $atts = shortcode_atts([
        'class' => 'tickgdpr-toc',
    ], $atts, 'tick_toc');

    $output = '<ul class="' . esc_attr($atts['class']) . '">';

    foreach ($headings as $h) {
        $output .= '<li class="tickgdpr-toc-item"><a href="#' . esc_attr($h['id']) . '">'
                 . esc_html($h['title']) . '</a></li>';
    }

    $output .= '</ul>';

    return $output;
}
add_shortcode('tick_toc', 'tickgdpr_simple_toc_shortcode');
/**
 * Shortcode: [tickgdpr_actualidad category="ultimos-articulos" posts_per_page="3"]
 */
function tickgdpr_actualidad_shortcode( $atts ) {

	$atts = shortcode_atts(
		array(
			'category'       => '',
			'posts_per_page' => 3,
		),
		$atts,
		'tickgdpr_actualidad'
	);

	$category = sanitize_text_field( $atts['category'] );

	// Auto-detect category if not provided
	if ( empty( $category ) ) {
		if ( is_category() ) {
			$term = get_queried_object();
			if ( $term && ! is_wp_error( $term ) ) {
				$category = $term->slug;
			}
		} elseif ( is_singular( 'post' ) ) {
			$cats = get_the_category();
			if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
				$category = $cats[0]->slug;
			}
		}
	}

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) $atts['posts_per_page'],
		'ignore_sticky_posts' => true,
	);

	if ( ! empty( $category ) ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'category',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	$q = new WP_Query( $query_args );

	// ✅ Fallback when no posts exist
	if ( ! $q->have_posts() ) {
		return '<p class="tickgdpr-actualidad-empty">Próximamente publicaremos contenidos en esta sección.</p>';
	}

	ob_start();
	?>

	
			<div class="tickgdpr-actualidad-block">
    			<div class="tickgdpr-actualidad-accordion">

				<?php while ( $q->have_posts() ) : $q->the_post(); ?>
					<details class="tickgdpr-actualidad-item">
						<summary class="tickgdpr-actualidad-summary">
							<?php the_title(); ?>
						</summary>

						<div class="tickgdpr-actualidad-content">
							<p class="tickgdpr-actualidad-excerpt">
								<?php echo esc_html( wp_trim_words( get_the_excerpt(), 35 ) ); ?>
							</p>

							<a href="<?php the_permalink(); ?>" class="tickgdpr-actualidad-readmore">
								Leer artículo completo →
							</a>
						</div>
					</details>
				<?php endwhile; ?>

				</div> <!-- .tickgdpr-actualidad-accordion -->
			</div> <!-- .tickgdpr-actualidad-block -->
	<?php
	wp_reset_postdata();

	return ob_get_clean();
}

add_shortcode( 'tickgdpr_actualidad', 'tickgdpr_actualidad_shortcode' );

add_action( 'template_redirect', function () {
	if ( is_category() ) {
		$category = get_queried_object();
		if ( $category && ! is_wp_error( $category ) ) {
			wp_redirect(
				home_url( '/blog-rgpd/?category=' . $category->slug ),
				301
			);
			exit;
		}
	}
});


/**
 * Handle "auditoría inicial gratuita" form submissions.
 */
// For logged-in users
add_action(
    'admin_post_tickgdpr_initial_audit',
    'tickgdpr_handle_initial_audit'
);


function tickgdpr_initial_audit_form_shortcode() {

    ob_start();
    ?>

    <section class="tickgdpr-auditoria">
      <div class="tga-container">
        <h2 class="tga-title">Solicita tu auditoría inicial gratuita</h2>
        <p class="tga-intro">
          Rellena este formulario y revisaremos gratuitamente la situación de tu empresa
          respecto al RGPD. Te contactaremos en un plazo máximo de 2–3 días laborables.
        </p>

        <?php if ( isset( $_GET['audit'] ) && 'ok' === sanitize_text_field( $_GET['audit'] ) ) : ?>
			<div class="tickgdpr-notice tickgdpr-notice--success">
				¡Gracias! Hemos recibido tu solicitud y te contactaremos en 2–3 días laborables.
			</div>
		<?php elseif ( isset( $_GET['audit'] ) && 'error' === sanitize_text_field( $_GET['audit'] ) ) : ?>
			<div class="tickgdpr-notice tickgdpr-notice--error">
				Ha habido un problema con el envío. Revisa los campos obligatorios e inténtalo de nuevo.
			</div>
		<?php endif; ?>

        <form method="post"
              action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
              class="tickgdpr-audit-form">

          <input type="hidden" name="action" value="tickgdpr_initial_audit">

          <?php
          // Nonce para evitar envíos falsos (CSRF)
          wp_nonce_field(
              'tickgdpr_initial_audit',
              'tickgdpr_initial_audit_nonce'
          );
          ?>

          <div class="tga-grid">
            <div class="tga-field">
              <label for="nombre">Nombre y apellidos<span>*</span></label>
              <input type="text" id="nombre" name="nombre" data-required="true" />
              <small class="tga-error"></small>
            </div>

            <div class="tga-field">
              <label for="empresa">Empresa<span>*</span></label>
              <input type="text" id="empresa" name="empresa" data-required="true" />
              <small class="tga-error"></small>
            </div>

            <div class="tga-field">
              <label for="email">Correo electrónico<span>*</span></label>
              <input type="email" id="email" name="email" data-required="true" />
              <small class="tga-error"></small>
            </div>

            <div class="tga-field">
              <label for="telefono">Teléfono (opcional)</label>
              <input type="tel" id="telefono" name="telefono" />
              <small class="tga-error"></small>
            </div>

            <div class="tga-field">
              <label for="web">Web de la empresa</label>
              <input type="url" id="web" name="web" placeholder="https://…" />
              <small class="tga-error"></small>
            </div>

            <div class="tga-field">
              <label for="tamano">Tamaño de la empresa<span>*</span></label>
              <select id="tamano" name="tamano" data-required="true">
                <option value="">Selecciona una opción</option>
                <option value="micro">1–10 personas</option>
                <option value="pequena">11–50 personas</option>
                <option value="mediana">51–250 personas</option>
              </select>
              <small class="tga-error"></small>
            </div>

            <div class="tga-field tga-field-full">
              <label for="sector">Sector de actividad<span>*</span></label>
              <input
                type="text"
                id="sector"
                name="sector"
                data-required="true"
                placeholder="Ej.: inmobiliaria, clínica dental, academia, e-commerce…"
              />
              <small class="tga-error"></small>
            </div>

            <div class="tga-field tga-field-full">
              <label for="situacion">
                ¿Cómo describirías tu situación actual respecto al RGPD?<span>*</span>
              </label>
              <select id="situacion" name="situacion" data-required="true">
                <option value="">Selecciona una opción</option>
                <option value="no-hemos-empezado">No hemos empezado todavía</option>
                <option value="basico">Tenemos algo básico, pero sin revisar</option>
                <option value="parcial">Tenemos documentos, pero no sabemos si son correctos</option>
                <option value="avanzado">Hemos hecho trabajo previo, queremos validar y mejorar</option>
              </select>
              <small class="tga-error"></small>
            </div>

            <div class="tga-field tga-field-full">
              <label for="mensaje">
                Cuéntame brevemente qué te preocupa o qué te gustaría revisar
              </label>
              <textarea
                id="mensaje"
                name="mensaje"
                rows="4"
                placeholder="Ej.: revisiones de contratos con proveedores, web sin política de privacidad, ficha de clientes en papel, WhatsApp del equipo, etc."
              ></textarea>
              <small class="tga-error"></small>
            </div>

            <div class="tga-field tga-field-full tga-checkbox">
              <label>
                <input type="checkbox" name="consentimiento" id="consentimiento" data-required="true" />
                <span id="politica-de-privacidad">
                  He leído y acepto la
                  <a href="/politica-de-privacidad" target="_blank" rel="noopener">
                    política de privacidad
                  </a>
                  para que se trate mi información con el fin de responder a mi solicitud de auditoría.
                </span>
              </label>
              <small class="tga-error"></small>
            </div>

            <div class="tga-field tga-field-full tga-checkbox tga-checkbox-optional">
              <label>
                <input type="checkbox" name="marketing" />
                <span id="marketing">
                  Acepto recibir información puntual sobre novedades legales y contenidos relacionados
                  con protección de datos para empresas.
                </span>
              </label>
            </div>
          </div>

          <div class="tga-actions">
            <button type="submit" class="tga-btn">Solicitar mi auditoría gratuita</button>
            <p class="tga-privacy-note">
              Sin compromiso. No compartiremos tus datos con terceros.
            </p>
          </div>

          <p class="tga-form-message" id="tgaFormMessage"></p>
        </form>
      </div>
    </section>

    <?php
    return ob_get_clean();
}
add_shortcode( 'tickgdpr_initial_audit', 'tickgdpr_initial_audit_form_shortcode' );

/**
 * Custom post type to store initial audit requests.
 */
function tickgdpr_register_initial_audit_cpt() {
    register_post_type(
        'tickgdpr_audit',
        array(
            'labels' => array(
                'name'          => 'Auditorías iniciales',
                'singular_name' => 'Auditoría inicial',
            ),
            'public'      => false,
            'show_ui'     => true,
            'menu_position' => 25,
            'menu_icon'   => 'dashicons-clipboard',
            'supports'    => array( 'title', 'editor' ),
        )
    );
}
add_action( 'init', 'tickgdpr_register_initial_audit_cpt' );

/**
 * Handle "Auditoría inicial gratuita" form submissions.
 */
function tickgdpr_handle_initial_audit() {

    // 1) Basic security: nonce check.
    if (
        ! isset( $_POST['tickgdpr_initial_audit_nonce'] ) ||
        ! wp_verify_nonce(
            $_POST['tickgdpr_initial_audit_nonce'],
            'tickgdpr_initial_audit'
        )
    ) {
        wp_die( 'Solicitud no válida (nonce).' );
    }

    // 2) Sanitize input.
    $nombre         = isset( $_POST['nombre'] ) ? sanitize_text_field( $_POST['nombre'] ) : '';
    $empresa        = isset( $_POST['empresa'] ) ? sanitize_text_field( $_POST['empresa'] ) : '';
    $email          = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
    $telefono       = isset( $_POST['telefono'] ) ? sanitize_text_field( $_POST['telefono'] ) : '';
    $web            = isset( $_POST['web'] ) ? esc_url_raw( $_POST['web'] ) : '';
    $tamano         = isset( $_POST['tamano'] ) ? sanitize_text_field( $_POST['tamano'] ) : '';
    $sector         = isset( $_POST['sector'] ) ? sanitize_text_field( $_POST['sector'] ) : '';
    $situacion      = isset( $_POST['situacion'] ) ? sanitize_text_field( $_POST['situacion'] ) : '';
    $mensaje        = isset( $_POST['mensaje'] ) ? wp_kses_post( $_POST['mensaje'] ) : '';
    $consentimiento = isset( $_POST['consentimiento'] ) ? 'sí' : 'no';
    $marketing      = isset( $_POST['marketing'] ) ? 'sí' : 'no';

    // 3) Very simple required-field validation.
    $required_fields = array( $nombre, $empresa, $email, $tamano, $sector, $situacion );
    if ( in_array( '', $required_fields, true ) ) {
        // Missing required fields → redirect with error.
        $redirect_url = add_query_arg(
            'audit',
            'error',
            wp_get_referer() ? wp_get_referer() : home_url( '/' )
        );
        wp_safe_redirect( $redirect_url );
        exit;
    }

    // 4) Log in DB as custom post.
    $post_title = sprintf(
        'Auditoría %s – %s (%s)',
        $nombre,
        $empresa,
        current_time( 'Y-m-d H:i' )
    );

    $post_id = wp_insert_post(
        array(
            'post_type'   => 'tickgdpr_audit',
            'post_status' => 'private',
            'post_title'  => $post_title,
            'post_content'=> '', // we’ll keep details in meta
        )
    );

    if ( $post_id && ! is_wp_error( $post_id ) ) {
        update_post_meta( $post_id, 'nombre',         $nombre );
        update_post_meta( $post_id, 'empresa',        $empresa );
        update_post_meta( $post_id, 'email',          $email );
        update_post_meta( $post_id, 'telefono',       $telefono );
        update_post_meta( $post_id, 'web',            $web );
        update_post_meta( $post_id, 'tamano',         $tamano );
        update_post_meta( $post_id, 'sector',         $sector );
        update_post_meta( $post_id, 'situacion',      $situacion );
        update_post_meta( $post_id, 'mensaje',        $mensaje );
        update_post_meta( $post_id, 'consentimiento', $consentimiento );
        update_post_meta( $post_id, 'marketing',      $marketing );
    }

    // 5) Prepare email body (same content for logging + email).
    $body_lines = array(
        'Nueva solicitud de auditoría inicial:',
        '',
        'Nombre y apellidos: ' . $nombre,
        'Empresa: ' . $empresa,
        'Correo electrónico: ' . $email,
        'Teléfono: ' . $telefono,
        'Web: ' . $web,
        'Tamaño de la empresa: ' . $tamano,
        'Sector: ' . $sector,
        'Situación RGPD: ' . $situacion,
        'Mensaje: ' . $mensaje,
        'Acepta política de privacidad: ' . $consentimiento,
        'Acepta marketing: ' . $marketing,
        '',
        'ID interno de la solicitud: ' . ( $post_id ? $post_id : 'N/A' ),
    );

    $body_text = implode( "\n", $body_lines );

    // 6) Email to admin.
    $admin_email = get_option( 'admin_email' );
    $subject_admin = 'Nueva solicitud de auditoría RGPD (' . $empresa . ')';

    wp_mail(
        $admin_email,
        $subject_admin,
        $body_text
    );

    // 7) Confirmation email to the user (if email looks valid).
    if ( is_email( $email ) ) {
        $subject_user = 'Hemos recibido tu solicitud de auditoría RGPD';
        $body_user    =
            "Hola {$nombre},\n\n" .
            "Gracias por solicitar la auditoría inicial gratuita.\n" .
            "Revisaremos la información de tu empresa y te contactaremos en un plazo máximo de 2–3 días laborables.\n\n" .
            "Un saludo,\n" .
            "TickGDPR\n" .
            home_url( '/' );

        wp_mail(
            $email,
            $subject_user,
            $body_user
        );
    }

    // 8) Redirect back with success flag.
    $redirect_url = add_query_arg(
        'audit',
        'ok',
        wp_get_referer() ? wp_get_referer() : home_url( '/' )
    );
    wp_safe_redirect( $redirect_url );
    exit;
}
add_action( 'admin_post_nopriv_tickgdpr_initial_audit', 'tickgdpr_handle_initial_audit' );
add_action( 'admin_post_tickgdpr_initial_audit',        'tickgdpr_handle_initial_audit' );

