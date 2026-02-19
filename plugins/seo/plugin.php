<?php

/**
 * Hostavy
 *
 * Copyright (C) 2022  Ziadin Givan
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 *
 */

/**
 * @package SEO Plugin
 * @version 0.1
 */
/*
Name: SEO Optimization
Slug: seo
Url: https://www.hostavy.com
Description: Add SEO capabilities like meta for content and schema markup.
Author: givanz
Version: 0.1
Thumb: seo.svg
Author url: https://www.hostavy.com
Settings: /admin/index.php?module=plugins/seo/settings
*/

use Hostavy\Plugins\Seo\Admin;
use Hostavy\Plugins\Seo\App;
use Hostavy\Plugins\Seo\Graphql;
use Hostavy\Plugins\Seo\Rest;

if (! defined('V_VERSION')) {
	die('Invalid request!');
}

class SeoPlugin {
	function admin() {
		$admin = new Admin();
	}

	function app() {
		$app = new App();
	}

	function rest() {
		$rest = new Rest();
	}

	function graphql() {
		$graphql = new Graphql();
	}

	function __construct() {
		if (APP == 'admin') {
			$this->admin();
		} else {
			if (APP == 'app') {
				$this->app();
			} else {
				if (APP == 'rest') {
					$this->rest();
				} else {
					if (APP == 'graphql') {
						$this->graphql();
					}
				}
			}
		}
	}
}

$seoPlugin = new SeoPlugin();
