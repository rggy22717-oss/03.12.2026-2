<?php
/**
 * Lightweight validation test harness.
 * Run: php tests/validation-harness.php
 * WordPress API functions are stubbed; this is not a substitute for a live WP test.
 */
define('ABSPATH', __DIR__ . '/');
class WP_REST_Server { const CREATABLE = 'POST'; }
class WP_REST_Request { private $data; public function __construct($data){$this->data=$data;} public function get_json_params(){return $this->data;} }
class WP_Error { public $code; public $message; public $data; public function __construct($c,$m,$d=[]){$this->code=$c;$this->message=$m;$this->data=$d;} }
class WP_REST_Response { public $data; public $status; public function __construct($d,$s){$this->data=$d;$this->status=$s;} }
function add_action(...$a){} function add_shortcode(...$a){} function register_rest_route(...$a){}
function plugin_dir_url($f){return '';} function wp_register_style(...$a){} function wp_register_script(...$a){}
function wp_enqueue_style(...$a){} function wp_enqueue_script(...$a){} function wp_localize_script(...$a){}
function esc_url_raw($x){return $x;} function rest_url($x){return $x;} function wp_create_nonce($x){return 'nonce';}
function is_email($x){return filter_var($x,FILTER_VALIDATE_EMAIL)!==false;}
function sanitize_text_field($x){return trim(strip_tags($x));} function sanitize_email($x){return filter_var($x,FILTER_SANITIZE_EMAIL);}
function sanitize_textarea_field($x){return trim(strip_tags($x));} function esc_html($x){return htmlspecialchars($x,ENT_QUOTES,'UTF-8');}
function wp_salt($x){return 'test-salt';} function get_transient($x){return 0;} function set_transient(...$x){}
define('MINUTE_IN_SECONDS',60);
require __DIR__ . '/../wordpress-plugin/secureform-validator.php';
$cases = [
 ['valid payload',['name'=>'Alex Test','email'=>'demo@example.com','message'=>'This is a valid test message.'],'pass'],
 ['empty name',['name'=>'','email'=>'demo@example.com','message'=>'This is a valid test message.'],'invalid_name'],
 ['name over 60 chars',['name'=>str_repeat('a',61),'email'=>'demo@example.com','message'=>'This is a valid test message.'],'invalid_name'],
 ['invalid email',['name'=>'Alex','email'=>'not-an-email','message'=>'This is a valid test message.'],'invalid_email'],
 ['message under 10 chars',['name'=>'Alex','email'=>'demo@example.com','message'=>'short'],'invalid_message'],
 ['honeypot filled',['name'=>'Alex','email'=>'demo@example.com','message'=>'This is a valid test message.','website'=>'bot'],'spam_detected'],
];
$failed=0;
foreach($cases as [$label,$data,$expected]){
 $response=SecureForm_Validator::submit(new WP_REST_Request($data));
 $actual=$response instanceof WP_Error ? $response->code : 'pass';
 $ok=$actual===$expected;
 echo ($ok?'PASS':'FAIL')." $label — expected $expected, got $actual\n";
 if(!$ok)$failed++;
}
exit($failed?1:0);
