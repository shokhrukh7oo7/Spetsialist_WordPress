<?php
/*
    Template name: Платежи
*/
get_header();
?>

<?php
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

if ($course_id) {
    // Устанавливаем глобальный $post, чтобы ACF знал, откуда брать данные
    $post = get_post($course_id);
    setup_postdata($post);
}
?>

<main>
    <section>
        <div class="payment-bg">
            <div class="container">
                <div class="payment-wrapper">
                    <div class="payment-left">
                        <div class="payment-top">
                            <div class="payment-top-item">
                                <h3>Детали покупки</h3>
                                <div class="payment-top-item-image-wrapper">
                                    <img src="<?= get_template_directory_uri() . '/assets/images/courses/course-1.png' ?>"
                                        alt="img" />
                                    <div class="payment-top-item-title-wrapper">
                                        <p>Туроператор TURBO IN</p>
                                        <span>1,390,000 сум</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="payment-bottom">
                            <div class="payment-bottom-item">
                                <h3>Данные о покупателе</h3>
                                <form>
                                    <div class="form-item">
                                        <input type="text" class="form-control" placeholder="Фамилия*" required />
                                    </div>
                                    <div class="form-item">
                                        <input type="text" class="form-control" placeholder="Имя*" required />
                                    </div>
                                    <div class="form-item">
                                        <input type="tel" class="form-control" placeholder="Номер телефона*" required />
                                    </div>
                                    <div class="form-item">
                                        <input type="tel" class="form-control"
                                            placeholder="Дополнительный номер телефона" required />
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="payment-right">
                        <div class="price">
                            <div class="payment-right-info">
                                <h5>Оплатить за курс</h5>

                                <div class="price-info">
                                    <div class="item">
                                        <p>Стоимость</p>
                                        <span>1,390,000 сум</span>
                                    </div>
                                    <div class="item">
                                        <p>Аванс</p>
                                        <span>500,000 сум</span>
                                    </div>
                                    <div class="item">
                                        <span>Итого</span>
                                        <span>500,000 сум</span>
                                    </div>
                                </div>
                            </div>

                            <button class="btn" href="#" disabled>Забронировать</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
if ($course_id) {
    wp_reset_postdata();
}
?>

<?php
get_footer();
?>