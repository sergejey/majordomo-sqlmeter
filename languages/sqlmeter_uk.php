<?php

$dictionary = array(
	'SQLMETER_TOTAL_QUERIES' => 'Всього запитів',
	'SQLMETER_TIME' => 'Час',
	'SQLMETER_SECONDS' => 'с',
	'SQLMETER_LOAD' => 'Навантаження',
	'SQLMETER_QUERIES_PER_SECOND' => 'запитів/с',
	'SQLMETER_DOWNLOAD_RAW' => 'Завантажити вихідний лог',
	'SQLMETER_ANALYZE' => 'Аналізувати',
	'SQLMETER_CLICK' => 'Натисніть',
	'SQLMETER_TO_PROCESS_LOG' => 'для обробки логу!',
	'SQLMETER_TEXT_FILTER' => 'Фільтр за текстом',
	'SQLMETER_OTHER' => 'Інше',
	'SQLMETER_COMPARE_WITH' => 'Порівняти з:',
	'SQLMETER_QUERIES' => 'Запитів',
	'SQLMETER_LOADING' => 'Завантаження...',
	'SQLMETER_START_CAPTURE' => 'Почати захоплення',
	'SQLMETER_STOP_CAPTURE' => 'Зупинити захоплення',
	'SQLMETER_UPLOAD' => 'Завантажити',
	'SQLMETER_FILE' => 'Файл',
	'SQLMETER_STARTED' => 'Початок',
	'SQLMETER_FINISHED' => 'Завершення',
	'SQLMETER_NO_DATA' => 'Немає даних',
	'SQLMETER_SELECT_ONLY' => 'Вибачте, запускати можна лише SELECT-запити',
	'SQLMETER_EXPLAIN' => 'План',
	'SQLMETER_RUN' => 'Запустити',
	'SQLMETER_PER_SEC' => '/ с',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
