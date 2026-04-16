<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">
<!-- ПРЕИМУЩЕСТВА -->
<section class="advantages" id="home">
    <div class="content">
        <h2>Преимущества</h2>
        <div class="advantages-container">
            <div class="advantage">
                <img src="images/images icon2.jpg" alt="Натуральные продукты">
                <p>Только натуральные продукты</p>
            </div>
            <div class="advantage">
                <img src="images/images icon.jpg" alt="Без консервантов">
                <p>Без консервантов, срок 48 ч</p>
            </div>
            <div class="advantage">
                <img src="images/images icon3.jpg" alt="Индивидуальный дизайн">
                <p>Индивидуальный дизайн</p>
            </div>
            <div class="advantage">
                <img src="images/images icon3.jpg" alt="Разнообразие вкусов">
                <p>Разнообразие вкусов в одном торте</p>
            </div>
        </div>
    </div>
</section>

<!-- О КОМПАНИИ -->
<section class="about">
    <div class="content">
        <h2>О компании</h2>
        <p>Меня зовут Екатерина — я профессиональный кондитер. Готовлю для вас торты из натуральных ингредиентов с душой и любовью.</p>
    </div>
</section>

<!-- ВЫБОР ТОРТА -->
<section class="select">
    <div class="content">
        <h2>Выберите свой идеальный торт</h2>
        <div class="select__cakes">
            <div class="select__cake">
                <img src="images/select-cake-1.jpg" alt="Выбрать готовый торт">
                <a href="cakes.html">ВЫБРАТЬ ГОТОВЫЙ</a>
            </div>
            <div class="select__cake">
                <img src="images/select-cake-2.jpg" alt="Заказать свой торт">
                <a href="#feedback">ЗАКАЗАТЬ СВОЙ</a>
            </div>
        </div>
    </div>
</section>

<!-- ОТЗЫВЫ -->
<section class="reviews">
    <div class="content">
        <h2>Отзывы наших клиентов</h2>
        <div class="reviews-block">
            <div class="review">
                <img src="images/select-cake-2.jpg" alt="Фото клиента Анна">
                <div class="review__text">Вкуснейший торт! Нежнейший бисквит и натуральный крем — восторг!</div>
            </div>
            <div class="review">
                <img src="images/review-2.jpg" alt="Фото клиента Михаил">
                <div class="review__text">Очень красиво и натурально! Дети были в восторге от дизайна.</div>
            </div>
            <div class="review">
                <img src="images/review-3.jpg" alt="Фото клиента Елена">
                <div class="review__text">Все гости были в восторге! Спасибо Екатерине за шедевр.</div>
            </div>
        </div>
    </div>
</section>

<!-- КОНТАКТЫ + ФОРМА -->
<section class="contacts" id="feedback">
    <div class="content">
        <h2>Свяжитесь с нами</h2>
        <a href="tel:+72223332255" class="button">Позвонить</a>

        <form id="orderForm" class="feedback-form">
            <div class="form_contact">
                <div class="form-group">
                    <label>Ваше имя</label>
                    <input type="text" name="username" placeholder="Например, Анна" required>
                </div>
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="tel" name="tel-number" id="tel-number" placeholder="89041041706" required>
                </div>
            </div>
            <div class="form_download">
                <p><strong>ЕСТЬ ФОТО ПРИМЕРА?</strong></p>
                <div class="form-group">
                    <label for="download">ЗАГРУЖАЙ ЗДЕСЬ</label>
                    <input type="file" id="download" name="download" accept=".png, .jpg, .jpeg">
                </div>
            </div>
            <div class="form_submit">
                <div class="checkbox-group">
                    <input type="checkbox" name="personal" id="personal" required>
                    <label for="personal">Я СОГЛАСЕН НА ОБРАБОТКУ ПЕРСОНАЛЬНЫХ ДАННЫХ</label>
                </div>
                <div class="form-submit-btn">
                    <button type="submit">Пообщаться</button>
                </div>
            </div>
        </form>

        <div class="thankyou-message" id="thankyouBlock">
            <h2>СПАСИБО ЗА ОБРАЩЕНИЕ!</h2>
            <h3>МЫ СВЯЖЕМСЯ С ВАМИ В БЛИЖАЙШЕЕ ВРЕМЯ!</h3>
            <a href="#" class="home-link" id="backToFormBtn">Вернуться на главную</a>
        </div>
    </div>
</section>

<!-- НАЧИНКИ -->
<section id="filling">
    <div class="content">
        <h2>Наши начинки</h2>
        <div class="fillings-grid">
            <figure><img src="images/fillings berry.jpg" alt="Ягодная"><figcaption>Ягодный</figcaption></figure>
            <figure><img src="images/fillings caramel.jpg" alt="Карамельная"><figcaption>Карамельный</figcaption></figure>
            <figure><img src="images/fillings chocolate.jpg" alt="Шоколадная"><figcaption>Шоколадный</figcaption></figure>
            <figure><img src="images/fillings citric.jpg" alt="Лимонная"><figcaption>Лимонный</figcaption></figure>
            <figure><img src="images/fillings coconut.jpg" alt="Кокосовая"><figcaption>Кокосовый</figcaption></figure>
            <figure><img src="images/fillings coffee.jpg" alt="Кофейная"><figcaption>Кофейный</figcaption></figure>
            <figure><img src="images/fillings fruit.jpg" alt="Фруктовая"><figcaption>Фруктовый</figcaption></figure>
            <figure><img src="images/fillings honey.jpg" alt="Медовая"><figcaption>Медовый</figcaption></figure>
            <figure><img src="images/fillings mint.jpg" alt="Мятная"><figcaption>Мятный</figcaption></figure>
            <figure><img src="images/fillings pistachio.jpg" alt="Фисташковая"><figcaption>Фисташковый</figcaption></figure>
            <figure><img src="images/fillings walnut.jpg" alt="Ореховая"><figcaption>Грецкий орех</figcaption></figure>
            <figure><img src="images/fillings yoghurt.jpg" alt="Йогуртовая"><figcaption>Йогуртовый</figcaption></figure>
        </div>
        <a href="#cakes" class="button">Выбрать торт</a>
    </div>
</section>

<!-- ФИРМЕННЫЕ ТОРТЫ -->
<section class="cakes" id="cakes">
    <div class="content">
        <h2>Наши фирменные торты</h2>
        <div class="cakes-container">
            <div class="cake">
                <div class="cake_descript">
                    <h3>Нежный бархат</h3>
                    <p>Бархатный бисквит с маскарпоне и ягодным кули.</p>
                </div>
                <div class="cake_buy">
                    <ul>
                        <li>Бархатный бисквит</li>
                        <li>Сливочный сыр</li>
                        <li>Ягодное кули</li>
                    </ul>
                    <img src="images/gentle-velvet.jpg" alt="Торт Нежный бархат">
                    <a href="#feedback">Заказать</a>
                </div>
            </div>
            <div class="cake">
                <div class="cake_descript">
                    <h3>Изумруд</h3>
                    <p>Фисташковый торт с шоколадным ганашем и малиновым конфи.</p>
                </div>
                <div class="cake_buy">
                    <ul>
                        <li>Фисташковый бисквит</li>
                        <li>Белый шоколад</li>
                        <li>Малиновое конфи</li>
                    </ul>
                    <img src="images/emerald.jpg" alt="Торт Изумруд">
                    <a href="#feedback">Заказать</a>
                </div>
            </div>
            <div class="cake">
                <div class="cake_descript">
                    <h3>Птичье молоко</h3>
                    <p>Классическое суфле на агар-агаре, тонкий бисквит.</p>
                </div>
                <div class="cake_buy">
                    <ul>
                        <li>Нежное суфле</li>
                        <li>Ванильный бисквит</li>
                        <li>Темный шоколад</li>
                    </ul>
                    <img src="images/emerald.jpg" alt="Торт Птичье молоко">
                    <a href="#feedback">Заказать</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ДОСТАВКА -->
<section id="delivery">
    <div class="content">
        <h2>Доставка</h2>
        <p>Доставка осуществляется аккуратно и вовремя. Курьер свяжется с вами за час.</p>
        <table>
            <tr><th>Район</th><th>Бесплатно</th><th>Платно</th></tr>
            <tr><td>Центральный</td><td>от 1000 руб</td><td>300 руб</td></tr>
            <tr><td>Северный</td><td>от 1500 руб</td><td>400 руб</td></tr>
            <tr><td>Южный</td><td>от 1200 руб</td><td>350 руб</td></tr>
        </table>
    </div>
</section>

<?php include 'footer.php'; ?>
