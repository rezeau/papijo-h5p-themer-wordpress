<?php
/** Escaped standalone form on the existing themes administration page. @license GPL-3.0-or-later */
namespace Papijo\H5PThemerWordPress\Role;
final class Role_View {
	private function t($text){return esc_html($text);}
	public function render(Role_Service $service,$url,$result=''){
		if(!Role_Service::administer()){return '';}
		$html='<div class="wrap pjh5pwp-admin"><section class="pjh5pwp-role-permissions"><h2>'.$this->t( __( 'Role permissions', 'papijo-appearance-manager-for-h5p' ) ).'</h2>';
		if($result!==''){$ok=in_array($result,array('committed','noop'),true);$html.='<div class="notice '.($ok?'notice-success is-dismissible':'notice-error').'"><p>'.$this->t($ok?'Role permissions saved.':'Role permissions were not confirmed saved. Reload and review before trying again.').' <code>'.esc_html($result).'</code></p></div>';}
		try{$state=$service->snapshot();$roles=$service->registered();}catch(\Throwable $e){return $html.'<p role="alert">'.$this->t( __( 'Role configuration is unavailable or malformed. No role permissions can be saved.', 'papijo-appearance-manager-for-h5p' ) ).'</p></section></div>';}
		$html.='<p>'.$this->t( __( 'Users with manage_options capability are allowed automatically. Other users are allowed when any registered role is enabled. New roles default to disabled.', 'papijo-appearance-manager-for-h5p' ) ).'</p><form method="post" action="'.esc_url($url).'">';
		$html.='<input type="hidden" name="pjh5pwp_op" value="roles"><input type="hidden" name="role_nonce" value="'.esc_attr(wp_create_nonce($service->nonce_action($state,$roles))).'">';
		$html.='<table class="widefat striped"><thead><tr><th>'.$this->t( __( 'Role', 'papijo-appearance-manager-for-h5p' ) ).'</th><th>'.$this->t(__('Allow personal H5P theme and Density selection', 'papijo-appearance-manager-for-h5p')).'</th></tr></thead><tbody>';
		$configurable=0;
		foreach($roles as $slug=>$role){
			$html.='<tr><td>'.esc_html($role['label']).'<br><code>'.esc_html($slug).'</code></td><td>';
			if($role['automatic']){$html.=$this->t( __( 'Allowed automatically', 'papijo-appearance-manager-for-h5p' ) );}else{
				++$configurable;$name='roles['.$slug.']';
				$html.='<input type="hidden" name="'.esc_attr($name).'" value="0"><label><input type="checkbox" name="'.esc_attr($name).'" value="1"'.(!empty($state['roles'][$slug])?' checked':'').'> '.$this->t(__('Allow personal H5P theme and Density selection', 'papijo-appearance-manager-for-h5p')).' <span class="screen-reader-text">'.esc_html($role['label']).'</span></label>';
			}
			$html.='</td></tr>';
		}
		// PHP cannot submit an empty array; normalize this sentinel in submit().
		if(!$configurable){$html.='<input type="hidden" name="role_empty" value="1">';}
		return $html.'</tbody></table><input type="hidden" name="role_complete" value="1"><p><button class="button button-primary" type="submit">'.$this->t( __( 'Save role permissions', 'papijo-appearance-manager-for-h5p' ) ).'</button></p></form></section></div>';
	}
}
