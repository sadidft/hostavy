//set editing flag
head|append = <?php
$hostavy_is_page_edit = Hostavy\isEditor();
$is_admin = \Hostavy\isAdmin();
if ($is_admin && $hostavy_is_page_edit) {
	$customCssFile = DIR_THEMES .  Hostavy\System\Sites::getTheme() . DS . 'css'. DS . 'custom.css';
	if (file_exists($customCssFile)) {
		$css = file_get_contents($customCssFile);//'body {background:red}';
		echo "<style id=\"hostavyjs-styles\">$css</style>";
	}
	
	if (isset($_GET['preview'])) {
		echo '<link data-hostavy-helpers href="' . PUBLIC_PATH . 'css/hostavyjs-editor-helpers.css" rel="stylesheet">';
	}
}
?>

#hostavyjs-styles|hide = $hostavy_is_page_edit

body|prepend = <?php
if (isset($is_admin) && $is_admin && !$hostavy_is_page_edit && APP == 'app') {
		include_once(DIR_ROOT . '/admin/admin-bar.php');
}
?>
