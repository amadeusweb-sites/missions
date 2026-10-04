<?php
domain::add('missions', __DIR__, domain::SkipList, new domain([
		'folder' => 'missions/',
		'heading' => 'Missions @ DAWN',
		'local' => 'http://localhost/missions/%subfol%/%site%/',
		'live' => 'https://%site%.missions.amadeusweb.in/',
		'local-base' => 'http://localhost/missions/%subfol%/',
		'live-base' => 'https://%subfol%.missions.amadeusweb.in/',
	],
	['%folder%www',

		],
	[
		'education',
		'pacifism',
		'culture',
		//members
		'people',
		'organizations',
		'coalitions',
		//sos
		'spirit', //spirit-in-matter
		'earth', //earth-stewardship
		'work', //work-ethos
		'morals', //moral-health
		'emotion', //emotional-development
		//
	],
));
