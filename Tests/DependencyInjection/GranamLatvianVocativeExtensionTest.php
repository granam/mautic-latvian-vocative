<?php
namespace MauticPlugin\GranamLatvianVocativeBundle\Tests\DependencyInjection;

use Mautic\CoreBundle\Event\TokenReplacementEvent;
use Mautic\CoreBundle\Helper\CoreParametersHelper;
use Mautic\DynamicContentBundle\DynamicContentEvents;
use Mautic\EmailBundle\EmailEvents;
use Mautic\EmailBundle\Event\EmailSendEvent;
use MauticPlugin\GranamLatvianVocativeBundle\GranamLatvianVocativeBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\EventDispatcher\DependencyInjection\RegisterListenersPass;
use Symfony\Component\EventDispatcher\EventDispatcher;

class GranamLatvianVocativeExtensionTest extends TestCase
{
    /**
     * @test
     */
    public function Bundle_converts_names_in_mautic_events(): void
    {
        $dispatcher = $this->createContainer()->get('event_dispatcher');
        self::assertInstanceOf(EventDispatcher::class, $dispatcher);

        $dynamicContent = new TokenReplacementEvent('Sveiki, [Jānis|vocative]! [Anna|vocative_lv(Cienījamais kungs,Cienījamā kundze)]');
        $dispatcher->dispatch($dynamicContent, DynamicContentEvents::TOKEN_REPLACEMENT);
        self::assertSame('Sveiki, Jāni! Cienījamā kundze', $dynamicContent->getContent());

        $email = new EmailSendEvent(null, ['content' => 'Sveiki, [J&#257;nis|vocative]!']);
        $dispatcher->dispatch($email, EmailEvents::EMAIL_ON_SEND);
        // htmlentities() has no name for ā, so the vocative comes back as it is
        self::assertSame('Sveiki, Jāni!', $email->getContent(true));
    }

    private function createContainer(): ContainerBuilder
    {
        $extension = (new GranamLatvianVocativeBundle())->getContainerExtension();
        self::assertNotNull($extension, 'Mautic would not find the services');
        $container = new ContainerBuilder();
        $container->register('event_dispatcher', EventDispatcher::class)->setPublic(true);
        $container->register('mautic.helper.core_parameters', CoreParametersHelper::class)->setSynthetic(true);
        $container->addCompilerPass(new RegisterListenersPass());
        $container->registerExtension($extension);
        $container->loadFromExtension($extension->getAlias());
        $container->compile();
        $container->set('mautic.helper.core_parameters', $this->createMock(CoreParametersHelper::class));

        return $container;
    }
}
