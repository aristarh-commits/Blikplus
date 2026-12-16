<?php
/* Тексты: Журнал (site/journal.html)
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs — не правьте руками. */
defined( 'ABSPATH' ) || exit;

return [
  'view' => 'journal',
  'title' => 'Журнал',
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
          'key' => 's1.span-67ad',
          'label' => 'Подпись',
          'multiline' => false,
          'default' => 'Журнал',
        ],
      ],
    ],
    [
      'id' => 'jl-t',
      'label' => 'Журнал',
      'fields' => [
        [
          'key' => 'jl-t.h1-67ad',
          'label' => 'Главный заголовок',
          'multiline' => false,
          'default' => 'Журнал',
        ],
        [
          'key' => 'jl-t.p-2b82',
          'label' => 'Вводный текст',
          'multiline' => true,
          'default' => 'Чем живёт ПКБ БЛИК+: встречи, конкурсы и внутренние проекты. Пишем о том, что происходит в компании и вокруг неё.',
        ],
      ],
    ],
  ],
];
