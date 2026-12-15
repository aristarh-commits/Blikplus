<?php
/* Тексты: План и факт смены на одном экране (site/cases/plan-fact-shift.html)
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs — не правьте руками. */
defined( 'ABSPATH' ) || exit;

return [
  'view' => 'case',
  'title' => 'План и факт смены на одном экране',
  'sections' => [
    [
      'id' => 's1',
      'label' => 'Хлебные крошки',
      'fields' => [
        [
          'key' => 's1.a-ffdd',
          'label' => 'Ссылка',
          'multiline' => false,
          'default' => 'Главная',
        ],
        [
          'key' => 's1.a-1ec7',
          'label' => 'Ссылка',
          'multiline' => false,
          'default' => 'Решения',
        ],
        [
          'key' => 's1.span-0fb7',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'План и факт смены',
        ],
      ],
    ],
    [
      'id' => 'ex-t',
      'label' => 'План и факт смены на одном экране',
      'fields' => [
        [
          'key' => 'ex-t.h1-a19a',
          'label' => 'Главный заголовок',
          'multiline' => false,
          'default' => 'План и факт смены <em>на одном экране</em>',
          'bind' => 'title',
        ],
        [
          'key' => 'ex-t.p-8423',
          'label' => 'Вводный текст',
          'multiline' => true,
          'default' => 'Связываем линию, MES и 1С, чтобы выпуск за смену больше не переписывали вручную, а отставание от плана было видно, пока смену ещё можно догнать.',
        ],
        [
          'key' => 'ex-t.button-e809',
          'label' => 'Кнопка',
          'multiline' => false,
          'default' => 'Обсудить похожую задачу',
        ],
        [
          'key' => 'ex-t.dt-e719',
          'label' => 'Название',
          'multiline' => false,
          'default' => 'Для кого',
        ],
        [
          'key' => 'ex-t.dd-2c02',
          'label' => 'Значение',
          'multiline' => false,
          'default' => 'Производства с поточными линиями, где план смены живёт в 1С',
        ],
        [
          'key' => 'ex-t.dt-679f',
          'label' => 'Название',
          'multiline' => false,
          'default' => 'Обычный срок',
        ],
        [
          'key' => 'ex-t.dd-b8a7',
          'label' => 'Значение',
          'multiline' => false,
          'default' => 'Обычно 3–5 месяцев, первая линия — за 6–8 недель',
        ],
        [
          'key' => 'ex-t.dt-80fd',
          'label' => 'Название',
          'multiline' => false,
          'default' => 'Формат работы',
        ],
        [
          'key' => 'ex-t.dd-532d',
          'label' => 'Значение',
          'multiline' => false,
          'default' => 'Комплексный проект: свяжем системы и данные',
        ],
      ],
    ],
    [
      'id' => 'task',
      'label' => 'Задача',
      'fields' => [
        [
          'key' => 'task.h2-4a19',
          'label' => 'Заголовок',
          'multiline' => false,
          'default' => 'Задача',
        ],
        [
          'key' => 'task.p-6d6d',
          'label' => 'Текст',
          'multiline' => true,
          'default' => 'План смены живёт в 1С, а факт — в журнале мастера. В конце смены выпуск переписывают в Excel, оттуда — в учёт. Отставание от плана видно только на следующий день.',
        ],
        [
          'key' => 'task.h3-16ce',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Ручной перенос',
        ],
        [
          'key' => 'task.p-f22b',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'Каждая сводка — три переписывания и шанс ошибиться.',
        ],
        [
          'key' => 'task.h3-32fe',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Факт с опозданием',
        ],
        [
          'key' => 'task.p-ca1b',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'Мастер узнаёт об отставании, когда смену уже не догнать.',
        ],
        [
          'key' => 'task.h3-bf4e',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Простои без причин',
        ],
        [
          'key' => 'task.p-6a03',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'Остановки линии не связаны с партиями и сменными заданиями.',
        ],
        [
          'key' => 'task.p-b262',
          'label' => 'Текст',
          'multiline' => true,
          'default' => '<small>Что нужно</small>Видеть план и факт по линии в течение смены и передавать выпуск в 1С без ручного ввода.',
        ],
      ],
    ],
    [
      'id' => 'done',
      'label' => 'Что делаем',
      'fields' => [
        [
          'key' => 'done.h2-81a5',
          'label' => 'Заголовок',
          'multiline' => false,
          'default' => 'Что делаем',
        ],
        [
          'key' => 'done.h3-a8ef',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Обследуем линию',
        ],
        [
          'key' => 'done.p-e7e8',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'Описываем оборудование, контроллеры и путь, которым выпуск сейчас попадает в учёт.',
        ],
        [
          'key' => 'done.span-d499',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'Обследование',
        ],
        [
          'key' => 'done.h3-62e8',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Подключаем сигналы',
        ],
        [
          'key' => 'done.p-3cf4',
          'label' => 'Текст',
          'multiline' => true,
          'default' => 'Снимаем счётчики выпуска и состояние линии с контроллеров, добавляем датчики там, где их не хватает.',
        ],
        [
          'key' => 'done.span-4aca',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'АСУ ТП',
        ],
        [
          'key' => 'done.h3-9c39',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Настраиваем MES',
        ],
        [
          'key' => 'done.p-be8c',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'Сменное задание приходит из 1С, выпуск и простои считаются по сигналам линии.',
        ],
        [
          'key' => 'done.span-b912',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'MES',
        ],
        [
          'key' => 'done.h3-8dcd',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Связываем с 1С',
        ],
        [
          'key' => 'done.p-1022',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'Факт за смену уходит в учёт по партиям, без Excel и повторного ввода.',
        ],
        [
          'key' => 'done.span-e2ad',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'ERP и 1С',
        ],
        [
          'key' => 'done.h3-5e69',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Выводим экран смены',
        ],
        [
          'key' => 'done.p-dff9',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'План и факт по часам — на экране у линии и в кабинете мастера.',
        ],
        [
          'key' => 'done.span-b912-2',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'MES',
        ],
      ],
    ],
    [
      'id' => 'check',
      'label' => 'Как проверяем',
      'fields' => [
        [
          'key' => 'check.h2-320c',
          'label' => 'Заголовок',
          'multiline' => false,
          'default' => 'Как проверяем',
        ],
        [
          'key' => 'check.small-5eca',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'Стенд',
        ],
        [
          'key' => 'check.h3-62e5',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Испытания до выезда',
        ],
        [
          'key' => 'check.p-496c',
          'label' => 'Текст',
          'multiline' => true,
          'default' => 'Собираем на стенде контроллер, MES и тестовую базу 1С. Прогоняем запись смены и проверяем каждый сигнал.',
        ],
        [
          'key' => 'check.small-98db',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'Сверка',
        ],
        [
          'key' => 'check.h3-1f1d',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Отчёт против журнала',
        ],
        [
          'key' => 'check.p-0a0b',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'Несколько смен MES работает параллельно с журналом мастера, затем сравниваем итоги.',
        ],
        [
          'key' => 'check.small-88fe',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'Первичные записи',
        ],
        [
          'key' => 'check.h3-5e22',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Отчёт открывается до события',
        ],
        [
          'key' => 'check.p-c994',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'Из итога смены можно открыть партии и события линии, которые его дали.',
        ],
        [
          'key' => 'check.small-3f17',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'Обрыв связи',
        ],
        [
          'key' => 'check.h3-d6e9',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Данные не теряются',
        ],
        [
          'key' => 'check.p-2ef0',
          'label' => 'Текст',
          'multiline' => false,
          'default' => 'Отключаем сеть: показания копятся на контроллере и досылаются, когда связь вернётся.',
        ],
      ],
    ],
    [
      'id' => 'result',
      'label' => 'Что получаете',
      'fields' => [
        [
          'key' => 'result.h2-1dcb',
          'label' => 'Заголовок',
          'multiline' => false,
          'default' => 'Что получаете',
        ],
        [
          'key' => 'result.p-5b9d',
          'label' => 'Текст',
          'multiline' => true,
          'default' => 'Сводка смены перестаёт быть отдельной работой: план и факт видны в течение смены, а в учёт выпуск попадает сам.',
        ],
        [
          'key' => 'result.li-5cd5',
          'label' => 'Пункт',
          'multiline' => false,
          'default' => 'План и факт видны в течение смены',
        ],
        [
          'key' => 'result.li-b3a3',
          'label' => 'Пункт',
          'multiline' => false,
          'default' => 'Выпуск попадает в 1С без Excel',
        ],
        [
          'key' => 'result.li-4e86',
          'label' => 'Пункт',
          'multiline' => false,
          'default' => 'Простои связаны с партиями',
        ],
      ],
    ],
    [
      'id' => 's2',
      'label' => 'Блок',
      'fields' => [
        [
          'key' => 's2.h4-5f2f',
          'label' => 'Подзаголовок',
          'multiline' => false,
          'default' => 'Содержание',
        ],
        [
          'key' => 's2.button-ea43',
          'label' => 'Кнопка',
          'multiline' => false,
          'default' => 'Похожая задача',
        ],
      ],
    ],
    [
      'id' => 'more-t',
      'label' => 'Что ещё делаем',
      'fields' => [
        [
          'key' => 'more-t.p-d471',
          'label' => 'Надзаголовок',
          'multiline' => false,
          'default' => 'Другие решения',
        ],
        [
          'key' => 'more-t.h2-490c',
          'label' => 'Заголовок',
          'multiline' => false,
          'default' => 'Что ещё делаем',
        ],
        [
          'key' => 'more-t.span-5c38',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'Все решения',
        ],
      ],
    ],
  ],
];
