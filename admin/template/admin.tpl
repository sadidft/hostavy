[data-v-url]|href = <?php echo htmlspecialchars(Hostavy\url('@@__data-v-url__@@'));?>
form[data-v-url]|action = <?php echo htmlspecialchars(Hostavy\url('@@__data-v-url__@@'));?>

[data-v-url-params]|href = <?php echo Hostavy\url(@@__data-v-url-params__@@);?>
form[data-v-url-params]|action = <?php echo Hostavy\url(@@__data-v-url-params__@@);?>

[data-v-url][data-v-url-params]|href = <?php echo Hostavy\url('@@__data-v-url__@@' , @@__data-v-url-params__@@);?>
form[data-v-url][data-v-url-params]|action = <?php echo Hostavy\url('@@__data-v-url__@@' , @@__data-v-url-params__@@);?>

//csrf
[data-v-csrf]|value = <?php echo \Hostavy\session('csrf');?>
				  
/*body|prepend = <?php var_dump($this);?>*/

// head base|href = <?php echo Hostavy\themeUrlPath()?>

