<?php
// This file is generated. Do not modify it manually.
return array(
	'todo' => array(
		'apiVersion' => 3,
		'name' => 'smart-to-do-manager/todo',
		'title' => 'Smart Todo Manager',
		'category' => 'widgets',
		'icon' => 'list-view',
		'description' => 'A dynamic block to manage a todo list.',
		'keywords' => array(
			'todo',
			'tasks',
			'list'
		),
		'version' => '1.0.0',
		'textdomain' => 'smart-to-do-manager',
		'attributes' => array(
			'tasks' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'string'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./editor.css',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	)
);
