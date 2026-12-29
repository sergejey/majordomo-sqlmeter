<?php

$dictionary = array(
	'SQLMETER_TOTAL_QUERIES' => 'Всего запросов',
	'SQLMETER_TIME' => 'Время',
	'SQLMETER_SECONDS' => 'сек',
	'SQLMETER_LOAD' => 'Нагрузка',
	'SQLMETER_QUERIES_PER_SECOND' => 'запросов/сек',
	'SQLMETER_DOWNLOAD_RAW' => 'Скачать исходный лог',
	'SQLMETER_ANALYZE' => 'Анализировать',
	'SQLMETER_CLICK' => 'Нажмите',
	'SQLMETER_TO_PROCESS_LOG' => 'для обработки лога!',
	'SQLMETER_TEXT_FILTER' => 'Фильтр по тексту',
	'SQLMETER_OTHER' => 'Прочее',
	'SQLMETER_COMPARE_WITH' => 'Сравнить с:',
	'SQLMETER_QUERIES' => 'Запросов',
	'SQLMETER_LOADING' => 'Загрузка...',
	'SQLMETER_START_CAPTURE' => 'Начать захват',
	'SQLMETER_STOP_CAPTURE' => 'Остановить захват',
	'SQLMETER_UPLOAD' => 'Загрузить',
	'SQLMETER_FILE' => 'Файл',
	'SQLMETER_STARTED' => 'Начало',
	'SQLMETER_FINISHED' => 'Завершение',
	'SQLMETER_NO_DATA' => 'Нет данных',
	'SQLMETER_SELECT_ONLY' => 'Извините, запускать можно только SELECT-запросы',
	'SQLMETER_EXPLAIN' => 'План',
	'SQLMETER_RUN' => 'Запустить',
	'SQLMETER_PER_SEC' => '/ сек',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
