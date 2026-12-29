<?php
add_action( 'acf/init', function () {
    $groups = array(
        'home' => array(
            'title' => 'Homepage sections',
            'rule' => array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ),
            'fields' => array(
                'overview' => array( 'Homepage', 'tab' ),
                'featured_services' => array( 'Featured services', 'relationship' ),
                'service_areas' => array( 'Service areas', 'relationship' ),
                'services_heading' => array( 'Service areas heading', 'text' ),
                'projects_heading' => array( 'Projects heading', 'text' ),
                'about' => array( 'About us', 'tab' ),
                'about_heading' => array( 'About heading', 'text' ),
                'about_text' => array( 'About text', 'textarea' ),
                'about_image' => array( 'About photo', 'image' ),
                'about_page' => array( 'About page', 'post_object' ),
                'experience' => array( 'Experience', 'tab' ),
                'experience_heading' => array( 'Experience heading', 'text' ),
                'experience_image' => array( 'Experience photo', 'image' ),
                'expert_title' => array( 'First benefit', 'text' ),
                'expert_image' => array( 'First icon', 'image' ),
                'results_title' => array( 'Second benefit', 'text' ),
                'results_image' => array( 'Second icon', 'image' ),
                'contact' => array( 'Contact and footer', 'tab' ),
                'contact_heading' => array( 'Contact heading', 'text' ),
                'office_email' => array( 'Email', 'email' ),
                'office_phone' => array( 'UK phone', 'text' ),
                'office_address' => array( 'UK address', 'text' ),
                'ghana_phone' => array( 'Ghana phone', 'text' ),
                'ghana_address' => array( 'Ghana address', 'text' ),
                'uk_flag' => array( 'UK flag', 'image' ),
                'ghana_flag' => array( 'Ghana flag', 'image' ),
                'footer_text' => array( 'Footer description', 'text' ),
                'copyright_text' => array( 'Copyright', 'text' ),
                'credit' => array( 'Footer credit', 'text' ),
                'facebook' => array( 'Facebook', 'url' ),
                'whatsapp' => array( 'WhatsApp', 'url' ),
                'youtube' => array( 'YouTube', 'url' ),
                'instagram' => array( 'Instagram', 'url' ),
                'navigation' => array( 'Navigation', 'tab' ),
                'read_more' => array( 'Read more label', 'text' ),
            ),
        ),
        'slide' => array(
            'title' => 'Slide link',
            'rule' => array( 'param' => 'post_type', 'operator' => '==', 'value' => 'situ_slide' ),
            'fields' => array( 'slide_page' => array( 'Destination page', 'post_object' ) ),
        ),
        'service' => array(
            'title' => 'Homepage service card',
            'rule' => array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
            'fields' => array(
                'card_photo' => array( 'Featured card background', 'image' ),
                'card_icon' => array( 'Featured card icon', 'image' ),
                'card_symbol' => array( 'Font Awesome icon name', 'text' ),
            ),
        ),
    );
    foreach ( $groups as $key => $group ) {
        $fields = array();
        foreach ( $group['fields'] as $name => $definition ) {
            list( $label, $type ) = $definition;
            $field = compact( 'label', 'type', 'name' );
            $field['key'] = 'field_situ_' . $name;
            if ( in_array( $type, array( 'post_object', 'relationship' ), true ) ) {
                $field['post_type'] = array( 'page' );
                $field['return_format'] = 'id';
            }
            if ( 'image' === $type ) {
                $field['return_format'] = 'id';
                $field['preview_size'] = 'medium';
            }
            if ( 'featured_services' === $name ) {
                $field['instructions'] = 'Edit the banner in Slides, projects in Projects and gallery photos in the Gallery block below. Service cards use the selected pages’ excerpts and featured images.';
            }
            if ( 'slide_page' === $name ) {
                $field['instructions'] = 'Set the slide photo as the featured image and the display order under Page attributes.';
            }
            $fields[] = $field;
        }
        acf_add_local_field_group( array(
            'key' => 'group_situ_' . $key,
            'title' => $group['title'],
            'fields' => $fields,
            'location' => array( array( $group['rule'] ) ),
            'position' => 'acf_after_title',
        ) );
    }
    acf_add_local_field_group( array(
        'key' => 'group_situ_pdf',
        'title' => 'PDF flipbook',
        'fields' => array(
            array(
                'key' => 'field_situ_pdf',
                'name' => 'situ_pdf',
                'type' => 'file',
                'label' => 'PDF document',
                'instructions' => 'Choose a PDF from the Media Library or upload one. A published page displays a public flipbook. Remove the file to hide the reader.',
                'return_format' => 'id',
                'mime_types' => 'pdf',
            ),
        ),
        'location' => array(
            array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ),
            array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'situ_project' ) ),
        ),
    ) );
} );
