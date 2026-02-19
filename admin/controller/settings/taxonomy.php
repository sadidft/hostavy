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

namespace Hostavy\Controller\Settings;

use function Hostavy\__;
use Hostavy\Controller\Crud;
use Hostavy\System\Event;

class Taxonomy extends Crud {
	protected $type = 'taxonomy';

	protected $controller = 'taxonomy';

	protected $module = 'settings';

	function index() {
		parent::index();

		$this->view->type          = ['categories' => __('Categories'), 'tags' => __('Tags')];
		$postType                  = ['post' => __('Post'), 'page' => __('Page'), 'product' => __('product')];

		$userPostTypes         = \Hostavy\getSetting('post', 'types', []);
		list($pluginPostTypes) = Event::trigger('Hostavy\Controller\Base', 'customPost', []);
		$customPost            = $userPostTypes + $pluginPostTypes;
		array_walk($customPost, fn (&$type, $key) => $type = ucfirst($key));
		$postType += $customPost;

		$userProductTypes         = \Hostavy\getSetting('product', 'types', []);
		list($pluginProductTypes) = Event::trigger('Hostavy\Controller\Base', 'customProduct', []);
		$customProduct            = $userProductTypes + $pluginProductTypes;
		array_walk($customProduct, fn (&$type, $key) => $type = ucfirst($key));
		$postType += $customProduct;

		$this->view->post_type     = $postType;

		//$this->view->taxonomy_id = $taxonomy_item_id;
	}
}
