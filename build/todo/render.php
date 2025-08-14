
<?php
/**
 * Server-side rendering for the Smart Todo Manager block.
 *
 * @param array $attributes Block attributes.
 * @return string Block HTML.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tasks = isset( $attributes['tasks'] ) && is_array( $attributes['tasks'] ) ? $attributes['tasks'] : [];

echo '<div ' . get_block_wrapper_attributes() . '>';
echo '<ul class="todo-list">';
if ( empty( $tasks ) ) {
	echo '<li class="todo-empty">' . esc_html__( 'No tasks yet.', 'smart-to-do-manager' ) . '</li>';
} else {
	foreach ( $tasks as $task ) {
		echo '<li class="todo-item">' . esc_html( $task ) . '</li>';
	}
}
echo '</ul>';
echo '</div>';
