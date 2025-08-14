
import { useState } from '@wordpress/element';
import { useBlockProps } from '@wordpress/block-editor';
import { Button, TextControl } from '@wordpress/components';
import './editor.scss';

export default function Edit({ attributes, setAttributes }) {
	const blockProps = useBlockProps();
	const [input, setInput] = useState('');
	const [tasks, setTasks] = useState(attributes.tasks || []);

	const addTask = () => {
		if (input.trim() === '') return;
		const newTasks = [...tasks, input.trim()];
		setTasks(newTasks);
		setAttributes({ tasks: newTasks });
		setInput('');
	};

	const removeTask = (index) => {
		const newTasks = tasks.filter((_, i) => i !== index);
		setTasks(newTasks);
		setAttributes({ tasks: newTasks });
	};

	return (
		<div {...blockProps}>
			<h3>Smart Todo Manager</h3>
			<div className="todo-input-row">
				<TextControl
					value={input}
					placeholder="Add a new task..."
					onChange={setInput}
					onKeyDown={(e) => {
						if (e.key === 'Enter') addTask();
					}}
				/>
				<Button
					variant="primary"
					onClick={addTask}
					disabled={input.trim() === ''}
					style={{ marginLeft: '8px' }}
				>
					Add
				</Button>
			</div>
			<ul className="todo-list">
				{tasks.length === 0 && <li className="todo-empty">No tasks yet.</li>}
				{tasks.map((task, i) => (
					<li key={i} className="todo-item">
						<span>{task}</span>
						<Button
							isDestructive
							onClick={() => removeTask(i)}
							className="todo-remove"
							aria-label={`Remove task ${task}`}
						>
							&times;
						</Button>
					</li>
				))}
			</ul>
		</div>
	);
}
