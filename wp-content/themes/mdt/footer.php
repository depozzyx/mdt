<?php /**
 * Default Footer Template
 *
 */
?>
</div>
</div>
<footer>
    <div class="container d-flex align-items-start">
        <div class="footer__left wow fadeInUpDes" data-wow-offset="0" data-wow-delay="0.1s">
            <div class="logo__box d-flex">
                <a href="<?php the_permalink(lang_page_original_id(9)) ?>" class="logo">
                    <svg viewBox="0 0 3362 1179" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1201.41 0.854968V1178.71H901.897V544.349L627.04 927.218C627.04 927.218 612.43 943.895 603.692 943.895C594.955 943.895 580.345 927.218 580.345 927.218L301.193 546.031V1178.71H0V0.854968H129.53L600.704 503.965L1069.08 0L1201.41 0.854968Z" fill="url(#mdt-logo-grad-footer)"/>
                        <path d="M1884.89 0.854968C2047.54 0.854968 2183.28 57.5039 2292.09 170.802C2402.02 282.978 2427.15 422.638 2427.15 589.78C2427.15 756.923 2402.02 897.143 2292.09 1010.44C2183.28 1122.62 2047.54 1178.71 1884.89 1178.71H1405.34V0.854968H1884.89ZM1884.89 887.608C1966.78 887.608 2016.81 865.272 2068.41 811.427C2120.01 756.461 2136.74 679.521 2136.74 589.78C2136.74 500.039 2120.01 425.393 2068.41 371.548C2016.81 316.582 1966.78 291.952 1884.89 291.952H1714.94V887.608H1884.89Z" fill="url(#mdt-logo-grad-footer)"/>
                        <path d="M3362 0.854968V291.952H3070.9V1178.71H2769.71V291.952H2478.61V0.854968H3362Z" fill="url(#mdt-logo-grad-footer)"/>
                        <defs>
                            <linearGradient id="mdt-logo-grad-footer" x1="-237.748" y1="-132.391" x2="2125.8" y2="2276.4" gradientUnits="userSpaceOnUse">
                                <stop offset="0" stop-color="#520000"/>
                                <stop offset="0.18" stop-color="#AB0000"/>
                                <stop offset="0.315" stop-color="#550000"/>
                                <stop offset="0.491919" stop-color="#CD0000"/>
                                <stop offset="0.615" stop-color="#950000"/>
                                <stop offset="0.785" stop-color="#5D0505"/>
                                <stop offset="0.955" stop-color="#FF0000"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </a>
            </div>
            <div class="footer__nav">
                <?php echo do_shortcode('[do_widget id=nav_menu-2]'); ?>
            </div>
        </div>
        <div class="footer__main d-flex flex-wrap align-items-start wow fadeInUpDes" data-wow-offset="0" data-wow-delay="0.2s">
            <div class="footer__col footer__col-1">
                <div class="footer__col-label">
                    <?php _e('Адреса', 'mdt'); ?>
                </div>
                <div class="footer__col-content">
                  <?php the_field('ct__address', lang_page_original_id(79)) ?>
                </div>
                <div class="actions__wrap d-flex">
                    <a href="<?php the_field('ct__gmaps', lang_page_original_id(79)) ?>" target="_blank" class="link__custom link__custom-small" rel="nofollow">
                      <?php _e('Відкрити на карті', 'mdt'); ?>
                    </a>
                </div>
            </div>
            <div class="footer__col footer__col-2">
                <div class="footer__col-label">
                    <?php _e('Телефони', 'mdt'); ?>
                </div>
                <div class="footer__col-content">
                    <p>
                        <a href="tel:<?php echo formatPhone(get_field('ct__ph-1', 79)) ?>"><?php the_field('ct__ph-1', 79) ?></a>
                    </p>
                    <p>
                        <a href="tel:<?php echo formatPhone(get_field('ct__ph-2', 79)) ?>"><?php the_field('ct__ph-2', 79) ?></a>
                        <?php $ph_label = get_field('ct__ph-2-label', lang_page_original_id(79)); if($ph_label): ?><br><?php echo esc_html($ph_label); ?><?php endif; ?>
                    </p>
                </div>
            </div>
            <div class="footer__col footer__col-3">
                <div class="footer__col-label">
                    <?php _e('Напишіть нам', 'mdt'); ?>
                </div>
                <div class="footer__col-content">
                    <a href="mailto:<?php the_field('ct__email', 79) ?>"><?php the_field('ct__email', 79) ?></a>
                </div>
            </div>
            <div class="footer__col footer__col-1">
                <div class="footer__col-label">
                    <?php _e('Час роботи', 'mdt'); ?>
                </div>
                <div class="footer__col-content">
                  <?php the_field('ct__worktime', lang_page_original_id(79)) ?>
                </div>
            </div>
            <div class="footer__col footer__col-2">
                <div class="footer__col-label">
                    <?php _e('Соц. мережі', 'mdt'); ?>
                </div>
                <div class="promo__social">
                    <ul>
                      <?php if(get_field('ct__facebook', 79)): ?>
                          <li>
                              <a href="<?php the_field('ct__facebook', 79); ?>" target="_blank" rel="nofollow">Facebook</a>
                          </li>
                      <?php endif; ?>
                      <?php if(get_field('ct__instagram', 79)): ?>
                          <li>
                              <a href="<?php the_field('ct__instagram', 79); ?>" target="_blank" rel="nofollow">Instagram</a>
                          </li>
                      <?php endif; ?>
                      <?php if(get_field('ct__linkedin', 79)): ?>
                          <li>
                              <a href="<?php the_field('ct__linkedin', 79); ?>" target="_blank" rel="nofollow">LinkedIn</a>
                          </li>
                      <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="footer__col footer__col-3 d-flex">
                <a href="<?php the_permalink(lang_page_original_id(79)); ?>" class="btn__border d-flex align-items-center justify-content-center">
                    <?php echo get_the_title(lang_page_original_id(79)); ?>
                </a>
            </div>
            
            <div class="scroll__up-wrap hidden-md-down">
                <a href="#wrapper" class="scroll">
                    <div class="scroll__up-circle d-flex align-items-center justify-content-center">
                        <svg viewBox="0 0 11 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1.2971 7.00024L5.5 2.79734L9.7029 7.00024L11 5.70319L5.5 0.20319L-1.13392e-07 5.70319L1.2971 7.00024Z" fill="white"/>
                        </svg>
                    </div>
                    <span><?php _e('Вгору', 'mdt'); ?></span>
                </a>
            </div>
            <div class="footer__bottom d-flex align-items-start">
                <div class="footer__col footer__col-1 hidden-md-down">
                    <div class="rights">
                        © <?php echo date('Y') ?> MDT
                    </div>
                </div>
                <div class="footer__col footer__col-2">
                    <div class="footer__col-content">
                        <a href="<?php echo get_permalink(lang_page_original_id(6516)) ?>"><?php echo get_the_title(lang_page_original_id(6516)) ?></a>
                    </div>
                </div>
                <div class="footer__col footer__col-3">
                    <div class="made">
                        Developed by <a target="_blank" rel="noopener" href="https://lvl1dev.com/"><img class="made__logo skip-lazy" src="<?php echo get_template_directory_uri(); ?>/assets/static/img/lvl1dev-logo-light.svg" width="104" height="26" alt=""><span class="made__name">LVL1DEV</span></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="rights hidden-md-up">
            © <?php echo date('Y') ?> MDT
        </div>
    </div>
    <?php if (strpos($_SERVER['REQUEST_URI'], '/ru/') !== false) { ?>
    <div class="container"><!--footers_block--></div>
<?php } ?>
</footer>
<div class="footer__extra">
    <div class="container d-flex flex-wrap">
        <div class="footer__extra-col">
            <div class="footer__extra-title"><?php _e('Категорії', 'mdt'); ?></div>
            <ul>
                <?php foreach (mdt_top_level_categories() as $mdt_all_cat): ?>
                    <li><a href="<?php the_permalink($mdt_all_cat); ?>"><?php echo get_the_title($mdt_all_cat); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php $mdt_extra_misc = array(); ?>
        <?php foreach (mdt_top_level_categories() as $mdt_top_cat): ?>
            <?php $mdt_top_children = mdt_category_children($mdt_top_cat->ID); ?>
            <?php if (empty($mdt_top_children)): $mdt_extra_misc[] = $mdt_top_cat; continue; endif; ?>
            <div class="footer__extra-col">
                <div class="footer__extra-title"><?php echo get_the_title($mdt_top_cat); ?></div>
                <ul>
                    <?php foreach ($mdt_top_children as $mdt_top_child): ?>
                        <li><a href="<?php the_permalink($mdt_top_child); ?>"><?php echo get_the_title($mdt_top_child); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
        <?php if (!empty($mdt_extra_misc)): ?>
            <div class="footer__extra-col">
                <div class="footer__extra-title"><?php _e('Інші товари', 'mdt'); ?></div>
                <ul>
                    <?php foreach ($mdt_extra_misc as $mdt_misc_cat): ?>
                        <li><a href="<?php the_permalink($mdt_misc_cat); ?>"><?php echo get_the_title($mdt_misc_cat); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="hidden">
    <div id="thanks-modal" class="modal__custom modal__custom-thanks">
        <a href="#" class="modal__close">
            <svg viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="18.084" y="17.3779" width="1" height="24.5355" transform="rotate(135 18.084 17.3779)" fill="white"/>
                <rect x="0.734375" y="18.0845" width="1" height="24.5355" transform="rotate(-135 0.734375 18.0845)" fill="white"/>
            </svg>
        </a>
        <div class="modal__content">
            <div class="modal__custom-header">
                <div class="modal__custom-title"><?php the_field('th__title', 'option') ?></div>
                <div class="modal__custom-subtitle"><?php the_field('th__subtitle', 'option') ?></div>
            </div>
        </div>
    </div>
    <div class="modal__custom" id="order-modal">
        <a href="#" class="modal__close">
            <svg viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="18.084" y="17.3779" width="1" height="24.5355" transform="rotate(135 18.084 17.3779)" fill="white"/>
                <rect x="0.734375" y="18.0845" width="1" height="24.5355" transform="rotate(-135 0.734375 18.0845)" fill="white"/>
            </svg>
        </a>
        <div class="modal__custom-header">
            <div class="modal__custom-title"></div>
        </div>
        <div class="modal__form">
            <?php echo do_shortcode('[contact-form-7 id="' . mdt_cf7_id(6498, 6502) . '"]'); ?>
        </div>
    </div>
</div>
<script src="<?php echo get_template_directory_uri();?>/assets/dist/main.js"></script>
<script src="<?php echo get_template_directory_uri();?>/assets/dist/jquery.maskedinput.min.js"></script>
<script src="<?php echo get_template_directory_uri();?>/assets/static/js/steps-hover.js"></script>
<script type="text/javascript">
    jQuery(document).ready(function() {
        jQuery(".wpcf7-tel").mask("+380 (99) 999-99-99");
    });
</script>
<?php wp_footer(); ?>
</body>
</html>
