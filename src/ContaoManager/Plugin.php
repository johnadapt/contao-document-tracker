<?php

namespace Bcs\DocumentTrackerBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Bcs\DocumentTrackerBundle\BcsDocumentTrackerBundle;

/**
 * Contao Manager plugin for the Document Tracker bundle.
 */
class Plugin implements BundlePluginInterface
{
    /**
     * {@inheritdoc}
     */
    public function getBundles(ParserInterface $parser)
    {
        return [
            BundleConfig::create(BcsDocumentTrackerBundle::class)
                ->setLoadAfter([ContaoCoreBundle::class])
        ];
    }
}
