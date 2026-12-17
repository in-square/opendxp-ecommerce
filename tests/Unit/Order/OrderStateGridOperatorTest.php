<?php

declare(strict_types=1);

namespace CoreShop\Tests\Unit\Order;

use CoreShop\Bundle\OrderBundle\OpenDxp\GridColumnConfig\Operator\Factory\OrderStateFactory;
use CoreShop\Bundle\WorkflowBundle\StateManager\WorkflowStateInfoManagerInterface;
use OpenDxp\Bundle\AdminBundle\DataObject\GridColumnConfig\ConfigElementInterface;
use PHPUnit\Framework\TestCase;

final class OrderStateGridOperatorTest extends TestCase
{
    public function testRendersPlainLabelWhenHighlightOptionIsMissing(): void
    {
        $stateField = $this->createStub(ConfigElementInterface::class);
        $stateField->method('getLabeledValue')->willReturn((object) [
            'def' => (object) ['name' => 'orderState'],
            'value' => 'new',
        ]);

        $workflowManager = $this->createStub(WorkflowStateInfoManagerInterface::class);
        $workflowManager->method('getStateInfo')->willReturn(['label' => 'Nowe', 'color' => '#000000']);

        $factory = new OrderStateFactory($workflowManager);
        $operator = $factory->build((object) [
            'label' => 'Status',
            'children' => [$stateField],
        ], ['language' => 'pl']);

        self::assertSame('Nowe', $operator->getLabeledValue([])->value);
    }
}
