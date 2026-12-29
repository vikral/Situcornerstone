<?php
$fields = array(
    'name'    => 'Name',
    'email'   => 'Email',
    'phone'   => 'Phone',
    'subject' => 'Subject',
    'message' => 'Comment or Message',
);
$types = array( 'email' => 'email', 'phone' => 'tel' );
$status = $_GET['contact'] ?? '';
?>
<form method="post" action="<?= esc_url( admin_url( 'admin-post.php' ) ) ?>">
    <input type="hidden" name="action" value="situ_contact">
    <?php situ_form_guard( 'situ_contact' ); ?>
    <?php if ( 'received' === $status ) : ?>
        <p role="status">Thank you. Your message has been received.</p>
    <?php elseif ( 'error' === $status ) : ?>
        <p role="alert">Please check your details and try again.</p>
    <?php endif; ?>
    <?php foreach ( $fields as $field => $label ) : ?>
        <div class="wpforms-field">
            <label for="contact-<?= esc_attr( $field ) ?>">
                <?= esc_html( $label ) ?> <span class="wpforms-required-label">*</span>
            </label>
            <?php if ( 'message' === $field ) : ?>
                <textarea id="contact-message" name="message" rows="3" required></textarea>
            <?php else : ?>
                <input id="contact-<?= esc_attr( $field ) ?>" name="<?= esc_attr( $field ) ?>"
                       type="<?= esc_attr( $types[$field] ?? 'text' ) ?>" required>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <div class="wpforms-submit-container">
        <button type="submit" class="wpforms-submit">Submit</button>
    </div>
</form>
