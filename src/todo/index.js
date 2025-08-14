import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import './editor.scss';
import './style.scss';
import metadata from './block.json';

registerBlockType(metadata, {
	edit: Edit,
});
