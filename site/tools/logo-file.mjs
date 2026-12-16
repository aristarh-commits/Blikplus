#!/usr/bin/env node
/* Видео знака для просмотра сайта из файла (двойной щелчок по index.html, адрес file://).
   Из файла браузер не даёт рисовать видео по обычному адресу (считает его чужим), поэтому компонент
   <blik-transition> в этом случае берёт видео из скрипта assets/blik/logo-file.js (base64 облегчённого logo-m.mp4).
   На сайте и в теме WordPress этот файл не используется (генератор темы его не копирует).

   Запуск из корня репозитория после замены logo-m.mp4:  node site/tools/logo-file.mjs */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const DIR = path.join(path.dirname(fileURLToPath(import.meta.url)), '../assets/blik');
const video = fs.readFileSync(path.join(DIR, 'logo-m.mp4'));
const out = path.join(DIR, 'logo-file.js');
fs.writeFileSync(out, '/* Видео знака (logo-m.mp4) в base64 — только для просмотра сайта из файла. Собирает site/tools/logo-file.mjs. */\n'
  + `window.BLIK_LOGO_FILE="${video.toString('base64')}";\n`);
console.log(`${path.relative(process.cwd(), out)}: ${(fs.statSync(out).size / 1048576).toFixed(1)} МБ`);
