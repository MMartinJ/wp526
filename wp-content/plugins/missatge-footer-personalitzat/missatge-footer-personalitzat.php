<?php
/*
 * Plugin Name: Missatge footer personalitzat
 * Plugin URI: https://github.com/MMartinJ/missatge-footer-personalitzat
 * Description: mostra un missatge personalitzat al footer
 * Version: 1.0
 * Author: Marina Martin
 * Author URI: https://github.com/MMartinJ/
 * License: GPL v2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Developer URI: https://developer.com
 * Text Domain: missatge-footer-personalitzat
 * Domain Path: /languages
 * @package Missatge_Footer_Personalitzat
 * @since 1.0.0
*/

// Sistema per evitar que es carregui directament
if(!defined('ABSPATH')) {
    exit;
}

// Definim les constants del plugin
define('MISSATGE_FOOTER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MISSATGE_FOOTER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MISSATGE_FOOTER_PLUGIN_VERSION', '1.0.0');

// Classe principal del plugin
class Missatge_Footer_Personalitzat {

    public function __construct(){
        // Carga els idiomes del plugin
        add_action('init', array($this, 'cargar_idiomes'));

        // Registre de menu de configuracio
        add_action('admin_menu', array($this, 'registrar_menu_admin'));

        // Registrar les opcions
        add_action('admin_init', array($this, 'registrar_opcions'));

        // Afegir el missatge al footer
        add_action('wp_footer', array($this, 'mostrar_missatge_footer'));
    }

    public function cargar_idiomes(){
        load_plugin_textdomain(
            'missatge-footer-personalitzat',
            false,
            dirname(plugin_basename( __FILE__ )) . '/languages'
        );
    }

    public function registrar_menu_admin(){
        add_options_page(
            __('Missatge Footer','missatge-footer-personalitzat'),
            __('Missatge Footer','missatge-footer-personalitzat'),
            'manage_options',
            'missatge-footer-opcions',
            array($this,'pagina_opciones')
        );
    }

    public function registrar_opcions(){
        register_setting('missatge-footer-grup', 'missatge_footer_text');
        register_setting('missatge-footer-grup', 'missatge_footer_color');
        register_setting('missatge-footer-grup', 'missatge_footer_tamany_text');
        register_setting('missatge-footer-grup', 'missatge_footer_actiu');
    }

    public function pagina_opciones(){
        if(!current_user_can('manage_options')){
            wp_die(__('No tens permisos per accedir a aquesta pàgina.', 'missatge-footer-personalitzat'));
        }

        // Obtenir valors guardats
        $missatge_text = get_option('missatge_footer_text', '');
        $missatge_color = get_option('missatge_footer_color','#000000');
        $missatge_tamany = get_option('missatge_footer_tamany_text','14');
        $missatge_actiu = get_option('missatge_footer_actiu','0');

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <form action="options.php" method="post">
                <?php
                settings_fields('missatge-footer-grup');
                do_settings_sections('missatge-footer-opcions');
                ?>

                <table class="form-table">
                    <tbody>
                        <tr>
                            <th scope="row"><?php _e('Activar missatge','missatge-footer-personalitzat'); ?></th>
                            <td>
                                <input type="checkbox" id="missatge_footer_actiu" name="missatge_footer_actiu" value="1" <?php checked($missatge_actiu, '1'); ?> />
                                <p class="description"><?php _e('Marca aquesta opció per mostrar el missatge al footer', 'missatge-footer-personalitzat'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Text del missatge', 'missatge-footer-personalitzat'); ?></th>
                            <td>
                                <textarea id="missatge_footer_text" name="missatge_footer_text" rows="5" cols="50" class="large-text"><?php echo esc_textarea($missatge_text); ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Color del text','missatge-footer-personalitzat'); ?></th>
                            <td>
                                <input type="color" id="missatge_footer_color" name="missatge_footer_color" value="<?php echo esc_attr($missatge_color); ?>" />
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Tamany del text (px)','missatge-footer-personalitzat'); ?></th>
                            <td>
                                <input type="number" id="missatge_footer_tamany_text" name="missatge_footer_tamany_text" value="<?php echo esc_attr($missatge_tamany); ?>" min="8" max="48" />
                            </td>
                        </tr>
                    </tbody>
                </table>
                <?php submit_button(__('Guardar configuració','missatge-footer-personalitzat')); ?>
            </form>

            <hr>
            <h2><?php _e('Vista prèvia','missatge-footer-personalitzat'); ?></h2>
            <div style="padding: 15px; background-color:aliceblue; border:1px solid #ddd; border-radius:4px; color: <?php echo esc_attr($missatge_color); ?>; font-size: <?php echo esc_attr($missatge_tamany); ?>px;">
                <?php echo wp_kses_post($missatge_text); ?>
            </div>
        </div>
        <?php
    }

    public function mostrar_missatge_footer(){
        $missatge_actiu = get_option("missatge_footer_actiu");
        $missatge_text = get_option('missatge_footer_text');

        if($missatge_actiu !== '1' || empty($missatge_text)){
            return;
        }

        $missatge_color = get_option('missatge_footer_color','#000000');
        $missatge_tamany = get_option('missatge_footer_tamany_text','14');
        ?>
        <div class="missatge-footer-personalitzat" style="margin-top:20px; padding:15px; text-align:center; color: <?php echo esc_attr($missatge_color); ?>; font-size: <?php echo esc_attr($missatge_tamany); ?>px; border-top: 1px solid #eee;">
            <?php echo wp_kses_post($missatge_text); ?>    
        </div>
        <?php
    }
}

// Instanciar la classe
if(class_exists('Missatge_Footer_Personalitzat')){
    new Missatge_Footer_Personalitzat();
}

// Funció de neteja (opcional: podries registrar-la amb register_uninstall_hook)
function desactivar_missatge_footer(){
    delete_option('missatge_footer_text');
    delete_option('missatge_footer_color');
    delete_option('missatge_footer_tamany_text');
    delete_option('missatge_footer_actiu');
}

//hook de wp per la desactivacio
register_deactivation_hook('__FILE__','desactivar_missatge_footer');
