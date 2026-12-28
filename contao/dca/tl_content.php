<?php

declare(strict_types=1);

/*
 * Skeleton Bundle for Contao Open Source CMS
 * @author     Web Ex Machina
 *
 * @see        https://github.com/Web-Ex-Machina/contao-skeleton-bundle/
 * @license    https://www.apache.org/licenses/LICENSE-2.0 Apache 2.0
 */

// Palette of the "skeleton" content element (type comes from SkeletonController)
$GLOBALS['TL_DCA']['tl_content']['palettes']['skeleton'] = '{type_legend},type,headline;{skeleton_legend},skeleton;{template_legend:collapsed},customTpl;{protected_legend:collapsed},protected;{expert_legend:collapsed},cssID;{invisible_legend:collapsed},invisible,start,stop';

$GLOBALS['TL_DCA']['tl_content']['fields']['skeleton'] = [
    'inputType' => 'select',
    'foreignKey' => 'tl_skeleton.title',
    'eval' => [
        'mandatory' => true,
        'chosen' => true,
        'includeBlankOption' => true,
        'tl_class' => 'w50',
    ],
    'sql' => [
        'type' => 'integer',
        'unsigned' => true,
        'default' => 0,
    ],
    'relation' => [
        'type' => 'hasOne',
        'load' => 'lazy',
    ],
];
