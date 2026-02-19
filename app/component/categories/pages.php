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

namespace Hostavy\Component\Categories;

use Hostavy\System\Component\ComponentBase;
use Hostavy\System\Event;
use Hostavy\System\Images;
use function Hostavy\url;

class Pages extends ComponentBase {
	public static $defaultOptions = [
		'start'            => 0,
		'limit'            => 7,
		'posts_start'      => 0,
		'posts_limit'      => NULL,
		'type'             => 'categories',
		'post_type'        => 'post',
		'site_id'          => NULL,
		'order'            => ['url', 'price asc'],
		'taxonomy_item_id' => NULL,
		'page'             => 1,
		'parent_id'        => NULL,
	];

	function results() {
		$category = new \Hostavy\Sql\CategorySQL();
		$results  = $category->getCategoriesPages($this->options);

		//count the number of child categories (subcategories) for each category
		if (isset($results['categories'])) {
			foreach ($results['categories'] as $taxonomy_item_id => &$category) {
				$parent_id          = $category['parent_id'] ?? false;
				$category['active'] = false;

				if (! isset($category['children'])) {
					$category['children'] = 0;
				}

				if (isset($category['post']) && $category['post'] && $category['post'][0] = '[') {
					$category['post'] = json_decode($category['post'], true);

					if (is_array($category['post'])) {
						if (isset($this->options['posts_limit'])) {
							$category['post'] = array_slice($category['post'], 0 , $this->options['posts_limit']);

							if (isset($category['image'])) {
								$category['image'] = Images::image($category['image'], 'post', $this->options['image_size'] ?? 'medium');
							}
						}

						$category['posts_count'] = count($category['post']);
					}
				}

				$category['url'] = url('product/category/index', $category);

				if (isset($category['image'])) {
					$category['image_url'] = Images::image($category['image'], 'taxonomy_item');
				}

				if ($parent_id > 0 && isset($results['categories'][$parent_id])) {
					$parent = &$results['categories'][$parent_id];

					if (isset($parent['children'])) {
						$parent['children']++;
					} else {
						$parent['children'] = 1;
					}
				}
			}
		}

		list($results) = Event :: trigger(__CLASS__,__FUNCTION__, $results);

		return $results;
	}
}
