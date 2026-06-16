<?php
function listParent() {
	if (nodeIsSection())
		variable('directory_of', '');
	else
		variable('dir_skipHome', true);
	variables([
		//'dir_skip_node' => true,
	]);
	features::ensureDirectory();
}
