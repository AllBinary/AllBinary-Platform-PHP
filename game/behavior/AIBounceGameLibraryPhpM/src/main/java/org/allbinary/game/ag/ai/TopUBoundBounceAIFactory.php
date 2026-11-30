<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class TopUBoundBounceAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_TopUBoundBounceAIFactory = false;

    public static function jclinit() {
        if (self::$jci_TopUBoundBounceAIFactory) {
            return;
        }
        self::$jci_TopUBoundBounceAIFactory = true;
    }

    public function initFields_TopUBoundBounceAIFactory() {
        return $this;
    }

    public function jinit_TopUBoundBounceAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TopUBoundBounceAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        $velocityInterfaceCompositeInterface = $ownerLayerInterface;
        $velocityInterface = $velocityInterfaceCompositeInterface->getVelocityProperties_0();
        $maxDistancePerTick = (\JR::shr($velocityInterface->getMaxForwardVelocity_0(), $velocityInterface->getVelocityXBasicDecimalP_0()->getScaledFactor_0()));
        $halfWidth = \JR::i32(\JR::i32(\JR::i32($ownerLayerInterface->getWidth_0() * 2) + $maxDistancePerTick) + 1);
        $halfHeight = \JR::i32(\JR::i32(\JR::i32($ownerLayerInterface->getHeight_0() * 2) + $maxDistancePerTick) + 1);
        $point = \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($halfWidth, \JR::i32($halfHeight + 60));
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $rectangle = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3($point, (\JR::i32(\JR::i32($displayInfo->getLastWidth_0() - $halfWidth) - $point->getX_0())), (\JR::i32(\JR::i32($displayInfo->getLastHeight_0() - $halfHeight) - $point->getY_0())));
        return (new \org\allbinary\game\ag\ai\BoundBounceAI())->jinit_BoundBounceAI_4($ownerLayerInterface, $gameInput, (new \org\allbinary\bounds\TopULayerBounds())->jinit_TopULayerBounds_1($rectangle), (new \org\allbinary\game\ag\ai\ReverseVelocityBoundsVisitor())->jinit_ReverseVelocityBoundsVisitor_1($ownerLayerInterface));
    }
}

\org\allbinary\game\ag\ai\TopUBoundBounceAIFactory::jclinit();

