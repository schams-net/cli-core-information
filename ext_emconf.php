<?php

/*
 * TYPO3 Core Information
 * @author Michael Schams | https://schams.net
 */

$EM_CONF[$_EXTKEY] = [
    'title' => 'TYPO3 Core Information',
    'description' => 'TYPO3 Console (CLI) command to output basic TYPO3 core information',
    'category' => 'misc',
    'author' => 'Michael Schams',
    'author_email' => 'noreply@example.com',
    'author_company' => 'schams.net',
    'version' => '1.0.0',
    'state' => 'beta',
    'constraints' => [
        'depends' => [
            'typo3' => '13.0.0-13.4.99'
        ],
        'conflicts' => [
        ],
    ],
    'uploadfolder' => 0,
    'createDirs' => '',
    'clearCacheOnLoad' => 1
];
