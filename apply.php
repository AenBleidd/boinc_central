<?php

require_once('../inc/util.inc');

function form() {
    page_head('Apply for computing on BOINC Central');
    form_start('apply.php', 'get');
    echo form_tokens();
    form_input_hidden('submit', 1);
    form_input_textarea(
        'Describe your computation<br><small>Include web links if appropriate</small>',
        'computation'
    );
    form_input_textarea(
        'Describe the research to which this contributes<br><small>Include web links if appropriate</small>',
        'research'
    );
    form_input_text(
        'URL of source code repository',
        'repo'
    );
    form_input_textarea(
        'Describe yourself (education, experience, publications)<br><small>Include web links if appropriate</small>',
        'yourself'
    );
    form_input_text(
        'Institution<br><small>Leave blank if none</small>',
        'institution'
    );
    form_input_text('Where did you hear about BOINC Central?', 'hear');
    form_submit('OK');
    page_tail();
}

function action($user) {
    $subject = 'BOINC Central application';
    $body = sprintf('User: %s %s (%d)
    Computation: %s
    Research: %s
    Repo: %s
    Personal: %s
    Institution: %s
    heard about us from: %s
',
        $user->name, $user->email_addr, $user->id,
        get_str('computation', true),
        get_str('research', true),
        get_str('repo', true),
        get_str('yourself', true),
        get_str('institution', true),
        get_str('hear', true)
    );
    send_email(null, $subject, $body, null, 'davea@berkeley.edu lestat.de.lionkur@gmail.com');

    page_head('Application sent');
    echo "We'll review it and get back to you in a day or two.";
    page_tail();
}

$user = get_logged_in_user();
if (get_str('submit', true)) {
    check_tokens();
    action($user);
} else {
    form();
}
