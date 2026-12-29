<?php

$dictionary = array(
	'SQLMETER_TOTAL_QUERIES' => 'Total queries',
	'SQLMETER_TIME' => 'Time',
	'SQLMETER_SECONDS' => 'seconds',
	'SQLMETER_LOAD' => 'Load',
	'SQLMETER_QUERIES_PER_SECOND' => 'queries/second',
	'SQLMETER_DOWNLOAD_RAW' => 'Download Raw',
	'SQLMETER_ANALYZE' => 'Analyze',
	'SQLMETER_CLICK' => 'Click',
	'SQLMETER_TO_PROCESS_LOG' => 'to process log!',
	'SQLMETER_TEXT_FILTER' => 'Text filter',
	'SQLMETER_OTHER' => 'Other',
	'SQLMETER_COMPARE_WITH' => 'Compare with:',
	'SQLMETER_QUERIES' => 'Queries',
	'SQLMETER_LOADING' => 'Loading...',
	'SQLMETER_START_CAPTURE' => 'Start capture',
	'SQLMETER_STOP_CAPTURE' => 'Stop capture',
	'SQLMETER_UPLOAD' => 'Upload',
	'SQLMETER_FILE' => 'File',
	'SQLMETER_STARTED' => 'Started',
	'SQLMETER_FINISHED' => 'Finished',
	'SQLMETER_NO_DATA' => 'No data',
	'SQLMETER_SELECT_ONLY' => 'Sorry, run is for SELECT queries only',
	'SQLMETER_EXPLAIN' => 'Explain',
	'SQLMETER_RUN' => 'Run',
	'SQLMETER_PER_SEC' => '/ sec',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
