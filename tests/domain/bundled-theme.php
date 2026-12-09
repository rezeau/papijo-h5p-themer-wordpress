<?php
/** Focused bundled-custom-Theme contracts; no WordPress bootstrap or database. */
if ( 'cli' !== PHP_SAPI ) { exit; }
define('ABSPATH', __DIR__.'/');
require dirname(__DIR__,2).'/includes/administration.php';
require dirname(__DIR__).'/admin/wordpress-doubles.php';
require __DIR__.'/in-memory-store.php';
use Papijo\H5PThemerWordPress\Storage\Schema;
use Papijo\H5PThemerWordPress\Storage\Storage_Installation;
use Papijo\H5PThemerWordPress\Admin\Admin_Service;
use Papijo\H5PThemerWordPress\Tests\In_Memory_Store;
use Papijo\H5PThemerWordPress\Theme\Library_Changes;
use Papijo\H5PThemerWordPress\Theme\Theme_Operations;
use Papijo\H5PThemerWordPress\Theme\Palette_Resolver;
use Papijo\H5PThemerWordPress\Theme\Preset_Catalog;
use Papijo\H5PThemerWordPress\Publication\Publication_Policy;
use Papijo\H5PThemerWordPress\Transfer\Theme_JSON;
$checks=0;
function verify($ok,$message){global $checks;++$checks;if(!$ok){throw new RuntimeException($message);}}
function plan($result){verify(!$result['errors'],'Valid ordinary custom Theme operation');return $result['data'];}
function initialize_post($store){$state=$store->read();$revision=$state===null?'absent':(string)$state['revision'];$context=Admin_Service::context($state);return array('pjh5pwp_op'=>'initialize','source'=>'','revision'=>$revision,'pjh5pwp_context'=>$context,'pjh5pwp_nonce'=>wp_create_nonce(Admin_Service::nonce_action('initialize','',$revision,$context)));}
$empty=Schema::initial();$seed=Schema::initial_with_bundled_theme();
verify($empty['definitions']===array(),'Empty primitive unchanged');verify(!(new Schema())->validate($seed)['errors'],'Seed schema valid');
verify(array_keys($seed['definitions'])===array('colorblind_friendly'),'Exactly one custom Theme');
$d=$seed['definitions']['colorblind_friendly'];verify(count($d['colors'])===25&&$d['schema_version']===2&&$d['density']==='large'&&$d['description']==='','Exact metadata and override count');
verify($d['label']==='Colorblind Friendly'&&$d['base_preset']===array('id'=>'daylight','version'=>'moodle-478fed30d2a4'),'Name and pinned inheritance');
verify($seed['settings']===$empty['settings']&&$seed['revision']===0,'Global default/revision unchanged; no global Density');
verify(count((new Preset_Catalog())->all()['data'])===5,'Exactly five built-ins');
$ref=array('kind'=>'custom','id'=>'colorblind_friendly');$resolved=plan((new Palette_Resolver())->resolve($ref,$seed['definitions']));
verify(!array_key_exists('density',$resolved),'Legacy definition Density does not become a runtime appearance preference');
$base=plan((new Preset_Catalog())->get('daylight','moodle-478fed30d2a4'));
verify($resolved['colors']===array_replace($base['colors'],$d['colors']),'Exact pinned inheritance and all overrides resolve');
$policy=new Publication_Policy();verify(!isset(plan($policy->catalog($seed['definitions'],$seed['publication']))['custom:colorblind_friendly']),'Unpublished exclusion');
$changes=new Library_Changes();$published=plan($changes->publish($seed,'custom:colorblind_friendly',true));verify(isset(plan($policy->catalog($published['definitions'],$published['publication']))['custom:colorblind_friendly']),'Published inclusion for shared learner catalog');
$copy=plan((new Theme_Operations())->duplicate($ref,'copy','Copy',$seed['definitions']));verify($copy['colors']===$d['colors']&&$copy['base_preset']===$d['base_preset'],'Ordinary duplication');
$json=plan((new Theme_JSON())->export($seed,array('colorblind_friendly')));$records=plan((new Theme_JSON())->parse($json));verify($records[0]['colors']==$d['colors']&&$records[0]['base_preset']===$d['base_preset'],'Ordinary color export/import');
foreach(array('installation','admin') as $path){
 $store=new In_Memory_Store();$setup=new Storage_Installation($store);$admin=new Admin_Service($store);
 if($path==='admin'){$post=initialize_post($store);$bad=$post;$bad['pjh5pwp_nonce']='bad';verify($admin->submit($bad)['errors']&&$store->read()===null,'Bad nonce cannot seed');$GLOBALS['pjh5pwp_test_cap']=false;verify($admin->submit($post)['errors']&&$store->read()===null,'Unauthorized cannot seed');$GLOBALS['pjh5pwp_test_cap']=true;plan($admin->submit($post));}else{verify($setup->initialize()['state']==='initialized','Explicit installer seeds');}
 verify($store->read()===$seed,'Both absent-library paths use exact seed');
 $edited=$d;$edited['label']='Administrator edit';$edited['colors']['--h5p-theme-background']='#123456';$next=plan($changes->replace($store->read(),$ref,$edited));verify($store->compare_and_swap(0,$next),'Ordinary edit persists');
 $before=serialize($store->read());$setup->initialize();$admin->submit(initialize_post($store));verify(serialize($store->read())===$before,'Initialization cannot overwrite edits');
 $next=plan($changes->delete($store->read(),$ref));verify($store->compare_and_swap(1,$next),'Ordinary deletion persists');$before=serialize($store->read());$setup->initialize();$admin->submit(initialize_post($store));verify(serialize($store->read())===$before&&!isset($store->read()['definitions']['colorblind_friendly']),'Deleted Theme never reseeded');
 $existing=new In_Memory_Store();verify($existing->compare_and_swap(null,$empty),'Old empty initialized library');$before=serialize($existing->read());(new Storage_Installation($existing))->initialize();(new Admin_Service($existing))->submit(initialize_post($existing));verify(serialize($existing->read())===$before,'Existing library without bundled Theme remains unchanged');
 verify(!$store->compare_and_swap(null,$seed),'Competing initializer cannot overwrite library');
}
echo 'Bundled custom Theme: '.$checks.' focused assertions passed; memory only.'.PHP_EOL;
