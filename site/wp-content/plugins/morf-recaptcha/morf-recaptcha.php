<?php
/**
 * @link              http://example.com
 * @since             1.0.0
 * @package           Plugin_Name
 *
 * @wordpress-plugin
 * Plugin Name:       Невидимая recaptcha
 * Author: Morfilius
 * Description: Оптимизация под PageSpeed Insights
 */


//js и css подключаем
add_action('wp_enqueue_scripts', 'add_morf_scripts');
if (!function_exists('add_morf_scripts')) {
	function add_morf_scripts() {
		if(is_admin()) return false;
		$key1 = get_option( 'morf_recaptcha_name' );
		wp_enqueue_script('morf-recaptcha', plugins_url('js/morf-recaptcha.js', __FILE__),'','',true);
		wp_add_inline_script( 'morf-recaptcha', 'var morf_site_key = "'.$key1['key'].'";', 'before' );
		wp_enqueue_script('morf-google-recaptha', 'https://www.google.com/recaptcha/api.js?onload=CaptchaCallback&render=explicit','','',true);
	}
}

function wp_inline_style() {
	echo '<style>
.grecaptcha-badge{
	visibility: hidden;
}
.captcha-container{
	display: inline-block;
}
</style>';
}
add_action('wp_head', 'wp_inline_style');

//Проверка каптчи и валидация cf7
add_filter( 'wpcf7_validate_hidden', 'custom_hidden_confirmation_validation_filter', 20, 2 );

function custom_hidden_confirmation_validation_filter( $result, $tag ) {

	if(empty($_POST['g-recaptcha-response']) && !isset($_POST['captcha'])) {
		$result->invalidate( $tag, "Введите каптчу" );
		return $result;
	}

	if($tag->name !== 'captcha') return $result;

	$url = 'https://www.google.com/recaptcha/api/siteverify';
	$key = get_option( 'morf_recaptcha_name' );
	$key = $key['secret_key'];
	$query = $url.'?secret='.$key.'&response='.$_POST['g-recaptcha-response'].'&remoteip='.$_SERVER['REMOTE_ADDR'];
	$data = json_decode(file_get_contents($query));

	if(!$data->success) $result->invalidate( $tag, "Каптча введена неверно" );

	return $result;
}

//опции

class MySettingsPage
{
	/**
	 * Holds the values to be used in the fields callbacks
	 */
	private $options;

	/**
	 * Start up
	 */
	public function __construct()
	{
		add_action( 'admin_menu', array( $this, 'add_plugin_page' ) );
		add_action( 'admin_init', array( $this, 'page_init' ) );
	}

	/**
	 * Add options page
	 */
	public function add_plugin_page()
	{
		add_options_page(
			'Settings Admin',
			'Невидимая каптча',
			'manage_options',
			'morf_recaptcha-admin',
			array( $this, 'create_admin_page' )
		);
	}

	/**
	 * Options page callback
	 */
	public function create_admin_page()
	{
		// Set class property
		$this->options = get_option( 'morf_recaptcha_name' );
		?>
		<div class="wrap">
			<h1>Настройки</h1>
			<form method="post" action="options.php">
				<?php
				// This prints out all hidden setting fields
				settings_fields( 'morf_recaptcha_group' );
				do_settings_sections( 'morf_recaptcha-admin' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Register and add settings
	 */
	public function page_init()
	{
		register_setting(
			'morf_recaptcha_group', // Option group
			'morf_recaptcha_name', // Option name
			array( $this, 'sanitize' ) // Sanitize
		);

		add_settings_section(
			'setting_section_id', // ID
			'Ключи', // Title
			array( $this, 'print_section_info' ), // Callback
			'morf_recaptcha-admin' // Page
		);

		add_settings_field(
			'id_number', // ID
			'Ключ', // Title
			array( $this, 'id_number_callback' ), // Callback
			'morf_recaptcha-admin', // Page
			'setting_section_id' // Section
		);

		add_settings_field(
			'secret_key',
			'Секретный ключ',
			array( $this, 'title_callback' ),
			'morf_recaptcha-admin',
			'setting_section_id'
		);
	}

	/**
	 * Sanitize each setting field as needed
	 *
	 * @param array $input Contains all settings fields as array keys
	 */
	public function sanitize( $input )
	{
		$new_input = array();
		if( isset( $input['key'] ) )
			$new_input['key'] = sanitize_text_field( $input['key'] );

		if( isset( $input['secret_key'] ) )
			$new_input['secret_key'] = sanitize_text_field( $input['secret_key'] );

		return $new_input;
	}

	/**
	 * Print the Section text
	 */
	public function print_section_info()
	{
		print '<p>Для нормальной работы плагина добавьте тэги [hidden captcha] и пустой div с классом captcha-container в тело CF7 формы</p>Введите ключи полученные <a href="https://www.google.com/recaptcha/admin#list">https://www.google.com/recaptcha/admin#list</a> сюда:';
	}

	/**
	 * Get the settings option array and print one of its values
	 */
	public function id_number_callback()
	{
		printf(
			'<input type="text" id="key" name="morf_recaptcha_name[key]" value="%s" />',
			isset( $this->options['key'] ) ? esc_attr( $this->options['key']) : ''
		);
	}

	/**
	 * Get the settings option array and print one of its values
	 */
	public function title_callback()
	{
		printf(
			'<input type="text" id="secret_key" name="morf_recaptcha_name[secret_key]" value="%s" />',
			isset( $this->options['secret_key'] ) ? esc_attr( $this->options['secret_key']) : ''
		);
	}
}

if( is_admin() )
	$my_settings_page = new MySettingsPage();