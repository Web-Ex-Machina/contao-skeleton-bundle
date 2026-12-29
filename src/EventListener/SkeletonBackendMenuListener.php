<?php

declare(strict_types=1);

/*
 * Skeleton Bundle for Contao Open Source CMS
 * @author     Web Ex Machina
 *
 * @see        https://github.com/Web-Ex-Machina/contao-skeleton-bundle/
 * @license    https://www.apache.org/licenses/LICENSE-2.0 Apache 2.0
 */

namespace WebExMachina\SkeletonBundle\EventListener;

use Contao\CoreBundle\Event\ContaoCoreEvents;
use Contao\CoreBundle\Event\MenuEvent;
use Knp\Menu\ItemInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Translation\TranslatorInterface;
use WebExMachina\SkeletonBundle\Controller\BackendSkeletonController;

#[AsEventListener(ContaoCoreEvents::BACKEND_MENU_BUILD, priority: -255)]
final readonly class SkeletonBackendMenuListener
{
    public function __construct(
        private RequestStack $requestStack,
        private TranslatorInterface $translator,
    ) {
    }

    public function __invoke(MenuEvent $event): void
    {
        $tree = $event->getTree();

        if ($tree->getName() !== 'mainMenu') {
            return;
        }

        $contentNode = $tree->getChild('content');

        if (! $contentNode instanceof ItemInterface) {
            return;
        }

        $node = $event->getFactory()
            ->createItem('skeleton-page', ['route' => BackendSkeletonController::class])
            ->setLabel($this->translator->trans('MOD.skeleton_page.0', [], 'contao_modules'))
            ->setLinkAttribute('title', $this->translator->trans('MOD.skeleton_page.1', [], 'contao_modules'))
            ->setLinkAttribute('class', 'skeleton-page')
            ->setCurrent($this->requestStack->getCurrentRequest()?->attributes->get('_controller') === BackendSkeletonController::class)
        ;

        $contentNode->addChild($node);
    }
}
