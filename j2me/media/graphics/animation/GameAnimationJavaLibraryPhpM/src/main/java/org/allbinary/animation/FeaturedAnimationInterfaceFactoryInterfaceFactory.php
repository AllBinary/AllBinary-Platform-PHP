<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class FeaturedAnimationInterfaceFactoryInterfaceFactory extends \org\allbinary\game\resource\FeaturedResourceFactory {
    public static $jci_FeaturedAnimationInterfaceFactoryInterfaceFactory = false;
    public static $INSTANCE = null;

    public static function jclinit() {
        if (self::$jci_FeaturedAnimationInterfaceFactoryInterfaceFactory) {
            return;
        }
        self::$jci_FeaturedAnimationInterfaceFactoryInterfaceFactory = true;
        self::$INSTANCE = (new \org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory())->jinit_FeaturedAnimationInterfaceFactoryInterfaceFactory_0();
    }

    public function initFields_FeaturedAnimationInterfaceFactoryInterfaceFactory() {
        return $this;
    }
    public function jinit_FeaturedAnimationInterfaceFactoryInterfaceFactory_0() {
        $this->jinit_FeaturedResourceFactory_0();
        $this->initFields_FeaturedAnimationInterfaceFactoryInterfaceFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$INSTANCE;
    }
    public function getRectangle_1($resource) {
        return $this->getRectangleXY_3($resource, 0, 0);
    }
    public function getRectangleXY_3($resource, $x, $y) {
        $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
        $list = $this->getList_0();
        $scale = \JV::intValue_0(\org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->SCALE->getValue_0());
        $size = $this->getList_0()->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $featureInterface = $list->objectArray[$index];
            if ($featureInterface->isFeature_0()) {
                $rectangle = $featureInterface->getRectangle_1($resource);
                if ((!\JR::same($rectangle, \org\allbinary\graphics\RectangleFactory::$SINGLETON))) {
                    return (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3($pointFactory->createXY_2($x, $y), (\JR::shr((\JR::i32($rectangle->getWidth_0() * $scale)), 1)), (\JR::shr((\JR::i32($rectangle->getHeight_0() * $scale)), 1)));
                }
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('No rectangle available for current feature selection or Resource: ')->append_1($resource)->toString_0()));
    }
    public function getProcedural_1($resource) {
        return $this->getBasicAnimationInterfaceFactoryInstance_1($resource);
    }
    public function get_1($resource) {
        return $this->getBasicAnimationInterfaceFactoryInstance_1($resource);
    }
    public function getBasicAnimationInterfaceFactoryInstance_1($resource) {
        $list = $this->getList_0();
        $resourceTypeAvailableList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $this->getList_0()->size_0();
        $featureInterface = null;
        $animationInterfaceFactoryInterface = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $featureInterface = $list->objectArray[$index];
            if ($featureInterface->isFeature_0()) {
                $resourceTypeAvailableList->add_1($featureInterface);
                $animationInterfaceFactoryInterface = $featureInterface->getBasicAnimationInterfaceFactoryInstance_1($resource);
                if ((!\JR::same($animationInterfaceFactoryInterface, \org\allbinary\animation\NullAnimationFactory::$NULL_NOT_FOR_USE_ANIMATION_FACTORY))) {
                    return $animationInterfaceFactoryInterface;
                }
            }
        }
        if (($resourceTypeAvailableList->size_0() > 0)) {
            $NO_ANIMATION_AVAILABLE_FROM = 'No animation available from: ';
            $FOR_FACTORIES = ' factories: ';
            $FOR_RESOURCE = ' for Resource: ';
            $HAS_KEY = ' has: ';
            $RESOURCES_LABEL = ' resources ';
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($NO_ANIMATION_AVAILABLE_FROM);
            $stringBuffer->appendint_1($resourceTypeAvailableList->size_0());
            $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->FORWARD_SLASH);
            $stringBuffer->appendint_1($size);
            $stringBuffer->append_1($FOR_FACTORIES);
            $size2 = $resourceTypeAvailableList->size_0();
            $index = 0;
            for (; ($index < $size2); $index = \JR::i32($index + 1)) {
                $stringBuffer->append_1(\JV::toString_0($resourceTypeAvailableList->get_1($index)));
                $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP);
            }
            $stringBuffer->append_1($FOR_RESOURCE);
            $stringBuffer->append_1($resource);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
                $featureInterface = $list->objectArray[$index];
                if ($featureInterface->isFeature_0()) {
                    $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($featureInterface));
                    $stringBuffer->append_1($HAS_KEY);
                    $stringBuffer->appendint_1($featureInterface->getHashtable_0()->size_0());
                    $stringBuffer->append_1($RESOURCES_LABEL);
                }
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringBuffer->toString_0()));
        } else {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $featureInterface = $list->objectArray[$index];
                $stringBuffer->append_1($featureInterface->toString_0());
                $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
            }
            $result = $stringBuffer->toString_0();
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringBuffer->append_1('No feature resource type available for Resource: ')->append_1($resource)->append_1(' Resource Factories Available: ')->append_1($result)->toString_0()));
        }
    }
}

\org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::jclinit();

