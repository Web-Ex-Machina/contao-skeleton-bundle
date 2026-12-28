<?php

declare(strict_types=1);

/*
 * Skeleton Bundle for Contao Open Source CMS
 * @author     Web Ex Machina
 *
 * @see        https://github.com/Web-Ex-Machina/contao-skeleton-bundle/
 * @license    https://www.apache.org/licenses/LICENSE-2.0 Apache 2.0
 */

namespace WebExMachina\SkeletonBundle\Model;

use Contao\Model;

/**
 * @property int         $id
 * @property int         $tstamp
 * @property string      $title
 * @property string|null $description
 * @property bool        $published
 */
class SkeletonModel extends Model
{
    protected static $strTable = 'tl_skeleton';

    public static function findPublishedById(int $id): self|null
    {
        $t = static::$strTable;

        $model = static::findOneBy(["{$t}.id=?", "{$t}.published=?"], [$id, 1]);

        return $model instanceof self ? $model : null;
    }
}
