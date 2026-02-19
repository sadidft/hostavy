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

namespace Hostavy\Component\User;

use Hostavy\Sql\User_WishlistSQL;
use Hostavy\System\Component\ComponentBase;
use Hostavy\System\Event;
use Hostavy\System\Images;
use function Hostavy\url;

class Wishlist extends ComponentBase {
	public static $defaultOptions = [
		'user_id'    => null,
		'start'      => 0,
		'limit'      => 10,
		'image_size' => 'thumb',
	];

	//don't cache
	function cacheKey() {
		return false;
	}

	function results() {
		$results  = [];

		if ($this->options['user_id']) {
			$wishlist  = new User_WishlistSQL();
			$results   = $wishlist->getAll($this->options);

			if ($results && isset($results['user_wishlist'])) {
				foreach ($results['user_wishlist'] as $id => &$product) {
					if (isset($product['image']) && $product['image']) {
						$product['image'] = Images::image($product['image'], 'product', $this->options['image_size']);
					}

					$url                   = ['slug' => $product['slug'], 'product_id' => $product['product_id']];
					$product['url']        = url('product/product/index', $url);
					$product['delete-url'] =  url('user/wishlist/delete', $product);
				}
			}
		}

		list($results) = Event :: trigger(__CLASS__,__FUNCTION__, $results);

		return $results;
	}

	//called on each request
	function request($results, $index = 0) {
	}
}
