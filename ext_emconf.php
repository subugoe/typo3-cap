<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'TYPO3 CAP - CAPTCHA bot protection',
    'description' => 'Cap bot protection via PSR-15 middleware (path-based protection, invisible proof-of-work challenge, same-origin proxy) and an EXT:form element with validator. Configurable via Page TSconfig or environment variables. Includes an upgrade wizard migrating from typo3-hcaptcha.',
    'category' => 'fe',
    'author' => 'SUB Göttingen',
    'author_email' => '',
    'state' => 'stable',
    'version' => '1.2.0',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.3.99',
            'php' => '8.2.0-8.5.99',
            'backend' => '13.4.0-14.3.99',
            'extbase' => '13.4.0-14.3.99',
            'form' => '13.4.0-14.3.99',
            'frontend' => '13.4.0-14.3.99',
            'install' => '13.4.0-14.3.99',
        ],
    ],
];
