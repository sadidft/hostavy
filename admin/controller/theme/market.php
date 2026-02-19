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

namespace Hostavy\Controller\Theme;

use function Hostavy\__;
use Hostavy\Controller\Base;
use Hostavy\System\CacheManager;
use Hostavy\System\Core\View;
use Hostavy\System\Extensions\Themes;
use Hostavy\System\Validator;

class Market extends Base {
	function install() {
		$slug = $this->request->post['slug'] ?? false;

		try {
			if ($slug) {
				$theme =  Themes :: getMarketList(['slug' => $slug])['themes'];

				if ($theme && isset($theme[0])) {
					$themeInfo = $theme[0];
					extract($themeInfo);
					$url          = Themes :: marketUrl();
					$downloadLink = "$url$download_link";

					$this->view->log[] = sprintf(__('Installing "%s"'), $name);
					$this->view->log[] = sprintf(__('Downloading "%s"'), $downloadLink);

					if ($tempFile = Themes :: download($downloadLink)) {
						$this->view->log[] = sprintf(__('Unpacking "%s"'), $tempFile);

						if (Themes :: install($tempFile, $slug, false)) {
							CacheManager::clearObjectCache('hostavy', 'themes_list_' . $this->global['site_id']);

							$themeName        = \Hostavy\humanReadable($slug);
							$themeName        = "<b>$themeName</b>";
							$themeActivateUrl = \Hostavy\url(['module' => 'theme/themes', 'action'=> 'activate', 'theme' => $slug]);

							$successMessage    = sprintf(__('Theme %s was successfully installed!'), $themeName, $themeActivateUrl);
							$this->view->log[] = $successMessage;

							$successMessage .= "<button class='btn btn-primary btn-sm m-2' formaction='$themeActivateUrl' name='theme' value='$slug'>" . __('Activate theme') . '</button>';
							$this->view->success[] = $successMessage;
						} else {
							$error                = sprintf(__('Error installing "%s"!'), $slug);
							$this->view->log[]    = $error;
							$this->view->errors[] = $error;
						}

						unlink($tempFile);
					} else {
						$this->view->errors[] = sprintf(__('Error downloading "%s" from %s!'), $slug, $downloadLink);
					}
				} else {
					$this->view->errors[] = sprintf(__('Theme "%s" not found!'), $slug);
				}
			}
		} catch (\Exception $e) {
			$error                = $e->getMessage();
			$this->view->errors[] = $error;
		}

		if (isset($this->request->get['json'])) {
			$this->view->setType('json');
		}
	}

	function index() {
		$view = View :: getInstance();

		$validator = new Validator(['themes']);

		//allow only fields that are in the validator
		$request = array_filter($validator->filter($this->request->get));
		$themes  = [];

		$request['limit'] = $this->view->limit = 8;

		try {
			$themes     = Themes :: getMarketList($request);
			$categories = Themes :: getMarketCategories(['limit' => 100] + $request, 'categories');
			$installed  = Themes :: getList($this->global['site_id']);

			foreach ($themes['themes'] as &$theme) {
				$theme['installed']  = isset($installed[$theme['slug']]);
			}
		} catch (\Exception $e) {
			$view->warning[] =  __('Failed to connect to marketplace');

			if (DEBUG) {
				$view->errors[] =  $e->getMessage();
			}
		}

		$view->set($themes);
		$view->categories = $categories['categories'];
		$view->set($request);
	}
}
