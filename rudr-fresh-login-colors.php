<?php
/*
 * Plugin name: Fresh Login Colors
 * Description: This simple plugin applies colors from the "Fresh" admin color scheme to the WordPress login page.
 * Author: Misha Rudrastyh
 * Author URI: https://rudrastyh.com
 * Version: 1.0
 */

add_action( 'login_head', function() {
?><style type="text/css">
	/* notices */
	.login .message, .login .notice, .login .success{
		border-left-color: #4ab866;
		background-color: #eff9f1;
	}
	.login .notice-error{
		border-left-color: #cc1818;
		background-color: #fcf0f0;
	}
	/* buttons */
	.wp-core-ui .button-primary{
		background: #007cba;
		border-color: #007cba;
	}
	.wp-core-ui .button-primary:hover {
		background: #006ba1;
		border-color: #006ba1;
	}
	.wp-core-ui .button-primary:focus{
		background: #007cba;
		border-color: #007cba;
		box-shadow: 0 0 0 var(--wp-admin-border-width-focus, 1.5px) #007cba, inset 0 0 0 1px #fff;
	}
	.wp-core-ui .button-primary:active{
		background: #005a87;
		border-color: #005a87;
	}
	/* different types of fields in case someone decides to extend the form */
	input[type=color]:focus, 
	input[type=date]:focus, 
	input[type=datetime-local]:focus, 
	input[type=datetime]:focus, 
	input[type=email]:focus, 
	input[type=month]:focus, 
	input[type=number]:focus, 
	input[type=password]:focus, 
	input[type=search]:focus, 
	input[type=tel]:focus, 
	input[type=text]:focus, 
	input[type=time]:focus, 
	input[type=url]:focus, 
	input[type=week]:focus, 
	select:focus, 
	textarea:focus{
		border-color: #007cba;
		box-shadow: 0 0 0 var(--wp-admin-border-width-focus, 1.5px) #007cba;
	}
	input[type=checkbox]:focus{
		box-shadow: 0 0 0 2px #fff, 0 0 0 4px #007cba;
	}
	input[type=checkbox]:checked {
		background: #007cba;
		border-color: #007cba;
	}
	/* show/hide password button */
	.login  .button.wp-hide-pw{
		color: #007cba;
	}
	.login  .button.wp-hide-pw:hover{
		color:#006ba1;
	}
	.login .button.wp-hide-pw:focus{
		border-color: #007cba;
		box-shadow: 0 0 0 1px #007cba
	}
	/* links */
	a{
		color:#2271b1
	}
	a:hover,a:active, .login #backtoblog a:hover, .login #nav a:hover, .login h1 a:hover{
		color: #135e96
	}
    </style><?php
} );