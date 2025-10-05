<?php
require_once 'logic.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Страховочная система С.А.М.Р. Impulse Orange - Спорт-Марафон</title>
    
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    
    <!-- Верхняя информационной панели -->
    <div class="top-info-bar">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <a href="#">Доставка и оплата</a>
                            <a href="#">Контакты</a>
                            <a href="#">Сервис</a>
                            <a href="#">Блог</a>
                            <a href="#">Клуб</a>
                            <a href="#">Видео</a>
                            <a href="#">Fest</a>
                            <a href="#">Подкасты</a>
                            <a href="#">О магазине</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Основная шапка с логотипом -->
    <header class="bg-white py-3 border-bottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex align-items-center">
                        <a class="navbar-brand me-4" href="#">
                            <img src="img/logo-short.svg" alt="Спорт-Марафон" class="brand-logo">
                            <span class="brand-text">СПОРТ-МАРАФОН</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Навигационная панель с действиями пользователя -->
    <nav class="main-navigation py-2">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="nav-container">
                        <!-- Навигационное меню -->
                        <div class="navbar-nav">
                            <div class="d-flex">
                                <a class="nav-link" href="#">НОВИНКИ</a>
                                <a class="nav-link" href="#">SALE</a>
                                <a class="nav-link" href="#">КАТАЛОГ</a>
                                
                                <!-- Пункт с выпадающим меню -->
                                <div class="clothing-nav-item">
                                    <a class="nav-link" href="#">ОДЕЖДА</a>
                                    <div class="clothing-dropdown">
                                        <div class="clothing-columns">
                                            <div class="clothing-column">
                                                <div class="clothing-header">МУЖСКАЯ ОДЕЖДА</div>
                                                <ul class="clothing-list">
                                                    <li><a href="#">Мембранная одежда</a></li>
                                                    <li><a href="#">Утеплённая одежда</a></li>
                                                    <li><a href="#">Одежда для бега</a></li>
                                                    <li><a href="#">Флисовая одежда</a></li>
                                                    <li><a href="#">Термобелье</a></li>
                                                    <li><a href="#">Софтшелл одежда</a></li>
                                                    <li><a href="#">Летняя одежда</a></li>
                                                    <li><a href="#">Горнолыжная одежда</a></li>
                                                </ul>
                                            </div>
                                            
                                          
                                            <div class="clothing-column">
                                                <div class="clothing-header">ЖЕНСКАЯ ОДЕЖДА</div>
                                                <ul class="clothing-list">
                                                    <li><a href="#">Мембранная одежда</a></li>
                                                    <li><a href="#">Утеплённая одежда</a></li>
                                                    <li><a href="#">Одежда для бега</a></li>
                                                    <li><a href="#">Флисовая одежда</a></li>
                                                    <li><a href="#">Термобелье</a></li>
                                                    <li><a href="#">Софтшелл одежда</a></li>
                                                    <li><a href="#">Летняя одежда</a></li>
                                                    <li><a href="#">Горнолыжная одежда</a></li>
                                                </ul>
                                            </div>
                                            
                                            
                                            <div class="clothing-column">
                                                <div class="clothing-header">ДЕТСКАЯ ОДЕЖДА</div>
                                                <ul class="clothing-list">
                                                    <li><a href="#">Мембранная одежда</a></li>
                                                    <li><a href="#">Утеплённая одежда</a></li>
                                                    <li><a href="#">Флисовая одежда</a></li>
                                                    <li><a href="#">Термобелье</a></li>
                                                    <li><a href="#">Софтшелл одежда</a></li>
                                                    <li><a href="#">Летняя одежда</a></li>
                                                    <li><a href="#">Горнолыжная одежда</a></li>
                                                </ul>
                                            </div>
                                            
                                            
                                            <div class="clothing-column">
                                                <div class="clothing-header">АКСЕССУАРЫ</div>
                                                <ul class="clothing-list">
                                                    <li><a href="#">Кепки и панамы</a></li>
                                                    <li><a href="#">Носки</a></li>
                                                    <li><a href="#">Бандель, шарфы, повязки</a></li>
                                                    <li><a href="#">Плащи, пончо, дождевики</a></li>
                                                    <li><a href="#">Балаклавы, маски</a></li>
                                                    <li><a href="#">Шапки</a></li>
                                                    <li><a href="#">Перчатки</a></li>
                                                    <li><a href="#">Варежки</a></li>
                                                    <li><a href="#">Ремни и подтяжки</a></li>
                                                    <li><a href="#">Гамаши</a></li>
                                                    <li><a href="#">Пропитка и стирки</a></li>
                                                </ul>
                                                <div class="clothing-header">ПОДАРОЧНЫЕ СЕРТИФИКАТЫ</div>
                                            </div>
                                            
                                            
                                            <div class="clothing-column">
                                                <ul class="clothing-list">
                                                    <li><a href="#">Мембранная одежда</a></li>
                                                    <li><a href="#">Утеплённая одежда</a></li>
                                                    <li><a href="#">Одежда для бега</a></li>
                                                    <li><a href="#">Флис</a></li>
                                                    <li><a href="#">Термобелье</a></li>
                                                    <li><a href="#">Софтшелл</a></li>
                                                    <li><a href="#">Летняя одежда</a></li>
                                                    <li><a href="#">Горнолыжная одежда</a></li>
                                                    <li><a href="#">Только скидки</a></li>
                                                </ul>
                                                <div class="clothing-header">ОДЕЖДА ДЛЯ АЛЬПИНИЗМА</div>
                                                <div class="clothing-header">ОДЕЖДА ДЛЯ ЗИМНЕГО ПОХОДА</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Пункт с выпадающим меню для обуви -->
                                <div class="shoes-nav-item">
                                    <a class="nav-link" href="#">ОБУВЬ</a>
                                    <div class="shoes-dropdown">
                                        <div class="shoes-columns">
                                            <div class="shoes-column">
                                                <div class="shoes-header">МУЖСКАЯ ОБУВЬ</div>
                                                <ul class="shoes-list">
                                                    <li><a href="#">Кроссовки</a></li>
                                                    <li><a href="#">Трекониговые ботинки</a></li>
                                                    <li><a href="#">Альпинистские ботинки</a></li>
                                                    <li><a href="#">Сандалии</a></li>
                                                    <li><a href="#">Ботинки для города</a></li>
                                                    <li><a href="#">Резиновые сапоги</a></li>
                                                    <li><a href="#">Пуховые тапки</a></li>
                                                    <li><a href="#">Зимняя обувь</a></li>
                                                    <li><a href="#">Вся мужская обувь</a></li>
                                                </ul>
                                            </div>
                                            
                                            
                                            <div class="shoes-column">
                                                <div class="shoes-header">ЖЕНСКАЯ ОБУВЬ</div>
                                                <ul class="shoes-list">
                                                    <li><a href="#">Кроссовки</a></li>
                                                    <li><a href="#">Трекониговые ботинки</a></li>
                                                    <li><a href="#">Альпинистские ботинки</a></li>
                                                    <li><a href="#">Сандалии</a></li>
                                                    <li><a href="#">Ботинки для города</a></li>
                                                    <li><a href="#">Резиновые сапоги</a></li>
                                                    <li><a href="#">Пуховые тапки</a></li>
                                                    <li><a href="#">Зимняя обувь</a></li>
                                                    <li><a href="#">Вся женская обувь</a></li>
                                                </ul>
                                            </div>
                                            
                                           
                                            <div class="shoes-column">
                                                <div class="shoes-header">ДЕТСКАЯ ОБУВЬ</div>
                                                <ul class="shoes-list">
                                                    <li><a href="#">Кроссовки</a></li>
                                                    <li><a href="#">Трекониговые ботинки</a></li>
                                                    <li><a href="#">Сандалии</a></li>
                                                    <li><a href="#">Резиновые сапоги</a></li>
                                                    <li><a href="#">Зимняя обувь</a></li>
                                                    <li><a href="#">Вся детская обувь</a></li>
                                                </ul>
                                            </div>
                                            
                                            
                                            <div class="shoes-column">
                                                <div class="shoes-header">АКСЕССУАРЫ ДЛЯ ОБУВИ</div>
                                                <ul class="shoes-list">
                                                    <li><a href="#">Носки</a></li>
                                                    <li><a href="#">Пропитки и стирки</a></li>
                                                    <li><a href="#">Гамаши</a></li>
                                                    <li><a href="#">Шнурки</a></li>
                                                    <li><a href="#">Стельки</a></li>
                                                    <li><a href="#">Кошки и шипы для гололёда</a></li>
                                                    <li><a href="#">Сушилки для обуви</a></li>
                                                    <li><a href="#">Все аксессуары</a></li>
                                                </ul>
                                            </div>
                                            
                                            
                                            <div class="shoes-column">
                                                <ul class="shoes-list">
                                                    <li><a href="#">Кроссовки</a></li>
                                                    <li><a href="#">Трекониговые ботинки</a></li>
                                                    <li><a href="#">Альпинистская обувь</a></li>
                                                    <li><a href="#">Сандалии</a></li>
                                                    <li><a href="#">Ботинки для города</a></li>
                                                    <li><a href="#">Резиновые сапоги</a></li>
                                                    <li><a href="#">Пуховые тапки</a></li>
                                                    <li><a href="#">Зимняя обувь</a></li>
                                                    <li><a href="#">Только скидки</a></li>
                                                </ul>
                                                <div class="shoes-header">МАСТЕРСКАЯ БЕГА</div>
                                                <div class="shoes-header">ПОДАРОЧНЫЕ СЕРТИФИКАТЫ</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    <!-- Пункт с выпадающим меню для туризма -->
                                    <div class="tourism-nav-item">
                                        <a class="nav-link" href="#">ТУРИЗМ</a>
                                        <div class="tourism-dropdown">
                                            <div class="tourism-columns">
                                                
                                                <div class="tourism-column">
                                                    <div class="tourism-header">РЮКЗАКИ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Туристические</a></li>
                                                        <li><a href="#">Городские</a></li>
                                                        <li><a href="#">Альпинистские</a></li>
                                                        <li><a href="#">Велорюкзаки</a></li>
                                                        <li><a href="#">Детские</a></li>
                                                        <li><a href="#">Герморюкзаки</a></li>
                                                        <li><a href="#">Накидки</a></li>
                                                    </ul>
                                                    <div class="tourism-header">СУМКИ И ЧЕХЛЫ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Поясные сумки</a></li>
                                                        <li><a href="#">Баулы</a></li>
                                                        <li><a href="#">Гермоснаряжение</a></li>
                                                        <li><a href="#">Сумки для города</a></li>
                                                        <li><a href="#">Компрессионные мешки</a></li>
                                                    </ul>
                                                </div>
                                                
                                                
                                                <div class="tourism-column">
                                                    <div class="tourism-header">ПАЛАТКИ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Туристические</a></li>
                                                        <li><a href="#">Экстремальные</a></li>
                                                        <li><a href="#">Кемпинговые</a></li>
                                                        <li><a href="#">Гамаки</a></li>
                                                        <li><a href="#">Бивуанные мешки</a></li>
                                                        <li><a href="#">Тенты и москитные пологи</a></li>
                                                        <li><a href="#">Аксессуары</a></li>
                                                    </ul>
                                                    <div class="tourism-header">СПАЛЬНЫЕ МЕШКИ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Туристические</a></li>
                                                        <li><a href="#">Экстремальные</a></li>
                                                        <li><a href="#">Кемпинговые</a></li>
                                                        <li><a href="#">Вкладыши</a></li>
                                                    </ul>
                                                </div>
                                                
                                                
                                                <div class="tourism-column">
                                                    <div class="tourism-header">КОВРИКИ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Самонадувающиеся</a></li>
                                                        <li><a href="#">Надувные</a></li>
                                                        <li><a href="#">Пенки</a></li>
                                                        <li><a href="#">Сидушки</a></li>
                                                        <li><a href="#">Насосы и чехлы</a></li>
                                                    </ul>
                                                    <div class="tourism-header">ГОРЕЛКИ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Газовые</a></li>
                                                        <li><a href="#">Мультитопливные</a></li>
                                                        <li><a href="#">Газовые плиты</a></li>
                                                        <li><a href="#">Газовые баллоны</a></li>
                                                        <li><a href="#">Костровое оборудование</a></li>
                                                        <li><a href="#">Аксессуары</a></li>
                                                    </ul>
                                                    <div class="tourism-header">ПОСУДА</div>
                                                </div>
                                                
                                                
                                                <div class="tourism-column">
                                                    <div class="tourism-header">АКСЕССУАРЫ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Солнцезащитные очки</a></li>
                                                        <li><a href="#">Фонари</a></li>
                                                        <li><a href="#">Треконитовые палки</a></li>
                                                        <li><a href="#">Термосы</a></li>
                                                        <li><a href="#">Фляги и ёмкости</a></li>
                                                        <li><a href="#">Фильтры для воды</a></li>
                                                        <li><a href="#">Питьевые системы</a></li>
                                                        <li><a href="#">Ножи и мультитулы</a></li>
                                                        <li><a href="#">Пилы, топоры, лопаты</a></li>
                                                        <li><a href="#">Защита от насекомых и животных</a></li>
                                                        <li><a href="#">Пропитки и стирки</a></li>
                                                        <li><a href="#">Полотенца</a></li>
                                                        <li><a href="#">Косметика для путешествий</a></li>
                                                        <li><a href="#">Ремонт и запчасти</a></li>
                                                    </ul>
                                                </div>
                                                
                                                
                                                <div class="tourism-column">
                                                    <div class="tourism-header">ЭЛЕКТРОНИКА И НАВИГАЦИЯ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Часы</a></li>
                                                        <li><a href="#">Источники питания</a></li>
                                                        <li><a href="#">GPS-навигаторы</a></li>
                                                        <li><a href="#">Рации</a></li>
                                                        <li><a href="#">Компасы</a></li>
                                                        <li><a href="#">Бинокли</a></li>
                                                    </ul>
                                                    <div class="tourism-header">ВОДНЫЙ ТУРИЗМ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Пакрафты</a></li>
                                                        <li><a href="#">Аксессуары для водного туризма</a></li>
                                                    </ul>
                                                    <div class="tourism-header">КЕМПИНГ</div>
                                                    <div class="tourism-header">ВЕЛОТУРИЗМ</div>
                                                    <div class="tourism-header">ЗИМНИЙ ТУРИЗМ</div>
                                                    <ul class="tourism-list">
                                                        <li><a href="#">Туристические лыжи</a></li>
                                                        <li><a href="#">Ботинки для туристических лыж</a></li>
                                                        <li><a href="#">Крепления для туристических лыж</a></li>
                                                        <li><a href="#">Палки для туристических лыж</a></li>
                                                        <li><a href="#">Аксессуары для туристических лыж</a></li>
                                                        <li><a href="#">Снегоступы</a></li>
                                                    </ul>
                                                    <div class="tourism-header">ТУРИСТИЧЕСКОЕ ПИТАНИЕ</div>
                                                    <div class="tourism-header">ПОДАРОЧНЫЕ СЕРТИФИКАТЫ</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Пункт с выпадающим меню для альпинизма -->
                                    <div class="alpinism-nav-item">
                                        <a class="nav-link" href="#">АЛЬПИНИЗМ</a>
                                        <div class="alpinism-dropdown">
                                            <div class="alpinism-columns">
                                                <div class="alpinism-column">
                                                    <div class="alpinism-header">СТРАХОВОЧНОЕ СНАРЯЖЕНИЕ</div>
                                                    <ul class="alpinism-list">
                                                        <li><a href="#">Верёвки, стропы, репшнуры</a></li>
                                                        <li><a href="#">Страховочные системы</a></li>
                                                        <li><a href="#">Каски</a></li>
                                                        <li><a href="#">Самостраховки и средства позиционирования</a></li>
                                                        <li><a href="#">Петли</a></li>
                                                        <li><a href="#">Карабины</a></li>
                                                        <li><a href="#">Оттяжки с карабинами</a></li>
                                                        <li><a href="#">Страховочные и спусковые устройства</a></li>
                                                        <li><a href="#">Зажимы</a></li>
                                                        <li><a href="#">Блоки, ролики</a></li>
                                                        <li><a href="#">Всё страховочное снаряжение</a></li>
                                                    </ul>
                                                </div>
                                                
                                                
                                                <div class="alpinism-column">
                                                    <div class="alpinism-header">СКАЛЬНОЕ СНАРЯЖЕНИЕ</div>
                                                    <ul class="alpinism-list">
                                                        <li><a href="#">Скальные туфли</a></li>
                                                        <li><a href="#">Закладные элементы</a></li>
                                                        <li><a href="#">Скальные крючки, молотки</a></li>
                                                        <li><a href="#">Снаряжение для ИТО</a></li>
                                                        <li><a href="#">Шламбурное оборудование</a></li>
                                                        <li><a href="#">Магнезия</a></li>
                                                        <li><a href="#">Мешки для магнезии</a></li>
                                                        <li><a href="#">Перчатки для верёвки</a></li>
                                                        <li><a href="#">Сумки и рюкзаки для верёвки</a></li>
                                                        <li><a href="#">Аксессуары</a></li>
                                                        <li><a href="#">Всё скальное снаряжение</a></li>
                                                    </ul>
                                                    <div class="alpinism-header">КНИГИ</div>
                                                </div>
                                                
                                                
                                                <div class="alpinism-column">
                                                    <div class="alpinism-header">ЛЕДОВО-СНЕЖНОЕ СНАРЯЖЕНИЕ</div>
                                                    <ul class="alpinism-list">
                                                        <li><a href="#">Кошки и аксессуары</a></li>
                                                        <li><a href="#">Ледорубь, ледовые инструменты</a></li>
                                                        <li><a href="#">Ледобурь</a></li>
                                                        <li><a href="#">Кошкоботы</a></li>
                                                    </ul>
                                                    <div class="alpinism-header">ТРЕНИРОВОЧНОЕ ОБОРУДОВАНИЕ</div>
                                                    <ul class="alpinism-list">
                                                        <li><a href="#">Зацепы и филтерборды</a></li>
                                                        <li><a href="#">Спокойный</a></li>
                                                        <li><a href="#">Эспандеры и петли</a></li>
                                                        <li><a href="#">Массажные мячи и роллы</a></li>
                                                        <li><a href="#">Всё тренировочное оборудование</a></li>
                                                    </ul>
                                                    <div class="alpinism-header">ПОДАРОЧНЫЕ СЕРТИФИКАТЫ</div>
                                                </div>
                                                
                                                
                                                <div class="alpinism-column">
                                                    <div class="alpinism-header">ПРОМЫШЛЕННЫЙ АЛЬПИНИЗМ</div>
                                                    <ul class="alpinism-list">
                                                        <li><a href="#">Коннекторы и карабины</a></li>
                                                        <li><a href="#">Страховочные привязи</a></li>
                                                        <li><a href="#">Амортизаторы и самостраховки</a></li>
                                                        <li><a href="#">Блоки и ролики</a></li>
                                                        <li><a href="#">Каски для промальпа</a></li>
                                                        <li><a href="#">Вертлюги, коннекторные площадки</a></li>
                                                        <li><a href="#">Страховочные устройства и зажимы</a></li>
                                                        <li><a href="#">Спусковые устройства</a></li>
                                                        <li><a href="#">Всё снаряжение для промальпа</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <!-- Пункт с выпадающим меню для бега -->
                                <div class="running-nav-item">
                                        <a class="nav-link" href="#">БЕГ</a>
                                        <div class="running-dropdown">
                                            <div class="running-columns">
                                                <div class="running-column">
                                                    <div class="running-header">ДЛЯ МУЖЧИН</div>
                                                    <ul class="running-list">
                                                        <li><a href="#">Беговые кроссовки</a></li>
                                                        <li><a href="#">Беговая одежда</a></li>
                                                        <li><a href="#">Компрессионные гетры и рукава</a></li>
                                                        <li><a href="#">Носки для бега</a></li>
                                                        <li><a href="#">Банданы</a></li>
                                                        <li><a href="#">Кепки и козырьки</a></li>
                                                        <li><a href="#">Перчатки</a></li>
                                                    </ul>
                                                </div>
                                                
                                                
                                                <div class="running-column">
                                                    <div class="running-header">ДЛЯ ЖЕНЩИН</div>
                                                    <ul class="running-list">
                                                        <li><a href="#">Беговые кроссовки</a></li>
                                                        <li><a href="#">Беговая одежда</a></li>
                                                        <li><a href="#">Компрессионные гетры и рукава</a></li>
                                                        <li><a href="#">Носки для бега</a></li>
                                                        <li><a href="#">Банданы</a></li>
                                                        <li><a href="#">Кепки и козырьки</a></li>
                                                        <li><a href="#">Перчатки</a></li>
                                                    </ul>
                                                </div>
                                                
                                                
                                                <div class="running-column">
                                                    <div class="running-header">АКСЕССУАРЫ</div>
                                                    <ul class="running-list">
                                                        <li><a href="#">Спортивное питание</a></li>
                                                        <li><a href="#">Солнцезащитные очки</a></li>
                                                        <li><a href="#">Часы для бега</a></li>
                                                        <li><a href="#">Поясные и наручные сумки</a></li>
                                                        <li><a href="#">Рюкзаки для бега и мультиспорта</a></li>
                                                        <li><a href="#">Питьевые системы</a></li>
                                                        <li><a href="#">Фляги и питьевые бутылки</a></li>
                                                        <li><a href="#">Надобные фонари</a></li>
                                                        <li><a href="#">Телескопические палки</a></li>
                                                        <li><a href="#">Бандажи и тейлы</a></li>
                                                        <li><a href="#">Массажные мячи и роллы</a></li>
                                                        <li><a href="#">Эспандеры и петли</a></li>
                                                        <li><a href="#">Стельки</a></li>
                                                        <li><a href="#">Все аксессуары</a></li>
                                                        <li><a href="#">КНИГИ</a></li>
                                                    </ul>
                                                </div>
                                                
                                               
                                                <div class="running-column">
                                                    <div class="running-header">МАСТЕРСКАЯ БЕГА</div>
                                                    <div class="running-header">СНАРЯЖЕНИЕ ДЛЯ ГОНОК С ПРЕПЯТСТВИЯМИ</div>
                                                    <div class="running-header">ПОДАРОЧНЫЕ СЕРТИФИКАТЫ</div>
                                                    <div class="running-header">БРЕНДЫ</div>
                                                    <ul class="running-list">
                                                        <li><a href="#">Asics</a></li>
                                                        <li><a href="#">Mizuno</a></li>
                                                        <li><a href="#">Salomon</a></li>
                                                        <li><a href="#">La Sportiva</a></li>
                                                        <li><a href="#">On</a></li>
                                                        <li><a href="#">Hoka</a></li>
                                                        <li><a href="#">Oakley</a></li>
                                                        <li><a href="#">CEP</a></li>
                                                        <li><a href="#">Compressport</a></li>
                                                        <li><a href="#">Scott</a></li>
                                                        <li><a href="#">Suunto</a></li>
                                                        <li><a href="#">Ferrino</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>           
                                <!-- Пункт с выпадающим меню для горных лыж -->
                                <div class="skiing-nav-item">
                                    <a class="nav-link" href="#">ГОРНЫЕ ЛЫЖИ</a>
                                    <div class="skiing-dropdown">
                                        <div class="skiing-columns">
                                            <div class="skiing-column">
                                                <div class="skiing-header">МУЖСКИЕ ЛЫЖИ</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Универсальные</a></li>
                                                    <li><a href="#">Трассовые</a></li>
                                                    <li><a href="#">Спортивные</a></li>
                                                    <li><a href="#">Для фрирайда</a></li>
                                                    <li><a href="#">Для скитура</a></li>
                                                    <li><a href="#">Для парка</a></li>
                                                </ul>
                                                <div class="skiing-header">МУЖСКИЕ БОТИНКИ</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Универсальные</a></li>
                                                    <li><a href="#">Спортивные</a></li>
                                                    <li><a href="#">Для фрирайда и парка</a></li>
                                                    <li><a href="#">Для скитура</a></li>
                                                </ul>
                                            </div>
                                            
                                        
                                            <div class="skiing-column">
                                                <div class="skiing-header">ЖЕНСКИЕ ЛЫЖИ</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Универсальные</a></li>
                                                    <li><a href="#">Трассовые</a></li>
                                                    <li><a href="#">Спортивные</a></li>
                                                    <li><a href="#">Для фрирайда</a></li>
                                                    <li><a href="#">Для скитура</a></li>
                                                    <li><a href="#">Для парка</a></li>
                                                </ul>
                                                <div class="skiing-header">ЖЕНСКИЕ БОТИНКИ</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Универсальные</a></li>
                                                    <li><a href="#">Спортивные</a></li>
                                                    <li><a href="#">Для фрирайда и парка</a></li>
                                                    <li><a href="#">Для скитура</a></li>
                                                </ul>
                                            </div>
                                            
                                         
                                            <div class="skiing-column">
                                                <div class="skiing-header">ДЕТСКИЕ ЛЫЖИ</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Универсальные</a></li>
                                                    <li><a href="#">Юниорские спортивные</a></li>
                                                </ul>
                                                <div class="skiing-header">ДЕТСКИЕ БОТИНКИ</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Универсальные</a></li>
                                                    <li><a href="#">Спортивные</a></li>
                                                </ul>
                                                <div class="skiing-header">ПОДАРОЧНЫЕ СЕРТИФИКАТЫ</div>
                                            </div>
                                            
                                      
                                            <div class="skiing-column">
                                                <div class="skiing-header">БАГАЖ</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Чехлы и сумки</a></li>
                                                    <li><a href="#">Сумки на колёсах</a></li>
                                                </ul>
                                                <div class="skiing-header">АКСЕССУАРЫ</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Палки</a></li>
                                                    <li><a href="#">Маски</a></li>
                                                    <li><a href="#">Шлемы</a></li>
                                                    <li><a href="#">Гориолыжные носки</a></li>
                                                    <li><a href="#">Рюкзаки для катания</a></li>
                                                    <li><a href="#">Лавинное снаряжение</a></li>
                                                    <li><a href="#">Инструменты для ухода за лыжами</a></li>
                                                    <li><a href="#">Наджим</a></li>
                                                    <li><a href="#">Мази для лыж</a></li>
                                                    <li><a href="#">Камусы</a></li>
                                                    <li><a href="#">Рации</a></li>
                                                </ul>
                                                <div class="skiing-header">АКСЕССУАРЫ ДЛЯ БОТИНОК</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Custom boots</a></li>
                                                    <li><a href="#">Стельки</a></li>
                                                </ul>
                                            </div>
                                            
                                    
                                            <div class="skiing-column">
                                                <div class="skiing-header">SKI-СЕРВИС</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">БУТФИТИНГ</a></li>
                                                    <li><a href="#">ВСЁ ДЛЯ ФРИРАЙДА</a></li>
                                                    <li><a href="#">ВСЁ ДЛЯ СКИТУРА</a></li>
                                                </ul>
                                                <div class="skiing-header">БРЕНДЫ</div>
                                                <ul class="skiing-list">
                                                    <li><a href="#">Head</a></li>
                                                    <li><a href="#">Salomon</a></li>
                                                    <li><a href="#">Fischer</a></li>
                                                    <li><a href="#">Kask</a></li>
                                                    <li><a href="#">Oakley</a></li>
                                                    <li><a href="#">Rossignol</a></li>
                                                    <li><a href="#">Kastle</a></li>
                                                    <li><a href="#">Elan</a></li>
                                                    <li><a href="#">Roxa</a></li>
                                                    <li><a href="#">Techica</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Пункт с выпадающим меню для сноуборда -->
                                <div class="snowboard-nav-item">
                                    <a class="nav-link" href="#">СНОУБОРД</a>
                                    <div class="snowboard-dropdown">
                                        <div class="snowboard-columns">
                                           
                                            <div class="snowboard-column">
                                                <div class="snowboard-header">СНОУБОРДЫ</div>
                                                <ul class="snowboard-list">
                                                    <li><a href="#">Мужские</a></li>
                                                    <li><a href="#">Женские</a></li>
                                                    <li><a href="#">Детские</a></li>
                                                </ul>
                                                <div class="snowboard-header">КРЕПЛЕНИЯ</div>
                                                <ul class="snowboard-list">
                                                    <li><a href="#">Мужские</a></li>
                                                    <li><a href="#">Женские</a></li>
                                                </ul>
                                            </div>
                                            
                                       
                                            <div class="snowboard-column">
                                                <div class="snowboard-header">БОТИНКИ</div>
                                                <ul class="snowboard-list">
                                                    <li><a href="#">Мужские</a></li>
                                                    <li><a href="#">Женские</a></li>
                                                    <li><a href="#">Детские</a></li>
                                                </ul>
                                                <div class="snowboard-header">БАГАЖ</div>
                                                <ul class="snowboard-list">
                                                    <li><a href="#">Чехлы для сноубордов</a></li>
                                                    <li><a href="#">Сумки на колесах</a></li>
                                                </ul>
                                            </div>
                                            
                                         
                                            <div class="snowboard-column">
                                                <div class="snowboard-header">СПЛИТБОРДИНГ</div>
                                                <ul class="snowboard-list">
                                                    <li><a href="#">Сплитборды</a></li>
                                                    <li><a href="#">Аксессуары</a></li>
                                                </ul>
                                                <div class="snowboard-header">ЛАВИННОЕ СНАРЯЖЕНИЕ</div>
                                                <ul class="snowboard-list">
                                                    <li><a href="#">Лавинные рюкзаки</a></li>
                                                    <li><a href="#">Лавинные датчики</a></li>
                                                    <li><a href="#">Лавинные щупы</a></li>
                                                    <li><a href="#">Лавинные лопаты</a></li>
                                                </ul>
                                            </div>
                                            
                                       
                                            <div class="snowboard-column">
                                                <div class="snowboard-header">АКСЕССУАРЫ</div>
                                                <ul class="snowboard-list">
                                                    <li><a href="#">Маски</a></li>
                                                    <li><a href="#">Шлемы</a></li>
                                                    <li><a href="#">Защита тела</a></li>
                                                    <li><a href="#">Рюкзаки</a></li>
                                                    <li><a href="#">Чехлы для досок</a></li>
                                                    <li><a href="#">Аксессуары для сноуборда</a></li>
                                                    <li><a href="#">Перчатки</a></li>
                                                    <li><a href="#">Инструменты для обслуживания</a></li>
                                                    <li><a href="#">Варенки</a></li>
                                                    <li><a href="#">Шапки</a></li>
                                                    <li><a href="#">Банданы</a></li>
                                                    <li><a href="#">Мази для сноубордов</a></li>
                                                    <li><a href="#">Степьки с подогревом</a></li>
                                                </ul>
                                            </div>
                                            
                                     
                                            <div class="snowboard-column">
                                                <div class="snowboard-header">ОДЕЖДА</div>
                                                <ul class="snowboard-list">
                                                    <li><a href="#">Мужская</a></li>
                                                    <li><a href="#">Женская</a></li>
                                                    <li><a href="#">Детская</a></li>
                                                    <li><a href="#">Термобельё</a></li>
                                                    <li><a href="#">Флис</a></li>
                                                    <li><a href="#">Носки</a></li>
                                                </ul>
                                                <div class="snowboard-header">SKI-CEPBIC</div>
                                                <ul class="snowboard-list">
                                                    <li><a href="#">БУТФИТИНГ</a></li>
                                                    <li><a href="#">ВСЁ ДЛЯ ФРИРАЙДА</a></li>
                                                </ul>
                                                <div class="snowboard-header">ПОДАРОЧНЫЕ СЕРТИФИКАТЫ</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <a class="nav-link" href="#">БРЕНДЫ</a>
                            </div>
                        </div>
                        
                        <!-- Действия пользователя -->
                        <div class="nav-actions">
                            <span class="login-text">Вход</span>
                            <button class="btn">
                                <i class="bi bi-cart3"></i>
                            </button>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

        <!-- Секция фильтрации товаров -->
    <div class="container my-4">
        <div class="row">
            <div class="col-12">
                <div class="filters-section" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
                    <h3>Фильтрация товаров</h3>
                    <form method="GET" action="">
                        <div class="filter-group mb-3">
                            <label class="form-label">Цена от:</label>
                            <input type="number" name="price_min" class="form-control" 
                                value="<?= htmlspecialchars($_GET['price_min'] ?? '') ?>">
                        </div>
                        
                        <div class="filter-group mb-3">
                            <label class="form-label">Цена до:</label>
                            <input type="number" name="price_max" class="form-control" 
                                value="<?= htmlspecialchars($_GET['price_max'] ?? '') ?>">
                        </div>
                        
                        <div class="filter-group mb-3">
                            <label class="form-label">Вид товара:</label>
                            <select name="type" class="form-control">
                                <option value="">Выберите вид товара</option>
                                <?php
                                $typesStmt = $pdo->query("SELECT * FROM product_types ORDER BY name");
                                $types = $typesStmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                foreach ($types as $type) {
                                    $selected = (isset($_GET['type']) && $_GET['type'] == $type['id']) ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($type['id']) . "' $selected>" . 
                                        htmlspecialchars($type['name']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="filter-group mb-3">
                            <label class="form-label">Наименование:</label>
                            <input type="text" name="name" class="form-control" 
                                value="<?= htmlspecialchars($_GET['name'] ?? '') ?>" 
                                placeholder="Поиск по названию">
                        </div>
                        
                        <div class="filter-group mb-3">
                            <label class="form-label">Описание:</label>
                            <input type="text" name="description" class="form-control" 
                                value="<?= htmlspecialchars($_GET['description'] ?? '') ?>" 
                                placeholder="Поиск по описанию">
                        </div>
                        
                        <div class="filter-buttons mt-4">
                            <button type="submit" class="btn btn-primary">Применить фильтр</button>
                            <a href="?" class="btn btn-secondary">Сбросить фильтр</a>
                        </div>
                    </form>
                </div>

                <!-- Таблица с товарами -->
                <div class="results-section">
                    <?php if(count($fullList) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="color: #000; font-weight: bold;">Изображение</th>
                                        <th style="color: #000; font-weight: bold;">Наименование</th>
                                        <th style="color: #000; font-weight: bold;">Вид товара</th>
                                        <th style="color: #000; font-weight: bold;">Описание</th>
                                        <th style="color: #000; font-weight: bold;">Стоимость</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($fullList as $item): ?>
                                        <tr>
                                            <td style="color: #6c757d;">
                                                <?php if (!empty($item['img_path'])): ?>
                                                    <img src="inc/catalog_images/<?= htmlspecialchars($item['img_path']) ?>" 
                                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px;" 
                                                        alt="<?= htmlspecialchars($item['name']) ?>"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                                    <div class="text-muted" style="display: none;">Нет фото</div>
                                                <?php else: ?>
                                                    <div class="text-muted">Нет фото</div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="color: #6c757d;">
                                                <strong style="color: #6c757d;"><?= htmlspecialchars($item['name']) ?></strong>
                                            </td>
                                            <td style="color: #6c757d;">
                                                <span style="color: #6c757d;"><?= htmlspecialchars($item['type_name']) ?></span>
                                            </td>
                                            <td style="color: #6c757d;"><?= htmlspecialchars($item['description'] ?: 'Описание отсутствует') ?></td>
                                            <td style="color: #6c757d;">
                                                <strong style="color: #6c757d;"><?= number_format($item['cost'], 0, '', ' ') ?> руб.</strong>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <h4>Товары не найдены</h4>
                            <p>Попробуйте изменить параметры фильтрации</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Хлебные крошки -->
    <div class="breadcrumb-container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Главная</a></li>
                            <li class="breadcrumb-item"><a href="#">Каталог</a></li>
                            <li class="breadcrumb-item"><a href="#">Альпинистское снаряжение</a></li>
                            <li class="breadcrumb-item"><a href="#">Страховочное снаряжение</a></li>
                            <li class="breadcrumb-item"><a href="#">Страховочные системы</a></li>
                            <li class="breadcrumb-item active">Страховочная система С.А.М.Р. Impulse Orange</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Основной контент -->
    <div class="container my-4">
        <div class="row">
            <!-- Левая колонка с изображениями -->
            <div class="col-md-6">
                <div class="row">
                    <div class="col-12">
                        <div class="image-container">
                            <div class="image-gallery">
                                <img src="inc/img/product1.jpg" class="thumbnail-image active" alt="Вид 1" onclick="changeImage(this, 'img/product1.jpg')">
                                <img src="inc/img/product2.jpg" class="thumbnail-image" alt="Вид 2" onclick="changeImage(this, 'img/product2.jpg')">
                                <img src="inc/img/product3.jpg" class="thumbnail-image" alt="Вид 3" onclick="changeImage(this, 'img/product3.jpg')">
                                <img src="inc/img/product4.jpg" class="thumbnail-image" alt="Вид 4" onclick="changeImage(this, 'img/product4.jpg')">
                            </div>
                            
                            <!-- Основное большое изображение -->
                            <div class="flex-grow-1">
                                <img id="main-image" src="inc/img/product1.jpg" class="img-fluid product-image" alt="Страховочная система С.А.М.Р. Impulse Orange">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Описание товара под изображениями -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="product-description">
                            <div class="description-title">О товаре</div>
                            <p>Модель Impulse — лучшая страховочная системы CAMP для скалолазания.</p>
                            <p>Отличительной особенностью стала совершенно новая конструкция пояса, сочетающая в себе перфорированный материал EVA и 3D подкладку. Как результат - система с отличным уровнем комфорта и вентиляции.</p>
                            
                            <span class="show-more" onclick="toggleDescription()">
                                показать еще <i class="bi bi-chevron-down" id="description-chevron"></i>
                            </span>
                            
                            <div class="hidden-text" id="full-description">
                                <p>Ножные обхваты так же не оказались без внимания инженеров. Простая, но очень эффективная конструкция в виде треугольного каркаса обеспечат должный уровень комфорта при срывах и зависаниях. Стальная регулируемая пряжка обратного хода поможет точно отрегулировать пояс.</p>
                                
                                <p>Четыре развесочных петли имеют жёсткий каркас для удобного расположения снаряжения. Сзади расположена пятая петля, куда удобно подстегнуть запасное снаряжение, вторую веревку или мешок с магнезией.</p>
                                
                                <p>• инновационная технология пояса для большего комфорта;<br>
                                • перфорированная EVA подкладка обеспечивает превосходную вентиляцию;<br>
                                • стальная пряжка doubleback на поясе;<br>
                                • нерегулируемые ножные обхваты;<br>
                                • конструкция ножных обхватов DeltaFrame повышает комфорт при зависаниях;<br>
                                • 4 жёсткие петли для снаряжения;<br>
                                • силовая петля сзади для вспомогательного снаряжения;<br>
                                • вес 355 г для размера М;<br>
                                • обхват пояса, см: XS 62-72, S 69-79, M 76-86, L 83-93;<br>
                                • обхват ножных ремней, см: XS 48-52, S 52-56, M 56-60, L 60-64.</p>
                                
                                <span class="show-more" onclick="toggleDescription()">
                                    скрыть <i class="bi bi-chevron-up"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Характеристики товара -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="characteristics-section">
                            <div class="description-title">Характеристики</div>
                            
                            <table class="characteristics-table">
                                <tr>
                                    <td>Артикул</td>
                                    <td>2936</td>
                                </tr>
                                <tr>
                                    <td>Вез (кг)</td>
                                    <td>0,355</td>
                                </tr>
                                <tr>
                                    <td>Количество пряжек</td>
                                    <td>1</td>
                                </tr>
                            </table>
                            
                            <span class="show-more" onclick="toggleCharacteristics()">
                                все характеристики <i class="bi bi-chevron-down" id="characteristics-chevron"></i>
                            </span>
                            
                            <div class="hidden-text" id="full-characteristics">
                                <table class="characteristics-table">
                                    <tr>
                                        <td>Слоты под кэритулы</td>
                                        <td>Нет</td>
                                    </tr>
                                    <tr>
                                        <td>Тип страховочной системы</td>
                                        <td>Нижняя</td>
                                    </tr>
                                    <tr>
                                        <td>Сезон</td>
                                        <td>23</td>
                                    </tr>
                                    <tr>
                                        <td>Пол</td>
                                        <td>Унисекс</td>
                                    </tr>
                                </table>
                                
                                <span class="show-more" onclick="toggleCharacteristics()">
                                    скрыть <i class="bi bi-chevron-up"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Новая секция с информацией о наличии в магазине -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="availability-section">
                            <img src="inc/img/store-image.jpg" alt="Магазин Спорт-Марафон в Москве" class="store-image">
                            <div class="availability-content">
                                <div class="availability-title">Все товары есть в наличии в магазине в Москве</div>
                                <div class="availability-text">
                                    Мы работаем ежедневно с 10 до 24. Для вас более 400 мировых брендов, профессиональные консультанты, просторные примерочные и даже кафе. Наш интернет-магазин доставляет заказы в любую точку России и в другие страны.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Секция "Способы доставки" -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="delivery-section">
                            <div class="section-title">Способы доставки</div>
                            
                            <div class="subsection-title">Доставка транспортной компанией</div>
                            <div class="delivery-options">
                                <img src="img/yandex-icon.svg" alt="Яндекс Доставка" class="delivery-icon">
                                <div class="delivery-companies">СДЭК · Почта России · Яндекс Доставка</div>
                            </div>
                            
                            <div class="subsection-title">Доставка курьером по Москве</div>
                            <p>Мы доставляем заказы в течение 1-2 дней, с 10 до 22, интервал согласовывается с менеджером интернет-магазина при подтверждении заказа.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Секция "Возврат" -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="return-section">
                            <div class="subsection-title">Возврат</div>
                            <p>В течение 14 дней можно вернуть товар, если он не подошел.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Секция "О бренде" -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="brand-section large-margin">
                            <div class="section-title">О бренде</div>
                            <p><span class="brand-link" onclick="showBrandInfo()">C.A.M.P.</span></p>
                            <p>Компания C.A.M.P. основана в 1889 году в маленьком городке Премана на севере Италии. Является одной из старейших компаний по производству снаряжения для самых разных видов активностей, связанных с деятельностью на высоте: альпинизм, туризм, скалолазание, промышленный альпинизм, трейл-раннинг и мультиспорт. Продукция CAMP, CAMP Safety и CASSIN производится на 9-ти фабриках в Европе, Азии и Африке. 80% производится на экспорт. 20% всех сотрудников работают в отделе исследования и разработок, чем обеспечивается большое количество собственных патентов и изобретений. Основная специализация – создание самых функциональных, легких и технологичных образцов снаряжения.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Правая колонка с информацией о товаре -->
            <div class="col-md-6">
                <div class="row">
                    <div class="col-12">
                        <img src="inc/img/camp-logo.png" alt="C.A.M.P." class="camp-logo">
                        <h1 class="product-title">СТРАХОВОЧНАЯ СИСТЕМА C.A.M.P. IMPULSE ORANGE</h1>
                        <div class="mb-4">
                            <span class="text-muted">Артикул: 2936</span>
                        </div>
                        <h4><strong>К сожалению, данный товар закончился. Давайте подберём альтернативный вариант в этой же <span class="category-link" onclick="showCategory()">категории товаров</span>.</strong></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Карусель похожих товаров -->
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="product-carousel">
                    <h3 class="carousel-title">Похожие товары</h3>
                    
                    <div id="similarProductsCarousel" class="carousel slide" data-bs-ride="carousel">
                        <!-- Индикаторы -->
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#similarProductsCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#similarProductsCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        </div>
                        
                        <!-- Слайды -->
                        <div class="carousel-inner">
                            <!-- Первый слайд -->
                            <div class="carousel-item active">
                                <div class="row">
                                    
                                    <div class="col-md-3 mb-4">
                                        <div class="product-card">
                                            <div class="product-img">
                                                <img src="inc/img/6200.jpg" alt="Страховочная система СА.М.Р. Energy Blue">
                                            </div>
                                            <div class="product-info">
                                                <div class="product-price">6 200 ₽</div>
                                                <div class="product-brand">САМ.Р.</div>
                                                <div class="product-name">Страховочная система СА.М.Р. Energy Blue</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="col-md-3 mb-4">
                                        <div class="product-card">
                                            <div class="product-img">
                                                <img src="inc/img/6900.jpg" alt="Страховочная система С.А.М.Р. Energy CR 3 Grey">
                                            </div>
                                            <div class="product-info">
                                                <div class="product-price">6 900 ₽</div>
                                                <div class="product-brand">СА.М.Р.</div>
                                                <div class="product-name">Страховочная система С.А.М.Р. Energy CR 3 Grey</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                  
                                    <div class="col-md-3 mb-4">
                                        <div class="product-card">
                                            <div class="product-img">
                                                <img src="inc/img/10990.jpg" alt="Страховочная система Mammut Togir 2.0 3 Slide Marine">
                                            </div>
                                            <div class="product-info">
                                                <div class="product-price">10 990 ₽</div>
                                                <div class="product-brand">Mammut</div>
                                                <div class="product-name">Страховочная система Mammut Togir 2.0 3 Slide Marine</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                   
                                    <div class="col-md-3 mb-4">
                                        <div class="product-card">
                                            <div class="product-img">
                                                <img src="inc/img/8940.jpeg" alt="Страховочная система детская Petzl Macchu Blue">
                                            </div>
                                            <div class="product-info">
                                                <div class="product-price">8 940 ₽</div>
                                                <div class="product-brand">Petzl</div>
                                                <div class="product-name">Страховочная система детская Petzl Macchu Blue</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            
                            <div class="carousel-item">
                                <div class="row">
                                    
                                    <div class="col-md-3 mb-4">
                                        <div class="product-card">
                                            <div class="product-img">
                                                <img src="inc/img/12670.png" alt="Страховочная система женская Petzl Selena Jade Green">
                                            </div>
                                            <div class="product-info">
                                                <div class="product-price">12 670 ₽</div>
                                                <div class="product-brand">Petzl</div>
                                                <div class="product-name">Страховочная система женская Petzl Selena Jade Green</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                  
                                    <div class="col-md-3 mb-4">
                                        <div class="product-card">
                                            <div class="product-img">
                                                <img src="inc/img/17140.png" alt="Страховочная система Petzl Aquila Black">
                                            </div>
                                            <div class="product-info">
                                                <div class="product-price">17 140 ₽</div>
                                                <div class="product-brand">Petzl</div>
                                                <div class="product-name">Страховочная система Petzl Altitude White/Torquiose</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                 
                                    <div class="col-md-3 mb-4">
                                        <div class="product-card">
                                            <div class="product-img">
                                                <img src="inc/img/7450.jpg" alt="Страховочная система C.A.M.P. Alp CR">
                                            </div>
                                            <div class="product-info">
                                                <div class="product-price">7 450 ₽</div>
                                                <div class="product-brand">Petzl</div>
                                                <div class="product-name">Страховочная система C.A.M.P. Alp CR</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                
                                    <div class="col-md-3 mb-4">
                                        <div class="product-card">
                                            <div class="product-img">
                                                <img src="inc/img/8290.png" alt="Страховочная система Singing Rock Garnet Spruce Blue">
                                            </div>
                                            <div class="product-info">
                                                <div class="product-price">8 290 ₽</div>
                                                <div class="product-brand">C.A.M.P.</div>
                                                <div class="product-name">Страховочная система Singing Rock Garnet Spruce Blue</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Кнопки навигации -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#similarProductsCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Предыдущий</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#similarProductsCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Следующий</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showCategory() {
            window.location.href = '#категория-товаров';
            alert('Переход в категорию "Страховочные системы"');
        }
        
        function showBrandInfo() {
            alert('Переход на страницу бренда C.A.M.P.');
        }
        
        function changeImage(thumb, mainSrc) {
            document.getElementById('main-image').src = mainSrc;
            
            document.querySelectorAll('.thumbnail-image').forEach(img => {
                img.classList.remove('active');
            });
            
            thumb.classList.add('active');
        }
        
        function toggleDescription() {
            const fullDescription = document.getElementById('full-description');
            const chevron = document.getElementById('description-chevron');
            
            if (fullDescription.style.display === 'none' || fullDescription.style.display === '') {
                fullDescription.style.display = 'block';
                chevron.classList.remove('bi-chevron-down');
                chevron.classList.add('bi-chevron-up');
            } else {
                fullDescription.style.display = 'none';
                chevron.classList.remove('bi-chevron-up');
                chevron.classList.add('bi-chevron-down');
            }
        }
        
        function toggleCharacteristics() {
            const fullCharacteristics = document.getElementById('full-characteristics');
            const chevron = document.getElementById('characteristics-chevron');
            
            if (fullCharacteristics.style.display === 'none' || fullCharacteristics.style.display === '') {
                fullCharacteristics.style.display = 'block';
                chevron.classList.remove('bi-chevron-down');
                chevron.classList.add('bi-chevron-up');
            } else {
                fullCharacteristics.style.display = 'none';
                chevron.classList.remove('bi-chevron-up');
                chevron.classList.add('bi-chevron-down');
            }
        }
        
        // Инициализация карусели
        const myCarousel = document.getElementById('similarProductsCarousel');
        const carousel = new bootstrap.Carousel(myCarousel, {
            interval: 4000,
            wrap: true,
            touch: true
        });
    </script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>