<?php
domain::add('dawn/missions', __DIR__, false, new domain([
		'folder' => 'dawn/missions/',
		'heading' => 'Missions @ DAWN',
		'local' => 'http://localhost/dawn/missions/%subfol%/%site%/',
		'live' => 'https://%site%.amadeusweb.in/',
		'local-base' => 'http://localhost/dawn/missions/%subfol%/',
		'live-base' => 'https://sites.amadeusweb.in/missions/%subfol%/',
	],
	['%folder%www',
		'%folder%spirit/ideas',
		'%folder%spirit/indic',
		'%folder%education/pencil',
		'%folder%global/actionparty',
		],
	[
		'education',
		'global',
		'spirit',
	],
));
