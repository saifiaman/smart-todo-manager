<?php
/**
 * Plugin Name:       Smart Todo Manager
 * Description:       A Gutenberg dynamic block and dashboard widget for managing a todo list.
 * Version:           1.0.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            Your Name
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       smart-to-do-manager
 *
 * @package SmartTodoManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/**
 * Registers the block using a `blocks-manifest.php` file, which improves the performance of block type registration.
 * Behind the scenes, it also registers all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
 */
function create_block_todo_block_init() {
	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` and registers the block type(s)
	 * based on the registered block metadata.
	 * Added in WordPress 6.8 to simplify the block metadata registration process added in WordPress 6.7.
	 *
	 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
	 */
	if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
		wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
		return;
	}

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` file.
	 * Added to WordPress 6.7 to improve the performance of block type registration.
	 *
	 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
	 */

// Add Smart Todo Manager to the WordPress Dashboard
function smart_todo_manager_dashboard_widget() {
	wp_add_dashboard_widget(
		'smart_todo_manager_widget',
		'Smart Todo Manager',
		'smart_todo_manager_dashboard_widget_display'
	);
}
add_action('wp_dashboard_setup', 'smart_todo_manager_dashboard_widget');

function smart_todo_manager_dashboard_widget_display() {
	?>
	<div id="smart-todo-dashboard">
		<p><strong>Simple Todo List (Dashboard Widget)</strong></p>
		<ul id="smart-todo-list"></ul>
		<input type="text" id="smart-todo-input" placeholder="Add a task..." />
		<button id="smart-todo-add">Add</button>
	</div>
	<script>
	(function() {
		const list = document.getElementById('smart-todo-list');
		const input = document.getElementById('smart-todo-input');
		const addBtn = document.getElementById('smart-todo-add');
		let tasks = JSON.parse(localStorage.getItem('smartTodoDashboardTasks') || '[]');
		function render() {
			list.innerHTML = '';
			if (tasks.length === 0) {
				list.innerHTML = '<li style="color:#888">No tasks yet.</li>';
			} else {
				tasks.forEach((task, i) => {
					const li = document.createElement('li');
					li.textContent = task;
					li.style.marginBottom = '4px';
					const remove = document.createElement('button');
					remove.textContent = '×';
					remove.style.marginLeft = '8px';
					remove.onclick = function() {
						tasks.splice(i, 1);
						localStorage.setItem('smartTodoDashboardTasks', JSON.stringify(tasks));
						render();
					};
					li.appendChild(remove);
					list.appendChild(li);
				});
			}
		}
		addBtn.onclick = function() {
			if (input.value.trim() !== '') {
				tasks.push(input.value.trim());
				localStorage.setItem('smartTodoDashboardTasks', JSON.stringify(tasks));
				input.value = '';
				render();
			}
		};
		render();
	})();
	</script>
	<?php
}
	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
	}
	/**
	 * Registers the block type(s) in the `blocks-manifest.php` file.
	 *
	 * @see https://developer.wordpress.org/reference/functions/register_block_type/
	 */
	$manifest_data = require __DIR__ . '/build/blocks-manifest.php';
	foreach ( array_keys( $manifest_data ) as $block_type ) {
		register_block_type( __DIR__ . "/build/{$block_type}" );
	}
}
add_action( 'init', 'create_block_todo_block_init' );
