<?php
/**
 * Plugin Name: SecureForm Validator — Lesson 3.2.61
 * Description: Учебная форма с серверной валидацией, ограничением частоты и безопасным выводом.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }
final class SecureForm_Validator {
 const VERSION='1.0.0'; const REST_NAMESPACE='secureform/v1';
 public static function init(){ add_action('rest_api_init',[__CLASS__,'register_routes']); add_shortcode('secureform',[__CLASS__,'shortcode']); add_action('wp_enqueue_scripts',[__CLASS__,'register_assets']); }
 public static function register_routes(){ register_rest_route(self::REST_NAMESPACE,'/submit',['methods'=>WP_REST_Server::CREATABLE,'callback'=>[__CLASS__,'submit'],'permission_callback'=>'__return_true','args'=>['name'=>['required'=>true,'type'=>'string'],'email'=>['required'=>true,'type'=>'string'],'message'=>['required'=>true,'type'=>'string'],'website'=>['required'=>false,'type'=>'string']]]); }
 public static function register_assets(){ $base=plugin_dir_url(__FILE__); wp_register_style('secureform-style',$base.'assets/style.css',[],self::VERSION); wp_register_script('secureform-app',$base.'assets/app.js',[],self::VERSION,true); }
 public static function shortcode(){ wp_enqueue_style('secureform-style'); wp_enqueue_script('secureform-app'); wp_localize_script('secureform-app','SECUREFORM_API',['endpoint'=>esc_url_raw(rest_url(self::REST_NAMESPACE.'/submit')),'nonce'=>wp_create_nonce('wp_rest')]); ob_start(); ?>
 <form id="contactForm" class="form-card" novalidate><div class="form-intro"><b>Оставить сообщение</b><span>Все поля обязательны</span></div>
 <label for="name">Имя <small>до 60 символов</small></label><input id="name" name="name" required minlength="2" maxlength="60" autocomplete="off"><div class="counter"><span id="nameCount">0</span>/60</div>
 <label for="email">Электронная почта <small>формат email</small></label><input id="email" name="email" type="email" required maxlength="254">
 <label for="message">Сообщение <small>10–2000 символов</small></label><textarea id="message" name="message" required minlength="10" maxlength="2000" rows="5"></textarea><div class="counter"><span id="messageCount">0</span>/2000</div>
 <div class="hp" aria-hidden="true"><label for="website">Не заполняйте это поле</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div><button class="primary submit" type="submit">Проверить и отправить <b>→</b></button><p class="fine">Учебная форма. Используйте только тестовые данные.</p><div id="result" class="result neutral" role="status" aria-live="polite">Ожидание ввода.</div>
 <span id="clientState" hidden></span><span id="serverState" hidden></span><span id="outputState" hidden></span><span id="serverNote" hidden></span></form><?php return ob_get_clean(); }
 public static function submit(WP_REST_Request $request){ $data=$request->get_json_params(); if(!is_array($data))return new WP_Error('invalid_payload','Некорректный формат запроса.',['status'=>400]);
 $honeypot=isset($data['website'])?trim((string)$data['website']):''; if($honeypot!=='')return new WP_Error('spam_detected','Запрос отклонён.',['status'=>400]);
 $name_raw=isset($data['name'])&&is_string($data['name'])?trim($data['name']):''; $email_raw=isset($data['email'])&&is_string($data['email'])?trim($data['email']):''; $message_raw=isset($data['message'])&&is_string($data['message'])?trim($data['message']):'';
 if($name_raw===''||self::length($name_raw)<2||self::length($name_raw)>60)return new WP_Error('invalid_name','Имя обязательно и должно содержать от 2 до 60 символов.',['status'=>422]);
 if($email_raw===''||strlen($email_raw)>254||!is_email($email_raw))return new WP_Error('invalid_email','Укажите корректный email (до 254 символов).',['status'=>422]);
 if($message_raw===''||self::length($message_raw)<10||self::length($message_raw)>2000)return new WP_Error('invalid_message','Сообщение должно содержать от 10 до 2000 символов.',['status'=>422]);
 $name=sanitize_text_field($name_raw); $email=sanitize_email($email_raw); $message=sanitize_textarea_field($message_raw);
 if($name===''||!is_email($email)||$message==='')return new WP_Error('sanitization_failed','Данные не прошли серверную очистку.',['status'=>422]);
 $ip=isset($_SERVER['REMOTE_ADDR'])?(string)$_SERVER['REMOTE_ADDR']:'unknown'; $rate_key='sf_rate_'.substr(hash_hmac('sha256',$ip,wp_salt('auth')),0,32); $count=(int)get_transient($rate_key);
 if($count>=10)return new WP_Error('rate_limited','Слишком много запросов. Повторите позже.',['status'=>429]); set_transient($rate_key,$count+1,10*MINUTE_IN_SECONDS);
 return new WP_REST_Response(['success'=>true,'message'=>'Сервер WordPress проверил данные и принял учебный запрос. Данные не сохранялись.','preview'=>['name'=>esc_html($name),'email'=>esc_html($email),'message'=>esc_html($message)]],200);
 }
 private static function length($value){return function_exists('mb_strlen')?mb_strlen($value,'UTF-8'):strlen($value);}
}
SecureForm_Validator::init();
