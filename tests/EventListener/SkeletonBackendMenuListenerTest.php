<?php

declare(strict_types=1);

/*
 * Skeleton Bundle for Contao Open Source CMS
 * @author     Web Ex Machina
 *
 * @see        https://github.com/Web-Ex-Machina/contao-skeleton-bundle/
 * @license    https://www.apache.org/licenses/LICENSE-2.0 Apache 2.0
 */

namespace WebExMachina\SkeletonBundle\Tests\EventListener;

use Contao\CoreBundle\Event\MenuEvent;
use Knp\Menu\ItemInterface;
use Knp\Menu\MenuFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Translation\TranslatorInterface;
use WebExMachina\SkeletonBundle\Controller\BackendSkeletonController;
use WebExMachina\SkeletonBundle\EventListener\SkeletonBackendMenuListener;

final class SkeletonBackendMenuListenerTest extends TestCase
{
    public function testAddsTheSkeletonPageToTheContentNode(): void
    {
        $factory = new MenuFactory();
        $tree = $factory->createItem('mainMenu');
        $tree->addChild($factory->createItem('content'));

        $request = new Request();
        $request->attributes->set('_controller', BackendSkeletonController::class);

        $requestStack = new RequestStack([$request]);

        $listener = new SkeletonBackendMenuListener($requestStack, $this->mockTranslator());
        $listener(new MenuEvent($factory, $tree));

        $node = $tree->getChild('content')?->getChild('skeleton-page');

        $this->assertInstanceOf(ItemInterface::class, $node);
        $this->assertSame('MOD.skeleton_page.0', $node->getLabel());
        $this->assertTrue($node->isCurrent());
    }

    public function testIgnoresOtherMenus(): void
    {
        $factory = new MenuFactory();
        $tree = $factory->createItem('headerMenu');
        $tree->addChild($factory->createItem('content'));

        $listener = new SkeletonBackendMenuListener(new RequestStack(), $this->mockTranslator());
        $listener(new MenuEvent($factory, $tree));

        $this->assertNull($tree->getChild('content')?->getChild('skeleton-page'));
    }

    private function mockTranslator(): TranslatorInterface
    {
        $translator = $this->createStub(TranslatorInterface::class);
        $translator
            ->method('trans')
            ->willReturnArgument(0)
        ;

        return $translator;
    }
}
