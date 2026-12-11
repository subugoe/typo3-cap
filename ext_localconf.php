<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;

defined('TYPO3') || exit;

call_user_func(static function (): void {
    $typo3Version = GeneralUtility::makeInstance(Typo3Version::class);
    if ($typo3Version->getMajorVersion() >= 14) {
        // Since v14, EXT:form auto-discovers Configuration/Form/Cap/config.yaml via
        // FormYamlCollectorConfigurator.
        return;
    }

    // TYPO3 v13.4 has no YAML auto-discovery; the set is loaded from TypoScript.
    $configuration = 'EXT:typo3_cap/Configuration/Form/Cap/config.yaml';
    ExtensionManagementUtility::addTypoScript(
        'typo3_cap',
        'setup',
        'plugin.tx_form.settings.yamlConfigurations.1717171717 = ' . $configuration . LF
        . 'module.tx_form.settings.yamlConfigurations.1717171717 = ' . $configuration . LF
    );
});
