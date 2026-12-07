<?php
/**
 * Russian language file
 *
 * @package MajorDoMo
 * @author Serge Dzheigalo <sergejey@gmail.com> https://majordomohome.com/
 * @version 1.0
 */


$dictionary = array(

    /* hardcoded template strings */
    'PLAY_ON' => 'Воспроизвести на:',
    'ERROR_SENDING_REQUEST' => 'Ошибка отправки запроса',

    /* general */
    'SETTINGS_SITE_LANGUAGE_CODE' => 'ru_RU',
    'WIKI_URL' => 'https://ru.majordomohome.com/',
    'KB_URL'=>'https://kb.majordomohome.com/',
    'DEFAULT_COMPUTER_NAME' => 'Алиса',
    'WELCOME_GREETING' => 'Добро пожаловать!',
    'WELCOME_TEXT' => 'Спасибо, что пользуйтесь MajorDoMo -- открытой платформой домашней автоматизации. <br/><br/>Узнайте больше и присоединяйтесь к сообществу: <a href="<#LANG_WIKI_URL#>" target=_blank>Веб-сайт</a> | <a href="<#LANG_WIKI_URL#>forum/" target=_blank>Форум</a> | <a href="https://www.facebook.com/SmartLivingRu" target=_blank>Facebook страница</a> <br/>&nbsp;<br/>&nbsp;<br/><small>P.S. Вы можете изменить или удалить эту страницу через <a href="/admin.php?pd=&md=panel&inst=&action=layouts">Панель управления</a></small>',
    'CONTROL_PANEL' => 'Панель управления',
    'TERMINAL' => 'Терминал',
    'USER' => 'Пользователь',
    'SELECT' => 'выбрать',
    'CONTROL_MENU' => 'Меню',
    'YOU_ARE_HERE' => 'Вы здесь',
    'FRONTEND' => 'Веб-сайт',
    'MY_ACCOUNT' => 'Мой аккаунт',
    'LOGOFF' => 'Выйти',
    'CONSOLE' => 'Консоль',
    'CONSOLE_RETRY' => 'Повтор',
    'MODULE_DESCRIPTION' => 'Описание модуля',
    'STILL_WORKING' => 'Загружаются данные... Нажмите',
    'CLICK_HERE' => 'здесь',
    'TAKES_TOO_LONG' => ', если процесс загрузки занимает слишком много времени.',
    'SUBMIT_DIAGNOSTIC'=>'Отправка данных диагностики',

    'GENERAL_HOME_NETWORK' => 'Домашняя сеть',
    'GENERAL_SENSORS' => 'Сенсоры',
    'GENERAL_OPERATIONAL_MODES' => 'Режимы работы',
    'GENERAL_ENERGY_SAVING_MODE' => 'Энергосбережение',
    'GENERAL_SECURITY_MODE' => 'Безопасность',
    'GENERAL_NOBODYS_HOME_MODE' => 'Никого нет дома',
    'GENERAL_WE_HAVE_GUESTS_MODE' => 'У нас гости',
    'GENERAL_NIGHT_MODE' => 'Ночной режим',
    'GENERAL_DARKNESS_MODE' => 'Тёмное время суток',
    'GENERAL_PAIRING_MODE' => 'Привязка',

    'GENERAL_CLIMATE' => 'Климат',
    'GENERAL_WEATHER_FORECAST' => 'Прогноз погоды',
    'GENERAL_TEMPERATURE_OUTSIDE' => 'Температура за окном',
    'GENERAL_GRAPHICS' => 'Графики',

    'GENERAL_SECURITY_CAMERA' => 'Камеры наблюдения',
    'GENERAL_EVENTS_LOG' => 'История событий',

    'GENERAL_SERVICE' => 'Сервис',

    'GENERAL_GREEN' => 'Зелёный',
    'GENERAL_YELLOW' => 'Жёлтый',
    'GENERAL_RED' => 'Красный',
    'GENERAL_CHANGED_TO' => 'изменился на',
    'GENERAL_RESTORED_TO' => 'восстановился на',
    'GENERAL_SYSTEM_STATE' => 'Системный статус',
    'GENERAL_SECURITY_STATE' => 'Статус безопасности',
    'GENERAL_COMMUNICATION_STATE' => 'Статус связи',
    'GENERAL_STOPPED' => 'остановлен',
    'GENERAL_CYCLE' => 'цикл',
    'GENERAL_NO_INTERNET_ACCESS' => 'Нет доступа в Интернет',
    'GENERAL_SETTING_UP_LIGHTS' => 'Настраиваю освещение',
    'GENERAL_CONTROL' => 'Управление',
    'GENERAL_INSIDE' => 'Дома',
    'GENERAL_OUTSIDE' => 'На улице',
    'GENERAL_LIGHT' => 'Свет',
    'GENERAL_TURNOFF_EVERYTHING' => 'Выключить всё',
    'GENERAL_DAYTIME' =>'Светло',
    'GENERAL_NIGHTTIME' =>'Темно',
    'GENERAL_MESSAGES' =>'Сообщения',
    'GENERAL_TOMORROW' =>'Завтра',
    'GENERAL_MINMAX' => 'Мин/Макс',
    'GENERAL_METERS_PER_SECOND' => 'м/с',
    'GENERAL_CHART' => 'График',
    'GENERAL_ROOM_BATHROOM' => 'Ванная',
    'GENERAL_ROOM_LIVINGROOM' => 'Гостиная',
    'GENERAL_ROOM_HALL' => 'Коридор',
    'GENERAL_ROOM_KITCHEN' => 'Кухня',
    'GENERAL_ROOM_BEDROOM' => 'Спальня',
    'GENERAL_ROOM_TOILET' => 'Туалет',
    'GENERAL_SYSTEM_SHUTDOWN_REBOOT' => 'Перезагрузка/отключение',
    'GENERAL_SYSTEM_SHUTDOWN_WARNING' => 'Пожалуйста, подождите 30 секунд после запуска команды до отключения питания.',
    'GENERAL_SYSTEM_SHUTDOWN' => 'Выключить систему',
    'GENERAL_SYSTEM_REBOOT' => 'Перезагрузка системы',
    'GENERAL_STARTING' => 'начало',
    'GENERAL_ENDING' => 'конец',
    'GENERAL_CLOCKCHIME' => 'Кукушка',
    'GENERAL_LANGUAGE_TIMEZONE' => 'Язык/часовой пояс',
    'GENERAL_ACTIVATED' => 'активировано',
    'GENERAL_DEACTIVATED' => 'деактивировано',
    'GENERAL_STARTING_REBOOT' => 'Выполняется процедура перезагрузки.',
    'GENERAL_STARTING_SHUTDOWN' => 'Выполняется процедура отключения.',
    'GENERAL_IP_ADDRESS' => 'Ай-пи адрес',
    'GENERAL_SECURITY' => 'Безопасность',
    'GENERAL_RUNNING_OUT_SPACE' => 'Недостаточно места на диске',

    'SECTION_OBJECTS' => 'Объекты',
    'SECTION_APPLICATIONS' => 'Приложения',
    'SECTION_DEVICES' => 'Устройства',
    'SECTION_SETTINGS' => 'Настройки',
    'SECTION_SYSTEM' => 'Система',
    'SECTION_PANEL'=>'Панель',

    /* end general */

    /* module names */
    'APP_GPSTRACK' => 'GPS-трекер',
    'APP_PLAYER' => 'Плеер',
    'APP_MEDIA_BROWSER' => 'Медиа',
    'APP_PRODUCTS' => 'Продукты',
    'APP_TDWIKI' => 'Блокнот',
    'APP_WEATHER' => 'Погода',
    'APP_CALENDAR' => 'Календарь',
    'APP_READIT' => 'Присл. ссылки',
    'APP_QUOTES' => 'Цитаты',
    'APP_ALARMCLOCK' => 'Будильник',
    'APP_OPENWEATHER' => 'Погода от OpenWeatherMap',
    'SYS_DATEFORMAT' => 'Формат даты',
    'APP_YATRAFFIC' => 'Яндекс.Пробки',
    'APP_CHATBOX' => 'Сообщения',

    'MODULE_OBJECTS_HISTORY' => 'История объектов',
    'MODULE_BT_DEVICES' => 'Bluetooth-устройства',
    'MODULE_CONTROL_MENU' => 'Меню управления',
    'MODULE_OBJECTS' => 'Объекты',
    'MODULE_PINGHOSTS' => 'Устройства Online',
    'MODULE_SCRIPTS' => 'Сценарии',
    'MODULE_USB_DEVICES' => 'USB-устройства',
    'MODULE_WATCHFOLDERS' => 'Папки',
    'MODULE_LAYOUTS' => 'Домашние страницы',
    'MODULE_LOCATIONS' => 'Расположение',
    'LOCATIONS_INFO' => 'Модуль необходим для добавления и управления расположением (комнатами) в интерфейсе. Вместе с расположением будет создан объект в классе Rooms.',
    'MODULE_RSS_CHANNELS' => 'Каналы RSS',
    'MODULE_SETTINGS' => 'Общие настройки',
    'MODULE_TERMINALS' => 'Терминалы',
    'MODULE_USERS' => 'Пользователи',
    'MODULE_EVENTS' => 'События',
    'MODULE_JOBS' => 'Задания',
    'MODULE_MASTER_LOGIN' => 'Пароль доступа',
    'MODULE_SAVERESTORE' => 'Проверка обновлений',
    'MODULE_WEBVARS' => 'Веб-переменные',
    'MODULE_PATTERNS' => 'Шаблоны поведения',
    'MODULE_ONEWIRE' => '1-Wire',
    'MODULE_SCENES' => 'Сцены',
    'MODULE_SNMP' => 'SNMP',
    'MODULE_ZWAVE' => 'Z-Wave',
    'MODULE_SECURITY_RULES' => 'Правила безопасности',
    'MODULE_MQTT' => 'MQTT',
    'MODULE_MODBUS' => 'ModBus',
    'MODULE_CONNECT' => 'CONNECT',
    'MODULE_MARKET' => 'Маркет дополнений',
    'MODULE_MYBLOCKS' => 'Мои блоки',
    'MODULE_TEXTFILES' => 'Текстовые файлы',
    'MODULE_SOUNDFILES' => 'Звуковые файлы',
    'MODULE_SYSTEM_ERRORS' => 'Ошибки системы',
    'MODULE_MODULES' => 'Модули',
    'MODULE_USERLOG' => 'Журнал действий',
    'MODULE_PLANS' => 'Планы',
    'MODULE_ACTIONS_LOG' => 'История действий',
    'MODULE_DEVICES' => 'Простые устройства',
    'MODULE_CHARTS' => 'Графики',

    'SCENE_HIDDEN' => 'Не включать в список переключающихся сцен',
    'SCENE_AUTO_SCALE' => 'Автоматически изменять размер сцены',
    'SCALE_WIDTH' => 'По ширине экрана',
    'SCALE_HEIGHT' => 'По высоте экрана',
    'SCALE_BOTH' => 'По ширине и высоте',
    'SCENE_DEVICES_BACKGROUND' => 'Фон для устройств',
    'SCENE_RELOAD_INTERVAL' => 'Интервал перезагрузки, минут',

    'SETUP' => 'Настроить',


    'DATA_SAVED' => 'Данные сохранены!',
    'ALL' => 'Все',
    'EXECUTE' => 'Выполнить',
    'SCRIPT' => 'Сценарий',
    'CODE' => 'Код',


    'CALL_PARENT_METHOD' => 'Вызывать родительский метод',


    'BEFORE_CODE_EXECUTION' => 'перед выполнением кода',


    'AFTER_CODE_EXECUTION' => 'после выполнения кода',
    'NEVER' => 'никогда',
    'UPDATE' => 'Обновить',
    'CANCEL' => 'Отмена',

    'MAKE_COPY' => 'Создать копию (клонировать)',

    'ARE_YOU_SURE' => 'Вы уверены? Пожалуйста, подтвердите операцию.',
    'DELETE' => 'Удалить',

    'DELETE_SELECTED' => 'Удалить выбранное',
    'EXPORT_SELECTED' => 'Экспортировать выбранное',

    'CALL_METHOD' => 'Вызов метода',


    'BY_URL' => 'По ссылке',


    'COMMAND_LINE' => 'Через командную строку',


    'FILLOUT_REQURED' => 'Пожалуйста, заполните необходимые поля!',


    'NEW_OBJECT' => 'Новый объект',
    'TITLE' => 'Название',
    'ALT_TITLES'=>'Синонимы (через запятую)',
    'CLASS' => 'Класс',
    'DESCRIPTION' => 'Описание',
    'LOCATION' => 'Местоположение',
    'ADD' => 'Добавить',
    'BACK' => 'Назад',
    'OBJECT' => 'Объект',
    'DETAILS' => 'Детали',
    'PROPERTIES' => 'Свойства',
    'SOURCE' => 'Источник',
    'PROPERTY_IS_EMPTY' => 'Свойство пустое',
    'FULL_SIZE' => 'Полный размер',
    'METHODS' => 'Методы',
    'HISTORY' => 'История',


    'ADD_NEW_OBJECT' => 'Добавить новый объект',
    'PAGES' => 'Страницы',
    'EDIT' => 'Редактировать',


    'NO_OBJECTS_DEFINED' => 'Нет заданных объектов',


    'ADD_NEW_PROPERTY' => 'Добавить новое свойство',


    'NEW_RECORD' => 'Новая запись',
    'PATTERN' => 'Шаблон',


    'TIME_LIMIT' => 'Ограничение по времени',
    'SECONDS' => 'секунд',


    'EXECUTE_ON_MATCH' => 'Выполнить при совпадении',
    'SUBMIT' => 'Сохранить',


    'ADD_NEW_RECORD' => 'Добавить новую запись',
    'EDIT_RECORD' => 'Редактирование записи',


    'NO_RECORDS_FOUND' => 'Нет данных',
    'COMMAND' => 'Команда',


    'RUN_IN' => 'Выполнить через',
    'MINUTES' => 'минуты',
    'HOURS' => 'часы',
    'PROCESSED' => 'обработано',


    'IN_QUEUE' => 'в очереди',


    'NEW_SCRIPT' => 'Новый сценарий',


    'EXECUTE_SCRIPT_AFTER_UPDATE' => 'выполнить после сохранения',


    'RUN_BY_URL' => 'Запуск по ссылке',


    'ADD_NEW_SCRIPT' => 'Добавить новый сценарий',


    'GENERAL_SETTINGS' => 'Общие настройки',


    'SETTINGS_UPDATED' => 'Настройки сохранены!',
    'SETTINGS_ERROR' => 'Не удалось сохранить настройку',


    'DEFAULT_VALUE' => 'Значение по умолчанию',


    'RESET_TO_DEFAULT' => 'Сбросить',
    'SEARCH' => 'Поиск',
    'USERNAME' => 'Имя пользователя',
    'NAME' => 'Имя',
    'EMAIL' => 'E-mail',
    'SKYPE' => 'Skype',


    'MOBILE_PHONE' => 'Мобильный телефон',


    'ADD_METHOD' => 'Добавить новый метод',


    'PARENT_METHODS' => 'Родительские методы:',
    'OVERWRITE' => 'Переписать',
    'ONLY_CLASSES' => 'Не импортировать объекты',

    'NEW_METHOD' => 'Новый метод',
    'HOME' => 'Начало',
    'OFF' => 'Выкл',
    'ON' => 'Вкл',


    'ADD_NEW_SECTION' => 'Добавить новый раздел',
    'EXPAND' => 'Расширить',


    'PARENT_MENU_ITEM' => 'Родительский пункт меню',
    'PRIORITY' => 'Приоритет',
    'TYPE' => 'Тип',
    'LABEL' => 'Подпись',


    'NEW_WINDOW' => 'Новое окно',
    'URL' => 'Ссылка',


    'JS_COMMAND' => 'JavaScript команда',
    'BUTTON' => 'Клавиша',


    'ON_OFF_SWITCH' => 'Выключатель',


    'SELECT_BOX' => 'Поле выбора',


    'SLIDER_BOX' => 'Слайдер',


    'PLUS_MINUS_BOX' => 'Плюс-минус',


    'TIME_PICKER' => 'Выбор времени',


    'TEXT_BOX' => 'Текстовое поле',
    'DATE_BOX' => 'Дата',
    'COLOR_PICKER' => 'Выбор цвета',


    'CUSTOM_HTML_BOX' => 'HTML-блок',
    'ICON' => 'Иконка',


    'MIN_VALUE' => 'Мин. значение',


    'MAX_VALUE' => 'Макс. значение',


    'STEP_VALUE' => 'Шаг изменений',
    'DATA' => 'Данные',
    'INTERFACE' => 'Интерфейс',


    'AUTO_UPDATE_PERIOD' => 'Период автообновления',
    'UPDATEARHIVE_DONE' => 'Скачиваем архив',
    'POLLING_PERIOD' => 'Период опроса',


    'CURRENT_VALUE' => 'Текущее значение',
    'PROPERTY' => 'Свойство',


    'ONCHANGE_OBJECT' => 'Запускать Объект',
    'ONCHANGE_METHOD' => 'Запускать метод при изменении',
    'METHOD' => 'Метод',
    'ONCHANGE_SCRIPT' => 'Сценарий',
    'ONCHANGE_SCRIPT_EV' => 'сценариев',
    'ONCHANGE_CODE' => 'Код',


    'TARGET_WINDOW' => 'Окно',
    'WIDTH' => 'Ширина',
    'HEIGHT' => 'Высота',


    'ON_THE_SAME_LEVEL' => 'На этом уровне',


    'CHILD_ITEMS' => 'Дочерние пункты',
    'ADDED' => 'Добавлено',
    'VALUE' => 'Значение',


    'OLD_VALUE' => 'Старое значение',


    'NEW_VALUE' => 'Новое значение',
    'UPDATES' => 'Обновления',


    'NO_UPDATES_AVAILABLE' => 'Нет доступных обновлений',


    'NEW_VERSION' => 'Новая версия',


    'INSTALL_NEW_MODULES' => 'Установить новые модули',


    'NO_MODULES_AVAILABLE' => 'Нет доступных модулей',


    'GET_LIST_OF_MODULES' => 'Получить список модулей',


    'SUBMIT_NEWER_FILES' => 'Отправить новые файлы',


    'NO_FILES_TO_SUBMIT' => 'Нет файлов для отправки',
    'FOLDER' => 'Папка',


    'YOUR_NAME' => 'Ваше имя',
    'YOUR_EMAIL' => 'Ваш e-mail',
    'NOTES' => 'Заметки',


    'SUBMIT_SELECTED_FILES' => 'Отправить выбранные файлы',


    'CHECK_FILES_FOR_SUBMIT' => 'Выберите файлы для отправки',
    'DESIGN' => 'Дизайн',


    'FILES_UPLOADED' => 'Файлы загружены',


    'CLEAR_TEMPORARY_FOLDER' => 'Очистить временную папку',


    'ADD_NEW_CLASS' => 'Добавить новый класс',
    'OBJECTS' => 'Объекты',
    'EXPORT' => 'Экспорт',
    'EXPORT_CLASS_FULL' => 'Экспорт Класса и Объектов',
    'EXPORT_CLASS_NO_OBJECTS' => 'Экспорт Класса (без объектов)',


    'IMPORT_CLASS_FROM_FILE' => 'Импортировать класс из файла',
    'IMPORT' => 'Импортировать',


    'NEW_CLASS' => 'Новый класс',


    'PARENT_CLASS' => 'Родительский класс',


    'DO_NOT_SAVE_CLASS_ACTIVITY' => 'не сохранять активность объектов класса в лог',
    'MAIN' => 'Основное',


    'STRING_BACK' => 'Назад',
    'STRING_SUCCESS' => 'Данные были сохранены!',
    'STRING_ERROR' => 'Ошибка',
    'STRING_NEW_RECORD' => 'Новая запись',


    'SHOUTROOMS_TITLE' => 'Название',
    'SHOUTROOMS_PRIORITY' => 'Приоритет',


    'FORM_SUBMIT' => 'Сохранить',
    'FORM_ADD' => 'Добавить',
    'FORM_CANCEL' => 'Отмена',


    'STRING_ADD_NEW' => 'Добавить',


    'SHOUTROOMS_STRING_PUBLIC' => 'Открытая',
    'SHOUTROOMS_STRING_PRIVATE' => 'Приватная',


    'STRING_EDIT' => 'Редактировать',
    'STRING_DELETE' => 'Удалить',
    'STRING_NOT_FOUND' => 'Не найдено',


    'SHOUTROOMS_STRING_SHOUTROOMS' => 'ShoutRooms',


    'NEW_LOCATION' => 'Новое местоположение',


    'ADD_NEW_LOCATION' => 'Добавить новое местоположение',
    'LOADING' => 'Загрузка...',


    'PLEASE_LOGIN' => 'Пожалуйста, войдите в систему.',
    'SEND' => 'Отправить',


    'SHOUTBOX_STRING_DELETE_ALL' => 'Удалить всё',


    'STRING_PAGES' => 'Страницы',


    'MEMBERS_MEMBER' => 'Пользователь',


    'SHOUTBOX_MESSAGE' => 'Сообщение',
    'SHOUTBOX_ADDED' => 'Добавлено',


    'STRING_DELETE_CONFIRM' => 'Вы уверены?',


    'DELETE_UNKNOWN_DEVICES' => 'Удалить неизвестные устройства',
    'SERIAL' => 'Серийный номер',


    'FIRST_ATTACHED' => 'Подключено впервые',


    'LAST_ATTACHED' => 'Подключено в последний раз',


    'EXECUTE_ON_ATTACH' => 'Выполнить при подключении',
    'HOSTNAME' => 'Хост (адрес)',


    'SEARCH_WORD' => 'Искать слово',


    'ONLINE_ACTION' => 'Действие при переходе в Online',


    'OFFLINE_ACTION' => 'Действие при переходе в Offline',


    'ONLINE_CHECK_INTERVAL' => 'Интервал проверки (когда online)',


    'OFFLINE_CHECK_INTERVAL' => 'Интервал проверки (когда offline)',
    'LOG' => 'Лог событий',


    'ADD_NEW_HOST' => 'Добавить новый хост',
    'ONLINE' => 'Online',
    'OFFLINE' => 'Offline',
    'UNKNOWN' => 'Неизвестно',


    'DELETE_ALL_UNKNOWN_DEVICES' => 'Удалить все неизвестные устройства',
    'DELETE_FOUND_ONCE' => 'Удалить все устройства, обнаруженные только один раз',


    'FOUND_FIRST' => 'Обнаружено впервые',
    'FOUND_LAST' => 'Обнаружено в последний раз',


    'PAST_DUE' => 'Пропущено',
    'TODAY' => 'Сегодня',


    'NOTHING_TO_DO' => 'Нечего делать... Везёт же!',
    'SOON' => 'Скоро',


    'DONE_RECENTLY' => 'Недавно выполнено',
    'PREVIEW' => 'Просмотр',


    'SYSTEM_NAME' => 'Системное имя',
    'EVENT' => 'Событие',
    'TASK' => 'Задача',
    'DONE' => 'Готово',
    'DATE' => 'Дата',


    'NO_DUE_DATE' => 'без конкретной даты',


    'IS_REPEATING' => 'повторяющееся',
    'YEARLY' => 'Ежегодно',
    'MONTHLY' => 'Ежемесячно',
    'WEEKLY' => 'Еженедельно',
    'OTHER' => 'Другое',


    'RESTORE_IN' => 'Восстановить через',


    'IN_DAYS' => 'дней',


    'AFTER_COMPLETION' => 'после выполнения',


    'MORE_DETAILS' => 'Детали',


    'ANY_USER' => 'Любой пользователь',
    'ANY_LOCATION' => 'Любое местоположение',


    'RUN_SCRIPT' => 'Запустить сценарий',


    'WHEN_TASK_WILL_BE_DONE' => 'когда задача будет выполнена',


    'SIMILAR_ITEMS' => 'Похожие записи',


    'LOCATION_CODE' => 'Код корода (city id)',
    'REFRESH' => 'Обновить',


    'ERROR_GETTING_WEATHER_DATA' => 'Ошибка получения данных о погоде',


    'CLEAR_ALL' => 'Очистить всё',


    'ADD_NEW_CHANNEL' => 'Добавить новый канал',


    'LAST_CHECKED' => 'Последняя проверка',


    'RSS_CHANNELS' => 'RSS-каналы',
    'RSS_NEWS' => 'RSS-новости',


    'NEW_CHANNEL' => 'Новый канал',


    'SOURCE_URL' => 'URL-источник',


    'CHECK_EVERY' => 'Проверять каждые',


    'EXECUTE_FOR_NEW_RECORDS' => 'Выполнять для новых записей',


    'TERMINAL_FROM' => 'From terminal',


    'USER_FROM' => 'From user',
    'USER_TO' => 'To user',
    'WINDOW' => 'Окно',
    'EXPIRE' => 'Истекает',


    'TERMINAL_TO' => 'To terminal',


    'NEW_PAGE' => 'Новая страница',
    'APP' => 'Приложение',
    'QUANTITY' => 'Кол-во',
    'ACTION' => 'Действие',
    'CATEGORY' => 'Категория',
    'ADD_NEW_CATEGORY' => 'Добавить категорию',
    'PRODUCT' => 'Продукт',


    'DELETE_CATEGORY' => 'Удалить категорию',
    'MISSING' => 'Отсутствующие',


    'IN_STORAGE' => 'В наличии',
    'BUY' => 'Купить',
    'CODES' => 'Коды',
    'PARENT' => 'Родитель',
    'ROOT' => '(корень)',


    'CREATE_NOTE' => 'Создать заметку',
    'TOTAL' => 'Всего',


    'EXPIRE_IN' => 'Истекает через',
    'DAYS' => 'дней',
    'CATEGORIES' => 'Категории',


    'ALL_PRODUCTS' => 'Все продукты',
    'EXPIRED' => 'Истёкшие',


    'SHOPPING_LIST' => 'Покупки',
    'PRODUCTS' => 'Продукты',
    'IMAGE' => 'Изображение',


    'EXPIRATION_DATE' => 'Дата истечения срока годности',


    'DEFAULT_EXPIRE_IN' => 'По-умолчанию "истекает через"',
    'UPDATED' => 'Обновлено',


    'RECOMENDED_QUANTITY' => 'Рекомендуемое кол-во',


    'DELETE_FROM_DATABASE' => 'Удалить из базы данных',


    'RESCAN_DEVICES' => 'Сканировать устройства',


    'NO_DEVICES_FOUND' => 'Нет устройств',
    'ID' => 'ID',


    'CHECK_INTERVAL' => 'Интервал проверки',


    'LINKED_OBJECT' => 'Связанный объект',
    'LINKED_PROPERTY' => 'Связанное св-во',
	'LINKED_METHOD' => 'Запускать метод',
    'SET' => 'установить',


    'ONCHANGE_ACTION' => 'Действие при изменении',
    'RESET' => 'Сбросить',


    'MORE_INFO' => 'Детали',
    'PATH' => 'Путь',


    'INCLUDE_SUBFOLDERS' => 'включая подпапки',


    'CHECK_MASK' => 'Маска файлов',
    'EXAMPLE' => 'Пример',


    'AUTHORIZATION_REQUIRED' => 'Требуется авторизация',
    'PASSWORD' => 'Пароль',


    'SOURCE_PAGE_ENCODING' => 'Кодировка страницы',
    'OPTIONAL' => 'не обязательно',


    'BY_DEFAULT' => 'по умолчанию',


    'SEARCH_PATTERN' => 'Шаблон поиска',


    'LATEST_VALUE' => 'Последнее значение',


    'ADD_NEW' => 'Добавить',


    'REFRESH_ALL' => 'Обновить все',


    'NEW_PROPERTY' => 'Новое свойство',


    'KEEP_HISTORY_DAYS' => 'Хранить историю (дней)',


    'DO_NOT_KEEP' => 'не хранить историю',

    'KEEP_HISTORY' => 'хранить историю',

    'PARENT_PROPERTIES' => 'Родительские свойства',


    'ADD_NEW_COLLECTION' => 'Добавить новую коллекцию',


    'NEW_SKIN_INSTALLED' => 'Новый skin установлен',


    'INCORRECT_FILE_FORMAT' => 'Некорректный формат файла',


    'CANNOT_CREATE_FOLDER' => 'Не могу создать папку',


    'SKIN_ALREADY_EXISTS' => 'Skin уже существует',


    'UPLOAD_NEW_SKIN' => 'Загрузка нового skin-а',


    'INSTALL_SKIN' => 'Установить skin',


    'NO_ADDITIONAL_SKINS_INSTALLED' => 'Нет дополнительных skin-ов',
    'BACKGROUND' => 'Фоновое изображение',


    'SCENE' => 'Сцена',
    'ADD_NEW_SCENE' => 'Добавить новую сцену',
    'USE_ELEMENT_TO_POSITION_RELATED' => 'Позиционировать относительно',
    'NO_RELATED' => 'Левого верхнего угла',
    'TOP' => 'Отступ сверху',
    'LEFT' => 'Отступ слева',
    'STATES' => 'Состояния',
    'ADD_NEW_STATE' => 'Добавить новое состояние',


    'RUN_SCRIPT_ON_CLICK' => 'Выполнить сценарий при клике',
    'SHOW_MENU_ON_CLICK' => 'Показать меню при клике',
    'SHOW_HOMEPAGE_ON_CLICK' => 'Показать домашнюю страницу при клике',
    'SHOW_URL_ON_CLICK' => 'Открыть ссылку при клике',
    'SHOW_SCENE_ON_CLICK' => 'Показать другую сцену',


    'DISPLAY_CONDITION' => 'Условие отображения',


    'ALWAYS_VISIBLE' => 'всегда показывать',
    'SIMPLE' => 'простое',
    'ADVANCED' => 'расширенное',


    'SWITCH_SCENE_WHEN_ACTIVATED' => 'переключить на сцену при активации',

    'APPEAR_ANIMATION' => 'Анимация появления',
    'APPEAR_LEFTTORIGHT' => 'Слева-на-право',
    'APPEAR_RIGHTTOLEFT' => 'Справа-на-лево',
    'APPEAR_TOPTOBOTTOM' => 'Сверху-вниз',
    'APPEAR_BOTTOMTOTOP' => 'Снизу-вверх',
    'APPEAR_BLINK' => 'Моргание',
    'APPEAR_SCALE' => 'Масштаб',


    'ADD_NEW_ELEMENT' => 'Добавить новый элемент',
    'ELEMENTS' => 'Элементы',


    'CAN_PLAY_MEDIA' => 'может проигрывать медиа-контент',
    'CAN_TTS' => 'может принимать уведомления от системы',
    'MIN_MSG_LEVEL' => 'Минимальный уровень важности сообщений',


    'PLAYER_TYPE' => 'Тип плеера',
    'DEFAULT' => 'По умолчанию',


    'MAKE_SURE_YOU_HAVE_CONTROL_OVER_HTTP_ENABLED' => 'Проверьте, что включена возможность управления по HTTP-протоколу',


    'PLAYER_PORT' => 'Порт доступа к плееру',
    'PLAYER_USERNAME' => 'Имя пользователя доступа к плееру',
    'PLAYER_PASSWORD' => 'Пароль доступа к плееру',
    'DEVICE' => 'Устройство',


    'CLEAR_LOG' => 'Очистить лог',


    'OPTIMIZE_LOG' => 'Оптимизировать лог',
    'LATITUDE' => 'Широта',
    'LONGITUDE' => 'Долгота',
    'SPEED' => 'Скорость',
    'ACCURACY' => 'Точность',


    'BATTERY_LEVEL' => 'Уровень заряда',
    'CHARGING' => 'На зарядке',
    'MAP' => 'Карта',
    'RANGE' => 'Радиус действия',
    'ALTITUDE' => 'Высота',
    'PROVIDER' => 'Провайдер',

    'LOCATIONS' => 'Места',
    'DEVICES' => 'Устройства',
    'ACTIONS' => 'Действия',
    'HOME_LOCATION' => 'Дом (место)',

    'ACTION_TYPE' => 'Тип действия',
    'EXECUTED' => 'Выполнено',


    'VIRTUAL_USER' => 'Виртуальный пользователь',

    'WIND' => 'Ветер',
    'PRESSURE' => 'Давление',
    'HUMIDITY' => 'Влажность',
    'GET_AT' => 'Обновлено',
    'MMHG' => 'мм рт.ст.',
    'HPA' => 'гПа',
    'M_S' => 'м/с',
    'N' => 'С',
    'NNE' => 'ССВ',
    'NE' => 'СВ',
    'ENE' => 'ВСВ',
    'E' => 'В',
    'ESE' => 'ВЮВ',
    'SE' => 'ЮВ',
    'SSE' => 'ЮЮВ',
    'S' => 'Ю',
    'SSW' => 'ЮЮЗ',
    'SW' => 'ЮЗ',
    'WSW' => 'ЗЮЗ',
    'W' => 'З',
    'WNW' => 'ЗСЗ',
    'NW' => 'CЗ',
    'NNW' => 'CCЗ',


    'LONG_OPERATION_WARNING' => 'Внимание: данная операция может занять длительное время (несколько минут). Пожалуйста, дождитесь завершения после запуска.',

    'STARRED' => 'Избранное',

    'USE_BACKGROUND' => 'Использовать фон',
    'YES' => 'Да',
    'NO' => 'Нет',

    'USE_JAVASCRIPT' => 'Дополнительный код JavaScript',
    'USE_CSS' => 'Дополнительный код CSS',

    'PERIOD' => 'Период',
    'PERIOD_TODAY' => 'Сегодня',
    'PERIOD_DAY' => 'Сутки (24 часа)',
    'PERIOD_WEEK' => 'Неделя',
    'PERIOD_MONTH' => 'Месяц',
    'PERIOD_CUSTOM' => 'Выбрать',
    'SEARCH' => 'Искать',
    'SEARCH_LABEL' => 'Поиск:',
    'SHOWHIDE' => 'Показать/Скрыть',

    'AUTO_UPDATE' => 'Авто обновл.',
    'CHANNEL' => 'Канал',
    'ADD_URL' => 'Добавить URL',
    'OPEN' => 'Открыть',
    'SEND_TO_HOME' => 'Отпр. домой',

    'EXT_ID' => 'Использовать элемент',
    'VISIBLE_DELAY' => 'Задержка при ротации',

    'TREE_VIEW' => 'В виде Дерева',
    'LIST_VIEW' => 'В виде Списка',

    'FILTER_BY_CLASS' => 'Фильтр по Классу',
    'FILTER_BY_LOCATION' => 'Фильтр по Расположению',

    'PHOTO' => 'Фотография',
    'DEFAULT_USER' => 'пользователь по умолчанию для системы',
    'IS_ADMIN' => 'администратор системы',

    'COUNTER_REQUIRED' => 'Количество попыток',
    'COUNTER_REQUIRED_COMMENT' => '(0 — переключение с первой попытки)',

    'ACCESS_CONTROL' => 'Контроль доступа',

    'SECURITY_OBJECT_ID' => 'Объект защиты',
    'SECURITY_TERMINALS' => 'Доступ с терминалов',
    'SECURITY_USERS' => 'Доступно для пользователей',
    'SECURITY_TIMES' => 'Доступно в часы',
    'ALLOW_EXCEPT_ABOVE' => 'всегда доступно за исключением выбранного',

    'INLINE_POSITION' => 'Расположить на уровне предыдущего элемента',

    'SUB_PRELOAD' => 'Загружать дочерние элементы в раскрывающуюся область',

    'RUN_PERIODICALLY' => 'Выполнять периодически',
    'RUN_TIME' => 'Время запуска',
    'RUN_WEEKDAYS' => 'Дни недели',
    'WEEK_SUN' => 'Воскресенье',
    'WEEK_MON' => 'Понедельник',
    'WEEK_TUE' => 'Вторник',
    'WEEK_WED' => 'Среда',
    'WEEK_THU' => 'Четверг',
    'WEEK_FRI' => 'Пятница',
    'WEEK_SAT' => 'Суббота',

    'PARENT_CONTEXT' => 'Доступно в контексте',
    'IS_CONTEXT' => 'использовать как контекст',
    'TIMEOUT' => 'Время ожидания команды',
    'SET_CONTEXT_TIMEOUT' => 'По истечении времени переключить в',
    'TIMEOUT_CODE' => 'По истечении времени выполнить',
    'GLOBAL_CONTEXT' => 'глобальный контекст',

    'LAST_RULE' => 'не проверять другие шаблоны при совпадении',

    'SETTINGS_SECTION_' => 'Общие',
    'SETTINGS_SECTION_HOOK' => 'Обработчики',
    'SETTINGS_SECTION_BEHAVIOR' => 'Поведение',
    'SETTINGS_SECTION_BACKUP' => 'Резервное копирование',
    'SETTINGS_SECTION_SCENES' => 'Сцены',
    'SETTINGS_SECTION_REMOTE' => 'Внешний доступ',

    'DEVICE_ID' => 'ID устройства',
    'REQUEST_TYPE' => 'Тип запроса',
    'REQUEST_START' => 'Стартовый адрес',
    'REQUEST_TOTAL' => 'Кол-во элементов',
    'RESPONSE_CONVERT' => 'Преобразование данных',
    'CHECK_NEXT' => 'Следующая проверка',
    'CODE_TYPE' => 'Использовать для программирования',


    'GENERAL' => 'Общее',
    'TIME' => 'Время',
    'LOGIC' => 'Логика',
    'LOOPS' => 'Циклы',
    'MATH' => 'Математика',
    'TEXT' => 'Текст',
    'LISTS' => 'Списки',
    'VARIABLES' => 'Переменные',
    'FUNCTIONS' => 'Функции',

    'DO_NOTHING' => 'Ничего не делать',
    'DO_ONCLICK' => 'Выполнить при клике',

    'STYLE' => 'Стиль',
    'PLACE_IN_CONTAINER' => 'Расположить в контейнере',
    'POSITION_TYPE' => 'Позиционирование',
    'POSITION_TYPE_ABSOLUTE' => 'Абсолютное',
    'POSITION_TYPE_SIDE' => 'Друг за другом',

    'CONTAINER' => 'Контейнер',
    'SLIDER' => 'Слайдер',
    'INFORMER' => 'Информер',

    'NAV_LINK' => 'Нав. ссылка (новое окно)',
    'WARNING' => 'Уведомление',
    'NAV_LINK_GO' => 'Нав. ссылка (переход)',

    'TOOLS' => 'Инструменты',
    'COLOR' => 'Цвет',

    'WALLPAPER' => 'Обои',

    'ADDITIONAL_STATES' => 'Дополнительные состояния',
    'MODE_SWITCH' => 'Индикатор режима',
    'HIGH_ABOVE' => 'Значение выше',
    'LOW_BELOW' => 'Значение ниже',
    'ADDITIONAL_STATES_NOTE' => '(вы можете использовать конструкцию %object.property% в качестве значений границ)',
    'UNIT' => 'Единица измерения',

    'COUNTER' => 'Счётчик',
    'USE_CLASS_SETTINGS' => 'использовать настройки свойств класса',
    'VERSION_TOO_OLD' => 'Вы используете устаревшую версию системы',
    'USING_LATEST_VERSION' => 'Вы используете последнюю версию!',
    'LATEST_UPDATES' => 'Последние обновления',
    'UPDATE_TO_THE_LATEST' => 'Обновить систему',
    'SAVE_BACKUP' => 'Резервная копия',
    'CREATE_BACKUP' => 'Создать резервную копию',
    'UPLOAD_BACKUP' => 'Восстановить резервную копию',
    'CONTINUE' => 'Продолжить',
    'RESTORE' => 'Восстановить',

    'SHOW' => 'Показать',
    'HIDE' => 'Скрыть',

    'UPDATING' => 'Вкл. в обновление',
    'NOT_UPDATING' => 'Не обновляется',

    'SCRIPTS' => 'Сценарии',
    'CLASSES' => 'Классы/объекты',
    'CLASS_PROPERTIES' => 'Свойства класса',
    'CLASS_METHODS' => 'Методы класса',
    'CLASS_OBJECTS' => 'Объекты класса',
    'OBJECT_PROPERTIES' => 'Свойства объекта',
    'OBJECT_METHODS' => 'Методы объекта',
    'PORT' => 'Порт',
    'USE_DEFAULT' => 'использовать по-умолчанию',

    'FAVORITES' => 'Избранное',
    'RECENTLY_PLAYED' => 'Недавно проиграно',
    'CLEAR_FAVORITES' => 'Очистить Избранное',
    'CLEAR_HISTORY' => 'Очистить Недавно проигранное',

    'SKIP_SYSTEM' => 'Не реагировать на системные сообщения',
    'ONETIME_PATTERN' => 'Разовый шаблон (будет удален)',

    'PATTERN_ENTER' => 'вход',
    'PATTERN_EXIT' => 'выход',
    'PATTERN_TYPE' => 'Тип шаблона',
    'PATTERN_MESSAGE' => 'На основе сообщений',
    'PATTERN_CONDITIONAL' => 'На основе значений свойств',
    'CONDITION' => 'Условие',
    'ADD_EXIT_CODE' => 'Добавить код "выхода"',
    'SMART_REPEAT'=>'Авто-повтор',
    'READ_ONLY'=>'Только чтение',
    'ADVANCED_CONFIG' => 'Расширенная настройка',
    'UPDATE_ALL_EXTENSIONS' => 'Обновить все установленные дополнения',
    'UPDATE_NEW_EXTENSIONS' => 'Установить обновления',
    'MARKET_CATEGORY_INSTALLED' => 'Установлено',
    'MARKET_CATEGORY_OWNED' => 'Приобретено',
    'MARKET_CATEGORY_HAVE_UPDATES' => 'Обновления',
    'MARKET_CATEGORY_HARDWARE' => 'Оборудование',
    'MARKET_CATEGORY_MULTIMEDIA' => 'Мультимедиа',
    'MARKET_CATEGORY_INFORMATION' => 'Информация',
    'MARKET_CATEGORY_INTERACTION' => 'Взаимодействие',
    'MARKET_CATEGORY_SYSTEM' => 'Система',
    'MARKET_CATEGORY_CUSTOMIZING' => 'Модификации',
    'MARKET_CONNECT_NOTE' => 'Доступ к приобретённым дополнениям открывается только при корректных настройках имени пользователя и пароля для сервиса <a class="alert-link" href="/panel/connect.html">CONNECT</a>',

    'SAVE_CHANGES' => 'Сохранить изменения',
    'ADD_PANE' => 'Добавить панель',

    'DATA_KEY' => 'Ключевые данные',
    'DATA_TYPE' => 'Тип данных',
    'DATA_TYPE_GENERAL' => 'Общий формат',
    'DATA_TYPE_IMAGE' => 'Изображение',
    'CLASS_TEMPLATE' => 'Шаблон отображения',

    'TEST' => 'test',

    'MODULES_UPDATES_AVAILABLE'=>'Доступны обновления модулей',
    'SYSTEM_UPDATES_AVAILABLE'=>'Доступны обновления системы',
    'ERRORS_SAVED'=>'Сохранены ошибки',
    'RUNNING_WITH_ERRORS' => 'Внимание! Система работает с ошибками.',

// DEVICES
    'DEVICES_MODULE_TITLE' => 'Простые устройства',
    'DEVICES_COPY_SETTINGS' => 'Копировать настройки',
    'DEVICES_LINKED_WARNING' => 'Внимание: выбор существующего объекта приведёт к привязке его к новому классу.',
    'DEVICES_SUB_DEVICES' => 'Дочерние устройства',
    'DEVICES_PARENT_DEVICE' => 'Родительское устройство',

    'DEVICES_RELAY' => 'Реле/Управляемый выключатель',
    'DEVICES_DIMMER' => 'Освещение (Диммер)',
    'DEVICES_RGB' => 'Освещение (RGB)',
    'DEVICES_MOTION' => 'Датчик движения',
    'DEVICES_BUTTON' => 'Клавиша (запуск действий)',
    'DEVICES_SWITCH' => 'Выключатель',
    'DEVICES_OPENCLOSE' => 'Датчик открытия/закрытия',
    'DEVICES_GENERAL_SENSOR' => 'Датчик (общий)',
    'DEVICES_TEMP_SENSOR' => 'Датчик температуры',
    'DEVICES_HUM_SENSOR' => 'Датчик влажности воздуха',
    'DEVICES_MOISTURE_SENSOR' => 'Датчик влажности почвы',
    'DEVICES_CO2_SENSOR' => 'Датчик CO2',
    'DEVICES_RADIATION_SENSOR' => 'Датчик радиоактивного излучения',
    'DEVICES_STATE_SENSOR' => 'Датчик состояния',
    'DEVICES_PERCENTAGE_SENSOR' => 'Датчик процентное значение',
    'DEVICES_PRESSURE_SENSOR' => 'Датчик атмосферного давления',
    'DEVICES_POWER_SENSOR' => 'Датчик мощности',
    'DEVICES_VOLTAGE_SENSOR' => 'Датчик напряжения',
    'DEVICES_CURRENT_SENSOR' => 'Датчик тока',
    'DEVICES_LIGHT_SENSOR' => 'Датчик освещённости',
    'DEVICES_LEAK_SENSOR' => 'Датчик протечки',
    'DEVICES_SMOKE_SENSOR' => 'Датчик дыма',
    'DEVICES_COUNTER' => 'Счётчик',
    'DEVICES_UNIT' => 'Единица измерения',
    'DEVICES_BATTERY_LOW' => 'Низкий уровень заряда батареи',
    'DEVICES_UNKNOWN_COMMAND'=>'Неизвестная команда...',
    'DEVICES_MSG_OPENING'=>'Сообщение при открытии',
    'DEVICES_MSG_CLOSING'=>'Сообщение при закрытии',
    'DEVICES_MSG_REMINDER'=>'Сообщение при напоминании',
    'DEVICES_CONFIRMATION_REQUIRED'=>'Требуется подтверждение доставки команд',

    'DEVICES_OPENABLE' => 'Открываемое (Ворота/Двери/Шторы/и т.п.)',
    'DEVICES_OPENABLE_SUPPORT_LEVEL' => 'Поддержка уровня открытия',

    'DEVICES_VACUUM' =>'Пылесос',
    'DEVICES_MEDIA' =>'Медиа-проигрыватель',
    'DEVICES_TV' =>'Телевизор',

// Measure
    'M_VOLTAGE' => 'В',
    'M_CURRENT' => 'А',
    'M_PRESSURE' => 'мм рт.ст.',
    'M_WATT' => 'Вт',

//----
    'DEVICES_LINKS' => 'Связанные устройства',

    'DEVICES_STATUS' => 'Статус',

    'DEVICES_LOGIC_ACTION' => 'Действия',
    'DEVICES_SCHEDULE' => 'Расписание',
    'DEVICES_IS_ADDED' => 'Добавлено новое устройство',

    'DEVICES_CURRENT_VALUE' => 'Текущее значение',
    'DEVICES_CURRENT_HUMIDITY' => 'Влажность',
    'DEVICES_CURRENT_TEMPERATURE' => 'Температура',

    'DEVICES_MIN_VALUE' => 'Нижний порог',
    'DEVICES_MAX_VALUE' => 'Верхний порог',
    'DEVICES_NOTIFY' => 'Уведомлять при выходе за порог',
    'DEVICES_NORMAL_VALUE' => 'Значение в нормальных пределах',
    'DEVICES_DIRECTION_TIMEOUT' => 'Интервал времени расчета направления изменений (сек)',
    'DEVICES_NOTIFY_STATUS' => 'Уведомлять при смене статуса',
    'DEVICES_NOTIFY_ELIMINATED' => 'Уведомлять каждую минуту до восстановления статуса',
    'DEVICES_SENSOR_ALERT' => 'Внимание! Сигнал тревоги от датчика',
    'DEVICES_NOTIFY_OUTOFRANGE' => 'Значение датчика вышло за порог',
    'DEVICES_NOTIFY_BACKTONORMAL' => 'Значение датчика вернулось к норме',
    'DEVICES_NOTIFY_NOT_CLOSED' => 'Напоминать об открытом состоянии',
    'DEVICES_MOTION_IGNORE' => 'Игнорировать события от устройства, когда никого нет дома',
    'DEVICES_MOTION_RESET' => 'Сброс статуса "никого нет дома" без таймера установки',
    'DEVICES_MOTION_PRESENCE' => 'Это датчик присутствия',
    'DEVICES_MOTION_TIMEOUT' => 'Время активности (секунд)',
    'DEVICES_TURNOFF_LIGHTS_ON_IDLE' => 'Выключать освещение в комнате по истечение периода активности',
    'DEVICES_ALIVE_TIMEOUT' => 'Допустимое время отсутствия данных (часов)',
    'DEVICES_MAIN_SENSOR' => 'Основной сенсор помещения',
    'DEVICES_NOT_UPDATING' => 'не обновляется',
    'DEVICES_BATTERY_OPERATED' => 'Устройство работает от батареи',
    'DEVICES_BATTERY_LEVEL' => 'Уровень заряда батареи',
    'DEVICES_BATTERY_WARNING' => 'Предупреждение о низком заряде батареи',
    'DEVICES_LOW_BATTERY' => 'низкий уровень заряда',
    'DEVICES_GROUP_STATE' => 'Состояние группы',
    'DEVICES_GROUP_STATE_SAVE' => 'Сохранить',
    'DEVICES_GROUP_STATE_RESTORE' => 'Восстановить',
    'DEVICES_GROUP_OPERATION_DELAY' => 'Задержка исполнения команд (сек)',

    'DEVICES_IS_ON' => 'Включено',
    'DEVICES_IS_CLOSED' => 'Закрыто',

    'DEVICES_MOTION_DETECTED' => 'Обнаружено',

    'DEVICES_PRESS' => 'Нажать',
    'DEVICES_TURN_ON' => 'Включить',
    'DEVICES_TURN_OFF' => 'Выключить',
    'DEVICES_SET_COLOR' => 'Установить цвет',

    'DEVICES_GROUP_ECO' => 'Выключать в режиме экономии',
    'DEVICES_GROUP_ECO_ON' => 'Включать при выходе из режима экономии',
    'DEVICES_GROUP_SUNRISE' => 'Выключать с рассветом',
    'DEVICES_GROUP_SUNSET' => 'Включать с закатом',
    'DEVICES_GROUP_NIGHT' => 'Выключать при входе в ночной режим',
    'DEVICES_IS_ACTIVITY' => 'Изменение означает активность в помещении',
    'DEVICES_NCNO' => 'Тип устройства/сенсора',
    'DEVICES_LOADTYPE' => 'Тип устройства',
    'DEVICES_LOADTYPE_VENT' => 'Вентиляция',
    'DEVICES_LOADTYPE_HEATING' => 'Обогрев',
    'DEVICES_LOADTYPE_AC' => 'Кондиционер',
    'DEVICES_LOADTYPE_CURTAINS' => 'Шторы',
    'DEVICES_LOADTYPE_GATES' => 'Ворота',
    'DEVICES_LOADTYPE_LIGHT' => 'Освещение',
    'DEVICES_LOADTYPE_LIGHT_ALT' => 'Свет',
    'DEVICES_LOADTYPE_POWER' => 'Разное',

    'DEVICES_OPENTYPE' => 'Тип устройства',
    'DEVICES_OPENTYPE_CURTAINS' => 'Шторы',
    'DEVICES_OPENTYPE_SHUTTERS' => 'Ставни',
    'DEVICES_OPENTYPE_GATES' => 'Ворота',
    'DEVICES_OPENTYPE_WINDOW' => 'Окно',
    'DEVICES_OPENTYPE_DOOR' => 'Дверь',
    'DEVICES_OPENTYPE_VALVE' => 'Кран',

    'DEVICES_ADD_MENU' => 'Добавить устройство в Меню',
    'DEVICES_ADD_SCENE' => 'Добавить устройство на Сцену',

    'DEVICES_LINKS_NOT_ADDED' => 'Нет связанных устройств',
    'DEVICES_LINKS_AVAILABLE' => 'Доступные типы связей',
    'DEVICES_LINKS_COMMENT' => 'Комментарий (не обязательно)',
    'DEVICES_LINKS_LINKED_DEVICE' => 'Связанное устройство',
    'DEVICES_LINKS_ADDED' => 'Связанные устройства',

    'DEVICES_LINK_ACTION_TYPE' => 'Действие',
    'DEVICES_LINK_TYPE_TURN_ON' => 'Включить',
    'DEVICES_LINK_TYPE_TURN_OFF' => 'Выключить',
    'DEVICES_LINK_TYPE_SYNC' => 'Синхронизировать включение/выключение по статусу',
    'DEVICES_LINK_TYPE_SYNC_INVERTED' => 'Синхронизировать включение/выключение по статусу (инверсно)',
    'DEVICES_LINK_TYPE_OPEN' => 'Открыть',
    'DEVICES_LINK_TYPE_CLOSE' => 'Закрыть',
    'DEVICES_LINK_TYPE_SWITCH' => 'Переключить',

    'DEVICES_LINK_SWITCH_IT' => 'Включить/Выключить',
    'DEVICES_LINK_SWITCH_IT_DESCRIPTION' => 'Управление другим устройством по событию',
    'DEVICES_LINK_SWITCH_IT_PARAM_ACTION_DELAY' => 'Задержка выполнения (секунд)',

    'DEVICES_LINK_SWITCH_TIMER' => 'Включить на время',
    'DEVICES_LINK_SWITCH_TIMER_DESCRIPTION' => 'Включить другое устройство на некоторое время по событию',
    'DEVICES_LINK_SWITCH_TIMER_PARAM_ACTION_DELAY' => 'Включить на какое время (секунд)',
    'DEVICES_LINK_SWITCH_TIMER_PARAM_DARKTIME' => 'Только в тёмное время',

    'DEVICES_LINK_SET_COLOR' => 'Установить цвет',
    'DEVICES_LINK_SET_COLOR_DESCRIPTION' => 'Установить цвет по событию',
    'DEVICES_LINK_SET_COLOR_PARAM_ACTION_COLOR' => 'Цвет',

    'DEVICES_LINK_SENSOR_VALUE_TYPE' => 'Исходное значение',
    'DEVICES_LINK_SENSOR_VALUE_TYPE_CURRENT' => 'Текущее значение сенсора',
    'DEVICES_LINK_SENSOR_VALUE_TYPE_MIN' => 'Минимальное значение за период',
    'DEVICES_LINK_SENSOR_VALUE_TYPE_AVG' => 'Среднее значение за период',
    'DEVICES_LINK_SENSOR_VALUE_TYPE_MAX' => 'Максимальное значение за период',
    'DEVICES_LINK_SENSOR_VALUE_FOR_PERIOD' => 'Использовать период',

    'DEVICES_LINK_SENSOR_SWITCH' => 'Условное управление',
    'DEVICES_LINK_SENSOR_SWITCH_DESCRIPTION' => 'Управление другим устройством по показаниям датчика',
    'DEVICES_LINK_SENSOR_SWITCH_PARAM_CONDITION' => 'Тип условия',
    'DEVICES_LINK_SENSOR_SWITCH_PARAM_CONDITION_ABOVE' => 'Выше заданного',
    'DEVICES_LINK_SENSOR_SWITCH_PARAM_CONDITION_BELOW' => 'Ниже заданного',
    'DEVICES_LINK_SENSOR_SWITCH_PARAM_VALUE' => 'Пороговое значение',

    'DEVICES_LINK_SENSOR_PASS' => 'Пересылка данных',
    'DEVICES_LINK_SENSOR_PASS_DESCRIPTION' => 'Пересылка данных от сенсора на другое устройство',

    'DEVICES_LINK_THERMOSTAT_SWITCH' => 'Управление устройством',
    'DEVICES_LINK_THERMOSTAT_SWITCH_DESCRIPTION' => 'Управление другим устройствам в зависимости от статуса термостата',
    'DEVICES_LINK_THERMOSTAT_INVERT' => 'Инвертная установка статуса',


    'DEVICES_UPDATE_CLASSSES' => 'Обновить классы',
    'DEVICES_ADD_OBJECT_AUTOMATICALLY' => 'Создать автоматически',

    'DEVICES_PATTERN_OPEN' => 'открой',
    'DEVICES_PATTERN_CLOSE' => 'закрой',
    'DEVICES_PATTERN_TURNON' => 'включи|зажги',
    'DEVICES_PATTERN_TURNOFF' => 'выключи|потуши|отключи',
    'DEVICES_DEGREES' => 'градусов',
    'DEVICES_STATUS_OPEN' => 'открыт',
    'DEVICES_STATUS_CLOSED' => 'закрыт',
    'DEVICES_STATUS_ALARM' => 'состояние тревоги',
    'DEVICES_COMMAND_CONFIRMATION' => 'Готово|Сделано|Как пожелаете|Хорошо',

    'DEVICES_ROOMS_NOBODYHOME' => 'Никого нет.',
    'DEVICES_ROOMS_SOMEBODYHOME' => 'Кто-то есть',
    'DEVICES_ROOMS_ACTIVITY' => 'Активность',

    'DEVICES_PASSED_NOW' => 'только что',
    'DEVICES_PASSED_INCORRECT_TIME' => 'Неверное время',
    'DEVICES_PASSED_AGO' => 'назад',
    'DEVICES_PASSED_TODAY_IN' => 'Сегодня, в',
    'DEVICES_PASSED_YESTERDAY_IN' => 'Вчера, в',
	'DEVICES_PASSED_NEW_SECONDS_AGO' => 'сек.',
    'DEVICES_PASSED_NEW_MINUTES_AGO' => 'мин.',
    'DEVICES_PASSED_NEW_HOURS_AGO' => 'час.',

    'DEVICES_PASSED_SECONDS_AGO' => 'сек. назад',
    'DEVICES_PASSED_MINUTES_AGO' => 'мин. назад',
    'DEVICES_PASSED_HOURS_AGO' => 'ч. назад',
    'DEVICES_CHOOSE_EXISTING' => '... или выберите уже добавленное устройство',

    'DEVICES_CAMERA' =>'Камера (IP)',
    'DEVICES_CAMERA_STREAM_URL' =>'URL видео-потока',
    'DEVICES_CAMERA_USERNAME' =>'Имя пользователя',
    'DEVICES_CAMERA_PASSWORD' =>'Пароль',
    'DEVICES_CAMERA_SNAPSHOT_URL' =>'URL статического снимка',
    'DEVICES_CAMERA_SNAPSHOT' =>'Снимок',
    'DEVICES_CAMERA_TAKE_SNAPSHOT' =>'Сохранить снимок',
    'DEVICES_CAMERA_SNAPSHOT_HISTORY' =>'История',
    'DEVICES_CAMERA_STREAM_TRANSPORT' =>'Транспорт потока',
    'DEVICES_CAMERA_PREVIEW_TYPE' =>'Предпросмотр',
    'DEVICES_CAMERA_PREVIEW_TYPE_STATIC' =>'Статический снимок',
    'DEVICES_CAMERA_PREVIEW_TYPE_SLIDESHOW' =>'Слайд-шоу',
    'DEVICES_CAMERA_PREVIEW_ONCLICK' =>'Действие по нажатию на изображение',
    'DEVICES_CAMERA_PREVIEW_ONCLICK_ENLARGE' =>'Увеличить изображеие',
    'DEVICES_CAMERA_PREVIEW_ONCLICK_ORIGINAL' =>'Перейти на поток',

    'DEVICES_THERMOSTAT' => 'Термостат',
    'DEVICES_THERMOSTAT_MODE' => 'Режим',
    'DEVICES_THERMOSTAT_MODE_NORMAL' => 'Обычный',
    'DEVICES_THERMOSTAT_MODE_ECO' => 'Эко',
    'DEVICES_THERMOSTAT_MODE_OFF' => 'Выкл',
    'DEVICES_THERMOSTAT_ECO_MODE' => 'ECO режим',
    'DEVICES_THERMOSTAT_NORMAL_TEMP' => 'Обычная целевая температура',
    'DEVICES_THERMOSTAT_ECO_TEMP' => 'ECO целевая температура',
    'DEVICES_THERMOSTAT_CURRENT_TEMP' => 'Текущая температура',
    'DEVICES_THERMOSTAT_CURRENT_TARGET_TEMP' => 'Целевая температура',
    'DEVICES_THERMOSTAT_THRESHOLD' => 'Порог срабатывания термостата (0.25 по-умолчанию)',
    'DEVICES_THERMOSTAT_INCREMENT' => 'Шаг регулирования (0.5 по-умолчанию)',
    'DEVICES_THERMOSTAT_RELAY_STATUS' => 'Статус реле',
    'DEVICES_THERMOSTAT_SET_TARGET_TEMPERATURE' => 'Установить желаемую температуру',
    'DEVICES_THERMOSTAT_OPENABLE' => 'Окна/двери',
    'DEVICES_THERMOSTAT_RELAY_READONLY' => 'Режим "только чтение" для реле нагрева/охлаждения',
    'DEVICES_ALL_BY_TYPE' => 'Все по типам',
    'DEVICES_ALL_BY_ROOM' => 'Все по комнатам',
    'DEVICES_LOAD_TIMEOUT'=>'Таймер изменения статуса нагрузки',
    'GROUPS' => 'Группы',
    'APPLIES_TO' => 'Применительно к',

    'DEVICES_AC'=>'Кондиционер',
    'DEVICES_AC_FAN_SPEED'=>'Обдув',
    'DEVICES_AC_FAN_SPEED_HIGH'=>'Сильный',
    'DEVICES_AC_FAN_SPEED_MEDIUM'=>'Средний',
    'DEVICES_AC_FAN_SPEED_LOW'=>'Малый',
    'DEVICES_AC_FAN_SPEED_AUTO'=>'Авто',
    'DEVICES_AC_THERMOSTAT'=>'Термостат',
    'DEVICES_AC_THERMOSTAT_FAN_ONLY'=>'Только обдув',
    'DEVICES_AC_THERMOSTAT_HEAT'=>'Подогрев',
    'DEVICES_AC_THERMOSTAT_COOL'=>'Охлаждение',
    'DEVICES_AC_THERMOSTAT_DRY'=>'Осушение',
    'DEVICES_AC_THERMOSTAT_AUTO'=>'Авто',
    'DEVICES_AC_TEMP_STEP'=>'Шаг изменения температуры',

    'DEVICES_DIMMER_MIN_WORK' => 'Мин. уровень (рабочий)',
    'DEVICES_DIMMER_MAX_WORK' => 'Макс. уровень (рабочий)',
    'DEVICES_DIMMER_SWITCH_LEVEL' => 'Не изменять уровень при переключении',
    'DEVICES_DIMMER_SET_MAX' => 'Устанавливать максимальную яркость при включении',
    'DEVICES_DIMMER_SET_TARGET_LEVEL' => 'Установить желаемый уровень, %',

    'DEVICES_COLLECTION_IS_ON' => 'Сейчас включено',
    'DEVICES_COLLECTION_IS_OPEN' => 'Сейчас открыто',
    'DEVICES_COLLECTION_IS_HEATING' => 'Сейчас греет',

    'WIDGET' => 'Виджет',
    'WIDGETS' => 'Виджеты',
    'ADD_WIDGET' => 'Добавить виджет',

    'WIDGET_TEXT_BLOCK' => 'Текстовый блок',
    'WIDGET_TEXT_BLOCK_DESCRIPTION' => 'Виджет позволяет добавить блок текста',
    'WIDGET_TEXT_BLOCK_VALUE' => 'Текст',
    'WIDGET_TEXT_BLOCK_DEFAULT_VALUE' => 'Привет, мир!',
    'WIDGET_TEXT_BLOCK_SIZE' => 'Размер текста (pt)',
    'WIDGET_TEXT_ALIGNMENT' => 'Выравнивание текста',
    'WIDGET_TEXT_ALIGNMENT_LEFT' => 'По левому краю',
    'WIDGET_TEXT_ALIGNMENT_CENTER' => 'По центру',
    'WIDGET_TEXT_ALIGNMENT_RIGHT' => 'По правому краю',
    'WIDGET_TEXT_BLOCK_COLOR' => 'Цвет текста',
    'WIDGET_TEXT_BLOCK_BACKGROUND_COLOR' => 'Цвет фона',
    'WIDGET_TEXT_BLOCK_BACKGROUND_OPACITY' => 'Степень прозрачности фона, %',

    'WIDGET_IMAGE_BLOCK' => 'Изображение',
    'WIDGET_IMAGE_BLOCK_DESCRIPTION' => 'Виджет позволяет добавить изображение',
    'WIDGET_IMAGE_URL' => 'Ссылка на изображение (URL)',
    'WIDGET_IMAGE_REFRESH_INTERVAL' => 'Период обновления, секунд',

    'WIDGET_SLIDESHOW' => 'Слайдшоу',
    'WIDGET_SLIDESHOW_DESCRIPTION' => 'Показывает изображения из выбранной папки',
    'WIDGET_SLIDESHOW_FOLDER' => 'Папка изображений (относительно корня сайта)',
    'WIDGET_SLIDESHOW_INTERVAL' => 'Интервал смены слайда, секунд',
    'WIDGET_SLIDESHOW_FIT' => 'Масштабирование изображения',
    'WIDGET_SLIDESHOW_FIT_COVER' => 'Заполнить',
    'WIDGET_SLIDESHOW_FIT_CONTAIN' => 'Вписать',
    'WIDGET_PROGRESS' => 'Индикатор выполнения',
    'WIDGET_PROGRESS_DESCRIPTION' => 'Показывает значение свойства в процентах',
    'WIDGET_PROGRESS_OBJECT' => 'Объект',
    'WIDGET_PROGRESS_PROPERTY' => 'Свойство',
    'WIDGET_PROGRESS_MAX_OBJECT' => 'Объект максимума (необязательно)',
    'WIDGET_PROGRESS_MAX_PROPERTY' => 'Свойство максимума (необязательно)',
    'WIDGET_PROGRESS_MAX_CONSTANT' => 'Константа максимума',
    'WIDGET_PROGRESS_COLOR' => 'Цвет шкалы',
    'WIDGET_PROGRESS_SHOW_LABEL' => 'Показывать значение',
    'WIDGET_PROGRESS_LABEL' => 'Подпись',

    'AUTO_LINK' => 'Автоматический запуск сценария',
    'FAVORITE_DEVICE' => 'В списке быстрого доступа',
    'SYSTEM_DEVICE' => 'Системное устройство',
	'ARCHIVED_DEVICE' => 'Архивное утройство',
    'INACTIVE_DEVICE' => 'Неактивное устройство',

    'ROOMS' => 'Комнаты',
    'APPEARANCE' => 'Внешний вид',
    'MAINTENANCE' => 'Обслуживание',
    'LIST' => 'Список',
    'DATA_OPTIMIZING' => 'Оптимизация данных',
    'DID_YOU_KNOW' => 'А знаете ли вы что...',
    'NEWS' => 'Новости MajorDoMo',
    'KNOWLEDGE_BASE' => 'База знаний',
    'MODULE_SUPPORT' => 'Сайт модуля',
    'ACTIVITIES' => 'Поведение',
    'COMMANDS' => 'Команды',
    'ADDON_FILE' => 'Файл дополнения',
    'UPLOAD_AND_INSTALL' => 'Загрузить и установить',
    'ADD_UPDATE_MANUALLY' =>'Добавить/обновить вручную',
    'TURNING_ON' =>'Включаю',
    'TURNING_OFF' =>'Выключаю',
    'TURNING_OPEN' =>'Открываю',
    'TURNING_CLOSE' =>'Закрываю',
    'PATTERN_TIMER' => 'таймер',
    'PATTERN_DO_AFTER' => 'через',
    'PATTERN_DO_FOR' => 'на',
    'PATTERN_SECOND' => 'секунд',
    'PATTERN_MINUTE' => 'минут',
    'PATTERN_HOUR' => 'час',

    'THEME' => 'Тема',
    'THEME_AUTO' => 'Авто (по времени суток)',
    'THEME_AUTO_SHORT' => 'Авто',
    'THEME_DARK' => 'Тёмная',
    'THEME_LIGHT' => 'Светлая',

    'DATA_SOURCE' => 'Источник данных',

    'PANE' => 'Панель',
    'COLUMNS' => 'Колонки',
    'SIZE' => 'Размер',
    'CLOCK' => 'Часы',

    'UPDATES_SOURCE' => 'Источник обновлений ядра',
    'UPDATES_SOURCE_MASTER' => 'Стабильная версия',
    'UPDATES_SOURCE_ALPHA' => 'Альфа - версия',

    'MAINCYCLEDOWN' => 'Остановлен главный цикл системы', //
    'MAINCYCLEDOWN_DETAILS' => '<b>Без паники! :)</b><br/>Остановлен главный процесс системы MajorDoMo.<Br/>Возможно, будет достаточно подождать несколько секунд и работа восстановится, но если ошибка остаётся, то воспользуйтесь пожалуйста одной из опций представленных ниже.',
    'CYCLE_STOP_REASON_RESTART_COMMAND' => 'остановлен по команде перезапуска',
    'CYCLE_STOP_REASON_STOP_COMMAND' => 'остановлен по команде stop',
    'CYCLE_STOP_REASON_PRE_RESTART' => 'остановлен перед запланированным перезапуском',
    'CYCLE_STOP_REASON_CRASH_ERROR' => 'аварийное завершение (%s)',
    'CYCLE_STOP_REASON_SIGNAL' => 'завершен системным сигналом #%d',
    'CYCLE_STOP_REASON_CRASH_EXIT_CODE' => 'аварийное завершение (exit code %d)',
    'CYCLE_STOP_REASON_UNEXPECTED_EXIT_ZERO' => 'неожиданное завершение (exit code 0, вероятна внутренняя ошибка в цикле)',
    'CYCLE_STOP_REASON_UNEXPECTED_UNKNOWN' => 'неожиданное завершение (причина неизвестна)',
    'CYCLE_STOP_DETAILS_HEADER' => 'Цикл %s остановлен: %s.',
    'CYCLE_STOP_DETAILS_LAST_ERROR' => 'Последняя ошибка цикла: %s',
    'CYCLE_STOP_DETAILS_COMMAND' => 'Команда запуска: %s',

    'RECENTLY_USED' => 'Недавнее',

    'PLAN_ZOOM_CONTROL' => 'Управление масштабом',
    'PLAN_AUTO_ZOOM' => 'Авто-масштабирование',
    'CSS_CLASS' => 'Класс стиля',
    'IMAGE_ITEM' => 'Элемент изображения',
    'STYLE_TO_APPLY' => 'Применить стиль',
    'STYLE_TO_APPLY_INVERSE' => 'Применить стиль ("иначе")',
    'EMBED_CODE' => 'Код встраивания',

    'STYLE_SHOW_IT' => 'Показать',
    'STYLE_HIDE_IT' => 'Спрятать',
    'STYLE_BLINK_IT' => 'Моргание',
    'STYLE_SPIN_IT' => 'Вращение',
    'STYLE_FADEOUT50' => 'Прозрачность 50%',
    'STYLE_FADEOUT30' => 'Прозрачность 30%',
    'STYLE_FADEOUT10' => 'Прозрачность 10%',
    'STYLE_FADEOUT0' => 'Прозрачность 0%',
    'SEE_ALSO' => 'Смотрите также',
    'PLAN_COMPONENTS' => 'Компоненты',
    
    'CONNECT_LOGIN_FAILED' => 'Не удалось подключиться к сервису CONNECT. Пожалуйста, проверьте указанные имя пользователя и пароль',
    'CONNECT_ABOUT' => 'Cервис CONNECT позволяет Вам с помощью Облачной Синхронизации организовать простой доступ к домашней системе через сеть Интернет, а так же обеспечить работу других облачных сервисов (резервная копия, работа голосовых помощников и т.п.). Подробная информация о сервисе доступна <a href="https://connect.majordomohome.com/services/s2.html">по ссылке</a>',
'CONNECT_DIAGNOSE' => 'Проверить соединение',
    'CONNECT_REGISTER' => 'Регистрация на сервисе CONNECT',
    'CONNECT_PUBLISH_DATA' => 'Опубликовать данные',
    'CONNECT_CLOUD_BACKUP' => 'Облачная резервная копия',
    'CONNECT_MANAGE_BACKUPS' => 'Управление копиями',
    'CONNECT_BACKUP_NOW' => 'Сохранить копию',
    'CONNECT_ENABLE_CLOUDSYNC' => 'Включить облачную синхронизацию',
    'CONNECT_ENABLE_CLOUDBACKUP' => 'Включить облачную резервную копию',
    'CONNECT_DISABLE_SECURE_CONNECTION' => 'Разрешить подключение без шифрования',
    'HOURS_ARRAY'=>'час,часа,часов',
    'MINUTE_ARRAY'=>'минута,минуты,минут',

    'FEATURES_SUPPORTED' => 'Поддерживаемые возможности',
    'NO_FEATURES_WARNING' => 'Извините, поддерживаемые возможности не найдены',
    'TTS_TYPE' => 'Тип TTS',
    'NONE' => 'Нет',

    'PREVIOUS' => 'Пред.',
    'NEXT' => 'След.',

    'LOCATED_IN_ROOM' => 'расположеный в комнате',

    'BLOCK_SENSOR' => 'Блокировать датчик',
    'UNBLOCK_SENSOR' => 'Разблокировать датчик',

    'VALIDATION_TYPE' => 'Проверка значений',
    'VALIDATION_TYPE_NUMBER' => 'Число в диапазоне',
    'VALIDATION_TYPE_BINARY' => 'Бинарное значение (1/0)',
    'VALIDATION_TYPE_DICTIONARY' => 'По словарю',
    'VALIDATION_TYPE_CUSTOM' => 'Расширенный (кодом)',

    'REMINDER_INTRO' => 'Напоминаю, что',

    /* end module names */

    'ENABLE_AUTO_UPDATE' => 'Включить автоматическое обновление',
    'AUTO_UPDATE_DELAY' => 'Задержка автоматического обновлния (дней)',
    'AUTO_UPDATE_TIME' => 'Время проверки и установки обновлений',
    
	'CODEEDITOR_NOTY_TURNOFF' => 'Расширьте возможности редактора кода в настройках системы, <a href="/admin.php?pd=pz_&md=panel&inst=&action=settings&filter_name=codeeditor" target="_blank">перейти в настройки</a>',
	'RUN_SCRIPT_BTN' => 'Выполнить',
	'SCRIPT_HOW_TO_RUN' => 'Как запустить?',
	'SCRIPT_RUN_IN_METHOD' => 'Из метода (PHP)',
	
	'CODEEDITOR_TURNONSETTINGS' => 'Включить эти настройки',
	'CODEEDITOR_SHOWLINE' => 'Показывать строк без скролла',
	'CODEEDITOR_MIXLINE' => 'Минимальное количество строк для отображения',
	'CODEEDITOR_UPTOLINE' => '"Прыгать" к строке с ошибкой',
	'CODEEDITOR_SHOWERROR' => 'Показывать ошибку под строкой',
	'CODEEDITOR_AUTOCLOSEQUOTES' => 'Автозакрытие ()[]""',
	'CODEEDITOR_WRAPLINES' => 'Перенос длинных строк',
	'CODEEDITOR_THEME' => 'Тема для редактора',
	'CODEEDITOR_BYCODEHEIGHT' => 'По высоте кода',
	'CODEEDITOR_AUTOCOMPLETE' => 'Показывать окно автозавершения',
	'CODEEDITOR_AUTOCOMPLETE_TYPE' => 'Тип подсказок автозавершения',
	'CODEEDITOR_AUTOCOMPLETE_TYPE_ONLYPHP' => 'Только PHP',
	'CODEEDITOR_AUTOCOMPLETE_TYPE_PHPMJDM' => 'PHP + MJDM Функции',
	'CODEEDITOR_AUTOCOMPLETE_TYPE_MJDMUSER' => 'MJDM Функции + Пользовательские свойства/методы/скрипты',
	'CODEEDITOR_AUTOCOMPLETE_TYPE_USER' => 'Пользовательские свойства/методы/скрипты',
	'CODEEDITOR_AUTOCOMPLETE_TYPE_PHPMJDMUSER' => 'Всё',
	'CODEEDITOR_AUTOSAVE_CODE' => 'Код сохранен автоматически',
	'CODEEDITOR_AUTOSAVE_CODE_HELP' => 'Нажмите <code>CTRL+R</code> для восстановления!',
	'CODEEDITOR_ERROR_IN_CODE' => 'Ошибка в коде',
	'CODEEDITOR_NO_ERRORS' => 'Ошибок в коде нет!',
	'CODEEDITOR_ERROR_RESTORE_CODE' => 'Вы можете восстановить предыдущий код, <a style="color: #ff574b;font-weight: bold;text-decoration: underline;" href="javascript://" onclick="if(confirm(\'<#LANG_ARE_YOU_SURE#>\')) (editor.setValue($(\'#error_old_code\').text(), $(\'#error_noty\').hide()));">восстановить?</a>',
	'CODEEDITOR_CHECK_ON_ERROR_BTN' => 'Проверить на ошибки',
	'CODEEDITOR_RESTORE' => 'Восстановить',
	'CODEEDITOR_RESTORE_CODE' => 'Восстановить код',
	'CODEEDITOR_REMOVE_ME' => 'Удалить',
	'CODEEDITOR_TIPS' => 'Подсказка: <a href=\'#\' onClick=\'return switchFullscreen();\'>F11</a> — полноэкранный режим; <a href=\'#\' onclick=\'return CtrlSSave();\'>Ctrl+S</a> — сохранить; <a href=\'#\' onclick=\'return runCodeQuick();\'>Ctrl+Enter</a> — выполнить.',
	'CODEEDITOR_CLOSE_BTN' => 'Закрыть',
	'CODEEDITOR_CREATE' => 'Создан',
	'CODEEDITOR_AUTOSAVE' => 'Автосохранение кода',
	'CODEEDITOR_AUTOSAVE_PARAMS_ONLY_HANDS' => 'Только вручную (CTRL+O)',
	'CODEEDITOR_AUTOSAVE_PARAMS_EVERY_5' => 'Через 5 секунд',
	'CODEEDITOR_AUTOSAVE_PARAMS_EVERY_10' => 'Через 10 секунд',
	'CODEEDITOR_AUTOSAVE_PARAMS_EVERY_15' => 'Через 15 секунд',
	'CODEEDITOR_AUTOSAVE_PARAMS_EVERY_30' => 'Через 30 секунд',
	'CODEEDITOR_AUTOSAVE_PARAMS_EVERY_60' => 'Через 1 минуту',
	
	//Новый дашборд!
	'NEWDASH_CONNECTED' => 'Подключено',
	'NEWDASH_DISCONNECTED' => 'Нет подключения',
	'NEWDASH_MJDM_RESOURCE' => 'Ресурсы MJDM',
	'NEWDASH_FORUM' => 'Форум',
    'NEWDASH_FORUM_DISCUSSION' => 'Обсуждение на форуме',
	'NEWDASH_CHAT_TELEGRAM' => 'Чаты Telegram',
	'NEWDASH_CHAT_TELEGRAM_MAIN' => 'Общий чат (RUS)',
	'NEWDASH_CHAT_TELEGRAM_SMOKE' => 'Курилка (RUS)',
	'NEWDASH_CONSOLE_ERROR_EMPTY' => 'Вы пытаетесь отправить пустую команду!',
	'NEWDASH_CONSOLE_ERROR_FAIL' => 'Похоже вы отправляете неверную команду...',
	'NEWDASH_LOADING' => 'Загружаем данные...',
	'NEWDASH_SYSTEM_INFO' => 'Информация о системе',
	'NEWDASH_SYSTEM_INFO_DB_STATUS' => 'Подключение к БД',
	'NEWDASH_SYSTEM_INFO_BRABCH' => 'Текущая ветка',
	'NEWDASH_SYSTEM_INFO_LAST_UPDATE' => 'Последнее обновление',
	'NEWDASH_CYCLE_CONTROL' => 'Контроль циклов',
	'NEWDASH_LAST_SCRIPTS' => 'Последние сценарии',
	'NEWDASH_LAST_SCRIPTS_GO' => 'сценарии',
	'NEWDASH_HELLO_NEW' => 'Привет новый дизайн!',
	'NEWDASH_HELLO_NEW_TEXT' => 'Мы тут затеяли обновление дизайна и нам нужна твоя помощь! Собирай баги, замечания и пожелания и пиши их на форум! Давай вместе сделаем MajorDomo красивым и удобным =)',
	'NEWDASH_HELLO_NEW_BTN' => 'На форум!',
	'NEWDASH_CONNECT_ADS' => 'Подключай Connect!',
	'NEWDASH_CONNECT_ADS_BTN' => 'Что входит и сколько стоит?',
	'NEWDASH_CONNECT_ADS_TEXT' => 'MajorDomo - это OpenSource проект. Он разрабатывается, поддерживается и распростроняется абсолютно бесплатно. Подключая пакет услуг Connect-Pack вы помогаете разработчику, а так же получаете дополнительные функции для работы с MajorDomo. <b>Всем новым пользователям 14 дней бесплатно!</b>',
	'NEWDASH_CONNECT_ADS_DONATE' => 'Помочь разово',
	'NEWDASH_CONNECT_ADS_DONATE_BTN' => 'Хочу помочь разово',
	'NEWDASH_CONNECT_ADS_DONATE_TEXT' => "Классно, что вы хотите помочь MajorDomo! Вы можете сделать разовый перевод разработчику системы. Для этого, перейдите <a href=&quot;https://connect.majordomohome.com/members/finance.html&quot; target=&quot;_blank&quot;><b>по ссылке</b></a> и пополните баланс в системе Connect. Далее просто переведите деньги со своего баланса в <a href=&quot;https://connect.majordomohome.com/tasks/1.html?support=1&quot; target=&quot;_blank&quot;><b>эту задачу</b></a> нажав кнопку &quot;Поддержать разработку&quot;.",
	'NEWDASH_CLASS' => 'Класс',
	'NEWDASH_NEWS' => 'Новости и блоги MajorDomo',
	'NEWDASH_NEWS_MORE' => 'еще записи',
	'NEWDASH_DONTSHOW_THIS_BLOCK' => 'Больше не показывать этот блок',
	'NEWDASH_HIDE_MENU_HINT' => 'Это меню можно переместить наверх, попробуем?<br>Чтобы вернуть обратно нажмите',
	'NEWDASH_PRELOAD_HEADER' => 'Загружаем содержимое...',
	'NEWDASH_PRELOAD_TEXT' => 'Если загрузка слишком долгая, то возможно в коде есть ошибка или скрипт слишком долго выполняет запрошенную операцию.',
	'NEWDASH_PRELOAD_BTN' => 'Остановить операцию',
	'NEWDASH_UPDATE_MODULE_HINT1' => 'Обновления для',
	'NEWDASH_UPDATE_MODULE_HINT2' => 'модулей',
	'NEWDASH_SHOW_LAST_SCRIPTS' => 'Здесь выводятся 6 последних запущенных сценариев',
	'NEWDASH_HINT_BIG_DATA_DB' => '7 самых больших таблиц в вашей базе данных.',
	'NEWDASH_WEB_PAGE' => 'Веб-страницы',
	'NEWDASH_DB_REQ_SEC' => 'Запросов к БД в секунду',
	'NEWDASH_DB_REQ_MIN' => 'Запросов к БД в минуту',
	'NEWDASH_DB_REQ_HOUR' => 'Запросов к БД в час',
    'NEWDASH_DB_CONNECTIONS' => 'Соединений с БД',
	
	'NEWDASH_DMB_TITLE' => 'Добавить свой блок',
	'NEWDASH_DMB_TITLE_MODAL' => 'Добавление своего блока',
	'NEWDASH_DMB_TITLE_MODAL_HINT' => 'Описание функционала и подробное описание доступно на нашем форуме:',
	'NEWDASH_DMB_TITLE_MODAL_HINT_FORUM' => 'перейти на форум',
	'NEWDASH_DMB_TITLE_MODAL_STEP1' => '1. Создайте сценарий с именем:',
	'NEWDASH_DMB_TITLE_MODAL_STEP2' => '2. Сценарий должен отдавать следующий JSON объект:',
	'NEWDASH_DMB_TITLE_MODAL_STEP3' => '3. На этом все. Панель управления сама подхватит скрипт и выведет содержимое на главную страницу.',
	
	'NEWDASH_CONSOLE_CHOOSE_MODULE' => 'Выберите модуль...',
	'NEWDASH_CONSOLE_CONNECT_MODULE' => 'Подключить модуль',
	'NEWDASH_CONSOLE_PLACEHOLDER' => 'Код, метод, выражение...',
	'NEWDASH_CONSOLE_WAIT_COMMAND' => 'Ожидание команды...',
	'NEWDASH_CONSOLE_DEBUG' => 'Отладка',
	'NEWDASH_CONSOLE_MESSAGES_ERROR' => 'Ошибка обработки сообщений от модулей.',
	'NEWDASH_CONSOLE_SIZE_HINT' => 'Размер консоли можно изменить',
	'NEWDASH_SEARCH_HINT' => 'Глобальный поиск по всей системе. Начните вводить...',
	'NEWDASH_CONNECT_CONNECT_ERROR_1' => 'Ваша копия MajorDoMo не может связаться с сервером Connect. Ввиду этого, маркет и некоторые другие функции могут быть недоступны.',
	'NEWDASH_CONNECT_CONNECT_ERROR_2' => 'Обычно, ситуация налаживается спустя несколько минут.',
	
	'NEWDASH_RESULT' => 'Результат',
	'NEWDASH_MJDM_VERSION' => 'Текущая версия MJDM',
	
	'NEWDASH_OBJ_ADD_NEW_PROP_NAME' => 'Имя для нового свойства',
	'NEWDASH_OBJ_ADD_NEW_PROP_VALUE' => 'Значение свойства',
    'NEWDASH_RESET_VISIBILITY' => 'Сбросить настройки видимости блоков',
	
	'NEWSAVERESTORE_NONE_UPDATE_HEADER' => 'Все хорошо!',
	'NEWSAVERESTORE_NONE_UPDATE_TEXT' => 'Классно, что вы вовремя обновляетесь. Сейчас у вас последняя доступная версия системы. Но в случае необходимости, вы можете перекачать файлы из репозитория GitHub.',
	'NEWSAVERESTORE_NONE_UPDATE_BTN' => 'Все равно обновить',
	'NEWSAVERESTORE_UPDATE_HEADER' => 'Пора обновиться!',
	'NEWSAVERESTORE_UPDATE_TEXT' => 'Старайтесь регулярно обновлять систему, чтобы избежать ошибок и проблем с безопасностью. Каждый день разработчики вносят изменения, чтобы вы могли получить максимальное удовольствие при работе с MajorDoMo.',
	'NEWSAVERESTORE_UPDATE_BTN' => 'Обновить систему',
	'NEWSAVERESTORE_DOWNLOAD_GIT_ARHIVE' => 'Скачать архив',
	'NEWSAVERESTORE_CONSOLE' => 'Консоль MajorDoMo',
	'CLOSE' => 'Закрыть',
	'NEWSAVERESTORE_RESTORE_ARHIVE' => 'Резервные копии',
	'NEWSAVERESTORE_RESTORE_DOWNANDRESTORE' => 'Загрузить и восстановить',
	'NEWSAVERESTORE_RESTORE_RESTOREINARHIVE' => 'Восстановить из архива системы',
	'NEWSAVERESTORE_RESTORE_CREATE_RESTORE' => 'Создать резервную копию',
	'NEWSAVERESTORE_BACKUP_HINT' => 'Выберите разделы системы для создания резервной копии.',
	'NEWSAVERESTORE_CHOUSE_FILE' => 'Выберите файл',
	'NEWSAVERESTORE_CHOUSES_FILES' => 'Выбрано файлов:',
	
	'UPDATEBACKUP_DONE' => 'Готово!',
	'UPDATEBACKUP_BACKUP_DONE' => 'Резервная копия готова!',
	'UPDATEBACKUP_DELETE_TEMP_FILES' => 'Удаляем временные файлы...',
	'UPDATEBACKUP_CLOSE_CONSOLE_AUTO' => 'Консоль будет закрыта автоматически...',
	'UPDATEBACKUP_GET_REDIRECT' => 'Запрос редиректа...',
	'UPDATEBACKUP_GET_REDIRECT_TO_MERKET' => 'Запрос редиректа в маркет дополнений...',
	'UPDATEBACKUP_UPDATE_GET_DONE' => 'Обновления установлены!',
	'UPDATEBACKUP_REQUEST_REBOOT' => 'Запрос перезагрузки MajorDoMo',
	'UPDATEBACKUP_REBOOT_WELL_DONE' => 'Система перезагружена!',
	'UPDATEBACKUP_ERROR_DOWNLOAD' => 'Невозможно скачать архив! Операция будет остановлена!',
	'UPDATEBACKUP_APPLY_UPDATE' => 'Применяем обновление...',
	'UPDATEBACKUP_RESTORE_DB_FOR' => 'Восстанавливаем базу данных из',
	'UPDATEBACKUP_RESTORE_DB' => 'Восстанавливаем базу данных',
	'UPDATEBACKUP_RESTORE_DB_DONE' => 'База данных восстановлена!',
	'UPDATEBACKUP_UNPACKEGE_FROM_TO' => 'Распаковка файлов из',
	'UPDATEBACKUP_UNPACKEGE' => 'Распаковка',
	'UPDATEBACKUP_DISABLED' => 'Отключаем',
	'UPDATEBACKUP_PATCHING' => 'Патчим',
	'UPDATEBACKUP_CHECK_MODULE_UPDATE' => 'Проверяем обновление модулей...',
	'UPDATEBACKUP_APPLY_CHANGES' => 'Применяем изменения',
	'UPDATEBACKUP_REQUEST_BACKUP_CREATE' => 'Запрос создания резервной копии',
	'UPDATEBACKUP_SAVE_DESIGN' => 'Сохраняем дизайн...',
	'UPDATEBACKUP_SAVE_CODE' => 'Сохраняем код...',
	'UPDATEBACKUP_SAVE_DATA' => 'Сохраняем данные...',
	'UPDATEBACKUP_SAVE_FILES' => 'Сохраняем файлы...',
	'UPDATEBACKUP_BACKUP_PACKEGE_TO' => 'Резервная копия пакуется в архив:',
	'UPDATEBACKUP_COPY_TO' => 'Копируем в',
	
	'XRAY_WORKING' => 'Работает',
	'XRAY_DO_WORKING' => 'Не работает',
	'XRAY_WORKING_CYCLE' => 'циклов',
	'XRAY_CHOUSE_LOG_FILE' => 'Выберите файл лога...',
	'XRAY_TIMERS' => 'Таймеры',
	'XRAY_DB' => 'База данных',
	'XRAY_PERFORMANCE' => 'Производительность',
	'XRAY_NOT_ALIVE' => 'Нет ответа',
	'XRAY_STRUCTURE' => 'Структура',
	'XRAY_SHOW_LINE_FILTER' => 'Показывать строк...',
	'XRAY_LINE_FILTER' => 'Фильтр строк',
	'XRAY_PAUSE' => 'Пауза',
	'XRAY_CONTINUE' => 'Возобновить',
	'XRAY_SOURCE' => 'Источник',
	'XRAY_PARAMS' => 'Параметры',
	'XRAY_LOG_FILES' => 'Файлы логов',
	'XRAY_FILE' => 'Файл',
	'XRAY_MODIFIED' => 'Изменён',
	'XRAY_DOWNLOAD' => 'Скачать',
	'XRAY_NO_RESPONSE_SINCE' => 'Не отвечает с',
	'XRAY_RESTART' => 'Перезапустить',
	'XRAY_STOP' => 'Остановить',
	'XRAY_STOPPED' => 'Остановлен',
	'XRAY_START' => 'Запуск',
	'XRAY_OPERATION' => 'Операция',
	'XRAY_AV_TIME' => 'Ср. время',
	'XRAY_ENGINE' => 'Движок',
	'XRAY_ROWS' => 'Строк',
	'XRAY_ANALYZE' => 'Анализировать',
	'XRAY_OPTIMIZE' => 'Оптимизировать',
	'XRAY_REPAIR' => 'Исправить',
	'XRAY_CONSOLE_EMPTY' => 'Консоль пуста... Ожидание новых данных...',
	'XRAY_RELATED' => 'Связанные',
	'XRAY_SERVICE' => 'Сервис',
	
	'NEWSYSTEM_ERROR_FIND_ERROR' => 'Что-то пошло не так...',
	'NEWSYSTEM_ERROR_FIND_ERROR_TEXT' => 'MajorDoMo работает нестабильно. Система обнаружила несколько ошибок в работе модулей. Возможно, он не критичные, однако рекомендуем обратить на них внимание.',
	'NEWSYSTEM_ERROR_CHECK_ALL_READ' => 'Отметить все как просмотренные',
	'NEWSYSTEM_ERROR_NOT_ERROR' => 'Ошибок нет!',
	'NEWSYSTEM_ERROR_NOT_ERROR_TEXT' => 'Ваша версия MajorDoMo работает стабильно. На данный момент мы не нашли новых ошибок, которые влияют на работу.',
	'NEWSYSTEM_ERROR_FULL_DESC' => 'Данный модуль позволяет "отлавливать" ошибки во всей системе. В каждом модуле системы есть множество условий, при срабатывании которых, в этом модуле и на главной странице вы увидите ошибку. Вы можете собирать статистику ошибок в своих скриптах/методах в одном месте - в этом модуле и просматривать ее.',
	'NEWSYSTEM_ERROR_GET_ERROR' => 'Имитировать ошибку',
	'NEWSYSTEM_ERROR_VIEW_ERROR' => 'Просмотр ошибки',
	'NEWSYSTEM_ERROR_READ_BTN' => 'Просмотрено',
	'NEWSYSTEM_ERROR_ERROR_HINT' => 'Ловите ошибки в своих скриптах/методах используя функцию:',
	'NEWSYSTEM_ERROR_NAME' => 'название_ошибки',
	'NEWSYSTEM_ERROR_DESC' => 'описание',
	'NEWSYSTEM_ERROR_SEE_BTN' => 'Посмотреть',
	'NEWSYSTEM_ERROR_NOT_FOUND' => 'В базе данных не найдено информации об ошибках системы или модулей.',
	
	'NEWMARKET_BANNER' => 'Это маркет!',
	'NEWMARKET_BANNER_TEXT' => 'В маркете дополнений MajorDoMo собраны разнообразные модули дополнений позволяющие расширить функционал системы. Вовремя обновляйте дополнения — это позволит избежать ошибок в работе. Если вы не нашли нужного вам модуля - попробуйте обратиться на форум или написать модуль самостоятельно.',
	'NEWMARKET_BANNER_BTN' => 'Для разработчиков',
	'NEWMARKET_SERACH_BLOCK' => 'Поиск и опции',
	'NEWMARKET_CLOSE_SEACRH' => 'Закрыть поиск',
	'NEWMARKET_SEARCH' => 'Поиск',
	'NEWMARKET_SEARCH_INPUT_PLACEHOLDER' => 'Начните вводить ключевые слова...',
	'NEWMARKET_UPDATE_ALAIL' => 'Доступно обновление',
	'NEWMARKET_MODULE_DISCUSS' => 'Обсуждение',
	'NEWMARKET_BUY_FOR' => 'Купить за',
	
    'AFTER_PLAYSOUND' => 'После воспроизведения звука (код)',
    'APPLICATIONS' => 'Приложения',
    'BACKGROUND_FIXED' => 'Фиксированный фон',
    'BACKGROUND_NO_REPEAT' => 'Не повторять фон',
    'BARCODE_READING' => 'Считывание штрих-кода (код)',
    'BEFORE_PLAYSOUND' => 'Перед воспроизведением звука (код)',
    'CLICK_TO_EDIT' => 'Нажмите для изменения',
    'COMPUTER_NAME' => 'Называй меня',
    'DB_HISTORY_SAVE_PERIOD' => 'Период сохранения базы данных (история), минут',
    'DB_MAIN_SAVE_PERIOD' => 'Период сохранения базы данных (основные данные), минут',
    'DEBMES_LOGS_PATH' => 'Путь к логам DebMes',
    'DISABLE' => 'Выключить',
    'DISABLE_LOGGING' => 'Отключить логирование (DebMes)',
    'EDIT_CONFIGURATION_HELP_TIP' => 'Редактирование подсказки настройки',
    'ENABLE' => 'Включить',
    'FILTER' => 'Фильтр',
    'HOME_NETWORK_NOTE' => 'например, 192.168.0.*',
    'HOMEPAGE_LAYOUT' => 'Макет домашней страницы',
    'MENU' => 'Меню',
    'NOBODYHOME_TIMEOUT' => 'Тайм-аут активации режима «Никого нет дома» (минут)',
    'OPTION_HOMEPAGES' => 'Домашние страницы',
    'PATH_TO_BACKGROUND' => 'Путь к фоновому изображению',
    'PATH_TO_CLICKSOUND' => 'Путь к файлу звука кликов',
    'PATH_TO_STORE_BACKUP' => 'Путь для хранения резервных копий',
    'PATH_TO_VIDEO_BACKGROUND' => 'Путь к фоновому видео',
    'PLAYMEDIA' => 'Воспроизведение мультимедиа (код)',
    'PROTOCOL' => 'Протокол',
    'SET_0_TO_DISABLE' => 'Укажите 0 для отключения',
    'SMTP_HOST' => 'SMTP хост',
    'SMTP_PASSWORD' => 'SMTP пароль',
    'SMTP_PORT' => 'SMTP порт',
    'SMTP_SECURITY' => 'SMTP защита',
    'SMTP_USERNAME' => 'SMTP имя пользователя',
    'VERTICAL_NAVIGATION' => 'Вертикальная навигация',
    'SETTINGS_SECTION_SYSTEM' => 'Система',
    'SETTINGS_SECTION_CALENDAR' => 'Календарь',
    'SETTINGS_SECTION_CODEEDITOR' => 'Редактор кода',
    'SETTINGS_SECTION_MAIL' => 'Почта',
    'CONFIRM_DELETE_RECORD' => 'Удалить запись?',
    'CPANEL_DOMAIN' => 'Домен сайта cPanel',
    'CPANEL_PASSWORD' => 'Пароль cPanel',
    'CPANEL_URL' => 'URL cPanel',
    'CPANEL_USERNAME' => 'Логин cPanel',
    'DASHBOARD_MANAGEMENT' => 'Управление панелью',
    'DATE_TIME' => 'Дата/Время',
    'EX_CPANEL_URL' => '(напр.: http://mydomain.com/cpanel)',
    'EX_MYDOMAIN' => '(напр.: mydomain.com)',
    'FILTER_BY_OBJECT' => 'Фильтр по объекту:',
    'FORWARD_TO_MQTT' => 'Пересылать события в MQTT:',
    'HITS' => 'Запросы',
    'KEEP_FOR_DAYS' => 'Хранить события за последние дни (0 — все):',
    'LATEST_ACTIVITY' => 'Последняя активность',
    'MQTT_ROOT_PATH' => 'Корневой путь MQTT',
    'NO_DATA' => 'Нет данных',
    'RADIO_BOX_HINT' => '(радиокнопки)',
    'REMOVE_NOT_LINKED' => 'Удалить непривязанные события',
    'RUN_CMD' => 'Выполнить',
    'SELECT_BOX_HINT' => '(выпадающий список)',
    'SHOW_CPANEL_STATS' => 'Показывать статистику cPanel',
    'TERMINAL_CONTROL_ADDRESS' => 'Адрес управления:',
    'VISITS' => 'Посещения',
    'VISITS_CPANEL' => 'Посещения (cPanel)',
    'NOTIFICATIONS' => 'Уведомления',
    'MEDIA' => 'Медиа',
    'ACTION_URL' => 'URL действия',
    'TERMINAL_LOCATION' => 'Расположение терминала',
    'SELECT_TERMINAL_LOCATION' => 'Выберите местоположение терминала',
    'TERMINAL_MIN_LEVEL' => 'мин. уровень',
    '0_TO_USE_DEFAULT' => '(0 — использовать по умолчанию)',
    '0_TO_USE_ONLINE_INTERVAL' => '(0 — использовать онлайн-интервал)',
    'ADD_NEW_USER' => 'Добавить пользователя',
    'ANY' => 'Любой',
    'AUTHOR' => 'Автор',
    'CONTROL_ACCESS_INFO' => 'В этом разделе вы можете настраивать пользователей контрольной панели и выбирать, к каким разделам им будет доступ.',
    'ENTER_NAME' => 'Введите имя',
    'ENTER_PASSWORD' => 'Введите пароль',
    'ENTER_USERNAME' => 'Введите логин',
    'FREE' => 'Бесплатно',
    'INTERVAL_20_SEC' => 'Интервал между попытками — 20 секунд, если задано большее значение.',
    'LATEST_VERSION' => 'Последняя версия',
    'LATEST_VERSION_LINK' => 'Ссылка на последнюю версию',
    'LOGIN' => 'Войти',
    'LOGIN_ERROR' => 'Введён неверный логин и/или пароль!',
    'MODULE_CONFIG' => 'Конфигурация модуля',
    'MODULE_NO_CONNECT_INFO' => 'Нет информации от Connect об этом модуле.',
    'MODULE_PACK' => 'Скачать модуль',
    'ONLY_FOR_SWITCHING_OO' => 'Только для переключения из Online в Offline.',
    'PERMISSIONS' => 'Права доступа',
    'PRICE' => 'Цена',
    'REINSTALL' => 'Переустановить модуль',
    'SUPPORT' => 'Поддержка',
    'UNINSTALL' => 'Удалить модуль',
    'NOT_INSTALLED' => 'Не установлен',
    'SELECT_FROM_LIST' => 'Выберите...',
    'LAST_CHECK' => 'Последняя проверка',
    'NEXT_CHECK' => 'Следующая проверка',
    'INSTALLED' => 'Установлен',
    'UNFILED' => 'Без категории',

    // названия модулей, которых не было в русском словаре
    'MODULE_DASHBOARD' => 'Дашборд',
    'MODULE_DATESELECTOR' => 'Выбор даты',
    'MODULE_SKINS' => 'Скины оформления',
    'MODULE_METHODS' => 'Методы',
    'MODULE_OBJECT_INSTANCES' => 'Экземпляры объектов',
    'MODULE_PROPERTIES' => 'Свойства объектов',
    'MODULE_PVALUES' => 'Текущие значения',
    'MODULE_SHOUTBOX' => 'Чат',
    'MODULE_SHOUTROOMS' => 'Комнаты чата',
    'MODULE_THUMB' => 'Миниатюры',
    'HCB' => ' <a href="https://ru.majordomohome.com/Hints/',
    'HCE' => '?skin=hint" class="wiki_hint fancybox.iframe"><i class="glyphicon glyphicon-info-sign"></i></a>',

    // hook settings
    'HOOK_BEFORE_SAY' => 'Перед озвучиванием (код)',
    'HOOK_BEFORE_SAY_NOTE' => 'Код выполняется перед произнесением фразы.',
    'HOOK_AFTER_SAY' => 'После озвучивания (код)',
    'HOOK_AFTER_SAY_NOTE' => 'Код выполняется после произнесения фразы.',
    'HOOK_EVENT_ASK' => 'Вопрос пользователю',
    'HOOK_EVENT_ASK_NOTE' => 'Событие срабатывает, когда система задаёт вопрос и ждёт ответа.',
    'HOOK_EVENT_COMMAND' => 'Получена команда',
    'HOOK_EVENT_COMMAND_NOTE' => 'Событие срабатывает при получении голосовой или текстовой команды.',
    'HOOK_EVENT_SAY' => 'Фраза на озвучивание',
    'HOOK_EVENT_SAY_NOTE' => 'Событие срабатывает, когда фраза отправлена на озвучивание.',
    'HOOK_EVENT_SAYREPLY' => 'Ответ на фразу',
    'HOOK_EVENT_SAYREPLY_NOTE' => 'Событие срабатывает, когда пользователь отвечает на фразу системы.',
    'HOOK_EVENT_SAYTO' => 'Фраза адресату',
    'HOOK_EVENT_SAYTO_NOTE' => 'Событие срабатывает, когда фраза адресована конкретному терминалу или пользователю.',
    'HOOK_EVENT_SAY_CACHED_READY' => 'Аудио для озвучивания готово',
    'HOOK_EVENT_SAY_CACHED_READY_NOTE' => 'Событие срабатывает, когда аудиофайл фразы сгенерирован и готов к воспроизведению.',
    'HOOK_EVENT_DEVICE_DELETED' => 'После удаления устройства',
    'HOOK_EVENT_DEVICE_DELETED_NOTE' => 'Событие срабатывает после удаления простого устройства.',
    'HOOK_EVENT_PANELBLOCKLEFT' => 'Блок на панели слева',
    'HOOK_EVENT_PANELBLOCKLEFT_NOTE' => 'Позволяет модулю вывести свой блок в левой колонке главной панели.',
    'HOOK_EVENT_PANELBLOCKRIGHT' => 'Блок на панели справа',
    'HOOK_EVENT_PANELBLOCKRIGHT_NOTE' => 'Позволяет модулю вывести свой блок в правой колонке главной панели.',
    'HOOK_EVENT_HOURLY' => 'Раз в час',
    'HOOK_EVENT_HOURLY_NOTE' => 'Событие срабатывает один раз в час.',
    'HOOK_EVENT_DAILY' => 'Раз в день',
    'HOOK_EVENT_DAILY_NOTE' => 'Событие срабатывает один раз в сутки.',
    'HOOK_EVENT_MINUTELY' => 'Раз в минуту',
    'HOOK_EVENT_MINUTELY_NOTE' => 'Событие срабатывает один раз в минуту.',
    'HOOK_BARCODE' => 'Сканирование штрих-кода (код)',
    'HOOK_BARCODE_NOTE' => 'Код выполняется при считывании штрих-кода.',
    'HOOK_PLAYMEDIA' => 'Воспроизведение медиафайла (код)',
    'HOOK_PLAYMEDIA_NOTE' => 'Код выполняется при запуске воспроизведения медиафайла.',
    'HOOK_BEFORE_PLAYSOUND' => 'Перед звуковым сигналом (код)',
    'HOOK_BEFORE_PLAYSOUND_NOTE' => 'Код выполняется перед воспроизведением звукового сигнала.',
    'HOOK_AFTER_PLAYSOUND' => 'После звукового сигнала (код)',
    'HOOK_AFTER_PLAYSOUND_NOTE' => 'Код выполняется после воспроизведения звукового сигнала.',

    // settings section and remaining template strings
    'LANGUAGE' => 'Язык',
    'LANGUAGE_NOTE' => 'Язык интерфейса системы.',
    'TIME_ZONE' => 'Часовой пояс',
    'TIME_ZONE_NOTE' => 'Часовой пояс, по которому работают расписание и сценарии.',
    'VOICE_LANGUAGE' => 'Язык голосовых уведомлений',
    'VOICE_LANGUAGE_NOTE' => 'Язык, на котором система произносит уведомления.',
    'COLOR_THEME' => 'Цветовая тема',
    'COLOR_THEME_NOTE' => 'Цветовая тема домашних страниц. Панель управления использует её, пока тема не выбрана переключателем в панели.',
    'SPEAK_SIGNAL' => 'Звуковой сигнал перед озвучиванием',
    'SPEAK_SIGNAL_NOTE' => 'Проигрывать звуковой сигнал перед произнесением фразы.',
    'SPEAK_SIGNAL_FILE' => 'Файл сигнала перед озвучиванием',
    'SPEAK_SIGNAL_FILE_NOTE' => 'Пусто — встроенный сигнал. Бесплатные звуки: https://freesound.org , https://mixkit.co/free-sound-effects/ , https://www.zapsplat.com . Файл можно положить в cms/sounds/ или указать полный путь.',
    'COMPUTER_NAME_NOTE' => 'Как система обращается к вам.',
    'HOMEPAGE_LAYOUT_NOTE' => 'Что показывать на главной странице.',
    'SCENE_WIDTH' => 'Ширина сцены',
    'SCENE_WIDTH_NOTE' => 'Ширина сцены на главной странице.',
    'SCENE_HEIGHT' => 'Высота сцены',
    'SCENE_HEIGHT_NOTE' => 'Высота сцены на главной странице.',
    'CALENDAR_SOONLIMIT' => 'Дней в разделе «Скоро»',
    'CALENDAR_SOONLIMIT_NOTE' => 'Сколько дней вперёд показывать в разделе «Скоро».',
    'CALENDAR_SHOWDONE' => 'Показывать недавно выполненные',
    'CALENDAR_SHOWDONE_NOTE' => 'Показывать недавно выполненные элементы в календаре.',
    'DISABLE_LOGGING_NOTE' => 'Полностью отключить запись логов.',
    'DEBMES_LOGS_PATH_NOTE' => 'Каталог, в который складываются логи.',
    'DB_MAIN_SAVE_PERIOD_NOTE' => 'Как часто сохранять основные данные. 0 — отключить.',
    'DB_HISTORY_SAVE_PERIOD_NOTE' => 'Как часто сохранять историю. 0 — отключить.',
    'BACKUP_PATH_NOTE' => 'Куда складывать резервные копии.',
    'SCENES_BACKGROUND_NOTE' => 'Путь к фоновому изображению.',
    'SCENES_BACKGROUND_VIDEO_NOTE' => 'Путь к фоновому видео.',
    'SCENES_CLICKSOUND_NOTE' => 'Звук, который проигрывается при клике.',
    'DESCRIPTION_IS_EMPTY' => 'Описание не заполнено',
    'ROOM_NOT_SELECTED' => 'Комната не выбрана',
    'QUICK_EDIT' => 'Быстрое редактирование',
    'HOMEBRIDGE_SYNC' => 'Синхронизация HomeBridge',
    'PROPERTY_ID' => 'ID свойства',
    'OBJECT_ID' => 'ID объекта',
    'FILL_REQUIRED_FIELDS' => 'Заполните все обязательные поля',
    'DOWNLOAD' => 'Скачать',
    'USE_MORPHOLOGY' => 'Учитывать морфологию',
    'MENU_CONTROL' => 'Элемент меню',
    'NORMAL' => 'Обычный',
    'MINI' => 'Мини',
    'STATE' => 'Состояние',
    'UPDATE_AUTO_DELAY_14_OK' => '14 ... нормально',
    'UPDATE_AUTO_DELAY_7_RISKY' => '7 ... довольно рискованно',
    'UPDATE_AUTO_DELAY_3_DANGEROUS' => '3 ... опасно!',

    // module titles, tooltips and remaining hardcode (2026-11-19)
    'BLOCKLY_CODE' => 'Blockly-код',
    'CONTROL_ACCESS' => 'Доступ к панели',
    'DURATION_INPUT' => 'Ввод длительности',
    'LINKEDOBJECT' => 'Связанный объект',
    'VIEW' => 'Просмотр',
    'CLEAR' => 'Очистить',
    'SETTINGS' => 'Настройки',
    'LINKS' => 'Связи',
    'CHILD_CLASSES' => 'Дочерние классы',
    'CLASS_HINT_SYSTEM' => 'Служебный системный класс. majorDoMo использует его внутри системы; переименование или удаление может сломать сцены и скрипты.',
    'CLASS_HINT_SDEVICES' => 'Базовый класс простых устройств. Не удаляйте его, если используются виджеты устройств.',
    'SELECT_LINKED_METHOD' => 'Выберите связанный метод',
    'REPEAT_PASSWORD' => 'Повторите пароль',
    'PUBLIC_CALLS' => 'Публичные вызовы',
    'SEND_TO_CONNECT' => 'Отправить в Connect',
    'PASSWORD_PROTECTED' => 'Защищено паролем',
    'CODE_SAMPLE' => 'Пример кода',
    'BLOCK_COLOR_OPTIONAL' => 'Цвет блока (необязательно)',
    'NO_WIDGETS_ADDED' => 'Виджеты не добавлены',
    'ADVANCED_CONDITION' => 'Расширенное условие',
    'CSS_ID' => 'CSS-идентификатор',
    'PLAY' => 'Воспроизвести',
    'CUSTOM' => 'Другое',
    'PATTERN_LOG_LATEST' => '(0 — только последняя запись лога)',
    'PATTERN_SET_CONTEXT' => 'Устанавливать контекст при совпадении',
    'SET_0_TO_USE_DEFAULT' => '(0 — использовать по умолчанию)',
    'MARKET_REDOWNLOAD' => 'Перекачать',
    'MARKET_DONT_UPDATE' => 'Не обновлять',
    'ACTION_URL_CONFIRM' => 'URL действия (с подтверждением)',
    'VALUE_UPDATED' => 'Значение обновлено',
    'NOT_ADDED' => 'Не добавлено',
    'ACTION_IMAGE_URL' => 'URL изображения действия',
    'VALUE_TEXT_URL' => 'URL текстового значения',
    'VALUE_IMAGE_URL' => 'URL изображения значения',
    'NA' => 'н/д',
    'ERROR' => 'Ошибка',
    'DEVICES_DESC_ACTIVE_HTML' => 'Активно (HTML)',
    'DEVICES_DESC_ALIVE' => 'Активно',
    'DEVICES_DESC_ALIVE_UPDATE' => 'Обновление активности',
    'DEVICES_DESC_BATTERY_LEVEL_UPDATED' => 'Уровень заряда обновлён',
    'DEVICES_DESC_BRIGHTNESS_LEVEL_WORK' => 'Уровень яркости (рабочий)',
    'DEVICES_DESC_CHANNEL_NUMBER' => 'Номер канала',
    'DEVICES_DESC_CHECK_WINDOWS_DOORS_OPEN' => 'Проверить, открыты ли окна/двери',
    'DEVICES_DESC_CLOSE' => 'Закрыть',
    'DEVICES_DESC_COLOR_SET' => 'Цвет установлен',
    'DEVICES_DESC_COLOR_UPDATED' => 'Цвет обновлён',
    'DEVICES_DESC_CONFIG_UPDATED' => 'Конфигурация обновлена',
    'DEVICES_DESC_CONTROLLABLE_DEVICE' => 'Управляемое устройство',
    'DEVICES_DESC_CONVERSION_COEFFICIENT_WORK_TO_DATA' => 'Коэффициент пересчёта (рабочее → данные)',
    'DEVICES_DESC_CURRENT_BRIGHTNESS' => 'Текущая яркость',
    'DEVICES_DESC_CURRENT_BRIGHTNESS_LEVEL' => 'Текущий уровень яркости',
    'DEVICES_DESC_CURRENT_COLOR' => 'Текущий цвет',
    'DEVICES_DESC_CURRENT_LEVEL' => 'Текущий уровень',
    'DEVICES_DESC_CURRENT_SENSOR_VALUE' => 'Текущее значение датчика',
    'DEVICES_DESC_CURRENT_TARGET_VALUE_UPDATED' => 'Текущее целевое значение обновлено',
    'DEVICES_DESC_DATA_VALUE' => 'Значение данных',
    'DEVICES_DESC_DATA_VALUE_UPDATED_EVENT' => 'Событие обновления значения данных',
    'DEVICES_DESC_DAY_VALUE' => 'Значение за день',
    'DEVICES_DESC_DECREASE_TARGET_TEMPERATURE' => 'Уменьшить целевую температуру',
    'DEVICES_DESC_DEVICES_TURNED_OFF_AUTOMATICALLY' => 'Список устройств, выключенных автоматически',
    'DEVICES_DESC_DIRECTION_OF_CHANGES' => 'Направление изменений',
    'DEVICES_DESC_DISABLED' => 'Отключено',
    'DEVICES_DESC_ENABLE' => 'Включить',
    'DEVICES_DESC_FAN_SPEED' => 'Скорость вентилятора',
    'DEVICES_DESC_FAN_SPEED_MODES_HTML' => 'Режимы скорости вентилятора (HTML)',
    'DEVICES_DESC_FAN_SPEED_UPDATED' => 'Скорость вентилятора обновлена',
    'DEVICES_DESC_GENERAL_DEVICES_CLASS' => 'Базовый класс простых устройств',
    'DEVICES_DESC_GROUP_STATE' => 'Состояние группы',
    'DEVICES_DESC_GROUP_SYSTEM_NAME' => 'Системное имя группы',
    'DEVICES_DESC_HOUR_VALUE' => 'Значение за час',
    'DEVICES_DESC_MIN_HUMIDITY_VALUE' => 'Минимальное значение влажности',
    'DEVICES_DESC_MAX_HUMIDITY_VALUE' => 'Максимальное значение влажности',
    'DEVICES_DESC_HUMIDITY' => 'Влажность',
    'DEVICES_DESC_HUMIDITY_SENSOR_VALUE' => 'Значение датчика влажности',
    'DEVICES_DESC_INCREASE_TARGET_TEMPERATURE' => 'Увеличить целевую температуру',
    'DEVICES_DESC_IS_BLOCKED' => 'Заблокировано',
    'DEVICES_DESC_LATEST_LEVEL_SAVED' => 'Последний сохранённый уровень',
    'DEVICES_DESC_LEVEL_MOVE_DOWN' => 'Уменьшить уровень',
    'DEVICES_DESC_LEVEL_MOVE_UP' => 'Увеличить уровень',
    'DEVICES_DESC_LEVEL_UPDATED' => 'Уровень обновлён',
    'DEVICES_DESC_LEVEL_WORK_UPDATED' => 'Рабочий уровень обновлён',
    'DEVICES_DESC_LINKED_ROOM' => 'Связанная комната',
    'DEVICES_DESC_LOAD_STATUS_CHANGED' => 'Статус нагрузки изменён',
    'DEVICES_DESC_LOGIC_ACTION' => 'Логика действия',
    'DEVICES_DESC_METER_PULSE_DETECTION' => 'Определение импульсов счётчика',
    'DEVICES_DESC_MONTH_VALUE' => 'Значение за месяц',
    'DEVICES_DESC_MOTION_DETECTED' => 'Обнаружено движение',
    'DEVICES_DESC_OPEN' => 'Открыть',
    'DEVICES_DESC_PAUSE' => 'Пауза',
    'DEVICES_DESC_PREVIEW_HTML' => 'Предпросмотр (HTML)',
    'DEVICES_DESC_PRICE' => 'Цена',
    'DEVICES_DESC_PULSE_AMOUNT_OPTIONAL' => 'Количество импульсов (необязательно)',
    'DEVICES_DESC_REFRESHES_DAILY_MONTHLY_STATS' => 'Обновляет дневную/месячную статистику',
    'DEVICES_DESC_RELAY_STATUS_UPDATED' => 'Статус реле обновлён',
    'DEVICES_DESC_RESTORE_STATE' => 'Восстановить состояние',
    'DEVICES_DESC_ROOMS_ACTIVITY' => 'Активность в комнатах',
    'DEVICES_DESC_ROOMS_IDLE' => 'Простой в комнатах',
    'DEVICES_DESC_ROOMS_LOCATIONS' => 'Комнаты/расположения',
    'DEVICES_DESC_SAVED_COLOR' => 'Сохранённый цвет',
    'DEVICES_DESC_SAVE_STATE' => 'Сохранить состояние',
    'DEVICES_DESC_SENSOR_ALERT' => 'Тревога датчика',
    'DEVICES_DESC_SET_CHANNEL' => 'Установить канал',
    'DEVICES_DESC_SET_FAN_SPEED_MODE' => 'Установить режим скорости вентилятора',
    'DEVICES_DESC_SET_OPEN_LEVEL' => 'Установить уровень открытия',
    'DEVICES_DESC_SET_SOURCE' => 'Установить источник',
    'DEVICES_DESC_SET_TARGET_TEMPERATURE' => 'Установить целевую температуру',
    'DEVICES_DESC_SET_THERMOSTAT_MODE' => 'Установить режим термостата',
    'DEVICES_DESC_SET_VOLUME' => 'Установить громкость',
    'DEVICES_DESC_SNAPSHOT_PREVIEW_URL' => 'URL предпросмотра снимка',
    'DEVICES_DESC_SOMEBODY_IN_THE_ROOM' => 'Кто-то в комнате',
    'DEVICES_DESC_SOURCE_NUMBER' => 'Номер источника',
    'DEVICES_DESC_STATUS_UPDATED' => 'Статус обновлён',
    'DEVICES_DESC_STATUS_UPDATED_EVENT' => 'Событие обновления статуса',
    'DEVICES_DESC_STOP_LEVEL_MOVE' => 'Остановить изменение уровня',
    'DEVICES_DESC_SWITCH' => 'Переключатель',
    'DEVICES_DESC_SWITCH_ENABLE' => 'Разрешение переключателя',
    'DEVICES_DESC_TAKES_IMAGE_SERIES' => 'Сделать серию снимков',
    'DEVICES_DESC_TAKE_SNAPSHOT' => 'Сделать снимок',
    'DEVICES_DESC_TARGET_MODE_UPDATED' => 'Целевой режим обновлён',
    'DEVICES_DESC_TEMPERATURE' => 'Температура',
    'DEVICES_DESC_THERMOSTAT' => 'Термостат',
    'DEVICES_DESC_THERMOSTAT_MODES_HTML' => 'Режимы термостата (HTML)',
    'DEVICES_DESC_THERMOSTAT_UPDATED' => 'Термостат обновлён',
    'DEVICES_DESC_UPDATED_TIMESTAMP' => 'Время последнего обновления',
    'DEVICES_DESC_UPDATE_ACTIVITY_STATUS' => 'Обновить статус активности',
    'DEVICES_DESC_UPDATE_PREVIEW_CODE' => 'Обновить код предпросмотра',
    'DEVICES_DESC_VALUE_UPDATED' => 'Значение обновлено',
    'DEVICES_DESC_VOLUME' => 'Громкость',
    'DEVICES_DESC_WINDOW_IS_OPEN' => 'Окно открыто',
    'DEVICES_DESC_WORK_VALUE' => 'Рабочее значение',
    'DEVICES_DESC_WORK_VALUE_UPDATED_EVENT' => 'Событие обновления рабочего значения',
);

foreach ($dictionary as $k => $v) {
    if (!defined('LANG_' . $k)) {
        @define('LANG_' . $k, $v);
    }
}

if (!defined('LANG_CODEEDITOR_RUN')) define('LANG_CODEEDITOR_RUN', 'Выполнить');
if (!defined('LANG_CODEEDITOR_RESULT')) define('LANG_CODEEDITOR_RESULT', 'Результат выполнения');
if (!defined('LANG_CODEEDITOR_CLOSE')) define('LANG_CODEEDITOR_CLOSE', 'Закрыть');
if (!defined('LANG_CODEEDITOR_NO_OUTPUT')) define('LANG_CODEEDITOR_NO_OUTPUT', 'Нет вывода');
if (!defined('LANG_CODEEDITOR_RUNNING')) define('LANG_CODEEDITOR_RUNNING', 'Выполнение...');
if (!defined('LANG_CODEEDITOR_ERROR')) define('LANG_CODEEDITOR_ERROR', 'Ошибка выполнения');
if (!defined('LANG_CODEEDITOR_ONLY_PHP')) define('LANG_CODEEDITOR_ONLY_PHP', 'На сервере можно выполнить только PHP-код.');

if (!defined('LANG_CODEEDITOR_SAVED')) define('LANG_CODEEDITOR_SAVED', 'Сохранено');
if (!defined('LANG_CODEEDITOR_SAVE_ERROR')) define('LANG_CODEEDITOR_SAVE_ERROR', 'Не удалось сохранить. Проверьте код и попробуйте снова.');
if (!defined('LANG_CODEEDITOR_SAVING')) define('LANG_CODEEDITOR_SAVING', 'Сохранение...');

if (!defined('LANG_CODEEDITOR_CHECKING')) define('LANG_CODEEDITOR_CHECKING', 'Проверка кода...');
if (!defined('LANG_BLOCKLY_XML_LOAD_ERROR')) define('LANG_BLOCKLY_XML_LOAD_ERROR', 'Не удалось загрузить сохранённые блоки. Текущая схема сохранена.');
if (!defined('LANG_BLOCKLY_CLEANUP')) define('LANG_BLOCKLY_CLEANUP', 'Выровнять блоки');
if (!defined('LANG_UNDO')) define('LANG_UNDO', 'Отменить');
if (!defined('LANG_REDO')) define('LANG_REDO', 'Повторить');

if (!defined('LANG_CODEEDITOR_AUDIT')) define('LANG_CODEEDITOR_AUDIT', 'AI-аудит');
if (!defined('LANG_CODEEDITOR_AUDIT_RUNNING')) define('LANG_CODEEDITOR_AUDIT_RUNNING', 'Аудит кода...');
if (!defined('LANG_CODEEDITOR_AUDIT_ERROR')) define('LANG_CODEEDITOR_AUDIT_ERROR', 'Не удалось выполнить аудит');
if (!defined('LANG_CODEEDITOR_AUDIT_NO_MODULE')) define('LANG_CODEEDITOR_AUDIT_NO_MODULE', 'Модуль gptchat не установлен.');
if (!defined('LANG_CODEEDITOR_AUDIT_NO_METHOD')) define('LANG_CODEEDITOR_AUDIT_NO_METHOD', 'Установленная версия gptchat не поддерживает аудит кода.');
if (!defined('LANG_CODEEDITOR_AUDIT_NO_CHAT')) define('LANG_CODEEDITOR_AUDIT_NO_CHAT', 'В gptchat не настроен чат для аудита.');

if (!defined('LANG_CODEEDITOR_GPTCHAT_ID')) define('LANG_CODEEDITOR_GPTCHAT_ID', 'ID чата GPT для аудита кода');
