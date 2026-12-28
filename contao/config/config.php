<?php

declare(strict_types=1);

/*
 * Skeleton Bundle for Contao Open Source CMS
 * @author     Web Ex Machina
 *
 * @see        https://github.com/Web-Ex-Machina/contao-skeleton-bundle/
 * @license    https://www.apache.org/licenses/LICENSE-2.0 Apache 2.0
 */

use WebExMachina\SkeletonBundle\Model\SkeletonModel;

// Back end module: lists the tl_skeleton records under "Content"
$GLOBALS['BE_MOD']['content']['skeleton'] = [
    'tables' => ['tl_skeleton'],
];

// Models
$GLOBALS['TL_MODELS']['tl_skeleton'] = SkeletonModel::class;
