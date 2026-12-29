<div class="popup">
    <button class="button" type="button" aria-expanded="false"><?= esc_html( situ_field( "read_more" ) ) ?></button>
    <span class="popuptext">
        <button type="button" class="close" aria-label="Close">×</button>
        <h4><?= esc_html( situ_field( "popup_title" ) ) ?></h4>
        <p class="para"><?= esc_html( situ_field( "popup_text" ) ) ?></p>
        <?php if ( situ_field( "popup_page" ) ) : ?>
            <a class="btn45" href="<?= esc_url( get_permalink( situ_field( "popup_page" ) ) ) ?>"><?= esc_html( situ_field( "popup_button" ) ) ?></a>
        <?php endif; ?>
    </span>
</div>
