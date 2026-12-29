<?php

declare(strict_types=1);

/*
 * Skeleton Bundle for Contao Open Source CMS
 * @author     Web Ex Machina
 *
 * @see        https://github.com/Web-Ex-Machina/contao-skeleton-bundle/
 * @license    https://www.apache.org/licenses/LICENSE-2.0 Apache 2.0
 */

namespace WebExMachina\SkeletonBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use WebExMachina\SkeletonBundle\Model\SkeletonModel;

/**
 * Element type "skeleton" and template "content_element/skeleton" come from the
 * class name.
 */
#[AsContentElement(category: 'texts')]
class SkeletonController extends AbstractContentElementController
{
    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $record = SkeletonModel::findPublishedById((int) ($model->row()['skeleton'] ?? 0));

        $template->set('record', $record instanceof SkeletonModel ? [
            'title' => $record->title,
            'description' => $record->description,
        ] : null);

        return $template->getResponse();
    }
}
